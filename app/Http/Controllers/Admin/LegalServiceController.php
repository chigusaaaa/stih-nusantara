<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LegalService;
use App\Support\MediaStorage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class LegalServiceController extends Controller
{
    public function index(): View
    {
        $items = LegalService::with('user')->latest()->paginate(10);

        return view('admin.legal-services.index', compact('items'));
    }

    public function create(): View
    {
        return view('admin.legal-services.form', [
            'item' => new LegalService(['category' => 'konsultasi', 'is_active' => true]),
            'categories' => LegalService::CATEGORIES,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'category' => ['required', Rule::in(array_keys(LegalService::CATEGORIES))],
            'summary' => ['required', 'string', 'max:400'],
            'description' => ['required', 'string'],
            'requirements' => ['required', 'string'],
            'schedule' => ['required', 'string', 'max:160'],
            'contact_info' => ['required', 'string', 'max:160'],
            'image' => ['nullable', 'image', 'max:2048'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        LegalService::create([
            'title' => $validated['title'],
            'category' => $validated['category'],
            'summary' => $validated['summary'],
            'description' => $validated['description'],
            'requirements' => $validated['requirements'],
            'schedule' => $validated['schedule'],
            'contact_info' => $validated['contact_info'],
            'image' => MediaStorage::store($request->file('image'), 'legal-services'),
            'is_active' => $request->boolean('is_active'),
            'user_id' => $request->user()->id,
        ]);

        return redirect()->route('admin.legal-services.index')->with('success', 'Layanan bantuan hukum berhasil ditambahkan.');
    }

    public function edit(LegalService $legalService): View
    {
        return view('admin.legal-services.form', [
            'item' => $legalService,
            'categories' => LegalService::CATEGORIES,
        ]);
    }

    public function update(Request $request, LegalService $legalService): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'category' => ['required', Rule::in(array_keys(LegalService::CATEGORIES))],
            'summary' => ['required', 'string', 'max:400'],
            'description' => ['required', 'string'],
            'requirements' => ['required', 'string'],
            'schedule' => ['required', 'string', 'max:160'],
            'contact_info' => ['required', 'string', 'max:160'],
            'image' => ['nullable', 'image', 'max:2048'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $image = $legalService->image;
        if ($request->hasFile('image')) {
            MediaStorage::delete($legalService->image);
            $image = MediaStorage::store($request->file('image'), 'legal-services');
        }

        $legalService->update([
            'title' => $validated['title'],
            'category' => $validated['category'],
            'summary' => $validated['summary'],
            'description' => $validated['description'],
            'requirements' => $validated['requirements'],
            'schedule' => $validated['schedule'],
            'contact_info' => $validated['contact_info'],
            'image' => $image,
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()->route('admin.legal-services.index')->with('success', 'Layanan bantuan hukum berhasil diperbarui.');
    }

    public function destroy(LegalService $legalService): RedirectResponse
    {
        MediaStorage::delete($legalService->image);
        $legalService->delete();

        return redirect()->route('admin.legal-services.index')->with('success', 'Layanan bantuan hukum berhasil dihapus.');
    }
}
