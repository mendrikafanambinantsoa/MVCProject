<?php
namespace App\Controllers;
use App\Models\UserModel;

class Profile extends BaseController
{
    public function index()
    {
        $session = session();

        if (! $session->get('logged_in')) {
            return redirect()->to('/Login'); 
        }

        // Récupérer l'utilisateur depuis la base
        $userModel = new UserModel();
        $user = $userModel->find($session->get('id'));

        $data = [
            'nom'        => $user['nom'],
            'email'      => $user['email'],
            'image'      => $user['image'],
            'type'       => $user['type'],
            'created_at' => $user['created_at']
        ];

        return view('Profile', $data);
    }
}
