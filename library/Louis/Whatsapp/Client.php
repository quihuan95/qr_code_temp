<?php

/**
 * WhatsApp Cloud API — gửi tin (text / template).
 */
class Louis_Whatsapp_Client
{
    /** @var string */
    protected $apiVersion = 'v21.0';

    /**
     * @return array{ok: bool, http: int, data: array|null, error: string, raw: string}
     */
    public function sendText($to, $body)
    {
        $to = $this->normalizePhone($to);
        if ($to === '') {
            return $this->fail('Số nhận không hợp lệ.');
        }
        if (trim($body) === '') {
            return $this->fail('Nội dung tin nhắn trống.');
        }

        return $this->postMessage(array(
            'messaging_product' => 'whatsapp',
            'recipient_type'    => 'individual',
            'to'                => $to,
            'type'              => 'text',
            'text'              => array(
                'preview_url' => false,
                'body'        => $body,
            ),
        ));
    }

    /**
     * @param string $to
     * @param string $templateName
     * @param string $lang e.g. en_US, vi
     * @param string[] $bodyParams
     * @return array{ok: bool, http: int, data: array|null, error: string, raw: string}
     */
    public function sendTemplate($to, $templateName, $lang = 'en_US', array $bodyParams = array())
    {
        $to = $this->normalizePhone($to);
        if ($to === '') {
            return $this->fail('Số nhận không hợp lệ.');
        }
        if (trim($templateName) === '') {
            return $this->fail('Tên template trống.');
        }

        $components = array();
        if (!empty($bodyParams)) {
            $parameters = array();
            foreach ($bodyParams as $p) {
                $parameters[] = array('type' => 'text', 'text' => (string) $p);
            }
            $components[] = array(
                'type'       => 'body',
                'parameters' => $parameters,
            );
        }

        return $this->postMessage(array(
            'messaging_product' => 'whatsapp',
            'to'                => $to,
            'type'              => 'template',
            'template'          => array(
                'name'       => $templateName,
                'language'   => array('code' => $lang),
                'components' => $components,
            ),
        ));
    }

    /**
     * Kiểm tra access token + phone number id (GET, không gửi tin).
     *
     * @return array{ok: bool, http: int, data: array|null, error: string, raw: string}
     */
    public function verifyAccessToken()
    {
        if (!Louis_Whatsapp_Webhook::isSendConfigured()) {
            return $this->fail('Chưa cấu hình WHATSAPP_ACCESS_TOKEN hoặc WHATSAPP_PHONE_NUMBER_ID.');
        }

        $phoneNumberId = Louis_Whatsapp_Webhook::getPhoneNumberId();
        $accessToken = Louis_Whatsapp_Webhook::getAccessToken();
        $url = 'https://graph.facebook.com/' . $this->apiVersion . '/'
            . $phoneNumberId . '?fields=display_phone_number,verified_name';

        $ch = curl_init($url);
        curl_setopt_array($ch, array(
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER     => array(
                'Authorization: Bearer ' . $accessToken,
            ),
            CURLOPT_TIMEOUT        => 20,
        ));

        $raw = curl_exec($ch);
        $http = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curlErr = curl_error($ch);
        curl_close($ch);

        if ($raw === false) {
            return $this->fail('cURL: ' . $curlErr, $http, '');
        }

        $data = json_decode($raw, true);
        if ($http >= 200 && $http < 300 && is_array($data)) {
            return array(
                'ok'    => true,
                'http'  => $http,
                'data'  => $data,
                'error' => '',
                'raw'   => $raw,
            );
        }

        return array(
            'ok'    => false,
            'http'  => $http,
            'data'  => is_array($data) ? $data : null,
            'error' => $this->extractApiError($data, $raw),
            'raw'   => $raw,
        );
    }

    /**
     * @param array $payload
     * @return array{ok: bool, http: int, data: array|null, error: string, raw: string}
     */
    protected function postMessage(array $payload)
    {
        if (!Louis_Whatsapp_Webhook::isSendConfigured()) {
            return $this->fail('Chưa cấu hình WHATSAPP_ACCESS_TOKEN hoặc WHATSAPP_PHONE_NUMBER_ID trong whatsapp.env.');
        }

        $phoneNumberId = Louis_Whatsapp_Webhook::getPhoneNumberId();
        $accessToken = Louis_Whatsapp_Webhook::getAccessToken();
        $url = 'https://graph.facebook.com/' . $this->apiVersion . '/' . $phoneNumberId . '/messages';

        $ch = curl_init($url);
        curl_setopt_array($ch, array(
            CURLOPT_POST           => true,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER     => array(
                'Authorization: Bearer ' . $accessToken,
                'Content-Type: application/json',
            ),
            CURLOPT_POSTFIELDS     => json_encode($payload, JSON_UNESCAPED_UNICODE),
            CURLOPT_TIMEOUT        => 30,
        ));

        $raw = curl_exec($ch);
        $http = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curlErr = curl_error($ch);
        curl_close($ch);

        if ($raw === false) {
            return $this->fail('cURL: ' . $curlErr, $http, $raw);
        }

        $data = json_decode($raw, true);
        if ($http >= 200 && $http < 300 && is_array($data)) {
            return array(
                'ok'    => true,
                'http'  => $http,
                'data'  => $data,
                'error' => '',
                'raw'   => $raw,
            );
        }

        $msg = $this->extractApiError($data, $raw);
        return array(
            'ok'    => false,
            'http'  => $http,
            'data'  => is_array($data) ? $data : null,
            'error' => $msg,
            'raw'   => $raw,
        );
    }

    /**
     * @param array|null $data
     * @param string $raw
     * @return string
     */
    protected function extractApiError($data, $raw)
    {
        if (is_array($data) && isset($data['error']['message'])) {
            $code = isset($data['error']['code']) ? (int) $data['error']['code'] : 0;
            $msg = $data['error']['message'] . ($code ? ' (#' . $code . ')' : '');
            if ($code === 190 || $code === 102) {
                $msg .= ' — Token không hợp lệ hoặc đã hết hạn. Tạo token mới trên Meta (WhatsApp → API Setup).';
            }
            return $msg;
        }
        return $raw !== '' ? $raw : 'Gửi thất bại.';
    }

    /**
     * @param string $phone
     * @return string digits only (Meta: country code without +)
     */
    public function normalizePhone($phone)
    {
        $digits = preg_replace('/\D+/', '', (string) $phone);
        if ($digits === '') {
            return '';
        }
        if (strlen($digits) === 10 && $digits[0] === '0') {
            $digits = '84' . substr($digits, 1);
        }
        return $digits;
    }

    /**
     * @param string $message
     * @param int $http
     * @param string $raw
     * @return array{ok: bool, http: int, data: array|null, error: string, raw: string}
     */
    protected function fail($message, $http = 0, $raw = '')
    {
        return array(
            'ok'    => false,
            'http'  => $http,
            'data'  => null,
            'error' => $message,
            'raw'   => $raw,
        );
    }
}
