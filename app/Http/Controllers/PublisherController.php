<?php

namespace App\Http\Controllers;

use App\Models\Publisher;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class PublisherController extends Controller
{
    public function index(Request $request)
    {
        try {
            $query = \App\Models\Publisher::query();

            // Filter
            if ($request->filled('search')) {
                $query->where('name', 'like', '%' . $request->search . '%')
                    ->orWhere('address', 'like', '%' . $request->search . '%');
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
            $publishers = $query->paginate($perPage > 0 ? $perPage : 5);

            return response()->json([
                'status' => 'success',
                'data' => $publishers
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
                'address' => 'nullable|string',
            ]);

            if ($validator->fails()) {
                return response()->json(['status' => 'error', 'errors' => $validator->errors()], 400);
            }

            $publisher = Publisher::create($request->all());

            return response()->json([
                'status' => 'success',
                'message' => 'Publisher created successfully',
                'data' => $publisher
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
                    'message' => 'Invalid publisher id'
                ], 400);
            }

            $publisher = Publisher::find($id);

            if (!$publisher) {
                return response()->json(['status' => 'error', 'message' => 'Publisher not found'], 404);
            }

            return response()->json([
                'status' => 'success',
                'data' => $publisher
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
                    'message' => 'Invalid publisher id'
                ], 400);
            }

            $publisher = Publisher::find($id);

            if (!$publisher) {
                return response()->json(['status' => 'error', 'message' => 'Publisher not found'], 404);
            }

            $validator = Validator::make($request->all(), [
                'name' => 'sometimes|required|string|max:255',
                'address' => 'nullable|string',
            ]);

            if ($validator->fails()) {
                return response()->json(['status' => 'error', 'errors' => $validator->errors()], 400);
            }

            $publisher->update($request->all());

            return response()->json([
                'status' => 'success',
                'message' => 'Publisher updated successfully',
                'data' => $publisher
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
                    'message' => 'Invalid publisher id'
                ], 400);
            }

            $publisher = Publisher::find($id);

            if (!$publisher) {
                return response()->json(['status' => 'error', 'message' => 'Publisher not found'], 404);
            }

            $publisher->delete();

            return response()->json([
                'status' => 'success',
                'message' => 'Publisher deleted successfully'
            ], 200);
        } catch (\Throwable $th) {
            return response()->json([
                'status' => 'error',
                'message' => 'Internal server error'
            ], 500);
        }
    }
}
