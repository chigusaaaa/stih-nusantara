<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\Facility;
use App\Models\LegalArticle;
use App\Models\LegalService;
use App\Models\News;
use App\Models\StudyProgram;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PublicController extends Controller
{
    public function home(): View
    {
        return view('public.home', [
            'latestNews' => News::published()->latest('published_at')->latest()->take(3)->get(),
            'latestAnnouncements' => Announcement::published()->latest('published_at')->latest()->take(4)->get(),
            'studyPrograms' => StudyProgram::orderBy('id')->take(3)->get(),
            'facilities' => Facility::orderBy('id')->take(4)->get(),
            'legalServices' => LegalService::active()->latest()->take(3)->get(),
            'legalArticles' => LegalArticle::published()->latest('published_at')->latest()->take(3)->get(),
        ]);
    }

    public function profile(): View
    {
        return view('public.profile');
    }

    public function studyPrograms(): View
    {
        return view('public.study-programs', [
            'studyPrograms' => StudyProgram::orderBy('id')->paginate(6),
        ]);
    }

    public function facilities(): View
    {
        return view('public.facilities', [
            'facilities' => Facility::orderBy('id')->paginate(8),
        ]);
    }

    public function newsIndex(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));

        $news = News::published()
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($sub) use ($search): void {
                    $sub->where('title', 'like', "%{$search}%")
                        ->orWhere('excerpt', 'like', "%{$search}%");
                });
            })
            ->latest('published_at')
            ->latest()
            ->paginate(6)
            ->withQueryString();

        return view('public.news.index', compact('news', 'search'));
    }

    public function newsShow(string $slug): View
    {
        $item = News::published()->where('slug', $slug)->firstOrFail();
        $related = News::published()->whereKeyNot($item->id)->latest('published_at')->take(3)->get();

        return view('public.news.show', compact('item', 'related'));
    }

    public function announcementsIndex(): View
    {
        $announcements = Announcement::published()
            ->latest('published_at')
            ->latest()
            ->paginate(8);

        return view('public.announcements.index', compact('announcements'));
    }

    public function announcementsShow(string $slug): View
    {
        $item = Announcement::published()->where('slug', $slug)->firstOrFail();

        return view('public.announcements.show', compact('item'));
    }

    public function legalServicesIndex(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $category = trim((string) $request->query('category', ''));

        $services = LegalService::active()
            ->when($category !== '' && array_key_exists($category, LegalService::CATEGORIES), function ($query) use ($category): void {
                $query->where('category', $category);
            })
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($sub) use ($search): void {
                    $sub->where('title', 'like', "%{$search}%")
                        ->orWhere('summary', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(6)
            ->withQueryString();

        return view('public.legal-services.index', [
            'services' => $services,
            'search' => $search,
            'category' => $category,
            'categories' => LegalService::CATEGORIES,
        ]);
    }

    public function legalServicesShow(string $slug): View
    {
        $service = LegalService::active()->where('slug', $slug)->firstOrFail();
        $others = LegalService::active()->whereKeyNot($service->id)->latest()->take(3)->get();

        return view('public.legal-services.show', compact('service', 'others'));
    }

    public function legalArticlesIndex(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $field = trim((string) $request->query('field', ''));

        $articles = LegalArticle::published()
            ->when($field !== '', fn ($query) => $query->where('legal_field', $field))
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($sub) use ($search): void {
                    $sub->where('title', 'like', "%{$search}%")
                        ->orWhere('summary', 'like', "%{$search}%")
                        ->orWhere('author_name', 'like', "%{$search}%");
                });
            })
            ->latest('published_at')
            ->latest()
            ->paginate(6)
            ->withQueryString();

        return view('public.legal-articles.index', [
            'articles' => $articles,
            'search' => $search,
            'field' => $field,
            'fields' => LegalArticle::LEGAL_FIELDS,
        ]);
    }

    public function legalArticlesShow(string $slug): View
    {
        $article = LegalArticle::published()->where('slug', $slug)->firstOrFail();
        $related = LegalArticle::published()->whereKeyNot($article->id)->latest('published_at')->take(3)->get();

        return view('public.legal-articles.show', compact('article', 'related'));
    }
}
