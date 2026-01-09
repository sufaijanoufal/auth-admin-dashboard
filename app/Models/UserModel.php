<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table = 'users';
    protected $primaryKey = 'id';
    protected $allowedFields = ['name', 'email','password','role','created_at'];
  
    public function getuser()
    {
        $user_id=$_SESSION('user_id');
        return $this->where('id',$user_id )
                    ->findAll();
    }
}
