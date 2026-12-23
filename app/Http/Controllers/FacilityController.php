<?php

namespace App\Http\Controllers;

use App\Models\Facility;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class FacilityController extends Controller
{
    public function index(Request $request): View
    {
        $category = $request->string('kategori')->trim()->toString();
        $q = $request->string('q')->trim()->toString();

        $facilities = Facility::active()
            ->when($category !== '', fn ($query) => $query->where('category', $category))
            ->when($q !== '', function ($query) use ($q): void {
                $query->where(function ($sub) use ($q): void {
                    $sub->whereLike('name', "%{$q}%")
                        ->orWhereLike('location', "%{$q}%")
                        ->orWhereLike('description', "%{$q}%");
                });
            })
            ->orderBy('sort_order')
            ->orderBy('name')
            ->paginate(6)
            ->withQueryString();

        $categories = Facility::active()
            ->select('category')
            ->distinct()
            ->orderBy('category')
            ->pluck('category');

        return view('public.facilities.index', compact('facilities', 'category', 'q', 'categories'));
    }

    public function show(string $slug): View
    {
        $facility = Facility::active()->where('slug', $slug)->firstOrFail();

        $otherFacilities = Facility::active()
            ->where('id', '!=', $facility->id)
            ->orderBy('sort_order')
            ->take(3)
            ->get();

        return view('public.facilities.show', compact('facility', 'otherFacilities'));
    }
}
