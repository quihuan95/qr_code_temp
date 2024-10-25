<?php
class Model_AsemRegistered extends Louis_Db_Table_Abstract {
     	protected $_name = 'registration_registered';
        protected $_primary = 'id';
		
		function get_details($options = array()) {
        $select = $this->_dbAsem->select()
        					->from(array('p' => $this->_name));
        										        					
        $id = $this->get_array_value($options, "id");
        if ($id) {
           $select->where('id = ?', $id);
        }
            $guest_code = $this->get_array_value($options, "guest_code");
            if ($guest_code) {
                $select->where('guest_code = ?', $guest_code);
            }

        $fk_event = $this->get_array_value($options, "fk_event");
        if ($fk_event) {
           $select->where('fk_event = ?', $fk_event);
        }

        $keyword = $this->get_array_value($options, "fullname");
        if ($keyword) {
           $select->where('fullname LIKE ?', "%{$keyword}%");
        }




        $select->order('p.id desc');

       	$result = $this->_dbAsem->fetchAll($select);	
       	
       	if(count($result) > 0) {
                return $result;
            }else{
                return null;
            }				
    	}

    

}