<?php

class Louis_Session
{

    protected $namespace;

    public function __construct($namespace, array $options = [])
    {
        if (!Zend_Session::isStarted()) {
            $lifetime = defined('SESSION_LIFETIME') ? (int) SESSION_LIFETIME : 86400;
            $isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
                || (isset($_SERVER['SERVER_PORT']) && (int) $_SERVER['SERVER_PORT'] === 443);

            $defaultOptions = array(
                'name'              => 'louis_session',
                'cookie_lifetime'   => isset($options['cookie_lifetime']) ? $options['cookie_lifetime'] : $lifetime,
                'gc_maxlifetime'    => isset($options['gc_maxlifetime']) ? $options['gc_maxlifetime'] : $lifetime,
                'use_cookies'       => true,
                'cookie_secure'     => $isHttps,
                'cookie_httponly'   => true,
            );

            Zend_Session::setOptions(array_merge($defaultOptions, $options));
            Zend_Session::start();
        }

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
