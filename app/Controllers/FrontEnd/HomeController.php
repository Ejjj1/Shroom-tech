<?php

namespace App\Controllers\FrontEnd;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class HomeController extends BaseController
{
   public function Dashboard(): string
{
    return view('Views/FrontEnd/Dashboard'); 
}

 public function Register(): string
{
    return view('Views/FrontEnd/Registration'); 
}

 public function Login(): string 
{
    return view('Views/FrontEnd/Login'); 
}

public function Logout()
{
    session()->destroy();
    return redirect()->to('/login'); 
}

}
