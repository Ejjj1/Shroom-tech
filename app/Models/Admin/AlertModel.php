<?php


namespace App\Models\Admin;
use CodeIgniter\Model;

class AlertModel extends Model
{
    protected $table = 'Alert'; // Your database table
    protected $primaryKey = 'AlertID';
    protected $allowedFields = ['SensorID', 'AdminID', 'Message', 'Severity', 'TimeStamp']; // Safe fields for mass assignment
}   