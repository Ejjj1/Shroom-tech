<?php


namespace App\Models\Admin;
use CodeIgniter\Model;

class LogModel extends Model
{
    protected $table = 'sensorlogs'; // Your database table
    protected $primaryKey = 'id';
    protected $allowedFields = ['temperature', 'humidity', 'co2']; // Safe fields for mass assignment
}   