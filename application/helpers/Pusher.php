<?php

use Pusher\Pusher;

class Zend_Controller_Action_Helper_Pusher extends Zend_Controller_Action_Helper_Abstract
{
    private $pusher;

    public function __construct()
    {
        $options = [
            'cluster' => getenv('PUSHER_APP_CLUSTER') ?: 'ap1',
            'useTLS' => true
        ];

        $this->pusher = new Pusher(
            getenv('PUSHER_APP_KEY') ?: 'd75e93f0b4304d5ebe5b',
            getenv('PUSHER_APP_SECRET') ?: 'd4e8a0d6c1b9630771f8',
            getenv('PUSHER_APP_ID') ?: '1902425',
            $options
        );
    }

    public function direct()
    {
        return $this;
    }

    public function trigger($channel, $event, $data)
    {
        return $this->pusher->trigger($channel, $event, $data);
    }
}
