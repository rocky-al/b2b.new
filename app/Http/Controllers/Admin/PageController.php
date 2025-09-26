<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Page;

class PageController extends Controller
{
    public function __construct()
    {

        $this->pages = resolve(Page::class);
    }

    public function index(Request $request)
    {
        $currenturl = $request->segment(3);
        // echo $currenturl;die;

        if ($currenturl == 'all') {
            $request->session()->forget('page_formData');
        } else {
            $formData = $request->input('formData');
            if (empty($formData)) {
                $formData = $request->session()->get('page_formData');
            }
            $request->session()->put('page_formData', $formData);
        }

        $formData = $request->session()->get('page_formData', '');

        $requestData = $request->all();

        $sortBy = $requestData['sort'] ?? 'id';
        $sortOrder = $requestData['order'] ?? 'desc';

        $sorting = array(
            'sortBy' => $sortBy,
            'sortOrder' => $sortOrder
        );

        $pages = $this->pages->paginate(25, $formData, $sorting);

        $request->session()->put('pageLastPage', $pages->currentPage());

        $title = 'Manage pages';

        return view('admin.pages.list', compact('pages', 'formData', 'sorting', 'title'));
    }

    public function edit(string $id)
    {
        $check_page = Page::where('id', $id)->first();
        if (is_null($check_page)) {
            return redirect()->back()->with('error', 'Page not found');
        }

        $page = $check_page->toArray();
        $title = 'Edit Page';
        return view('admin.pages.edit', compact('page', 'title'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $check_page = Page::where('id', $id)->first();
        if (is_null($check_page)) {
            return redirect()->back()->with('error', 'Page not found');
        }

        $requestData = $request->all();
        if (!empty($requestData) && $request->isMethod('put')) {

            $request->validate([
                'title' => 'required|string',
                'content' => 'required|string'
            ]);

            $page_array = array(
                'title' => $requestData['title'],
                'content' => $requestData['content']
            );

            if (page::where(array('id' => $id))->update($page_array)) {
                $lastPage = $request->session()->pull('lastPage', 1);
                return redirect()->route('admin.page.search', ['page' => $lastPage])->with('success', 'You have successfully updated a page');
            } else {
                return redirect()->back()->with('error', 'Something went wrong');
            }
        }
    }
}
