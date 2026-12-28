<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Facility;
use App\Support\MediaStorage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FacilityController extends Controller
{
    public function index(): View
    {
        $items = Facility::orderBy('id')->paginate(10);

        return view('admin.facilities.index', compact('items'));
    }

    public function create(): View
    {
        return view('admin.facilities.form', ['item' => new Facility]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'category' => ['required', 'string', 'max:60'],
            'description' => ['required', 'string'],
            'location' => ['nullable', 'string', 'max:120'],
            'image' => ['nullable', 'image', 'max:2048'],
        ]);

        Facility::create([
            ...$validated,
            'image' => MediaStorage::store($request->file('image'), 'facilities'),
        ]);

        return redirect()->route('admin.facilities.index')->with('success', 'Fasilitas berhasil ditambahkan.');
    }

    public function edit(Facility $facility): View
    {
        return view('admin.facilities.form', ['item' => $facility]);
    }

    public function update(Request $request, Facility $facility): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'category' => ['required', 'string', 'max:60'],
            'description' => ['required', 'string'],
            'location' => ['nullable', 'string', 'max:120'],
            'image' => ['nullable', 'image', 'max:2048'],
        ]);

        $image = $facility->image;
        if ($request->hasFile('image')) {
            MediaStorage::delete($facility->image);
            $image = MediaStorage::store($request->file('image'), 'facilities');
        }

        $facility->update([
            ...$validated,
            'image' => $image,
        ]);

        return redirect()->route('admin.facilities.index')->with('success', 'Fasilitas berhasil diperbarui.');
    }

    public function destroy(Facility $facility): RedirectResponse
    {
        MediaStorage::delete($facility->image);
        $facility->delete();

        return redirect()->route('admin.facilities.index')->with('success', 'Fasilitas berhasil dihapus.');
    }
}
