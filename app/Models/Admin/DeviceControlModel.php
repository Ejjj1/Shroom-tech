<?php


namespace App\Models\Admin;
use CodeIgniter\Model;

class DeviceControlModel extends Model
{
    protected $table = 'DeviceControl'; // Your database table
    protected $primaryKey = 'ControlID';
    protected $allowedFields = ['Device', 'Mode', 'State','Updated_at']; // Safe fields for mass assignment
}