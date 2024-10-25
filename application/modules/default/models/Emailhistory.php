<?php
class Model_Emailhistory extends Louis_Db_Table_Abstract {
     	protected $_name = 'email_history';
        protected $_primary = 'id';
		
		function get_details($options = array()) {
        $select = $this->_db->select()
        					->from(array('p' => $this->_name));
        										        					
        $id = $this->get_array_value($options, "id");
        if ($id) {
           $select->where('id = ?', $id);
        }

        $fk_program = $this->get_array_value($options, "fk_program");
        if ($fk_program) {
           $select->where('fk_program = ?', $fk_program);
        }
        $fk_invitee = $this->get_array_value($options, "fk_invitee");
        if ($fk_invitee) {
            $select->where('fk_invitee = ?', $fk_invitee);
        }

        $select->order('p.id desc');

       	$result = $this->_db->fetchAll($select);	
       	
       	if(count($result) > 0) {
                return $result;
            }else{
                return null;
            }				
    	}
}