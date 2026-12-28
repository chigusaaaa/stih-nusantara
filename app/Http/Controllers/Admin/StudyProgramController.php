<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\StudyProgram;
use App\Support\MediaStorage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StudyProgramController extends Controller
{
    public function index(): View
    {
        $items = StudyProgram::orderBy('id')->paginate(10);

        return view('admin.study-programs.index', compact('items'));
    }

    public function create(): View
    {
        return view('admin.study-programs.form', ['item' => new StudyProgram]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'degree' => ['required', 'string', 'max:30'],
            'accreditation' => ['required', 'string', 'max:50'],
            'description' => ['required', 'string'],
            'career_prospects' => ['nullable', 'string'],
            'image' => ['nullable', 'image', 'max:2048'],
        ]);

        StudyProgram::create([
            ...$validated,
            'image' => MediaStorage::store($request->file('image'), 'study-programs'),
        ]);

        return redirect()->route('admin.study-programs.index')->with('success', 'Program studi berhasil ditambahkan.');
    }

    public function edit(StudyProgram $studyProgram): View
    {
        return view('admin.study-programs.form', ['item' => $studyProgram]);
    }

    public function update(Request $request, StudyProgram $studyProgram): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'degree' => ['required', 'string', 'max:30'],
            'accreditation' => ['required', 'string', 'max:50'],
            'description' => ['required', 'string'],
            'career_prospects' => ['nullable', 'string'],
            'image' => ['nullable', 'image', 'max:2048'],
        ]);

        $image = $studyProgram->image;
        if ($request->hasFile('image')) {
            MediaStorage::delete($studyProgram->image);
            $image = MediaStorage::store($request->file('image'), 'study-programs');
        }

        $studyProgram->update([
            ...$validated,
            'image' => $image,
        ]);

        return redirect()->route('admin.study-programs.index')->with('success', 'Program studi berhasil diperbarui.');
    }

    public function destroy(StudyProgram $studyProgram): RedirectResponse
    {
        MediaStorage::delete($studyProgram->image);
        $studyProgram->delete();

        return redirect()->route('admin.study-programs.index')->with('success', 'Program studi berhasil dihapus.');
    }
}
