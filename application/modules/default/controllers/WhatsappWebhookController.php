<?php

/**
 * WhatsApp Cloud API webhook endpoint.
 *
 * URL: GET|POST /api/whatsapp/webhook
 * Does not extend Louis_Controller_Action (no session.event / admin redirect).
 *
 * Env: WHATSAPP_VERIFY_TOKEN (required for GET verify)
 *      WHATSAPP_APP_SECRET (required for POST signature verification)
 */
class WhatsappWebhookController extends Zend_Controller_Action
{
    public function init()
    {
        if ($this->_helper->hasHelper('layout')) {
            $this->_helper->layout->disableLayout();
        }
        $this->_helper->viewRenderer->setNoRender(true);
    }

    public function indexAction()
    {
        $request = $this->getRequest();
        $response = $this->getResponse();

        if ($request->isGet()) {
            $this->handleVerification($response);
            return;
        }

        if ($request->isPost()) {
            $this->handleWebhook($response);
            return;
        }

        $response->setHttpResponseCode(405);
        $response->setHeader('Allow', 'GET, POST', true);
        $response->setHeader('Content-Type', 'text/plain; charset=UTF-8', true);
        $response->setBody('Method Not Allowed');
    }

    /**
     * Meta GET verification: hub.mode, hub.verify_token, hub.challenge
     * (PHP converts query keys hub.* to hub_*).
     */
    protected function handleVerification(Zend_Controller_Response_Abstract $response)
    {
        $expectedToken = Louis_Whatsapp_Webhook::getVerifyToken();
        if ($expectedToken === '') {
            $response->setHttpResponseCode(503);
            $response->setHeader('Content-Type', 'text/plain; charset=UTF-8', true);
            $response->setBody('WHATSAPP_VERIFY_TOKEN is not configured');
            return;
        }

        $request = $this->getRequest();
        // PHP converts query keys hub.mode → hub_mode (see php.net query string dots).
        $mode = self::hubQueryParam($request, 'hub_mode', 'hub.mode');
        $token = trim(self::hubQueryParam($request, 'hub_verify_token', 'hub.verify_token'));
        $challenge = self::hubQueryParam($request, 'hub_challenge', 'hub.challenge');

        if ($mode === 'subscribe' && hash_equals($expectedToken, $token) && $challenge !== '') {
            $response->setHttpResponseCode(200);
            $response->setHeader('Content-Type', 'text/plain; charset=UTF-8', true);
            $response->setBody((string) $challenge);
            return;
        }

        $response->setHttpResponseCode(403);
        $response->setHeader('Content-Type', 'text/plain; charset=UTF-8', true);
        $response->setBody('Forbidden');
    }

    /**
     * Meta POST: JSON payload + X-Hub-Signature-256.
     */
    protected function handleWebhook(Zend_Controller_Response_Abstract $response)
    {
        $appSecret = Louis_Whatsapp_Webhook::getAppSecret();
        if ($appSecret === '') {
            $response->setHttpResponseCode(503);
            $response->setHeader('Content-Type', 'text/plain; charset=UTF-8', true);
            $response->setBody('WHATSAPP_APP_SECRET is not configured');
            return;
        }

        $rawBody = file_get_contents('php://input');
        if ($rawBody === false) {
            $rawBody = '';
        }

        $sigHeader = $this->getHubSignature256Header();
        if (!Louis_Whatsapp_Webhook::verifyHubSignature256($rawBody, $sigHeader, $appSecret)) {
            $response->setHttpResponseCode(403);
            $response->setHeader('Content-Type', 'text/plain; charset=UTF-8', true);
            $response->setBody('Invalid signature');
            return;
        }

        $payload = json_decode($rawBody, true);
        if (!is_array($payload)) {
            $response->setHttpResponseCode(400);
            $response->setHeader('Content-Type', 'text/plain; charset=UTF-8', true);
            $response->setBody('Invalid JSON');
            return;
        }

        // Hook: extend here (queue, DB, map phone_number_id → fk_event).
        if (defined('APPLICATION_ENV') && APPLICATION_ENV === 'developer') {
            error_log('[WhatsApp webhook] object: ' . (isset($payload['object']) ? $payload['object'] : ''));
        }

        $response->setHttpResponseCode(200);
        $response->setHeader('Content-Type', 'text/plain; charset=UTF-8', true);
        $response->setBody('EVENT_RECEIVED');
    }

    /**
     * @return string|null
     */
    protected function getHubSignature256Header()
    {
        if (isset($_SERVER['HTTP_X_HUB_SIGNATURE_256'])) {
            return (string) $_SERVER['HTTP_X_HUB_SIGNATURE_256'];
        }
        $request = $this->getRequest();
        if (method_exists($request, 'getHeader')) {
            $h = $request->getHeader('X-Hub-Signature-256');
            if ($h) {
                return (string) $h;
            }
        }
        return null;
    }

    /**
     * @param Zend_Controller_Request_Abstract $request
     * @param string $underscoreKey e.g. hub_mode
     * @param string $dottedKey       e.g. hub.mode (rare on some stacks)
     * @return string
     */
    protected static function hubQueryParam($request, $underscoreKey, $dottedKey)
    {
        $v = $request->getQuery($underscoreKey, null);
        if ($v !== null && $v !== '') {
            return (string) $v;
        }
        $v = $request->getQuery($dottedKey, null);
        if ($v !== null && $v !== '') {
            return (string) $v;
        }
        if (isset($_GET[$underscoreKey])) {
            return (string) $_GET[$underscoreKey];
        }
        if (isset($_GET[$dottedKey])) {
            return (string) $_GET[$dottedKey];
        }
        return '';
    }
}
