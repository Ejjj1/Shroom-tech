<?php


namespace App\Models\Admin;
use CodeIgniter\Model;

class LightModel extends Model
{
    protected $table = 'Light'; // Your database table
    protected $primaryKey = 'LightID';
    protected $allowedFields = ['ReadingValue', 'TimeStamp', 'SensorID']; // Safe fields for mass assignment
}   