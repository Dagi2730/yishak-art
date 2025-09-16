<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\MonolithicRequest;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;

class MonolithicRequestController extends Controller
{
    // Get all requests
    public function index()
    {
        try {
            $requests = MonolithicRequest::orderBy('created_at', 'desc')->get();
            return response()->json([
                'success' => true,
                'requests' => $requests
            ]);
        } catch (\Exception $e) {
            Log::error('Error fetching monolithic requests: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch requests'
            ], 500);
        }
    }

    // Store a new request
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'user_name' => 'nullable|string|max:255',
            'user_email' => 'nullable|email|max:255',
            'contact_method' => 'required|string|in:Email,WhatsApp,Telegram,Instagram',
            'contact_value' => 'required|string|max:255',
            'artwork_title' => 'required|string|max:255',
            'size' => 'nullable|string|in:S,M,L',
            'quantity' => 'nullable|integer|min:1',
            'notes' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $requestEntry = MonolithicRequest::create($request->all());

            return response()->json([
                'success' => true,
                'message' => 'Request submitted successfully!',
                'request' => $requestEntry
            ], 201);
        } catch (\Exception $e) {
            Log::error('Error storing monolithic request: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to store request'
            ], 500);
        }
    }
}
