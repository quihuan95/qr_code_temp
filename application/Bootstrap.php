<?php
class Bootstrap extends Zend_Application_Bootstrap_Bootstrap
{

    protected function _initSession()
    {
        if (Zend_Session::isStarted()) {
            return;
        }

        $lifetime = defined('SESSION_LIFETIME') ? (int) SESSION_LIFETIME : 86400;
        $isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
            || (isset($_SERVER['SERVER_PORT']) && (int) $_SERVER['SERVER_PORT'] === 443);

        Zend_Session::setOptions(array(
            'name'              => 'louis_session',
            'cookie_lifetime'   => $lifetime,
            'gc_maxlifetime'    => $lifetime,
            'use_cookies'       => true,
            'cookie_httponly'   => true,
            'cookie_secure'     => $isHttps,
        ));
        Zend_Session::start();
    }


    protected function _initLocale()
    {
        $this->bootstrap('session');
        $ns = new Zend_Session_Namespace('language');
        $lang = $ns->lang;
        if (empty($ns->lang)) {
            $lang = 'vi';
        }
        $locale = new Zend_Locale($lang);
        Zend_Registry::set('Zend_Locale', $locale);
        Zend_Registry::set('lang', $lang);
    }


    protected function _initLog()
    {
        $mainLog = new Zend_Log();
        $pusherLog = new Zend_Log();

        $logDir = APPLICATION_PATH . '/../logs';
        $mainLogPath = $logDir . '/application.log';
        $pusherLogPath = $logDir . '/pusher.log';

        try {
            // Tạo thư mục nếu chưa có
            if (!is_dir($logDir)) {
                mkdir($logDir, 0755, true);
            }

            if (!is_writable($logDir)) {
                throw new Exception("Log directory is not writable: $logDir");
            }

            // Tạo các file log nếu chưa có
            foreach ([$mainLogPath, $pusherLogPath] as $path) {
                if (!file_exists($path)) {
                    touch($path);
                    chmod($path, 0664);
                }
            }

            // Writer chính
            $mainWriter = new Zend_Log_Writer_Stream($mainLogPath);
            $mainLog->addWriter($mainWriter);

            // Writer riêng cho Pusher
            $pusherWriter = new Zend_Log_Writer_Stream($pusherLogPath);
            $pusherLog->addWriter($pusherWriter);

            // Lọc theo môi trường (chỉ log lỗi nặng ở production)
            if (APPLICATION_ENV === 'production') {
                $mainLog->addFilter(new Zend_Log_Filter_Priority(Zend_Log::CRIT));
                $pusherLog->addFilter(new Zend_Log_Filter_Priority(Zend_Log::CRIT));
            }

        } catch (Exception $e) {
            $nullWriter = new Zend_Log_Writer_Null();
            $mainLog->addWriter($nullWriter);
            $pusherLog->addWriter($nullWriter);

            if (APPLICATION_ENV !== 'production') {
                error_log("Logger init error: " . $e->getMessage());
            }
        }

        // Ghi vào registry
        Zend_Registry::set('log', $mainLog);
        Zend_Registry::set('pusher_log', $pusherLog);

        return $mainLog;
    }


    protected function _initSearch()
    {
        Zend_Search_Lucene_Search_QueryParser::setDefaultEncoding('utf-8');
        Zend_Search_Lucene_Analysis_Analyzer::setDefault(
            new Zend_Search_Lucene_Analysis_Analyzer_Common_Utf8_CaseInsensitive()
        );
    }

    protected function _initCachemanager()
    {
        $cacheManager = new Zend_Cache_Manager;
        $dbcache = array(
            'frontend' => array(
                'name' => 'Core',
                'options' => array(
                    'lifetime' => null,
                    'automatic_serialization' => 'true',
                ),
            ),
            'backend' => array(
                'name' => 'File',
                'options' => array(
                    'cache_dir' => CACHE_DIR,
                ),
            ),
        );
        $cacheManager->setCacheTemplate('dbcache', $dbcache);
        return $cacheManager;
    }


    protected function _initRoutes()
    {
        $front_controller = Zend_Controller_Front::getInstance();
        $router = $front_controller->getRouter();

        $this->bootstrap('frontController');
        $moduleNames = array_keys($front_controller->getControllerDirectory());
        //echo __METHOD__;

        $params = explode('/', $_SERVER["REQUEST_URI"]);
        if (!empty($params[1]) && $params[1] === 'admin') {
            $module = isset($params[2]) && in_array($params[2], $moduleNames) ? $params[2] : 'default';
            $controller = isset($params[2]) ? 'admin-' . $params[2] : 'admin-index';

            $route = new Zend_Controller_Router_Route(
                'admin' . (isset($params[2]) ? '/' . $params[2] . '/:action/*' : ''),
                array(
                    'action' => 'index',
                    'controller' => $controller,
                    'module' => $module,
                )
            );
            $router->addRoute('admin_route', $route);
        }

        $staticRoutes = [
            'manual' => 'manual',
            'qr' => 'qr',
            'ilist' => 'ilist',
            'register' => 'register',
        ];

        foreach ($staticRoutes as $routeName => $controller) {
            $route = new Zend_Controller_Router_Route(
                $routeName,
                array(
                    'action' => 'index',
                    'controller' => $controller,
                    'module' => 'default',
                )
            );
            $router->addRoute($routeName, $route);
        }

        $route = new Zend_Controller_Router_Route(
            'pages/:slug',
            array(
                'controller' => 'pages',
                'action' => 'index',
                'module' => 'default',
            )
        );
        $router->addRoute('pages_slug', $route);

        // WhatsApp Cloud API webhook (registered last so it matches first — LIFO)
        $whatsappRoute = new Zend_Controller_Router_Route_Static(
            'api/whatsapp/webhook',
            array(
                'module' => 'default',
                'controller' => 'whatsapp-webhook',
                'action' => 'index',
            )
        );
        $router->addRoute('whatsapp_webhook', $whatsappRoute);
    }


    public function _initAutoload()
    {
        Zend_Controller_Action_HelperBroker::addPath(
            APPLICATION_PATH . '/helpers'
        );

        $front = Zend_Controller_Front::getInstance();
        $front->registerPlugin(new Louis_Plugin_Permission());
        $front->registerPlugin(new Zend_Controller_Plugin_ErrorHandler(array(
            'module' => 'error',
            'controller' => 'error',
            'action' => 'error'
        )));
    }


    protected function _initLayout()
    {
        $layout = explode('/', $_SERVER['REQUEST_URI']);

        if (in_array('admin', $layout)) {
            $layout_dir = 'admin';
        } else if (in_array('default', $layout)) {
            $layout_dir = 'default';
        } else {
            $layout_dir = 'default';
        }


        $options = array(
            'layout' => 'layout',
            'layoutPath' => TEMPLATE_PATH . "/" . $layout_dir . "/layouts"
        );
        Zend_Layout::startMvc($options);
    }



    public function setConstants($constants)
    {
        // define() is notoriously slow
        if (function_exists('apc_define_constants')) {
            apc_define_constants('zf', $constants);
            return;
        }

        foreach ($constants as $name => $value) {
            if (false === defined($name)) {
                define($name, $value);
            }
        }
    }

    protected function _initDatabase()
    {
        $db = $this->getPluginResource('db')->getDbAdapter();
        Zend_Db_Table::setDefaultAdapter($db); //important
        Zend_Registry::set('db', $db);
    }

    // protected function _initDb(){
    //     $session = new Zend_Session_Namespace('myapp');
    //     Zend_Registry::set('session', $session);

    //     $resource = $this->getPluginResource('multidb');
    //     $resource->init();

    //     $db1 = $resource->getDb('db1');
    //     //$db2 = $resource->getDb('db2');

    //     $session = Zend_Registry::get('session');
    //     $session->dbApp = $db1;
    //     //$session->dbApp2 = $db2;

    //     // $session->dbBB = $db2;
    // }


    /*
    protected function _initFrontcontroller()
    {
        $front = Zend_Controller_Front::getInstance();
        $front->setControllerDirectory(APPLICATION_PATH . "modules/default/controllers");
        return $front;
    }
    */

    /*  protected function _initMenus()
        {
       $view = $this->getResource('view');
       $view->mainMenuId = 2;
       $view->adminMenuId = 3;
       }

       */
}
