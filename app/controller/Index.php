<?php
namespace app\controller;

use app\BaseController;
use app\service\RedisService;
use think\facade\Cache;

class Index extends BaseController
{
    public function index()
    {
        return '<style type="text/css">*{ padding: 0; margin: 0; } div{ padding: 4px 48px;} a{color:#2E5CD5;cursor: pointer;text-decoration: none} a:hover{text-decoration:underline; } body{ background: #fff; font-family: "Century Gothic","Microsoft yahei"; color: #333;font-size:18px;} h1{ font-size: 100px; font-weight: normal; margin-bottom: 12px; } p{ line-height: 1.6em; font-size: 42px }</style><div style="padding: 24px 48px;"> <h1>:) </h1><p> ThinkPHP V' . \think\facade\App::version() . '<br/><span style="font-size:30px;">16载初心不改 - 你值得信赖的PHP框架</span></p><span style="font-size:25px;">[ V6.0 版本由 <a href="https://www.yisu.com/" target="yisu">亿速云</a> 独家赞助发布 ]</span></div><script type="text/javascript" src="https://e.topthink.com/Public/static/client.js"></script><think id="ee9b1aa918103c4fc">';
    }

    public function hello($name = 'ThinkPHP6')
    {
        return 'hello,' . $name;
    }

    public function testRedis()
    {
        $result = [];
        
        try {
            $redis = RedisService::getInstance();
            
            $testKey = 'test_' . time();
            $testValue = 'Hello Redis - ' . date('Y-m-d H:i:s');
            
            $result['set'] = $redis->set($testKey, $testValue, 3600);
            $result['get'] = $redis->get($testKey);
            $result['has'] = $redis->has($testKey);
            
            $redis->inc('test_counter', 1);
            $result['counter'] = $redis->get('test_counter');
            
            $result['delete'] = $redis->delete($testKey);
            $result['after_delete'] = $redis->has($testKey);
            
            $result['status'] = 'success';
            $result['message'] = 'Redis缓存测试成功！';
            
        } catch (\Exception $e) {
            $result['status'] = 'error';
            $result['message'] = 'Redis缓存测试失败：' . $e->getMessage();
        }
        
        return json($result);
    }
}
