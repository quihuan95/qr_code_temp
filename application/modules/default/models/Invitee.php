<?php
class Model_Invitee extends Louis_Db_Table_Abstract
{
    protected $_name = 'invitee';
    protected $_primary = 'id';

    function get_details($options = array())
    {
        $sum = $this->get_array_value($options, "sum");

        if ($sum) {
            $columns = array('COUNT(*) as total');
        } else {
            $columns = $this->get_array_value($options, "columns");
        }

        if ($columns === null) {
            $columns = "*";
        }

        $select = $this->_db->select()
            ->from(array('p' => $this->_name), $columns);

        $id = $this->get_array_value($options, "id");
        if ($id) {
            $select->where('id = ?', $id);
        }
        $checkedIn = $this->get_array_value($options, "checkedIn");
        if ($checkedIn) {
            $select->where('checkedIn = ?', $checkedIn);
        }

        $print = $this->get_array_value($options, "print");
        if ($print) {
            $select->where('print = ?', $print);
        }

        $fk_event = $this->get_array_value($options, "fk_event");
        if ($fk_event) {
            $select->where('fk_event = ?', $fk_event);
        }

        $delegate = $this->get_array_value($options, "delegate");
        if ($delegate) {
            $select->where('delegate = ?', $delegate);
        }

        $keyword = $this->get_array_value($options, "fullname");
        if ($keyword) {
            $select->where('fullname LIKE ?', "%{$keyword}%");
        }

        $qrcode = $this->get_array_value($options, "qrcode");
        if ($qrcode) {
            $select->where('qrcode LIKE ?', "%{$qrcode}%");
        }

        $select->order('p.code asc');

        $result = $this->_db->fetchAll($select);

        if ($sum) {
            return $result[0]['total'];
        }

        return count($result) > 0 ? $result : null;
    }

    public function getInviteeCheckedInTotal($eventid)
    {
        $options['sum'] = true;
        return $this->get_details(
            array_merge(array_merge($options, ['fk_event' => $eventid, 'checkedIn' => 1]))
        );
    }

    public function getInviteeTotal($eventid)
    {
        $options['sum'] = true;
        return $this->get_details(
            array_merge(array_merge($options, ['fk_event' => $eventid]))
        );
    }

    public function getCheckedInStatByDelegate($eventid)
    {
        $statByDelegate = [];
        $mdlInviteeType = new Model_Inviteetype();
        $inviteeType = $mdlInviteeType->get_details(['fk_event' => $eventid]);
        if (!empty($inviteeType)) {
            foreach ($inviteeType as $inviteeTypeItem) {
                $options = array(
                    'sum' => true,
                    'fk_event' => $eventid,
                    'delegate' => $inviteeTypeItem['name'],
                    'checkedIn' => 1
                );
                $checkinNumber = $this->get_details($options);

                $statByDelegate[] = [
                    'delegate' => $inviteeTypeItem['name'],
                    'value' => $checkinNumber
                ];
            }
        }
        return  $statByDelegate;
    }

    function getInviteeStats($eventId)
    {
        return [
            'inviteeCheckedInTotal' => $this->getInviteeCheckedInTotal($eventId),
            'inviteeTotal' => $this->getInviteeTotal($eventId),
            'checkedInStatByDelegate' => $this->getCheckedInStatByDelegate($eventId)
        ];
    }

    function get_arrIds($options = array())
    {
        $select = $this->_db->select()
            ->from(array('p' => $this->_name));

        $id = $this->get_array_value($options, "id");
        if ($id) {
            $select->where('id IN (?)', $id);
        }

        $select->order('p.id desc');

        $result = $this->_db->fetchAll($select);

        if (count($result) > 0) {
            return $result;
        } else {
            return null;
        }
    }

    public function generateRandomString($length = 25)
    {
        $characters = '0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $charactersLength = strlen($characters);
        $randomString = '';
        for ($i = 0; $i < $length; $i++) {
            $randomString .= $characters[rand(0, $charactersLength - 1)];
        }
        return $randomString;
    }

    function getStatus($options = array())
    {
        $select = $this->_db->select()
            ->from(array('p' => $this->_name), array('COUNT(*) as count'));


        $registered = $this->get_array_value($options, "registered");
        if ($registered) {
            $select->where('registered = ?', 1);
        }

        $checkedIn = $this->get_array_value($options, "checkedIn");
        if ($checkedIn) {
            $select->where('checkedIn = ?', 1);
        }

        $paid = $this->get_array_value($options, "paid");
        if ($paid) {
            $select->where('paid = ?', 1);
        }

        $event_id = $this->get_array_value($options, "event_id");
        if ($event_id) {
            $select->where('fk_event = ?', $event_id);
        }


        $result = $this->_db->fetchAll($select);

        if (count($result) > 0) {
            return $result[0]['count'];
        } else {
            return null;
        }
    }

    function vn_to_str($str)
    {
        $unicode = array(
            'a' => 'á|à|ả|ã|ạ|ă|ắ|ặ|ằ|ẳ|ẵ|â|ấ|ầ|ẩ|ẫ|ậ',
            'd' => 'đ',
            'e' => 'é|è|ẻ|ẽ|ẹ|ê|ế|ề|ể|ễ|ệ',
            'i' => 'í|ì|ỉ|ĩ|ị',
            'o' => 'ó|ò|ỏ|õ|ọ|ô|ố|ồ|ổ|ỗ|ộ|ơ|ớ|ờ|ở|ỡ|ợ',
            'u' => 'ú|ù|ủ|ũ|ụ|ư|ứ|ừ|ử|ữ|ự',
            'y' => 'ý|ỳ|ỷ|ỹ|ỵ',
            'A' => 'Á|À|Ả|Ã|Ạ|Ă|Ắ|Ặ|Ằ|Ẳ|Ẵ|Â|Ấ|Ầ|Ẩ|Ẫ|Ậ',
            'D' => 'Đ',
            'E' => 'É|È|Ẻ|Ẽ|Ẹ|Ê|Ế|Ề|Ể|Ễ|Ệ',
            'I' => 'Í|Ì|Ỉ|Ĩ|Ị',
            'O' => 'Ó|Ò|Ỏ|Õ|Ọ|Ô|Ố|Ồ|Ổ|Ỗ|Ộ|Ơ|Ớ|Ờ|Ở|Ỡ|Ợ',
            'U' => 'Ú|Ù|Ủ|Ũ|Ụ|Ư|Ứ|Ừ|Ử|Ữ|Ự',
            'Y' => 'Ý|Ỳ|Ỷ|Ỹ|Ỵ',
        );

        foreach ($unicode as $nonUnicode => $uni) {
            $str = preg_replace("/($uni)/i", $nonUnicode, $str);
        }
        $str = str_replace(' ', '_', $str);
        //$str = str_replace(' ','_',$str);		 
        return $str;
    }

    function vn_to_title($str)
    {
        $_text = '';
        $_str = trim($str);
        $l_str = strtolower($str);
        if (
            ($_str == 'ĐB - Tự do') || ($_str == 'ĐB - Học viên') || ($_str == 'ĐB - 63 tỉnh') ||
            ($_str == 'ĐB - Tỉnh') || ($_str == 'ĐB - Hãng') || ($_str == 'ĐB - Đà Nẵng') || ($_str == 'ĐB - Đà Nẵng')
        ) {
            $_text = 'ĐẠI BIỂU';
        } elseif ($_str == 'ĐB - VIP') {
            $_text = 'ĐẠI BIỂU VIP';
        } elseif ($_str == 'Chủ tọa') {
            $_text = 'CHỦ TỌA';
        } elseif ($_str == 'Báo cáo viên') {
            $_text = 'BÁO CÁO VIÊN';
        } else {
            $_text = $_str;
        }
        return $_text;
    }


    public function update_checkin($v, $id)
    {
        $_checkin = 0;
        if ($v == 0) {
            $_checkin = 1;
        }
        $checkin_update = "update " . $this->_name . " set checkedIn=$_checkin where id = $id";
        $this->_db->query($checkin_update);
    }
    public function update_checkin_all($event_id)
    {
        $checkin_update = "update " . $this->_name . " set checkedIn=0 where fk_event = $event_id";
        $this->_db->query($checkin_update);
    }
}
