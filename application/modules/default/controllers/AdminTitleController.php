<?php 
class AdminTitleController extends Louis_Controller_Action
{ 	
		public function init()
		{
			 parent::init();
			 $this->_rec = new Model_Title();
			 $this->view->headScript()->appendFile('https://code.jquery.com/jquery-1.9.1.js');
			 
		}
		
		public function indexAction(){
            $events_id=$_SESSION["eventid"];
            $options = array();
            $options = array(
                'fk_event' => $events_id
            );
			$result = $this->_rec->get_details($options);
			$this->view->products = $result;
		}
		
		public function createAction()
		{			
		//	$this->view->id = $this->_request->getParam('hotel');
			//$productForm->setAction('/admin/defaulthotel/create');
			//$this->view->form = $productForm;
		}
	
	
		public function editAction() 
		{
            $id = $this->_request->getParam('id');
            $options = array();
            $mdlPosition=new Model_Title();
            $options = array(
                'id' => $id
            );
            $position=$mdlPosition->get_one_where($options);

            $this->view->id = $position->id;
            $this->view->name = $position->name;
            $this->view->notes = $position->notes;
            $this->view->orders = $position->orders;
		}

	    public function create2Action(){
			$this->_helper->viewRenderer->setNoRender(true);
		    $this->_helper->layout->disableLayout();
			
			$position=new Model_Title();
			$params = $this->_request->getParams();
            $events_id=$_SESSION["eventid"];

		  $data = array(
                'fk_event' =>  $events_id,
				'name' =>  $params['txtTenchucdanh'],
                'orders' =>  $params['txtThutu'],
				'notes' =>  $params['txtGhichu'],
				'create_date' =>  strtotime(date("m/d/Y H:i:s")),
				'deleted' =>  0,
				'status' =>  0
				);
		  
			$id =  $position->save($data);
		   if($id){
			  
			   $this->_redirect("/admin/title/");
		   }
		
	}
		public function saveAction(){
			$this->_helper->viewRenderer->setNoRender(true);
		    $this->_helper->layout->disableLayout();

            $position=new Model_Title();
            $params = $this->_request->getParams();

            $data = array(
                'name' => $params['txtTenchucvu'],
                'orders' => $params['txtThutu'],
                'notes' => $params['txtGhichu']
            );

            $id=$position->update_where(
                $data,
                array('id' => $params['hdID'])

            );
            if($id){
                $this->_redirect("/admin/title");
            }
		}
		
	
	public function deleteAction()
	{	
		if($_SESSION["username_tmp"]=='customer'){
			header("Location: http://qr.hoabinhtourist.com/admin/pages/index");
			exit;
		}
		
			$this->_helper->viewRenderer->setNoRender(true);
			$this->_helper->layout->disableLayout();
			$id = $this->_request->getParam('id');
			
			$this->_rec->delete_where(array('id' => $id));
			return $this->_redirect('/admin/title');
	}
	
	
		
	public function getProductById($id){
		 $currentProduct = $this->find($id)->current();
		 if ($currentProduct) {
       return $currentProduct;
	   } else {
        return false;
		}
		}
		
	
}