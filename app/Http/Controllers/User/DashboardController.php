<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Author;
use App\Models\Book;
use App\Models\Category;
use App\Models\Journal;
use App\Models\PushNotificationSentHistory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $total_books = Book::where('user_id', Auth::guard('author')->user()->id)->count();
        $rejected_books = Book::where(array('user_id' => Auth::guard('author')->user()->id, 'status' => BOOK_STATUS_ADMIN_REJECTED))->count();
        $accepted_books = Book::where(array('user_id' => Auth::guard('author')->user()->id, 'status' => BOOK_STATUS_ADMIN_ACCEPTED))->count();
        $published_books = Book::where(array('user_id' => Auth::guard('author')->user()->id, 'status' => BOOK_STATUS_COMPLETED))->count();

        // journal
        $total_journals = Journal::where('author_id', Auth::guard('author')->user()->id)->count();
        $rejected_journals = Journal::where(array('author_id' => Auth::guard('author')->user()->id, 'status' => BOOK_STATUS_ADMIN_REJECTED))->count();
        $accepted_journals = Journal::where(array('author_id' => Auth::guard('author')->user()->id, 'status' => BOOK_STATUS_ADMIN_ACCEPTED))->count();
        $published_journals = Journal::where(array('author_id' => Auth::guard('author')->user()->id, 'status' => BOOK_STATUS_COMPLETED))->count();

        $category_wise_books = Category::withCount('books')
            ->whereHas('books', function ($query) {
                $query->where('user_id', Auth::guard('author')->user()->id);
            })
            ->where('status', 1)
            ->orderBy('name', 'asc')
            ->get();

        $category_wise_books = ($category_wise_books->isEmpty()) ? [] : $category_wise_books->toArray();
        // pr($category_wise_books);

        $monthlyBookCounts = Book::selectRaw('MONTHNAME(created_at) as month, COUNT(*) as count')
            ->where('user_id', Auth::guard('author')->user()->id)
            ->whereYear('created_at', now()->year)
            ->groupBy('month')
            ->orderByRaw('FIELD(month,"January", "February", "March", "April", "May", "June","July", "August", "September", "October","November", "December")')
            ->pluck('count', 'month')
            ->toArray();

        $title = 'Author Dashboard';
        return view('author.dashboard', compact('title', 'total_books', 'rejected_books', 'accepted_books', 'published_books', 'category_wise_books', 'monthlyBookCounts', 'total_journals', 'rejected_journals', 'accepted_journals', 'published_journals'));
    }

    public function profile(Request $request)
    {
        $title = "Profile";
        $user = Auth::guard('author')->user()->toArray();
        $user['author'] = Auth::guard('author')->user()->author->toArray();

        $requestData = $request->all();
        if (!empty($requestData) && $request->getMethod() == 'POST') {
            $rules = [
                'name' => 'required',
                'phone_number' => 'required',
                'alternate_phone_number' => 'required',
                'profile_photo' => 'image|mimes:jpeg,png,jpg,gif,svg|max:2048',
                'pan_number' => [
                    'required',
                    'regex:/^[A-Z]{5}[0-9]{4}[A-Z]{1}$/',
                ],
                'pan' => 'file|mimes:pdf|max:2048',
                'aadhar' => 'file|mimes:pdf|max:2048',
            ];

            $this->validate($request, $rules);

            $check_phone_number = User::where('user_type', AUTHOR)
                ->where('id', '!=', $user['id'])
                ->where(function ($query) use ($requestData) {
                    $query->where('alternate_phone_number', $requestData['phone_number'])
                        ->orWhere('phone_number', $requestData['phone_number']);
                })->first();
            if (!empty($check_phone_number)) {
                return redirect()->back()->withErrors(['phone_number' => 'Phone Number already exists']);
            }

            $check_alternate_phone_number = User::where('id', '!=', $user['id'])
                ->where(function ($query) use ($requestData) {
                    $query->where('alternate_phone_number', $requestData['alternate_phone_number'])
                        ->orWhere('phone_number', $requestData['alternate_phone_number']);
                })->where('user_type', AUTHOR)->first();
            if (!empty($check_alternate_phone_number)) {
                return redirect()->back()->withErrors(['alternate_phone_number' => 'Alternate Phone Number already exists']);
            }

            $profile_photo = $user['profile_photo'];
            $pan = $user['author']['pan'];
            $aadhar = $user['author']['aadhar'];

            if ($image = $request->file('profile_photo')) {
                $destinationPath = public_path('assets/uploads/profile/' . $user['id'] . '/');
                // $imageFileName = generateRandomString(16) . "." . $image->getClientOriginalExtension();
                $imageFileName = $image->getClientOriginalName();

                if (upload_files($destinationPath, $image, $imageFileName)) {
                    $profile_photo = $imageFileName;

                    if (!empty($user['profile_photo']) && file_exists(public_path('assets/uploads/profile/' . $user['id'] . '/' . $user['profile_photo']))) {
                        unlink_files(public_path('assets/uploads/profile/' . $user['id'] . '/' . $user['profile_photo']));
                    }
                }
            }

            User::findOrFail($user['id'])->update([
                'name' => $request->name,
                'phone_number' => $request->phone_number,
                'alternate_phone_number' => $request->alternate_phone_number,
                'profile_photo' => $profile_photo,
            ]);

            if ($image = $request->file('pan')) {
                $destinationPath = public_path('assets/uploads/profile/' . $user['id'] . '/');
                // $imageFileName = generateRandomString(16) . "." . $image->getClientOriginalExtension();
                $imageFileName = $image->getClientOriginalName();

                if (upload_files($destinationPath, $image, $imageFileName)) {
                    $pan = $imageFileName;

                    if (!empty($user['pan']) && file_exists(public_path('assets/uploads/profile/' . $user['id'] . '/' . $user['pan']))) {
                        unlink_files(public_path('assets/uploads/profile/' . $user['id'] . '/' . $user['profile_photo']));
                    }
                }
            }

            if ($image = $request->file('aadhar')) {
                $destinationPath = public_path('assets/uploads/profile/' . $user['id'] . '/');
                // $imageFileName = generateRandomString(16) . "." . $image->getClientOriginalExtension();
                $imageFileName = $image->getClientOriginalName();

                if (upload_files($destinationPath, $image, $imageFileName)) {
                    $aadhar = $imageFileName;

                    if (!empty($user['aadhar']) && file_exists(public_path('assets/uploads/profile/' . $user['id'] . '/' . $user['aadhar']))) {
                        unlink_files(public_path('assets/uploads/profile/' . $user['id'] . '/' . $user['aadhar']));
                    }
                }
            }

            Author::where('user_id', $user['id'])->update(array(
                'pan_number' => strtoupper($request->pan_number),
                'pan' => $pan,
                'aadhar' => $aadhar
            ));

            return redirect()->back()->with('success', "Profile updated successfully");
        }

        // pr($user, 1);
        return view('author.auth.update_profile', compact('title', 'user'));
    }


    public function edit_password()
    {
        $title = "Change Password";
        return view('author.auth.update_password', compact('title'));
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

            $user = Auth::guard('author')->user();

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

    public function notifications(Request $request)
    {
        $user = Auth::guard('author')->user()->toArray();

        $query = PushNotificationSentHistory::query();

        $query->where(array('user_id' => $user['id'], 'is_read' => '0'))->get();

        $total_unread_notifications = $query->count();

        $notifications = $query->take(5)->latest()->get();

        return response()->json([
            'notifications' => $notifications,
            'unreadCount' => $total_unread_notifications,
        ]);
    }

    public function bank_details(Request $request)
    {
        $title = "Bank Details";
        $user = Auth::guard('author')->user()->toArray();
        $user['author'] = Auth::guard('author')->user()->author->toArray();

        $requestData = $request->all();
        if (!empty($requestData) && $request->isMethod('post')) {
            $rules = [
                'bank_name' => 'required',
                'branch_name' => 'required',
                'account_number' => 'required',
                'ifsc_code' => 'required',
                'account_holder_name' => 'required',
                'cancelled_cheque' => 'file|mimes:jpeg,png,jpg,gif,svg|max:2048',
            ];

            $this->validate($request, $rules);

            $cancelled_cheque = $user['author']['cancelled_cheque'];

            if ($image = $request->file('cancelled_cheque')) {
                $destinationPath = public_path('assets/uploads/profile/' . $user['id'] . '/');
                // $imageFileName = generateRandomString(16) . "." . $image->getClientOriginalExtension();
                $imageFileName = $image->getClientOriginalName();

                if (upload_files($destinationPath, $image, $imageFileName)) {
                    $cancelled_cheque = $imageFileName;

                    if (!empty($user['author']['cancelled_cheque']) && file_exists(public_path('assets/uploads/profile/' . $user['id'] . '/' . $user['author']['cancelled_cheque']))) {
                        unlink_files(public_path('assets/uploads/profile/' . $user['id'] . '/' . $user['author']['cancelled_cheque']));
                    }
                }
            }

            Author::where('user_id', $user['id'])->update(array(
                'bank_name' => $request->bank_name,
                'branch_name' => $request->branch_name,
                'account_number' => $request->account_number,
                'ifsc_code' => $request->ifsc_code,
                'account_holder_name' => $request->account_holder_name,
                'cancelled_cheque' => $cancelled_cheque,
            ));
            return redirect()->back()->with('success', "Bank details updated successfully");
        }

        // pr($user, 1);
        return view('author.auth.bank_details', compact('title', 'user'));
    }

    public function address_details(Request $request)
    {
        $title = "Bank Details";
        $user = Auth::guard('author')->user()->toArray();
        $user['author'] = Auth::guard('author')->user()->author->toArray();

        $requestData = $request->all();
        if (!empty($requestData) && $request->isMethod('post')) {
            $rules = [
                'address' => 'required',
                'postal_code' => 'required',
                'state' => 'required'
            ];

            $this->validate($request, $rules);

            $requestData = $request->all();
            // pr($requestData, 1);

            Author::where('user_id', $user['id'])->update(array(
                'address' => $request->address, // Corresponding Address
                'postal_code' => $request->postal_code, // Corresponding Postal Code
                'state' => $request->state, // Corresponding State
                'permanent_address' => $request->permanent_address ?? '',
                'permanent_postal_code' => $request->permanent_postal_code ?? '',
                'permanent_state' => $request->permanent_state ?? '',
                'college_address' => $request->college_address ?? '',
                'college_postal_code' => $request->college_postal_code ?? '',
                'college_state' => $request->college_state ?? '',
            ));
            return redirect()->back()->with('success', "Address details updated successfully");
        }

        // pr($user, 1);
        return view('author.auth.address_details', compact('title', 'user'));
    }
}
