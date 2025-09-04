<?php
namespace App\Http\Controllers;

use App\Http\Requests\FilterRequest;
use App\Models\Profile;
use App\Services\ProfileService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Inertia\Inertia;

class ProfileController extends Controller {
    public function __construct(private ProfileService $profileService) {}
    /**
     * Display a listing of the resource.
     */
    public function index(FilterRequest $request) {
        $data     = $request->validated();
        $profiles = $this->profileService->index($data);
        return Inertia::render('profiles/Index', [
            'profiles' => $profiles,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create() {
        return Inertia::render('profiles/Create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request) {
        $data = $request->validate([
            'name'            => 'required|string|max:255',
            'profile_path'    => 'required|string|max:255',
            'status'          => 'required|string|max:255',
            'additional_data' => 'nullable|string|max:255',
        ]);
        $data['slug']   = Str::slug($data['name']);
        $data['status'] = $data['status'] === 'active' ? true : false;
        $profile        = $this->profileService->store($data);
        return redirect()->route('profiles.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id) {
        $profile = Profile::find($id);
        return Inertia::render('profiles/Show', [
            'profile' => $profile,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id) {
        $profile = Profile::find($id);
        return Inertia::render('profiles/Edit', [
            'profile' => $profile,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id) {
        $profile = Profile::find($id);
        $profile->update($request->all());
        return redirect()->route('profiles.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id) {
        $this->profileService->destroy($id);
        return redirect()->route('profiles.index');
    }
}
