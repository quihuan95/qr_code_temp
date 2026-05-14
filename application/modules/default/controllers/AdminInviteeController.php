<?php

class AdminInviteeController extends Louis_Controller_Action
{
    protected $invitee;

    public function init()
    {
        parent::init();
        $this->view->headScript()->appendFile('https://code.jquery.com/jquery-1.9.1.js');
        $this->view->headScript()->appendFile('https://js.pusher.com/8.2.0/pusher.min.js');
        $this->view->headScript()->appendFile('https://cdn.jsdelivr.net/npm/@fancyapps/ui@5.0/dist/fancybox/fancybox.umd.js');
        $this->view->headLink()->appendStylesheet('https://cdn.jsdelivr.net/npm/@fancyapps/ui@5.0/dist/fancybox/fancybox.css');
    }

    //https://github.com/endroid/qr-code?tab=readme-ov-file
    public function indexAction()
    {
        try {
            if ($this->session->event) {
                $emailtemp = new Model_Emailtemplate();
                $mdlinvitee_type = new Model_Inviteetype();
                $modelSmtpConfig = new Model_Smtpconfig();
                $louismail = new Louis_Mail();
                $servers = $louismail->getSmtpServers();


                //$keywords = $this->_request->getParam('txtSearch');

                $eventId = $this->session->event['id'];
                $options = array(
                    'fk_event' => $eventId
                    // 'fullname' => $keywords
                );
                // Zend_Debug::dump($this->session->event['id']);
                // die;
                $result = $this->invitee->get_details($options);
                $this->view->checkin_header_days = [];
                if ($result) {
                    $result = $this->invitee->attachCheckinTimesToInviteeRows($result);
                    $result = $this->invitee->attachCheckinDayColumnLayout($result);
                    $this->view->checkin_header_days = $result[0]['checkin_header_days'];
                }
                $this->view->products = $result;

                $this->view->smtp_config = $modelSmtpConfig->get_details(
                    [
                        'columns' => ['id', 'SmtpUsername', 'status']

                    ]
                );

                $this->view->smtp_servers = $servers;

                $this->view->items_email = $items_email = $emailtemp->get_details();
                $this->view->inviteeCheckedInTotal = $this->invitee->getInviteeCheckedInTotal($eventId);
                $this->view->inviteeTotal = $this->invitee->getInviteeTotal($eventId);
                $this->view->checkedInByDelegate = $this->invitee->getCheckedInStatByDelegate($eventId);
            } else {
                echo 'Vui lòng đăng nhập lại để tiếp tục sử dụng chức năng này của hệ thống';
                die();
            }
        } catch (Exception $e) {
            echo 'Caught exception: ', $e->getMessage(), "\n";
        }
    }

    public function checkinnum2Action()
    {
        $mdlinvitee = new Model_Invitee();
        $evid = $this->session->event['id'];
        $options = array(
            'fk_event' => $evid,
            'checkedIn' => 1
        );

        $options_2 = array(
            'fk_event' => $evid
        );

        $_invitee = $mdlinvitee->get_details($options);
        $_invitee_2 = $mdlinvitee->get_details($options_2);
        $_total = count($_invitee_2);
        if (!empty($_invitee)) {
            $numcheckin = count($_invitee);
            echo $numcheckin . ' / ' . $_total . ' Đại biểu';
        } else {
            echo '0 / ' . $_total . ' Đại biểu';
        }

        die();
    }


    public function checkinnum3Action()
    {
        $_lstDelegate = '<ul>';
        $mdlinvitee = new Model_Invitee();
        $mdlinvitee_type = new Model_Inviteetype();
        $evid = $this->session->event['id'];

        $options_2 = array(
            'fk_event' => $evid
        );

        $mdlinvitee_type = $mdlinvitee_type->get_details($options_2);
        if (!empty($mdlinvitee_type)) {
            foreach ($mdlinvitee_type as $k3 => $v3) {
                $options = array(
                    'fk_event' => $evid,
                    'delegate' => $v3['name'],
                    'checkedIn' => 1
                );
                $_invitee = $mdlinvitee->get_details($options);
                $numcheckin = 0;
                if (!empty($_invitee)) {
                    $numcheckin = count($_invitee);
                }

                $_lstDelegate .= '<li><p>' . $v3['name'] . ': <span style="font-size:18px;font-weight: bold;
                        color: greenyellow;">' . $numcheckin . '</span> Đại biểu checkin</p></li>';
            }
        }
        $_lstDelegate .= '</ul>';
        echo $_lstDelegate;

        /*$_total=count($_invitee_2);
            if (!empty($_invitee)){
                $numcheckin=count($_invitee);
                echo $numcheckin.' / '.$_total.' Đại biểu';
            }else{
                echo '0 / '.$_total.' Đại biểu';
            }*/

        die();
    }

    public function resetcheckinAction()
    {
        $evid = $this->session->event['id'];

        $invitee = new Model_Invitee();
        $invitee->update_checkin_all($evid);
        echo 'OK';
        die();
    }

    public function createAction()
    {
        $mdlinvitee_type = new Model_Inviteetype();
        $mdltitle = new Model_Title();
        $mdlinvitee = new Model_Invitee();
        //$qrcode=$mdlinvitee->generateRandomString();

        $evid = $this->session->event['id'];
        $options = array(
            'fk_event' => $evid
        );

        $this->view->valEvents = $this->session->event['name'];
        $this->view->invitee_type = $invitee_type = $mdlinvitee_type->get_details();
        $this->view->title = $title = $mdltitle->get_details($options);
        //$this->view->qrcode=$qrcode;
    }


    public function babyAction()
    {
        try {
            //$this->_helper->layout->disableLayout();

        } catch (Exception $e) {
            echo 'Caught exception: ', $e->getMessage();
        }
    }

    public function viewqrAction()
    {
        $id = $this->_request->getParam('id');
        $mdlInvitee = new Model_Invitee();
        $options = array(
            'id' => $id
        );
        $invitee = $mdlInvitee->get_one_where($options);

        $_qrcode2 = $invitee->qrcode == "" ? $invitee->email : $invitee->qrcode;

        $qrcodeImg = $this->_helper->qr()
            ->setData($_qrcode2)
            ->setAlt('Qr code')
            ->setSize(160)
            ->setMargin(0)
            ->renderViaAjax();

        $_qrcode = $invitee->qrcode . '<br/>' . $qrcodeImg;
        echo $_qrcode;
        die();
    }

    public function editAction()
    {
        $id = $this->_request->getParam('id');
        $options = array();
        $mdlInvitee = new Model_Invitee();
        $mdltitle = new Model_Title();
        $mdlinvitee_type = new Model_Inviteetype();
        $valEvents = $this->session->event['name'];
        $evid = $this->session->event['id'];
        $options = array(
            'id' => $id
        );
        $options_event = array(
            'fk_event' => $evid
        );

        $options_title = array(
            'fk_event' => $evid
        );

        $invitee = $mdlInvitee->get_one_where($options);
        //$this->view->title=$title = $mdltitle->get_details($options_event);

        $this->view->title = $title = $mdltitle->get_details($options_title);
        $this->view->inviteeTitle = $invitee->title;
        $this->view->id = $invitee->id;
        $this->view->code = $invitee->code;
        $this->view->fullname = $invitee->fullname;
        $this->view->country = $invitee->coupon; // $invitee->country;
        $this->view->organization = $invitee->organization;
        $this->view->phone = $invitee->phone;
        $this->view->email = $invitee->email;
        $this->view->position = $invitee->position;
        //$this->view->address = $invitee->address;
        //$this->view->coupon = $invitee->coupon;
        $this->view->qrcode = $invitee->qrcode;
        $qrData = trim((string) $invitee->qrcode) !== '' ? $invitee->qrcode : $invitee->email;
        $this->view->qrcodeImg = '';
        if (trim((string) $qrData) !== '') {
            $this->view->qrcodeImg = $this->_helper->qr()
                ->setData($qrData)
                ->setAlt('QR code')
                ->setSize(150)
                ->setMargin(0)
                ->renderViaAjax();
        }
        $this->view->paid = $invitee->paid;
        $this->view->valEvents = $valEvents;
        $this->view->fee = $invitee->fee;
        $this->view->notes = $invitee->notes;
        $this->view->delegate = $invitee->delegate;
        $this->view->fk_inviteetype = $invitee->fk_inviteetype;
        $this->view->fk_position = $invitee->fk_position;
        $this->view->invitee_type = $invitee_type = $mdlinvitee_type->get_details();
    }

    public function findemailcontentAction()
    {
        $this->_helper->viewRenderer->setNoRender(true);
        $this->_helper->layout->disableLayout();
        $params = $this->_request->getParams();
        $idemail = $params['emailtmp'];

        $options = array();
        $options = array(
            'id' => $idemail
        );
        $mdlEmailtemplate = new Model_Emailtemplate();
        $email = $mdlEmailtemplate->get_one_where($options);

        //Zend_Debug::dump($idemail);
        //die;
        if ($email != null) {

            $html = '';
            $html .= '<h3>' . $email->title . '</h3><hr/>' . $email->contents;

            echo $html;
        } else {
            echo '0';
        }
    }

    public function create2Action()
    {
        $this->_helper->viewRenderer->setNoRender(true);
        $this->_helper->layout->disableLayout();

        $params = $this->_request->getParams();

        $events_id = $this->session->event['id'];
        $invitee = new Model_Invitee();

        $rand = $invitee->generateRandomString();

        $data = array(
            'title' => $params['ddlChucdanh'],
            'fullname' => $params['txtHoten'],
            'country' => $params['txtQuocgia'], //country is nature
            'organization' => $params['txtTochuc'],
            'phone' => $params['txtDidong'],
            'email' => $params['txtEmail'],
            'address' => $params['txtDiachi'],
            'code' => $params['txtQr'],
            'qrcode' => $params['txtQr'], //$events_id.'-'.$rand,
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

        // $url    = 'https://web.websitehoinghi.com/chart?chl=' . $row['qrcode'] . '&chs=160x160&chld=L|0';
        // $img    = 'qr/' . $row['qrcode'] . '.png';
        // $file   = file($url);
        // $result = file_put_contents($img, $file);

        $id = $invitee->save($data);
        //Zend_Debug::dump($id);
        //die;
        if ($id) {
            $this->_redirect("/admin/invitee/");
        }
    }

    public function insertuserAction()
    {
        $this->_helper->viewRenderer->setNoRender(true);
        $this->_helper->layout->disableLayout();

        $params = $this->_request->getParams();

        $events_id = $this->session->event['id'];
        $invitee = new Model_Invitee();

        $rand = $invitee->generateRandomString();

        $data = array(
            'title' => $params['ddlChucdanh'],
            'fullname' => $params['txtHoten'],
            'country' => $params['txtQuocgia'],
            'organization' => $params['txtTochuc'],
            'phone' => $params['txtDidong'],
            'email' => $params['txtEmail'],
            'address' => $params['txtDiachi'],
            'code' => $params['txtQr'],
            'qrcode' => $params['txtQr'], // $events_id.'-'.$rand,
            'fee' => $params['txtPhithamdu'],
            'paid' => $params['ddlTinhtrangdongphi'],
            'notes' => $params['txtGhichu'],
            'fk_inviteetype' => $params['ddlLoaiKhachmoi'],
            'fk_event' => $events_id,
            'create_date' => $params['date'], //strtotime(date("d/m/Y H:i:s")),
            'deleted' => 0,
            'status' => 0
        );

        $id = $invitee->save($data);
        //Zend_Debug::dump($id);
        //die;
        if ($id) {
            echo "<script>alert('Thêm mới thành công');location.href = 'https://qr.websitehoinghi.com/register';</script>"; //
            return;
        }
    }
    public function saveAction()
    {
        $this->_helper->viewRenderer->setNoRender(true);
        $this->_helper->layout->disableLayout();

        $invitee = new Model_Invitee();
        $params = $this->_request->getParams();
        //Zend_Debug::dump($params);
        //die;
        $data = array(
            'title' => $params['txtChucDanh'],
            'code' => $params['txtQr'],
            'fullname' => $params['txtHoten'],
            //'country' => $params['txtQuocgia'],
            'country' => $params['txtQuocgia'], //country is nature
            'organization' => $params['txtTochuc'],
            'position' => $params['txtChucvu'],
            'phone' => $params['txtDidong'],
            'email' => $params['txtEmail'],
            'delegate' => $params['ddlLoaiKhachmoi'],
            'qrcode' => $params['txtQr'],
            'address' => $params['txtDiachi'],
            'fee' => $params['txtPhithamdu'],
            'paid' => $params['ddlTinhtrangdongphi'],
            'notes' => $params['txtGhichu'],
            'fk_inviteetype' => $params['hdLoaiKhachmoi']
        );
        /*$url    = 'https://web.websitehoinghi.com/chart?chl='.$row['qrcode'].'&chs=160x160&chld=L|0';
            $img    = 'qr/'.$params['txtQr'].'.png';
            $file   = file($url);
            $result = file_put_contents($img, $file);*/

        $id = $invitee->update_where(
            $data,
            array('id' => $params['hdID'])
        );
        if ($id) {
            $this->_redirect("/admin/invitee");
        }
    }


    public function deleteAction()
    {

        $this->_helper->viewRenderer->setNoRender(true);
        $this->_helper->layout->disableLayout();
        $id = $this->_request->getParam('id');

        $this->invitee->deleteCheckinRowsForInvitee((int) $id);
        $this->invitee->delete_where(array('id' => $id));
        return $this->_redirect('/admin/invitee');
    }

    public function deleteallAction()
    {

        $this->_helper->viewRenderer->setNoRender(true);
        $this->_helper->layout->disableLayout();
        $params = $this->_request->getParams();

        $mang = explode(',', $params["txtIDs"]);
        $j = 0;
        foreach ($mang as $k => $v) {
            if ($v != '') {
                $this->invitee->deleteCheckinRowsForInvitee((int) $v);
                $this->invitee->delete_where(array('id' => $v));
            }
        }

        return $this->_redirect('/admin/invitee');
        //$id = $this->_request->getParam('id');
        //$this->invitee->delete_where(array('id' => $id));
        //return $this->_redirect('/admin/invitee');
    }

    public function checkincustomAction()
    {
        if ($this->session->event['lead'] == 'customer') {
            $this->_helper->json(array("error" => true, "message" => "Bạn không có quyền sử dụng chức năng này của hệ thống!", "data" => array()));
        }
        $this->_helper->viewRenderer->setNoRender(true);
        $this->_helper->layout->disableLayout();
        $params = $this->_request->getParams();
        $mang = explode(',', $params["txtIDs"]);

        $invitee = new Model_Invitee();
        $invitee->update_checkin($mang[0], $mang[1]);

        $this->_helper->json(array("success" => true, "message" => "Successfully!", "data" => $mang));
        //return $this->_redirect('/admin/invitee');
        //$this->_helper->json(array("success" => true, "message" => "Essay submission successfully!", "data" => $params));
    }

    function essayAction()
    {
        $this->_helper->viewRenderer->setNoRender(true);
        $this->_helper->layout->disableLayout();
        if ($this->getRequest()->isXmlHttpRequest()) {
            //$this->_helper->json($this->_request->getParams());
            $louismail = new Louis_Mail();
            $html = new Zend_View();
            $mdlEssey = new Model_EssaySubmission();
            $name = $this->_request->getParam("name", 0);
            $gender = $this->_request->getParam("gender", 0);
            $age = $this->_request->getParam("age", 0);
            $ethnics = $this->_request->getParam("ethnics", 0);
            $university = $this->_request->getParam("university", 0);
            $schoolyear = $this->_request->getParam("schoolyear", 0);
            $address = $this->_request->getParam("address", 0);
            $telephone = $this->_request->getParam("telephone", 0);
            $email = $this->_request->getParam("email", 0);
            $content = $this->_request->getParam("content", 0);

            $id = $mdlEssey->save(
                array(
                    'name' => $name,
                    'gender' => $gender,
                    'age' => $age,
                    'ethnics' => $ethnics,
                    'university' => $university,
                    'schoolyear' => $schoolyear,
                    'address' => $address,
                    'telephone' => $telephone,
                    'email' => $email,
                    'content' => $content,
                    'date_created' => time()
                )
            );

            if ($id != '') {
                $data = $this->view->partial("index/essay-successfully" . $this->_lang . ".phtml");

                $html->setScriptPath(APPLICATION_PATH . '/modules/default/views/emails/');

                $bodyText = $html->render('essay-submission-' . $this->_lang . '.phtml');
                $array = array(
                    "author" => ucfirst($name),
                    "name" => $name,
                    "gender" => $gender,
                    "age" => $age,
                    "ethnics" => $ethnics,
                    "university" => $university,
                    "schoolyear" => $schoolyear,
                    "address" => $address,
                    "telephone" => $telephone,
                    "email" => $email
                );

                $template = htmlspecialchars_decode($bodyText, ENT_QUOTES);
                $template = preg_replace_callback("#{([a-z_]+)}#i", function ($data) use ($array) {
                    return isset($array[$data[1]]) ? $array[$data[1]] : $data[1];
                }, $template);

                $from = "mkt@hoabinh-group.com";
                $from_name = 'VMEConference 2018';
                $bcc = array('thienduongmanga@gmail.com', 'vicky@hoabinhtourist.com');
                $subject = 'Your essay has been submitted to the VMEConference 2018';

                $louismail->send($from, $from_name, $email, $subject, $template, array("bcc" => $bcc));


                $this->_helper->json(array("success" => true, "message" => "Essay submission successfully!", "data" => $data));
            } else {
                $this->_helper->json(array("success" => true, "message" => "Abstract submission error!"));
            }
        }
    }

    function sendmailAction()
    {
        $this->_helper->viewRenderer->setNoRender(true);
        $this->_helper->layout->disableLayout();

        $params = $this->_request->getParams();

        $success = true;

        try {
            // Get email template
            $emailTemplate = $this->getEmailTemplate($params["tmp_email"]);

            // Get SMTP config
            // $smtpConfig = $this->getSmtpConfig($params['smtp']);

            //Get Id SMTP
            $smtpConfig = $this->getSmtpConfig($params['smtp']);

            // Set up mail parameters
            $mailParams = $this->getMailParameters($emailTemplate->title, $params);

            // Parse attachments nếu có
            $attachments = null;
            if (isset($params['attachments'])) {
                $attachments = json_decode($params['attachments'], true);
            }



            $inviteeIds = explode(',', $params["txtIDs"]);

            foreach ($inviteeIds as $inviteeId) {
                if (empty($inviteeId))
                    continue;

                $success = $this->processInviteeEmail(
                    $inviteeId,
                    $emailTemplate,
                    $smtpConfig,
                    $mailParams,
                    $params,
                    $attachments
                );
            }
            $this->_helper->json(array('success' => $success, 'payload' => $this->getInviteeCode($inviteeId)));
        } catch (Exception $ex) {
            $this->_helper->json(array('error' => $ex));
        }
    }

    private function getMailParameters($subject, $params)
    {
        return [
            'from' => $params['fromEmail'],
            'from_name' => $params['fromName'],
            'subject' => $subject,
            'reply_to' => $params['replyTo'] ?? '',
        ];
    }

    private function processInviteeEmail($inviteeId, $emailTemplate, $smtpConfig, $mailParams, $params, $attachments = null)
    {
        $invitee = $this->getIntiteeByid($inviteeId);

        // Generate QR code and prepare email
        $qrCodeUrl = $this->generateQrCodeUrl($invitee);
        // $qrCodeUrl = $this->generateQrCodeBase64($invitee);
        $emailContent = $this->prepareEmailContent($emailTemplate, $invitee, $qrCodeUrl);

        // Send email
        $success = $this->sendEmail($smtpConfig, $mailParams, $invitee->email, $emailContent, $params, $attachments);

        // Log email history
        $this->logEmailHistory($emailTemplate->id, $invitee->id);

        return $success;
    }

    private function getIntiteeByid($inviteeId)
    {
        $mdlInvitee = new Model_Invitee();
        $invitee = $mdlInvitee->get_one_where(['id' => $inviteeId]);
        return $invitee;
    }

    private function getInviteeCode($inviteeId)
    {
        return $this->getIntiteeByid($inviteeId)->qrcode;
    }

    private function getEventName($eventId)
    {
        $mdlEvent = new Model_Events();
        $event = $mdlEvent->get_one($eventId);
        return $event ? $event->eventname : null;
    }

    private function generateQrCodeUrl($invitee)
    {
        $qrData = trim($invitee->qrcode ?? $invitee->email);
        return $this->_helper->domain()->fullUrl('api/qr-invitee/?data=' . $qrData);
    }

    private function generateQrCodeBase64($invitee)
    {
        $qrData = trim($invitee->qrcode ?? $invitee->email);
        $qrcodeImg = $this->_helper->qr()
            ->setData($qrData)
            ->setAlt('Qr code')
            ->setSize(160)
            ->setMargin(0)
            ->renderViaAjax();

        echo $qrcodeImg;
    }


    private function getEmailTemplate($templateId)
    {
        $emailtemp = new Model_Emailtemplate();
        return $emailtemp->get_one_where(['id' => $templateId]);
    }

    private function getSmtpConfig($smtpConfig)
    {
        return explode('-', $smtpConfig);
    }

    // private function getSmtpConfig($smtpSelect)
    // {
    //     $email_send = new Model_Smtpconfig();
    //     $smtpDefault = $email_send->get_one_where(['status' => 1]);
    //     if ($smtpSelect) {
    //         $smtpConfig = $email_send->get_one_where(['id' => $smtpSelect]);
    //     } else {
    //         $smtpConfig = $smtpDefault;
    //     }
    //     return $smtpConfig;
    // }

    private function prepareEmailContent($template, $invitee, $qrCodeUrl)
    {
        return $this->_helper->Email()->renderTemplate($template->contents, [
            'title' => $invitee->title,
            'fullname' => trim($invitee->fullname),
            'phone' => $invitee->phone,
            'email' => trim($invitee->email),
            'fee' => $invitee->fee ? number_format($invitee->fee) : 0,
            'payment_status' => $invitee->status,
            'organization' => trim($invitee->organization),
            'country' => $invitee->country,
            'qrcode' => '<img alt="Qrcode" src="' . $qrCodeUrl . '">',
            'qrcode_url' => $qrCodeUrl,
            'order_id' => $invitee->qrcode,
            'conference_type' => trim($invitee->delegate),
            'notes' => trim($invitee->notes),
        ]);
    }

    private function sendEmail($smtpConfig, $mailParams, $recipientEmail, $content, $params, $attachments = null)
    {
        $louismail = new Louis_Mail();

        // if (APPLICATION_ENV == 'production') {
        // return $louismail->send(
        //     $smtpConfig->SmtpHost,
        //     $smtpConfig->ssl,
        //     $smtpConfig->SmtpUsername,
        //     $smtpConfig->SmtpPassword,
        //     $smtpConfig->Port,
        //     $mailParams['from'],
        //     $mailParams['from_name'],
        //     trim($recipientEmail),
        //     $mailParams['subject'],
        //     $content,
        //     $this->getEmailOptions($params)
        // );
        $params['smtp_config'] = $smtpConfig;
        return $louismail->sendViaApi(trim($recipientEmail), $mailParams, $content, $params, $attachments);
        // return $louismail->sendEmailNoAuth($mailParams['from'], $mailParams['from_name'], trim($recipientEmail), $mailParams['subject'], $content, $params);
        //}

        // return $louismail->send_test(
        //     trim($recipientEmail),
        //     $mailParams['subject'],
        //     $content,
        //     $this->getEmailOptions($params)
        // );
    }

    private function logEmailHistory($templateId, $inviteeId)
    {
        $mdlEmailHistory = new Model_Emailhistory();
        $mdlEmailHistory->save([
            'fk_program' => $templateId,
            'fk_invitee' => $inviteeId,
            'create_date' => strtotime(date("m/d/Y H:i:s")),
            'status' => 'A'
        ]);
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

    public function checkinInviteeAction()
    {
        $params = $this->_request->getParams();

        $inviteeId = (int) $params["inviteeId"];
        $checked = filter_var($params["checked"] ?? false, FILTER_VALIDATE_BOOLEAN);

        if ($checked) {
            $row = $this->invitee->get_one($inviteeId);
            if (!$row) {
                $this->_helper->json([
                    'success' => false,
                    'message' => 'Invitee not found',
                    'payload' => ['inviteeId' => $inviteeId],
                ]);
                return;
            }
            $invitee = $this->invitee->recordCheckinStamp($inviteeId, (int) $row->fk_event, 'admin_checkbox');
        } else {
            $invitee = $this->invitee->clearCheckinHistory($inviteeId);
        }

        if (!$invitee) {
            $this->_helper->json([
                'success' => false,
                'message' => 'Invitee not found',
                'payload' => ['inviteeId' => $inviteeId],
            ]);
            return;
        }

        $options = array(
            "success" => true,
            "message" => "Successfully!",
            "payload" => [
                "inviteeId" => $inviteeId,
                "checked" => $checked
            ]
        );
        // Push realtime update
        if (PUSHER_ENABLED) {
            $inviteeStats = $this->pushService->pushCheckinUpdate($invitee);
            $options['payload']['inviteeStats'] = $inviteeStats;
        }

        $this->_helper->json($options);
    }

    public function uploadAttachmentsAction()
    {
        $this->_helper->viewRenderer->setNoRender(true);
        $this->_helper->layout->disableLayout();

        // Suppress warnings/notices để chỉ output JSON
        error_reporting(E_ERROR | E_PARSE);
        ini_set('display_errors', '0');

        // Set JSON header
        header('Content-Type: application/json');

        try {
            error_log('=== Upload Attachments Action Started ===');
            error_log('FILES: ' . print_r($_FILES, true));

            if (empty($_FILES['files'])) {
                throw new Exception('Không có file nào được tải lên');
            }

            // Load S3 config
            $s3Config = include APPLICATION_PATH . '/configs/s3_config.php';
            error_log('S3 Config loaded: ' . print_r($s3Config, true));

            // Khởi tạo S3 Client
            $autoloadPath = APPLICATION_PATH . '/../vendor/autoload.php';
            if (!file_exists($autoloadPath)) {
                throw new Exception('Vendor autoload not found at: ' . $autoloadPath);
            }
            require_once $autoloadPath;

            $s3Client = new Aws\S3\S3Client([
                'version' => $s3Config['version'],
                'region' => $s3Config['region'],
                'endpoint' => $s3Config['endpoint'],
                'credentials' => [
                    'key' => $s3Config['credentials']['key'],
                    'secret' => $s3Config['credentials']['secret'],
                ],
                'use_path_style_endpoint' => false,
            ]);

            error_log('S3 Client initialized successfully');

            $uploadedFiles = [];
            $files = $_FILES['files'];

            // Xử lý multiple files
            if (is_array($files['name'])) {
                for ($i = 0; $i < count($files['name']); $i++) {
                    if ($files['error'][$i] === UPLOAD_ERR_OK) {
                        $tmpName = $files['tmp_name'][$i];
                        $fileName = $files['name'][$i];
                        $fileSize = $files['size'][$i];
                        $mimeType = $files['type'][$i];

                        $uploadedFile = $this->uploadToSpaces($s3Client, $s3Config, $tmpName, $fileName, $mimeType);
                        $uploadedFile['size'] = $fileSize;
                        $uploadedFiles[] = $uploadedFile;
                    }
                }
            } else {
                // Single file
                if ($files['error'] === UPLOAD_ERR_OK) {
                    $uploadedFile = $this->uploadToSpaces($s3Client, $s3Config, $files['tmp_name'], $files['name'], $files['type']);
                    $uploadedFile['size'] = $files['size'];
                    $uploadedFiles[] = $uploadedFile;
                }
            }

            error_log('Upload successful. Files count: ' . count($uploadedFiles));

            $response = [
                'success' => true,
                'message' => 'Upload thành công',
                'files' => $uploadedFiles
            ];

            echo json_encode($response);
            exit;
        } catch (Exception $e) {
            error_log('Upload error: ' . $e->getMessage());
            error_log('Stack trace: ' . $e->getTraceAsString());

            $response = [
                'success' => false,
                'message' => $e->getMessage()
            ];

            echo json_encode($response);
            exit;
        }
    }

    private function uploadToSpaces($s3Client, $s3Config, $tmpName, $fileName, $mimeType)
    {
        try {
            error_log('Uploading file: ' . $fileName);
            // Tạo tên file unique
            $ext = pathinfo($fileName, PATHINFO_EXTENSION);
            $baseName = pathinfo($fileName, PATHINFO_FILENAME);
            $uniqueFileName = $baseName . '_' . time() . '_' . uniqid() . '.' . $ext;
            error_log('Unique filename: ' . $uniqueFileName);

            // Đường dẫn trong bucket
            $key = 'qrcode/email-attachments/' . date('Y/m/') . $uniqueFileName;
            error_log('S3 Key: ' . $key);

            // Upload file
            $result = $s3Client->putObject([
                'Bucket' => $s3Config['bucket'],
                'Key' => $key,
                'SourceFile' => $tmpName,
                'ContentType' => $mimeType,
                'ACL' => 'public-read', // File có thể truy cập công khai
            ]);

            error_log('Upload to S3 successful');

            // Tạo URL
            $cdnUrl = $s3Config['public_domain'] . '/' . $key;
            $downloadUrl = $result['ObjectURL'];

            return [
                'name' => $fileName,
                'cdnUrl' => $cdnUrl,
                'downloadUrl' => $downloadUrl,
                'mimeType' => $mimeType,
                'key' => $key
            ];
        } catch (Exception $e) {
            error_log('Error uploading to Spaces: ' . $e->getMessage());
            throw $e;
        }
    }

    public function testAction()
    {
        // echo 1 + 1 ?? 3
        die();
        echo $this->_helper->qr()
            ->setData('louis.standbyme@gmail.com')
            ->setAlt('Qr code')
            ->setSize(160)
            ->setMargin(0)
            ->renderViaApi();
        die();
        $louismail = new Louis_Mail();
        $louismail->send_test('louis.standbyme@gmail.com', 'test thuw moif qr', '123');

        $data = isset($_GET['data']) ? $_GET['data'] : 'Empty';
        if ($data != 'Empty') {

            $i_qrcode = $this->_helper->qr()
                ->setData($data)
                ->setAlt('Qr code')
                ->setSize(160)
                ->setMargin(0)
                ->build();


            echo '<pre>';
            print_r($i_qrcode);
            echo '</pre>';
        }
        die();
    }
}
