<?php

namespace App\Http\Controllers\User\Auth;

use App\Http\Controllers\Controller;
use App\Models\Otp;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Mail\sendEmail;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Hash;

class LoginController extends Controller
{

    public function __construct()
    {
        $this->middleware('guest:author')->except('logout');
        $this->middleware('auth:author')->only('logout');
    }

    public function index()
    {
        if (Auth::guard('author')->user()) {
            return redirect()->route('author.dashboard');
        }

        $title = 'Author Login';
        return view('author.auth.login', compact('title'));
    }
    public function loginSubmit(Request $request)
    {
        /* $credentials = $request->only('email', 'password');

        if (Auth::guard('author')->attempt($credentials)) {
            return redirect()->route('author.dashboard')->with('success', 'Successfully logged in');
        }

        return redirect()->back()->withErrors(['email' => 'Invalid credentials']); */

        $check_user = User::where('email', $request->email)->where(function ($query) {
            $query->whereIn('user_type', [AUTHOR]);
        })
            ->whereHas('author_category', function ($query) {
                $query->whereHas('category', function ($query) {
                    $query->where('status', '1');
                });
            })

            ->whereNull('deleted_at')->first();
        if (!is_null($check_user)) {

            $credentials = array('email' => $request->email, 'password' => $request->password, 'id' => $check_user->id);
            if (Auth::guard('author')->attempt($credentials)) {
                return redirect()->route('author.dashboard')->with('success', 'Successfully logged in');
            }

            return redirect()->back()->withErrors(['email' => 'Invalid credentials']);
        }

        return redirect()->back()->withErrors(['email' => 'Invalid credentials']);
    }

    public function forgot_password(Request $request)
    {
        $requestData = $request->all();
        if (!empty($requestData)) {

            $request->validate(['email' => 'required|email']);

            // pr($requestData, 1);
            $email = $requestData['email'];
            $type = $requestData['type'];

            $user = User::where(array('email' => $email))->whereIn('user_type', [AUTHOR])->first();

            $error_msg = '';
            if (is_null($user)) {
                $error_msg = "Invalid Email";
            } else if ($user->status == '2') {
                $error_msg = 'Your account has been deactivated. For further details please contact our customer support.';
            }

            if (!empty($error_msg)) {
                return back()->withErrors([
                    'email' => $error_msg
                ]);
            }

            $setting = Setting::first();
            $otpCode = (IS_STAGING == 1) ? 1111 : rand(1000, 9999);
            Otp::where(['user_id' => $user->id, 'otp_type' => 'forgot_password'])->delete();

            Otp::create([
                "user_id" => $user->id,
                "otp" => $otpCode,
                "otp_expiry_time" => date("Y-m-d H:i:s", strtotime(date("Y-m-d H:i:s") . " +10 minutes")),
                'otp_type' => 'forgot_password',
                "status" => '0',
            ]);

            $mail_data = [
                'name' => $user->name . ' ' . $user->last_name,
                'first_name' => $user->name,
                'otp' => $otpCode,
                'support_email' => $setting->email,
            ];

            $subject = "Your Password Reset OTP";
            $viewPage = 'admin.includes.mails.forgot_password';

            Mail::to($user->email)->send(new sendEmail($mail_data, $subject, $viewPage));

            $token = generateActivationToken();
            $token_expiration = date("Y-m-d H:i:s", strtotime(date("Y-m-d H:i:s") . " +60 minutes"));

            User::where(array('id' => $user->id))->update(array('remember_token' => $token, 'token_expiration' => $token_expiration));

            return redirect()->route('author.verify-otp', [
                'token' => $token,
                'otp_type' => 'forgot_password'
            ])->with('success', 'An OTP has been sent to your email address. Please check your inbox and follow the instructions to proceed.');


        }
        $title = "Forgot Password";
        return view('author.auth.forgot_password', compact('title'));
    }

    public function verify_otp(Request $request)
    {
        $token = $request->route('token');
        $otp_type = 'forgot_password';

        if ($token == '') {
            return redirect()->back()->with('error', "Trying to access invalid token.");
        }

        $user = User::where('remember_token', $token)->first();
        // pr($user->toArray(), 1);

        if (!$user || $user->token_expiration < date('Y-m-d H:i:s')) {
            return redirect()->back()->with('error', "Trying to access invalid token.");
        }

        $requestData = $request->all();
        if (!empty($requestData) && $request->method() == 'POST') {
            $rules = array(
                'otp' => 'required'
            );
            $this->validate($request, $rules);

            // pr($requestData, 1);

            $user_id = $requestData['user_id'];
            $otp = $requestData['otp'];
            $otp_type = 'forgot_password';

            $check_user = User::where(array("id" => $user_id))->first();

            $check_otp = Otp::where(array('user_id' => $user_id, 'otp' => (int) $otp, 'otp_type' => $otp_type, 'status' => '0'))->first();

            if (is_null($check_otp)) {
                return redirect()->route('author.verify-otp', ['token' => $token])->with('error', "incorrect otp");
            }

            $check_otp = $check_otp->toArray();

            // Check if the OTP expiry time is less than the current time
            if ($check_otp['otp_expiry_time'] < created_at()) {
                return redirect()->route('author.verify-otp', ['token' => $token])
                    ->with('error', "Otp has been expired.");
            }

            Otp::where(array('id' => $check_otp['id']))->update(array('status' => '1'));
            Otp::where(array('id' => $check_otp['id']))->delete();

            User::where(array('id' => $user_id))->update(array('status' => '1', 'remember_token' => null, 'token_expiration' => null));

            if ($otp_type == 'forgot_password') {

                $confirm_password_remember_token = generateActivationToken();
                $confirm_password_token_expiration = date("Y-m-d H:i:s", strtotime(date("Y-m-d H:i:s") . " +60 minutes"));

                User::where(array('id' => $user_id))->update(array('remember_token' => $confirm_password_remember_token, 'token_expiration' => $confirm_password_token_expiration));

                return redirect()->route('author.login.confirm-password', ['token' => $confirm_password_remember_token])->with('success', "Otp has been verified.");
            }

            return redirect()->route('author.login')->with('success', "Otp has been verified.");
        }

        $title = "Verify Otp";
        return view('author.auth.verify_otp', compact('user', 'token', 'otp_type', 'title'));
    }

    public function resend_otp(Request $request)
    {
        $token = $request->route('token');
        $otp_type = "forgot_password";

        if ($token == '') {
            return redirect()->route('author.login')->with('error', "Trying to access invalid token.");
        }

        $user = User::where('remember_token', $token)->first();

        if (!$user || $user->token_expiration < date('Y-m-d H:i:s')) {
            return redirect()->route('author.login')->with('error', "Trying to access invalid token.");
        }

        if ($otp_type == 'forgot_password') {
            $this->forgot_password_mail($user);
        }

        return redirect()->route('author.verify-otp', ['token' => $token, 'otp_type' => $otp_type])->with('success', "Otp Resend successfully.");
    }

    private function forgot_password_mail($user)
    {
        $setting = Setting::first();
        $otpCode = (IS_STAGING == 1) ? 1111 : rand(1000, 9999);
        Otp::where(['user_id' => $user->id, 'otp_type' => 'forgot_password'])->delete();

        Otp::create([
            "user_id" => $user->id,
            "otp" => $otpCode,
            "otp_expiry_time" => created_at(),
            'otp_type' => 'forgot_password',
            "status" => '0',
        ]);

        $mail_data = [
            'name' => $user->name . ' ' . $user->last_name,
            'first_name' => $user->name,
            'otp' => $otpCode,
            'support_email' => $setting->email,
        ];

        $subject = "Your Password Reset OTP";
        $viewPage = 'admin.includes.mails.forgot_password';

        Mail::to($user->email)->send(new sendEmail($mail_data, $subject, $viewPage));

        $token = generateActivationToken();
        $token_expiration = date("Y-m-d H:i:s", strtotime(date("Y-m-d H:i:s") . " +60 minutes"));

        User::where(array('id' => $user->id))->update(array('remember_token' => $token, 'token_expiration' => $token_expiration));
    }

    public function confirm_password(Request $request)
    {
        $token = $request->route('token');

        if ($token == '') {
            return redirect()->route('author.login')->with('error', "Trying to access invalid token.");
        }

        $user = User::where('remember_token', $token)->first();
        // pr($user->toArray(), 1);

        if (!$user || $user->token_expiration < date('Y-m-d H:i:s')) {
            return redirect()->back()->with('error', "Trying to access invalid token.");
        }

        $requestData = $request->all();
        if (!empty($requestData) && $request->method() == 'POST') {

            $request->validate([
                'password' => 'required',
                'password_confirmation' => 'required|same:password'
            ]);

            // pr($requestData, 1);

            User::where(array('id' => $user->id))->update(array('password' => Hash::make($requestData['password'], ['rounds' => 10]), 'remember_token' => null, 'token_expiration' => null));

            return redirect()->route('author.login')->with('success', "Password updated successfully.");
        }
        return view('author.auth.confirm_password', compact('user', 'token'));
    }

    public function logout()
    {
        Auth::guard('author')->logout();
        return redirect()->route('author.login');
    }
}
