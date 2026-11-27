<?php

namespace App\Http\Controllers;

use App\Models\Enquiry;
use Illuminate\Http\Request;

class EnquiryController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:50',
            'email' => 'nullable|email',
            'type' => 'required|in:general,publishing,course,order',
            'subject' => 'nullable|string',
            'message' => 'required|string',
        ]);

        $enquiry = Enquiry::create($validated);
        return response()->json(['status' => 'success', 'message' => 'Enquiry submitted successfully', 'data' => $enquiry], 201);
    }

    public function index()
    {
        return response()->json(['status' => 'success', 'data' => Enquiry::orderBy('id', 'desc')->get()]);
    }

    public function updateStatus(Request $request, $id)
    {
        $enquiry = Enquiry::findOrFail($id);
        $enquiry->update(['status' => $request->get('status', 'read')]);
        return response()->json(['status' => 'success', 'data' => $enquiry]);
    }

    public function destroy($id)
    {
        $enquiry = Enquiry::findOrFail($id);
        $enquiry->delete();
        return response()->json(['status' => 'success', 'message' => 'Enquiry deleted']);
    }
}
