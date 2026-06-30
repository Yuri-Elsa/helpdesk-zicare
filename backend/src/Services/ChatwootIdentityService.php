<?php

namespace App\Services;

class ChatwootIdentityService
{
    /**
     * Generate identifier_hash (HMAC-SHA256) sesuai Chatwoot Identity Validation.
     * https://www.chatwoot.com/docs/product/channels/live-chat/sdk/identity-validation
     */
    public static function generateHash(string $identifier): string
    {
        $secret = $_ENV['CHATWOOT_HMAC_SECRET'];
        return hash_hmac('sha256', $identifier, $secret);
    }
}
