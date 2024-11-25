<?php

class Zend_Controller_Action_Helper_Email extends Zend_Controller_Action_Helper_Abstract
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

    public function renderTemplate($template, $data)
    {
        return preg_replace_callback("#{([a-z_]+)}#i", function ($matches) use ($data) {
            $key = $matches[1];
            return isset($data[$key]) ? $data[$key] : '';
        }, $template);
    }
}
