<?php

namespace App\Controllers;
use App\Models\UserModel;
class Home extends BaseController
{
    public function index(): string
    {
        $model = new UserModel();
        $data["users"] = $model->findAll();
        return view('index', $data);
    }

    public function inscription(){
        return view('SignUp');
    }

    public function login(){
        return view('Login');
    }
    // Authentification
    public function auth()
    {
        $session = session();
        $model = new UserModel();

        $email = $this->request->getPost('userEmailLogin');
        $password = $this->request->getPost('userPasswordLogin');

        
        $user = $model->where('email', $email)->first();

        if ($user) {
            if ($password === $user['password']) {
                $session->set([
                    'id' => $user['id'],
                    'email'   => $user['email'],
                    'image'=> $user['image'],
                    'nom'   => $user['nom'],
                    'type'   => $user['type'],
                    'logged_in' => true
                ]);
                return redirect()->to('/profile');
            } else {
                return redirect()->back()->with('error','Invalide login') ;
            }
        } else {
            return redirect()->back()->with('error','Invalide Email') ;
        }
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/Login');
    }

    
}
