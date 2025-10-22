<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\Admin\LoginModel;
use CodeIgniter\API\ResponseTrait;
use CodeIgniter\HTTP\RequestInterface;
use Config\Database;
use CodeIgniter\HTTP\IncomingRequest;

class LoginController extends BaseController
{
    use ResponseTrait;
    protected $loginModel;
    protected $postRequest;
    protected $db;

    public function __construct()
    {
        $this->postRequest = service('request');
        $this->db = Database::connect();
        $this->loginModel = new LoginModel();
    }

    public function RegisterUser()
    {
        
        header('Content-Type: application/json');
        header('Access-Control-Allow-Origin: *'); 

        try {
            $json = file_get_contents('php://input');
            $postData = json_decode($json);

            if (!$postData || json_last_error() !== JSON_ERROR_NONE) {
                http_response_code(400);
                echo json_encode([
                    'status'  => 'error',
                    'message' => 'Invalid JSON data',
                    'title'   => 400
                ]);
                exit;
            }

            $rules = [
                'First_Name' => 'required|min_length[2]|max_length[100]',
                'Last_Name'  => 'required|min_length[2]|max_length[100]',
                'Email'      => 'required|valid_email',
                'Password'   => 'required|min_length[8]',
                'Role'       => 'required|in_list[admin,user,viewer]'
            ];

            if (!$this->validate($rules)) {
                http_response_code(422);
                echo json_encode([
                    'status'  => 'error',
                    'message' => $this->validator->getErrors(),
                    'title'   => 422
                ]);
                exit;
            }

            if ($this->loginModel->where('Email', $postData->Email)->first()) {
                http_response_code(400);
                echo json_encode([
                    'status'  => 'warning',
                    'message' => 'Email already registered',
                    'title'   => 400
                ]);
                exit;
            }

            $this->loginModel->save([
                'First_Name' => $postData->First_Name,
                'Middle_Name' => $postData->Middle_Name ?? null,
                'Last_Name'  => $postData->Last_Name,
                'Email'      => $postData->Email,
                'Password'   => password_hash($postData->Password, PASSWORD_DEFAULT),
                'Role'       => $postData->Role,
                'Status'     => 'active',
                'Created_Date_Time' => date('Y-m-d H:i:s')
            ]);

            http_response_code(201);
            echo json_encode([
                'status'  => 'success',
                'message' => 'User registered successfully',
                'title'   => 201
            ]);
            exit;

        } catch (\Throwable $e) {
            http_response_code(500);
            echo json_encode([
                'status'  => 'error',
                'message' => 'An unexpected error occurred: ' . $e->getMessage(),
                'title'   => 500
            ]);
            exit;
        }
    }

    public function LoginUser()
    {

        header('Content-Type: application/json');
        
        try {
            $json = file_get_contents('php://input');
            $postData = json_decode($json);

            if (!$postData || json_last_error() !== JSON_ERROR_NONE) {
                http_response_code(400);
                echo json_encode([
                    'status' => 'error',
                    'message' => 'Invalid request data',
                    'title' => 400
                ]);
                exit;
            }

            $rules = [
                'Email' => 'required|valid_email',
                'Password' => 'required|min_length[8]'
            ];

            if (!$this->validate($rules)) {
                http_response_code(422);
                echo json_encode([
                    'status' => 'error',
                    'message' => $this->validator->getErrors(),
                    'title' => 422
                ]);
                exit;
            }

            $user = $this->loginModel->where('Email', $postData->Email)->first();

            if (!$user || !password_verify($postData->Password, $user['Password'])) {
                http_response_code(401);
                echo json_encode([
                    'status' => 'error',
                    'message' => 'Invalid mail or password',
                    'title' => 401
                ]);
                exit;
            }

            $session = session();
            $session->set([
                'AdminID' => $user['AdminID'],
                'First_Name' => $user['First_Name'],
                'Role' => $user['Role'], // Add this line
                'isLoggedIn' => true,
            ]);

            echo json_encode([
                'status' => 'success',
                'message' => 'Login successful',
                'user' => $user
            ]);
            exit;

        } catch (\Throwable $e) {
            http_response_code(500);
            echo json_encode([
                'status' => 'error',
                'message' => 'An unexpected error occurred: ' . $e->getMessage(),
                'title' => 500
            ]);
            exit;
    }
}


    public function LogoutUser()
    {
        $session = session();
        $session->destroy();

        return redirect()->to('/login');
    }
}
