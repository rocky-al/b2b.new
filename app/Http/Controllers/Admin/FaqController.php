<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreFaqRequest;
use App\Models\Category;
use Illuminate\Http\Request;
use App\Models\Faq;

class FaqController extends Controller
{
    /**
     * Display a listing of the resource.
     */

    public function __construct()
    {

        $this->faq = resolve(Faq::class);
    }
    public function index(Request $request)
    {
        $currenturl = $request->segment(3);
        // echo $currenturl;die;

        if ($currenturl == 'all') {
            $request->session()->forget('faq_formData');
        } else {
            $formData = $request->input('formData');
            if (empty($formData)) {
                $formData = $request->session()->get('faq_formData');
            }
            $request->session()->put('faq_formData', $formData);
        }

        $formData = $request->session()->get('faq_formData', '');

        $requestData = $request->all();

        $sortBy = $requestData['sort'] ?? 'id';
        $sortOrder = $requestData['order'] ?? 'desc';

        $sorting = array(
            'sortBy' => $sortBy,
            'sortOrder' => $sortOrder
        );

        $faqs = $this->faq->paginate(25, $formData, $sorting);

        $request->session()->put('faqLastPage', $faqs->currentPage());

        $categories = Category::where('status', '1')->get();

        $categories = $categories->isNotEmpty() ? $categories->toArray() : array();

        $title = 'Manage Faqs';

        return view('admin.faqs.list', compact('faqs', 'formData', 'sorting', 'categories', 'title'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $title = 'Add Faq';

        $categories = Category::where('status', '1')->get();

        $categories = $categories->isNotEmpty() ? $categories->toArray() : array();

        return view('admin.faqs.add', compact('title', 'categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreFaqRequest $request)
    {
        $requestData = $request->all();
        // pr($requestData,1);
        Faq::create([
            'category_id' => $requestData['category_id'],
            'question' => $requestData['question'],
            'answer' => $requestData['answer'],
        ]);

        return redirect()->route('admin.faq.search')->with('success', 'FAQ added successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $check_faq = Faq::where('id', $id)->with('category')->first();
        if (is_null($check_faq)) {
            return redirect()->back()->with('error', 'FAQ not found');
        }

        $faq = $check_faq->toArray();

        $title = 'View Faq';

        return view('admin.faqs.view', compact('faq', 'title'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {

        $check_faq = Faq::where('id', $id)->first();
        if (is_null($check_faq)) {
            return redirect()->back()->with('error', 'FAQ not found');
        }

        $faq = $check_faq->toArray();

        $title = 'Edit Faq';

        $categories = Category::where('status', '1')->get();

        $categories = $categories->isNotEmpty() ? $categories->toArray() : array();

        return view('admin.faqs.edit', compact('faq', 'title', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(StoreFaqRequest $request, string $id)
    {
        $check_faq = Faq::where('id', $id)->first();
        if (is_null($check_faq)) {
            return redirect()->back()->with('error', 'FAQ not found');
        }

        $faq = $check_faq->toArray();

        $requestData = $request->all();
        Faq::where(array('id' => $id))->update([
            'category_id' => $requestData['category_id'],
            'question' => $requestData['question'],
            'answer' => $requestData['answer'],
        ]);

        return redirect()->route('admin.faq.search')->with('success', 'FAQ updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, string $id)
    {
        $check_faq = Faq::where('id', $id)->first();
        if (is_null($check_faq)) {
            return redirect()->back()->with('error', 'FAQ not found');
        }

        Faq::where('id', $id)->delete();

        $faqLastPage = $request->session()->pull('faqLastPage', 1);
        return redirect()->route('admin.faq.search', ['page' => $faqLastPage])->with('success', 'Successfully deleted a faq.');
    }

    public function change_status(Request $request, string $id)
    {
        $requestData = $request->all();
        if (!empty($requestData)) {
            // pr($requestData, 1);
            $status = $requestData['status'];

            Faq::where('id', $id)->update(array('status' => $status));

            $message = 'activated';
            if ($status == 0) {
                $message = 'deactivated';
            }
            $faqLastPage = $request->session()->pull('faqLastPage', 1);
            return redirect()->route('admin.faq.search', ['page' => $faqLastPage])->with('success', 'Successfully ' . $message . ' a faq.');
        }
    }
}
