<?php

use Louis\Service\PushService;

class Louis_Controller_Action extends Zend_Controller_Action
{

	protected $_lang;
	protected $_db;
	protected $_dbAsem;
	protected $_userID;
	protected $_currentUrl;
	protected $_currentPage;
	protected $session;
	protected $invitee;
	protected $pushService;

	protected $routerName;
	/*
																																		   public function preDispatch() {
																																				 $moduleName = $this->_request->getModuleName();
																																				 $controllerName  = $this->_request->getControllerName();
																																				 $actionName = $this->_request->getActionName();
																																			  if($moduleName=='admin'){
																																				 $auth = Zend_Auth::getInstance();
																																				 if (!$auth->hasIdentity()) {

																																			if(($actionName != 'login') && ($actionName != 'render') && ($actionName != 'showinfouser'))
																																					{
																																					 $this->_helper->redirector('login', 'user', 'admin');
																																					}
																																					 
																																				
																																				 }
																																			  }	
																																		  }
																																		  //co the chen template mo rong
																																		  
																																		  */
	public function init()
	{

		$lifetime = defined('SESSION_LIFETIME') ? (int) SESSION_LIFETIME : 86400;
		$options['cookie_lifetime'] = $lifetime;
		$options['gc_maxlifetime'] = $lifetime;
		$this->session = new Louis_Session('event', $options);
		$this->view->session = $this->session;
		$moduleName = $this->_request->getModuleName();
		$controllerName = $this->_request->getControllerName();
		$actionName = $this->_request->getActionName();
		$this->routerName = $moduleName . '-' . $controllerName . '-' . $actionName;
		$this->checkSession();
		$this->pushService = new PushService();
		$db = Zend_Db_Table::getDefaultAdapter();
		$this->_db = $db;

		$this->invitee = new Model_Invitee();
		// aactive multi db
		//     $session = Zend_Registry::get('session');
		//    $this->_dbAsem = $session->dbApp;

		//    	try {
		//   $this->_dbAsem->query("SET SQL_MODE = ''");
		// } catch (Exception $e) {
		//     echo 'Không thể kết nối CSDL';
		//     die();
		// 	}




		$identity = Zend_Auth::getInstance()->getIdentity();
		if ($identity) {
			$this->_userID = $identity->id;
		}

		$this->view->userID = $this->_userID;

		$lang = Zend_Registry::get('lang');
		$this->view->lang = $lang;

		$front = Zend_Controller_Front::getInstance();
		$this->_currentUrl = 'http://' .
			$front->getRequest()->getHttpHost() .
			$front->getRequest()->getRequestUri();
		$this->view->currentUrl = $this->_currentUrl;
		$currentUrl = new Zend_Session_Namespace('currentUrl');
		if ($actionName != 'filters') {
			$currentUrl->currentUrl = $this->_currentUrl;
		}
		$this->_currentPage = $front->getRequest()->getRequestUri();

		$param_redirect = $this->_request->getParam('redirect');
		if ($param_redirect != null) {
			echo $this->_redirect($param_redirect);
		}


		$cd = $front->getControllerDirectory();
		$moduleNames = array_keys($cd);
		$getModuleErrorName = array_pop($moduleNames);
		$page = $this->getRequest()->getRequestUri();
		//echo $routerName;


	}

	public function preDispatch()
	{
		$uri = Zend_Controller_Front::getInstance()->getRequest()->getRequestUri();
		Zend_Registry::set('uri', $uri);
	}

	public function _disableRendering()
	{
		$this->_helper->viewRenderer->setNoRender(true);
		$this->_helper->layout->disableLayout();
	}

	protected function pushCheckinUpdate($invitee)
	{
		$eventId = $this->session->event['id'];
		$inviteeStats = $this->invitee->getInviteeStats($eventId);
		try {
			$this->_helper->Pusher()->trigger('checkin-channel', 'CheckinUpdated', [
				'id' => $invitee->qrcode,
				'name' => $eventId,
				'inviteeCheckedInTotal' => $inviteeStats['inviteeCheckedInTotal'],
				'inviteeTotal' => $inviteeStats['inviteeTotal'],
				'checkedInStatByDelegate' => $inviteeStats['checkedInStatByDelegate'],
				'checked_in' => $invitee->checkedIn
			]);
		} catch (\Exception $e) {
			// Log error but don't break flow
			error_log($e->getMessage());
		}

		return $inviteeStats;
	}

	public function checkSession()
	{
		if (
			!$this->session->event
			&& $this->routerName != 'default-index-index'
			&& $this->routerName != 'user-admin-user-login'
			&& $this->_request->getControllerName() != 'api'
			&& $this->_request->getControllerName() != 'qr'
			&& $this->_request->getControllerName() != 'pages'
			&& $this->_request->getControllerName() != 'whatsapp-webhook'
		) {
			$this->redirect('/');
		}
	}
}
