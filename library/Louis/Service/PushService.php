<?php

namespace Louis\Service;

use Louis_Session;
use Louis\Push;

class PushService
{
    protected $pusher;

    public function __construct()
    {
        $this->pusher = new Push();
    }

    public function pushCheckinUpdate($invitee)
    {
        $session = new Louis_Session('event');
        $eventId = $session->event['id'];
        $inviteeUpdate = $invitee->getTable()->get_one($invitee->id);
        $inviteeStats = $invitee->getTable()->getInviteeStats($eventId);
        try {
            $inviteeArr = $inviteeUpdate->toArray();
            $inviteeArr['checkin_times'] = (new \Model_Invitee())->getCheckinTimesForInvitee((int) $inviteeUpdate->id);

            $this->pusher->trigger('checkin-channel', 'CheckinUpdated', [
                'id' => $inviteeUpdate->qrcode,
                'name' => $eventId,
                'invitee' => $inviteeArr,
                'inviteeCheckedInTotal' => $inviteeStats['inviteeCheckedInTotal'],
                'inviteeTotal' => $inviteeStats['inviteeTotal'],
                'checkedInStatByDelegate' => $inviteeStats['checkedInStatByDelegate'],
                'checked_in' => $inviteeUpdate->checkedIn
            ]);
        } catch (\Exception $e) {
            // Log error but don't break flow
            error_log($e->getMessage());
        }

        return $inviteeStats;
    }
}
