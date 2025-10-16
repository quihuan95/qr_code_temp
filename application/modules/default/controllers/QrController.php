<?php
class QrController extends Louis_Controller_Action
{
    public function init()
    {
        parent::init();
        /*
          $this->_helper->layout->setLayout('new');

            $this->view->headLink()->setStylesheet(TEMPLATE_URL. '/default/css/news.css');

            $this->view->headScript()->appendFile('/public/templates/news2017/default/js/custom-rec.js');
            $this->view->headLink()->appendStylesheet(TEMPLATE_URL.'/uploadifive/uploadifive.css');

                */
    }

    public function base64Action()
    {
        $this->_helper->viewRenderer->setNoRender(true);
        $this->_helper->layout->disableLayout();

        $data = isset($_GET['data']) ? $_GET['data'] : null;
        $alt = isset($_GET['alt']) ? $_GET['alt'] : 'Qr code';
        $size = isset($_GET['size']) ? $_GET['size'] : 160;
        $margin = isset($_GET['margin']) ? $_GET['margin'] : 0;
        $extension = isset($_GET['ext']) ? strtolower($_GET['ext']) : 'png';

        // Logo parameters
        $logoPath = isset($_GET['logoPath']) ? $_GET['logoPath'] : null;
        $logoWidth = isset($_GET['logoWidth']) ? (int)$_GET['logoWidth'] : null;
        $logoHeight = isset($_GET['logoHeight']) ? (int)$_GET['logoHeight'] : null;
        $logoPunchout = isset($_GET['logoPunchout']) ? (bool)$_GET['logoPunchout'] : false;

        if ($data) {
            $qr = $this->_helper->qr()
                ->setExtension($extension)
                ->setData($data)
                ->setAlt($alt)
                ->setSize($size)
                ->setMargin($margin);

            // Set logo if provided
            if ($logoPath && file_exists(APPLICATION_PATH . '/../public/' . $logoPath)) {
                $qr->setLogoPath(APPLICATION_PATH . '/../public/' . $logoPath);

                if ($logoWidth) {
                    $qr->setLogoWidth($logoWidth);
                }

                if ($logoHeight) {
                    $qr->setLogoHeight($logoHeight);
                }

                $qr->setLogoPunchoutBackground($logoPunchout);
            }

            return $qr->renderJson();
        }
    }

    public function uploadLogoAction()
    {
        $this->_helper->viewRenderer->setNoRender(true);
        $this->_helper->layout->disableLayout();

        header('Content-Type: application/json');

        try {
            if (!isset($_FILES['logo']) || $_FILES['logo']['error'] !== UPLOAD_ERR_OK) {
                throw new Exception('Không có file được upload hoặc có lỗi upload');
            }

            $file = $_FILES['logo'];
            $allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/svg+xml'];
            $maxSize = 2 * 1024 * 1024; // 2MB

            // Validate file type
            if (!in_array($file['type'], $allowedTypes)) {
                throw new Exception('Chỉ chấp nhận file ảnh (JPG, PNG, GIF, SVG)');
            }

            // Validate file size
            if ($file['size'] > $maxSize) {
                throw new Exception('File quá lớn. Tối đa 2MB');
            }

            // Create upload directory if not exists
            $uploadDir = APPLICATION_PATH . '/../public/uploads/logos/';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }

            // Generate unique filename
            $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
            $filename = 'logo_' . time() . '_' . uniqid() . '.' . $extension;
            $filepath = $uploadDir . $filename;

            // Move uploaded file
            if (!move_uploaded_file($file['tmp_name'], $filepath)) {
                throw new Exception('Không thể lưu file upload');
            }

            // Return success response
            echo json_encode([
                'success' => true,
                'filename' => $filename,
                'path' => 'uploads/logos/' . $filename,
                'url' => '/uploads/logos/' . $filename,
                'size' => $file['size'],
                'type' => $file['type']
            ]);
        } catch (Exception $e) {
            echo json_encode([
                'success' => false,
                'error' => $e->getMessage()
            ]);
        }
    }

    public function generatorAction()
    {
        $this->view->data = $this->_getParam('data', '');
        $this->view->qrUrl = '';

        if (!empty($this->view->data)) {
            // Gọi helper domain để lấy full URL của QR API
            $this->view->qrUrl = $this->_helper
                ->domain()
                ->fullUrl('api/qr-invitee/?data=' . urlencode($this->view->data));
        }
    }

    public function indexAction()
    {
        $this->view->headScript()->appendFile('https://js.pusher.com/5.0/pusher.min.js');
        $this->view->headTitle('Search & Check-in');
    }

    public function index2Action()
    {
        $this->view->headScript()->appendFile('https://js.pusher.com/5.0/pusher.min.js');
        $this->view->headTitle('Search & Check-in');
    }
    public function printAction()
    {
        $this->_helper->viewRenderer->setNoRender(true);
        $this->_helper->layout->disableLayout();
        if ($this->_request->isXmlHttpRequest()) {
            // $this->_helper->json($this->_request->getParams());
            $success = false;
            $data = 0;
            $identity = Zend_Auth::getInstance()->getIdentity();
            $qrcode = $this->_request->getParam('qrcode', 0);
            $userId = $this->_request->getParam('userId', 0);
            if (isset($identity) && ($identity->id == $userId)) {
                $mdlInvitee = new Model_Invitee();
                $invitee = $mdlInvitee->get_one_where(array('qrcode' => $qrcode));
                if ($invitee) {
                    $success = true;

                    $og = strtolower($invitee->organization); //strtolower($mdlInvitee->vn_to_str($invitee->organization));
                    $fullname_low = strtolower($invitee->fullname); //strtolower($mdlInvitee->vn_to_str($invitee->fullname));

                    $sokytu_fullname = strlen($fullname_low);
                    $sokytu_og = strlen($og);
                    $str_space = '';
                    if ($sokytu_fullname <= 18) {
                        if ($sokytu_og <= 30) {
                            $str_space = '';
                        }
                    }

                    $html = '';
                    $html .= '<h1 style="text-align: center;color: #337ab7;">' . $invitee->fullname . '</h1>
            <table style="width: 98%;margin: 0 auto;background-color: #ffffff;border-radius: 5px;">
                <tr>
                    <td style="text-align: left;vertical-align: middle;width: 20%;">Name </td>
                    <td style="text-align: left;vertical-align: middle;">' . $invitee->title . ' ' . $invitee->fullname . '</td>
                </tr>
				<tr>
                    <td style="text-align: left;vertical-align: middle;width: 20%;">Country </td>
                    <td style="text-align: left;vertical-align: middle;">' . $invitee->country . '</td>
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
                    <td style="text-align: left;vertical-align: middle;width: 20%;">Address </td>
                    <td style="text-align: left;vertical-align: middle;">' . $invitee->address . '</td>
                </tr>
                <tr>
                    <td style="text-align: left;vertical-align: middle;width: 20%;">Conference Type </td>
                    <td style="text-align: left;vertical-align: middle;">' . $invitee->delegate . '</td>
                </tr>
				<tr>
                    <td style="text-align: left;vertical-align: middle;width: 20%;">Fee </td>
                    <td style="text-align: left;vertical-align: middle;">' . $invitee->fee . '</td>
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
                    <td style="text-align: left;vertical-align: middle;">' . $invitee->code . '</td>
                </tr>
                <tr>
                    <td colspan="2" style="padding: 0px!important;">
                        <div class="manual-code">
                        ' . $invitee->code . '
                        </div>
                    </td>
                </tr>
                <tr>
                   <td colspan="2" style="vertical-align: top;width: 100%;">
                       <div id="print_card" style="display: none;">
                       <table border="0" style="width: 100%;" cellpadding="0">
                            <tr>
                            <td style="text-align: center;vertical-align: middle;width: 100%;">
                            ' . $str_space . '
							<span style="text-align:center;padding:0px !important;margin:0px !important;font-size: 11px;margin-left: -15px !important;margin-right: -15px !important;display: block;"><strong>' . strtoupper($invitee->title) . '</strong></span>
                            <span style="text-align:center;padding:0px !important;margin:0px !important;font-size: 11px;margin-left: -15px !important;margin-right: -15px !important;display: block;"><strong>' . strtoupper($fullname_low) . '</strong></span>
                                                    <span style="text-align:center;padding:0px !important;margin:0px !important;font-size: 8px;margin-left: 0px !important;margin-right: 0px !important;display: block;">' . strtoupper($og) . '</span>
                            </td>
                            </tr>
                       </table>
                        </div>
                   </td>
                </tr>
            </table>
                <p style="text-align: center;margin-top: 35px;">
                    <a href="javascript:void(0);" onclick="fnCheckinDB(' . $invitee->id . ')" data-toggle="modal" data-target="#defaultModal"  class="btn btn-info manual-btnsearch">Check-in</a>
                    <a href="javascript:void(0);" onclick="fnPrint()" class="btn btn-danger manual-btnsearch"><i class="fa fa-print" aria-hidden="true"></i> Print</a>
                </p>
                <p style="margin-bottom: 95px;">&nbsp;</p>';




                    $data = $html;
                }
            }
            $this->_helper->json(array('success' => $success, 'data' => $data));
        }
    }

    public function viewAction() {}

    public function responseAction() {}

    public function checkinautoAction()
    {
        $this->_helper->viewRenderer->setNoRender(true);
        $this->_helper->layout->disableLayout();
        $params = $this->_request->getParams();
        $mathe = $params['txtMatheEdit'];

        $options = array();
        $options = array(
            'print' => 1
        );
        $mdlInvitee = new Model_Invitee();
        $invitee = $mdlInvitee->get_one_where($options);

        //Zend_Debug::dump($invitee);
        //die;
        if ($invitee != null) {
            $data = array(
                'checkedIn' => 1,
                'print' => 2
            );
            $id22 = $mdlInvitee->update_where(
                $data,
                array('id' => $invitee['id'])
            );

            $og = strtolower($invitee->organization); //strtolower($mdlInvitee->vn_to_str($invitee->organization));
            $fullname_low = strtolower($invitee->fullname); //strtolower($mdlInvitee->vn_to_str($invitee->fullname));

            $sokytu_fullname = strlen($fullname_low);
            $sokytu_og = strlen($og);
            $str_space = '';
            if ($sokytu_fullname <= 18) {
                if ($sokytu_og <= 30) {
                    $str_space = ''; //'<div style="width:100%;height:7px;clear: both;"></div>';
                }
            }

            $html = '';
            $html .= '<h1 style="text-align: center;color: #337ab7;">' . $invitee->fullname . '</h1>
            <table style="width: 98%;margin: 0 auto;background-color: #ffffff;border-radius: 5px;">
                <tr>
                    <td style="text-align: left;vertical-align: middle;width: 20%;">Name </td>
                    <td style="text-align: left;vertical-align: middle;">' . $invitee->title . ' ' . $invitee->fullname . '</td>
                </tr>
				<tr>
                    <td style="text-align: left;vertical-align: middle;width: 20%;">Country </td>
                    <td style="text-align: left;vertical-align: middle;">' . $invitee->country . '</td>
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
                    <td style="text-align: left;vertical-align: middle;width: 20%;">Address </td>
                    <td style="text-align: left;vertical-align: middle;">' . $invitee->address . '</td>
                </tr>
                <tr>
                    <td style="text-align: left;vertical-align: middle;width: 20%;">Conference Type </td>
                    <td style="text-align: left;vertical-align: middle;">' . $invitee->delegate . '</td>
                </tr>
				<tr>
                    <td style="text-align: left;vertical-align: middle;width: 20%;">Fee </td>
                    <td style="text-align: left;vertical-align: middle;">' . $invitee->fee . '</td>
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
                    <td style="text-align: left;vertical-align: middle;">' . $invitee->code . '</td>
                </tr>
                <tr>
                    <td colspan="2" style="padding: 0px!important;">
                        <div class="manual-code">
                        ' . $invitee->code . '
                        </div>
                    </td>
                </tr>
                <tr>
                   <td colspan="2" style="vertical-align: top;width: 100%;">
                       <div id="print_card" style="display: none;">
                       <table border="0" style="width: 100%;" cellpadding="0">
                            <tr>
                            <td style="text-align: center;vertical-align: middle;width: 100%;">
                            ' . $str_space . '
							<span style="text-align:center;padding:0px !important;margin:0px !important;font-size: 11px;margin-left: 5px !important;margin-right: 5px !important;display: block;"><strong>' . strtoupper($invitee->title) . '</strong></span>
                            <span style="text-align:center;padding:0px !important;margin:0px !important;font-size: 11px;margin-left: 5px !important;margin-right: 5px !important;display: block;"><strong>' . strtoupper($fullname_low) . '</strong></span>
                                                    <span style="text-align:center;padding:0px !important;margin:0px !important;font-size: 8px;margin-left: 5px !important;margin-right: 5px !important;display: block;">' . strtoupper($og) . '</span>
                            </td>
                            </tr>
                       </table>
                        </div>
                   </td>
                </tr>
            </table>
                <p style="text-align: center;margin-top: 35px;">
                    <a href="javascript:void(0);" onclick="fnCheckinDB(' . $invitee->id . ')" data-toggle="modal" data-target="#defaultModal"  class="btn btn-info manual-btnsearch">Check-in</a>
                    <a href="javascript:void(0);" onclick="fnPrint()" class="btn btn-danger manual-btnsearch"><i class="fa fa-print" aria-hidden="true"></i> Print</a>
                </p>
                <p style="margin-bottom: 95px;">&nbsp;</p>';


            echo $html;
        } else {
            echo '0';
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
