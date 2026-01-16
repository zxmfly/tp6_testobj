<?php

namespace app\controller\admin;

use think\Request;
use app\service\RedisService;
use app\BaseController;

class Index extends BaseController
{
    public function index()
    {
        return $this->success([
            'module' => 'admin',
            'controller' => 'Index',
            'action' => 'index'
        ], 'Admin模块访问成功');
    }

    public function dashboard()
    {
        return $this->success([
            'total_users' => 100,
            'total_orders' => 500,
            'total_revenue' => 10000
        ], '仪表盘数据');
    }

}