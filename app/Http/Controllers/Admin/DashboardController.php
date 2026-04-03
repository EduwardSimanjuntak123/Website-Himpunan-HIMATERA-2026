<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\News;
use App\Models\Announcement;
use App\Models\Achievement;
use App\Models\Gallery;
use App\Models\WorkProgram;
use App\Models\Division;
use App\Models\Member;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'news' => News::count(),
            'announcements' => Announcement::count(),
            'achievements' => Achievement::count(),
            'galleries' => Gallery::count(),
            'workPrograms' => WorkProgram::count(),
            'divisions' => Division::count(),
            'members' => Member::count(),
        ];

        $recentNews = News::latest()->take(5)->get();
        $recentAnnouncements = Announcement::latest()->take(5)->get();

        return view('admin.dashboard', [
            'stats' => $stats,
            'recentNews' => $recentNews,
            'recentAnnouncements' => $recentAnnouncements
        ]);
    }
}
