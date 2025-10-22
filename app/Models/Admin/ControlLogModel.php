<?php


namespace App\Models\Admin;
use CodeIgniter\Model;

class ControlLogModel extends Model
{
    protected $table = 'ControlLog'; // Your database table
    protected $primaryKey = 'LogID';
    protected $allowedFields = ['ControlID', 'AdminID', 'Action', 'PreviousState', 'NewState', 'PreviousMode','NewMode','Timestamp']; // Safe fields for mass assignment
}   