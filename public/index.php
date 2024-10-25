<?php

define('APPLICATION_PATH', realpath(dirname(__FILE__) . '/../application'));

define('APPLICATION_ENV', 'developer'); //production

define('TEMPLATE', 'news2017');

define('PATH_NEWS', 'public/images/news/');

define('PATH_TIMELINE', 'public/images/timeline/');

define('PATH_TESTIMONIALS', '/public/images/testimonial/');

//thu muc public
define('SHARE', 'public');

define('CACHE_DIR', APPLICATION_PATH.'/cache/'); 
                                         
//Duong dan den thu muc /public
define('PUBLIC_PATH', realpath(dirname(__FILE__) . '/../public'));


//Duong dan tuyet doi den thu muc /templates
define('TEMPLATE_PATH', PUBLIC_PATH. '/templates/'. TEMPLATE); 


//Duong dan den thu muc /templates
define('TEMPLATE_URL', '/templates/'. TEMPLATE);

set_include_path(implode(PATH_SEPARATOR, array(
    realpath(APPLICATION_PATH . '/../library'),
    get_include_path(),
)));

require_once 'Zend/Application.php';

$application = new Zend_Application(
    APPLICATION_ENV,
    APPLICATION_PATH . '/configs/application.ini'
);

$application->bootstrap()->run();