<?php

namespace app\controller\admin;

use app\BaseController;
use think\Request;
use app\model\Menu;

class MenuController extends BaseController
{
    public function index(Request $request)
    {
        $pid = $request->param('pid', 0);
        $keyword = $request->param('keyword', '');
        
        $query = Menu::order('id', 'asc');
        
        if (!empty($keyword)) {
            $query->whereLike('title', '%' . $keyword . '%');
        }
        
        $list = $query->select();
        
        $tree = $this->buildTree($list->toArray());
        
        if ($pid > 0) {
            $tree = $this->filterTree($tree, $pid);
        }

        return $this->success($tree);
    }
    
    public function add(Request $request)
    {
        $pid = $request->param('pid', 0);
        $title = $request->param('title', '');
        $route = $request->param('route', '');
        
        if (empty($title)) {
            return $this->error('菜单名称不能为空');
        }

        $menu = Menu::where('title',  $title)->find();
        if ($menu) {
            return $this->error('菜单名称已存在');
        }
        
        if ($pid > 0) {
            $parent = Menu::find($pid);
            if (!$parent) {
                return $this->error('父级菜单不存在');
            }
        }
        
        $menu = new Menu();
        $menu->pid = $pid;
        $menu->title = $title;
        $menu->route = $route;
        
        $result = $menu->save();
        
        if ($result) {
            return $this->success();
        } else {
            return $this->error('添加失败', 500);
        }
    }
    
    public function edit(Request $request)
    {
        $id = $request->param('id', 0);
        $pid = $request->param('pid', 0);
        $title = $request->param('title', '');
        $route = $request->param('route', '');
        
        if (empty($id)) {
            return $this->error('菜单ID不能为空');
        }
        
        if (empty($title)) {
            return $this->error('菜单名称不能为空');
        }
        
        $menu = Menu::find($id);
        if (!$menu) {
            return $this->error('菜单不存在', 404);
        }
        
        if ($pid == $id) {
            return $this->error('不能将菜单设置为自己的子菜单');
        }
        
        if ($pid > 0) {
            $parent = Menu::find($pid);
            if (!$parent) {
                return $this->error('父级菜单不存在');
            }
            
            $hasChild = $this->hasChild($id, $pid);
            if ($hasChild) {
                return $this->error('不能将菜单设置为自己的子菜单的子菜单');
            }
        }
        
        $menu->pid = $pid;
        $menu->title = $title;
        $menu->route = $route;
        
        $result = $menu->save();
        
        if ($result) {
            return $this->success();
        } else {
            return $this->error('编辑失败', 500);
        }
    }
    
    public function delete(Request $request)
    {
        $id = $request->param('id', 0);
        
        if (empty($id)) {
            return $this->error('菜单ID不能为空');
        }
        
        $menu = Menu::find($id);
        if (!$menu) {
            return $this->error('菜单不存在');
        }
        
        $hasChildren = Menu::where('pid', $id)->count();
        if ($hasChildren > 0) {
            return $this->error('该菜单下有子菜单，无法删除');
        }
        
        $result = $menu->delete();
        
        if ($result) {
            return $this->success();
        } else {
            return $this->error('删除失败', 500);
        }
    }
    
    private function buildTree($list, $pid = 0)
    {
        $tree = [];
        foreach ($list as $item) {
            if ($item['pid'] == $pid) {
                $children = $this->buildTree($list, $item['id']);
                if (!empty($children)) {
                    $item['children'] = $children;
                }
                $tree[] = $item;
            }
        }
        return $tree;
    }
    
    private function hasChild($id, $pid)
    {
        $menu = Menu::find($pid);
        if (!$menu) {
            return false;
        }
        
        if ($menu->pid == $id) {
            return true;
        }
        
        if ($menu->pid > 0) {
            return $this->hasChild($id, $menu->pid);
        }
        
        return false;
    }
    
    private function filterTree($tree, $pid)
    {
        foreach ($tree as $item) {
            if ($item['id'] == $pid) {
                return $item['children'] ?? [];
            }
            if (isset($item['children'])) {
                $result = $this->filterTree($item['children'], $pid);
                if ($result !== null) {
                    return $result;
                }
            }
        }
        return [];
    }
}