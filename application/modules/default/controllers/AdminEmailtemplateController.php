<?php
class AdminEmailtemplateController extends Louis_Controller_Action
{
    public function init()
    {
        parent::init();
        $this->_rec = new Model_Emailtemplate();
        //$this->view->headScript()->appendFile('https://code.jquery.com/jquery-1.9.1.js');
    }

    public function indexAction()
    {
        $result = $this->_rec->get_details();
        $this->view->products = $result;
    }

    public function viewdetailemailAction()
    {
        $id = $this->_request->getParam('id');
        $mdlEmailhistory = new Model_Emailhistory();
        $listIdInvitee = '';
        $listInvitee = '';
        $et_options = array(
            'fk_program' => $id
        );
        $emailhistory = $mdlEmailhistory->get_details($et_options);
        $arr125 = array();
        if (!empty($emailhistory) && count($emailhistory) > 0) {
            foreach ($emailhistory as $val):
                $arr125[] = $val['fk_invitee'];
            endforeach;
        }
        //Zend_Debug::dump($arr125);
        //die;
        if (!empty($arr125)) {
            $mdlInvitee = new Model_Invitee();
            $options = array(
                'id' => $arr125
            );
            $invitee = $mdlInvitee->get_arrIds($options);
            //Zend_Debug::dump($invitee);
            //die;
            $count122 = 0;
            if (!empty($invitee) && count($invitee) > 0) {
                $listInvitee .= '<tr>';
                $listInvitee .= '<td>';
                $listInvitee .= '<b>STT</b>';
                $listInvitee .= '</td>';
                $listInvitee .= '<td>';
                $listInvitee .= '<b>Fullname</b>';
                $listInvitee .= '</td>';
                $listInvitee .= '<td>';
                $listInvitee .= '<b>Email</b>';
                $listInvitee .= '</td>';
                $listInvitee .= '</tr>';
                foreach ($invitee as $val1):
                    $count122++;
                    //$listInvitee.=$val1['id'].'<br/>';
                    $listInvitee .= '<tr>';
                    $listInvitee .= '<td>';
                    $listInvitee .= $count122;
                    $listInvitee .= '</td>';
                    $listInvitee .= '<td>';
                    $listInvitee .= $val1['fullname'];
                    $listInvitee .= '</td>';
                    $listInvitee .= '<td>';
                    $listInvitee .= $val1['email'];
                    $listInvitee .= '</td>';
                    $listInvitee .= '</tr>';
                endforeach;
            }
            echo $listInvitee;
            die();
        } else {
            echo 'Empty';
            die();
        }
    }

    public function createAction()
    {
        $this->view->headScript()->appendFile('https://cdnjs.cloudflare.com/ajax/libs/tinymce/7.4.1/tinymce.min.js');
        //$this->view->headScript()->appendFile('/public/scripts/ckeditor/ckeditor.js');
        //	$this->view->id = $this->_request->getParam('hotel');
        //$productForm->setAction('/admin/defaulthotel/create');
        //$this->view->form = $productForm;
    }


    public function editAction()
    {
        $this->view->headScript()->appendFile('https://cdnjs.cloudflare.com/ajax/libs/tinymce/7.4.1/tinymce.min.js');
        $id = $this->_request->getParam('id');
        $options = array();
        $emailtemp = new Model_Emailtemplate();
        $options = array(
            'id' => $id
        );
        $email = $emailtemp->get_one_where($options);
        $this->view->id = $email->id;
        $this->view->title = $email->title;
        $this->view->contents = $email->contents;
    }

    public function create2Action()
    {
        $this->_helper->viewRenderer->setNoRender(true);
        $this->_helper->layout->disableLayout();


        $emailtemp = new Model_Emailtemplate();
        $params = $this->_request->getParams();
        /*
		   Zend_Debug::dump($params);
		 die;*/


        $data = array(
            'title' =>  $params['txtTieude'],
            'contents' =>  $params['txtNoidung'],
            'fk_event' =>  $this->session->event['id'],
            'create_date' =>  strtotime(date("m/d/Y H:i:s")),
            'status' =>  0
        );

        $id =  $emailtemp->save($data);
        if ($id) {

            $this->_redirect("/admin/emailtemplate/");
        }
    }
    public function saveAction()
    {
        $this->_helper->viewRenderer->setNoRender(true);
        $this->_helper->layout->disableLayout();


        $emailtemp = new Model_Emailtemplate();
        $params = $this->_request->getParams();

        $data = array(
            'title' =>  $params['txtTieude'],
            'contents' =>  $params['txtNoidung']
        );

        $id = $emailtemp->update_where(
            $data,
            array('id' => $params['txtID'])

        );
        if ($id) {
            $this->_redirect("/admin/emailtemplate");
        }
    }


    public function deleteAction()
    {

        $this->_helper->viewRenderer->setNoRender(true);
        $this->_helper->layout->disableLayout();
        $id = $this->_request->getParam('id');

        $this->_rec->delete_where(array('id' => $id));
        return $this->_redirect('/admin/emailtemplate');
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
