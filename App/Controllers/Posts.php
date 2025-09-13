<?php
namespace App\Controllers;
use App\Models\PostModel;
use App\Models\UserModel;

class Posts extends BaseController
{
    public function index()
    {
        
        $session = session();

        if (! $session->get('logged_in')) {
            return redirect()->to('/Login'); 
        }

        $user_id = $session->get('id'); 

        if (! $user_id) {
            return redirect()->to('/Login')->with('error', 'ID utilisateur manquant.');
        }

        $postModel = new PostModel();
        $posts = $postModel
            ->where('user_id', $user_id)
            ->orderBy('date_post', 'DESC')
            ->findAll();
        
        $data = [
        'posts'      => $posts,
        'nom'        => $session->get('nom'),
        'image'      => $session->get('image'),
        'type'       => $session->get('type'),
        'created_at' => $session->get('created_at')
    ];
        return view('Post', $data);
    }

    public function submit()
    {
        $session = session();

        if (! $session->get('logged_in')) {
            return redirect()->back()->with('error', 'Veuillez vous connecter pour poster.');
        }

        $user_id = $session->get('id'); 

        if (! $user_id) {
            return redirect()->back()->with('error', 'ID utilisateur manquant.');
        }

        $type_dechet  = $this->request->getPost('type_dechet');
        $description  = $this->request->getPost('description');
        $quantite     = $this->request->getPost('quantite');

        if (!$type_dechet || !$description || !$quantite) {
            return redirect()->back()->with('error', 'Tous les champs sont obligatoires.');
        }

        $postModel = new PostModel();

        $postModel->insert([
            'user_id'     => $user_id,
            'type_dechet' => $type_dechet,
            'description' => $description,
            'quantite'    => $quantite,
            'date_post'   => date('Y-m-d H:i:s')
        ]);

        return redirect()->back()->with('success', 'Post ajouté avec succès.');
    }
}
