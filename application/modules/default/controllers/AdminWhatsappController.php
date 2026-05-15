<?php

class AdminWhatsappController extends Louis_Controller_Action
{
    public function init()
    {
        parent::init();
    }

    public function indexAction()
    {
        $this->view->configured = Louis_Whatsapp_Webhook::isSendConfigured();
        $this->view->phoneNumberId = Louis_Whatsapp_Webhook::getPhoneNumberId();
        $accessToken = Louis_Whatsapp_Webhook::getAccessToken();
        $this->view->hasAccessToken = $accessToken !== '';
        $this->view->accessTokenLength = strlen($accessToken);
        $this->view->webhookUrl = 'https://qr.websitehoinghi.com/api/whatsapp/webhook';

        if ($this->view->configured) {
            $client = new Louis_Whatsapp_Client();
            $this->view->tokenCheck = $client->verifyAccessToken();
        }

        $flash = new Zend_Session_Namespace('whatsapp_send_flash');
        if (!empty($flash->result)) {
            $this->view->sendResult = $flash->result;
            unset($flash->result);
        }
    }

    public function sendAction()
    {
        $this->_helper->viewRenderer->setNoRender(true);
        $this->_helper->layout->disableLayout();

        if (!$this->getRequest()->isPost()) {
            return $this->_redirect('/admin/whatsapp');
        }

        $params = $this->getRequest()->getParams();
        $type = isset($params['send_type']) ? $params['send_type'] : 'template';
        $to = isset($params['to']) ? $params['to'] : '';
        $client = new Louis_Whatsapp_Client();

        if ($type === 'text') {
            $body = isset($params['text_body']) ? $params['text_body'] : '';
            $result = $client->sendText($to, $body);
        } else {
            $templateName = isset($params['template_name']) ? trim($params['template_name']) : 'hello_world';
            $lang = isset($params['template_lang']) ? trim($params['template_lang']) : 'en_US';
            $paramsRaw = isset($params['template_params']) ? trim($params['template_params']) : '';
            $bodyParams = array();
            if ($paramsRaw !== '') {
                $parts = preg_split('/\r\n|\n|,/', $paramsRaw);
                foreach ($parts as $part) {
                    $part = trim($part);
                    if ($part !== '') {
                        $bodyParams[] = $part;
                    }
                }
            }
            $result = $client->sendTemplate($to, $templateName, $lang, $bodyParams);
        }

        $flash = new Zend_Session_Namespace('whatsapp_send_flash');
        $flash->result = array(
            'ok'    => $result['ok'],
            'http'  => $result['http'],
            'error' => $result['error'],
            'raw'   => $result['raw'],
            'type'  => $type,
            'to'    => $to,
        );
        if ($result['ok'] && is_array($result['data']) && isset($result['data']['messages'][0]['id'])) {
            $flash->result['message_id'] = $result['data']['messages'][0]['id'];
        }

        return $this->_redirect('/admin/whatsapp');
    }
}
