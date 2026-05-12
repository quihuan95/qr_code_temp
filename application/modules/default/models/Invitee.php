<?php
class Model_Invitee extends Louis_Db_Table_Abstract
{
    protected $_name = 'invitee';
    protected $_primary = 'id';
    protected $_checkinHistoryTable = 'checkin_date';
    protected $_checkinHistoryColumns = null;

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
        $id = (int) $id;
        $inv = $this->get_one($id);
        if (!$inv) {
            return;
        }
        if ($v == 0) {
            $this->recordCheckinStamp($id, (int) $inv->fk_event, 'admin_custom');
        } else {
            $this->clearCheckinHistory($id);
        }
    }

    public function update_checkin_all($event_id)
    {
        $event_id = (int) $event_id;
        $this->resetCheckinsForEvent($event_id);
        $checkin_update = "update " . $this->_name . " set checkedIn=0, checkin_date=null where fk_event = {$event_id}";
        $this->_db->query($checkin_update);
    }

    /**
     * @param int[] $inviteeIds
     * @return array<int, string[]> keyed by invitee id, values = MySQL datetime strings oldest first
     */
    public function fetchCheckinTimesByInviteeIds(array $inviteeIds)
    {
        if (empty($inviteeIds)) {
            return [];
        }
        $fkColumn = $this->getCheckinInviteeColumn();
        $timeColumn = $this->getCheckinTimeColumn();
        $select = $this->_db->select()
            ->from($this->_checkinHistoryTable, [$fkColumn, $timeColumn])
            ->where("{$fkColumn} IN (?)", $inviteeIds)
            ->order("{$fkColumn} ASC")
            ->order("{$timeColumn} ASC");
        $rows = $this->_db->fetchAll($select);
        $grouped = [];
        foreach ($rows as $row) {
            $iid = (int) $row[$fkColumn];
            $grouped[$iid][] = $row[$timeColumn];
        }
        return $grouped;
    }

    /**
     * @param array<int, array<string, mixed>> $rows
     * @return array<int, array<string, mixed>>
     */
    public function attachCheckinTimesToInviteeRows($rows)
    {
        if (!is_array($rows) || empty($rows)) {
            return is_array($rows) ? $rows : [];
        }
        $ids = array_column($rows, 'id');
        if (empty($ids)) {
            return $rows;
        }
        $map = $this->fetchCheckinTimesByInviteeIds($ids);
        foreach ($rows as $k => $row) {
            $iid = isset($row['id']) ? (int) $row['id'] : 0;
            $rows[$k]['checkin_times'] = isset($map[$iid]) ? $map[$iid] : [];
        }
        return $rows;
    }

    /**
     * Distinct calendar days (Y-m-d) from all rows' checkin_times and fallback checkin_date, sorted ascending.
     *
     * @param array<int, array<string, mixed>> $rows
     * @return string[]
     */
    public function getDistinctCheckinDaysAcrossRows(array $rows)
    {
        $days = [];
        foreach ($rows as $row) {
            if (!is_array($row)) {
                continue;
            }
            $times = isset($row['checkin_times']) && is_array($row['checkin_times']) ? $row['checkin_times'] : [];
            foreach ($times as $t) {
                if ($t === null || $t === '') {
                    continue;
                }
                $ts = strtotime((string) $t);
                if ($ts === false) {
                    continue;
                }
                $days[date('Y-m-d', $ts)] = true;
            }
            if (empty($times) && !empty($row['checkin_date'])) {
                $ts = strtotime((string) $row['checkin_date']);
                if ($ts !== false) {
                    $days[date('Y-m-d', $ts)] = true;
                }
            }
        }
        $keys = array_keys($days);
        sort($keys);
        return $keys;
    }

    /**
     * @param array<string, mixed> $row
     * @param string[] $headerDays sorted Y-m-d
     * @return array<string, string[]> day key => list of H:i:s that day, chronological
     */
    public function getCheckinTimesByDayForRow(array $row, array $headerDays)
    {
        $byDay = [];
        foreach ($headerDays as $d) {
            $byDay[$d] = [];
        }
        $points = [];
        $times = isset($row['checkin_times']) && is_array($row['checkin_times']) ? $row['checkin_times'] : [];
        foreach ($times as $t) {
            if ($t === null || $t === '') {
                continue;
            }
            $ts = strtotime((string) $t);
            if ($ts === false) {
                continue;
            }
            $points[] = $ts;
        }
        if (empty($points) && !empty($row['checkin_date'])) {
            $ts = strtotime((string) $row['checkin_date']);
            if ($ts !== false) {
                $points[] = $ts;
            }
        }
        sort($points);
        foreach ($points as $ts) {
            $d = date('Y-m-d', $ts);
            if (!array_key_exists($d, $byDay)) {
                continue;
            }
            $byDay[$d][] = date('H:i:s', $ts);
        }

        return $byDay;
    }

    /**
     * Adds checkin_header_days and checkin_times_by_day on each row (for partialLoop / views).
     *
     * @param array<int, array<string, mixed>> $rows
     * @return array<int, array<string, mixed>>
     */
    public function attachCheckinDayColumnLayout(array $rows)
    {
        if (!is_array($rows) || $rows === []) {
            return $rows;
        }
        $headerDays = $this->getDistinctCheckinDaysAcrossRows($rows);
        foreach ($rows as $k => $row) {
            if (!is_array($row)) {
                continue;
            }
            $rows[$k]['checkin_header_days'] = $headerDays;
            $rows[$k]['checkin_times_by_day'] = $this->getCheckinTimesByDayForRow($row, $headerDays);
        }
        return $rows;
    }

    /**
     * @return string[]
     */
    public function getCheckinTimesForInvitee($inviteeId)
    {
        $iid = (int) $inviteeId;
        $map = $this->fetchCheckinTimesByInviteeIds([$iid]);
        return isset($map[$iid]) ? $map[$iid] : [];
    }

    public function deleteCheckinRowsForInvitee($inviteeId)
    {
        $fkColumn = $this->getCheckinInviteeColumn();
        return $this->_db->delete($this->_checkinHistoryTable, ["{$fkColumn} = ?" => (int) $inviteeId]);
    }

    public function resetCheckinsForEvent($eventId)
    {
        $eid = (int) $eventId;
        $fkColumn = $this->getCheckinInviteeColumn();
        $sql = "DELETE ic FROM {$this->_checkinHistoryTable} ic INNER JOIN {$this->_name} i ON i.id = ic.{$fkColumn} WHERE i.fk_event = {$eid}";
        $this->_db->query($sql);
    }

    /**
     * Records one check-in event; sets invitee.checkedIn=1 and invitee.checkin_date to this stamp (latest).
     *
     * @return Zend_Db_Table_Row_Abstract|null
     */
    public function recordCheckinStamp($inviteeId, $eventId, $source = 'unknown')
    {
        $db = Zend_Db_Table::getDefaultAdapter();
        $now = date('Y-m-d H:i:s');
        $iid = (int) $inviteeId;
        $eid = (int) $eventId;
        $fkColumn = $this->getCheckinInviteeColumn();
        $timeColumn = $this->getCheckinTimeColumn();
        $columns = $this->getCheckinHistoryColumns();
        $db->beginTransaction();
        try {
            $insertData = [
                $fkColumn => $iid,
                $timeColumn => $now,
            ];
            if (isset($columns['fk_event'])) {
                $insertData['fk_event'] = $eid;
            }
            if (isset($columns['source'])) {
                $insertData['source'] = $source;
            }
            $db->insert($this->_checkinHistoryTable, $insertData);
            $this->update_where(
                ['checkedIn' => 1, 'checkin_date' => $now],
                ['id' => $iid]
            );
            $db->commit();
        } catch (Exception $e) {
            $db->rollBack();
            throw $e;
        }

        return $this->get_one($iid);
    }

    /**
     * Removes all stamps and clears invitee check-in flags.
     *
     * @return Zend_Db_Table_Row_Abstract|null
     */
    public function clearCheckinHistory($inviteeId)
    {
        $iid = (int) $inviteeId;
        $fkColumn = $this->getCheckinInviteeColumn();
        $db = Zend_Db_Table::getDefaultAdapter();
        $db->beginTransaction();
        try {
            $db->delete($this->_checkinHistoryTable, ["{$fkColumn} = ?" => $iid]);
            $this->update_where(
                ['checkedIn' => 0, 'checkin_date' => null],
                ['id' => $iid]
            );
            $db->commit();
        } catch (Exception $e) {
            $db->rollBack();
            throw $e;
        }

        return $this->get_one($iid);
    }

    private function getCheckinHistoryColumns()
    {
        if (is_array($this->_checkinHistoryColumns)) {
            return $this->_checkinHistoryColumns;
        }
        $columns = [];
        foreach ((array) $this->_db->describeTable($this->_checkinHistoryTable) as $name => $meta) {
            $columns[$name] = $meta;
        }
        $this->_checkinHistoryColumns = $columns;
        return $this->_checkinHistoryColumns;
    }

    private function getCheckinInviteeColumn()
    {
        $columns = $this->getCheckinHistoryColumns();
        foreach (['fk_invitee', 'invitee_id', 'invitee'] as $candidate) {
            if (isset($columns[$candidate])) {
                return $candidate;
            }
        }
        throw new Exception("Table {$this->_checkinHistoryTable} missing invitee reference column");
    }

    private function getCheckinTimeColumn()
    {
        $columns = $this->getCheckinHistoryColumns();
        foreach (['checked_at', 'checkin_date', 'checked_time', 'created_at'] as $candidate) {
            if (isset($columns[$candidate])) {
                return $candidate;
            }
        }
        throw new Exception("Table {$this->_checkinHistoryTable} missing checkin datetime column");
    }
}
