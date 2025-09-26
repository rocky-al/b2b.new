<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreUserRequest;
use App\Mail\sendEmail;
use App\Models\Setting;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function __construct()
    {
        $this->users = resolve(User::class);
    }
    public function index(Request $request)
    {
        $currenturl = $request->segment(3);
        // echo $currenturl;die;

        if ($currenturl == 'all') {
            $request->session()->forget('user_formData');
        } else {
            $formData = $request->input('formData');
            if (empty($formData)) {
                $formData = $request->session()->get('user_formData');
            }
            $request->session()->put('user_formData', $formData);
        }

        $formData = $request->session()->get('user_formData', '');

        $requestData = $request->all();

        $sortBy = $requestData['sort'] ?? 'id';
        $sortOrder = $requestData['order'] ?? 'desc';

        $sorting = array(
            'sortBy' => $sortBy,
            'sortOrder' => $sortOrder
        );

        $users = $this->users->paginate(25, $formData, $sorting);

        $request->session()->put('userLastPage', $users->currentPage());

        $title = 'Manage Users';

        return view('admin.users.list', compact('users', 'formData', 'sorting', 'title'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $title = 'Add User';

        return view('admin.users.add', compact('title'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreUserRequest $request)
    {
        $requestData = $request->all();
        // pr($requestData, 1);

        $password = $requestData['password'];

        $user_type = (isset($requestData['user_type']) && !empty($requestData['user_type'])) ? $requestData['user_type'] : USER;

        $user_id = User::create([
            'user_type' => $user_type,
            'name' => $requestData['name'],
            'email' => $requestData['email'],
            'phone_number' => $requestData['phone_number'],
            'status' => STATUS_ACTIVATED,
            'password' => Hash::make($password)
        ])->id;

        if (ENABLE_WELCOME_MAIL == 1) {
            $setting = Setting::where('setting_key', 'Email')->first();
            $mail_data = [
                'name' => $requestData['name'],
                'email' => $requestData['email'],
                'password' => $password,
                'support_email' => $setting->setting_value ?? '',
                'email_type' => EMAIL_TEMPLATE_SEND_ACCOUNT_CREDENTIALS,
            ];

            $subject = "Your account credentials";
            $viewPage = 'admin.includes.mails.send_mail';

            Mail::to($requestData['email'])->send(new sendEmail($mail_data, $subject, $viewPage));
        }

        return redirect()->route('admin.user.search')->with('success', 'User added successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $check_user = User::where('id', $id)->first();
        if (is_null($check_user)) {
            return redirect()->back()->with('error', 'User not found');
        }

        $user = $check_user->toArray();

        $title = 'View User';

        return view('admin.users.view', compact('user', 'title'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $check_user = User::where('id', $id)->first();
        if (is_null($check_user)) {
            return redirect()->back()->with('error', 'User not found');
        }

        $user = $check_user->toArray();

        // pr($user, 1);

        $title = 'Edit User';

        return view('admin.users.edit', compact('user', 'title'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(StoreUserRequest $request, string $id)
    {
        $check_user = User::where('id', $id)->first();
        if (is_null($check_user)) {
            return redirect()->back()->with('error', 'User not found');
        }

        $user = $check_user->toArray();

        $requestData = $request->all();

        $userArray = [
            'name' => $requestData['name'],
            'email' => $requestData['email'],
            'phone_number' => $requestData['phone_number']
        ];

        if (isset($requestData['password']) && !empty($requestData['password'])) {
            $userArray['password'] = Hash::make($requestData['password']);
        }

        $user_id = User::where(array('id' => $id))->update($userArray);

        return redirect()->route('admin.user.search')->with('success', 'User updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, string $id)
    {
        $check_user = User::where('id', $id)->first();
        if (is_null($check_user)) {
            return redirect()->back()->with('error', 'User not found');
        }

        User::where('id', $id)->delete();

        $userLastPage = $request->session()->pull('userLastPage', 1);
        return redirect()->route('admin.user.search', ['page' => $userLastPage])->with('success', 'Successfully deleted a user.');
    }

    public function change_status(Request $request, string $id)
    {
        $requestData = $request->all();
        if (!empty($requestData)) {
            // pr($requestData, 1);
            $status = $requestData['status'];

            User::where('id', $id)->update(array('status' => $status));

            $message = STATUS_ACTIVATED;
            if ($status == '2') {
                $message = 'deactivated';
            }
            $userLastPage = $request->session()->pull('userLastPage', 1);
            return redirect()->route('admin.user.search', ['page' => $userLastPage])->with('success', 'Successfully ' . $message . ' a user.');
        }
    }
}