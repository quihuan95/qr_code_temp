<?php


class Zend_Controller_Action_Helper_Domain extends Zend_Controller_Action_Helper_Abstract
{
    protected $view;

    public function __construct()
    {
        // Khởi tạo đối tượng Zend_View
        $this->view = new Zend_View();
        $this->view->addHelperPath('Zend/View/Helper', 'Zend_View_Helper');
    }

    public function direct()
    {
        return $this;
    }

    public function fullUrl($path = '')
    {
        $request = Zend_Controller_Front::getInstance()->getRequest();
        $baseUrl = $this->view->baseUrl($path);

        // if (APPLICATION_ENV == 'production') {
        return 'https://qr.websitehoinghi.com' . $baseUrl;
        // } else {
        //     return $request->getScheme() . '://' . $request->getHttpHost() . $baseUrl;
        // }
    }
}
