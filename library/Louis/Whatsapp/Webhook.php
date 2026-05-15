<?php

/**
 * WhatsApp Cloud API — webhook verification helpers.
 * Configure via environment: WHATSAPP_VERIFY_TOKEN, WHATSAPP_APP_SECRET.
 */
class Louis_Whatsapp_Webhook
{
    /**
     * @return string
     */
    public static function getVerifyToken()
    {
        $t = getenv('WHATSAPP_VERIFY_TOKEN');
        return ($t !== false && $t !== null) ? trim((string) $t) : '';
    }

    /**
     * @return string
     */
    public static function getAppSecret()
    {
        $t = getenv('WHATSAPP_APP_SECRET');
        return ($t !== false && $t !== null) ? trim((string) $t) : '';
    }

    /**
     * Verify X-Hub-Signature-256 (Meta sends sha256=<hex>).
     *
     * @param string $rawBody   Raw POST body (must not be re-encoded).
     * @param string|null $signatureHeader Value of X-Hub-Signature-256 header.
     * @param string $appSecret App Secret from Meta app.
     * @return bool
     */
    public static function verifyHubSignature256($rawBody, $signatureHeader, $appSecret)
    {
        if ($appSecret === '') {
            return false;
        }
        if ($signatureHeader === null || $signatureHeader === '') {
            return false;
        }
        if (strpos($signatureHeader, 'sha256=') !== 0) {
            return false;
        }
        $expected = 'sha256=' . hash_hmac('sha256', $rawBody, $appSecret, false);
        return hash_equals($expected, $signatureHeader);
    }
}
