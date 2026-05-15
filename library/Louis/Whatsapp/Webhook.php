<?php

/**
 * WhatsApp Cloud API — webhook verification helpers.
 * Configure via real environment variables, or file application/configs/whatsapp.env
 * (KEY=value per line; # comments; server env wins if already non-empty).
 */
class Louis_Whatsapp_Webhook
{
    /** @var bool */
    protected static $_localEnvLoaded = false;

    /**
     * Load application/configs/whatsapp.env into getenv when vars are missing.
     * Use when not using Docker / SetEnv (Apache, PHP-FPM).
     */
    public static function loadLocalEnvFileIfNeeded()
    {
        if (self::$_localEnvLoaded) {
            return;
        }
        self::$_localEnvLoaded = true;
        if (!defined('APPLICATION_PATH')) {
            return;
        }
        $path = APPLICATION_PATH . DIRECTORY_SEPARATOR . 'configs' . DIRECTORY_SEPARATOR . 'whatsapp.env';
        if (!is_readable($path)) {
            return;
        }
        $content = @file_get_contents($path);
        if ($content === false || $content === '') {
            return;
        }
        $lines = preg_split("/\r\n|\n|\r/", $content);
        foreach ($lines as $line) {
            $line = trim($line);
            if ($line === '' || (isset($line[0]) && $line[0] === '#')) {
                continue;
            }
            $pos = strpos($line, '=');
            if ($pos === false) {
                continue;
            }
            $key = trim(substr($line, 0, $pos));
            $val = trim(substr($line, $pos + 1));
            $val = trim($val, " \t\"'");
            if ($key === '') {
                continue;
            }
            $existing = getenv($key);
            if ($existing !== false && trim((string) $existing) !== '') {
                continue;
            }
            putenv($key . '=' . $val);
            $_ENV[$key] = $val;
            if (!array_key_exists($key, $_SERVER) || trim((string) $_SERVER[$key]) === '') {
                $_SERVER[$key] = $val;
            }
        }
    }

    /**
     * @return string
     */
    public static function getVerifyToken()
    {
        self::loadLocalEnvFileIfNeeded();
        $t = getenv('WHATSAPP_VERIFY_TOKEN');
        return ($t !== false && $t !== null) ? trim((string) $t) : '';
    }

    /**
     * @return string
     */
    public static function getAppSecret()
    {
        self::loadLocalEnvFileIfNeeded();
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
