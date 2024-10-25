<?php 
class IndexController extends Louis_Controller_Action{ 
   
		public function init(){
			parent::init();
      //  $this->view->headMeta()->appendHttpEquiv('Content-Type', 'text/html; charset=UTF-8');
       //  Cau hinh multi layout, ko can set trong application.ini
       /*
         $option=array(
        "layout" => "layout",
        "layoutPath" => APPLICATION_PATH."/layouts/scripts/"
      ); */
    //  Zend_Layout::startMvc($option);
      //  $this->view->headTitle("QHOnline - Zend Layout");
        
	// thong tin co ban trong zend view
	$url = (isset($_SERVER['HTTPS']) ? "https" : "http") . "://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]";
  $baseurl=$this->_request->getbaseurl();
  $this->view->doctype();
 $this->view->headTitle("Welcome to QR Code :: HoaBinh-Group.Com");
  $this->view->headMeta()->appendHttpEquiv('Content-Type', 'text/html; charset=UTF-8');
 $this->view->headMeta()->appendName("keywords","Hoabinhgroup, Công ty tổ chức sự kiện, Sự kiện truyền thông Việt Nam, tổ chức hội nghị, tổ chức hội thảo, du lịch MICE, du lich MICE, to chuc hoi thao, tour du lich"); 
  $this->view->headMeta()->offsetSetName("2","description","Tập đoàn ​HoaBinh Group (Convention – Events – Travel) đã khẳng định uy tín của mình là một trong những tập đoàn hàng đầu trong lĩnh vực tổ chức Hội nghị, hội thảo, sự kiện và du lịch tại Việt Nam.");
/* $this->view->headLink()->appendAlternate($url, 'application/rss+xml',
'News Feeds', 'hreflang');*/
 // $this->view->headLink()->appendStylesheet($baseurl."/public/css/style.css");
 // $this->view->headLink()->appendStylesheet($baseurl."/public/css/form.css");
 // $this->view->headLink()->appendStylesheet($baseurl."/public/css/nav.css");
  //$this->view->headScript()->appendFile($baseurl."/public/js/test.js","text/javascript");
 // $this->view->headScript()->offsetSetFile("1",$baseurl."/public/js/test2.js","text/javascrip");
      }
      
    public function indexAction()
    { 

	   // require_once(APPLICATION_PATH . '/../libraries/Mobile_Detect.php');
	   // $this->view->headScript()->appendFile('http://vietnamevents.com/public/templates/vietnamevents/default/js/jquery.bootstrap.newsbox.min.js');
	    $this->view->headScript()->appendFile(TEMPLATE_URL.'/default/js/custom-home.js');
	     $this->view->headLink()->appendStylesheet(TEMPLATE_URL.'/default/css/owl.carousel.min.css');
	     $this->view->headLink()->appendStylesheet(TEMPLATE_URL.'/default/css/owl.theme.default.min.css');
	     $this->view->headLink()->appendStylesheet(TEMPLATE_URL.'/default/css/snow.css');
	    
	    $this->view->headScript()->appendFile(TEMPLATE_URL.'/default/js/owl.carousel.min.js');
	  //  $detect = new Mobile_Detect();
	  //  if ( $detect->isMobile() ) {
		$this->view->headScript()->appendFile(TEMPLATE_URL.'/default/js/scroll-effects.js');
		//}
	 
	    $this->view->headLink()->appendStylesheet('/popup/css/slick-modal-min.css');
	    $this->view->headScript()->appendFile('/popup/js/jquery.slick-modal.min.js');
	    
	   // $this->view->headScript()->appendFile('/js/jquery.happy_new_year.js');
	    $this->view->headScript()->appendFile('/js/jquery.snow.js');
	    $module = $this->_request->getModuleName();
	   $this->_helper->translate($this->_lang);
	   	$params = $this->getRequest()->getParams();


	  
    }
    
    function testAction()
    {
	   $this->_helper->viewRenderer->setNoRender(true);
	    $this->_helper->layout->disableLayout();
	    
	  $mdlRegistration = new Model_AsemRegistered();
	//	$stmt = 'Select * from registration_registered';
	//	$rows = $this->_dbAsem->fetchAll($stmt);
	$rows = $mdlRegistration->get_one(1);
		echo "<pre>";
		print_r($rows);
		echo "</pre>";
    }
    
    
     public function counterAction()
    {
	    $this->_helper->viewRenderer->setNoRender(true);
	    $this->_helper->layout->disableLayout();
	   
	   if($this->getRequest()->isXmlHttpRequest())
	   		{
	   		
	    	
	    			          	   	    
	    		
	    		  
	    		  
	    $_SESSION['id'] = (isset($_SESSION['id'])) ? $_SESSION['id'] : uniqid();
	    
	    $secondsToConsiderOffline = 60;

		$currentTime = time();
		
		// Singular word to represent the visitor.
		$visitorSingular = "Khách";

		// Plural word to represent the visitor.
		$visitorPlural = "Khách";

		// Singular word to represent the page which visitor is.
		$pageSingular = "Trang";

		// Plural word to represent the page which visitor is.
		$pagePlural = "Trang";
		
		$linkFormat = '%1$d %2$s trên %3$d %4$s';
		//$ip  =  $_SERVER['REMOTE_ADDR'];

		$gracePeriod = $currentTime - $secondsToConsiderOffline;

		$id = $_SESSION['id'];

		$page_title = (isset($_REQUEST['page_title'])) ? $_REQUEST['page_title'] : '';

		$page_url = (isset($_REQUEST['page_url'])) ? $_REQUEST['page_url'] : '';
		
		$delete = $this->_db->query("DELETE FROM online WHERE last_activity < ? OR id = ?",
		array($gracePeriod,$id));
		
		$insert = $this->_db->query("INSERT INTO online (id, page_title, page_url, last_activity, ip) VALUES (?, ?, ?, ?, ?)", array($id,$page_title,$page_url,$currentTime));
		
		$count = $this->_db->query('SELECT COUNT(DISTINCT ip) AS visitors, COUNT(DISTINCT page_url) AS pages FROM online');
		$count = $count->fetchAll();
		$count = $count[0];
	
		if ($count['visitors'] <= 1)
		{
    $visitors = 1;
    $visitorWord = $visitorSingular;
		}
		else
		{
    $visitors = $count['visitors'];
    $visitorWord = $visitorPlural;
		}

		if ($count['pages'] <= 1)
		{
    $pages = 1;
    $pageWord = $pageSingular;
		}
		else
		{
    $pages = $count['pages'];
    $pageWord = $pagePlural;
		}

		echo sprintf($linkFormat, $visitors, $visitorWord, $pages, $pageWord);
		
	    		   		  
			
	   		}
    }
   
}