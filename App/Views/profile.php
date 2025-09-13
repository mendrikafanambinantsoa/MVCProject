<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Utilisateur</title>
    <link rel="stylesheet" href="<?= base_url('css/app.css') ?>">
</head>
<body>
    <!-- Hamburger pour mobile -->
    <button class="hamburger" onclick="toggleSidebar()">☰</button>
    <div class="overlay" id="overlay" onclick="closeSidebar()"></div>
    
    <!-- Sidebar -->
    <div class="sidebar" id="sidebar">
        <!-- Section profil -->
        <div class="profile-section">
            <div class="profile-image">
                <img class="blabla" src="<?= base_url('uploads/'.$image) ?>" alt="Photo de profil">
            </div>
            <div class="profile-name"><?= esc($nom) ?></div>
        </div>
        
        <!-- Menu -->
        <div class="menu-section">
            <nav>
                <ul class="menu">
                    <li class="menu-item">
                        <a href="#" class="menu-link active">
                            <span class="menu-icon">🏠</span>
                            Home
                        </a>
                    </li>
                    <li class="menu-item">
                        <a href="#" class="menu-link">
                            <span class="menu-icon">⬇️</span>
                            Download
                        </a>
                    </li>
                    <li class="menu-item">
                        <a href="#" class="menu-link">
                            <span class="menu-icon">🎁</span>
                            Gift Code
                        </a>
                    </li>
                    <li class="menu-item">
                        <a href="#" class="menu-link">
                            <span class="menu-icon">⭐</span>
                            Top Review
                        </a>
                    </li>
                    <li class="menu-item">
                        <a href="#" class="menu-link">
                            <span class="menu-icon">⚙️</span>
                            Settings
                        </a>
                    </li>
                    <li class="menu-item">
                        <a href="#" class="menu-link">
                            <span class="menu-icon">❓</span>
                            Support
                        </a>
                    </li>
                    <li class="menu-item">
                        <a href="<?= base_url('logout') ?>" class="menu-link">
                            <span class="menu-icon">🚪</span>
                            Sign Out
                        </a>
                    </li>
                </ul>
            </nav>
        </div>
    </div>

    <!-- Contenu principal -->
    <main class="main-content">
        <!-- Section titre + carte info à droite -->
        <div class="top-section">
            <h1 class="content-title">Profil Utilisateur</h1>
            <?php if(session()->getFlashdata('error')): ?>
                <div class="alert alert-danger"><?= session()->getFlashdata('error') ?></div>
            <?php endif; ?>

            <?php if(session()->getFlashdata('success')): ?>
                <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
            <?php endif; ?>
            
            <!-- Carte info utilisateur à droite -->
            <div class="user-info-right">
                <div class="user-status">
                    <span>Status :</span> <strong><?= esc($type) ?></strong>
                </div>
                <div class="user-type">
                    <span><p><strong>Membre depuis :</strong> <?= date('d/m/Y', strtotime($created_at)) ?></p></strong>
                </div>
                <div class="user-balance">
                    <span><?php
                        $datetime1 = new DateTime($created_at);
                        $datetime2 = new DateTime(); // maintenant
                        $interval = $datetime1->diff($datetime2);
                        echo $interval->y . " ans, " . $interval->m . " mois, " . $interval->d . " jours";
                        ?></strong>
                </div>
            </div>
        </div>
        
        <div class="content-body">
            <h2>Ajouter un post</h2>
            <form action="<?= base_url('posts/submit') ?>" method="post">
                <label>Type de déchet :</label>
                <select name="type_dechet" required>
                    <option value="plastique">Plastique</option>
                    <option value="fil de cuivre">Fil de cuivre</option>
                    <option value="papier">Papier</option>
                    <option value="verre">Verre</option>
                </select>

                <label>Description :</label>
                <textarea name="description" placeholder="Détails..." required></textarea>

                <label>Quantité (kg) :</label>
                <input type="number" name="quantite" step="0.01" required>

                <button type="submit">Poster</button>
            </form>

        </div>
                
    </main>

    
</body>
</html>
