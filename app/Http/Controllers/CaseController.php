<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\CourtCase;
use App\Models\Hearing;
use App\Models\Document;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class CaseController extends Controller
{
    public function index()
    {
        $cases = CourtCase::with(['judge', 'registrar'])->latest()->paginate(10);
        return view('cases.index', compact('cases'));
    }

    public function create()
    {
        return view('cases.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'case_number' => 'required|unique:cases',
            'title' => 'required',
            'type' => 'required',
            'priority' => 'required|in:normal,urgent,priority',
            'category' => 'nullable',
            'description' => 'nullable',
        ]);

        $validated['registered_by'] = Auth::id();
        $validated['status'] = 'pending';
        $validated['last_activity_at'] = now();

        CourtCase::create($validated);

        return redirect()->route('dashboard')->with('success', 'Case registered successfully.');
    }

    public function show(CourtCase $case)
    {
        $case->load(['hearings', 'documents', 'judge', 'tasks.assignee', 'notices']);
        $users = \App\Models\User::all();
        return view('cases.show', compact('case', 'users'));
    }

    public function uploadDocument(Request $request, CourtCase $case)
    {
        $request->validate(['document' => 'required|file|mimes:pdf,doc,docx,jpg,png|max:10240']);

        $path = $request->file('document')->store('case-documents');

        Document::create([
            'case_id' => $case->id,
            'user_id' => Auth::id(),
            'name' => $request->file('document')->getClientOriginalName(),
            'path' => $path,
            'file_type' => $request->file('document')->getClientMimeType(),
            'category' => $request->category ?? 'General',
        ]);

        return back()->with('success', 'Document uploaded.');
    }

    public function scheduleHearing(Request $request, CourtCase $case)
    {
        $validated = $request->validate([
            'hearing_date' => 'required|date',
            'start_time' => 'required',
            'end_time' => 'required',
            'hearing_type' => 'required',
        ]);

        $case->hearings()->create($validated);

        return back()->with('success', 'Hearing scheduled.');
    }
}
