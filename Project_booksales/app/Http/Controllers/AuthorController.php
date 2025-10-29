<?php

namespace App\Http\Controllers;

use App\Models\Author;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;

class AuthorController extends Controller
{
    // READ ALL AUTHORS
    public function index()
    {
        $authors = Author::all();
        return response()->json([
            "success" => true,
            "message" => "Get all authors successfully",
            "data" => $authors
        ], 200);
    }

    // CREATE NEW AUTHOR
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048',
            'bio' => 'nullable|string'
        ]);

        // default photo path
        $photoPath = null;

        // jika user upload file photo
        if ($request->hasFile('photo')) {
            $photo = $request->file('photo');
            $filename = time() . '_' . $photo->getClientOriginalName();
            $photo->move(public_path('images/authors'), $filename);
            $photoPath = 'images/authors/' . $filename;
        }

        $author = Author::create([
            'name' => $request->name,
            'photo' => $photoPath,
            'bio' => $request->bio
        ]);

        return response()->json([
            "success" => true,
            "message" => "Author created successfully",
            "data" => $author
        ], 201);
    }

    // SHOW
    public function show($id)
    {
        $author = Author::find($id);

        if (!$author) {
            return response()->json([
                "success" => false,
                "message" => "Author not found"
            ], 404);
        }

        return response()->json([
            "success" => true,
            "message" => "Author retrieved successfully",
            "data" => $author
        ], 200);
    }

    // UPDATE
    public function update(Request $request, $id)
    {
        $author = Author::find($id);

        if (!$author) {
            return response()->json([
                "success" => false,
                "message" => "Author not found"
            ], 404);
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048',
            'bio' => 'nullable|string'
        ]);

        // handle photo update
        if ($request->hasFile('photo')) {
            // hapus foto lama jika ada
            if ($author->photo && File::exists(public_path($author->photo))) {
                File::delete(public_path($author->photo));
            }

            $photo = $request->file('photo');
            $filename = time() . '_' . $photo->getClientOriginalName();
            $photo->move(public_path('images/authors'), $filename);
            $author->photo = 'images/authors/' . $filename;
        }

        $author->name = $request->name;
        $author->bio = $request->bio;
        $author->save();

        return response()->json([
            "success" => true,
            "message" => "Author updated successfully",
            "data" => $author
        ], 200);
    }

    // DESTROY
    public function destroy($id)
    {
        $author = Author::find($id);

        if (!$author) {
            return response()->json([
                "success" => false,
                "message" => "Author not found"
            ], 404);
        }

        // hapus file foto dari public
        if ($author->photo && File::exists(public_path($author->photo))) {
            File::delete(public_path($author->photo));
        }

        $author->delete();

        return response()->json([
            "success" => true,
            "message" => "Author deleted successfully"
        ], 200);
    }
}
