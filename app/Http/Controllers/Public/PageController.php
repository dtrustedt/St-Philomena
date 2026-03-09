<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Models\Page;

class PageController extends Controller
{
    public function home()
    {
        $home = Page::where('slug', 'home')->first();
        $announcements = Announcement::latest()->limit(5)->get();

        return view('public.home', compact('home', 'announcements'));
    }

    public function about() { return $this->page('about'); }
    public function hospital() { return $this->page('hospital-services'); }
    public function midwifery() { return $this->page('school-of-midwifery'); }
    public function nursing() { return $this->page('college-of-nursing-sciences'); }
    public function admissions() { return $this->page('admissions'); }
    public function contact() { return $this->page('contact'); }

    public function news()
    {
        $posts = \App\Models\Post::published()->paginate(12);

        return view('public.news', compact('posts'));
    }

    private function page(string $slug)
    {
        $page = Page::where('slug', $slug)->firstOrFail();
        return view('public.page', compact('page'));
    }
}
