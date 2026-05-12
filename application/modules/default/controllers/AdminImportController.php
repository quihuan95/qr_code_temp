<?php
class AdminImportController extends Louis_Controller_Action
{
    public function init()
    {
        parent::init();
        /*$this->_rec = new Model_Events();
			 $this->view->headScript()->appendFile('https://code.jquery.com/jquery-1.9.1.js');*/
    }

    public function indexAction()
    {
        /*$result = $this->_rec->get_details();
			$this->view->products = $result; ...*/
    }

    public function uploadfileAction()
    {

        //TẠO MODEL FORM TRỰC TIẾP
        $form = new Form('FileUpload');
        $form->setAttribute(
            'action',
            $this->url()->fromRoute(
                'application',
                ['action' => 'uploadfile']
            )
        )
            ->setAttribute('method', 'post')
            ->setAttribute('class', 'p-4 bg-light')
            ->setAttribute('enctype', 'multipart/form-data')
            //Thêm phần tử File có tên fileupload
            ->add([
                'type'  => 'File',
                'name' => 'fileupload',
                //'options' => ['label' => 'Chọn file Upload'],
                'attributes' => [
                    'id'        => 'fileupload',
                    'class'     => 'form-control',
                    'value'     => 'Upload File',
                    'multiple'  => "multiple"
                ]
            ])

            ->add([
                'type'  => 'submit',
                'name' => 'submit',
                'attributes' => [
                    'class' => 'btn btn-warning',

                    'value' => 'Upload File',
                ],
            ]);
        return new ViewModel(['form' => $form]);
    }

    function exportAction()
    {
        $this->_helper->viewRenderer->setNoRender(true);
        $this->_helper->layout->disableLayout();

        try {
            require_once(APPLICATION_PATH . '/../library/PHPExcel.php');

            $mdl_event = new Model_Events();
            $mdl_invitee = new Model_Invitee();

            $events_id = $this->session->event['id'];

            $options2 = array('fk_event' => $events_id);
            $options = array('id' => $events_id);

            $event = $mdl_event->get_details($options);

            // Kiểm tra event có tồn tại không
            if (empty($event)) {
                throw new Exception('Event not found');
            }

            $name_rewrite = $mdl_invitee->vn_to_str($event[0]['eventname']);

            $invitee_list = $mdl_invitee->get_details($options2);
            $leng_invitee = count($invitee_list);

            // Kiểm tra có dữ liệu không
            if ($leng_invitee == 0) {
                throw new Exception('No invitees found for this event');
            }

            $invitee_list = $mdl_invitee->attachCheckinTimesToInviteeRows($invitee_list);

            $PHPExcel = new PHPExcel();
            $PHPExcel = PHPExcel_IOFactory::load(APPLICATION_PATH . '/../source/HN_TMP.xls');
            //"Aala2019-Reg-Excel-VN.xls"

            //$invitee_list
            /*echo "<pre>";
       print_r($invitee_list);
       echo "</pre>";
         die();*/

            // Bước 4: Chọn sheet - sheet bắt đầu từ 0
            $PHPExcel->setActiveSheetIndex(0);
            $TitleExcel = 'HN-' . $event[0]['id'] . '_HBG';
            // Bước 5: Tạo tiêu đề cho sheet hiện tại
            $PHPExcel->getActiveSheet()->setTitle($TitleExcel);

            $headerDays = $mdl_invitee->getDistinctCheckinDaysAcrossRows($invitee_list);
            // stringFromColumnIndex: 0=A … 8=I (Checkin), 9=J là cột đầu cho "Checkin ngày …"
            $checkinColStartIndex = 9;

            foreach ($headerDays as $idx => $day) {
                $letter = PHPExcel_Cell::stringFromColumnIndex($checkinColStartIndex + $idx);
                $PHPExcel->getActiveSheet()->setCellValue(
                    $letter . '1',
                    'Checkin ngày ' . date('d/m/Y', strtotime($day . ' 12:00:00'))
                );
            }

            $rowNumber = 2;
            $baseFont = array(
                'font' => array(
                    'name' => 'Arial Cyr',
                    'size' => '10',
                    'bold' => false
                )
            );
            $center = array(
                'alignment' => array(
                    'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_LEFT,
                    'vertical' => PHPExcel_Style_Alignment::VERTICAL_TOP
                )
            );
            $stt = 0;
            $i = 0;


            for ($i = 0; $i < $leng_invitee; $i++) {
                $stt++;
                $check_in = '';
                $chucdanh = '';

                // Kiểm tra và xử lý dữ liệu an toàn
                $country = isset($invitee_list[$i]['country']) ? trim($invitee_list[$i]['country']) : '';
                $qrcode = isset($invitee_list[$i]['qrcode']) ? $invitee_list[$i]['qrcode'] : '';
                $title = isset($invitee_list[$i]['title']) ? $invitee_list[$i]['title'] : '';
                $fullname = isset($invitee_list[$i]['fullname']) ? $invitee_list[$i]['fullname'] : '';
                $organization = isset($invitee_list[$i]['organization']) ? $invitee_list[$i]['organization'] : '';
                $delegate = isset($invitee_list[$i]['delegate']) ? $invitee_list[$i]['delegate'] : '';
                $email = isset($invitee_list[$i]['email']) ? $invitee_list[$i]['email'] : '';
                $checkedIn = isset($invitee_list[$i]['checkedIn']) ? $invitee_list[$i]['checkedIn'] : 0;

                $checkIn_date = '';
                if (!empty($invitee_list[$i]['checkin_date'])) {
                    $checkInTs = strtotime($invitee_list[$i]['checkin_date']);
                    if ($checkInTs !== false) {
                        $checkIn_date = date('d/m/Y H:i:s', $checkInTs);
                    }
                }

                $rowByDay = $mdl_invitee->getCheckinTimesByDayForRow($invitee_list[$i], $headerDays);

                // Xử lý country
                if (($country == 'VIỆT NAM') || ($country == 'VN') || ($country == 'Việt Nam')) {
                    $chucdanh = '';
                } else {
                    $chucdanh = $country;
                }

                // Xử lý check-in status
                if ($checkedIn == 0) {
                    $check_in = 'No';
                } else {
                    $check_in = 'Yes';
                }

                $PHPExcel->getActiveSheet()->setCellValue('A' . $rowNumber, $stt); // NO		 
                $PHPExcel->getActiveSheet()->setCellValue('B' . $rowNumber, $qrcode); //Code		
                $PHPExcel->getActiveSheet()->setCellValue('C' . $rowNumber, $title); //HH/HV (Title)
                $PHPExcel->getActiveSheet()->setCellValue('D' . $rowNumber, $fullname); //Fullname
                $PHPExcel->getActiveSheet()->setCellValue('E' . $rowNumber, $chucdanh); //Country
                $PHPExcel->getActiveSheet()->setCellValue('F' . $rowNumber, $organization); //Organization
                $PHPExcel->getActiveSheet()->setCellValue('G' . $rowNumber, $delegate); //Loại đại biểu
                $PHPExcel->getActiveSheet()->setCellValue('H' . $rowNumber, $email); //Email
                $PHPExcel->getActiveSheet()->setCellValue('I' . $rowNumber, $check_in); //Checkin
               // $PHPExcel->getActiveSheet()->setCellValue('I' . $rowNumber, $checkIn_date); //Check-in (mốc cuối / cột invitee)
                foreach ($headerDays as $idx => $day) {
                    $letter = PHPExcel_Cell::stringFromColumnIndex($checkinColStartIndex + $idx);
                    $parts = isset($rowByDay[$day]) ? $rowByDay[$day] : [];
                    $PHPExcel->getActiveSheet()->setCellValue($letter . $rowNumber, implode("\n", $parts));
                }

                $rowNumber++;
            }

            $lastDataRow = $rowNumber - 1;
            if ($lastDataRow >= 2 && !empty($headerDays)) {
                $lastLetter = PHPExcel_Cell::stringFromColumnIndex($checkinColStartIndex + count($headerDays) - 1);
                $PHPExcel->getActiveSheet()->getStyle(
                    PHPExcel_Cell::stringFromColumnIndex($checkinColStartIndex) . '2:' . $lastLetter . $lastDataRow
                )->getAlignment()
                    ->setWrapText(true)
                    ->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);
            }


            // Bước 8: Khởi tạo đối tượng Writer
            $objWriter = PHPExcel_IOFactory::createWriter($PHPExcel, 'Excel5');

            // Bước 9: Trả file về cho client download
            header('Content-Type: application/vnd.ms-excel');
            header('Content-Disposition: attachment;filename="' . $TitleExcel . '.xls"');
            header('Cache-Control: max-age=0');
            if (isset($objWriter)) {
                $objWriter->save('php://output');
            }
        } catch (Exception $e) {
            // Log lỗi và trả về thông báo lỗi
            error_log('Export Error: ' . $e->getMessage());
            header('Content-Type: text/html; charset=utf-8');
            echo "<script>alert('Có lỗi xảy ra khi xuất file: " . $e->getMessage() . "'); history.back();</script>";
            exit;
        }
    }

    function makeimgAction()
    {
        $this->_helper->viewRenderer->setNoRender(true);
        $this->_helper->layout->disableLayout();
        echo 'OK';
    }

    function testpositionAction()
    {
        $this->_helper->viewRenderer->setNoRender(true);
        $this->_helper->layout->disableLayout();
        require_once(APPLICATION_PATH . '/../library/PHPExcel.php');

        $path = 'file_excel/';
        $filename = rand(0, 100000);
        $events_id = $this->session->event['id'];
        if ($_FILES['file']['name'] != NULL) { // Đã chọn file
            //print_r($_FILES);
            //die;
            if ($_FILES['file']['size'] > 10485760) {
                echo "The maximum file size allowed is 10MB";
                return;
            } else {
                if (
                    $_FILES['file']['type'] == "application/msword"
                    || $_FILES['file']['type'] == "application/vnd.openxmlformats-officedocument.wordprocessingml.document"
                    || $_FILES['file']['type'] == "application/vnd.openxmlformats-officedocument.spreadsheetml.sheet"
                    || $_FILES['file']['type'] == "application/vnd.ms-excel"
                    || $_FILES['file']['type'] == "application/pdf"
                ) {
                    $x = rand(0, 100000);
                    $tmp_name = $_FILES['file']['tmp_name'];
                    $name = $filename . "-" . $_FILES['file']['name'];
                    $type = $_FILES['file']['type'];
                    $size = $_FILES['file']['size'];

                    // Upload file
                    move_uploaded_file($tmp_name, $path . $name);
                    // echo "File uploaded! <br />";
                    // echo "Tên file : ".$name."<br />";
                    // echo "Kiểu file : ".$type."<br />";
                    // echo "File size : ".$size;

                    // Import Excel

                    $objPHPExcel = PHPExcel_IOFactory::load(APPLICATION_PATH . '/../' . $path . $name);
                    $provinceSheet = $objPHPExcel->setActiveSheetIndex(0);
                    $worksheet = $objPHPExcel->getActiveSheet();
                    $rows = [];
                    foreach ($worksheet->getRowIterator() as $row) {
                        $cellIterator = $row->getCellIterator();
                        $cellIterator->setIterateOnlyExistingCells(FALSE); // This loops through all cells,
                        $cells = [];
                        foreach ($cellIterator as $cell) {
                            $cells[] = $cell->getValue();
                        }
                        $rows[] = $cells;
                        unset($rows[0]);
                    }
                    //echo "<pre>";
                    // print_r($rows);
                    //echo "</pre>";
                    //Import tu file Exel gia tri duoc tinh bat dau tu 0
                    try {
                        $dem = 0;
                        $invitee = new Model_Invitee();
                        foreach ($rows as $key => $value) {
                            $dem++;
                            $ID_No = trim($value[1]);
                            if ($value[2] != '') {
                                //Tạo mã QR
                                /*if($events_id=='47'){
                                     $url    = 'https://web.websitehoinghi.com/chart?chl='.$ID_No.'&chs=160x160&chld=L|0';
                                     $img    = PUBLIC_PATH .'/qr/'.$ID_No.'.png';
                                     $file   = file($url);
                                     $result = file_put_contents($img, $file);   
                                    }*/

                                $code = $ID_No;
                                $options = array();
                                $mdlInvitee = new Model_Invitee();
                                $mdltitle = new Model_Title();
                                $mdlinvitee_type = new Model_Inviteetype();
                                $valEvents = $this->session->event['name'];
                                $evid = $this->session->event['id'];
                                $options = array(
                                    'code' => $code,
                                    'fk_event' => $evid
                                );
                                $options_event = array(
                                    'fk_event' => $evid
                                );

                                $options_title = array(
                                    'fk_event' => $evid
                                );

                                $invitee = $mdlInvitee->get_one_where($options);

                                $invitee_update = new Model_Invitee();
                                $params = $this->_request->getParams();
                                $data = array(
                                    'fk_inviteetype' => $invitee->fk_inviteetype,
                                    'fk_event' => $invitee->fk_event,
                                    'fk_position' => $invitee->fk_position,
                                    'code' => $invitee->code,
                                    'title' => $invitee->title,
                                    'firstname' => $invitee->firstname,
                                    'lastname' => $invitee->lastname,
                                    'fullname' => $invitee->fullname,
                                    'address' => $invitee->address,
                                    'phone' => $invitee->phone,
                                    'country' => $invitee->country,
                                    'organization' => $invitee->organization,
                                    'position' => $value[4], //--> OK
                                    'email' => $invitee->email,
                                    'delegate' => $invitee->delegate,
                                    'policy' => $invitee->policy,
                                    'qrcode' => $invitee->qrcode,
                                    'imgsrc' => $invitee->imgsrc,
                                    'coupon' => $invitee->coupon,
                                    'fee' => $invitee->fee,
                                    'notes' => $invitee->notes,
                                    'checkedIn' => $invitee->checkedIn,
                                    'registered' => $invitee->registered,
                                    'paid' => $invitee->paid,
                                    'print' => $invitee->print,
                                    'create_user' => $invitee->create_user,
                                    'create_date' => $invitee->create_date,
                                    'modify_date' => $invitee->modify_date,
                                    'deleted' => $invitee->deleted,
                                    'status' => $invitee->status
                                );

                                $id = $invitee_update->update_where(
                                    $data,
                                    array('id' => $invitee->id)
                                );
                            }
                        }
                        echo "<script>alert('Cập nhật thành công');location.href = '/admin/import/';</script>"; //
                        return;
                    } catch (Zend_Exception $e) {
                        echo "Message: " . $e->getMessage() . "<br/>";
                    }
                } else {
                    echo "<script>alert('The following file extensions are allowed Doc, DocX. Please try again');location.href = '/admin/import/';</script>"; //
                    return;
                }
            }
        }
    }

    function testAction()
    {
        $this->_helper->viewRenderer->setNoRender(true);
        $this->_helper->layout->disableLayout();
        require_once(APPLICATION_PATH . '/../library/PHPExcel.php');

        $path = 'file_excel/';
        $filename = rand(0, 100000);
        $events_id = $this->session->event['id'];
        if ($_FILES['file']['name'] != NULL) { // Đã chọn file
            // print_r($_FILES);
            // die;
            if ($_FILES['file']['size'] > 10485760) {
                echo "The maximum file size allowed is 10MB";
                return;
            } else {
                if (
                    $_FILES['file']['type'] == "application/msword"
                    || $_FILES['file']['type'] == "application/vnd.openxmlformats-officedocument.wordprocessingml.document"
                    || $_FILES['file']['type'] == "application/vnd.openxmlformats-officedocument.spreadsheetml.sheet"
                    || $_FILES['file']['type'] == "application/vnd.ms-excel"
                    || $_FILES['file']['type'] == "application/pdf"
                ) {
                    $x = rand(0, 100000);
                    $tmp_name = $_FILES['file']['tmp_name'];
                    $name = $filename . "-" . $_FILES['file']['name'];
                    $type = $_FILES['file']['type'];
                    $size = $_FILES['file']['size'];


                    // Upload file
                    move_uploaded_file($tmp_name, $path . $name);
                    // echo "File uploaded! <br />";
                    // echo "Tên file : ".$name."<br />";
                    // echo "Kiểu file : ".$type."<br />";
                    // echo "File size : ".$size;

                    // Import Excel

                    $objPHPExcel = PHPExcel_IOFactory::load(PUBLIC_PATH . '/' . $path . $name);
                    $provinceSheet = $objPHPExcel->setActiveSheetIndex(0);
                    $worksheet = $objPHPExcel->getActiveSheet();

                    $rows = [];
                    foreach ($worksheet->getRowIterator() as $row) {
                        $cellIterator = $row->getCellIterator();
                        $cellIterator->setIterateOnlyExistingCells(FALSE); // This loops through all cells,
                        $cells = [];
                        foreach ($cellIterator as $cell) {
                            $cells[] = $cell->getValue();
                        }
                        $rows[] = $cells;
                        unset($rows[0]);
                    }
                    //Import tu file Exel gia tri duoc tinh bat dau tu 0
                    try {
                        $dem = 0;
                        $invitee = new Model_Invitee();
                        foreach ($rows as $key => $value) {
                            $dem++;
                            $ID_No = trim($value[0]);
                            /*if($dem<=9){
                                $ID_No='IWAMSN-00'.$dem;
                            }else if($dem>9 && $dem<=99){
                                $ID_No='IWAMSN-0'.$dem;
                            }else{
                                $ID_No='IWAMSN-'.$dem;
                            }*/

                            if ($value[2] != '') {
                                //Tạo mã QR
                                if ($events_id == '52') {
                                    $url    = 'https://web.websitehoinghi.com/chart?chl=' . $ID_No . '&chs=160x160&chld=L|0';
                                    $cctry = trim($value[3]);
                                    $img    = PUBLIC_PATH . '/qr/' . $cctry . '.png';
                                    $file   = file($url);
                                    $result = file_put_contents($img, $file);
                                }

                                //$rand=$invitee->generateRandomString();
                                $data = array(
                                    'qrcode' =>  $ID_No, //ucwords($value[0]),//$ID_No,//$rand,
                                    'code' =>  $ID_No, //ucwords($value[0]),//OrderID
                                    'title' =>  ucwords($value[1]), //Title
                                    'firstname' =>  "N", //firstname
                                    'lastname' =>  "N", //lastname
                                    'fullname' =>  ucwords($value[2]), //Fullname
                                    'country' =>  $value[3], //Country
                                    'organization' =>  $value[4], //Organization
                                    'phone' =>  $value[5], //Phone
                                    'email' =>  $value[6], //Email
                                    'address' =>  $value[7], //Address
                                    'delegate' =>  $value[8], //Conference Type
                                    'fee' =>  $value[9], //Fee
                                    'status' =>  $value[10], //Status
                                    'create_date' =>  $value[11], //Registered Date
                                    'modify_date' =>  $value[11], //Registered Date
                                    'notes' =>  $value[12], //Notes
                                    'position' =>  $value[13], //Notes
                                    'fk_event' => $events_id
                                );


                                $invitee->save($data);
                            }
                        }
                        echo "<script>alert('Import thành công');location.href = '/admin/import/';</script>"; //
                        return;
                    } catch (Exception $e) {
                        echo "Message: " . $e->getMessage() . "<br/>";
                    }

                    // echo "<script>alert('Import thành công');location.href = '/admin/import/';</script>";//
                    // return;
                    // End Import Excel
                } else {
                    echo "<script>alert('The following file extensions are allowed Doc, DocX. Please try again');location.href = '/admin/import/';</script>"; //
                    return;
                }
            }
        }


        //print_r($_FILES);

        // $params = $this->_request->getParams();
        //Zend_Debug::dump($params);
        // die;


    }



    /*function importexcelAction(){
        require_once(APPLICATION_PATH . '/../library/PHPExcel.php');
        $this->_helper->viewRenderer->setNoRender(true);
        $this->_helper->layout->disableLayout();
        $objPHPExcel = PHPExcel_IOFactory::load(APPLICATION_PATH . '/../public/files/Vsem2019.xls');
        $provinceSheet = $objPHPExcel->setActiveSheetIndex(0);
        $worksheet = $objPHPExcel->getActiveSheet();
        $rows = [];
        foreach ($worksheet->getRowIterator() AS $row) {
            $cellIterator = $row->getCellIterator();
            $cellIterator->setIterateOnlyExistingCells(FALSE); // This loops through all cells,
            $cells = [];
            foreach ($cellIterator as $cell) {
                $cells[] = $cell->getValue();

            }
            $rows[] = $cells;
            unset($rows[0]);
        }
        echo "<pre>";
        print_r($rows);
        echo "</pre>";

    }*/
}
