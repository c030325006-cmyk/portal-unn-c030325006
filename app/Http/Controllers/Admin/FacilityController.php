<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreFacilityRequest;
use App\Models\Facility;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class FacilityController extends Controller
{
    public function index(Request $request): View
    {
        $q = $request->string('q')->trim()->toString();

        $facilities = Facility::query()
            ->when($q !== '', function ($query) use ($q): void {
                $query->where(function ($sub) use ($q): void {
                    $sub->whereLike('name', "%{$q}%")
                        ->orWhereLike('category', "%{$q}%")
                        ->orWhereLike('location', "%{$q}%");
                });
            })
            ->orderBy('sort_order')
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('admin.facilities.index', compact('facilities', 'q'));
    }

    public function create(): View
    {
        $facility = new Facility([
            'is_active' => true,
            'sort_order' => 0,
        ]);

        return view('admin.facilities.form', compact('facility'));
    }

    public function store(StoreFacilityRequest $request): RedirectResponse
    {
        Facility::create($this->prepareAttributes($request));

        return redirect()->route('admin.facilities.index')
            ->with('success', 'Fasilitas kampus berhasil ditambahkan.');
    }

    public function edit(Facility $facility): View
    {
        return view('admin.facilities.form', compact('facility'));
    }

    public function update(StoreFacilityRequest $request, Facility $facility): RedirectResponse
    {
        $facility->update($this->prepareAttributes($request, $facility));

        return redirect()->route('admin.facilities.index')
            ->with('success', 'Fasilitas kampus berhasil diperbarui.');
    }

    public function destroy(Facility $facility): RedirectResponse
    {
        $this->deleteStoredFile($facility->image_path);
        $facility->delete();

        return redirect()->route('admin.facilities.index')
            ->with('success', 'Fasilitas kampus berhasil dihapus.');
    }

    private function prepareAttributes(StoreFacilityRequest $request, ?Facility $existing = null): array
    {
        $data = $request->safe()->only([
            'name',
            'category',
            'location',
            'capacity',
            'description',
        ]);

        $data['slug'] = Facility::generateUniqueSlug(
            $data['name'],
            $request->input('slug'),
            $existing?->id
        );
        $data['sort_order'] = (int) $request->input('sort_order', 0);
        $data['is_active'] = $request->boolean('is_active');

        if ($request->hasFile('image')) {
            if ($existing) {
                $this->deleteStoredFile($existing->image_path);
            }
            $data['image_path'] = $request->file('image')->store('facilities', config('filesystems.default'));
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
