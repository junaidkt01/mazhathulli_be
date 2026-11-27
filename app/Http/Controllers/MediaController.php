<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;

class MediaController extends Controller
{
    /**
     * Upload an image asset with organized directory structure
     * Allowed folders: books, droplet, magazine, courses, awards, general
     */
    public function upload(Request $request)
    {
        $request->validate([
            'file' => 'required|image|mimes:jpeg,png,jpg,webp,gif,svg|max:10240',
            'folder' => 'nullable|string|in:books,droplet,magazine,courses,awards,general',
        ]);

        if ($request->hasFile('file')) {
            $file = $request->file('file');
            
            // Structured folder path: uploads/{entity_type}/{year}/{month}
            $targetFolder = $request->input('folder', 'general');
            $yearMonth = date('Y/m');
            $storageDir = "uploads/{$targetFolder}/{$yearMonth}";

            // Safe unique filename
            $extension = $file->getClientOriginalExtension();
            $safeBaseName = Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME));
            $safeBaseName = substr($safeBaseName, 0, 40);
            $fileName = $safeBaseName . '_' . time() . '_' . Str::random(6) . '.' . $extension;

            // Store in storage/app/public/{storageDir}/{fileName}
            $path = $file->storeAs($storageDir, $fileName, 'public');

            $fullUrl = asset('storage/' . $path);

            return response()->json([
                'status' => 'success',
                'url' => $fullUrl,
                'path' => '/storage/' . $path,
                'fileName' => $fileName,
                'folder' => $targetFolder,
            ], 200);
        }

        return response()->json(['status' => 'error', 'message' => 'No image file provided'], 400);
    }
}
