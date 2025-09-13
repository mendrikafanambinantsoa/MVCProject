<?php
namespace App\Controllers;
use App\Models\UserModel;

class SignUp extends BaseController
{
    public function index()
    {
        return view('SignUp'); // la vue du formulaire
    }

    public function submit()
    {
        $model = new UserModel();
        $session = session();

        $name     = $this->request->getPost('userNameSignUp');
        $email    = $this->request->getPost('userEmailSignUp');
        $password = $this->request->getPost('userPasswordSignUp');
        $type     = $this->request->getPost('userType');

        // Gestion de l'image
        $imageFile = $this->request->getFile('image');
        $imageName = null;

        if ($imageFile && $imageFile->isValid() && !$imageFile->hasMoved()) {
            $imageName = $imageFile->getRandomName();
            $imageFile->move('uploads', $imageName); 
        }

        // Vérifier si l'email existe déjà
        if ($model->where('Email', $email)->first()) {
            return redirect()->back()->with('error', 'Cet email est déjà utilisé');
        }

        // Insertion avec image (mot de passe en clair, sans hashage)
        $model->insert([
            'nom'   => $name,
            'email' => $email,
            'password'   => $password, 
            'type'  => $type,
            'image' => $imageName, 
        ]);

        $session->setFlashdata('success', 'Inscription réussie ! Vous pouvez vous connecter.');
        return redirect()->to('/Login');
    }
}
