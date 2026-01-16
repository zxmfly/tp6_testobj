<?php

namespace app\model;

use think\Model;

class Role extends Model
{
    protected $name = 'roles';
    protected $table = 't_roles';
    
    protected $pk = 'id';
    
    protected $autoWriteTimestamp = true;
    
    protected $createTime = 'create_time';
    protected $updateTime = 'update_time';
    
    protected $type = [
        'status' => 'integer',
    ];
    
    public function permissions()
    {
        return $this->belongsToMany(Permission::class, 'role_permissions', 'permission_id', 'role_id');
    }
    
    public function users()
    {
        return $this->belongsToMany(User::class, 'user_roles', 'user_id', 'role_id');
    }
    
    public function children()
    {
        return $this->hasMany(self::class, 'pid', 'id')->order('id', 'asc');
    }
    
    public function parent()
    {
        return $this->belongsTo(self::class, 'pid', 'id');
    }
    
    public function getAllPermissions()
    {
        $permissions = $this->permissions()->select();
        
        $parent = $this->parent;
        if ($parent) {
            $parentPermissions = $parent->getAllPermissions();
            foreach ($parentPermissions as $parentPermission) {
                $exists = false;
                foreach ($permissions as $permission) {
                    if ($permission->id == $parentPermission->id) {
                        $exists = true;
                        break;
                    }
                }
                if (!$exists) {
                    $permissions[] = $parentPermission;
                }
            }
        }
        
        return $permissions;
    }
}
