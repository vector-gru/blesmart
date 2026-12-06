<?php

namespace App\Http\Controllers;

use App\Models\PushSubscription;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PushSubscriptionController extends Controller
{
    /**
     * Save (or update) a push subscription.
     * Works for both anonymous visitors and registered users.
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'endpoint'         => ['required', 'string', 'max:2000'],
            'public_key'       => ['required', 'string', 'max:200'],
            'auth_token'       => ['required', 'string', 'max:100'],
            'content_encoding' => ['nullable', 'string', 'in:aesgcm,aes128gcm'],
        ]);

        $hash = PushSubscription::hashEndpoint($validated['endpoint']);

        PushSubscription::updateOrCreate(
            ['endpoint_hash' => $hash],
            [
                'user_id'          => auth()->id(),         // null for guests
                'endpoint'         => $validated['endpoint'],
                'public_key'       => $validated['public_key'],
                'auth_token'       => $validated['auth_token'],
                'content_encoding' => $validated['content_encoding'] ?? 'aes128gcm',
            ]
        );

        return response()->json(['success' => true], 201);
    }

    /**
     * Remove a push subscription.
     * Identified by endpoint (long random URL — not guessable in practice).
     */
    public function destroy(Request $request): JsonResponse
    {
        $endpoint = $request->input('endpoint');

        if ($endpoint) {
            $hash = PushSubscription::hashEndpoint($endpoint);
            PushSubscription::where('endpoint_hash', $hash)->delete();
        }

        return response()->json(['success' => true]);
    }
}
