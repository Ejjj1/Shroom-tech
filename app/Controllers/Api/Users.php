<?php
namespace App\Controllers\Api;

use App\Controllers\BaseController;
use App\Models\UserModel;

class Users extends BaseController
{
    protected $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
        helper('auth');
    }

    /**
     * Get all users with pagination
     */
    public function index()
    {
        // Check if user is logged in and has permission
        if (!logged_in()) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Unauthorized access'
            ])->setStatusCode(401);
        }

        $page = $this->request->getGet('page') ?? 1;
        $limit = $this->request->getGet('limit') ?? 10;
        $offset = ($page - 1) * $limit;

        try {
            // Get total count
            $totalUsers = $this->userModel->countAllResults();
            $totalPages = ceil($totalUsers / $limit);

            // Get users with pagination
            $users = $this->userModel->select('id, first_name, last_name, email, role, status, created_at')
                                   ->limit($limit, $offset)
                                   ->orderBy('created_at', 'DESC')
                                   ->findAll();

            // Format the response
            $formattedUsers = array_map(function($user) {
                return [
                    'id' => $user['id'],
                    'first_name' => $user['first_name'],
                    'last_name' => $user['last_name'],
                    'email' => $user['email'],
                    'role' => $user['role'],
                    'status' => $user['status'],
                    'created_at' => $user['created_at']
                ];
            }, $users);

            return $this->response->setJSON([
                'success' => true,
                'data' => [
                    'users' => $formattedUsers,
                    'totalPages' => $totalPages,
                    'currentPage' => (int)$page,
                    'totalUsers' => $totalUsers
                ]
            ]);

        } catch (\Exception $e) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to fetch users: ' . $e->getMessage()
            ])->setStatusCode(500);
        }
    }

    /**
     * Get single user by ID
     */
    public function show($id = null)
    {
        if (!logged_in()) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Unauthorized access'
            ])->setStatusCode(401);
        }

        try {
            $user = $this->userModel->select('id, first_name, last_name, email, role, status')
                                  ->find($id);

            if (!$user) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'User not found'
                ])->setStatusCode(404);
            }

            return $this->response->setJSON([
                'success' => true,
                'data' => $user
            ]);

        } catch (\Exception $e) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to fetch user: ' . $e->getMessage()
            ])->setStatusCode(500);
        }
    }

    /**
     * Create new user
     */
    public function create()
    {
        if (!logged_in()) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Unauthorized access'
            ])->setStatusCode(401);
        }

        $data = $this->request->getJSON(true);

        // Validation
        $validation = \Config\Services::validation();
        $validation->setRules([
            'first_name' => 'required|min_length[2]|max_length[50]',
            'last_name' => 'required|min_length[2]|max_length[50]',
            'email' => 'required|valid_email|is_unique[users.email]',
            'password' => 'required|min_length[8]',
            'role' => 'required|in_list[admin,user,viewer]',
            'status' => 'required|in_list[active,inactive]'
        ]);

        if (!$validation->run($data)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validation->getErrors()
            ])->setStatusCode(422);
        }

        try {
            // Hash password
            $data['password_hash'] = password_hash($data['password'], PASSWORD_DEFAULT);
            unset($data['password']);

            // Insert user
            $this->userModel->insert($data);
            $userId = $this->userModel->getInsertID();

            return $this->response->setJSON([
                'success' => true,
                'message' => 'User created successfully',
                'data' => ['id' => $userId]
            ]);

        } catch (\Exception $e) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to create user: ' . $e->getMessage()
            ])->setStatusCode(500);
        }
    }

    /**
     * Update user
     */
    public function update($id = null)
    {
        if (!logged_in()) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Unauthorized access'
            ])->setStatusCode(401);
        }

        $data = $this->request->getJSON(true);

        // Validation rules
        $rules = [
            'first_name' => 'required|min_length[2]|max_length[50]',
            'last_name' => 'required|min_length[2]|max_length[50]',
            'email' => "required|valid_email|is_unique[users.email,id,{$id}]",
            'role' => 'required|in_list[admin,user,viewer]',
            'status' => 'required|in_list[active,inactive]'
        ];

        // Only validate password if provided
        if (!empty($data['password'])) {
            $rules['password'] = 'min_length[8]';
        }

        $validation = \Config\Services::validation();
        $validation->setRules($rules);

        if (!$validation->run($data)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validation->getErrors()
            ])->setStatusCode(422);
        }

        try {
            // Hash password if provided
            if (!empty($data['password'])) {
                $data['password_hash'] = password_hash($data['password'], PASSWORD_DEFAULT);
                unset($data['password']);
            }

            // Update user
            $this->userModel->update($id, $data);

            return $this->response->setJSON([
                'success' => true,
                'message' => 'User updated successfully'
            ]);

        } catch (\Exception $e) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to update user: ' . $e->getMessage()
            ])->setStatusCode(500);
        }
    }

    /**
     * Delete user
     */
    public function delete($id = null)
    {
        if (!logged_in()) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Unauthorized access'
            ])->setStatusCode(401);
        }

        // Prevent user from deleting themselves
        if ($id == user_id()) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Cannot delete your own account'
            ])->setStatusCode(422);
        }

        try {
            $user = $this->userModel->find($id);
            if (!$user) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'User not found'
                ])->setStatusCode(404);
            }

            $this->userModel->delete($id);

            return $this->response->setJSON([
                'success' => true,
                'message' => 'User deleted successfully'
            ]);

        } catch (\Exception $e) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to delete user: ' . $e->getMessage()
            ])->setStatusCode(500);
        }
    }
}