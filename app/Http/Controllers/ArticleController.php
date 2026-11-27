<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Request;

class ArticleController extends Controller
{
    public function index(Request $request)
    {
        $query = Article::where('status', 'published');
        if ($request->filled('category') && $request->category !== 'All') {
            $query->where('category', $request->category);
        }
        return response()->json(['status' => 'success', 'data' => $query->orderBy('id', 'desc')->get()]);
    }

    public function show($slug)
    {
        $article = Article::where('slug', $slug)->firstOrFail();
        return response()->json(['status' => 'success', 'data' => $article]);
    }

    public function adminIndex()
    {
        return response()->json(['status' => 'success', 'data' => Article::orderBy('id', 'desc')->get()]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string',
            'category' => 'required|string',
            'cover_image' => 'required|string',
            'author_name' => 'required|string',
            'author_avatar' => 'nullable|string',
            'author_bio' => 'nullable|string',
            'published_date' => 'required|string',
            'read_time' => 'nullable|string',
            'excerpt' => 'required|string',
            'content' => 'required|string',
            'is_featured' => 'boolean',
            'status' => 'required|in:draft,published',
        ]);

        $article = Article::create($validated);
        return response()->json(['status' => 'success', 'data' => $article], 201);
    }

    public function update(Request $request, $id)
    {
        $article = Article::findOrFail($id);
        $article->update($request->all());
        return response()->json(['status' => 'success', 'data' => $article]);
    }

    public function destroy($id)
    {
        $article = Article::findOrFail($id);
        $article->delete();
        return response()->json(['status' => 'success', 'message' => 'Article deleted']);
    }
}
