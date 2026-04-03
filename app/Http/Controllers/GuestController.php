<?php

namespace App\Http\Controllers;

use App\Models\News;
use App\Models\Announcement;
use App\Models\Achievement;
use App\Models\WorkProgram;
use App\Models\Gallery;
use App\Models\Division;
use App\Models\Member;
use App\Models\VisionMission;

class GuestController extends Controller
{
    public function dashboard()
    {
        $news = News::latest()->take(3)->get();
        $announcements = Announcement::latest()->take(3)->get();
        $achievements = Achievement::latest()->take(3)->get();
        
        return view('guest.welcome', [
            'news' => $news,
            'announcements' => $announcements,
            'achievements' => $achievements
        ]);
    }

    public function news()
    {
        $news = News::latest()->paginate(12);
        return view('guest.news', ['news' => $news]);
    }

    public function newsDetail($id)
    {
        $news = News::findOrFail($id);
        $relatedNews = News::where('id', '!=', $id)->latest()->take(3)->get();
        return view('guest.news-detail', ['news' => $news, 'relatedNews' => $relatedNews]);
    }

    public function announcements()
    {
        $announcements = Announcement::latest()->paginate(12);
        return view('guest.announcements', ['announcements' => $announcements]);
    }

    public function visionMission()
    {
        $visionMission = VisionMission::first() ?? new VisionMission();
        return view('guest.vision-mission', ['visionMission' => $visionMission]);
    }

    public function structure()
    {
        $divisions = Division::with('members')->get();
        $members = Member::with('division')->get();
        return view('guest.structure', ['divisions' => $divisions, 'members' => $members]);
    }

    public function gallery()
    {
        $galleries = Gallery::latest()->paginate(12);
        return view('guest.gallery', ['galleries' => $galleries]);
    }

    public function achievements()
    {
        $achievements = Achievement::latest()->paginate(12);
        return view('guest.achievements', ['achievements' => $achievements]);
    }

    public function workPrograms()
    {
        $programs = WorkProgram::latest()->paginate(12);
        return view('guest.work-programs', ['programs' => $programs]);
    }

    public function structureDivision($id)
    {
        $division = Division::with('members')->findOrFail($id);
        
        // Separate ketua, wakil, and other members
        $ketua = $division->members->where('position_level', 'ketua')->first();
        $wakil = $division->members->where('position_level', 'wakil')->first();
        $members = $division->members->whereNotIn('position_level', ['ketua', 'wakil'])->sortBy('position_level');
        
        return view('guest.structure-division', [
            'division' => $division,
            'ketua' => $ketua,
            'wakil' => $wakil,
            'members' => $members
        ]);
    }
}