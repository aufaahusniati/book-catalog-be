<?php

namespace App\Http\Controllers;

use App\Models\Author;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class AuthorController extends Controller
{
    public function index(Request $request)
    {
        try {
            $query = \App\Models\Author::query();

            // Filter
            if ($request->filled('search')) {
                $query->where('name', 'like', '%' . $request->search . '%')
                    ->orWhere('bio', 'like', '%' . $request->search . '%');
            }

            // Sorting
            $allowedSortBy = ['id', 'name', 'created_at', 'updated_at'];
            $sortBy = $request->get('sort_by', 'id');
            $sortOrder = strtolower($request->get('sort_order', 'desc'));

            if (!in_array($sortBy, $allowedSortBy, true)) {
                $sortBy = 'id';
            }

            if (!in_array($sortOrder, ['asc', 'desc'], true)) {
                $sortOrder = 'desc';
            }

            $query->orderBy($sortBy, $sortOrder);

            $perPage = (int) $request->get('per_page', 5);
            $authors = $query->paginate($perPage > 0 ? $perPage : 5);

            return response()->json([
                'status' => 'success',
                'data' => $authors
            ], 200);
        } catch (\Throwable $th) {
            return response()->json([
                'status' => 'error',
                'message' => 'Internal server error'
            ], 500);
        }
    }

    // CREATE
    public function store(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'name' => 'required|string|max:255',
                'bio' => 'nullable|string',
            ]);

            if ($validator->fails()) {
                return response()->json(['status' => 'error', 'errors' => $validator->errors()], 400);
            }

            $author = Author::create($request->all());

            return response()->json([
                'status' => 'success',
                'message' => 'Author created successfully',
                'data' => $author
            ], 201);
        } catch (\Throwable $th) {
            return response()->json([
                'status' => 'error',
                'message' => 'Internal server error'
            ], 500);
        }
    }

    // READ ONE
    public function show($id)
    {
        try {
            if (!ctype_digit((string) $id)) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Invalid author id'
                ], 400);
            }

            $author = Author::find($id);

            if (!$author) {
                return response()->json(['status' => 'error', 'message' => 'Author not found'], 404);
            }

            return response()->json([
                'status' => 'success',
                'data' => $author
            ], 200);
        } catch (\Throwable $th) {
            return response()->json([
                'status' => 'error',
                'message' => 'Internal server error'
            ], 500);
        }
    }

    // UPDATE
    public function update(Request $request, $id)
    {
        try {
            if (!ctype_digit((string) $id)) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Invalid author id'
                ], 400);
            }

            $author = Author::find($id);

            if (!$author) {
                return response()->json(['status' => 'error', 'message' => 'Author not found'], 404);
            }

            $validator = Validator::make($request->all(), [
                'name' => 'sometimes|required|string|max:255',
                'bio' => 'nullable|string',
            ]);

            if ($validator->fails()) {
                return response()->json(['status' => 'error', 'errors' => $validator->errors()], 400);
            }

            $author->update($request->all());

            return response()->json([
                'status' => 'success',
                'message' => 'Author updated successfully',
                'data' => $author
            ], 200);
        } catch (\Throwable $th) {
            return response()->json([
                'status' => 'error',
                'message' => 'Internal server error'
            ], 500);
        }
    }

    // DELETE
    public function destroy($id)
    {
        try {
            if (!ctype_digit((string) $id)) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Invalid author id'
                ], 400);
            }

            $author = Author::find($id);

            if (!$author) {
                return response()->json(['status' => 'error', 'message' => 'Author not found'], 404);
            }

            $author->delete();

            return response()->json([
                'status' => 'success',
                'message' => 'Author deleted successfully'
            ], 200);
        } catch (\Throwable $th) {
            return response()->json([
                'status' => 'error',
                'message' => 'Internal server error'
            ], 500);
        }
    }
}
