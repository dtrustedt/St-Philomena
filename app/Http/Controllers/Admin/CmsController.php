<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Page;
use Illuminate\Http\Request;

class CmsController extends Controller
{
    public function index()
    {
        $pages = Page::paginate(20);
        return view('admin.cms.pages', compact('pages'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => ['required', 'string'],
            'slug' => ['required', 'string'],
            'content' => ['required', 'string'],
            'meta_title' => ['nullable', 'string'],
            'meta_description' => ['nullable', 'string'],
        ]);

        Page::updateOrCreate(['slug' => $data['slug']], $data);

        return back()->with('success', 'Page saved.');
    }
}
