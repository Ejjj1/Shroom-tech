<?php


namespace App\Models\Admin;
use CodeIgniter\Model;

class CO2Model extends Model
{
    protected $table = 'CO2'; // Your database table
    protected $primaryKey = 'CO2ID';
    protected $allowedFields = ['ReadingValue', 'TimeStamp', 'SensorID']; // Safe fields for mass assignment
}   