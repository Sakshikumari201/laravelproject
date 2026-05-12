<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Hearing;
use App\Models\CourtCase;
use Illuminate\Http\Request;

class HearingController extends Controller
{
    public function adjourn(Request $request, Hearing $hearing)
    {
        $hearing->update([
            'status' => 'adjourned',
            'adjourned_count' => $hearing->adjourned_count + 1,
            'notes' => $hearing->notes . "\nAdjourned on " . now()->toDateString() . ": " . $request->reason,
        ]);

        return back()->with('success', 'Hearing adjourned.');
    }

    public function updateAttendance(Request $request, Hearing $hearing)
    {
        $hearing->update(['attendance_logged' => true]);
        return back()->with('success', 'Attendance logged.');
    }

    public function causeList()
    {
        $hearings = Hearing::with('case')
            ->where('hearing_date', now()->toDateString())
            ->orderBy('start_time')
            ->get();
            
        return view('hearings.cause-list', compact('hearings'));
    }
}
