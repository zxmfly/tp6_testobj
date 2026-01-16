<?php

namespace app\service;

use think\facade\Cache;

class RedisService
{
    protected static $instance = null;
    protected $cache = null;

    protected function __construct()
    {
        $this->cache = Cache::store('redis');
    }

    public static function getInstance()
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    public function set($key, $value, $expire = null)
    {
        return $this->cache->set($key, $value, $expire);
    }

    public function get($key, $default = null)
    {
        return $this->cache->get($key, $default);
    }

    public function delete($key)
    {
        return $this->cache->delete($key);
    }

    public function has($key)
    {
        return $this->cache->has($key);
    }

    public function remember($key, $value, $expire = null)
    {
        return $this->cache->remember($key, $value, $expire);
    }

    public function inc($key, $step = 1)
    {
        return $this->cache->inc($key, $step);
    }

    public function dec($key, $step = 1)
    {
        return $this->cache->dec($key, $step);
    }

    public function clear()
    {
        return $this->cache->clear();
    }

    public function getCache()
    {
        return $this->cache;
    }
}