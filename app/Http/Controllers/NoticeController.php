<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Notice;
use App\Models\CourtCase;
use Illuminate\Http\Request;

class NoticeController extends Controller
{
    public function store(Request $request, CourtCase $case)
    {
        $validated = $request->validate([
            'type' => 'required',
            'content' => 'required',
        ]);

        $case->notices()->create($validated);

        return back()->with('success', 'Notice issued successfully.');
    }
}
