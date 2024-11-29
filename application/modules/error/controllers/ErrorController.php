<?php
class Error_ErrorController extends Louis_Controller_Action
{
    public function errorAction()
    {

        // $this->_helper->layout->setLayout('errors');

        $option = array(
            "layout" => "errors",
            "layoutPath" =>  TEMPLATE_PATH . "/admin/layouts"
        );

        Zend_Layout::startMvc($option);
        // $this->redirect('404.html');
        $errors = $this->_getParam('error_handler');

        if (!$errors || !$errors instanceof ArrayObject) {
            $this->view->message = 'You have reached the error page';
            return;
        }

        switch ($errors->type) {
            case Zend_Controller_Plugin_ErrorHandler::EXCEPTION_NO_ROUTE:
            case Zend_Controller_Plugin_ErrorHandler::EXCEPTION_NO_CONTROLLER:
            case Zend_Controller_Plugin_ErrorHandler::EXCEPTION_NO_ACTION:
                // 404 error -- controller or action not found
                //  $this->getResponse()->setHttpResponseCode(404);
                $priority = Zend_Log::NOTICE;
                $this->view->message = 'Page not found';
                break;
            default:
                // application error
                $this->getResponse()->setHttpResponseCode(500);
                $priority = Zend_Log::CRIT;
                $this->view->message = 'Application error';
                break;
        }

        // Log exception, if logger available
        // Log lỗi
        if ($log = $this->getLog()) {
            $logMessage = sprintf(
                "%s\nException: %s\nRequest Params: %s",
                $this->view->message,
                $errors->exception,
                json_encode($errors->request->getParams(), JSON_PRETTY_PRINT)
            );
            $log->log($logMessage, $priority);
        }
        // conditionally display exceptions
        if ($this->getInvokeArg('displayExceptions') == true) {
            $this->view->exception = $errors->exception;
        }
        $this->view->request   = $errors->request;
    }
    public function getLog()
    {
        $bootstrap = $this->getInvokeArg('bootstrap');
        if (!$bootstrap->hasResource('Log')) {
            return false;
        }
        $log = $bootstrap->getResource('Log');
        return $log;
    }
}
