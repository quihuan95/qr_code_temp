<?php
class ApiController extends Louis_Controller_Action
{


	public function init()
	{
		parent::init();
	}

	/**
	 * Fallback when custom static route is not registered: default routing maps
	 * /api/whatsapp/webhook → controller=api, action=whatsapp (missing action → ErrorController → login redirect).
	 */
	public function whatsappAction()
	{
		$uri = isset($_SERVER['REQUEST_URI']) ? $_SERVER['REQUEST_URI'] : '';
		if (preg_match('#/api/whatsapp/webhook#', $uri)) {
			return $this->_forward('index', 'whatsapp-webhook', 'default');
		}
		$this->_helper->viewRenderer->setNoRender(true);
		$this->_helper->layout->disableLayout();
		$this->getResponse()->setHttpResponseCode(404);
		$this->getResponse()->setHeader('Content-Type', 'text/plain; charset=UTF-8', true);
		echo 'Not Found';
	}

	public function indexAction()
	{
		$this->_helper->viewRenderer->setNoRender(true);
		$this->_helper->layout->disableLayout();

		$data = json_decode(file_get_contents("php://input"));
		$userId = $data->userId;
		$mdlEvents = new Model_Events();
		$events = $mdlEvents->get_details(
			array('user_id' => $userId)
		);

		$eventFormats = array();
		foreach ($events as $event):
			$date = explode('/', $event['begindate']);
			$dateString = strtotime($date[1] . '/' . $date[0] . '/' . $date[2]);
			$eventFormats[] = array(
				'id' => $event['id'],
				'nd' => date("l, j M, Y", $dateString),
				'name' => $event['eventname'],
				'venue' => $event['venue'],
				'address' => $event['address'],
				'day' => date("j", $dateString),
				'month' => date("M", $dateString),
			);
		endforeach;
		$this->_helper->json($eventFormats);
	}

	public function inviteeAction()
	{
		$this->_helper->viewRenderer->setNoRender(true);
		$this->_helper->layout->disableLayout();

		$data = json_decode(file_get_contents("php://input"));
		$event_id = $data->event_id;
		$mdlInvitee = new Model_Invitee();
		$invites = $mdlInvitee->get_details(array(
			'fk_event' => $event_id
		));

		$invitee = array();
		if (count($invites) > 0):
			foreach ($invites as $invite):
				$invitee[] = array(
					'id' => $invite['id'],
					'title' => $invite['title'],
					'name' => $invite['fullname'],
					'phone' => $invite['phone'],
					'email' => $invite['email'],
					'checkedIn' => $invite['checkedIn'],
					'registered' => $invite['registered'],
					'paid' => $invite['paid'],
					'print' => $invite['print']
				);
			endforeach;
		endif;
		$this->_helper->json($invitee);
	}


	public function testAction()
	{
		$this->_helper->viewRenderer->setNoRender(true);
		$this->_helper->layout->disableLayout();

		//$jwt = new Louis_JWT();
		$token = array();
		$token["id"] = 999;
		$token["hoten"] = "Cao Minh Tuấn";
		$token["email"] = "louis.standbyme@gmail.com";

		$jsonWebToken = Louis_JWT::encode($token, "HOI_LAM_GI");

		$this->_helper->json(array("token", $jsonWebToken));
	}



	function loginAction()
	{
		$this->_helper->viewRenderer->setNoRender(true);
		$this->_helper->layout->disableLayout();

		$data = json_decode(file_get_contents("php://input"));
		//$user = $this->_request->getParam("USERNAME", 0);
		//$pass = md5($this->_request->getParam("PASSWORD", 0));
		// $this->_helper->json($data);
		$user = $data->user;
		$password = md5($data->password);
		//$this->_helper->json(array($user, $password));
		$mdlUser = new User_Model_User();
		$auth = $mdlUser->get_one_where(array("username" => $user, "password" => $password));
		if ($auth) {
			$auth = $auth->toArray();
			$token["id"] = $auth["id"];
			$token["username"] = $auth["username"];
			$token["first_name"] = $auth["first_name"];
			$token["last_name"] = $auth["last_name"];
			$token["email"] = $auth["email"];

			$jsonWebToken = Louis_JWT::encode($token, "HOI_LAM_GI");
			$this->_helper->json(array("token" => $jsonWebToken));
		} else {
			//login sai
			$this->_helper->json(array("token" => "ERROR"));
		}
	}

	function mannualAction()
	{
		$this->_helper->viewRenderer->setNoRender(true);
		$this->_helper->layout->disableLayout();

		$data = json_decode(file_get_contents("php://input"));
		$id = $data->id;
		$mdlInvitee = new Model_Invitee();
		$updated = $mdlInvitee->update_where(array(
			'checkedIn' => 1
		), array('id' => $id));

		$status = $mdlInvitee->get_one_where(array('id' => $id));
		if ($status) {
			$this->_helper->json(array("success" => true, "data" => $status->toArray()));
		} else {
			$this->_helper->json(array("success" => false, "data" => "ERROR TICKET!!!"));
		}
	}

	function uncheckAction()
	{
		$this->_helper->viewRenderer->setNoRender(true);
		$this->_helper->layout->disableLayout();

		$data = json_decode(file_get_contents("php://input"));
		$id = $data->id;
		$mdlInvitee = new Model_Invitee();
		$mdlInvitee->clearCheckinHistory((int) $id);

		$status = $mdlInvitee->get_one_where(array('id' => $id));
		if ($status) {
			$this->_helper->json(array("success" => true, "data" => $status->toArray()));
		} else {
			$this->_helper->json(array("success" => false, "data" => "ERROR TICKET!!!"));
		}
	}

	function checkinAction()
	{
		$this->_helper->viewRenderer->setNoRender(true);
		$this->_helper->layout->disableLayout();

		$data = json_decode(file_get_contents("php://input"));
		$code = $data->code;
		$mdlStaff = new Model_Invitee();
		$existing = $mdlStaff->get_one_where(array('qrcode' => $code));
		if ($existing) {
			$mdlStaff->recordCheckinStamp((int) $existing->id, (int) $existing->fk_event, 'api');
		}

		$status = $mdlStaff->get_one_where(array('qrcode' => $code));
		if ($status) {
			$data = $status->toArray();
			$data['code'] = $data['qrcode'];
			$this->_helper->json(array("success" => true, "data" => $data));
		} else {
			$this->_helper->json(array("success" => false, "data" => "ERROR TICKET!!!"));
		}
	}

	function printAction()
	{
		$this->_helper->viewRenderer->setNoRender(true);
		$this->_helper->layout->disableLayout();

		$data = json_decode(file_get_contents("php://input"));
		$code = $data->code;
		$userId = $data->userId;

		$mdlStaff = new Model_Invitee();
		$updated = $mdlStaff->update_where(array(
			'print' => 1
		), array('qrcode' => $code));

		$options = array('cluster' => 'ap1', 'useTLS' => true);
		$pusher = new Pusher\Pusher('782f8df66bf6f773c5f8', '18990eb86015af49bf91', '865732', $options);
		$push['qrcode'] = $code;
		$push['userId'] = $userId;
		$pusher->trigger('PushPrintQRcode', 'print', $push);

		$status = $mdlStaff->get_one_where(array('qrcode' => $code));
		if ($status) {
			$this->_helper->json(array("success" => true, "data" => $status->toArray()));
		} else {
			$this->_helper->json(array("success" => false, "data" => "ERROR PRINT TICKET!!!"));
		}
	}

	function statusAction()
	{
		$this->_helper->viewRenderer->setNoRender(true);
		$this->_helper->layout->disableLayout();
		$data = json_decode(file_get_contents("php://input"));
		$event_id = $data->event_id;
		$registered = 0;
		$checkedIn = 0;
		$paid = 0;
		$mdlInvitee = new Model_Invitee();
		$registered = $mdlInvitee->getStatus(array('registered' => true, 'event_id' => $event_id));

		$checkedIn = $mdlInvitee->getStatus(array('checkedIn' => true, 'event_id' => $event_id));
		$paid = $mdlInvitee->getStatus(array('paid' => true, 'event_id' => $event_id));

		$status = array(
			'registered' => $registered,
			'checkedIn' => $checkedIn,
			'paid' => $paid
		);

		$this->_helper->json(array('success' => true, 'data' => $status));
	}

	function test2Action()
	{
		require_once(APPLICATION_PATH . '/../library/PHPExcel.php');
		$this->_helper->viewRenderer->setNoRender(true);
		$this->_helper->layout->disableLayout();
		$objPHPExcel = PHPExcel_IOFactory::load(APPLICATION_PATH . '/../public/files/Vsem2019.xls');
		$provinceSheet = $objPHPExcel->setActiveSheetIndex(0);
		$worksheet = $objPHPExcel->getActiveSheet();
		$rows = [];
		foreach ($worksheet->getRowIterator() as $row) {
			$cellIterator = $row->getCellIterator();
			$cellIterator->setIterateOnlyExistingCells(FALSE); // This loops through all cells,
			$cells = [];
			foreach ($cellIterator as $cell) {
				$cells[] = $cell->getValue();
			}
			$rows[] = $cells;
			unset($rows[0]);
		}
		echo "<pre>";
		print_r($rows);
		echo "</pre>";
	}

	protected function qrGenerateAction()
	{
		$this->_helper->viewRenderer->setNoRender(true);
		$this->_helper->layout->disableLayout();

		if (!isset($_GET['data']) || $_GET['data'] == '') {
			die();
		}

		$qrcodeImg = $this->_helper->qr()
			->setData($_GET['data'])
			->setAlt('Qr code')
			->setSize(160)
			->setMargin(0)
			->renderViaAjax();

		echo $qrcodeImg;
	}

	protected function qrInviteeAction()
	{
		$this->_helper->viewRenderer->setNoRender(true);
		$this->_helper->layout->disableLayout();

		$data = isset($_GET['data']) ? $_GET['data'] : null;
		$alt = isset($_GET['alt']) ? $_GET['alt'] : 'Qr code';
		$size = isset($_GET['size']) ? $_GET['size'] : 160;
		$margin = isset($_GET['margin']) ? $_GET['margin'] : 0;
		$extension = isset($_GET['ext']) ? strtolower($_GET['ext']) : 'png';

		if ($data) {

			return $this->_helper->qr()
				->setExtension($extension)
				->setData($data)
				->setAlt($alt)
				->setSize($size)
				->setMargin($margin)
				->build();

		}
		return null;
	}

	protected function qrInviteeBase64Action()
	{
		$this->_helper->viewRenderer->setNoRender(true);
		$this->_helper->layout->disableLayout();

		$data = isset($_GET['data']) ? $_GET['data'] : null;
		$alt = isset($_GET['alt']) ? $_GET['alt'] : 'Qr code';
		$size = isset($_GET['size']) ? $_GET['size'] : 160;
		$margin = isset($_GET['margin']) ? $_GET['margin'] : 0;
		$extension = isset($_GET['ext']) ? strtolower($_GET['ext']) : 'png';

		if ($data) {

			return $this->_helper->qr()
				->setExtension($extension)
				->setData($data)
				->setAlt($alt)
				->setSize($size)
				->setMargin($margin)
				->build();

		}
		return null;
	}


}
