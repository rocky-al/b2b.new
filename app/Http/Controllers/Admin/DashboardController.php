<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Author;
use App\Models\Book;
use App\Models\Category;
use App\Models\Journal;
use App\Models\RolePermission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $title = 'Admin Dashboard';

        $users = User::where('user_type', USER)->count();

        return view('admin.dashboard', compact('title', 'users'));
    }

    public function profile(Request $request)
    {
        $title = "Profile";
        $user = Auth::guard('admin')->user()->toArray();

        $requestData = $request->all();
        if (!empty($requestData) && $request->getMethod() == 'POST') {
            $rules = [
                'name' => 'required',
                'phone_number' => 'required',
            ];

            $this->validate($request, $rules);

            User::findOrFail($user['id'])->update([
                'name' => $request->name,
                'phone_number' => $request->phone_number,
            ]);

            return redirect()->back()->with('success', "Profile updated successfully");
        }

        return view('admin.auth.update_profile', compact('title', 'user'));
    }


    public function edit_password()
    {
        $title = "Change Password";
        return view('admin.auth.update_password', compact('title'));
    }

    public function update_password(Request $request)
    {
        $requestData = $request->all();
        if (!empty($requestData)) {
            $rules = [
                'current_password' => 'required',
                'password' => 'required|confirmed|min:6',
            ];

            $this->validate($request, $rules);

            $user = Auth::guard('admin')->user();

            $currentPasswordStatus = Hash::check($request->current_password, $user->password);
            // echo $currentPasswordStatus;die;
            if ($currentPasswordStatus == true) {

                User::findOrFail($user->id)->update([
                    'password' => Hash::make($request->password),
                ]);

                return redirect()->back()->with('success', "Password updated successfully");
            } else {

                // return redirect()->back()->with('error', "Invalid current password");
                return redirect()->back()->withErrors(['current_password' => 'Invalid current password']);
            }
        }
    }
}
