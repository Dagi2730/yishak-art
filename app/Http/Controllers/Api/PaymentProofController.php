<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\PaymentProof;
use App\Models\Order;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;

class PaymentProofController extends Controller
{
    // List all payment proofs
    public function index()
    {
        $proofs = PaymentProof::with('user')->latest()->get();

        return response()->json([
            'payment_proofs' => $proofs->map(function ($proof) {
                return $this->formatProof($proof);
            })
        ]);
    }

    // Store payment proof (user upload)
    public function store(Request $request)
    {
        $validated = $request->validate([
            'order_id' => 'required|exists:orders,id',
            'amount' => 'nullable|numeric|min:0',
            'transaction_id' => 'nullable|string|max:255',
            // Allow any file type/size per request
            'screenshot' => 'required|file',
        ]);

        try {
            $order = Order::findOrFail($validated['order_id']);

            $uploadedFile = $request->file('screenshot');
            if (! $uploadedFile || ! $uploadedFile->isValid()) {
                return response()->json(['message' => 'Invalid screenshot upload'], 422);
            }

            // Save directly under public/payment_screenshots
            $destination = public_path('payment_screenshots');
            if (! File::exists($destination)) {
                File::makeDirectory($destination, 0755, true);
            }
            $fileName = time() . '_' . preg_replace('/\s+/', '_', $uploadedFile->getClientOriginalName());
            $uploadedFile->move($destination, $fileName);
            $path = 'payment_screenshots/' . $fileName;
            $publicUrl = '/' . $path;

            $proof = PaymentProof::create([
                'order_id' => $order->id,
                'user_id' => Auth::id(),
                'amount' => $validated['amount'] ?? $order->total_amount,
                'transaction_id' => $validated['transaction_id'] ?? null,
                'screenshot_url' => $publicUrl,
                'status' => 'pending',
            ]);

            // also store summary on order for quick view
            $order->payment_screenshot = $publicUrl;
            $order->payment_transaction_id = $validated['transaction_id'] ?? null;
            $order->payment_status = 'pending';
            $order->save();

            return response()->json([
                'message' => 'Payment proof submitted successfully',
                'payment_proof' => $this->formatProof($proof)
            ], 201);
        } catch (\Throwable $e) {
            Log::error('Payment proof upload failed: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
            ]);
            return response()->json([
                'message' => 'Failed to upload payment proof',
                'error' => app()->environment('local') ? $e->getMessage() : null,
            ], 500);
        }
    }

    // Verify / reject a payment
    public function update(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|string|in:pending,verified,rejected'
        ]);

        $proof = PaymentProof::findOrFail($id);
        $proof->status = $request->status;
        $proof->save();

        // Update order if verified
        if ($proof->status === 'verified' && $proof->order) {
            $proof->order->status = 'accepted';
            $proof->order->save();
        }

        return response()->json([
            'payment_proof' => $this->formatProof($proof)
        ]);
    }

    private function formatProof(PaymentProof $proof)
    {
        return [
            'id' => $proof->id,
            'order_id' => $proof->order_id,
            'amount' => $proof->amount,
            'transaction_id' => $proof->transaction_id,
            'screenshot_url' => $proof->screenshot_url,
            'status' => $proof->status,
            'created_at' => $proof->created_at,
            'user_name' => $proof->user->name ?? 'Guest',
            'user_email' => $proof->user->email ?? ''
        ];
    }
}
