<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\EmailTemplate;

class EmailTemplateController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function __construct()
    {

        $this->email_templates = resolve(EmailTemplate::class);
    }

    public function index(Request $request)
    {
        $currenturl = $request->segment(3);
        // echo $currenturl;die;

        if ($currenturl == 'all') {
            $request->session()->forget('email_template_formData');
        } else {
            $formData = $request->input('formData');
            if (empty($formData)) {
                $formData = $request->session()->get('email_template_formData');
            }
            $request->session()->put('email_template_formData', $formData);
        }

        $formData = $request->session()->get('email_template_formData', '');

        $requestData = $request->all();

        $sortBy = $requestData['sort'] ?? 'id';
        $sortOrder = $requestData['order'] ?? 'desc';

        $sorting = array(
            'sortBy' => $sortBy,
            'sortOrder' => $sortOrder
        );

        $email_templates = $this->email_templates->paginate(25, $formData, $sorting);

        $request->session()->put('email_templateLastPage', $email_templates->currentPage());

        $title = 'Manage Email Templates';

        return view('admin.emailTemplates.list', compact('email_templates', 'formData', 'sorting', 'title'));
    }

    public function edit(string $id)
    {
        $check_email_template = EmailTemplate::where('id', $id)->first();
        if (is_null($check_email_template)) {
            return redirect()->back()->with('error', 'Email Template not found');
        }

        $email_template = $check_email_template->toArray();
        $title = 'Edit Email Template';
        return view('admin.emailTemplates.edit', compact('email_template', 'title'));
    }

    public function update(Request $request, string $id)
    {
        $check_email_template = EmailTemplate::where('id', $id)->first();
        if (is_null($check_email_template)) {
            return redirect()->route('admin.email-template.list')->with('error', 'Email Template not found');
        }
        $request->validate([
            'email_name' => 'required',
            'email_subject' => 'required',
            'email_content' => 'required',
        ]);

        /* pr([
            'email_name' => $request->input('email_name'),
            'email_subject' => $request->input('email_subject'),
            'email_content' => $request->input('email_content'),
        ], 1); */

        $email_template = $check_email_template->update([
            'email_name' => $request->input('email_name'),
            'email_subject' => $request->input('email_subject'),
            'email_content' => $request->input('email_content'),
        ]);

        if ($email_template) {
            return redirect()->route('admin.email-template.list')->with('success', 'Email Template updated successfully');
        } else {
            return redirect()->back()->with('error', 'Failed to update Email Template');
        }

    }
}
