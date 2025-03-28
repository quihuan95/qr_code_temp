<?php

use Pusher\Pusher;
use Pusher\PusherException;

class Zend_Controller_Action_Helper_PusherTest extends Zend_Controller_Action_Helper_Abstract
{
    private $pusher;
    private $isEnabled;
    private $log;

    public function __construct()
    {
        // Lấy logger riêng cho Pusher từ Registry
        $this->log = Zend_Registry::isRegistered('pusher_log')
            ? Zend_Registry::get('pusher_log')
            : null;

        $this->isEnabled = true;

        if ($this->isEnabled) {
            $options = [
                'cluster' => PUSHER_APP_CLUSTER ?: 'ap1',
                'useTLS' => true,
                'debug' => true,
                'log' => function ($msg) {
                    if (Zend_Registry::isRegistered('pusher_log')) {
                        Zend_Registry::get('pusher_log')->debug('[Pusher Debug] ' . $msg);
                    } else {
                        error_log('[Pusher Debug] ' . $msg);
                    }
                },
                'timeout' => 3
            ];

            try {
                $this->pusher = new Pusher(
                    PUSHER_APP_KEY,
                    PUSHER_APP_SECRET,
                    PUSHER_APP_ID,
                    $options
                );
                $this->log && $this->log->info("Pusher initialized successfully");
            } catch (PusherException $e) {
                $this->log && $this->log->err('[Pusher Init Error] ' . $e->getMessage());
            }
        } else {
            $this->log && $this->log->info("Pusher is disabled by config");
        }
    }

    public function direct()
    {
        return $this;
    }

    public function trigger($channel, $event, $data)
    {
        if (!$this->isEnabled) {
            $this->log && $this->log->info("[Pusher] Trigger skipped: Pusher is disabled");
            return false;
        }

        try {
            $this->log && $this->log->debug("[Pusher] Triggering event '$event' on channel '$channel' with data: " . json_encode($data));

            $response = $this->pusher->trigger($channel, $event, $data);
            echo '<pre>';
            print_r($response, );
            echo '</pre>';
            if (!$response) {
                $this->log && $this->log->err("[Pusher] Trigger failed: " . json_encode($this->pusher->getLastResponse()));
            } else {
                $this->log && $this->log->info("[Pusher] Event '$event' triggered successfully on '$channel'");
            }

            return $response;

        } catch (PusherException $e) {
            echo '<pre>';
            print_r($e);
            echo '</pre>';
            $this->log && $this->log->err('[Pusher Exception] ' . $e->getMessage());
            return false;
        }
    }
}

