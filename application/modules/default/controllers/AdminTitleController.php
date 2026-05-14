<?php
class AdminTitleController extends Louis_Controller_Action
{
	public function init()
	{
		parent::init();
		$this->_rec = new Model_Title();
		$this->view->headScript()->appendFile('https://code.jquery.com/jquery-1.9.1.js');
	}

	public function indexAction()
	{
		$events_id = $this->session->event['id'];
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
		$mdlPosition = new Model_Title();
		$options = array(
			'id' => $id
		);
		$position = $mdlPosition->get_one_where($options);

		$this->view->id = $position->id;
		$this->view->name = $position->name;
		$this->view->notes = $position->notes;
		$this->view->orders = $position->orders;
	}

	public function create2Action()
	{
		$this->_helper->viewRenderer->setNoRender(true);
		$this->_helper->layout->disableLayout();

		$position = new Model_Title();
		$params = $this->_request->getParams();
		$events_id = $this->session->event['id'];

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
		if ($id) {

			$this->_redirect("/admin/title/");
		}
	}

	/**
	 * Thêm chức danh nhanh (AJAX) khi tạo khách mời — cùng cấu trúc create2Action.
	 */
	public function quickcreateAction()
	{
		$this->_helper->viewRenderer->setNoRender(true);
		$this->_helper->layout->disableLayout();
		header('Content-Type: application/json; charset=utf-8');

		if (empty($this->session->event['id'])) {
			echo json_encode(array('success' => false, 'message' => 'Vui lòng chọn sự kiện trước khi thêm chức danh.'));
			return;
		}

		$name = trim($this->_request->getParam('name', ''));
		if ($name === '') {
			echo json_encode(array('success' => false, 'message' => 'Tên chức danh không được để trống.'));
			return;
		}

		$events_id = (int) $this->session->event['id'];
		$mdlTitle = new Model_Title();
		$existing = $mdlTitle->get_details(array('fk_event' => $events_id));

		if (is_array($existing)) {
			foreach ($existing as $row) {
				if (strcasecmp(trim($row['name']), $name) === 0) {
					echo json_encode(array(
						'success' => true,
						'created' => false,
						'name' => $row['name'],
						'message' => 'Chức danh đã có trong danh sách.'
					));
					return;
				}
			}
		}

		$nextOrder = 0;
		if (is_array($existing)) {
			foreach ($existing as $row) {
				$ord = isset($row['orders']) ? (int) $row['orders'] : 0;
				if ($ord >= $nextOrder) {
					$nextOrder = $ord + 1;
				}
			}
		}

		$data = array(
			'fk_event' => $events_id,
			'name' => $name,
			'orders' => $nextOrder,
			'notes' => '',
			'create_date' => strtotime(date('m/d/Y H:i:s')),
			'deleted' => 0,
			'status' => 0
		);

		$id = $mdlTitle->save($data);
		if (!$id) {
			echo json_encode(array('success' => false, 'message' => 'Không lưu được chức danh.'));
			return;
		}

		echo json_encode(array(
			'success' => true,
			'created' => true,
			'id' => $id,
			'name' => $name,
			'message' => 'Đã thêm chức danh mới.'
		));
	}
	public function saveAction()
	{
		$this->_helper->viewRenderer->setNoRender(true);
		$this->_helper->layout->disableLayout();

		$position = new Model_Title();
		$params = $this->_request->getParams();

		$data = array(
			'name' => $params['txtTenchucvu'],
			'orders' => $params['txtThutu'],
			'notes' => $params['txtGhichu']
		);

		$id = $position->update_where(
			$data,
			array('id' => $params['hdID'])

		);
		if ($id) {
			$this->_redirect("/admin/title");
		}
	}


	public function deleteAction()
	{

		$this->_helper->viewRenderer->setNoRender(true);
		$this->_helper->layout->disableLayout();
		$id = $this->_request->getParam('id');

		$this->_rec->delete_where(array('id' => $id));
		return $this->_redirect('/admin/title');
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
