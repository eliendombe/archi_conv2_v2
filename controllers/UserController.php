<?php
namespace App\Controllers;

use Core\Controller;
use App\Models\User;

class UserController extends Controller
{
    public function index()
    {
        $userModel = new User();
        $users = $userModel->all();

        $this->render('users/index', ['users' => $users]);
    }

    public function show($id)
    {
        $userModel = new User();
        $user = $userModel->find($id);

        if (!$user) {
            http_response_code(404);
            echo "User not found";
            return;
        }

        $this->render('users/show', ['user' => $user]);
    }
}
