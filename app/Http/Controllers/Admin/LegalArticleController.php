<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LegalArticle;
use App\Support\MediaStorage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LegalArticleController extends Controller
{
    public function index(): View
    {
        $items = LegalArticle::with('user')->latest()->paginate(10);

        return view('admin.legal-articles.index', compact('items'));
    }

    public function create(): View
    {
        return view('admin.legal-articles.form', [
            'item' => new LegalArticle(['is_published' => true]),
            'fields' => LegalArticle::LEGAL_FIELDS,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:220'],
            'author_name' => ['required', 'string', 'max:120'],
            'legal_field' => ['required', 'string', 'max:80'],
            'summary' => ['required', 'string', 'max:450'],
            'content' => ['required', 'string'],
            'reference_law' => ['nullable', 'string', 'max:255'],
            'thumbnail' => ['nullable', 'image', 'max:2048'],
            'is_published' => ['nullable', 'boolean'],
        ]);

        $isPublished = $request->boolean('is_published');

        LegalArticle::create([
            'title' => $validated['title'],
            'author_name' => $validated['author_name'],
            'legal_field' => $validated['legal_field'],
            'summary' => $validated['summary'],
            'content' => $validated['content'],
            'reference_law' => $validated['reference_law'] ?? null,
            'thumbnail' => MediaStorage::store($request->file('thumbnail'), 'legal-articles'),
            'is_published' => $isPublished,
            'published_at' => $isPublished ? now() : null,
            'user_id' => $request->user()->id,
        ]);

        return redirect()->route('admin.legal-articles.index')->with('success', 'Artikel hukum berhasil ditambahkan.');
    }

    public function edit(LegalArticle $legalArticle): View
    {
        return view('admin.legal-articles.form', [
            'item' => $legalArticle,
            'fields' => LegalArticle::LEGAL_FIELDS,
        ]);
    }

    public function update(Request $request, LegalArticle $legalArticle): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:220'],
            'author_name' => ['required', 'string', 'max:120'],
            'legal_field' => ['required', 'string', 'max:80'],
            'summary' => ['required', 'string', 'max:450'],
            'content' => ['required', 'string'],
            'reference_law' => ['nullable', 'string', 'max:255'],
            'thumbnail' => ['nullable', 'image', 'max:2048'],
            'is_published' => ['nullable', 'boolean'],
        ]);

        $thumbnail = $legalArticle->thumbnail;
        if ($request->hasFile('thumbnail')) {
            MediaStorage::delete($legalArticle->thumbnail);
            $thumbnail = MediaStorage::store($request->file('thumbnail'), 'legal-articles');
        }

        $isPublished = $request->boolean('is_published');

        $legalArticle->update([
            'title' => $validated['title'],
            'author_name' => $validated['author_name'],
            'legal_field' => $validated['legal_field'],
            'summary' => $validated['summary'],
            'content' => $validated['content'],
            'reference_law' => $validated['reference_law'] ?? null,
            'thumbnail' => $thumbnail,
            'is_published' => $isPublished,
            'published_at' => $isPublished ? ($legalArticle->published_at ?? now()) : null,
        ]);

        return redirect()->route('admin.legal-articles.index')->with('success', 'Artikel hukum berhasil diperbarui.');
    }

    public function destroy(LegalArticle $legalArticle): RedirectResponse
    {
        MediaStorage::delete($legalArticle->thumbnail);
        $legalArticle->delete();

        return redirect()->route('admin.legal-articles.index')->with('success', 'Artikel hukum berhasil dihapus.');
    }
}
