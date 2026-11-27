<?php

namespace App\Http\Controllers;

use App\Models\AwardYear;
use Illuminate\Http\Request;

class AwardController extends Controller
{
    public function index()
    {
        return response()->json(['status' => 'success', 'data' => AwardYear::with(['winners', 'gallery'])->orderBy('year', 'desc')->get()]);
    }

    public function showByYear($year)
    {
        $award = AwardYear::with(['winners', 'gallery'])->where('year', $year)->firstOrFail();
        return response()->json(['status' => 'success', 'data' => $award]);
    }

    public function adminIndex()
    {
        return response()->json(['status' => 'success', 'data' => AwardYear::with(['winners', 'gallery'])->orderBy('year', 'desc')->get()]);
    }

    public function store(Request $request)
    {
        $award = AwardYear::create($request->all());
        return response()->json(['status' => 'success', 'data' => $award], 201);
    }

    public function update(Request $request, $id)
    {
        $award = AwardYear::findOrFail($id);
        $award->update($request->all());
        return response()->json(['status' => 'success', 'data' => $award]);
    }

    public function destroy($id)
    {
        $award = AwardYear::findOrFail($id);
        $award->delete();
        return response()->json(['status' => 'success', 'message' => 'Award edition deleted']);
    }
}
