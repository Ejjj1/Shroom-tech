<?php

namespace App\Models\Admin;

use CodeIgniter\Model;

class LoginModel extends Model
{
    protected $table = 'Admin';
    protected $primaryKey = 'AdminID';
    protected $allowedFields = ['First_Name', 'Middle_Name', 'Last_Name', 'Email', 'Password', 'Role', 'Status', 'Created_Date_Time', 'Updated_Date_Time'];
    protected $useTimestamps = false;
    
    protected $validationRules = [
        'First_Name' => 'required|min_length[2]|max_length[100]',
        'Last_Name'  => 'required|min_length[2]|max_length[100]',
        'Email'      => 'required|valid_email|is_unique[Admin.Email]',
        'Password'   => 'required|min_length[8]',
        'Role'       => 'required|in_list[admin,user,viewer]'
    ];
    
    protected $validationMessages = [
        'Email' => [
            'is_unique' => 'This email is already registered.'
        ]
    ];
}