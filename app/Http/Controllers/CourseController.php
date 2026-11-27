<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    public function index()
    {
        return response()->json(['status' => 'success', 'data' => Course::with(['modules.topics', 'faqs'])->get()]);
    }

    public function show($slug)
    {
        $course = Course::with(['modules.topics', 'faqs'])->where('slug', $slug)->firstOrFail();
        return response()->json(['status' => 'success', 'data' => $course]);
    }

    public function adminIndex()
    {
        return response()->json(['status' => 'success', 'data' => Course::with(['modules.topics', 'faqs'])->orderBy('id', 'desc')->get()]);
    }

    public function store(Request $request)
    {
        $data = $request->all();
        if (empty($data['instructor_role'])) {
            $data['instructor_role'] = $data['instructor_role'] ?? 'Course Instructor';
        }
        if (empty($data['language'])) {
            $data['language'] = $data['language'] ?? 'Malayalam & English';
        }
        $course = Course::create($data);
        return response()->json(['status' => 'success', 'data' => $course], 201);
    }

    public function update(Request $request, $id)
    {
        $course = Course::findOrFail($id);
        $course->update($request->all());
        return response()->json(['status' => 'success', 'data' => $course]);
    }

    public function destroy($id)
    {
        $course = Course::findOrFail($id);
        $course->delete();
        return response()->json(['status' => 'success', 'message' => 'Course deleted']);
    }
}
