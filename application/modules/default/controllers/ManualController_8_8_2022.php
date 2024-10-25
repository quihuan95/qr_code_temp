<?php
class ManualController extends Louis_Controller_Action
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
            $this->view->headTitle('Search & Check-in');
      	}
public function index3Action()
		{
			$this->view->headTitle('Invitee List');
		   
		}

    public function prinbyidilistAction(){
        $this->_helper->viewRenderer->setNoRender(true);
        $this->_helper->layout->disableLayout();
        $params = $this->_request->getParams();
        $id=$params['id'];

        $options = array();
        $options = array(
            'id' => $id
        );
        $mdlInvitee=new Model_Invitee();
        $invitee=$mdlInvitee->get_one_where($options);

        //Zend_Debug::dump($invitee);
        //die;
        if($invitee!=null){
            $data = array(
                'checkedIn' => 1
            );
            $id22=$mdlInvitee->update_where(
                $data,
                array('id' => $invitee['id'])
            );

            $og=strtolower($invitee->organization);//strtolower($mdlInvitee->vn_to_str($invitee->organization));
            $fullname_low=strtolower($invitee->fullname);//strtolower($mdlInvitee->vn_to_str($invitee->fullname));

            $sokytu_fullname = strlen($fullname_low);
            $sokytu_og = strlen($og);
            $str_space1='';
            if($sokytu_fullname>18){
                if ($sokytu_og>28){
                    $str_space1="";//margin-top: -15px!important;
                }else{
                    $str_space1="";//margin-top: -12px!important;
                }
            }else{
                $str_space1="";//margin-top: -10px!important;
            }

            /*if(($invitee->qrcode=='ISTP30VN-024') || ($invitee->qrcode=='ISTP30-O023')){
                $str_space1="margin-top: -20px!important;";
            }*/


            $html='';
            $html.='<div id="print_card" style="display: none;">
                       <table border="0" style="width: 100%;" cellpadding="0">
                            <tr>
                            <td style="text-align: center;vertical-align: middle;width: 100%;">                                                        
							<div>
							<span style="text-align:center;padding:0px !important;margin:0px !important;font-size: 11px;margin-left: 5px !important;margin-right: 5px !important;display: block;"><b>'.strtoupper($fullname_low).'</b></span>
                            <span style="text-align:center;padding:0px !important;margin:0px !important;font-size: 11px;margin-left: 5px !important;margin-right: 5px !important;display: block;">'.$invitee->organization.'</span>
                            
                            </div>
                            </td>
                            </tr>
                       </table>
                     </div>';


            echo $html;

        }
        else{
            echo '0';
        }
    }

    public function prinbyidAction(){
        $this->_helper->viewRenderer->setNoRender(true);
        $this->_helper->layout->disableLayout();
        $params = $this->_request->getParams();
        $id=$params['id'];

        $options = array();
        $options = array(
            'id' => $id
        );
        $mdlInvitee=new Model_Invitee();
        $invitee=$mdlInvitee->get_one_where($options);

        //Zend_Debug::dump($invitee);
        //die;
        if($invitee!=null){
            $data = array(
                'checkedIn' => 1
            );
            $id22=$mdlInvitee->update_where(
                $data,
                array('id' => $invitee['id'])
            );

            $og=strtolower($invitee->organization);//strtolower($mdlInvitee->vn_to_str($invitee->organization));
            $fullname_low=strtolower($invitee->fullname);//strtolower($mdlInvitee->vn_to_str($invitee->fullname));

            $sokytu_fullname = strlen($fullname_low);
            $sokytu_og = strlen($og);
            $str_space1="";//margin-top: -15px!important;
            /*if($sokytu_fullname>18){
                if ($sokytu_og>28){
                    $str_space1="margin-top: -15px!important;";
                }else{
                    $str_space1="margin-top: -12px!important;";
                }
            }else{
                $str_space1="margin-top: -10px!important;";
            }

            if(($invitee->qrcode=='ISTP30VN-024') || ($invitee->qrcode=='ISTP30-O023')){
                $str_space1="margin-top: -20px!important;";
            }*/
            
            $_delegate=$mdlInvitee->vn_to_title($invitee->delegate);
            $fullname_u=strtoupper($invitee->title).' '.strtoupper($invitee->fullname);

             $html='';
             if($_delegate=='ĐẠI BIỂU VIP'){
                $html.='<div id="print_card" style="display: none;">
                  <table border="0" style="width: 100%;" cellpadding="0">
                       <tr>
                       <td style="text-align: center;vertical-align: middle;width: 100%;">                     
                <div style="'.$str_space1.'">
                <span style="text-align:center;padding:0px !important;margin:25px 0 0 0!important;font-size: 20px;margin-left: -15px !important;margin-right: -15px !important;display: block;"><b>ĐẠI BIỂU VIP</b></span>
                       </div>
                       </td>
                       </tr>
                  </table>
                </div>';
                echo $html;
                die();
             }
            $html.='<div id="print_card" style="display: none;">
              <table border="0" style="width: 100%;" cellpadding="0">
                   <tr>
                   <td style="text-align: center;vertical-align: middle;width: 100%;">                     
            <div style="margin-bottom:-10px;">
            <span style="text-align:center;padding:0px !important;margin:10px 0 0 0!important;font-size: 20px;margin-left: -15px !important;margin-right: -15px !important;display: block;"><b>'.strtoupper($_delegate).'</b></span>
                   <span style="text-align:center;padding:0px !important;margin:5px 0!important;font-size: 8px;margin-left: -15px!important;margin-right: -15px!important;display: block;">'.$fullname_u.'</span>                         
                   <span style="text-align:center;padding:0px !important;margin:0px !important;font-size: 8px;margin-left: -15px!important;margin-right: -15px!important;display: block;"><b>ID: '.$invitee->qrcode.'</b></span></div>
                   </td>
                   </tr>
              </table>
            </div>';
            

            echo $html;

        }
        else{
            echo '0';
        }
    }

    public function checkinautoAction(){
        $this->_helper->viewRenderer->setNoRender(true);
        $this->_helper->layout->disableLayout();
        $params = $this->_request->getParams();
        $mathe=trim($params['txtMatheEdit']);

        $options = array();
        $options = array(
            'qrcode' => $mathe
        );
        $mdlInvitee=new Model_Invitee();
        $invitee=$mdlInvitee->get_one_where($options);

        //Zend_Debug::dump($invitee);
        //die;
        if($invitee!=null){
            $data = array(
                'checkedIn' => 1
            );
            $id22=$mdlInvitee->update_where(
                $data,
                array('id' => $invitee['id'])
            );

            $og=strtolower($invitee->organization);//strtolower($mdlInvitee->vn_to_str($invitee->organization));
			$fullname_low=strtolower($invitee->fullname);//strtolower($mdlInvitee->vn_to_str($invitee->fullname));

            $sokytu_fullname = strlen($fullname_low);
            $sokytu_og = strlen($og);
            $str_space1='';
            if($sokytu_fullname>18){
                    if ($sokytu_og>28){
                        $str_space1="";//margin-top: -15px!important;
                    }else{
                        $str_space1="";//margin-top: -12px!important;
                    }
            }else{
                $str_space1="";//margin-top: -10px!important;
            }

            $_delegate=$mdlInvitee->vn_to_title($invitee->delegate);
            $fullname_u=strtoupper($invitee->title).' '.strtoupper($invitee->fullname);

                $html='';
            $html.='<h1 style="text-align: center;color: #337ab7;">'.$invitee->fullname.'</h1>
            <table style="width: 98%;margin: 0 auto;background-color: #ffffff;border-radius: 5px;">
                <tr>
                    <td style="text-align: left;vertical-align: middle;width: 20%;">Name </td>
                    <td style="text-align: left;vertical-align: middle;">'.$invitee->title.' '.$invitee->fullname.'</td>
                </tr>
				
				<tr>
                    <td style="text-align: left;vertical-align: middle;width: 20%;">Organization </td>
                    <td style="text-align: left;vertical-align: middle;">'.$invitee->organization.'</td>
                </tr>
                <tr>
                    <td style="text-align: left;vertical-align: middle;width: 20%;">Phone </td>
                    <td style="text-align: left;vertical-align: middle;">'.$invitee->phone.'</td>
                </tr>
                <tr>
                    <td style="text-align: left;vertical-align: middle;width: 20%;">Email </td>
                    <td style="text-align: left;vertical-align: middle;">'.$invitee->email.'</td>
                </tr>
                <tr>
                    <td style="text-align: left;vertical-align: middle;width: 20%;">Address </td>
                    <td style="text-align: left;vertical-align: middle;">'.$invitee->address.'</td>
                </tr>
                <tr>
                    <td style="text-align: left;vertical-align: middle;width: 20%;">Conference Type </td>
                    <td style="text-align: left;vertical-align: middle;">'.$invitee->delegate.'</td>
                </tr>
				<tr>
                    <td style="text-align: left;vertical-align: middle;width: 20%;">Fee </td>
                    <td style="text-align: left;vertical-align: middle;">'.$invitee->fee.'</td>
                </tr>
                <tr>
                    <td style="text-align: left;vertical-align: middle;width: 20%;">Create date </td>
                    <td style="text-align: left;vertical-align: middle;">'.$invitee->create_date.'</td>
                </tr>
				<tr>
                    <td style="text-align: left;vertical-align: middle;width: 20%;">Status </td>
                    <td style="text-align: left;vertical-align: middle;">'.$invitee->status.'</td>
                </tr>
				<tr>
                    <td style="text-align: left;vertical-align: middle;width: 20%;">Notes </td>
                    <td style="text-align: left;vertical-align: middle;">'.$invitee->notes.'</td>
                </tr>
				
				
				
                <tr>
                    <td style="text-align: left;vertical-align: middle;width: 20%;">Ticket Code </td>
                    <td style="text-align: left;vertical-align: middle;">'.$invitee->code.'</td>
                </tr>
                <tr>
                    <td colspan="2" style="padding: 0px!important;">
                        <div class="manual-code">
                        '.$invitee->qrcode.'
                        </div>
                    </td>
                </tr>
                <tr>
                   <td colspan="2" style="vertical-align: middle;width: 100%;">
                       <div id="print_card" style="display: none;">
                         <table border="0" style="width: 100%;" cellpadding="0">
                              <tr>
                              <td style="text-align: center;vertical-align: middle;width: 100%;">                                                        
                       <div style="margin-bottom:-10px;">
                       <span style="text-align:center;padding:0px !important;margin:10px 0 0 0!important;font-size: 20px;margin-left: -15px !important;margin-right: -15px !important;display: block;"><b>'.strtoupper($_delegate).'</b></span>
                              <span style="text-align:center;padding:0px !important;margin:5px 0!important;font-size: 8px;margin-left: -15px!important;margin-right: -15px!important;display: block;">'.$fullname_u.'</span>                         
                              <span style="text-align:center;padding:0px !important;margin:0px !important;font-size: 8px;margin-left: -15px!important;margin-right: -15px!important;display: block;"><b>ID: '.$invitee->qrcode.'</b></span>                         
                              </div>
                              </td>
                              </tr>
                         </table>
                       </div>
                   </td>
                </tr>
            </table>
                <p style="text-align: center;margin-top: 35px;">
                    <a href="javascript:void(0);" onclick="fnCheckinDB('.$invitee->id.')" data-toggle="modal" data-target="#defaultModal"  class="btn btn-info manual-btnsearch">Check-in</a>
                    <a href="javascript:void(0);" onclick="fnPrint333()" class="btn btn-danger manual-btnsearch"><i class="fa fa-print" aria-hidden="true"></i> Print</a>
                </p>
                <p style="margin-bottom: 95px;">&nbsp;</p>';


                echo $html;

        }
        else{
            echo '0';
        }
    }

    public function checkinautoasemcustomsAction(){
        $this->_helper->viewRenderer->setNoRender(true);
        $this->_helper->layout->disableLayout();
        $params = $this->_request->getParams();
        $mathe=$params['txtMatheEdit'];

        $options = array();
        $options = array(
            'guest_code' => $mathe
        );
        $mdlInvitee=new Model_AsemRegistered();
        $invitee=$mdlInvitee->get_details($options);

        //Zend_Debug::dump($invitee);
        //die;
        if($invitee!=null){

            $html='';
            $html.='<h1 style="text-align: center;color: #337ab7;">'.$invitee[0]['fullname'].'</h1>
            <table style="width: 98%;margin: 0 auto;background-color: #ffffff;border-radius: 5px;">
                <tr>
                    <td style="text-align: left;vertical-align: middle;width: 20%;">Name </td>
                    <td style="text-align: left;vertical-align: middle;">'.$invitee->fullname.'</td>
                </tr>
                <tr>
                    <td style="text-align: left;vertical-align: middle;width: 20%;">Phone </td>
                    <td style="text-align: left;vertical-align: middle;">'.$invitee->mobiphone.'</td>
                </tr>
                <tr>
                    <td style="text-align: left;vertical-align: middle;width: 20%;">Email </td>
                    <td style="text-align: left;vertical-align: middle;">'.$invitee->email.'</td>
                </tr>
                <tr>
                    <td style="text-align: left;vertical-align: middle;width: 20%;">Address </td>
                    <td style="text-align: left;vertical-align: middle;">'.$invitee->address.'</td>
                </tr>
                <tr>
                    <td style="text-align: left;vertical-align: middle;width: 20%;">Ticket Code </td>
                    <td style="text-align: left;vertical-align: middle;">'.$invitee->guest_code.'</td>
                </tr>
                <tr>
                    <td colspan="2" style="padding: 0px!important;">
                        <div class="manual-code">
                        '.$invitee->guest_code.'
                        </div>
                    </td>
                </tr>
                <tr>
                   <td colspan="2">
                       <p>&nbsp;</p>
                       <div id="print_card" style="display: none;">
                       <p style="text-align:center;padding:0px !important;margin:0px !important;font-size: 10px;"><strong>'.$invitee->fullname.'</strong></p>
                        <p style="text-align:center;padding:0px !important;margin:0px !important;font-size: 10px;">'.$invitee->mobiphone.'</p>
                        <hr />
                        <p style="text-align:center;padding:0px !important;margin:0px !important;font-size: 10px;"><b>DELEGATE</b></p>
                        </div>
                   </td>
                </tr>
            </table>
                <p style="text-align: center;margin-top: 35px;">
                    <a href="javascript:void(0);" onclick="fnCheckinDB('.$invitee->id.')" data-toggle="modal" data-target="#defaultModal"  class="btn btn-info manual-btnsearch">Check-in</a>
                    <a href="javascript:void(0);" onclick="fnPrint333()" class="btn btn-danger manual-btnsearch"><i class="fa fa-print" aria-hidden="true"></i> Print</a>
                </p>
                <p style="margin-bottom: 95px;">&nbsp;</p>';


            echo $html;

        }
        else{
            echo '0';
        }
    }


    public function updatecheckinAction(){
        $this->_helper->viewRenderer->setNoRender(true);
        $this->_helper->layout->disableLayout();
        $params = $this->_request->getParams();
        $id=$params['id'];

        $options = array();
        $options = array(
            'id' => $id
        );
        $mdlInvitee=new Model_Invitee();
        $invitee=$mdlInvitee->get_one_where($options);

        //Zend_Debug::dump($invitee);
        //die;
        if($invitee!=null){
            $data = array(
                'checkedIn' => 1
            );

            try{
                $id=$mdlInvitee->update_where(
                    $data,
                    array('id' => $invitee['id'])
                );
                if($id){
                    $html='';
                    $html.='<p style="text-align: center;vertical-align: top;">
                        <i class="fa fa-check-circle" style="font-size: 130px;color: forestgreen;" aria-hidden="true"></i>
                    </p>
                    <h1 style="text-align: center;font-weight: normal;">SUCCESSFULLY CHECKED IN</h1>
                    <p style="text-align: center;">Welcome to the event, Please proceed to the counter to collect your name badge.</p>
                    <p style="text-align: center;">Your Ticket Code is '.$invitee->code.'</p>
                    <p style="text-align: center;"><button type="button" class="btn btn-primary waves-effect" data-dismiss="modal">EXIT</button></p>';

                    echo $html;
                }else{
                    $html='';
                    $html.='<p style="text-align: center;vertical-align: top;">
                        <i class="fa fa-check-circle" style="font-size: 130px;color: forestgreen;" aria-hidden="true"></i>
                    </p>
                    <h1 style="text-align: center;font-weight: normal;">SUCCESSFULLY CHECKED IN</h1>
                    <p style="text-align: center;">Welcome to the event, Please proceed to the counter to collect your name badge.</p>
                    <p style="text-align: center;">Your Ticket Code is '.$invitee->code.'</p>
                    <p style="text-align: center;"><button type="button" class="btn btn-primary waves-effect" data-dismiss="modal">EXIT</button></p>';

                    echo $html;
                }
            }catch (Zend_Exception $e){
                $html='';
                $html.=$e->getMessage();
                echo $html;
            }
        }
        else{
            echo '0';
        }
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
