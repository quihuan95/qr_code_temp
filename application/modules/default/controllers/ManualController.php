<?php

class ManualController extends Louis_Controller_Action
{

	protected $invitee;

	public function init()
	{
		parent::init();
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
		$event = $this->getCurrentEvent();
		$this->view->autoprint = $event->autoprint;
		$this->view->headTitle('Search & Check-in');
	}

	public function mainAction()
	{
		$this->view->headTitle('EGIS');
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
			$id22 = $mdlInvitee->recordCheckinStamp((int) $invitee->id, (int) $invitee->fk_event, 'print_ilist');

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

	private function getCurrentEvent()
	{
		$mdlEvent = new Model_Events();
		return $mdlEvent->get_one($this->session->event['id']);
	}

	public function printByInviteeIdAction()
	{
		$this->_disableRendering();
		$invitee = $this->_getInvitee();

		if (!$invitee) {
			echo '0';
			return;
		}

		$event = $this->getCurrentEvent();

		$updatedInvitee = $this->_updateCheckedInStatus($invitee);
		if (PUSHER_ENABLED && $updatedInvitee && $updatedInvitee->id) {
			$this->pushService->pushCheckinUpdate($updatedInvitee);
		}
		$html = $this->_generatePrintHtml($invitee);
		$data = [
			'html' => $html,
			'status' => 'success',
			'template' => $event->card_template
		];

		$this->getResponse()
			->setHeader('Content-Type', 'application/json; charset=UTF-8')
			->setBody(json_encode($data))
			->sendResponse();
		exit();
	}

	private function _getInvitee()
	{
		$id = $this->_request->getParam('id');
		return $this->invitee->get_one($id);
	}

	private function _updateCheckedInStatus($invitee)
	{
		return $this->invitee->recordCheckinStamp(
			(int) $invitee->id,
			(int) $invitee->fk_event,
			'print_by_id'
		);
	}

	public function loadCardTemplateAction()
	{
		$this->_helper->layout->disableLayout();
		$this->_helper->viewRenderer->setNoRender(true);
		$this->view->addScriptPath(APPLICATION_PATH . '/modules/default/views/');
		$card_template = $this->_request->getParam('selectedTemplate');

		$html = $this->view->partial('prints/' . $card_template . '.phtml');
		$this->getResponse()
			->setBody($html)
			->sendResponse();
		exit();
	}

	public function bindData($template, $data)
	{
		foreach ($data as $key => $value) {
			if ($key === 'qrcode') {
				$qrcode = $this->_helper->qr()
					->setData($value)
					->setAlt('Qr code')
					->setSize(160)
					->setMargin(0)
					->renderViaAjax();
				$template = str_replace('{{ ' . $key . ' }}', $qrcode, $template);
			} else {
				$template = str_replace('{{ ' . $key . ' }}', htmlspecialchars($value), $template);
			}
		}
		// Xử lý trường hợp còn sót placeholder chưa được bind
		$template = preg_replace('/{{\s*[\w]+\s*}}/', '', $template);

		return $template;
	}

	private function _generatePrintHtml($invitee)
	{
		//$delegateHTML = $this->_getDelegateHtml($invitee);

		$event = $this->getCurrentEvent();
		$template = $event->card_template_html;

		return $this->bindData($template, $invitee);
		//$template = $this->view->partial('prints/card_' . $event->card_template . '.phtml');

		//return $this->_getDefaultEventHtml($invitee, $delegateHTML);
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



	public function downloadQrAction()
	{
		$this->_helper->viewRenderer->setNoRender(true);
		$this->_helper->layout->disableLayout();

		$invitees = $this->invitee->get_details(['fk_event' => $this->session->event['id']]);
		$customerCodes = array_column($invitees, 'code');
		//$customerCodes = ['EGIS25-000', 'EGIS25-001'];

		$this->_helper->Qr
			->setSize(600)
			->setMargin(10)
			->setFgColor([0, 0, 0])
			->saveQrCodesToFolder($customerCodes, 'png', APPLICATION_PATH . '/../qrcodes/' . $this->session->event['id']);
	}
	public function welcomeAction()
	{
		$this->_helper->layout->disableLayout();
	}


	public function checkinQrcodeWelcomeAction()
	{
		$this->_helper->layout->disableLayout();
		$this->_helper->viewRenderer->setNoRender(true);
		$params = $this->_request->getParams();
		$mdlInvitee = new Model_Invitee();
		$status = false;
		$updated_checkedIn = [];

		$invitee_code = $params['code'];
		if ($invitee_code) {
			$invitee = $this->invitee->get_one_where(['code' => $invitee_code, 'fk_event' => $this->session->event['id']]);
			if ($invitee) {
				$status = true;
				$updated_checkedIn = $mdlInvitee->recordCheckinStamp(
					(int) $invitee->id,
					(int) $invitee->fk_event,
					'welcome_qr'
				);
				if (PUSHER_ENABLED) {
					$this->pushService->pushCheckinUpdate($updated_checkedIn);
				}
			}
		}
		$dataOut = ($updated_checkedIn && is_object($updated_checkedIn) && method_exists($updated_checkedIn, 'toArray'))
			? $updated_checkedIn->toArray()
			: [];
		return $this->_helper->json(['status' => $status, 'code' => $params['code'], 'data' => $dataOut]);
	}

	public function checkinautoAction()
	{
		$this->_helper->viewRenderer->setNoRender(true);
		$this->_helper->layout->disableLayout();
		$params = $this->_request->getParams();
		$start = microtime(true);
		$this->view->addScriptPath(APPLICATION_PATH . '/modules/default/views/');

		$mathe = trim($params['txtMatheEdit']);

		$options = array();
		$options = array(
			'qrcode' => $mathe,
			'fk_event' => $this->session->event['id']
		);

		$event = $this->getCurrentEvent();


		$mdlInvitee = new Model_Invitee();
		//$invitee=$mdlInvitee->get_one_where($options);
		// Zend_Debug::dump($options);
		// die;
		$invitee = $mdlInvitee->get_one_where($options);

		//Zend_Debug::dump($invitee);
		// die;
		if ($invitee != null) {

			//echo $v['fullname'].'<br/>';
			$invitee_updated = $mdlInvitee->recordCheckinStamp(
				(int) $invitee->id,
				(int) $invitee->fk_event,
				'manual_qr'
			);


			$qrcode = $this->_helper->domain()->fullUrl('api/qr-invitee/?data=' . $invitee->qrcode);

			$print_data = [
				'invite' => $invitee,
				'qrcode' => $qrcode,
			];

			if ($event->card_template) {
				$print_data['print_card'] = $this->_generatePrintHtml($invitee);
			} else {
				$print_data['print_card'] = 'Template ' . $event->card_template . ' không hợp lệ!';
			}
			$print_data['card_template'] = $event->card_template;

			$html = $this->view->partial('partials/invite-detail.phtml', $print_data);


			if (PUSHER_ENABLED && $invitee_updated->id) {
				$this->pushService->pushCheckinUpdate($invitee_updated);
			}
			//$this->_helper->json("Render time: " . (microtime(true) - $start) . "s");
			$this->_helper->json(['html' => $html, 'template' => $event->card_template, 'status' => 'success']);
			exit;
			//echo $html;
			//die();
		} else {
			echo '0';
			die();
		}
	}

	public function test2Action() {}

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
		$checked_in = $params['checked_in'];

		$options = array();
		$options = array(
			'id' => $id
		);
		$mdlInvitee = new Model_Invitee();
		$invitee = $mdlInvitee->get_one_where($options);

		//Zend_Debug::dump($invitee);
		//die;
		if ($invitee != null) {

			try {
				if ($checked_in) {
					$id = $mdlInvitee->recordCheckinStamp((int) $invitee->id, (int) $invitee->fk_event, 'manual_modal');
				} else {
					$id = $mdlInvitee->clearCheckinHistory((int) $invitee->id);
				}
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
}
