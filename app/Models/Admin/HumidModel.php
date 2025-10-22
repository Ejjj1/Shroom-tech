<?php


namespace App\Models\Admin;
use CodeIgniter\Model;

class HumidModel extends Model
{
    protected $table = 'Humidity'; // Your database table
    protected $primaryKey = 'HumidID';
    protected $allowedFields = ['ReadingValue', 'TimeStamp', 'SensorID']; // Safe fields for mass assignment
}   