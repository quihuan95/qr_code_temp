<?php 
class ZipController extends Louis_Controller_Action
{ 	
		public function init()
		{
			 parent::init();

			 /*
			  $this->_rec = new Model_Events();
			 $this->view->headScript()->appendFile('/public/js/jquery-1.7.1.min.js');
             $this->view->headScript()->appendFile('/public/js/jQuery.print.js');
			 */

		}
		
		public function indexAction(){
			/*
			$result = $this->_rec->get_details();
			$this->view->products = $result;
			*/
            $this->_helper->viewRenderer->setNoRender(true);
            $this->_helper->layout->disableLayout();
            $id = $this->_request->getParam("id",0);
            //echo $folder = getcwd(); die();
            $zip_folder = APPLICATION_PATH. "/../zip/chart.zip";

            new Louis_Zip("https://chart.googleapis.com/chart?cht=qr&chl=MVH6YITITUSCVFSZRWEZWH55H&chs=100x100&chld=L|0");

            header("Content-type: application/zip");
            header("Content-Disposition: attachment; filename=registration.zip");
            header("Pragma: no-cache");
            header("Expires: 0");
            readfile( $zip_folder);
            exit;
		}

    public function checkinqrcodeAction(){
        /*
        $result = $this->_rec->get_details();
        $this->view->products = $result;
        */
        $this->_helper->viewRenderer->setNoRender(true);
        $this->_helper->layout->disableLayout();
        $params = $this->_request->getParams();
        //Zend_Debug::dump($params);
       // die;
        echo "{\"errCode\":0, \"contactMsg\":\"Hello\"}";
        exit;
    }
}