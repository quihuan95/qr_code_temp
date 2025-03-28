<?php
class PagesController extends Louis_Controller_Action
{

	public function init()
	{


	}

	public function indexAction()
	{
		$this->_helper->layout->disableLayout();
		$slug = $this->_request->getParam('slug');
		if (!$slug) {
			die();
		}
		$viewScript = APPLICATION_PATH . "/modules/default/views/scripts/pages/{$slug}.phtml";
		$this->view->pusherHelper = $this->_helper->PusherTest();
		if (file_exists($viewScript)) {
			$this->render($slug); // render file views/scripts/pages/{$slug}.phtml
		} else {
			// Nếu không tồn tại thì có thể redirect hoặc hiển thị lỗi
			throw new Zend_Controller_Action_Exception('Page not found', 404);
		}

	}





}