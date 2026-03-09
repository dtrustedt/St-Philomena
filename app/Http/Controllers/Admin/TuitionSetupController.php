<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FeeStructure;
use Illuminate\Http\Request;

class TuitionSetupController extends Controller
{
    public function index()
    {
        $rows = FeeStructure::latest()->paginate(30);
        return view('admin.dashboard.tuition', compact('rows'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'programme_id' => ['required', 'integer'],
            'session_id' => ['required', 'integer'],
            'term_id' => ['required', 'integer'],
            'fee_category_id' => ['required', 'integer'],
            'year_of_study' => ['required', 'integer', 'between:1,4'],
            'track_type' => ['required', 'in:standard,advanced'],
            'amount' => ['required', 'numeric', 'min:0'],
        ]);

        FeeStructure::create($data);
        return back()->with('success', 'Tuition schedule saved.');
    }
}
