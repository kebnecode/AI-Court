<?php

namespace App\Http\Controllers;

use App\Models\CaseModel;
use App\Models\Court;
use App\Models\User;
use App\Models\Party;
use App\Services\EmailService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CaseController extends Controller
{
    public function index()
    {
        $query = CaseModel::with(['court', 'judge', 'filedBy']);

        if (!auth()->user()->isAdmin()) {
            $query->where('filed_by', auth()->id());
        }

        if (request('status')) {
            $query->where('status', request('status'));
        }

        if (request('search')) {
            $query->where(function($q) {
                $q->where('title', 'like', '%' . request('search') . '%')
                  ->orWhere('case_number', 'like', '%' . request('search') . '%');
            });
        }

        $cases = $query->latest()->paginate(20);
        return view('cases.index', compact('cases'));
    }

    public function create()
    {
        $courts = Court::where('is_active', true)->get();
        $judges = User::where('role', 'judge')->where('is_active', true)->get();
        return view('cases.create', compact('courts', 'judges'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'court_id' => 'required|exists:courts,id',
            'assigned_judge_id' => 'nullable|exists:users,id',
            'priority' => 'required|in:low,medium,high,urgent',
            'filing_date' => 'required|date',
            'hearing_date' => 'nullable|date|after:filing_date',
            'notes' => 'nullable|string',
        ]);

        $validated['case_number'] = 'NG-' . date('Y') . '-' . Str::upper(Str::random(8));
        $validated['filed_by'] = auth()->id();
        $validated['status'] = 'filed';

        $case = CaseModel::create($validated);

        // Log activity
        auth()->user()->activities()->create([
            'action' => 'case_created',
            'description' => 'Created new case: ' . $case->case_number,
            'ip_address' => $request->ip(),
        ]);

        // Send email notification
        EmailService::sendCaseFiled($case, auth()->user());

        return redirect()->route('cases.index')->with('success', 'Case filed successfully. Confirmation email sent!');
    }

    public function show(CaseModel $case)
    {
        $case->load(['court', 'judge', 'filedBy', 'documents', 'hearings', 'parties', 'evidence', 'judgments']);
        return view('cases.show', compact('case'));
    }

    public function edit(CaseModel $case)
    {
        $courts = Court::where('is_active', true)->get();
        $judges = User::where('role', 'judge')->where('is_active', true)->get();
        return view('cases.edit', compact('case', 'courts', 'judges'));
    }

    public function update(Request $request, CaseModel $case)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'court_id' => 'required|exists:courts,id',
            'assigned_judge_id' => 'nullable|exists:users,id',
            'status' => 'required|in:filed,pending,in_progress,under_review,closed,appealed',
            'priority' => 'required|in:low,medium,high,urgent',
            'filing_date' => 'required|date',
            'hearing_date' => 'nullable|date',
            'notes' => 'nullable|string',
        ]);

        $case->update($validated);

        auth()->user()->activities()->create([
            'action' => 'case_updated',
            'description' => 'Updated case: ' . $case->case_number,
            'ip_address' => $request->ip(),
        ]);

        return redirect()->route('cases.index')->with('success', 'Case updated successfully');
    }
}
