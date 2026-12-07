<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class VerifyImsSignature
{
    /**
     * Enforce mandatory API key and HMAC-SHA256 signature verification for IMS <-> E-Commerce requests.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $expectedKey = config('services.ims.api_key');
        $expectedSecret = config('services.ims.api_secret');

        if (empty($expectedKey)) {
            return response()->json([
                'success' => false,
                'message' => 'IMS integration API key is not configured on server',
            ], 500);
        }

        $providedKey = $request->header('X-IMS-KEY') ?: $request->bearerToken();
        if (! $providedKey || ! hash_equals((string) $expectedKey, (string) $providedKey)) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized: Invalid or missing IMS API key',
            ], 401);
        }

        if (! empty($expectedSecret)) {
            $timestamp = $request->header('X-IMS-TIMESTAMP');
            $signature = $request->header('X-IMS-SIGNATURE');

            if (! $timestamp || ! $signature || ! is_numeric($timestamp)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized: Missing API signature headers',
                ], 401);
            }

            if (abs(time() - (int) $timestamp) > 300) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized: Request timestamp expired',
                ], 401);
            }

            $rawBody = $request->getContent() ?: '';
            $method = strtoupper($request->method());
            $path = '/' . ltrim($request->path(), '/');
            $signingString = "{$timestamp}.{$method}.{$path}.{$rawBody}";
            $computed = hash_hmac('sha256', $signingString, $expectedSecret);

            if (! hash_equals($computed, (string) $signature)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized: Invalid HMAC signature',
                ], 401);
            }
        }

        return $next($request);
    }
}
