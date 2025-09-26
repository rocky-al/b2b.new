<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Provider;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ProviderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function __construct()
    {
        $this->providers = resolve(Provider::class);
    }
    public function index(Request $request)
    {
        $currenturl = $request->segment(3);
        // echo $currenturl;die;

        if ($currenturl == 'all') {
            $request->session()->forget('provider_formData');
        } else {
            $formData = $request->input('formData');
            if (empty($formData)) {
                $formData = $request->session()->get('provider_formData');
            }
            $request->session()->put('provider_formData', $formData);
        }

        $formData = $request->session()->get('provider_formData', '');

        $requestData = $request->all();

        $sortBy = $requestData['sort'] ?? 'id';
        $sortOrder = $requestData['order'] ?? 'desc';

        $sorting = array(
            'sortBy' => $sortBy,
            'sortOrder' => $sortOrder
        );

        $providers = $this->providers->paginate(25, $formData, $sorting);

        $request->session()->put('providerLastPage', $providers->currentPage());

        $title = 'Manage Providers';

        return view('admin.providers.list', compact('providers', 'formData', 'sorting', 'title'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $title = 'Add Provider';

        return view('admin.providers.add', compact('title'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:providers,name,NULL,id,deleted_at,NULL',
            'image' => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $requestData = $request->all();
        // pr($requestData, 1);

        $provider_id = Provider::create([
            'name' => $requestData['name'],
            'status' => STATUS_ACTIVATED,
        ])->id;

        $provider_upd_array = array();
        if ($image = $request->file('image')) {
            $destinationPath = 'providers/' . $provider_id . '/';
            $imageFileName = generateRandomString(16) . "." . $image->getClientOriginalExtension();

            if (upload_files($destinationPath, $image, $imageFileName)) {
                $provider_upd_array['image'] = $imageFileName;
            }
        }

        if (!empty($provider_upd_array)) {
            Provider::where('id', $provider_id)->update($provider_upd_array);
        }

        return redirect()->route('admin.provider.search')->with('success', 'Provider added successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $check_provider = Provider::where('id', $id)->first();
        if (is_null($check_provider)) {
            return redirect()->back()->with('error', 'Provider not found');
        }

        $provider = $check_provider->toArray();

        $title = 'View Provider';

        return view('admin.providers.view', compact('provider', 'title'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $check_provider = Provider::where('id', $id)->first();
        if (is_null($check_provider)) {
            return redirect()->back()->with('error', 'Provider not found');
        }

        $provider = $check_provider->toArray();

        // pr($provider, 1);

        $title = 'Edit Provider';

        return view('admin.providers.edit', compact('provider', 'title'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('providers', 'name')
                    ->ignore($id)
                    ->whereNull('deleted_at')
            ],
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $check_provider = Provider::where('id', $id)->first();
        if (is_null($check_provider)) {
            return redirect()->back()->with('error', 'Provider not found');
        }

        $provider = $check_provider->toArray();

        $requestData = $request->all();

        $providerArray = [
            'name' => $requestData['name'],
        ];

        if ($image = $request->file('image')) {
            $destinationPath = 'providers/' . $id . '/';
            $imageFileName = generateRandomString(16) . "." . $image->getClientOriginalExtension();

            if (upload_files($destinationPath, $image, $imageFileName)) {
                $providerArray['image'] = $imageFileName;
                if (!empty($provider['image'])) {
                    unlink_files('providers/' . $id . '/' . $provider['image']);
                }
            }
        }

        $provider_id = Provider::where(array('id' => $id))->update($providerArray);

        return redirect()->route('admin.provider.search')->with('success', 'Provider updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, string $id)
    {
        $check_provider = Provider::where('id', $id)->first();
        if (is_null($check_provider)) {
            return redirect()->back()->with('error', 'Provider not found');
        }

        Provider::where('id', $id)->delete();

        $providerLastPage = $request->session()->pull('providerLastPage', 1);
        return redirect()->route('admin.provider.search', ['page' => $providerLastPage])->with('success', 'Successfully deleted a provider.');
    }

    public function change_status(Request $request, string $id)
    {
        $requestData = $request->all();
        if (!empty($requestData)) {
            // pr($requestData, 1);
            $status = $requestData['status'];

            Provider::where('id', $id)->update(array('status' => $status));

            $message = STATUS_ACTIVATED;
            if ($status == '2') {
                $message = 'deactivated';
            }
            $providerLastPage = $request->session()->pull('providerLastPage', 1);
            return redirect()->route('admin.provider.search', ['page' => $providerLastPage])->with('success', 'Successfully ' . $message . ' a provider.');
        }
    }
}
