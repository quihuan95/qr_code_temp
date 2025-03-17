<?php

class ManualController extends Louis_Controller_Action
{

	protected $invitee;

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
		// tôi muốn lấy giá trị trả về từ action của controller AdminInviteeController

		// Gửi sự kiện qua Pusher
		// try {
		// 	//code...

		// 	$this->_helper->Pusher()->trigger('checkin-channel', 'CheckinUpdated', [
		// 		'id' => 336,
		// 		'name' => 'Tuan Louis',
		// 		'checked_in' => true
		// 	]);
		// } catch (\Exception $e) {
		// 	echo '<pre>';
		// 	print_r($e->getMessage());
		// 	echo '</pre>';
		// 	die();
		// }
		$this->view->headTitle('Search & Check-in');
	}
	public function index3Action()
	{
		$this->view->headTitle('Invitee List');
	}

	public function prinbyidilistAction()
	{
		$this->_helper->viewRenderer->setNoRender(true);
		$this->_helper->layout->disableLayout();
		$params = $this->_request->getParams();
		$id = $params['id'];

		$options = array();
		$options = array(
			'id' => $id
		);
		$mdlInvitee = new Model_Invitee();
		$invitee = $mdlInvitee->get_one_where($options);

		//Zend_Debug::dump($invitee);
		//echo $invitee->fk_event; die();
		//die;
		if ($invitee != null) {
			$data = array(
				'checkedIn' => 1
			);
			$id22 = $mdlInvitee->update_where(
				$data,
				array('id' => $invitee['id'])
			);

			$og = strtolower($invitee->organization); //strtolower($mdlInvitee->vn_to_str($invitee->organization));
			$fullname_low = strtolower($invitee->fullname); //strtolower($mdlInvitee->vn_to_str($invitee->fullname));

			$sokytu_fullname = strlen($fullname_low);
			$sokytu_og = strlen($og);
			$str_space1 = '';
			if ($sokytu_fullname > 18) {
				if ($sokytu_og > 28) {
					$str_space1 = ""; //margin-top: -15px!important;
				} else {
					$str_space1 = ""; //margin-top: -12px!important;
				}
			} else {
				$str_space1 = ""; //margin-top: -10px!important;
			}

			/*if(($invitee->qrcode=='ISTP30VN-024') || ($invitee->qrcode=='ISTP30-O023')){
																								 $str_space1="margin-top: -20px!important;";
																							 }*/

			if ($invitee->fk_event == '59') {
				$html .= '<div class="print_card" id="print_card" style="display: none;text-align:center;overflow: hidden;">
			<div style="width:100%;display:block;height:100px;overflow: hidden;margin-top:55px;page-break-after: always;display: flex;align-items: center;justify-content: center;">
				<div style="padding-left:35px!important;padding-right:35px!important;">  
				<span style="text-align:center;padding:0px !important;display: block;font-size: 16px;margin-bottom: 3px!important;font-size:150%"><b>' . $invitee['title'] . ' ' . $invitee['fullname'] . '</b></span>
				<span style="text-align:center;padding:0px !important;display: block;font-size: 13px;margin-bottom: 3px!important;">' . $invitee['organization'] . ' ' . $invitee['country'] . '</span>      
				</div>
			</div>
							   </div>';
			} else {


				$html = '';
				$html .= '<div id="print_card" style="display: none;text-align:center;">
					   <div style="text-align:center;width:100%;height:120px;display: flex;align-items: center;justify-content: center;overflow: hidden;page-break-after: always;">
							    <div>
							    <div style="display: flex;align-items: center;justify-content: center;padding-top:35px;">
							    <span><img style="width:40px;height:40px;margin-bottom:10px;margin-right:5px;" alt="" src="https://qr.websitehoinghi.com/public/qr/' . $invitee['qrcode'] . '.png"></span>
							    <span>' . $invitee['qrcode'] . '</span>
							    </div>
								 <span style="text-align:center;padding:0px !important;display: block;font-size: 10px;"><b>' . $invitee['title'] . ' ' . $invitee['fullname'] . '</b></span>
								 <span style="text-align:center;padding-left:25px !important;padding-right:25px !important;display: block;margin-top: 5px!important;font-size: 8px;">' . $invitee['organization'] . '</span>         
							 </div>
							    </div>
					   </div>';
			}

			echo $html;
		} else {
			echo '0';
		}
	}

	public function printByInviteeIdAction()
	{
		$this->_disableRendering();
		$invitee = $this->_getInvitee();

		if (!$invitee) {
			echo '0';
			return;
		}

		$this->_updateCheckedInStatus($invitee);
		$html = $this->_generatePrintHtml($invitee);
		echo $html;
	}

	private function _getInvitee()
	{
		$id = $this->_request->getParam('id');
		return $this->invitee->get_one($id);
	}

	private function _updateCheckedInStatus($invitee)
	{
		return $this->invitee->update_where(
			['checkedIn' => 1],
			['id' => $invitee['id']]
		);
	}

	private function _generatePrintHtml($invitee)
	{
		$delegateHTML = $this->_getDelegateHtml($invitee);

		if ($invitee->fk_event == '59') {
			return $this->_getEvent59Html($invitee);
		}

		if ($invitee->fk_event == '67') {
			return $this->_getEvent67Html($invitee);
		}

		return $this->_getDefaultEventHtml($invitee, $delegateHTML);
	}

	private function _getDelegateHtml($invitee)
	{
		if ($invitee['delegate'] == 'EMPTY') {
			return '';
		}

		return '<span style="text-align:center;!important;display: block;margin-top: 5px!important;margin-bottom: 3px!important;font-size: 21px;">
        <b>' . $invitee['delegate'] . '</b>
    </span>';
	}

	private function _getEvent59Html($invitee)
	{
		return '<div class="print_card" id="print_card" style="display: none;text-align:center;overflow: hidden;">
        <div style="width:100%;display:block;height:100px;overflow: hidden;margin-top:55px;page-break-after: always;display: flex;align-items: center;justify-content: center;">
            <div style="padding-left:35px!important;padding-right:35px!important;">  
                <span style="text-align:center;padding:0px !important;display: block;font-size: 16px;margin-bottom: 3px!important;font-size:150%">
                    <b>' . $invitee['title'] . ' ' . $invitee['fullname'] . '</b>
                </span>
                <span style="text-align:center;padding:0px !important;display: block;font-size: 13px;margin-bottom: 3px!important;">
                    ' . $invitee['organization'] . ' ' . $invitee['country'] . '
                </span>      
            </div>
        </div>
    </div>';
	}

	private function _getEvent67Html($invitee)
	{
		return '<div class="print_card" id="print_card" style="display: none;text-align:center;overflow: hidden;">
        <div style="width:100%;display:block;height:100px;overflow: hidden;margin-top:55px;page-break-after: always;display: flex;align-items: center;justify-content: center;">
            <div style="padding-left:35px!important;padding-right:35px!important;">  
                <span style="text-align:center;padding:0px !important;display: block;font-size: 16px;margin-bottom: 3px!important;font-size:150%">
                    <b>' . $invitee['title'] . ' ' . $invitee['fullname'] . '</b>
                </span>
                <span style="text-align:center;padding:0px !important;display: block;font-size: 13px;margin-bottom: 3px!important;">
                    ' . $invitee['organization'] . ' ' . $invitee['country'] . '
                </span>      
            </div>
        </div>
    </div>';
	}

	private function _getDefaultEventHtml($invitee, $delegateHTML)
	{
		return '<div class="print_card" id="print_card" style="display: none;text-align:center;overflow: hidden;">
        <div style="width:100%;display:block;height:100px;overflow: hidden;margin-top:55px;page-break-after: always;display: flex;align-items: center;justify-content: center;">
            <div style="padding-left:35px!important;padding-right:35px!important;">' .
			$delegateHTML .
			'<span style="text-align:center;padding:0px !important;display: block;font-size: 16px;margin-bottom: 3px!important;">
                    <b>' . $invitee['title'] . ' ' . $invitee['fullname'] . '</b>
                </span>
                <span style="text-align:center;padding:0px !important;display: block;font-size: 13px;margin-bottom: 3px!important;">
                    ' . $invitee['organization'] . ' ' . $invitee['country'] . '
                </span>
                <span style="text-align:center;!important;display: block;margin-top: 5px!important;font-size: 13px;">
                    <b>' . $invitee['code'] . '</b>
                </span>         
            </div>
        </div>
    </div>';
	}

	public function checkinautoAction()
	{
		$this->_helper->viewRenderer->setNoRender(true);
		$this->_helper->layout->disableLayout();
		$params = $this->_request->getParams();

		$mathe = trim($params['txtMatheEdit']);

		$options = array();
		$options = array(
			'qrcode' => $mathe
		);
		$mdlInvitee = new Model_Invitee();
		//$invitee=$mdlInvitee->get_one_where($options);
		// Zend_Debug::dump($options);
		// die;
		$invitee = $mdlInvitee->get_one_where($options);

		// Zend_Debug::dump($invitee);
		// die;
		if ($invitee != null) {
			$options_list = array(
				'qrcode' => $invitee->qrcode,
				'fk_event' => $this->session->event['id']
			);
			$invitee_list = $mdlInvitee->get_details($options_list);


			foreach ($invitee_list as $k => $v) {
				//echo $v['fullname'].'<br/>';
				$data = array(
					'checkedIn' => 1
				);
				$id22 = $mdlInvitee->update_where(
					$data,
					array('id' => $v['id'])
				);



				$phone_address = '';
				if ($v['phone'] != '') {
					if ($v['address'] != '') {
						$phone_address = $v['phone'] . ' | ' . $v['address'];
					} else {
						$phone_address = $v['phone'];
					}
				} else {
					if ($v['address'] != '') {
						$phone_address = $v['address'];
					}
				}

				//$qrcode = '';

				$qrcode = $this->_helper->qr()
					->setData($v['qrcode'])
					->setAlt('Qr code')
					->setSize(160)
					->setMargin(0)
					->renderViaAjax();

				$print_card = '
			  <tr>
					<td colspan="2" style="vertical-align: middle;width: 100%;">
					  <div class="print_card" id="print_card" style="display: none;text-align:center;overflow: hidden;">
					  <div style="width:100%;display:block;height:100px;overflow: hidden;margin-top:55px;page-break-after: always;display: flex;align-items: center;justify-content: center;">
					  	<p style="padding:0px;margin:0px;">&nbsp;</p>
						  <div style="padding-left:35px!important;padding-right:35px!important;">
						  <span style="text-align:center;!important;display: block;margin-top: 5px!important;margin-bottom: 3px!important;font-size: 21px;"><b>' . $v['delegate'] . '</b></span>         
						  <span style="text-align:center;padding:0px !important;display: block;font-size: 16px;margin-bottom: 3px!important;"><b>' . $v['title'] . ' ' . $v['fullname'] . '</b></span>
						  <span style="text-align:center;padding:0px !important;display: block;font-size: 13px;margin-bottom: 3px!important;">' . $invitee['organization'] . ' ' . $invitee['country'] . '</span>
						  <span style="text-align:center;!important;display: block;margin-top: 5px!important;font-size: 13px;"><b>' . $v['code'] . '</b></span>   
						  </div>
					  </div>
										 </div>
					</td>
				 </tr>';

				if ($this->session->event['id'] == '59') {
					$print_card = '
				<tr>
					  <td colspan="2" style="vertical-align: middle;width: 100%;">
						<div class="print_card" id="print_card" style="display: none;text-align:center;overflow: hidden;">
						<div style="width:100%;display:block;height:100px;overflow: hidden;margin-top:55px;page-break-after: always;display: flex;align-items: center;justify-content: center;">
							<p style="padding:0px;margin:0px;">&nbsp;</p>
							<div style="padding-left:35px!important;padding-right:35px!important;">      
							<span style="text-align:center;padding:0px !important;display: block;font-size: 16px;margin-bottom: 3px!important;font-size:150%"><b>' . $v['title'] . ' ' . $v['fullname'] . '</b></span>
							<span style="text-align:center;padding:0px !important;display: block;font-size: 13px;margin-bottom: 3px!important;">' . $invitee['organization'] . ' ' . $invitee['country'] . '</span> 
							</div>
						</div>
										   </div>
					  </td>
				   </tr>';
				}

				if ($this->session->event['id'] == '67') {
					$print_card = '
						<tr>
					  <td colspan="2" style="vertical-align: middle;width: 100%;">
						<div class="print_card" id="print_card" style="display: none;text-align:center;overflow: hidden;">
						
						<div style="width:100%;display:block;height:200px;overflow: hidden;margin-top:55px;page-break-after: always;display: flex;align-items: center;justify-content: center;">
		
        			' . $qrcode . '
	
						<p style="padding:0px;margin:0px;">&nbsp;</p>
							<div style="padding-left:35px!important;padding-right:35px!important;">      
							<span style="text-align:center;padding:0px !important;display: block;font-size: 16px;margin-bottom: 3px!important;font-size:150%"><b>' . $v['title'] . ' ' . $v['fullname'] . '</b></span>
							<span style="text-align:center;padding:0px !important;display: block;font-size: 13px;margin-bottom: 3px!important;">' . $invitee['organization'] . ' ' . $invitee['country'] . '</span> 
							<span style="text-align:center;padding:0px !important;display: block;font-size: 13px;margin-bottom: 3px!important;">' . $invitee['notes'] ?? '' . '</span> 
							</div>
						</div>
						 </div>
					  </td>
				   </tr>
				 <tr>
  <td colspan="2" style="vertical-align: middle;width: 100%;">
    <div class="print_card" id="print_card" style="display: none;">
      <div class="card_content">
        <img src="' . $qrcode . '" alt="QR Code">
        <p class="fullname">' . $v['title'] . ' ' . $v['fullname'] . '</p>
        <p class="organization">' . $invitee['organization'] . ' ' . $invitee['country'] . '</p>
        <p class="notes">' . $invitee['notes'] ?? '' . '</p>
      </div>
    </div>
  </td>
</tr>  
				   ';
				}



				//$qrcode = '<img alt="" src="https://web.websitehoinghi.com/chart?chl=' . $v['qrcode'] . '&amp;chs=160x160&amp;chld=L|0">';

				$html = '';
				$html .= '<h1 style="text-align: center;color: #337ab7;">' . $v['fullname'] . '</h1>
			  <table style="width: 98%;margin: 0 auto;background-color: #ffffff;border-radius: 5px;">
				 <tr>
					<td style="text-align: left;vertical-align: middle;width: 20%;">Name </td>
					<td style="text-align: left;vertical-align: middle;">' . $v['title'] . ' ' . $v['fullname'] . '</td>
				 </tr>
				 <tr>
					  <td style="text-align: left;vertical-align: middle;width: 20%;">Title </td>
					  <td style="text-align: left;vertical-align: middle;">' . $v['country'] . '</td>
				   </tr>
				 <tr>
					<td style="text-align: left;vertical-align: middle;width: 20%;">Organization </td>
					<td style="text-align: left;vertical-align: middle;">' . $v['organization'] . '</td>
				 </tr>
				 <tr>
					<td style="text-align: left;vertical-align: middle;width: 20%;">Phone </td>
					<td style="text-align: left;vertical-align: middle;">' . $v['phone'] . '</td>
				 </tr>
				 <tr>
					<td style="text-align: left;vertical-align: middle;width: 20%;">Email </td>
					<td style="text-align: left;vertical-align: middle;">' . $v['email'] . '</td>
				 </tr>
				 <tr>
					<td style="text-align: left;vertical-align: middle;width: 20%;">Address </td>
					<td style="text-align: left;vertical-align: middle;">' . $v['address'] . '</td>
				 </tr>
				 <tr>
					<td style="text-align: left;vertical-align: middle;width: 20%;">Conference Type </td>
					<td style="text-align: left;vertical-align: middle;">' . $v['delegate'] . '</td>
				 </tr>
				 <tr>
					<td style="text-align: left;vertical-align: middle;width: 20%;">Fee </td>
					<td style="text-align: left;vertical-align: middle;">' . $v['fee'] . '</td>
				 </tr>
				 <!--<tr>
					 <td style="text-align: left;vertical-align: middle;width: 20%;">Create date </td>
					 <td style="text-align: left;vertical-align: middle;">' . $v['create_date'] . '</td>
				  </tr>-->
				 <tr>
					<td style="text-align: left;vertical-align: middle;width: 20%;">Status </td>
					<td style="text-align: left;vertical-align: middle;">' . $v['status'] . '</td>
				 </tr>
				 <tr>
					<td style="text-align: left;vertical-align: middle;width: 20%;">Birthday </td>
					<td style="text-align: left;vertical-align: middle;">' . $v['notes'] . '</td>
				 </tr>
				 <tr>
					<td style="text-align: left;vertical-align: middle;width: 20%;">Ticket Code </td>
					<td style="text-align: left;vertical-align: middle;">' . $v['code'] . '</td>
				 </tr>
				 <tr>
					 <td style="text-align: left;vertical-align: middle;width: 20%;"></td>
					 <td style="text-align: left;vertical-align: middle;">' . $qrcode . '</td>
				  </tr>
				 <tr>
					<td colspan="2" style="padding: 0px!important;">
					   <div class="manual-code">
					   ' . $v['qrcode'] . '
					   </div>
					</td>
				 </tr>
				 
				 ' . $print_card . '
			  </table>
				 <p style="text-align: center;margin-top: 35px;">
					<a href="javascript:void(0);" onclick="fnCheckinDB(' . $v['id'] . ')" data-toggle="modal" data-target="#defaultModal"  class="btn btn-info manual-btnsearch">Check-in</a>
					<a href="javascript:void(0);" onclick="fnPrint333()" class="btn btn-danger manual-btnsearch"><i class="fa fa-print" aria-hidden="true"></i> Print</a>
					
				 </p>
				 <p style="margin-bottom: 95px;">&nbsp;</p>';


				echo $html;
				die();
			}

			$this->pushService->pushCheckinUpdate($invitee);
			die();
		} else {
			echo '0';
			die();
		}
	}


	// Code cũ hàm checkinAuto sao lưu ngày 18/11
	/*public function checkinautoAction(){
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
									 
									 if($invitee!=null){
										 $data = array(
											 'checkedIn' => 1
										 );
										 $id22=$mdlInvitee->update_where(
											 $data,
											 array('id' => $invitee['id'])
										 );
								
										 $og=strtolower($invitee->organization);
										 $fullname_low=strtolower($invitee->fullname);
								
										 $sokytu_fullname = strlen($fullname_low);
										 $sokytu_og = strlen($og);
										 $fontsize_name="font-size: 12.5px;";
										 $fontsize_org="font-size: 8px;";
										 if(($invitee->qrcode=='BOEING-141') || ($invitee->qrcode=='ISTP30-O023')){
											$fontsize_name="font-size: 10.5px;";
										 }
										 if($invitee->qrcode=='BOEING-356'){
											 $fontsize_org="font-size: 6px;";
										 }
								
										 $_delegate=$mdlInvitee->vn_to_title($invitee->delegate);
										 $fullname_u=strtoupper($invitee->fullname);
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
											 <!--<tr>
												  <td style="text-align: left;vertical-align: middle;width: 20%;">Create date </td>
												  <td style="text-align: left;vertical-align: middle;">'.$invitee->create_date.'</td>
											  </tr>-->
										 <tr>
												 <td style="text-align: left;vertical-align: middle;width: 20%;">Status </td>
												 <td style="text-align: left;vertical-align: middle;">'.$invitee->status.'</td>
											 </tr>
										 <tr>
												 <td style="text-align: left;vertical-align: middle;width: 20%;">Birthday </td>
												 <td style="text-align: left;vertical-align: middle;">'.$invitee->notes.'</td>
											 </tr>
											 <tr>
												 <td style="text-align: left;vertical-align: middle;width: 20%;">Ticket Code </td>
												 <td style="text-align: left;vertical-align: middle;">'.$invitee->code.'</td>
											 </tr>
											 <tr>
												  <td style="text-align: left;vertical-align: middle;width: 20%;"></td>
												  <td style="text-align: left;vertical-align: middle;"><img alt="" src="https://chart.googleapis.com/chart?cht=qr&amp;chl='.$invitee->qrcode.'&amp;chs=160x160&amp;chld=L|0"</td>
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
													<div style="margin-bottom:-20px;">
													<span style="text-align:center;padding:0px !important;margin:0px !important;font-size: 8px;margin-left: -15px!important;margin-right: -15px!important;margin-top: 8px!important;display: block;"><b>ID: '.$invitee->qrcode.'</b></span>
													<span style="text-align:center;padding:0px !important;'.$fontsize_name.'margin-left: -13px !important;margin-right: -13px !important;display: block;margin-top: 3px!important;"><b>'.$invitee->title.' '.$fullname_u.'</b></span>
														   <span style="text-align:center;padding:0px !important;'.$fontsize_org.'margin-left: -3px!important;margin-right: -3px!important;display: block;margin-top: 3px!important;">'.$invitee->organization.'</span>                                                  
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
								 }*/

	public function checkinautoasemcustomsAction()
	{
		$this->_helper->viewRenderer->setNoRender(true);
		$this->_helper->layout->disableLayout();
		$params = $this->_request->getParams();
		$mathe = $params['txtMatheEdit'];

		$options = array();
		$options = array(
			'guest_code' => $mathe
		);
		$mdlInvitee = new Model_AsemRegistered();
		$invitee = $mdlInvitee->get_details($options);

		//Zend_Debug::dump($invitee);
		//die;
		if ($invitee != null) {

			$html = '';
			$html .= '<h1 style="text-align: center;color: #337ab7;">' . $invitee[0]['fullname'] . '</h1>
			<table style="width: 98%;margin: 0 auto;background-color: #ffffff;border-radius: 5px;">
				<tr>
					<td style="text-align: left;vertical-align: middle;width: 20%;">Name </td>
					<td style="text-align: left;vertical-align: middle;">' . $invitee->fullname . '</td>
				</tr>
				<tr>
					<td style="text-align: left;vertical-align: middle;width: 20%;">Phone </td>
					<td style="text-align: left;vertical-align: middle;">' . $invitee->mobiphone . '</td>
				</tr>
				<tr>
					<td style="text-align: left;vertical-align: middle;width: 20%;">Email </td>
					<td style="text-align: left;vertical-align: middle;">' . $invitee->email . '</td>
				</tr>
				<tr>
					<td style="text-align: left;vertical-align: middle;width: 20%;">Address </td>
					<td style="text-align: left;vertical-align: middle;">' . $invitee->address . '</td>
				</tr>
				<tr>
					<td style="text-align: left;vertical-align: middle;width: 20%;">Ticket Code </td>
					<td style="text-align: left;vertical-align: middle;">' . $invitee->guest_code . '</td>
				</tr>
				<tr>
					<td colspan="2" style="padding: 0px!important;">
						<div class="manual-code">
						' . $invitee->guest_code . '
						</div>
					</td>
				</tr>
				<tr>
				   <td colspan="2">
					   <p>&nbsp;</p>
					   <div id="print_card" style="display: none;text-align:center;">
					   <div style="text-align:center;width:100%;height:120px;display: flex;align-items: center;justify-content: center;overflow: hidden;page-break-after: always;">
							    <div>
							    <div style="display: flex;align-items: center;justify-content: center;padding-top:35px;">
							    <span><img style="width:40px;height:40px;margin-bottom:10px;margin-right:5px;" alt="" src="https://qr.websitehoinghi.com/public/qr/' . $invitee['qrcode'] . '.png"></span>
							    <span>' . $invitee['qrcode'] . '</span>
							    </div>
								 <span style="text-align:center;padding:0px !important;display: block;font-size: 10px;"><b>' . $invitee['title'] . ' ' . $invitee['fullname'] . '</b></span>
								 <span style="text-align:center;padding-left:25px !important;padding-right:25px !important;display: block;margin-top: 5px!important;font-size: 8px;">' . $invitee['organization'] . '</span>         
							 </div>
							    </div>
					   </div>
							 </td>
							 </tr>
						 </table>
					   </div>
				   </td>
				</tr>
			</table>
				<p style="text-align: center;margin-top: 35px;">
					<a href="javascript:void(0);" onclick="fnCheckinDB(' . $invitee->id . ')" data-toggle="modal" data-target="#defaultModal"  class="btn btn-info manual-btnsearch">Check-in</a>
					<a href="javascript:void(0);" onclick="fnPrint333()" class="btn btn-danger manual-btnsearch"><i class="fa fa-print" aria-hidden="true"></i> Print</a>
				</p>
				<p style="margin-bottom: 95px;">&nbsp;</p>';


			echo $html;
		} else {
			echo '0';
		}
	}


	public function updatecheckinAction()
	{
		$this->_helper->viewRenderer->setNoRender(true);
		$this->_helper->layout->disableLayout();
		$params = $this->_request->getParams();
		$id = $params['id'];

		$options = array();
		$options = array(
			'id' => $id
		);
		$mdlInvitee = new Model_Invitee();
		$invitee = $mdlInvitee->get_one_where($options);

		//Zend_Debug::dump($invitee);
		//die;
		if ($invitee != null) {
			$data = array(
				'checkedIn' => 1
			);

			try {
				$id = $mdlInvitee->update_where(
					$data,
					array('id' => $invitee['id'])
				);
				if ($id) {
					$html = '';
					$html .= '<p style="text-align: center;vertical-align: top;">
						<i class="fa fa-check-circle" style="font-size: 130px;color: forestgreen;" aria-hidden="true"></i>
					</p>
					<h1 style="text-align: center;font-weight: normal;">SUCCESSFULLY CHECKED IN</h1>
					<p style="text-align: center;">Welcome to the event, Please proceed to the counter to collect your name badge.</p>
					<p style="text-align: center;">Your Ticket Code is ' . $invitee->code . '</p>
					<p style="text-align: center;"><button type="button" class="btn btn-primary waves-effect" data-dismiss="modal">EXIT</button></p>';

					echo $html;
				} else {
					$html = '';
					$html .= '<p style="text-align: center;vertical-align: top;">
						<i class="fa fa-check-circle" style="font-size: 130px;color: forestgreen;" aria-hidden="true"></i>
					</p>
					<h1 style="text-align: center;font-weight: normal;">SUCCESSFULLY CHECKED IN</h1>
					<p style="text-align: center;">Welcome to the event, Please proceed to the counter to collect your name badge.</p>
					<p style="text-align: center;">Your Ticket Code is ' . $invitee->code . '</p>
					<p style="text-align: center;"><button type="button" class="btn btn-primary waves-effect" data-dismiss="modal">EXIT</button></p>';

					echo $html;
				}
			} catch (Zend_Exception $e) {
				$html = '';
				$html .= $e->getMessage();
				echo $html;
			}
		} else {
			echo '0';
		}
	}

	public function viewAction() {}

	public function responseAction() {}


	public function submitAction()
	{
		$this->_helper->viewRenderer->setNoRender(true);
		$this->_helper->layout->disableLayout();

		try {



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

			$connmail = new Zend_Mail_Transport_Smtp('email-smtp.us-west-2.amazonaws.com', array('auth' => 'login', 'username' => 'AKIAJOIWUE753HVCVEGA', 'password' => 'AkXPgoZnw1FdvEvNG1+SBoQ85o6lH8ZCveHSFXs9duUm', 'ssl' => 'ssl', 'port' => 465));
			Zend_Mail::setDefaultTransport($connmail);
			$mail = new Zend_Mail('UTF-8');

			$mail->setBodyHtml($bodyText);
			$mail->setFrom('hr@hoabinh-group.com', 'Hòa Bình Group');
			$mail->addTo('hr@hoabinh-group.com');
			//$mail->addTo ( 'louis.standbyme@gmail.com' );

			//$mail->addTo ( 'hoabinhwebmaster@gmail.com' );
			//$mail->addTo ( 'info@vietnamevents.com' );
			//$mail->addTo ( 'info@hoabinh-group.com' );
			$mail->addCc($email);
			$mail->setSubject($name);

			if ($filename != null) {

				$files = 'public/files/' . $filename;
				$at = new Zend_Mime_Part(file_get_contents($files));
				// $at->type        = mime_content_type($file);
				$at->type = $filetype;
				// $at->type        = 'application/pdf';
				$at->disposition = Zend_Mime::DISPOSITION_ATTACHMENT;
				$at->encoding = Zend_Mime::ENCODING_BASE64;
				$at->filename = basename($files);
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
			$tempFile = $_FILES['Filedata']['tmp_name'];

			$uploadDir = $_SERVER['DOCUMENT_ROOT'] . $uploadDir;
			$targetFile = $uploadDir . $_FILES['Filedata']['name'];


			// Validate the filetype
			$fileParts = pathinfo($_FILES['Filedata']['name']);

			if (in_array(strtolower($fileParts['extension']), $fileTypes)) {

				if (move_uploaded_file($tempFile, $targetFile)) {

					echo json_encode($_FILES);
				}
			} else {

				// Duoi mo rong khong hop le
				echo output_message("Đuôi mở rộng không hợp lệ");
			}
		}
	}
}
