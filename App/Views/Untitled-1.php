<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Utilisateur</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/app.css">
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
        <!-- Header élégant -->
        <div class="main-header">
            <div class="header-content">
                <h1 class="page-title">Mes Publications</h1>
                <p class="page-subtitle">Gérez et consultez tous vos posts de recyclage</p>
            </div>
            <div class="header-stats">
                <div class="stat-card">
                    <div class="stat-number">24</div>
                    <div class="stat-label">Total Posts</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number">180kg</div>
                    <div class="stat-label">Recyclé</div>
                </div>
            </div>
        </div>

        <!-- Messages Flash -->
        <?php if(session()->getFlashdata('error')): ?>
            <div class="alert alert-error">
                <i class="fas fa-exclamation-triangle"></i>
                <span><?= session()->getFlashdata('error') ?></span>
            </div>
        <?php endif; ?>

        <?php if(session()->getFlashdata('success')): ?>
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i>
                <span><?= session()->getFlashdata('success') ?></span>
            </div>
        <?php endif; ?>

        <!-- Section des posts -->
        <div class="posts-container">
            <?php if (!empty($posts)): ?>
                <div class="posts-grid">
                    <?php foreach ($posts as $index => $post): ?>
                        <div class="post-card" style="animation-delay: <?= $index * 0.1 ?>s;">
                            <div class="post-header">
                                <div class="post-icon">
                                    <i class="fas fa-recycle"></i>
                                </div>
                                <div class="post-title-section">
                                    <h3 class="post-title"><?= esc($post['type_dechet']) ?></h3>
                                    <div class="post-quantity"><?= esc($post['quantite']) ?> kg</div>
                                </div>
                            </div>
                            
                            <div class="post-content">
                                <p class="post-description"><?= esc($post['description']) ?></p>
                            </div>
                            
                            <div class="post-footer">
                                <div class="post-date">
                                    <i class="far fa-calendar-alt"></i>
                                    <span><?= date('d/m/Y à H:i', strtotime($post['date_post'])) ?></span>
                                </div>
                                <div class="post-actions">
                                    <button class="action-btn edit-btn">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button class="action-btn delete-btn">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="empty-state">
                    <div class="empty-icon">
                        <i class="fas fa-inbox"></i>
                    </div>
                    <h3 class="empty-title">Aucun post trouvé</h3>
                    <p class="empty-description">Vous n'avez pas encore publié de posts de recyclage.</p>
                    <button class="create-post-btn">
                        <i class="fas fa-plus"></i>
                        Créer mon premier post
                    </button>
                </div>
            <?php endif; ?>
        </div>
    </main>

    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('overlay');
            sidebar.classList.toggle('open');
            overlay.classList.toggle('active');
        }

        function closeSidebar() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('overlay');
            sidebar.classList.remove('open');
            overlay.classList.remove('active');
        }

        // Animation des cartes au scroll
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -20px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('animate-in');
                }
            });
        }, observerOptions);

        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('.post-card').forEach(card => {
                observer.observe(card);
            });
        });
    </script>
</body>
</html>