<?php
class Model_Smtpconfig extends Louis_Db_Table_Abstract
{
   protected $_name = 'smtpconfig';
   protected $_primary = 'id';

   function get_details($options = array())
   {

      $columns = $this->get_array_value($options, "columns");
      if ($columns === null) {
         $columns = "*";
      }
      $select = $this->_db->select()
         ->from(array('p' => $this->_name), $columns);

      $id = $this->get_array_value($options, "id");
      if ($id) {
         $select->where('id = ?', $id);
      }

      $status = $this->get_array_value($options, "status");
      if ($status) {
         $select->where('status = ?', $status);
      }

      $deleted = $this->get_array_value($options, "deleted");
      if ($deleted) {
         $select->where('deleted = ?', $status);
      }

      $select->order('p.id desc');
      $result = $this->_db->fetchAll($select);

      if (count($result) > 0) {
         return $result;
      } else {
         return null;
      }
   }


   public function delete($id)
   {
      $delete = "delete FROM " . $this->_name . " where id = $id";
      $this->_db->query($delete);
   }
}
