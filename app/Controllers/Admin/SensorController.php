<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\Admin\TempModel;
use App\Models\Admin\HumidModel;
use App\Models\Admin\CO2Model;
use App\Models\Admin\AlertModel;
use App\Models\Admin\LightModel;
use App\Models\Admin\ControlLogModel;
use App\Models\Admin\DeviceControlModel;
use CodeIgniter\API\ResponseTrait;
use Config\Database;

class SensorController extends BaseController
{
    use ResponseTrait;
    protected $db;

    public function __construct()
    {
        $this->db = Database::connect();
        $this->deviceModel = new DeviceControlModel();
    }

    // =========================
    // SENSOR DATA (LATEST + STORE)
    // =========================
    public function TempData()
    {
        $tempModel = new TempModel();
        $temperature = $tempModel->orderBy('TimeStamp', 'DESC')->first();

        return $this->response->setJSON([
            'value'     => $temperature['ReadingValue'] ?? null,
            'timestamp' => $temperature['TimeStamp'] ?? null
        ]);
    }

    public function HumidData()
    {
        $humidityModel = new HumidModel();
        $humidity = $humidityModel->orderBy('TimeStamp', 'DESC')->first();

        return $this->response->setJSON([
            'value'     => $humidity['ReadingValue'] ?? null,
            'timestamp' => $humidity['TimeStamp'] ?? null
        ]);
    }

    public function CO2Data()
    {
        $co2Model = new CO2Model();
        $co2 = $co2Model->orderBy('TimeStamp', 'DESC')->first();

        return $this->response->setJSON([
            'value'     => $co2['ReadingValue'] ?? null,
            'timestamp' => $co2['TimeStamp'] ?? null
        ]);
    }

    public function LightData()
    {
        $lightModel = new LightModel();
        $light = $lightModel->orderBy('TimeStamp', 'DESC')->first();

        return $this->response->setJSON([
            'value'     => $light['ReadingValue'] ?? null,
            'timestamp' => $light['TimeStamp'] ?? null
        ]);
    }

    public function storeData()
    {
        $request = $this->request->getJSON(true);
        if (!$request) {
            return $this->fail('No data received', 400);
        }

        $tempModel  = new TempModel();
        $humidModel = new HumidModel();
        $co2Model   = new CO2Model();
        $lightModel = new LightModel();

        // Insert temperature with consistency check
        if (isset($request['temperature'])) {
            if ($this->checkConsistency('Temperature', $request['temperature'], 1)) {
                $tempModel->insert([
                    'ReadingValue' => $request['temperature'],
                    'SensorID'     => 1
                ]);
                $this->checkThresholds(1, 'Temperature', $request['temperature']);
            } else {
                // Log that temperature reading was rejected due to sudden change
                error_log("Temperature reading rejected: sudden change detected - " . $request['temperature'] . "°C");
            }
        }

        // Insert humidity with consistency check
        if (isset($request['humidity'])) {
            if ($this->checkConsistency('Humidity', $request['humidity'], 2)) {
                $humidModel->insert([
                    'ReadingValue' => $request['humidity'],
                    'SensorID'     => 2
                ]);
                $this->checkThresholds(2, 'Humidity', $request['humidity']);
            } else {
                error_log("Humidity reading rejected: sudden change detected - " . $request['humidity'] . "%");
            }
        }

        // Insert CO2 with consistency check
        if (isset($request['co2'])) {
            if ($this->checkConsistency('CO2', $request['co2'], 3)) {
                $co2Model->insert([
                    'ReadingValue' => $request['co2'],
                    'SensorID'     => 3
                ]);
                $this->checkThresholds(3, 'CO2', $request['co2']);
            } else {
                error_log("CO2 reading rejected: sudden change detected - " . $request['co2'] . " ppm");
            }
        }

        // Insert light with consistency check
        if (isset($request['light'])) {
            if ($this->checkConsistency('Light', $request['light'], 4)) {
                $lightModel->insert([
                    'ReadingValue' => $request['light'],
                    'SensorID'     => 4
                ]);
                $this->checkThresholds(4, 'Light', $request['light']);
            } else {
                error_log("Light reading rejected: sudden change detected - " . $request['light'] . " lux");
            }
        }

        return $this->respond(['status' => 'success', 'data' => $request], 200);
    }

    private function logAlert($sensorId, $sensorName, $message, $severity = 'Warning')
    {
        $this->db->table('Alert')->insert([
            'SensorID' => $sensorId,
            'AdminID'  => null,
            'Message'  => $message,
            'Severity' => $severity,
            'TimeStamp'=> date("Y-m-d H:i:s")
        ]);
    }

    // =========================
    // CONSISTENCY / SUDDEN CHANGE CHECK
    // =========================
    private function checkConsistency($sensorType, $currentValue, $sensorId)
    {
        $rateLimits = [
            'Temperature' => 5.0,    // °C per second
            'Humidity'    => 10.0,   // % per second  
            'CO2'         => 200.0,  // ppm per second
            'Light'       => 300.0   // lux per second
        ];

        // Get the last reading for this sensor
        $model = null;
        switch ($sensorType) {
            case 'Temperature':
                $model = new TempModel();
                break;
            case 'Humidity':
                $model = new HumidModel();
                break;
            case 'CO2':
                $model = new CO2Model();
                break;
            case 'Light':
                $model = new LightModel();
                break;
            default:
                return true; // No check for unknown sensors
        }

        $lastReading = $model->orderBy('TimeStamp', 'DESC')->first();
        
        if (!$lastReading) {
            return true; // First reading, no previous data to compare
        }

        $lastValue = $lastReading['ReadingValue'];
        $lastTimestamp = strtotime($lastReading['TimeStamp']);
        $currentTimestamp = time();
        
        $timeDiff = $currentTimestamp - $lastTimestamp;
        
        // Avoid division by zero and handle same-second readings
        if ($timeDiff <= 0) {
            $timeDiff = 1; // Assume 1 second minimum
        }

        $valueDiff = abs($currentValue - $lastValue);
        $rateOfChange = $valueDiff / $timeDiff;

        // Check if rate of change exceeds the limit
        if ($rateOfChange > $rateLimits[$sensorType]) {
            $this->logAlert(
                $sensorId, 
                $sensorType, 
                "Sudden change detected: {$valueDiff} in {$timeDiff} seconds (rate: " . round($rateOfChange, 2) . "/sec)",
                'Warning'
            );
            return false;
        }

        return true;
    }

    // =========================
    // THRESHOLD CHECK (HELPER) - UPDATED WITH LIGHT
    // =========================
    private function checkThresholds($sensorId, $sensorName, $value)
    {
        $severity = null;
        $message  = null;

        switch ($sensorName) {
            case 'Temperature':
                if ($value < 20 || $value > 28) {
                    $severity = ($value < 18 || $value > 32) ? 'Critical' : 'Warning';
                    $message = "Temperature out of range: {$value}°C";
                }
                break;

            case 'Humidity':
                    if ($value < 79.9) {
                        $severity = ($value < 65) ? 'Critical' : 'Warning';
                        $message = "Humidity too low: {$value}%";
                    }
                break;

            case 'CO2':
                    if ($value > 800) {
                        $severity = ($value > 1000) ? 'Critical' : 'Warning';
                        $message = "CO₂ level too high: {$value} ppm";
                    }
                    break;
        }

        if ($severity) {
            $this->db->table('Alert')->insert([
                'SensorID' => $sensorId,
                'AdminID'  => null,
                'Message'  => $message,
                'Severity' => $severity,
                'TimeStamp'=> date("Y-m-d H:i:s")
            ]);
        }
    }

    // =========================
    // ALERTS
    // =========================
    public function GetAlerts()
    {
        $alertModel = new AlertModel();
        $alerts = $alertModel->orderBy('TimeStamp', 'DESC')->findAll(20);

        $formattedAlerts = array_map(function($alert) {
            return [
                'AlertID'   => $alert['AlertID'],
                'SensorID'  => $alert['SensorID'],
                'Message'   => $alert['Message'],
                'Severity'  => $alert['Severity'],
                'TimeStamp' => $alert['TimeStamp'] ?? null
            ];
        }, $alerts);

        return $this->response->setJSON($formattedAlerts);
    }

    // =========================
    // HISTORY (Last 20 Records) - UPDATED WITH LIGHT
    // =========================
    public function History()
    {
        $limit = 20;

        $temps  = $this->db->table('Temperature')->orderBy('TimeStamp', 'DESC')->limit($limit)->get()->getResultArray();
        $humids = $this->db->table('Humidity')->orderBy('TimeStamp', 'DESC')->limit($limit)->get()->getResultArray();
        $co2s   = $this->db->table('CO2')->orderBy('TimeStamp', 'DESC')->limit($limit)->get()->getResultArray();
        $lights = $this->db->table('Light')->orderBy('TimeStamp', 'DESC')->limit($limit)->get()->getResultArray();

        // Merge by index
        $minCount = min(count($temps), count($humids), count($co2s), count($lights));
        $history = [];

        for ($i = 0; $i < $minCount; $i++) {
            $history[] = [
                'timestamp'   => $temps[$i]['TimeStamp'],
                'temperature' => isset($temps[$i]['ReadingValue']) ? (float) $temps[$i]['ReadingValue'] : null,
                'humidity'    => isset($humids[$i]['ReadingValue']) ? (float) $humids[$i]['ReadingValue'] : null,
                'co2'         => isset($co2s[$i]['ReadingValue']) ? (float) $co2s[$i]['ReadingValue'] : null,
                'light'       => isset($lights[$i]['ReadingValue']) ? (float) $lights[$i]['ReadingValue'] : null,
            ];
        }

        return $this->response->setJSON($history);
    }

    // =========================
    // HISTORY RANGE - IMPROVED VERSION
    // =========================
    public function historyRange()
    {
        $start = $this->request->getGet('start');
        $end = $this->request->getGet('end');

        // Validate dates
        if (!$start || !$end) {
            return $this->response->setStatusCode(400)->setJSON(['error' => 'Start and end dates are required']);
        }

        // Log the request for debugging
        log_message('debug', "History range requested: {$start} to {$end}");

        $db = \Config\Database::connect();

        try {
            // Query each sensor within the date range with proper error handling
            $temps = $db->query("
                SELECT TimeStamp, ReadingValue
                FROM Temperature
                WHERE TimeStamp BETWEEN ? AND ?
                ORDER BY TimeStamp ASC
            ", [$start, $end])->getResultArray();

            $humids = $db->query("
                SELECT TimeStamp, ReadingValue
                FROM Humidity
                WHERE TimeStamp BETWEEN ? AND ?
                ORDER BY TimeStamp ASC
            ", [$start, $end])->getResultArray();

            $co2s = $db->query("
                SELECT TimeStamp, ReadingValue
                FROM CO2
                WHERE TimeStamp BETWEEN ? AND ?
                ORDER BY TimeStamp ASC
            ", [$start, $end])->getResultArray();

            $lights = $db->query("
                SELECT TimeStamp, ReadingValue
                FROM Light
                WHERE TimeStamp BETWEEN ? AND ?
                ORDER BY TimeStamp ASC
            ", [$start, $end])->getResultArray();

            // Log counts for debugging
            log_message('debug', "Query results - Temp: " . count($temps) . ", Humid: " . count($humids) . ", CO2: " . count($co2s) . ", Light: " . count($lights));

            // Merge by timestamp with proper formatting
            $data = [];

            // Process temperature data
            foreach ($temps as $t) {
                $timestamp = $t['TimeStamp'];
                $formattedTime = date('Y-m-d H:i', strtotime($timestamp));
                
                if (!isset($data[$formattedTime])) {
                    $data[$formattedTime] = [
                        'timestamp' => $formattedTime,
                        'temperature' => null,
                        'humidity' => null,
                        'co2' => null,
                        'light' => null
                    ];
                }
                
                $data[$formattedTime]['temperature'] = (float) $t['ReadingValue'];
            }

            // Process humidity data
            foreach ($humids as $h) {
                $timestamp = $h['TimeStamp'];
                $formattedTime = date('Y-m-d H:i', strtotime($timestamp));
                
                if (!isset($data[$formattedTime])) {
                    $data[$formattedTime] = [
                        'timestamp' => $formattedTime,
                        'temperature' => null,
                        'humidity' => null,
                        'co2' => null,
                        'light' => null
                    ];
                }
                
                $data[$formattedTime]['humidity'] = (float) $h['ReadingValue'];
            }

            // Process CO2 data
            foreach ($co2s as $c) {
                $timestamp = $c['TimeStamp'];
                $formattedTime = date('Y-m-d H:i', strtotime($timestamp));
                
                if (!isset($data[$formattedTime])) {
                    $data[$formattedTime] = [
                        'timestamp' => $formattedTime,
                        'temperature' => null,
                        'humidity' => null,
                        'co2' => null,
                        'light' => null
                    ];
                }
                
                $data[$formattedTime]['co2'] = (float) $c['ReadingValue'];
            }

            // Process light data
            foreach ($lights as $l) {
                $timestamp = $l['TimeStamp'];
                $formattedTime = date('Y-m-d H:i', strtotime($timestamp));
                
                if (!isset($data[$formattedTime])) {
                    $data[$formattedTime] = [
                        'timestamp' => $formattedTime,
                        'temperature' => null,
                        'humidity' => null,
                        'co2' => null,
                        'light' => null
                    ];
                }
                
                $data[$formattedTime]['light'] = (float) $l['ReadingValue'];
            }

            // Sort by timestamp
            ksort($data);

            $result = array_values($data);
            
            // Log final result count
            log_message('debug', "Final merged data count: " . count($result));

            return $this->response->setJSON($result);

        } catch (\Exception $e) {
            log_message('error', 'History range error: ' . $e->getMessage());
            return $this->response->setStatusCode(500)->setJSON(['error' => 'Database query failed: ' . $e->getMessage()]);
        }
    }

    // =========================
    // HISTORY (Last 24 Hours) - IMPROVED VERSION
    // =========================
    public function history24h()
    {
        $db = \Config\Database::connect();

        try {
            // Query each sensor for last 24 hours
            $temps = $db->query("
                SELECT TimeStamp, ReadingValue
                FROM Temperature
                WHERE TimeStamp >= DATE_SUB(NOW(), INTERVAL 1 DAY)
                ORDER BY TimeStamp ASC
            ")->getResultArray();

            $humids = $db->query("
                SELECT TimeStamp, ReadingValue
                FROM Humidity
                WHERE TimeStamp >= DATE_SUB(NOW(), INTERVAL 1 DAY)
                ORDER BY TimeStamp ASC
            ")->getResultArray();

            $co2s = $db->query("
                SELECT TimeStamp, ReadingValue
                FROM CO2
                WHERE TimeStamp >= DATE_SUB(NOW(), INTERVAL 1 DAY)
                ORDER BY TimeStamp ASC
            ")->getResultArray();

            $lights = $db->query("
                SELECT TimeStamp, ReadingValue
                FROM Light
                WHERE TimeStamp >= DATE_SUB(NOW(), INTERVAL 1 DAY)
                ORDER BY TimeStamp ASC
            ")->getResultArray();

            // Log counts for debugging
            log_message('debug', "24h Query results - Temp: " . count($temps) . ", Humid: " . count($humids) . ", CO2: " . count($co2s) . ", Light: " . count($lights));

            // Merge by timestamp with proper formatting
            $data = [];

            // Process temperature data
            foreach ($temps as $t) {
                $timestamp = $t['TimeStamp'];
                $formattedTime = date('Y-m-d H:i', strtotime($timestamp));
                
                if (!isset($data[$formattedTime])) {
                    $data[$formattedTime] = [
                        'timestamp' => $formattedTime,
                        'temperature' => null,
                        'humidity' => null,
                        'co2' => null,
                        'light' => null
                    ];
                }
                
                $data[$formattedTime]['temperature'] = (float) $t['ReadingValue'];
            }

            // Process humidity data
            foreach ($humids as $h) {
                $timestamp = $h['TimeStamp'];
                $formattedTime = date('Y-m-d H:i', strtotime($timestamp));
                
                if (!isset($data[$formattedTime])) {
                    $data[$formattedTime] = [
                        'timestamp' => $formattedTime,
                        'temperature' => null,
                        'humidity' => null,
                        'co2' => null,
                        'light' => null
                    ];
                }
                
                $data[$formattedTime]['humidity'] = (float) $h['ReadingValue'];
            }

            // Process CO2 data
            foreach ($co2s as $c) {
                $timestamp = $c['TimeStamp'];
                $formattedTime = date('Y-m-d H:i', strtotime($timestamp));
                
                if (!isset($data[$formattedTime])) {
                    $data[$formattedTime] = [
                        'timestamp' => $formattedTime,
                        'temperature' => null,
                        'humidity' => null,
                        'co2' => null,
                        'light' => null
                    ];
                }
                
                $data[$formattedTime]['co2'] = (float) $c['ReadingValue'];
            }

            // Process light data
            foreach ($lights as $l) {
                $timestamp = $l['TimeStamp'];
                $formattedTime = date('Y-m-d H:i', strtotime($timestamp));
                
                if (!isset($data[$formattedTime])) {
                    $data[$formattedTime] = [
                        'timestamp' => $formattedTime,
                        'temperature' => null,
                        'humidity' => null,
                        'co2' => null,
                        'light' => null
                    ];
                }
                
                $data[$formattedTime]['light'] = (float) $l['ReadingValue'];
            }

            // Sort by timestamp
            ksort($data);

            $result = array_values($data);
            
            // Log final result count
            log_message('debug', "24h Final merged data count: " . count($result));

            return $this->response->setJSON($result);

        } catch (\Exception $e) {
            log_message('error', '24h history error: ' . $e->getMessage());
            return $this->response->setStatusCode(500)->setJSON(['error' => 'Database query failed: ' . $e->getMessage()]);
        }
    }


    // =========================
    // SYSTEM STATUS
    // =========================
    public function SystemStatus()
    {
        $windowHours = 24;
        $now   = time();
        $since = date("Y-m-d H:i:s", $now - ($windowHours * 3600));

        // Last reading (check online/offline)
        $latest = $this->db->table('Temperature')
            ->select('TimeStamp')
            ->orderBy('TimeStamp', 'DESC')
            ->limit(1)
            ->get()
            ->getRowArray();

        $status = "Offline";
        $lastSync = null;

        if ($latest) {
            $lastSync = $latest['TimeStamp'];
            $lastTime = strtotime($latest['TimeStamp']);
            if (($now - $lastTime) < 5) {
                $status = "Online";
            }
        }

        // Count readings in last 24h
        $totalExpected = $windowHours * 60 * 60 / 5; // assuming 1 reading every 5s
        $readingsCount = $this->db->table('Temperature')
            ->where('TimeStamp >=', $since)
            ->countAllResults();

        $uptime = 0;
        if ($totalExpected > 0) {
            $uptime = round(($readingsCount / $totalExpected) * 100, 1);
            if ($uptime > 100) $uptime = 100;
        }

        return $this->response->setJSON([
            'status'   => $status,
            'lastSync' => $lastSync,
            'uptime'   => $uptime
        ]);
    }

           // =========================
    // DEVICE CONTROL ENDPOINTS
    // =========================
    public function getDevice($device)
    {
        $deviceData = $this->deviceModel
            ->where('Device', $device)
            ->first();

        if ($deviceData) {
            return $this->respond([
                'status' => 'success',
                'device' => $deviceData['Device'],
                'mode'   => $deviceData['Mode'],
                'state'  => $deviceData['State']
            ]);
        }

        return $this->failNotFound('Device not found');
    }

    public function getMode()
    {
        $devices = $this->deviceModel->findAll();
        return $this->respond($devices);
    }

    public function setAuto($device)
    {
        if (!$device) {
            return $this->fail('Device is required');
        }

        $this->deviceModel->where('Device', $device)
            ->set(['Mode' => 'AUTO'])
            ->update();

        $row = $this->deviceModel->where('Device', $device)->first();

        return $this->respond([
            'status' => 'success',
            'device' => $device,
            'mode'   => 'AUTO',
            'state'  => $row['State'] ?? 'OFF'
        ]);
    }

    public function manualOn($device)
    {
        if (!$device) {
            return $this->fail('Device is required');
        }

        $this->deviceModel->where('Device', $device)
            ->set(['Mode' => 'MANUAL', 'State' => 'ON'])
            ->update();

        return $this->respond([
            'status' => 'success',
            'device' => $device,
            'mode'   => 'MANUAL',
            'state'  => 'ON'
        ]);
    }

    public function manualOff($device)
    {
        if (!$device) {
            return $this->fail('Device is required');
        }

        $this->deviceModel->where('Device', $device)
            ->set(['Mode' => 'MANUAL', 'State' => 'OFF'])
            ->update();

        return $this->respond([
            'status' => 'success',
            'device' => $device,
            'mode'   => 'MANUAL',
            'state'  => 'OFF'
        ]);
    }

    public function update($device = null)
    {
        if (!$device) {
            return $this->fail('Device is required');
        }

        $data = $this->request->getJSON(true);

        if (!isset($data['mode']) || !isset($data['state'])) {
            return $this->fail('Mode and State are required');
        }

        $this->deviceModel->where('Device', $device)
            ->set([
                'Mode'  => strtoupper($data['mode']),
                'State' => strtoupper($data['state'])
            ])
            ->update();

        return $this->respond([
            'status' => 'success',
            'device' => $device,
            'mode'   => strtoupper($data['mode']),
            'state'  => strtoupper($data['state'])
        ]);
    }
}