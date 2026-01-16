<?php

namespace app\model;

use think\Model;

class Permission extends Model
{
    protected $name = 'permissions';
    protected $table = 't_permissions';
    
    protected $pk = 'id';
    
    protected $autoWriteTimestamp = true;
    
    protected $createTime = 'create_time';
    protected $updateTime = 'update_time';
    
    protected $type = [
        'status' => 'integer',
        'data_columns' => 'json',
    ];
    
    public function roles()
    {
        return $this->belongsToMany(Role::class, 'role_permissions', 'role_id', 'permission_id');
    }
    
    public function menu()
    {
        return $this->belongsTo(Menu::class, 'menu_id', 'id');
    }
}
