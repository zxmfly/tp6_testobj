<?php

namespace app\model;

use think\Model;

class Menu extends Model
{
    protected $name = 'menus';
    protected $table = 't_menus';
    
    protected $pk = 'id';
    
    protected $autoWriteTimestamp = true;
    
    protected $createTime = 'create_time';
    protected $updateTime = 'update_time';
    
    protected $json = [];
    
    protected $jsonAssoc = true;
    
    public function children()
    {
        return $this->hasMany(self::class, 'pid', 'id')->order('id', 'asc');
    }
    
    public function parent()
    {
        return $this->belongsTo(self::class, 'pid', 'id');
    }
}