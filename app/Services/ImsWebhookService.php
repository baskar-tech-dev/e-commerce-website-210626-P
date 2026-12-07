<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class ImsWebhookService
{
    /**
     * Sign and dispatch an event to IMS (immediate for new product, pending queue for updates).
     */
    public function dispatchEvent(
        string $entityType,
        int $entityId,
        string $syncUid,
        string $action,
        array $newPayload,
        ?array $oldPayload = null,
        ?array $diffSummary = null
    ): void {
        try {
            $transactionId = (string) Str::uuid();
            $body = [
                'transaction_id' => $transactionId,
                'entity_type' => $entityType,
                'action' => $action,
                'sync_uid' => $syncUid,
                'old_payload' => $oldPayload,
                'new_payload' => $newPayload,
                'diff_summary' => $diffSummary,
                'occurred_at' => now()->toIso8601String(),
            ];

            $jsonBody = json_encode($body, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
            $payloadHash = hash('sha256', $jsonBody);
            $body['payload_hash'] = $payloadHash;

            DB::table('sync_transactions')->insert([
                'transaction_id' => $transactionId,
                'direction' => 'outbound_event',
                'entity_type' => $entityType,
                'records_count' => 1,
                'payload_hash' => $payloadHash,
                'status' => 'sent',
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            DB::table('ims_pending_events')->insert([
                'entity_type' => $entityType,
                'entity_id' => $entityId,
                'sync_uid' => $syncUid,
                'action' => $action,
                'old_payload' => $oldPayload ? json_encode($oldPayload) : null,
                'new_payload' => json_encode($newPayload),
                'diff_summary' => $diffSummary ? json_encode($diffSummary) : null,
                'transaction_id' => $transactionId,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            $webhookBase = rtrim((string) config('services.ims.webhook_url'), '/');
            if (! $webhookBase) {
                return;
            }

            $endpoint = ($entityType === 'product' && $action === 'created')
                ? "{$webhookBase}/product-created"
                : "{$webhookBase}/pending-change";

            $timestamp = (string) time();
            $parsedPath = parse_url($endpoint, PHP_URL_PATH) ?: '/api/v1/ecommerce/webhook';
            $finalJson = json_encode($body, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
            $secret = (string) config('services.ims.api_secret');
            $signature = hash_hmac('sha256', "{$timestamp}.POST.{$parsedPath}.{$finalJson}", $secret);

            $response = Http::timeout(3)
                ->withHeaders([
                    'X-IMS-KEY' => (string) config('services.ims.api_key'),
                    'X-IMS-TIMESTAMP' => $timestamp,
                    'X-IMS-SIGNATURE' => $signature,
                    'X-IMS-TRANSACTION-ID' => $transactionId,
                    'Content-Type' => 'application/json',
                    'Accept' => 'application/json',
                ])
                ->withBody($finalJson, 'application/json')
                ->post($endpoint);

            if ($response->successful()) {
                DB::table('ims_pending_events')
                    ->where('transaction_id', $transactionId)
                    ->update(['dispatched_at' => now(), 'updated_at' => now()]);

                DB::table('sync_transactions')
                    ->where('transaction_id', $transactionId)
                    ->update([
                        'status' => 'verified',
                        'verified_at' => now(),
                        'updated_at' => now(),
                    ]);
            }
        } catch (\Throwable $e) {
            Log::warning("ImsWebhookService dispatch failed ({$entityType}:{$syncUid}): " . $e->getMessage());
        }
    }
}
