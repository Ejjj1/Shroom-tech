<?php

namespace App\Filters;

use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\Filters\FilterInterface;
use Config\Services;

class ApiAuthMiddleware implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $providedKey = $request->getHeaderLine('X-API-KEY');
        $validKey = env('API_SECRET_KEY'); // Fetch from .env file

        if (!$providedKey || $providedKey !== $validKey) {
            return Services::response()
                ->setStatusCode(401)
                ->setJSON([
                    'code'    => 401,
                    'message' => 'Unauthorized. Invalid API key.'
                ]);
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // No post-processing
    }
}