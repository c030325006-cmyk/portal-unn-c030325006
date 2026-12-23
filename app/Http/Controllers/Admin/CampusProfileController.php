<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCampusProfileRequest;
use App\Models\CampusProfile;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CampusProfileController extends Controller
{
    public function index(Request $request): View
    {
        $section = $request->string('section')->trim()->toString();

        $profiles = CampusProfile::query()
            ->when(array_key_exists($section, CampusProfile::SECTIONS), fn ($query) => $query->where('section', $section))
            ->orderBy('section')
            ->orderBy('sort_order')
            ->paginate(12)
            ->withQueryString();

        $sections = CampusProfile::SECTIONS;

        return view('admin.campus-profiles.index', compact('profiles', 'section', 'sections'));
    }

    public function create(): View
    {
        $profile = new CampusProfile([
            'section' => 'hero',
            'is_active' => true,
            'sort_order' => 0,
        ]);

        return view('admin.campus-profiles.form', [
            'profile' => $profile,
            'sections' => CampusProfile::SECTIONS,
        ]);
    }

    public function store(StoreCampusProfileRequest $request): RedirectResponse
    {
        CampusProfile::create($this->prepareAttributes($request));

        return redirect()->route('admin.campus-profiles.index')
            ->with('success', 'Konten profil/beranda kampus berhasil ditambahkan.');
    }

    public function edit(CampusProfile $campusProfile): View
    {
        return view('admin.campus-profiles.form', [
            'profile' => $campusProfile,
            'sections' => CampusProfile::SECTIONS,
        ]);
    }

    public function update(StoreCampusProfileRequest $request, CampusProfile $campusProfile): RedirectResponse
    {
        $campusProfile->update($this->prepareAttributes($request, $campusProfile));

        return redirect()->route('admin.campus-profiles.index')
            ->with('success', 'Konten profil/beranda kampus berhasil diperbarui.');
    }

    public function destroy(CampusProfile $campusProfile): RedirectResponse
    {
        $this->deleteStoredFile($campusProfile->image_path);
        $campusProfile->delete();

        return redirect()->route('admin.campus-profiles.index')
            ->with('success', 'Konten profil/beranda kampus berhasil dihapus.');
    }

    private function prepareAttributes(StoreCampusProfileRequest $request, ?CampusProfile $existing = null): array
    {
        $data = $request->safe()->only([
            'section',
            'key_name',
            'title',
            'subtitle',
            'content',
            'person_name',
            'person_role',
            'button_text',
            'button_url',
        ]);

        $data['sort_order'] = (int) $request->input('sort_order', 0);
        $data['is_active'] = $request->boolean('is_active');

        if ($request->hasFile('image')) {
            if ($existing) {
                $this->deleteStoredFile($existing->image_path);
            }
            $data['image_path'] = $request->file('image')->store('campus-profiles', config('filesystems.default'));
        }

        return $data;
    }

    private function deleteStoredFile(?string $path): void
    {
        if (filled($path) && ! str_starts_with($path, '/') && ! str_starts_with($path, 'http')) {
            Storage::disk(config('filesystems.default'))->delete($path);
        }
    }
}
