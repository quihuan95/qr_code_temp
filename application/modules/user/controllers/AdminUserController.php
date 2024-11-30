<?php
class User_AdminUserController extends Louis_Controller_Action
{
    protected $_user_model;

    public function init()
    {
        parent::init();
        $this->view->headScript()->appendFile('https://code.jquery.com/jquery-1.9.1.js');
        $this->_user_model = new User_Model_User();
    }

    public function showinfouserAction()
    {
        try {
            $auth = Zend_Auth::getInstance();
            if ($auth->hasIdentity()) {
                $this->view->identity = $auth->getIdentity();
            }
        } catch (Zend_Exception $e) {
            echo "Caught exception: " . get_class($e) . "\n";
            echo "Message: " . $e->getMessage() . "\n";
        }
    }

    public function showinfoeventAction()
    {
        try {
            if (isset($_SESSION['eventid'])) {
                $this->view->eventid = $_SESSION['eventid'];
            }
        } catch (Zend_Exception $e) {
            echo "Caught exception: " . get_class($e) . "\n";
            echo "Message: " . $e->getMessage() . "\n";
        }
    }

    public function loginAction()
    {
        // set layout cho trang login
        $option = array(
            "layout" => "login",
            "layoutPath" => TEMPLATE_PATH . "/admin/layouts"
        );
        Zend_Layout::startMvc($option);
        try {
            $mdlevents = new Model_Events();
            $this->view->events = $events = $mdlevents->get_details();
            // $userForm = new User_Form_User();
            // $userForm->setAction('/admin/user/login');
            // $userForm->removeElement('first_name');
            // $userForm->removeElement('last_name');
            // $userForm->removeElement('group_id');
            //$userForm->removeElement('eventlist');
            if ($this->getRequest()->isPost()) {
                $events_options = array();
                $data = $this->getRequest()->getPost();
                $db = Zend_Db_Table::getDefaultAdapter();
                $authAdapter = new Zend_Auth_Adapter_DbTable(
                    $db,
                    'users',
                    'username',
                    'password'
                );
                $authAdapter->setIdentity($data['username']);
                $authAdapter->setCredential(md5($data['password']));
                if ($data['eventlist'] != '17') { //17
                    //  $this->session->event['id'] = $data['eventlist'];
                    $mdlEvn = new Model_Events();
                    $event = $mdlEvn->get_one($data['eventlist']);
                    //  $this->session->event['name'] = $event->eventname;
                    // $this->session->event['address'] = $event->address;
                    // $this->session->event['lead'] = $data['username'];
                    // save zend session
                    $this->session->set('event', [
                        'id' => $data['eventlist'],
                        'name' => $event->eventname,
                        'address' => $event->address,
                        'lead' => $data['username']
                    ]);
                    $result = $authAdapter->authenticate();
                    //  Zend_Debug::dump($data);
                    //die();
                    if ($result->isValid()) {
                        $auth = Zend_Auth::getInstance();
                        //luu dada vao session
                        $storage = $auth->getStorage();
                        $storage->write($authAdapter->getResultRowObject(
                            array('id', 'username', 'first_name', 'last_name', 'group_id')
                        ));
                        // $storage->write(v);
                        //  $akey = new stdClass();
                        $user = new User_Model_User();
                        $key_sercurity = md5($data['password'] . $user->randomString());
                        $_SESSION['akey'] = $key_sercurity;

                        $info = new Louis_System_Info();
                        $info->createInfo();

                        $identity = $auth->getIdentity()->id;
                        $this->_user_model->update_where(array('last_online' => time()), array('id' => $identity));

                        if ($data['username'] == "admin") {
                            return $this->_redirect('/'); //-- /admin
                        } else {
                            return $this->_redirect('/');
                        }
                    } else {
                        $this->view->loginMessage = "Xin lỗi, username hoặc mật khẩu không chính xác!";
                    }
                } else {
                    $this->view->loginMessage = "Vui lòng lựa chọn hội nghị";
                    //$this->view->loginMessage = "Xin lỗi, username hoặc mật khẩu không chính xác!";
                }
            }
            // Zend_Loader::loadClass('nonexistantclass');
        } catch (Zend_Exception $e) {
            echo "Caught exception: " . get_class($e) . "\n";
            echo "Message: " . $e->getMessage() . "\n";
            die();
        }
        // $this->view->form = $userForm;
    }

    public function logoutAction()
    {
        $authAdapter = Zend_Auth::getInstance();
        // clear last_online
        /*    $identity = $authAdapter->getIdentity()->id;
                $this->_user_model->update_where(array('last_online' => ''), array('id' => $identity));
                */
        $authAdapter->clearIdentity();

        $info = new Louis_System_Info();
        $info->destroyInfo();

        if ($this->session->event) {
            $this->session->clear();
        }
        $this->_helper->redirector('login', 'user', 'admin');
    }

    public function createAction()
    {

        $userForm = new User_Form_User();
        if ($this->getRequest()->isPost()) {

            if ($userForm->isValid($_POST)) {

                $userModel = new User_Model_User();
                $userModel->createUser(
                    $userForm->getValue('username'),
                    $userForm->getValue('password'),
                    $userForm->getValue('first_name'),
                    $userForm->getValue('last_name'),
                    $userForm->getValue('group_id')
                );

                return $this->_forward('list');
            }

            // echo 21;
        }

        //	  Zend_Loader::loadClass('nonexistantclass');


        $userForm->setAction('/admin/user/create');
        $this->view->form = $userForm;
    }

    public function listAction()
    {
        $currentUsers = User_Model_User::getUsers();
        if ($currentUsers->count() > 0) {
            $this->view->users = $currentUsers;
        } else {
            $this->view->users = null;
        }
    }

    public function groupAction()
    {
        $result = User_Model_Group::get_details();

        $this->view->result = $result;
    }

    public function groupcreateAction()
    {
        $groupForm = new User_Form_Group();
        if ($this->getRequest()->isPost()) {

            if ($groupForm->isValid($_POST)) {

                $groupModel = new User_Model_Group();
                $groupModel->createGroup(
                    $groupForm->getValue('title'),
                    $groupForm->getValue('permission')
                );

                // return $this->_forward('group');
                return $this->_redirect('/admin/new/group_create');
            }

            // echo 21;
        }

        //	  Zend_Loader::loadClass('nonexistantclass');


        $groupForm->setAction('/admin/user/group_create');
        $this->view->form = $groupForm;
    }


    public function updateAction()
    {
        $userForm = new User_Form_User();
        $userForm->setAction('/admin/user/update');
        $userForm->removeElement('password');
        $userModel = new User_Model_User();
        if ($this->getRequest()->isPost()) {
            if ($userForm->isValid($_POST)) {
                $userModel->updateUser(
                    $userForm->getValue('id'),
                    $userForm->getValue('username'),
                    $userForm->getValue('first_name'),
                    $userForm->getValue('last_name'),
                    $userForm->getValue('group_id')

                );

                return $this->_forward('list');
            }
        } else {
            $id = $this->_request->getParam('id');
            $currentUser = $userModel->find($id)->current();
            $userForm->populate($currentUser->toArray());
        }

        $this->view->form = $userForm;
    }

    public function passwordAction()
    {
        $passwordForm = new User_Form_User();
        $passwordForm->setAction('/admin/user/password');
        $passwordForm->removeElement('first_name');
        $passwordForm->removeElement('last_name');
        $passwordForm->removeElement('username');
        $passwordForm->removeElement('role');
        $userModel = new User_Model_User();
        if ($this->_request->isPost()) {
            if ($passwordForm->isValid($_POST)) {
                $userModel->updatePassword(
                    $passwordForm->getValue('id'),
                    $passwordForm->getValue('password')
                );
                return $this->_forward('list');
            }
        } else {
            $id = $this->_request->getParam('id');
            $currentUser = $userModel->find($id)->current();
            $passwordForm->populate($currentUser->toArray());
        }
        $this->view->form = $passwordForm;
    }

    public function profileAction()
    {

        $this->view->headLink()->setStylesheet('/public/assets/css/bootstrap-editable.css');
        $this->view->headScript()->appendFile('/public/assets/js/fuelux/fuelux.spinner.js');
        $this->view->headScript()->appendFile('/public/assets/js/x-editable/bootstrap-editable.js');
        $this->view->headScript()->appendFile('/public/assets/js/x-editable/ace-editable.js');
        $this->view->headScript()->appendFile('/public/assets/js/date-time/moment.js');
        $this->view->headScript()->appendFile('/public/assets/js/livestamp.js');
        $this->view->headScript()->appendFile('/public/js/slim.kickstart.min.js');
        $this->view->headLink()->appendStylesheet('/public/css/slim.min.css');
        $identity = Zend_Auth::getInstance()->getIdentity();
        $this->view->identity = $identity;
        $userid = $identity->id;
        $user =  $this->_user_model->get_one(array('id' => $userid));
        $this->view->assign($user->toArray());
    }

    public function deleteAction()
    {

        $id = $this->_request->getParam('id');
        $this->_user_model->deleteUser($id);
        return $this->_forward('list');
    }

    public function editAction()
    {
        $this->_helper->viewRenderer->setNoRender(true);
        $this->_helper->layout->disableLayout();

        if ($this->_request->isXmlHttpRequest()) {
            $userModel = new User_Model_User();
            $username = $this->getRequest()->getPost('name');
            $value = $this->getRequest()->getPost('value');
            $pk = $this->getRequest()->getPost('pk');
            /*
                [name] => username
                [value] =>  louis343
                [pk] => 3*/
            if ($username == 'joined') {
                $exp = explode('/', $value);
                $format = $exp[1] . '/' . $exp[0] . '/' . $exp[2];
                $value = strtotime($format);
            } elseif ($username == 'password') {
                $value = md5($value);
            }
            $userModel->update_where(array($username => trim($value)), array('id' => $pk));
        }
    }

    public function fetchAction()
    {
        $this->_helper->viewRenderer->setNoRender(true);
        $this->_helper->layout->disableLayout();

        $this->_helper->json(array(
            'file' => 'http://img.f30.vnecdn.net/2017/03/31/IMG5979-1490931574_490x294.jpg',
            'path' => 'http://img.f30.vnecdn.net/2017/03/31/IMG5979-1490931574_490x294.jpg',
        ));
    }

    public function uploadAction()
    {
        $this->_helper->viewRenderer->setNoRender(true);
        $this->_helper->layout->disableLayout();

        if ($this->_request->isXmlHttpRequest()) {

            $slimObj = json_decode($_POST['slim'][0], true);

            $name = $slimObj['output']['name'];
            $image = $slimObj['output']['image'];

            $uploadDir = $_SERVER['DOCUMENT_ROOT'] . PATH_PROFILES . '/';

            $img = str_replace('data:image/jpeg;base64,', '', $image);
            $img = str_replace(' ', '+', $img);
            $data = base64_decode($img);
            $file = $uploadDir . $name;
            $success = file_put_contents($file, $data);

            $user_id = Zend_Auth::getInstance()->getIdentity()->id;

            $this->_user_model->update_where(array('avatar' => $name), array('id' => $user_id));
        }
    }

    public function delAction()
    {

        $this->_helper->viewRenderer->setNoRender(true);
        $this->_helper->layout->disableLayout();
        if ($this->_request->isXmlHttpRequest()) {
            $name = $this->getRequest()->getPost('name');


            $link = $_SERVER['DOCUMENT_ROOT'] . PATH_PROFILES . '/' . $name;

            unlink($link);
            $user_id = Zend_Auth::getInstance()->getIdentity()->id;
            $this->_user_model->update_where(array('avatar' => ''), array('id' => $user_id));

            echo 1;
        }
    }
}
