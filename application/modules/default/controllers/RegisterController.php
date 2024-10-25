<?php
class RegisterController extends Louis_Controller_Action
   {
	   public function init()
	   {
		   parent::init();
        /*
         *  $this->_helper->layout->setLayout('new');

			$this->view->headLink()->setStylesheet(TEMPLATE_URL. '/default/css/news.css');

			$this->view->headScript()->appendFile('/public/templates/news2017/default/js/custom-rec.js');
			$this->view->headLink()->appendStylesheet(TEMPLATE_URL.'/uploadifive/uploadifive.css');

				*/
    	}
    
      	public function indexAction()
      	{
            
            $mdlinvitee_type = new Model_Inviteetype();
            $mdltitle = new Model_Title();
            $mdlinvitee = new Model_Invitee();


            $evid=$_SESSION["eventid"];
            $options = array(
                'fk_event' => $evid
            );

            $this->view->valEvents=$_SESSION["event_name"];
            $this->view->invitee_type=$invitee_type = $mdlinvitee_type->get_details();
            $this->view->title=$title = $mdltitle->get_details($options);
      	}
		
		public function viewAction()
		{

		   
		}	

		public function responseAction()
		{

		}
		
		
		public function submitAction()
		{
			$this->_helper->viewRenderer->setNoRender(true);
			$this->_helper->layout->disableLayout();
			
			try{
			
			
	
			$db = Zend_Db_Table::getDefaultAdapter();
			$id = $this->_request->getParam('id');
			$name = $this->_request->getPost('name');
			$email = $this->_request->getPost('email');
			$address = $this->_request->getPost('address');
			$phone = $this->_request->getPost('phone');
			$message = $this->_request->getPost('message');
			$link = $this->_request->getPost('link');
			
			$filename = $this->_request->getPost('filename');
			$filetype = $this->_request->getPost('filetype');
			
			
	        $html = new Zend_View();
			$html->setScriptPath(APPLICATION_PATH . '/modules/default/views/emails/');
      
			// assign valeues
	 		 $html->assign('name', $name);
	 		 $html->assign('email', $email);
	 		 $html->assign('address', $address);
	 		 $html->assign('phone', $phone);
	 		 $html->assign('message', $message);
	 		 $html->assign('link', $link);
	  
	  $bodyText = $html->render('join_template.phtml');
			
				$connmail = new Zend_Mail_Transport_Smtp ( 'email-smtp.us-west-2.amazonaws.com', array ('auth' => 'login', 'username' => 'AKIAJOIWUE753HVCVEGA', 'password' => 'AkXPgoZnw1FdvEvNG1+SBoQ85o6lH8ZCveHSFXs9duUm', 'ssl' => 'ssl', 'port' => 465 ) );
			Zend_Mail::setDefaultTransport ( $connmail );
			$mail = new Zend_Mail ( 'UTF-8' );
			
			$mail->setBodyHtml($bodyText);
			$mail->setFrom ( 'hr@hoabinh-group.com','Hòa Bình Group');
		    $mail->addTo ( 'hr@hoabinh-group.com' );
			//$mail->addTo ( 'louis.standbyme@gmail.com' );
		
			//$mail->addTo ( 'hoabinhwebmaster@gmail.com' );
			//$mail->addTo ( 'info@vietnamevents.com' );
			//$mail->addTo ( 'info@hoabinh-group.com' );
			$mail->addCc($email);
			$mail->setSubject ( $name );
			
			if($filename != null){
			
			 $files = 'public/files/'.$filename;
			 $at = new Zend_Mime_Part(file_get_contents($files));
			// $at->type        = mime_content_type($file);
			 $at->type        = $filetype;
			// $at->type        = 'application/pdf';
			 $at->disposition = Zend_Mime::DISPOSITION_ATTACHMENT;
			 $at->encoding    = Zend_Mime::ENCODING_BASE64;
			 $at->filename    = basename($files);
			// $at->filename    = 'tuan';
			 $mail->addAttachment($at); 
			 }
			
			$mail->send();
			
			 } catch (Zend_Exception $e) {
					$errors = array(
					"Caught exception" => get_class($e),
					"Message" => $e->getMessage(),
					"Error code" => $e->getCode(),
					"File name" => $e->getFile(),
					"Line" => $e->getLine(),
					"Backtrace" => $e->getTraceAsString()
							      		);       
				$this->_helper->json($errors);	       
						      		     
						      		   }
		
		//	echo $id;
		return true;
		
		
		}
		
		
				public function uploadAction()
		{
			
			$this->_helper->viewRenderer->setNoRender(true);
			$this->_helper->layout->disableLayout();
		
			//$timestamp = time();
			//echo mime_content_type('public/files/26647-AsCA2016-Abstract_BASAB.doc');
		$uploadDir = '/public/files/';
		
		$fileTypes = array('jpg', 'jpeg', 'gif', 'png', 'doc', 'pdf', 'docx', 'zip');
				
	    $verifyToken = md5('unique_salt' . $_POST['timestamp']);
	   
	    	 if (!empty($_FILES) && $_POST['token'] == $verifyToken) {
			$tempFile   = $_FILES['Filedata']['tmp_name'];
		
	$uploadDir  = $_SERVER['DOCUMENT_ROOT'] . $uploadDir;
	$targetFile = $uploadDir . $_FILES['Filedata']['name'];
	

	// Validate the filetype
	$fileParts = pathinfo($_FILES['Filedata']['name']);
	
	if (in_array(strtolower($fileParts['extension']), $fileTypes)) {

			if(move_uploaded_file($tempFile, $targetFile)){
			
		 echo json_encode($_FILES);
     
			}
	  
	
		} else {
        
		// Duoi mo rong khong hop le
		echo output_message("Đuôi mở rộng không hợp lệ");

	}
	
	 }

		}

}
