<?php
class IlistController extends Louis_Controller_Action
{
    public function init()
    {
        parent::init();
        $this->_rec = new Model_Invitee();
        $this->view->headScript()->appendFile('https://code.jquery.com/jquery-1.9.1.js');
        $this->view->headScript()->appendFile('https://js.pusher.com/8.2.0/pusher.min.js');
        /*
         *  $this->_helper->layout->setLayout('new');

            $this->view->headLink()->setStylesheet(TEMPLATE_URL. '/default/css/news.css');

            $this->view->headScript()->appendFile('/public/templates/news2017/default/js/custom-rec.js');
            $this->view->headLink()->appendStylesheet(TEMPLATE_URL.'/uploadifive/uploadifive.css');

                */
    }

    public function indexAction()
    {
        $this->view->headTitle('Invitee List');
        try {
            if (isset($this->session->event['id'])) {
                $emailtemp = new Model_Emailtemplate();
                $mdlinvitee_type = new Model_Inviteetype();

                //$keywords = $this->_request->getParam('txtSearch');

                $evid = $this->session->event['id'];
                $options = array(
                    'fk_event' => $evid
                    // 'fullname' => $keywords
                );
                // Zend_Debug::dump($_SESSION["eventid"]);
                // die;
                $result = $this->_rec->get_details($options);
                $this->view->checkin_header_days = [];
                if ($result) {
                    $result = $this->_rec->attachCheckinTimesToInviteeRows($result);
                    $result = $this->_rec->attachCheckinDayColumnLayout($result);
                    $this->view->checkin_header_days = $result[0]['checkin_header_days'];
                }

                $this->view->products = $result;
                /*
                     $mdlinvitee = new Model_Invitee();
                    $paginator = Zend_Paginator::factory($mdlinvitee->get_details($options));
                    $paginator->setItemCountPerPage(100);
                    $paginator->setPageRange(3);
                    $currentPage = $this->_request->getParam('page',1);
                    $paginator->setCurrentPageNumber($currentPage);
                    $this->view->data=$paginator;
                    $this->view->invitee_type=$invitee_type = $mdlinvitee_type->get_details();
                    */
                $this->view->items_email = $items_email = $emailtemp->get_details();
            } else {
                echo 'Vui lòng đăng nhập lại để tiếp tục sử dụng chức năng này của hệ thống';
                die();
            }
        } catch (Exception $e) {
            echo 'Caught exception: ', $e->getMessage(), "\n";
        }
    }
    public function messAction() {}
    public function ilistviewdetailAction()
    {
        $this->_helper->viewRenderer->setNoRender(true);
        $this->_helper->layout->disableLayout();
        $params = $this->_request->getParams();
        $mathe = $params['id'];

        $options = array();
        $options = array(
            'id' => $mathe
        );
        $mdlInvitee = new Model_Invitee();
        $invitee = $mdlInvitee->get_one_where($options);

        //Zend_Debug::dump($invitee);
        //die;
        if ($invitee != null) {
            // $data = array(
            //    'checkedIn' => 1
            //);
            //$id22=$mdlInvitee->update_where(
            //   $data,
            //   array('id' => $invitee['id'])
            //);

            $og = strtolower($invitee->organization);
            $fullname_low = strtolower($invitee->fullname);

            $sokytu_fullname = strlen($fullname_low);
            $sokytu_og = strlen($og);
            $str_space = '';
            if ($sokytu_fullname <= 18) {
                if ($sokytu_og <= 30) {
                    $str_space = ''; //'<div style="width:100%;height:7px;clear: both;"></div>';
                }
            }

            $html = '';
            $html .= '
            <table style="width: 98%;margin: 0 auto;background-color: #ffffff;border-radius: 5px;">
                <tr>
                    <td style="text-align: left;vertical-align: middle;width: 20%;">Name </td>
                    <td style="text-align: left;vertical-align: middle;">' . $invitee->title . ' ' . $invitee->fullname . '</td>
                </tr>
                <tr>
                    <td style="text-align: left;vertical-align: middle;width: 20%;">Name </td>
                    <td style="text-align: left;vertical-align: middle;">' . $invitee->title . ' ' . $invitee->fullname . '</td>
                </tr>
                <tr>
                    <td style="text-align: left;vertical-align: middle;width: 20%;">Organization </td>
                    <td style="text-align: left;vertical-align: middle;">' . $invitee->organization . '</td>
                </tr>
                <tr>
                    <td style="text-align: left;vertical-align: middle;width: 20%;">Phone </td>
                    <td style="text-align: left;vertical-align: middle;">' . $invitee->phone . '</td>
                </tr>
                <tr>
                    <td style="text-align: left;vertical-align: middle;width: 20%;">Email </td>
                    <td style="text-align: left;vertical-align: middle;">' . $invitee->email . '</td>
                </tr>
                <tr>
                    <td style="text-align: left;vertical-align: middle;width: 20%;">Address/ Firm </td>
                    <td style="text-align: left;vertical-align: middle;">' . $invitee->address . '</td>
                </tr>
                <tr>
                    <td style="text-align: left;vertical-align: middle;width: 20%;">Fee </td>
                    <td style="text-align: left;vertical-align: middle;">' . $invitee->fee . '</td>
                </tr>
                <tr>
                    <td style="text-align: left;vertical-align: middle;width: 20%;">Create date </td>
                    <td style="text-align: left;vertical-align: middle;">' . $invitee->create_date . '</td>
                </tr>
                <tr>
                    <td style="text-align: left;vertical-align: middle;width: 20%;">Status </td>
                    <td style="text-align: left;vertical-align: middle;">' . $invitee->status . '</td>
                </tr>
                <tr>
                    <td style="text-align: left;vertical-align: middle;width: 20%;">Notes </td>
                    <td style="text-align: left;vertical-align: middle;">' . $invitee->notes . '</td>
                </tr>
                
                
                <tr>
                    <td style="text-align: left;vertical-align: middle;width: 20%;">Ticket Code </td>
                    <td style="text-align: left;vertical-align: middle;">' . $invitee->qrcode . '</td>
                </tr>
                <tr>
                    <td colspan="2" style="padding: 0px!important;">
                        <div class="manual-code">
                        ' . $invitee->qrcode . '
                        </div>
                    </td>
                </tr>   
                <tr>
                   <td colspan="2" style="vertical-align: top;width: 100%;">
                       <div id="print_card" style="display: none;">
                       <table border="0" style="width: 100%;margin-top: -8px;" cellpadding="0">
                            <tr>
                            <td style="text-align: center;vertical-align: middle;width: 100%;">
                            ' . $str_space . '                            
                            <span style="text-align:center;padding:0px !important;margin:0px !important;font-size: 11px;margin-left: -20px !important;margin-right: -20px !important;display: block;"><strong>' . strtoupper($invitee->title) . '</strong></span>
                            <span style="text-align:center;padding:0px !important;margin:0px !important;font-size: 11px;margin-left: -20px !important;margin-right: -20px !important;display: block;"><strong>' . strtoupper($fullname_low) . '</strong></span>
                            <span style="text-align:center;padding:0px !important;margin:0px !important;font-size: 8px;margin-left: 0px !important;margin-right: 0px !important;display: block;">' . strtoupper($og) . '</span>
                            </td>
                            </tr>
                       </table>
                        </div>
                   </td>
                </tr>             
            </table>
                
                <p style="margin-bottom: 95px;">&nbsp;</p>';


            echo $html;


            //echo "<script>alert('Checkin thành công');</script>";//location.href = '/admin/inviteeinviteehntn/';
            //return;

        } else {
            echo '0';
        }
    }

    public function viewAction() {}

    public function responseAction() {}
    public function createAction()
    {
        $this->view->headTitle('New Registration');
        $mdlinvitee_type = new Model_Inviteetype();
        $mdltitle = new Model_Title();
        $mdlinvitee = new Model_Invitee();
        //$qrcode=$mdlinvitee->generateRandomString();

        $evid = $this->session->event['id'];
        $options = array(
            'fk_event' => $evid
        );

        $total = $mdlinvitee->get_details($options);
        if (!empty($total)) {
            $numval = count($total) + 1;
        } else {
            $numval = 1;
        }

        /*if($numval<=9){
              $ID_No='ICU2020-00'.$numval;
          }else if($numval>9 && $numval<=99){
              $ID_No='ICU2020-0'.$numval;
          }else{
              $ID_No='ICU2020-'.$numval;
          }*/
        $ID_No = '';

        $this->view->valEvents = $this->session->event['name'];
        $this->view->total_inv = $ID_No;
        $this->view->invitee_type = $invitee_type = $mdlinvitee_type->get_details($options);
        $this->view->title = $title = $mdltitle->get_details($options);
        //$this->view->qrcode=$qrcode;
    }
    public function create2Action()
    {
        $this->_helper->viewRenderer->setNoRender(true);
        $this->_helper->layout->disableLayout();

        $params = $this->_request->getParams();

        $events_id = $this->session->event['id'];
        $invitee = new Model_Invitee();

        $rand = $invitee->generateRandomString();

        if ($events_id == '45') {
            //Tạo mã QR
            $url = 'https://web.websitehoinghi.com/chart?chl=' . $params['txtQr'] . '&chs=160x160&chld=L|0';
            $img = PUBLIC_PATH . '/qr/' . $params['txtQr'] . '.png';
            $file = file($url);
            $result = file_put_contents($img, $file);
        }

        $data = array(
            'title' => $params['ddlChucdanh'],
            'fullname' => strtoupper($params['txtHoten']),
            'country' => $params['txtQuocgia'], //country is nature
            'organization' => strtoupper($params['txtTochuc']),
            'position' => strtoupper($params['txtChucvu']),
            'phone' => $params['txtDidong'],
            'email' => $params['txtEmail'],
            'address' => $params['txtDiachi'],
            'code' => $params['txtQr'],
            'qrcode' => $params['txtQr'], //  $events_id.'-'.$rand,
            'fee' => $params['txtPhithamdu'],
            'paid' => $params['ddlTinhtrangdongphi'],
            'notes' => $params['txtGhichu'],
            'delegate' => $params['ddlLoaiKhachmoi'],
            'fk_inviteetype' => 1,
            'fk_event' => $events_id,
            'create_date' => $params['date'], //strtotime(date("d/m/Y H:i:s")),
            'deleted' => 0,
            'status' => 0
        );

        $id = $invitee->save($data);
        //Zend_Debug::dump($id);
        //die;
        if ($id) {
            // $this->_redirect("https://qr.websitehoinghi.com/ilist");
            $this->_helper->redirector->gotoSimple(
                'index',
                'ilist',
                'default'
            );
        }
    }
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
