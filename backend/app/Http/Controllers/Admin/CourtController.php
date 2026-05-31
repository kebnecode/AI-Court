<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Court;
use Illuminate\Http\Request;

class CourtController extends Controller
{
    public function index()
    {
        $courts = Court::latest()->paginate(20);
        return view('admin.courts.index', compact('courts'));
    }

    public function create()
    {
        return view('admin.courts.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'jurisdiction' => 'required|string|max:100',
            'location' => 'required|string|max:255',
            'type' => 'required|in:Supreme Court,Court of Appeal,Federal High Court,State High Court,Magistrate Court,Customary Court,Sharia Court',
            'description' => 'nullable|string',
            'phone' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
        ]);

        Court::create($validated);

        return redirect()->route('admin.courts.index')->with('success', 'Court created successfully');
    }

    public function edit(Court $court)
    {
        return view('admin.courts.edit', compact('court'));
    }

    public function update(Request $request, Court $court)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'jurisdiction' => 'required|string|max:100',
            'location' => 'required|string|max:255',
            'type' => 'required|in:Supreme Court,Court of Appeal,Federal High Court,State High Court,Magistrate Court,Customary Court,Sharia Court',
            'description' => 'nullable|string',
            'phone' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'is_active' => 'boolean',
        ]);

        $court->update($validated);

        return redirect()->route('admin.courts.index')->with('success', 'Court updated successfully');
    }

    public function destroy(Court $court)
    {
        $court->delete();
        return redirect()->route('admin.courts.index')->with('success', 'Court deleted successfully');
    }
}
