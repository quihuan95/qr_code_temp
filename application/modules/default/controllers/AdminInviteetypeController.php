<?php
class AdminInviteetypeController extends Louis_Controller_Action
{
	public function init()
	{
		parent::init();
		$this->_rec = new Model_Inviteetype();
		$this->view->headScript()->appendFile('https://code.jquery.com/jquery-1.9.1.js');
	}

	public function indexAction()
	{
		$evid = $this->session->event['id'];
		$options = array(
			'fk_event' => $evid
			// 'fullname' => $keywords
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
		$mdlInviteetype = new Model_Inviteetype();
		$options = array(
			'id' => $id
		);

		$Inviteetype = $mdlInviteetype->get_one_where($options);

		$this->view->id = $Inviteetype->id;
		$this->view->name = $Inviteetype->name;
		$this->view->notes = $Inviteetype->notes;
	}
	public function create2Action()
	{
		$this->_helper->viewRenderer->setNoRender(true);
		$this->_helper->layout->disableLayout();


		$default_inviteetype = new Model_Inviteetype();
		$params = $this->_request->getParams();
		//Zend_Debug::dump($params);
		//die;
		$data = array(
			'fk_event' => $this->session->event['id'],
			'name' =>  $params['txtTenloaikhachmoi'],
			'notes' =>  $params['txtGhichu'],
			'create_date' =>  strtotime(date("m/d/Y H:i:s"))
		);

		$id =  $default_inviteetype->save($data);
		if ($id) {

			$this->_redirect("/admin/inviteetype/");
		}
	}

	/**
	 * Thêm loại đại biểu nhanh (AJAX) khi tạo/sửa khách mời.
	 */
	public function quickcreateAction()
	{
		$this->_helper->viewRenderer->setNoRender(true);
		$this->_helper->layout->disableLayout();
		header('Content-Type: application/json; charset=utf-8');

		if (empty($this->session->event['id'])) {
			echo json_encode(array('success' => false, 'message' => 'Vui lòng chọn sự kiện trước khi thêm loại đại biểu.'));
			return;
		}

		$name = trim($this->_request->getParam('name', ''));
		if ($name === '') {
			echo json_encode(array('success' => false, 'message' => 'Tên loại đại biểu không được để trống.'));
			return;
		}

		$events_id = (int) $this->session->event['id'];
		$mdlInviteetype = new Model_Inviteetype();
		$existing = $mdlInviteetype->get_details(array('fk_event' => $events_id));

		if (is_array($existing)) {
			foreach ($existing as $row) {
				if (strcasecmp(trim($row['name']), $name) === 0) {
					echo json_encode(array(
						'success' => true,
						'created' => false,
						'id' => $row['id'],
						'name' => $row['name'],
						'message' => 'Loại đại biểu đã có trong danh sách.'
					));
					return;
				}
			}
		}

		$data = array(
			'fk_event' => $events_id,
			'name' => $name,
			'notes' => '',
			'create_date' => strtotime(date('m/d/Y H:i:s'))
		);

		$id = $mdlInviteetype->save($data);
		if (!$id) {
			echo json_encode(array('success' => false, 'message' => 'Không lưu được loại đại biểu.'));
			return;
		}

		echo json_encode(array(
			'success' => true,
			'created' => true,
			'id' => $id,
			'name' => $name,
			'message' => 'Đã thêm loại đại biểu mới.'
		));
	}

	public function saveAction()
	{
		$this->_helper->viewRenderer->setNoRender(true);
		$this->_helper->layout->disableLayout();


		$inviteetype = new Model_Inviteetype();
		$params = $this->_request->getParams();

		// Zend_Debug::dump($params);
		//die;

		$data = array(
			'fk_event' => $this->session->event['id'],
			'name' => $params['txtTenloaikhachmoi'],
			'notes' => $params['txtGhichu']
		);

		$inviteetype->update_where(
			$data,
			array('id' => $params['hdID'])
		);
		$this->_redirect("/admin/inviteetype");
	}


	public function deleteAction()
	{

		$this->_helper->viewRenderer->setNoRender(true);
		$this->_helper->layout->disableLayout();
		$id = $this->_request->getParam('id');

		$this->_rec->delete_where(array('id' => $id));
		return $this->_redirect('/admin/inviteetype');
	}



	public function getProductById($id)
	{
		$currentProduct = $this->find($id)->current();
		if ($currentProduct) {
			return $currentProduct;
		} else {
			return false;
		}
	}
}
