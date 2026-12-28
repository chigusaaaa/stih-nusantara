<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Models\Facility;
use App\Models\LegalArticle;
use App\Models\LegalService;
use App\Models\News;
use App\Models\StudyProgram;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        return view('admin.dashboard', [
            'stats' => [
                'news' => News::count(),
                'announcements' => Announcement::count(),
                'legal_services' => LegalService::count(),
                'legal_articles' => LegalArticle::count(),
                'study_programs' => StudyProgram::count(),
                'facilities' => Facility::count(),
                'users' => User::count(),
            ],
            'recentServices' => LegalService::latest()->take(5)->get(),
            'recentArticles' => LegalArticle::latest()->take(5)->get(),
        ]);
    }
}
