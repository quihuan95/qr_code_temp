<?php
class AdminInviteeController extends Louis_Controller_Action
{
    public function init()
    {
        parent::init();
        $this->_rec = new Model_Invitee();
        $this->view->headScript()->appendFile('https://code.jquery.com/jquery-1.9.1.js');
    }

    //https://github.com/endroid/qr-code?tab=readme-ov-file
    public function indexAction()
    {

        try {
            if (isset($_SESSION["eventid"])) {
                $emailtemp = new Model_Emailtemplate();
                $mdlinvitee_type = new Model_Inviteetype();

                //$keywords = $this->_request->getParam('txtSearch');

                $evid = $_SESSION["eventid"];
                $options = array(
                    'fk_event' => $evid
                    // 'fullname' => $keywords
                );
                // Zend_Debug::dump($_SESSION["eventid"]);
                // die;
                $result = $this->_rec->get_details($options);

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

    public function checkinnum2Action()
    {
        $mdlinvitee = new Model_Invitee();
        $evid = $_SESSION["eventid"];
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
        $evid = $_SESSION["eventid"];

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
        $evid = $_SESSION["eventid"];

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

        $evid = $_SESSION["eventid"];
        $options = array(
            'fk_event' => $evid
        );

        $this->view->valEvents = $_SESSION["event_name"];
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
        $valEvents = $_SESSION["event_name"];
        $evid = $_SESSION["eventid"];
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
        $this->view->id = $invitee->id;
        //$this->view->title = $invitee->title;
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
        $this->view->paid = $invitee->paid;
        $this->view->valEvents = $valEvents;
        $this->view->fee = $invitee->fee;
        $this->view->notes = $invitee->notes;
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

        $events_id = $_SESSION["eventid"];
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

        $events_id = $_SESSION["eventid"];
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

        $this->_rec->delete_where(array('id' => $id));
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
                $this->_rec->delete_where(array('id' => $v));
            }
        }

        return $this->_redirect('/admin/invitee');
        //$id = $this->_request->getParam('id');
        //$this->_rec->delete_where(array('id' => $id));
        //return $this->_redirect('/admin/invitee');
    }

    public function checkincustomAction()
    {
        if ($_SESSION["username_tmp"] == 'customer') {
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

    public function getFullDomain()
    {
        $request = Zend_Controller_Front::getInstance()->getRequest();

        // Lấy tên miền đầy đủ (bao gồm giao thức http:// hoặc https://)
        $scheme = $request->getScheme(); // http hoặc https
        $host = $request->getHttpHost(); // tenmien.com

        // Kết hợp lại để tạo thành tên miền đầy đủ
        $fullDomain = $scheme . '://' . $host;
        return $fullDomain;
    }

    public function base64ToBlob($base64String, $outputFile = 'output_image.png')
    {
        // Tách định dạng MIME và dữ liệu Base64
        list($type, $base64Data) = explode(';', $base64String);
        list(, $base64Data) = explode(',', $base64Data);

        // Decode chuỗi Base64
        $binaryData = base64_decode($base64Data);

        // Lưu dữ liệu vào file
        file_put_contents($outputFile, $binaryData);

        return [
            'path' => $this->getFullDomain() . '/' . $outputFile,
            'type' => $type
        ];
    }

    function sendmailAction()
    {
        //require_once(APPLICATION_PATH . '/../library/class.onepay.php');
        $this->_helper->viewRenderer->setNoRender(true);
        $this->_helper->layout->disableLayout();
        //if($this->getRequest()->isXmlHttpRequest())
        // {

        $params = $this->_request->getParams();


        $options = array();
        $emailtemp = new Model_Emailtemplate();
        $options = array(
            'id' => $params["tmp_email"]
        );

        $options23 = array();
        $email_send = new Model_Smtpconfig();
        $options23 = array(
            'status' => 1
        );

        $objemailsend = $email_send->get_one_where($options23);
        // echo "<pre>";
        // print_r($objemailsend);
        // echo "</pre>"; die();
        $u_esmtp = $objemailsend->SmtpHost;
        $u_esend = $objemailsend->SmtpUsername;
        $u_epass = $objemailsend->SmtpPassword;
        $u_eport = $objemailsend->Port;
        $u_essl = $objemailsend->ssl;

        /*Zend_Debug::dump($u_esend);
        die();*/

        $email = $emailtemp->get_one_where($options);
        $title_mail = $email->title;

        $html = new Zend_View();
        $louismail = new Louis_Mail();
        $data = array();
        $amount = "";
        $payment_type = "";
        //$title = $this->_request->getParam("title", 0);
        //$email = $this->_request->getParam("lethanh376@gmail.com", 0);
        $now = time();
        // $expired = strtotime("2018/10/30");
        $success = true;


        //send mail
        $html->setScriptPath(APPLICATION_PATH . '/modules/default/views/emails/');


        $template = htmlspecialchars_decode("bodyText", ENT_QUOTES); //$bodyText
        // $template = preg_replace_callback("#{([a-z_]+)}#i", function($data) use ($array){return isset($array[$data[1]])?$array[$data[1]]:$data[1];}, $template);

        $from = "mkt@hoabinh-group.com";
        $from_name = 'VSEM HNSEMCCM 2024';
        $bcc = array('hoabinhwebmaster@gmail.com');
        $subject = $title_mail;
        $i_subject = $email->contents;
        try {
            $mdlEvent = new Model_Events();
            $mdlInvitee = new Model_Invitee();
            $mdlemailhisttory = new Model_Emailhistory();
            $new_chuoi = '';
            $mang = explode(',', $params["txtIDs"]);
            $j = 0;
            foreach ($mang as $k => $v) {
                if ($v != '') {
                    $options22 = array();
                    $options22 = array(
                        'id' => $v
                    );
                    $invitee = $mdlInvitee->get_one_where($options22);

                    //$i_email = $invitee->email;


                    $i_title = $invitee->title;
                    $i_fullname = trim($invitee->fullname);
                    $i_phone = $invitee->phone;
                    $i_email = trim($invitee->email);
                    $i_fee = $invitee->fee ? number_format($invitee->fee) : 0;
                    $i_country = $invitee->country;
                    $i_organization = trim($invitee->organization);
                    $i_conferencetype = trim($invitee->delegate);
                    $i_notes = trim($invitee->notes);
                    $i_paid = $invitee->status;

                    $fk_event = $invitee->fk_event;
                    $event = $mdlEvent->get_one($fk_event);
                    if ($event) {
                        $from_name = $event->eventname;
                    }
                    //$invitee->paid==0?"Transaction Successful":"Unpaid";
                    // $i_qrcode = $invitee->qrcode==""?"<img alt='' src='https://chart.googleapis.com/chart?cht=qr&chl=".$i_email."&chs=160x160&chld=L|0' />":"<img alt='' src='https://chart.googleapis.com/chart?cht=qr&chl=".$i_email."&chs=160x160&chld=L|0' />";
                    //$i_qrcode = $invitee->qrcode == "" ? "<img alt='' src='https://web.websitehoinghi.com/chart?chl=" . $i_email . "&chs=160x160&chld=L|0' />" : "<img alt='' src='https://web.websitehoinghi.com/chart?chl=" . $i_email . "&chs=160x160&chld=L|0' />";
                    $scheme = isset($_SERVER['HTTP_X_FORWARDED_PROTO']) ? $_SERVER['HTTP_X_FORWARDED_PROTO'] : $this->getRequest()->getScheme();
                    $host = isset($_SERVER['HTTP_X_FORWARDED_HOST']) ? $_SERVER['HTTP_X_FORWARDED_HOST'] : $this->getRequest()->getHttpHost();

                    // Lấy tên miền và giao thức chính xác
                    $domain = $scheme . '://' . $host;
                    $i_qrcode_tag = '<img alt="Qrcode" src="' . $domain . '/api/qr-invitee/?data=' . $i_email . '">';


                    $i_orderid = $invitee->qrcode;

                    $result = str_replace(
                        array('{title}', '{fullname}', '{phone}', '{email}', '{fee}', '{payment_status}', '{organization}', '{country}', '{qrcode}', '{order_id}', '{conference_type}', '{notes}'),
                        array($i_title, $i_fullname, $i_phone, $i_email, $i_fee, $i_paid, $i_organization, $i_country, $i_qrcode_tag, $i_orderid, $i_conferencetype, $i_notes),
                        $i_subject
                    );

                    $louismail->send($u_esmtp, $u_essl, $u_esend, $u_epass, $u_eport, $from, $from_name, $i_email, $subject, $result, array('bcc' => 'webmaster@hoabinh-group.com')); //array('bcc' => $bcc )

                    // if (APPLICATION_ENV == 'production') {

                    // } else {
                    //     echo '<pre>';
                    //     print_r($result);
                    //     echo '</pre>';
                    //     die();
                    //     $louismail->send_test($i_email, $subject, $result);
                    // }

                    $data_e_h = array(
                        'fk_program' => $email->id,
                        'fk_invitee' => $invitee->id,
                        'create_date' => strtotime(date("m/d/Y H:i:s")),
                        'status' => 'A'
                    );
                    $mdlemailhisttory->save($data_e_h);
                }
            }
            $this->_helper->json(array('success' => $success));
        } catch (Exception $ex) {
            $this->_helper->json(array('error' => $ex));
        }
        // }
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

    public function testAction()
    {
        $louismail = new Louis_Mail();
        $louismail->send_test('louis.standbyme@gmail.com', 'test thuw moif qr', '123');
        die();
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
