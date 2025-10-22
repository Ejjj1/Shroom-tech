<?php


namespace App\Models\Admin;
use CodeIgniter\Model;

class TempModel extends Model
{
    protected $table = 'Temperature'; // Your database table
    protected $primaryKey = 'TempID';
    protected $allowedFields = ['ReadingValue', 'TimeStamp', 'SensorID']; // Safe fields for mass assignment
}   