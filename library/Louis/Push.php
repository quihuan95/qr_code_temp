<?php

namespace Louis;

use Pusher\Pusher;

class Push
{

    private $pusher;

    public function __construct()
    {
        $options = [
            'cluster' => getenv('PUSHER_APP_CLUSTER') ?: 'ap1',
            'useTLS' => true
        ];

        $this->pusher = new Pusher(
            getenv('PUSHER_APP_KEY') ?: PUSHER_APP_KEY,
            getenv('PUSHER_APP_SECRET') ?: PUSHER_APP_SECRET,
            getenv('PUSHER_APP_ID') ?: PUSHER_APP_ID,
            $options
        );
    }

    public function trigger($channel, $event, $data)
    {
        return $this->pusher->trigger($channel, $event, $data);
    }
}
