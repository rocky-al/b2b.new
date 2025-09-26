<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreCategoryRequest;
use App\Jobs\SendEmailJob;
use App\Jobs\SendPushNotificationJob;
use App\Models\Invitation;
use App\Models\InvitationDetail;
use App\Models\PushNotificationSentHistory;
use App\Models\Setting;
use App\Models\User;
use Auth;
use Illuminate\Http\Request;
use App\Models\Category;
use App\Mail\sendEmail;
use Illuminate\Support\Facades\Mail;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function __construct()
    {

        $this->categories = resolve(Category::class);
    }

    public function index(Request $request)
    {
        $currenturl = $request->segment(3);
        // echo $currenturl;die;

        if ($currenturl == 'all') {
            $request->session()->forget('category_formData');
        } else {
            $formData = $request->input('formData');
            if (empty($formData)) {
                $formData = $request->session()->get('category_formData');
            }
            $request->session()->put('category_formData', $formData);
        }

        $formData = $request->session()->get('category_formData', '');

        $requestData = $request->all();

        $sortBy = $requestData['sort'] ?? 'id';
        $sortOrder = $requestData['order'] ?? 'desc';

        $sorting = array(
            'sortBy' => $sortBy,
            'sortOrder' => $sortOrder
        );

        $categories = $this->categories->paginate(25, $formData, $sorting);

        $request->session()->put('categoryLastPage', $categories->currentPage());

        $title = 'Manage Author Categories';

        return view('admin.author_categories.list', compact('categories', 'formData', 'sorting', 'title'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $title = 'Add Author Category';
        return view('admin.author_categories.add', compact('title'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreCategoryRequest $request)
    {
        $requestData = $request->all();

        if (!empty($requestData)) {
            // pr($requestData, 1);

            $category_array = array(
                'name' => $requestData['name'],
                'status' => '1',
            );
            // pr($category_array, 1);

            if (Category::create($category_array)) {
                return redirect()->route('admin.category.search')->with('success', 'You have successfully added new author category');
            } else {
                return redirect()->back()->with('error', 'Something went wrong');
            }
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {

        $check_category = Category::where('id', $id)->first();
        if (is_null($check_category)) {
            return redirect()->back()->with('error', 'Category not found');
        }

        $category = $check_category->toArray();
        $title = 'View Author Category';
        return view('admin.author_categories.view', compact('category', 'title'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $check_category = Category::where('id', $id)->first();
        if (is_null($check_category)) {
            return redirect()->back()->with('error', 'Category not found');
        }

        $category = $check_category->toArray();
        $title = 'Edit Author Category';
        return view('admin.author_categories.edit', compact('category', 'title'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(StoreCategoryRequest $request, string $id)
    {
        $check_category = Category::where('id', $id)->first();
        if (is_null($check_category)) {
            return redirect()->back()->with('error', 'Category not found');
        }

        $requestData = $request->all();
        if (!empty($requestData)) {

            $category_array = array(
                'name' => $requestData['name']
            );

            if (Category::where(array('id' => $id))->update($category_array)) {
                $lastPage = $request->session()->pull('lastPage', 1);
                return redirect()->route('admin.category.search', ['page' => $lastPage])->with('success', 'You have successfully updated an category');
            } else {
                return redirect()->back()->with('error', 'Something went wrong');
            }
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, string $id)
    {
        $check_category = Category::where('id', $id)->first();
        if (is_null($check_category)) {
            return redirect()->back()->with('error', 'Category not found');
        }

        Category::where('id', $id)->delete();

        $categoryLastPage = $request->session()->pull('categoryLastPage', 1);
        return redirect()->route('admin.category.search', ['page' => $categoryLastPage])->with('success', 'Successfully deleted a category.');
    }

    public function change_status(Request $request, string $id)
    {
        $requestData = $request->all();
        if (!empty($requestData)) {
            // pr($requestData, 1);
            $status = $requestData['status'];

            Category::where('id', $id)->update(array('status' => $status));

            $message = 'activated';
            if ($status == '2') {
                $message = 'deactivated';
            }
            $categoryLastPage = $request->session()->pull('categoryLastPage', 1);
            return redirect()->route('admin.category.search', ['page' => $categoryLastPage])->with('success', 'Successfully ' . $message . ' a category.');
        }
    }



    public function manuscript_submission_request(Request $request)
    {
        /* $id = $request->route('category_id') ?? $request->input('category_id');

        // $check_author = User::where('id', $id)->where('user_type', AUTHOR)->has('author')->with('author')->has('author_category')->with('author_category')->first();
        $check_category = Category::where('id', $id)->where('status', '1')->first();
        if (is_null($check_category)) {
            return redirect()->back()->with('error', 'Category not found');
        }

        $category = $check_category->toArray(); */

        $requestData = $request->all();
        // pr($requestData, 1);

        $check_author = User::where('user_type', AUTHOR)
            ->has('author')
            ->with('author')
            /* ->whereHas('author_category', function ($query) use ($category) {
                $query->where('category_id', $category['id']);
            }) */
            ->with('author_category')
            ->get();

        if (empty($check_author->toArray())) {
            return redirect()->route('admin.category.search')->with('error', "No author found!");
        }

        $authors = $check_author->toArray();

        // pr($authors, 1);

        $setting = Setting::first();

        $invitation_array = array(
            'title' => $requestData['title'],
            'body' => $requestData['body'],
        );

        $invitation_id = Invitation::create($invitation_array)->id;

        /* $notificationArray['notification_type'] = 'manuscript_submission_request';
        $notificationArray['invitation_id'] = $invitation_id;
        $notificationArray['category_id'] = $category['id'];
        $notificationArray['admin_id'] = Auth::guard('admin')->user()->id;
        $notificationArray['category_name'] = $category['name'];
        $notificationArray['body'] = $requestData['body'];

        SendPushNotificationJob::dispatch($authors, $notificationArray);
        SendEmailJob::dispatch($authors, $notificationArray); */

        foreach ($authors as $author) {

            $invitation_detail_array = array(
                'type' => $requestData['type'],
                'invitation_id' => $invitation_id,
                'user_id' => $author['id'],
                'admin_id' => Auth::guard('admin')->user()->id,
                // 'category_id' => $category['id'],
                'status' => '0',
            );

            InvitationDetail::create($invitation_detail_array);

            $notification_array = array(
                'user_id' => $author['id'],
                // 'message' => 'We hope this message finds you well. As an esteemed author in the ' . $category["name"] . ' category, we are  inviting you to submit your latest research manuscript for potential publication in our upcoming issue.',
                'message' => $requestData['body'],
                'type' => 'manuscript_submission_request',
                'invitation_id' => $invitation_id,
            );

            PushNotificationSentHistory::create($notification_array);

            $mail_data['author_name'] = $author['name'];
            // $mail_data['category_name'] = $category['name'];
            $mail_data['category_name'] = "";
            $mail_data['submission_deadline'] = '';
            $mail_data['submission_link'] = ($requestData['type'] == 'book') ? route('author.book.add', ['invitation_id' => $invitation_id]) : route('author.journal.add', ['invitation_id' => $invitation_id]);
            $mail_data['guidelines_link'] = '';
            $mail_data['support_email'] = $setting->email;

            $subject = "Manuscript Submission Request";

            $mail_data['email_type'] = ($requestData['type'] == 'book') ? EMAIL_TEMPLATE_MANUSCRIPT_SUBMISSION_REQUEST: EMAIL_TEMPLATE_JOURNAL_SUBMISSION_REQUEST;
            $viewPage = 'admin.includes.mails.send_book_mail';
            // $viewPage = 'admin.includes.mails.manuscript_submission_request';

            Mail::to($author['email'])->send(new sendEmail($mail_data, $subject, $viewPage));
        }

        return redirect()->back()->with('success', "Invitation send successfully.");
    }
}
