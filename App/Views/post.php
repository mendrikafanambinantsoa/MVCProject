<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EcoRecycle - Profil Utilisateur</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            height: 100vh;
            display: flex;
            background: linear-gradient(135deg, #0f1f0f 0%, #1a2e1a 100%);
            color: #d4e6d4;
            overflow: hidden;
        }

        /* ===== SIDEBAR STYLES ===== */
        .blabla {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid #3a6b3a;
            box-shadow: 0 6px 20px rgba(58, 107, 58, 0.4);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .blabla:hover {
            transform: scale(1.05);
            box-shadow: 0 8px 25px rgba(58, 107, 58, 0.6);
        }

        .profile-name {
            margin-top: 12px;
            font-size: 1.2rem;
            font-weight: 600;
            text-align: center;
            color: #d4e6d4;
            text-shadow: 0 2px 6px rgba(0,0,0,0.4);
        }

        .sidebar {
            width: 260px;
            background: linear-gradient(180deg, #1a2e1a 0%, #0f1f0f 100%);
            color: #d4e6d4;
            display: flex;
            flex-direction: column;
            position: relative;
            overflow: hidden;
            transition: all 0.3s ease;
            box-shadow: 4px 0 15px rgba(0,0,0,0.4);
            border-right: 1px solid rgba(58, 107, 58, 0.2);
        }

        .sidebar::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="leaves" width="40" height="40" patternUnits="userSpaceOnUse"><path d="M20,8 Q28,4 32,12 Q28,20 20,16 Q12,20 8,12 Q12,4 20,8" fill="rgba(58,107,58,0.08)"/></pattern></defs><rect width="100" height="100" fill="url(%23leaves)"/></svg>');
            opacity: 0.3;
        }

        .profile-section {
            height: 180px;
            background: linear-gradient(135deg, rgba(58,107,58,0.6), rgba(26,46,26,0.8));
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 1.5rem 0;
            position: relative;
            z-index: 2;
            border-bottom: 1px solid rgba(58, 107, 58, 0.2);
        }

        .menu-section {
            flex: 1;
            padding: 1rem 0;
            position: relative;
            z-index: 2;
            overflow-y: auto;
        }

        .menu {
            list-style: none;
        }

        .menu-item {
            margin-bottom: 0.2rem;
        }

        .menu-link {
            display: flex;
            align-items: center;
            padding: 0.8rem 1.2rem;
            color: rgba(212, 230, 212, 0.8);
            text-decoration: none;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            font-size: 0.9rem;
            font-weight: 500;
            border-radius: 10px;
            position: relative;
            margin: 0 0.4rem;
        }

        .menu-link::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            bottom: 0;
            width: 0;
            background: linear-gradient(135deg, #3a6b3a, #4a7a4a);
            border-radius: 10px;
            transition: width 0.3s ease;
            z-index: -1;
        }

        .menu-link:hover::before {
            width: 100%;
        }

        .menu-link:hover {
            color: #fff;
            transform: translateX(6px);
            box-shadow: 0 6px 20px rgba(58, 107, 58, 0.3);
        }

        .menu-link.active {
            background: linear-gradient(135deg, #3a6b3a, #4a7a4a);
            color: #fff;
            box-shadow: 0 4px 15px rgba(58, 107, 58, 0.4);
        }

        .menu-icon {
            margin-right: 0.8rem;
            font-size: 1.1rem;
            width: 20px;
            display: flex;
            justify-content: center;
            transition: transform 0.3s ease;
        }

        .menu-link:hover .menu-icon {
            transform: scale(1.1);
        }

        /* ===== MAIN CONTENT STYLES ===== */
        .main-content {
            flex: 1;
            background: linear-gradient(135deg, #1a2e1a 0%, #0f1f0f 100%);
            overflow-y: auto;
            position: relative;
            display: flex;
            flex-direction: column;
            height: 100vh;
        }

        .main-header {
            background: linear-gradient(135deg, #0f1f0f 0%, #1a2e1a 100%);
            color: #d4e6d4;
            padding: 2rem 2.5rem 1.5rem;
            position: relative;
            overflow: hidden;
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            border-bottom: 1px solid rgba(58, 107, 58, 0.2);
            flex-shrink: 0;
        }

        .main-header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="eco-pattern" width="30" height="30" patternUnits="userSpaceOnUse"><circle cx="15" cy="15" r="1.5" fill="rgba(212,230,212,0.08)"/><path d="M8,8 Q15,4 22,8 Q18,15 15,12 Q12,15 8,8" fill="rgba(212,230,212,0.04)"/></pattern></defs><rect width="100" height="100" fill="url(%23eco-pattern)"/></svg>');
            opacity: 0.4;
        }

        .header-content {
            position: relative;
            z-index: 2;
        }

        .page-title {
            font-size: 2.2rem;
            font-weight: 800;
            margin-bottom: 0.4rem;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.3);
            background: linear-gradient(135deg, #d4e6d4, #a8c4a8);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .page-subtitle {
            font-size: 1rem;
            font-weight: 300;
            opacity: 0.8;
            color: #a8c4a8;
        }

        .header-stats {
            display: flex;
            gap: 1.2rem;
            position: relative;
            z-index: 2;
        }

        .stat-card {
            background: rgba(212, 230, 212, 0.08);
            backdrop-filter: blur(10px);
            padding: 1.2rem 1.6rem;
            border-radius: 16px;
            text-align: center;
            border: 1px solid rgba(212, 230, 212, 0.15);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
            min-width: 100px;
        }

        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(212, 230, 212, 0.08), transparent);
            transition: left 0.5s ease;
        }

        .stat-card:hover::before {
            left: 100%;
        }

        .stat-card:hover {
            transform: translateY(-3px) scale(1.02);
            box-shadow: 0 12px 30px rgba(58, 107, 58, 0.2);
        }

        .stat-number {
            font-size: 1.6rem;
            font-weight: 700;
            line-height: 1;
            color: #d4e6d4;
        }

        .stat-label {
            font-size: 0.8rem;
            opacity: 0.7;
            margin-top: 0.4rem;
            color: #a8c4a8;
        }

        /* Messages d'alerte */
        .alert {
            margin: 1.2rem 2.5rem;
            padding: 1rem 1.5rem;
            border-radius: 12px;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 0.8rem;
            border-left: 3px solid;
            animation: slideInRight 0.5s ease;
            backdrop-filter: blur(8px);
            flex-shrink: 0;
        }

        .alert-success {
            background: linear-gradient(135deg, rgba(58, 107, 58, 0.15), rgba(74, 122, 74, 0.08));
            color: #3a6b3a;
            border-left-color: #4a7a4a;
            box-shadow: 0 6px 20px rgba(58, 107, 58, 0.1);
        }

        .alert-error {
            background: linear-gradient(135deg, rgba(150, 75, 75, 0.15), rgba(130, 65, 65, 0.08));
            color: #964b4b;
            border-left-color: #b85c5c;
            box-shadow: 0 6px 20px rgba(150, 75, 75, 0.1);
        }

        /* Container des posts */
        .posts-container {
            flex: 1;
            padding: 2rem 2.5rem;
            overflow-y: auto;
        }

        .posts-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
            gap: 2rem;
            margin-top: 0.8rem;
        }

        /* Cartes de posts */
        .post-card {
            background: rgba(26, 46, 26, 0.6);
            border-radius: 20px;
            padding: 0;
            box-shadow: 0 6px 25px rgba(15, 31, 15, 0.3);
            border: 1px solid rgba(58, 107, 58, 0.2);
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            overflow: hidden;
            opacity: 0;
            transform: translateY(20px);
            position: relative;
            backdrop-filter: blur(10px);
        }

        .post-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: linear-gradient(90deg, #3a6b3a, #4a7a4a, #5a8a5a);
            transform: scaleX(0);
            transition: transform 0.3s ease;
        }

        .post-card:hover::before {
            transform: scaleX(1);
        }

        .post-card.animate-in {
            opacity: 1;
            transform: translateY(0);
        }

        .post-card:hover {
            transform: translateY(-8px) scale(1.02);
            box-shadow: 0 20px 40px rgba(15, 31, 15, 0.4);
        }

        .post-header {
            background: linear-gradient(135deg, rgba(58, 107, 58, 0.2) 0%, rgba(26, 46, 26, 0.3) 100%);
            padding: 1.8rem 2rem 1.5rem;
            border-bottom: 1px solid rgba(58, 107, 58, 0.2);
            display: flex;
            align-items: center;
            gap: 1.2rem;
        }

        .post-icon {
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, #3a6b3a 0%, #4a7a4a 100%);
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.4rem;
            box-shadow: 0 8px 25px rgba(58, 107, 58, 0.3);
            transition: all 0.3s ease;
        }

        .post-card:hover .post-icon {
            transform: rotate(360deg) scale(1.05);
        }

        .post-title-section {
            flex: 1;
        }

        .post-title {
            font-size: 1.3rem;
            font-weight: 700;
            color: #d4e6d4;
            margin: 0 0 0.6rem 0;
        }

        .post-quantity {
            background: linear-gradient(135deg, #3a6b3a 0%, #4a7a4a 100%);
            color: white;
            padding: 0.5rem 1.2rem;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
            display: inline-block;
            box-shadow: 0 3px 12px rgba(58, 107, 58, 0.3);
        }

        .post-content {
            padding: 2rem;
        }

        .post-description {
            color: #a8c4a8;
            line-height: 1.6;
            font-size: 0.95rem;
            margin: 0;
        }

        .post-footer {
            padding: 1.5rem 2rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-top: 1px solid rgba(58, 107, 58, 0.2);
            background: linear-gradient(135deg, rgba(15, 31, 15, 0.4) 0%, rgba(26, 46, 26, 0.2) 100%);
        }

        .post-date {
            display: flex;
            align-items: center;
            gap: 0.6rem;
            color: #8ca48c;
            font-size: 0.85rem;
            font-weight: 500;
        }

        .post-actions {
            display: flex;
            gap: 0.8rem;
        }

        .action-btn {
            width: 36px;
            height: 36px;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            font-size: 0.9rem;
            position: relative;
            overflow: hidden;
        }

        .action-btn::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 0;
            height: 0;
            border-radius: 50%;
            transition: all 0.3s ease;
            transform: translate(-50%, -50%);
        }

        .action-btn:hover::before {
            width: 100%;
            height: 100%;
        }

        .edit-btn {
            background: rgba(58, 107, 58, 0.15);
            color: #3a6b3a;
            border: 2px solid rgba(58, 107, 58, 0.3);
        }

        .edit-btn::before {
            background: #3a6b3a;
        }

        .edit-btn:hover {
            color: white;
            transform: scale(1.05);
            box-shadow: 0 6px 20px rgba(58, 107, 58, 0.3);
        }

        .delete-btn {
            background: rgba(150, 75, 75, 0.15);
            color: #964b4b;
            border: 2px solid rgba(150, 75, 75, 0.3);
        }

        .delete-btn::before {
            background: #964b4b;
        }

        .delete-btn:hover {
            color: white;
            transform: scale(1.05);
            box-shadow: 0 6px 20px rgba(150, 75, 75, 0.3);
        }

        /* État vide */
        .empty-state {
            text-align: center;
            padding: 4rem 2rem;
            max-width: 500px;
            margin: 0 auto;
        }

        .empty-icon {
            font-size: 4rem;
            color: #a8c4a8;
            margin-bottom: 2rem;
            animation: float 3s ease-in-out infinite;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-8px); }
        }

        .empty-title {
            font-size: 1.6rem;
            font-weight: 700;
            color: #d4e6d4;
            margin-bottom: 1.2rem;
        }

        .empty-description {
            color: #a8c4a8;
            font-size: 1rem;
            line-height: 1.6;
            margin-bottom: 2.5rem;
        }

        .create-post-btn {
            background: linear-gradient(135deg, #3a6b3a 0%, #4a7a4a 100%);
            color: white;
            border: none;
            padding: 1rem 2rem;
            border-radius: 14px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 0.6rem;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 0 6px 20px rgba(58, 107, 58, 0.3);
            position: relative;
            overflow: hidden;
        }

        .create-post-btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.15), transparent);
            transition: left 0.5s ease;
        }

        .create-post-btn:hover::before {
            left: 100%;
        }

        .create-post-btn:hover {
            transform: translateY(-2px) scale(1.03);
            box-shadow: 0 12px 30px rgba(58, 107, 58, 0.4);
        }

        /* Hamburger */
        .hamburger {
            display: none;
            position: fixed;
            top: 1.2rem;
            left: 1.2rem;
            background: linear-gradient(135deg, #3a6b3a, #4a7a4a);
            border: none;
            color: white;
            padding: 0.8rem;
            border-radius: 10px;
            cursor: pointer;
            z-index: 1001;
            font-size: 1.1rem;
            box-shadow: 0 3px 12px rgba(58, 107, 58, 0.3);
            transition: all 0.3s ease;
        }

        .hamburger:hover {
            transform: scale(1.05);
            box-shadow: 0 4px 15px rgba(58, 107, 58, 0.4);
        }

        /* Overlay */
        .overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(15, 31, 15, 0.8);
            backdrop-filter: blur(4px);
            z-index: 999;
            transition: all 0.3s ease;
        }

        .overlay.active {
            display: block;
        }

        /* Animations */
        @keyframes slideInRight {
            from {
                transform: translateX(30px);
                opacity: 0;
            }
            to {
                transform: translateX(0);
                opacity: 1;
            }
        }

        /* Scrollbar personnalisée */
        .main-content::-webkit-scrollbar,
        .posts-container::-webkit-scrollbar,
        .menu-section::-webkit-scrollbar {
            width: 8px;
        }

        .main-content::-webkit-scrollbar-track,
        .posts-container::-webkit-scrollbar-track,
        .menu-section::-webkit-scrollbar-track {
            background: rgba(58, 107, 58, 0.1);
            border-radius: 4px;
        }

        .main-content::-webkit-scrollbar-thumb,
        .posts-container::-webkit-scrollbar-thumb,
        .menu-section::-webkit-scrollbar-thumb {
            background: linear-gradient(135deg, #3a6b3a 0%, #4a7a4a 100%);
            border-radius: 4px;
            transition: background 0.3s ease;
        }

        .main-content::-webkit-scrollbar-thumb:hover,
        .posts-container::-webkit-scrollbar-thumb:hover,
        .menu-section::-webkit-scrollbar-thumb:hover {
            background: linear-gradient(135deg, #2d5a2d 0%, #3d6a3d 100%);
        }

        /* Responsive */
        @media (max-width: 1024px) {
            .posts-grid {
                grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
                gap: 1.5rem;
            }
            
            .header-stats {
                gap: 1rem;
            }
            
            .stat-card {
                padding: 1rem 1.3rem;
                min-width: 90px;
            }
        }

        @media (max-width: 768px) {
            body {
                overflow: hidden;
            }

            .sidebar {
                position: fixed;
                left: -260px;
                top: 0;
                height: 100vh;
                z-index: 1000;
                transition: left 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            }

            .sidebar.open {
                left: 0;
            }

            .hamburger {
                display: block;
            }

            .main-content {
                width: 100%;
                height: 100vh;
            }

            .main-header {
                padding: 1.5rem 1.2rem 1.2rem;
                flex-direction: column;
                align-items: flex-start;
                gap: 1.5rem;
            }

            .header-stats {
                align-self: stretch;
                flex-wrap: wrap;
                justify-content: space-between;
            }

            .stat-card {
                flex: 1;
                min-width: 100px;
                padding: 1rem 1.2rem;
            }

            .page-title {
                font-size: 1.8rem;
            }

            .posts-container {
                padding: 1.2rem;
            }

            .posts-grid {
                grid-template-columns: 1fr;
                gap: 1.5rem;
            }

            .post-header {
                padding: 1.5rem 1.8rem 1.2rem;
            }

            .post-content {
                padding: 1.8rem;
            }

            .post-footer {
                padding: 1.2rem 1.8rem 1.8rem;
                flex-direction: column;
                gap: 1rem;
                align-items: flex-start;
            }

            .post-actions {
                align-self: flex-end;
            }

            .alert {
                margin: 1rem 1.2rem;
                padding: 0.8rem 1.2rem;
            }
        }

        @media (max-width: 480px) {
            .sidebar {
                width: 240px;
                left: -240px;
            }

            .posts-grid {
                grid-template-columns: 1fr;
            }

            .post-card {
                margin: 0;
            }

            .header-stats {
                flex-direction: column;
                gap: 0.8rem;
            }

            .stat-card {
                min-width: auto;
            }
        }
    </style>
</head>
<body>
    <!-- Overlay pour mobile -->
    <div class="overlay" onclick="toggleSidebar()"></div>
    
    <!-- Bouton hamburger pour mobile -->
    <button class="hamburger" onclick="toggleSidebar()">☰</button>

    <!-- Sidebar -->
    <aside class="sidebar" id="sidebar">
        <div class="profile-section">
            <img src="/placeholder.svg?height=100&width=100" alt="Photo de profil" class="blabla">
            <div class="profile-name">EcoUser</div>
        </div>
        
        <nav class="menu-section">
            <ul class="menu">
                <li class="menu-item">
                    <a href="#" class="menu-link active">
                        <span class="menu-icon">🏠</span>
                        <span>Accueil</span>
                    </a>
                </li>
                <li class="menu-item">
                    <a href="#" class="menu-link">
                        <span class="menu-icon">♻️</span>
                        <span>Mes Posts</span>
                    </a>
                </li>
                <li class="menu-item">
                    <a href="#" class="menu-link">
                        <span class="menu-icon">📊</span>
                        <span>Statistiques</span>
                    </a>
                </li>
                <li class="menu-item">
                    <a href="#" class="menu-link">
                        <span class="menu-icon">🌱</span>
                        <span>Impact Écologique</span>
                    </a>
                </li>
                <li class="menu-item">
                    <a href="#" class="menu-link">
                        <span class="menu-icon">👥</span>
                        <span>Communauté</span>
                    </a>
                </li>
                <li class="menu-item">
                    <a href="#" class="menu-link">
                        <span class="menu-icon">⚙️</span>
                        <span>Paramètres</span>
                    </a>
                </li>
                <li class="menu-item">
                    <a href="#" class="menu-link">
                        <span class="menu-icon">🚪</span>
                        <span>Déconnexion</span>
                    </a>
                </li>
            </ul>
        </nav>
    </aside>

    <!-- Contenu principal -->
    <main class="main-content">
        <!-- En-tête -->
        <header class="main-header">
            <div class="header-content">
                <h1 class="page-title">Mon Profil Écologique</h1>
                <p class="page-subtitle">Ensemble pour un avenir plus vert</p>
            </div>
            <div class="header-stats">
                <div class="stat-card">
                    <div class="stat-number">24</div>
                    <div class="stat-label">Posts</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number">156</div>
                    <div class="stat-label">Kg Recyclés</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number">89</div>
                    <div class="stat-label">Points Verts</div>
                </div>
            </div>
        </header>

        <!-- Messages d'alerte -->
        <div class="alert alert-success">
            <span>✅</span>
            <span>Félicitations ! Vous avez atteint votre objectif mensuel de recyclage.</span>
        </div>

        <!-- Container des posts -->
        <section class="posts-container">
            <div class="posts-grid">
                <!-- Post 1 -->
                <article class="post-card animate-in">
                    <header class="post-header">
                        <div class="post-icon">♻️</div>
                        <div class="post-title-section">
                            <h3 class="post-title">Bouteilles Plastique</h3>
                            <span class="post-quantity">15 kg</span>
                        </div>
                    </header>
                    <div class="post-content">
                        <p class="post-description">
                            Collection de bouteilles plastique PET collectées dans le quartier. 
                            Prêtes pour le recyclage en nouvelles bouteilles ou textiles écologiques.
                        </p>
                    </div>
                    <footer class="post-footer">
                        <div class="post-date">
                            <span>📅</span>
                            <span>Il y a 2 jours</span>
                        </div>
                        <div class="post-actions">
                            <button class="action-btn edit-btn" title="Modifier">✏️</button>
                            <button class="action-btn delete-btn" title="Supprimer">🗑️</button>
                        </div>
                    </footer>
                </article>

                <!-- Post 2 -->
                <article class="post-card animate-in">
                    <header class="post-header">
                        <div class="post-icon">📦</div>
                        <div class="post-title-section">
                            <h3 class="post-title">Cartons</h3>
                            <span class="post-quantity">8 kg</span>
                        </div>
                    </header>
                    <div class="post-content">
                        <p class="post-description">
                            Cartons d'emballage propres et aplatis, parfaits pour être transformés 
                            en nouveaux emballages durables.
                        </p>
                    </div>
                    <footer class="post-footer">
                        <div class="post-date">
                            <span>📅</span>
                            <span>Il y a 1 semaine</span>
                        </div>
                        <div class="post-actions">
                            <button class="action-btn edit-btn" title="Modifier">✏️</button>
                            <button class="action-btn delete-btn" title="Supprimer">🗑️</button>
                        </div>
                    </footer>
                </article>

                <!-- Post 3 -->
                <article class="post-card animate-in">
                    <header class="post-header">
                        <div class="post-icon">🥫</div>
                        <div class="post-title-section">
                            <h3 class="post-title">Canettes Aluminium</h3>
                            <span class="post-quantity">3 kg</span>
                        </div>
                    </header>
                    <div class="post-content">
                        <p class="post-description">
                            Canettes de boissons en aluminium. L'aluminium peut être recyclé 
                            indéfiniment sans perdre ses propriétés.
                        </p>
                    </div>
                    <footer class="post-footer">
                        <div class="post-date">
                            <span>📅</span>
                            <span>Il y a 3 jours</span>
                        </div>
                        <div class="post-actions">
                            <button class="action-btn edit-btn" title="Modifier">✏️</button>
                            <button class="action-btn delete-btn" title="Supprimer">🗑️</button>
                        </div>
                    </footer>
                </article>

                <!-- Post 4 -->
                <article class="post-card animate-in">
                    <header class="post-header">
                        <div class="post-icon">🍃</div>
                        <div class="post-title-section">
                            <h3 class="post-title">Déchets Organiques</h3>
                            <span class="post-quantity">12 kg</span>
                        </div>
                    </header>
                    <div class="post-content">
                        <p class="post-description">
                            Épluchures et restes alimentaires pour compostage. 
                            Transformation en engrais naturel pour jardins urbains.
                        </p>
                    </div>
                    <footer class="post-footer">
                        <div class="post-date">
                            <span>📅</span>
                            <span>Il y a 5 jours</span>
                        </div>
                        <div class="post-actions">
                            <button class="action-btn edit-btn" title="Modifier">✏️</button>
                            <button class="action-btn delete-btn" title="Supprimer">🗑️</button>
                        </div>
                    </footer>
                </article>
            </div>
        </section>
    </main>

    <script>
        // Animation des cartes au chargement
        document.addEventListener('DOMContentLoaded', function() {
            const cards = document.querySelectorAll('.post-card');
            cards.forEach((card, index) => {
                setTimeout(() => {
                    card.classList.add('animate-in');
                }, index * 150);
            });
        });

        // Toggle sidebar pour mobile
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.querySelector('.overlay');
            
            sidebar.classList.toggle('open');
            overlay.classList.toggle('active');
        }

        // Fermer la sidebar en cliquant sur un lien (mobile)
        document.querySelectorAll('.menu-link').forEach(link => {
            link.addEventListener('click', () => {
                if (window.innerWidth <= 768) {
                    toggleSidebar();
                }
            });
        });

        // Gestion du redimensionnement
        window.addEventListener('resize', function() {
            if (window.innerWidth > 768) {
                document.getElementById('sidebar').classList.remove('open');
                document.querySelector('.overlay').classList.remove('active');
            }
        });
    </script>
</body>
</html>