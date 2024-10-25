<?php 
class AdminSmtpconfigController extends Louis_Controller_Action
{ 	
		public function init()
		{
			 parent::init();
			 $this->_rec = new Model_Smtpconfig();
			 $this->view->headScript()->appendFile('https://code.jquery.com/jquery-1.9.1.js');
			 
		}
		
		public function indexAction(){
			$result = $this->_rec->get_details();		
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
			$mdlSmtp=new Model_Smtpconfig();
			//$mdlAccommodation = new Model_Events();
			$options = array(
				'id' => $id
			);

			$smtp=$mdlSmtp->get_one_where($options);


			$this->view->id = $smtp->id;
			$this->view->SmtpHost = $smtp->SmtpHost;
			$this->view->SmtpUsername = $smtp->SmtpUsername;
			$this->view->SmtpPassword = $smtp->SmtpPassword;
			$this->view->SendName = $smtp->SendName;
			$this->view->DisplayName = $smtp->DisplayName;
            $this->view->ssl = $smtp->ssl;
			$this->view->Port = $smtp->Port;


			//$this->view->country_id = $hotel->country_id;
			
		}

	public function create2Action(){				
			$this->_helper->viewRenderer->setNoRender(true);
		    $this->_helper->layout->disableLayout();
			
			
			$default_smtp=new Model_Smtpconfig();
			$params = $this->_request->getParams();	
		  //Zend_Debug::dump($params);
		 //die;
		  $data = array(
				'SmtpHost' =>  $params['txtSmtpHost'],
				  'Port' =>  $params['txtPort'],
				  'SmtpUsername' =>  $params['txtSmtpUsername'],
				  'SmtpPassword' =>  $params['txtSmtpPassword'],
				  'SendName' =>  $params['txtSendName'],
				  'DisplayName' =>  $params['txtDisplayName'],
                  'ssl' =>  $params['txtSSL'],
				  'create_user' =>  '',
				  'create_date' =>  strtotime(date("m/d/Y H:i:s")),
				  'deleted' =>  0,
				  'status' =>  0
				);
		  
			$id =  $default_smtp->save($data);
		   if($id){
			   $this->_redirect("/admin/smtpconfig");
		   }
	}

    public function changestatusAction()
    {
        $this->_helper->viewRenderer->setNoRender(true);
        $this->_helper->layout->disableLayout();
        $db = Zend_Db_Table::getDefaultAdapter();
        $up = "update smtpconfig set status=0";
        $db->query($up);

        $default_smtp=new Model_Smtpconfig();
        $params = $this->_request->getParams();

        $data = array(
            'status' => 1
        );

        $default_smtp->update_where(
            $data,
            array('id' => $params['id'])
        );

        $this->_redirect("/admin/smtpconfig");
    }

		public function saveAction(){
			$this->_helper->viewRenderer->setNoRender(true);
		    $this->_helper->layout->disableLayout();
			
			
			$default_smtp=new Model_Smtpconfig();
			$params = $this->_request->getParams();	
		  
		  $data = array(
				'SmtpHost' => $params['txtSmtpHost'],
				'SmtpUsername' => $params['txtSmtpUsername'],
				'SmtpPassword' => $params['txtSmtpPassword'],
				'SendName' => $params['txtSendName'],
				'DisplayName' => $params['txtDisplayName'],
                'ssl' =>  $params['txtSSL'],
				'Port' => $params['txtPort']
				);
		  
		   $default_smtp->update_where(
				$data,
				array('id' => $params['hdid'])
				
		   );

		   $this->_redirect("/admin/smtpconfig");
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
            $db = Zend_Db_Table::getDefaultAdapter();

			//$this->_rec->delete_where(array('id' => $id));
            $del = "delete from smtpconfig where id = $id";
            $db->query($del);
			return $this->_redirect('/admin/smtpconfig');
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