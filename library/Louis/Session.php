<?php

class Louis_Session
{

    protected $namespace;

    public function __construct($namespace, array $options = [])
    {
        // Cấu hình session nếu chưa khởi động
        if (!Zend_Session::isStarted()) {
            $defaultOptions = [
                'name'            => 'louis_session',
                'cookie_lifetime' => isset($options['cookie_lifetime']) ? $options['cookie_lifetime'] : 3600,
                'use_cookies'     => true,
                'cookie_secure'   => true, // Bảo mật nếu dùng HTTPS
                'cookie_httponly' => true, // Ngăn JS truy cập cookie
            ];

            $configOptions = array_merge($defaultOptions, $options);

            Zend_Session::setOptions($configOptions);
            Zend_Session::start();
        }

        // Gắn namespace cho session
        $this->namespace = new Zend_Session_Namespace($namespace);
    }

    public function __get($key)
    {
        return $this->namespace->$key ?? null;
    }

    public function __set($key, $value)
    {
        $this->namespace->$key = $value;
    }

    public function set($key, $value)
    {
        $this->namespace->$key = $value;
    }

    public function get($key)
    {
        return $this->namespace->$key ?? null;
    }

    public function remove($key)
    {
        unset($this->namespace->$key);
        return $this;
    }

    public function clear()
    {
        $this->namespace->unsetAll();
    }
}
