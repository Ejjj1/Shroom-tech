<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use CodeIgniter\API\ResponseTrait;

class UserManagement extends BaseController
{
    use ResponseTrait;

    protected $db;

    public function __construct()
    {
        $this->db = \Config\Database::connect();
        helper(['form', 'url']);
    }

    // Check if current user is admin
    private function isAdmin()
    {
        $session = session();
        return $session->get('Role') === 'admin' || $session->get('role') === 'admin';
    }

    // Get all users with pagination
    public function getUsers()
    {
        try {
            log_message('debug', 'UserManagement::getUsers called');
            
            if (!$this->isAdmin()) {
                log_message('warning', 'Non-admin user attempted to access user management');
                return $this->respond([
                    'success' => false,
                    'message' => 'Access denied. Admin role required.'
                ], 403);
            }

            $page = $this->request->getGet('page') ?? 1;
            $limit = $this->request->getGet('limit') ?? 10;
            $offset = ($page - 1) * $limit;

            $builder = $this->db->table('Admin');
            
            // Get total count
            $total = $builder->countAllResults(false);
            
            // Get paginated users
            $users = $builder->select('AdminID as id, First_Name as first_name, Middle_Name as middle_name, Last_Name as last_name, Email as email, Role as role, Status as status, Created_Date_Time as created_at')
                            ->limit($limit, $offset)
                            ->orderBy('Created_Date_Time', 'DESC')
                            ->get()
                            ->getResultArray();

            $totalPages = ceil($total / $limit);

            log_message('debug', 'Found ' . count($users) . ' users');

            return $this->respond([
                'success' => true,
                'data' => [
                    'users' => $users,
                    'total' => $total,
                    'totalPages' => $totalPages,
                    'currentPage' => (int)$page
                ]
            ]);
        } catch (\Exception $e) {
            log_message('error', 'UserManagement getUsers error: ' . $e->getMessage());
            return $this->respond([
                'success' => false,
                'message' => 'Server error occurred: ' . $e->getMessage()
            ], 500);
        }
    }

    // Get single user
    public function getUser($id = null)
    {
        try {
            if (!$this->isAdmin()) {
                return $this->respond([
                    'success' => false,
                    'message' => 'Access denied. Admin role required.'
                ], 403);
            }

            $builder = $this->db->table('Admin');
            $user = $builder->select('AdminID as id, First_Name as first_name, Middle_Name as middle_name, Last_Name as last_name, Email as email, Role as role, Status as status')
                           ->where('AdminID', $id)
                           ->get()
                           ->getRowArray();

            if (!$user) {
                return $this->respond([
                    'success' => false,
                    'message' => 'User not found'
                ], 404);
            }

            return $this->respond([
                'success' => true,
                'data' => $user
            ]);
        } catch (\Exception $e) {
            log_message('error', 'UserManagement getUser error: ' . $e->getMessage());
            return $this->respond([
                'success' => false,
                'message' => 'Server error occurred'
            ], 500);
        }
    }

    // Create new user
    public function createUser()
    {
        try {
            if (!$this->isAdmin()) {
                return $this->respond([
                    'success' => false,
                    'message' => 'Access denied. Admin role required.'
                ], 403);
            }

            // Get JSON input
            $json = $this->request->getJSON();
            $data = [];
            
            if ($json) {
                $data = (array) $json;
            } else {
                $data = $this->request->getPost();
            }
            
            log_message('debug', 'Create user data: ' . print_r($data, true));

            // Validate required fields
            $required = ['first_name', 'last_name', 'email', 'role'];
            foreach ($required as $field) {
                if (empty($data[$field])) {
                    return $this->respond([
                        'success' => false,
                        'message' => "Field {$field} is required"
                    ], 422);
                }
            }

            // Check if email already exists
            $builder = $this->db->table('Admin');
            $existingUser = $builder->where('Email', $data['email'])->get()->getRow();
            if ($existingUser) {
                return $this->respond([
                    'success' => false,
                    'message' => 'Email already exists'
                ], 400);
            }

            $userData = [
                'First_Name' => $data['first_name'],
                'Middle_Name' => $data['middle_name'] ?? '',
                'Last_Name' => $data['last_name'],
                'Email' => $data['email'],
                'Password' => password_hash($data['password'] ?? 'password123', PASSWORD_DEFAULT),
                'Role' => $data['role'],
                'Status' => $data['status'] ?? 'active',
                'Created_Date_Time' => date('Y-m-d H:i:s'),
                'Updated_Date_Time' => date('Y-m-d H:i:s')
            ];

            $builder->insert($userData);
            $userId = $this->db->insertID();

            return $this->respond([
                'success' => true,
                'message' => 'User created successfully',
                'data' => ['id' => $userId]
            ], 201);
        } catch (\Exception $e) {
            log_message('error', 'UserManagement createUser error: ' . $e->getMessage());
            return $this->respond([
                'success' => false,
                'message' => 'Server error occurred: ' . $e->getMessage()
            ], 500);
        }
    }

    // Update user
    public function updateUser($id = null)
    {
        try {
            if (!$this->isAdmin()) {
                return $this->respond([
                    'success' => false,
                    'message' => 'Access denied. Admin role required.'
                ], 403);
            }

            // Get JSON input
            $json = $this->request->getJSON();
            $data = [];
            
            if ($json) {
                $data = (array) $json;
            } else {
                $data = $this->request->getPost();
            }

            $builder = $this->db->table('Admin');
            
            // Check if user exists
            $existingUser = $builder->where('AdminID', $id)->get()->getRow();
            if (!$existingUser) {
                return $this->respond([
                    'success' => false,
                    'message' => 'User not found'
                ], 404);
            }

            // Check if email already exists for other users
            if (!empty($data['email'])) {
                $emailCheck = $builder->where('Email', $data['email'])
                                     ->where('AdminID !=', $id)
                                     ->get()
                                     ->getRow();
                if ($emailCheck) {
                    return $this->respond([
                        'success' => false,
                        'message' => 'Email already exists for another user'
                    ], 400);
                }
            }

            $userData = [
                'First_Name' => $data['first_name'] ?? $existingUser->First_Name,
                'Middle_Name' => $data['middle_name'] ?? $existingUser->Middle_Name,
                'Last_Name' => $data['last_name'] ?? $existingUser->Last_Name,
                'Email' => $data['email'] ?? $existingUser->Email,
                'Role' => $data['role'] ?? $existingUser->Role,
                'Status' => $data['status'] ?? $existingUser->Status,
                'Updated_Date_Time' => date('Y-m-d H:i:s')
            ];

            // Update password only if provided
            if (!empty($data['password'])) {
                $userData['Password'] = password_hash($data['password'], PASSWORD_DEFAULT);
            }

            $result = $builder->where('AdminID', $id)->update($userData);

            return $this->respond([
                'success' => true,
                'message' => 'User updated successfully'
            ]);
        } catch (\Exception $e) {
            log_message('error', 'UserManagement updateUser error: ' . $e->getMessage());
            return $this->respond([
                'success' => false,
                'message' => 'Server error occurred: ' . $e->getMessage()
            ], 500);
        }
    }

    // Delete user
    public function deleteUser($id = null)
    {
        try {
            if (!$this->isAdmin()) {
                return $this->respond([
                    'success' => false,
                    'message' => 'Access denied. Admin role required.'
                ], 403);
            }

            // Prevent deleting the current logged-in user
            $currentUserId = session()->get('AdminID');
            if ($id == $currentUserId) {
                return $this->respond([
                    'success' => false,
                    'message' => 'Cannot delete your own account'
                ], 400);
            }

            $builder = $this->db->table('Admin');
            $result = $builder->where('AdminID', $id)->delete();

            if (!$result) {
                return $this->respond([
                    'success' => false,
                    'message' => 'User not found'
                ], 404);
            }

            return $this->respond([
                'success' => true,
                'message' => 'User deleted successfully'
            ]);
        } catch (\Exception $e) {
            log_message('error', 'UserManagement deleteUser error: ' . $e->getMessage());
            return $this->respond([
                'success' => false,
                'message' => 'Server error occurred'
            ], 500);
        }
    }
}