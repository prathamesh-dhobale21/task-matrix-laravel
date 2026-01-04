<?php

namespace App\Http\Controllers;

use App\Models\Lead;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class LeadController extends Controller
{
    public function index()
    {
        $leads = Lead::orderBy('created_at', 'desc')->paginate(20);
        return view('dashboard', compact('leads'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|digits:10',
            'message' => 'nullable|string',
            'attachment' => 'nullable|file|mimes:pdf,csv,doc,docx|max:10240'
        ]);

        try {
            if ($request->hasFile('attachment')) {
                $path = $request->file('attachment')->store('attachments', 'public');
                $data['attachment'] = $path;
            }

            Lead::create($data);
            return back()->with('success', 'Thanks for your message! We will get back to you soon.');
        } catch (\Exception $e) {
            Log::error('Lead store error: '.$e->getMessage(), ['exception' => $e]);
            $msg = config('app.debug') ? 'Unable to save your message: '.$e->getMessage() : 'Unable to save your message. Please try again.';
            return back()->with('error', $msg);
        }
    }

    public function create()
    {
        return view('lead.create');
    }

    public function edit(Lead $lead)
    {
        return view('lead.edit', compact('lead'));
    }

    public function update(Request $request, Lead $lead)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|digits:10',
            'message' => 'nullable|string',
            'attachment' => 'nullable|file|mimes:pdf,csv,doc,docx|max:10240'
        ]);
        if ($request->hasFile('attachment')) {
            $path = $request->file('attachment')->store('attachments', 'public');
            $data['attachment'] = $path;
        }

        $lead->update($data);
        return redirect()->route('leads.index')->with('success', 'Lead updated successfully.');
    }

    public function destroy(Lead $lead)
    {
        $lead->delete();
        return redirect()->route('leads.index')->with('success', 'Lead deleted successfully.');
    }
}
