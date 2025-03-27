<?php

use Pusher\Pusher;

class Zend_Controller_Action_Helper_Pusher extends Zend_Controller_Action_Helper_Abstract
{
    private $pusher;
    private $isEnabled;

    public function __construct()
    {
        // Kiểm tra biến môi trường để bật/tắt Pusher
        $this->isEnabled = (getenv('PUSHER_ENABLED') !== false)
            ? filter_var(getenv('PUSHER_ENABLED'), FILTER_VALIDATE_BOOLEAN)
            : true; // Mặc định bật nếu không khai báo

        if ($this->isEnabled) {
            $options = [
                'cluster' => getenv('PUSHER_APP_CLUSTER') ?: 'ap1',
                'useTLS'  => true
            ];

            $this->pusher = new Pusher(
                getenv('PUSHER_APP_KEY') ?: PUSHER_APP_KEY,
                getenv('PUSHER_APP_SECRET') ?: PUSHER_APP_SECRET,
                getenv('PUSHER_APP_ID') ?: PUSHER_APP_ID,
                $options
            );
        }
    }

    public function direct()
    {
        return $this;
    }

    public function trigger($channel, $event, $data)
    {
        if (!$this->isEnabled) {
            // Không gửi event, chỉ log hoặc trả về false
            return false;
        }

        return $this->pusher->trigger($channel, $event, $data);
    }
}
}
