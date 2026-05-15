<?php

/**
 * WhatsApp Cloud API — webhook verification helpers.
 *
 * Thứ tự ưu tiên: getenv/$_SERVER (Apache SetEnv, FPM) → file application/configs/whatsapp.env
 * File .env được parse vào bộ nhớ (không chỉ putenv), vì một số host tắt putenv hoặc getenv
 * không thấy giá trị vừa putenv.
 */
class Louis_Whatsapp_Webhook
{
    /** @var bool */
    protected static $_localEnvLoaded = false;

    /** @var array<string, string> */
    protected static $_fileEnv = array();

    /**
     * @return array<string, string>
     */
    protected static function parseEnvFile()
    {
        $out = array();
        if (!defined('APPLICATION_PATH')) {
            return $out;
        }
        $path = APPLICATION_PATH . DIRECTORY_SEPARATOR . 'configs' . DIRECTORY_SEPARATOR . 'whatsapp.env';
        if (!is_readable($path)) {
            return $out;
        }
        $content = @file_get_contents($path);
        if ($content === false || $content === '') {
            return $out;
        }
        if (strncmp($content, "\xEF\xBB\xBF", 3) === 0) {
            $content = substr($content, 3);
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
            $hashPos = strpos($val, ' #');
            if ($hashPos !== false) {
                $val = trim(substr($val, 0, $hashPos));
            }
            $val = trim($val, " \t\"'");
            if ($key === '') {
                continue;
            }
            $out[$key] = $val;
        }
        return $out;
    }

    public static function loadLocalEnvFileIfNeeded()
    {
        if (self::$_localEnvLoaded) {
            return;
        }
        self::$_localEnvLoaded = true;
        self::$_fileEnv = self::parseEnvFile();
        foreach (self::$_fileEnv as $key => $val) {
            $existing = getenv($key);
            if ($existing !== false && trim((string) $existing) !== '') {
                continue;
            }
            if (isset($_SERVER[$key]) && trim((string) $_SERVER[$key]) !== '') {
                continue;
            }
            @putenv($key . '=' . $val);
            if (!isset($_ENV[$key]) || trim((string) $_ENV[$key]) === '') {
                $_ENV[$key] = $val;
            }
            if (!array_key_exists($key, $_SERVER) || trim((string) $_SERVER[$key]) === '') {
                $_SERVER[$key] = $val;
            }
        }
    }

    /**
     * @param string $key
     * @return string
     */
    protected static function envValue($key)
    {
        self::loadLocalEnvFileIfNeeded();
        $g = getenv($key);
        if ($g !== false && trim((string) $g) !== '') {
            return trim((string) $g);
        }
        if (isset($_SERVER[$key]) && trim((string) $_SERVER[$key]) !== '') {
            return trim((string) $_SERVER[$key]);
        }
        if (isset(self::$_fileEnv[$key]) && trim((string) self::$_fileEnv[$key]) !== '') {
            return trim((string) self::$_fileEnv[$key]);
        }
        return '';
    }

    /**
     * @return string
     */
    public static function getVerifyToken()
    {
        return self::envValue('WHATSAPP_VERIFY_TOKEN');
    }

    /**
     * @return string
     */
    public static function getAppSecret()
    {
        return self::envValue('WHATSAPP_APP_SECRET');
    }

    /**
     * @return string
     */
    public static function getAccessToken()
    {
        return self::envValue('WHATSAPP_ACCESS_TOKEN');
    }

    /**
     * @return string
     */
    public static function getPhoneNumberId()
    {
        return self::envValue('WHATSAPP_PHONE_NUMBER_ID');
    }

    /**
     * @return bool
     */
    public static function isSendConfigured()
    {
        return self::getAccessToken() !== '' && self::getPhoneNumberId() !== '';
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
