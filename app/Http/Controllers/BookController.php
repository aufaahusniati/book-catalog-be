<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class BookController extends Controller
{
    public function index(Request $request)
    {
        try {
            $query = \App\Models\Book::with(['author', 'publisher']);

            // Filter Title
            if ($request->filled('search')) {
                $query->where('title', 'like', '%' . $request->search . '%');
            }

            // 2. Filter Author
            if ($request->filled('author_id')) {
                $query->where('author_id', $request->author_id);
            }

            // Filter Publisher
            if ($request->filled('publisher_id')) {
                $query->where('publisher_id', $request->publisher_id);
            }

            // Sorting
            $allowedSortBy = ['id', 'title', 'author_id', 'publisher_id', 'created_at', 'updated_at'];
            $sortBy = $request->get('sort_by', 'id');
            $sortOrder = strtolower($request->get('sort_order', 'desc'));

            if (!in_array($sortBy, $allowedSortBy, true)) {
                $sortBy = 'id';
            }

            if (!in_array($sortOrder, ['asc', 'desc'], true)) {
                $sortOrder = 'desc';
            }

            $query->orderBy($sortBy, $sortOrder);

            // Pagination
            $perPage = (int) $request->get('per_page', 5);
            $books = $query->paginate($perPage > 0 ? $perPage : 5);

            return response()->json([
                'status' => 'success',
                'data' => $books
            ], 200);
        } catch (\Throwable $th) {
            return response()->json([
                'status' => 'error',
                'message' => 'Internal server error'
            ], 500);
        }
    }

    public function store(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'title' => 'required|string|max:255',
                'author_id' => 'required|exists:authors,id',
                'publisher_id' => 'required|exists:publishers,id',
            ]);

            if ($validator->fails()) {
                return response()->json(['status' => 'error', 'errors' => $validator->errors()], 400);
            }

            $book = Book::create($request->all());

            return response()->json([
                'status' => 'success',
                'message' => 'Book created successfully',
                'data' => $book
            ], 201);
        } catch (\Throwable $th) {
            return response()->json([
                'status' => 'error',
                'message' => 'Internal server error'
            ], 500);
        }
    }

    public function show($id)
    {
        try {
            if (!ctype_digit((string) $id)) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Invalid book id'
                ], 400);
            }

            $book = Book::with(['author', 'publisher'])->find($id);

            if (!$book) {
                return response()->json(['status' => 'error', 'message' => 'Book not found'], 404);
            }

            return response()->json([
                'status' => 'success',
                'data' => $book
            ], 200);
        } catch (\Throwable $th) {
            return response()->json([
                'status' => 'error',
                'message' => 'Internal server error'
            ], 500);
        }
    }

    public function update(Request $request, $id)
    {
        try {
            if (!ctype_digit((string) $id)) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Invalid book id'
                ], 400);
            }

            $book = Book::find($id);

            if (!$book) {
                return response()->json(['status' => 'error', 'message' => 'Book not found'], 404);
            }

            $validator = Validator::make($request->all(), [
                'title' => 'sometimes|required|string|max:255',
                'author_id' => 'sometimes|required|exists:authors,id',
                'publisher_id' => 'sometimes|required|exists:publishers,id',
            ]);

            if ($validator->fails()) {
                return response()->json(['status' => 'error', 'errors' => $validator->errors()], 400);
            }

            $book->update($request->all());

            return response()->json([
                'status' => 'success',
                'message' => 'Book updated successfully',
                'data' => $book
            ], 200);
        } catch (\Throwable $th) {
            return response()->json([
                'status' => 'error',
                'message' => 'Internal server error'
            ], 500);
        }
    }

    public function destroy($id)
    {
        try {
            if (!ctype_digit((string) $id)) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Invalid book id'
                ], 400);
            }

            $book = Book::find($id);

            if (!$book) {
                return response()->json(['status' => 'error', 'message' => 'Book not found'], 404);
            }

            $book->delete();

            return response()->json([
                'status' => 'success',
                'message' => 'Book deleted successfully'
            ], 200);
        } catch (\Throwable $th) {
            return response()->json([
                'status' => 'error',
                'message' => 'Internal server error'
            ], 500);
        }
    }
}
