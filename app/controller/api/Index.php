<?php

namespace app\controller\api;

use app\BaseController;
use think\Request;
use app\service\RedisService;

class Index extends BaseController
{
    public function index()
    {
        return $this->success([
            'module' => 'api',
            'controller' => 'Index',
            'action' => 'index'
        ], 'API模块访问成功');
    }

    public function info()
    {
        return $this->success([
            'version' => '1.0.0',
            'name' => 'Test API',
            'description' => '这是一个测试API接口'
        ], 'API信息');
    }
}