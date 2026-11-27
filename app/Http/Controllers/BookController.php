<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class BookController extends Controller
{
    /**
     * Public Storefront API: List books with filters & search
     */
    public function index(Request $request)
    {
        $query = Book::query();

        if ($request->filled('category') && $request->category !== 'All') {
            $query->where('category', $request->category);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('author', 'like', "%{$search}%")
                  ->orWhere('isbn', 'like', "%{$search}%");
            });
        }

        if ($request->boolean('featured')) {
            $query->where('is_featured', true);
        }

        if ($request->boolean('bestseller')) {
            $query->where('is_bestseller', true);
        }

        // Sorting
        $sort = $request->get('sort', 'latest');
        match ($sort) {
            'price_asc' => $query->orderBy('price', 'asc'),
            'price_desc' => $query->orderBy('price', 'desc'),
            'title_asc' => $query->orderBy('title', 'asc'),
            default => $query->orderBy('id', 'desc'),
        };

        $perPage = (int) $request->get('limit', 20);
        $books = $query->paginate($perPage);

        return response()->json([
            'status' => 'success',
            'data' => $books->items(),
            'pagination' => [
                'current_page' => $books->currentPage(),
                'last_page' => $books->lastPage(),
                'total' => $books->total(),
            ],
        ]);
    }

    /**
     * Public Storefront API: Single book details by slug
     */
    public function show($slug)
    {
        $book = Book::where('slug', $slug)->firstOrFail();
        
        $relatedBooks = Book::where('category', $book->category)
            ->where('id', '!=', $book->id)
            ->limit(4)
            ->get();

        return response()->json([
            'status' => 'success',
            'data' => $book,
            'related' => $relatedBooks,
        ]);
    }

    /**
     * Admin CMS API: List all books
     */
    public function adminIndex(Request $request)
    {
        $books = Book::orderBy('id', 'desc')->get();
        return response()->json([
            'status' => 'success',
            'data' => $books,
        ]);
    }

    /**
     * Admin CMS API: Create a new book
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:500',
            'author' => 'required|string|max:255',
            'category' => 'required|string',
            'cover' => 'nullable|string',
            'price' => 'nullable|numeric|min:0',
            'paperback_price' => 'nullable|numeric|min:0',
            'ebook_price' => 'nullable|numeric|min:0',
            'original_price' => 'nullable|numeric|min:0',
            'ebook_url' => 'nullable|url',
            'language' => 'nullable|string',
            'pages' => 'nullable|integer',
            'isbn' => 'nullable|string',
            'published_date' => 'nullable|string',
            'is_featured' => 'boolean',
            'is_bestseller' => 'boolean',
            'stock_quantity' => 'nullable|integer|min:0',
            'summary' => 'nullable|string',
            'description' => 'nullable|string',
        ]);

        if ($request->hasFile('cover_file')) {
            $file = $request->file('cover_file');
            $fileName = time() . '_' . Str::random(8) . '.' . $file->getClientOriginalExtension();
            $path = $file->storeAs('uploads/books', $fileName, 'public');
            $validated['cover'] = asset('storage/' . $path);
        }

        if (empty($validated['cover'])) {
            $validated['cover'] = '/bookImages/1.png';
        }

        if (empty($validated['slug'])) {
            $validated['slug'] = Str::slug($validated['title']);
        }

        $book = Book::create($validated);

        return response()->json([
            'status' => 'success',
            'message' => 'Book created successfully',
            'data' => $book,
        ], 201);
    }

    /**
     * Admin CMS API: Update book
     */
    public function update(Request $request, $id)
    {
        $book = Book::findOrFail($id);
        $data = $request->all();

        if ($request->hasFile('cover_file')) {
            $file = $request->file('cover_file');
            $fileName = time() . '_' . Str::random(8) . '.' . $file->getClientOriginalExtension();
            $path = $file->storeAs('uploads/books', $fileName, 'public');
            $data['cover'] = asset('storage/' . $path);
        }

        $book->update($data);

        return response()->json([
            'status' => 'success',
            'message' => 'Book updated successfully',
            'data' => $book,
        ]);
    }

    /**
     * Admin CMS API: Delete book
     */
    public function destroy($id)
    {
        $book = Book::findOrFail($id);
        $book->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Book deleted successfully',
        ]);
    }

    public function toggleFeatured($id)
    {
        $book = Book::findOrFail($id);
        $book->is_featured = !$book->is_featured;
        $book->save();
        return response()->json(['status' => 'success', 'data' => $book]);
    }

    public function toggleBestseller($id)
    {
        $book = Book::findOrFail($id);
        $book->is_bestseller = !$book->is_bestseller;
        $book->save();
        return response()->json(['status' => 'success', 'data' => $book]);
    }
}
