<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Journal de Trading Pro</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #1a2a36;
            --secondary: #2a9d8f;
            --success: #27ae60;
            --danger: #e74c3c;
            --warning: #f39c12;
            --light: #ecf0f1;
            --dark: #2c3e50;
            --gray: #95a5a6;
            --background: #0d1b2a;
            --card-bg: #1e2a3a;
            --input-bg: rgba(255, 255, 255, 0.07);
            --input-border: rgba(255, 255, 255, 0.1);
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            background: linear-gradient(135deg, var(--background), #1d3557);
            color: #fff;
            line-height: 1.6;
            min-height: 100vh;
            padding: 20px;
        }
        
        .container {
            width: 100%;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 15px;
        }
        
        /* Header Styles */
        header {
            background-color: var(--primary);
            color: white;
            padding: 15px 0;
            box-shadow: 0 2px 15px rgba(0, 0, 0, 0.3);
            border-radius: 10px;
            margin-bottom: 20px;
        }
        
        .header-container {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 20px;
        }
        
        .logo {
            font-size: 1.8rem;
            font-weight: bold;
            display: flex;
            align-items: center;
        }
        
        .logo i {
            color: var(--secondary);
            margin-right: 10px;
        }
        
        .logo span {
            color: var(--secondary);
        }
        
        nav ul {
            display: flex;
            list-style: none;
        }
        
        nav ul li {
            margin-left: 15px;
        }
        
        nav ul li a {
            color: rgba(255, 255, 255, 0.8);
            text-decoration: none;
            font-weight: 500;
            padding: 8px 15px;
            border-radius: 4px;
            transition: all 0.3s;
            display: flex;
            align-items: center;
        }
        
        nav ul li a i {
            margin-right: 8px;
        }
        
        nav ul li a:hover, 
        nav ul li a.active {
            background-color: var(--secondary);
            color: white;
        }
        
        .user-info {
            display: flex;
            align-items: center;
        }
        
        .user-info span {
            margin-right: 15px;
            color: var(--secondary);
            font-weight: 500;
        }
        
        .btn {
            padding: 10px 20px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-weight: 500;
            transition: all 0.3s;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }
        
        .btn i {
            margin-right: 8px;
        }
        
        .btn-logout {
            background-color: var(--danger);
            color: white;
            box-shadow: 0 3px 6px rgba(231, 76, 60, 0.3);
        }
        
        .btn-logout:hover {
            background-color: #c0392b;
            transform: translateY(-2px);
        }
        
        /* Page Sections */
        .page-section {
            display: none;
            padding: 30px 0;
            animation: fadeIn 0.5s ease;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .page-section.active {
            display: block;
        }
        
        .section-title {
            font-size: 1.8rem;
            margin-bottom: 25px;
            color: var(--secondary);
            padding-bottom: 15px;
            border-bottom: 2px solid rgba(42, 157, 143, 0.3);
            display: flex;
            align-items: center;
        }
        
        .section-title i {
            margin-right: 15px;
            background: rgba(42, 157, 143, 0.2);
            width: 50px;
            height: 50px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
        }
        
        /* Auth Pages */
        .auth-container {
            max-width: 500px;
            margin: 60px auto;
            padding: 40px 30px;
            background: var(--card-bg);
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.4);
            border: 1px solid rgba(255, 255, 255, 0.1);
            position: relative;
            overflow: hidden;
        }
        
        .auth-container::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 5px;
            background: linear-gradient(90deg, var(--secondary), var(--primary));
        }
        
        .auth-title {
            text-align: center;
            margin-bottom: 30px;
            color: var(--secondary);
            font-size: 2rem;
            display: flex;
            flex-direction: column;
            align-items: center;
        }
        
        .auth-title i {
            font-size: 3rem;
            margin-bottom: 15px;
            background: rgba(42, 157, 143, 0.2);
            width: 80px;
            height: 80px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
        }
        
        .form-group {
            margin-bottom: 25px;
            position: relative;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: rgba(255, 255, 255, 0.8);
        }
        
        .form-control {
            width: 100%;
            padding: 15px 15px 15px 45px;
            background: var(--input-bg);
            border: 1px solid var(--input-border);
            border-radius: 8px;
            font-size: 1rem;
            transition: all 0.3s;
            color: white;
        }
        
        .form-control:focus {
            border-color: var(--secondary);
            outline: none;
            box-shadow: 0 0 0 3px rgba(42, 157, 143, 0.3);
        }
        
        .input-icon {
            position: absolute;
            left: 15px;
            bottom: 15px;
            color: rgba(255, 255, 255, 0.5);
        }
        
        .btn-auth {
            width: 100%;
            background: linear-gradient(135deg, var(--secondary), #218c74);
            color: white;
            padding: 15px;
            font-size: 1.1rem;
            font-weight: 600;
            border-radius: 8px;
            margin-top: 10px;
            box-shadow: 0 4px 15px rgba(42, 157, 143, 0.4);
        }
        
        .btn-auth:hover {
            background: linear-gradient(135deg, #218c74, var(--secondary));
            transform: translateY(-3px);
            box-shadow: 0 6px 20px rgba(42, 157, 143, 0.6);
        }
        
        .error-message {
            color: var(--danger);
            margin-top: 10px;
            text-align: center;
            font-weight: 500;
            height: 25px;
        }
        
        .form-footer {
            text-align: center;
            margin-top: 20px;
            padding-top: 15px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
        }
        
        .form-footer a {
            color: var(--secondary);
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s;
        }
        
        .form-footer a:hover {
            text-decoration: underline;
        }
        
        .password-toggle {
            position: absolute;
            right: 15px;
            bottom: 15px;
            cursor: pointer;
            color: rgba(255, 255, 255, 0.5);
        }
        
        .password-toggle:hover {
            color: var(--secondary);
        }
        
        /* Trade Form */
        .form-row {
            display: flex;
            flex-wrap: wrap;
            margin: 0 -10px;
        }
        
        .form-col {
            flex: 1;
            min-width: 250px;
            padding: 0 10px;
            margin-bottom: 20px;
        }
        
        .form-actions {
            display: flex;
            justify-content: center;
            gap: 20px;
            margin-top: 30px;
        }
        
        .btn-gain {
            background: linear-gradient(135deg, var(--success), #1e8449);
            color: white;
            padding: 15px 40px;
            font-size: 1.1rem;
            font-weight: 600;
            border-radius: 8px;
            box-shadow: 0 4px 15px rgba(39, 174, 96, 0.4);
        }
        
        .btn-gain:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 20px rgba(39, 174, 96, 0.6);
        }
        
        .btn-loss {
            background: linear-gradient(135deg, var(--danger), #c0392b);
            color: white;
            padding: 15px 40px;
            font-size: 1.1rem;
            font-weight: 600;
            border-radius: 8px;
            box-shadow: 0 4px 15px rgba(231, 76, 60, 0.4);
        }
        
        .btn-loss:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 20px rgba(231, 76, 60, 0.6);
        }
        
        /* Trade History */
        .table-container {
            overflow-x: auto;
            background: var(--card-bg);
            border-radius: 10px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.3);
            padding: 5px;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 1000px;
        }
        
        th, td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }
        
        th {
            background-color: var(--primary);
            color: var(--secondary);
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.9rem;
        }
        
        tr {
            background: rgba(255, 255, 255, 0.03);
            transition: background 0.3s;
        }
        
        tr:nth-child(even) {
            background: rgba(255, 255, 255, 0.05);
        }
        
        tr:hover {
            background: rgba(42, 157, 143, 0.1);
        }
        
        .status-gain {
            color: var(--success);
            font-weight: bold;
        }
        
        .status-loss {
            color: var(--danger);
            font-weight: bold;
        }
        
        .action-btn {
            padding: 8px 12px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            margin-right: 5px;
            transition: all 0.3s;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }
        
        .action-btn i {
            margin-right: 5px;
        }
        
        .btn-edit {
            background: rgba(243, 156, 18, 0.15);
            color: var(--warning);
            border: 1px solid rgba(243, 156, 18, 0.3);
        }
        
        .btn-edit:hover {
            background: rgba(243, 156, 18, 0.3);
        }
        
        .btn-delete {
            background: rgba(231, 76, 60, 0.15);
            color: var(--danger);
            border: 1px solid rgba(231, 76, 60, 0.3);
        }
        
        .btn-delete:hover {
            background: rgba(231, 76, 60, 0.3);
        }
        
        /* Photo preview */
        .photo-preview {
            max-width: 60px;
            max-height: 60px;
            border-radius: 4px;
            cursor: pointer;
            transition: transform 0.3s;
            object-fit: cover;
        }
        
        .photo-preview:hover {
            transform: scale(1.8);
            z-index: 100;
            position: relative;
        }
        
        .photo-modal {
            display: none;
            position: fixed;
            z-index: 1000;
            padding-top: 100px;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.9);
        }
        
        .modal-content {
            margin: auto;
            display: block;
            max-width: 80%;
            max-height: 80%;
        }
        
        .close-modal {
            position: absolute;
            top: 15px;
            right: 35px;
            color: #f1f1f1;
            font-size: 40px;
            font-weight: bold;
            transition: 0.3s;
            cursor: pointer;
        }
        
        .close-modal:hover,
        .close-modal:focus {
            color: #bbb;
            text-decoration: none;
            cursor: pointer;
        }
        
        /* Password Strength */
        .password-strength {
            height: 5px;
            margin-top: 5px;
            border-radius: 3px;
            background-color: #ddd;
            overflow: hidden;
        }
        
        .strength-meter {
            height: 100%;
            width: 0;
            transition: width 0.3s;
        }
        
        /* Image Upload */
        .image-upload-container {
            display: flex;
            flex-direction: column;
            align-items: center;
            margin-top: 10px;
        }
        
        .image-preview {
            max-width: 150px;
            max-height: 150px;
            border-radius: 8px;
            margin-top: 10px;
            display: none;
        }
        
        /* Responsive Design */
        @media (max-width: 992px) {
            .header-container {
                flex-wrap: wrap;
            }
            
            nav {
                order: 3;
                width: 100%;
                margin-top: 15px;
            }
            
            nav ul {
                justify-content: center;
            }
        }
        
        @media (max-width: 768px) {
            .form-col {
                min-width: 100%;
            }
            
            .form-actions {
                flex-direction: column;
                gap: 15px;
            }
            
            .btn-gain, .btn-loss {
                width: 100%;
            }
            
            nav ul li {
                margin: 5px;
            }
        }
        
        @media (max-width: 576px) {
            .auth-container {
                margin: 30px auto;
                padding: 30px 20px;
            }
            
            .header-container {
                flex-direction: column;
                text-align: center;
            }
            
            .logo {
                margin-bottom: 15px;
            }
            
            .user-info {
                margin-top: 15px;
                flex-direction: column;
            }
            
            .user-info span {
                margin-bottom: 10px;
                margin-right: 0;
            }
        }
        
        .form-header {
            background: var(--card-bg);
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 20px;
            font-size: 1.2rem;
            display: flex;
            align-items: center;
        }
        
        .form-header i {
            margin-right: 10px;
            color: var(--secondary);
        }
        
        /* Dashboard insights */
        .dashboard-insights-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 15px;
            margin-bottom: 30px;
        }
        
        .dashboard-insights-card {
            background: var(--card-bg);
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
            display: flex;
            flex-direction: column;
            align-items: center;
        }
        
        .dashboard-insights-card i {
            font-size: 2rem;
            margin-bottom: 15px;
            color: var(--secondary);
        }
        
        .dashboard-insights-value {
            font-size: 2rem;
            font-weight: bold;
            margin-bottom: 5px;
        }
        
        .dashboard-insights-label {
            color: var(--secondary);
            font-size: 1rem;
            text-align: center;
        }
        
        .positive {
            color: var(--success);
        }
        
        .negative {
            color: var(--danger);
        }
        
        /* Dashboard Charts */
        .dashboard-charts {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(500px, 1fr));
            gap: 25px;
            margin-bottom: 40px;
        }
        
        .chart-container {
            background: rgba(26, 42, 76, 0.4);
            border-radius: 15px;
            padding: 20px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.25);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(101, 160, 255, 0.2);
            transition: all 0.3s ease;
        }
        
        .chart-container:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.3);
        }
        
        .chart-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }
        
        .chart-title {
            font-size: 1.2rem;
            font-weight: 600;
            color: #e0e1dd;
            background: rgba(26, 42, 76, 0.6);
            padding: 8px 15px;
            border-radius: 20px;
        }
        
        .chart-actions button {
            background: transparent;
            border: none;
            color: var(--secondary);
            font-size: 1.1rem;
            cursor: pointer;
            margin-left: 10px;
            transition: all 0.2s;
        }
        
        .chart-actions button:hover {
            color: #00b4d8;
            transform: scale(1.1);
        }
        
        .chart-wrapper {
            position: relative;
            height: 300px;
            width: 100%;
        }
        
        .grid-2x2 {
            grid-column: span 2;
        }
        
        @media (max-width: 1100px) {
            .dashboard-charts {
                grid-template-columns: repeat(auto-fit, minmax(400px, 1fr));
            }
            .grid-2x2 {
                grid-column: span 1;
            }
        }
        
        @media (max-width: 768px) {
            .dashboard-charts {
                grid-template-columns: 1fr;
            }
        }
        
        /* Admin panel */
        .admin-panel {
            background: var(--card-bg);
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 30px;
        }
        
        .admin-title {
            font-size: 1.5rem;
            margin-bottom: 20px;
            color: var(--secondary);
            display: flex;
            align-items: center;
        }
        
        .admin-title i {
            margin-right: 10px;
        }
        
        .admin-table {
            width: 100%;
            border-collapse: collapse;
        }
        
        .admin-table th {
            background-color: var(--primary);
            color: var(--secondary);
            padding: 12px 15px;
            text-align: left;
        }
        
        .admin-table td {
            padding: 10px 15px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }
        
        .admin-actions {
            display: flex;
            gap: 10px;
        }
        
        .btn-admin {
            padding: 6px 12px;
            font-size: 0.9rem;
        }
        
        .btn-warning {
            background: var(--warning);
            color: white;
        }
        
        .btn-info {
            background: #3498db;
            color: white;
        }
        
        /* Database panel */
        .db-panel {
            background: var(--card-bg);
            border-radius: 10px;
            padding: 20px;
            margin-top: 30px;
        }
        
        .db-structure {
            background: rgba(0, 0, 0, 0.2);
            padding: 15px;
            border-radius: 8px;
            margin-top: 15px;
            font-family: monospace;
            font-size: 0.9rem;
            overflow-x: auto;
            white-space: pre;
        }
    </style>
</head>
<body>
    <!-- Login Page -->
    <div id="login-page" class="page-section active">
        <div class="auth-container">
            <h2 class="auth-title">
                <i class="fas fa-chart-line"></i>
                Journal de Trading Pro
            </h2>
            <form id="login-form">
                <div class="form-group">
                    <label for="login-email"><i class="fas fa-envelope"></i> Email</label>
                    <i class="fas fa-envelope input-icon"></i>
                    <input type="email" id="login-email" class="form-control" placeholder="votre@email.com" required>
                </div>
                <div class="form-group">
                    <label for="login-password"><i class="fas fa-lock"></i> Mot de passe</label>
                    <i class="fas fa-lock input-icon"></i>
                    <input type="password" id="login-password" class="form-control" placeholder="Votre mot de passe" required>
                    <i class="fas fa-eye password-toggle" id="login-password-toggle"></i>
                </div>
                <div class="error-message" id="login-error"></div>
                <button type="submit" class="btn btn-auth">
                    <i class="fas fa-sign-in-alt"></i>Se connecter
                </button>
                <div class="form-footer">
                    <p>Pas encore de compte? <a href="#" id="show-register"><i class="fas fa-user-plus"></i> Créer un compte</a></p>
                </div>
            </form>
        </div>
    </div>
    
    <!-- Registration Page -->
    <div id="register-page" class="page-section">
        <div class="auth-container">
            <h2 class="auth-title">
                <i class="fas fa-user-plus"></i>
                Créer un compte
            </h2>
            <form id="register-form">
                <div class="form-group">
                    <label for="register-firstname"><i class="fas fa-user"></i> Prénom</label>
                    <i class="fas fa-user input-icon"></i>
                    <input type="text" id="register-firstname" class="form-control" placeholder="Votre prénom">
                </div>
                <div class="form-group">
                    <label for="register-lastname"><i class="fas fa-user"></i> Nom</label>
                    <i class="fas fa-user input-icon"></i>
                    <input type="text" id="register-lastname" class="form-control" placeholder="Votre nom">
                </div>
                <div class="form-group">
                    <label for="register-email"><i class="fas fa-envelope"></i> Email</label>
                    <i class="fas fa-envelope input-icon"></i>
                    <input type="email" id="register-email" class="form-control" placeholder="votre@email.com" required>
                </div>
                <div class="form-group">
                    <label for="register-password"><i class="fas fa-lock"></i> Mot de passe</label>
                    <i class="fas fa-lock input-icon"></i>
                    <input type="password" id="register-password" class="form-control" placeholder="Créez un mot de passe" required>
                    <i class="fas fa-eye password-toggle" id="register-password-toggle"></i>
                    <div class="password-strength">
                        <div class="strength-meter" id="password-strength-meter"></div>
                    </div>
                </div>
                <div class="form-group">
                    <label for="register-confirm-password"><i class="fas fa-lock"></i> Confirmer le mot de passe</label>
                    <i class="fas fa-lock input-icon"></i>
                    <input type="password" id="register-confirm-password" class="form-control" placeholder="Confirmez votre mot de passe" required>
                    <i class="fas fa-eye password-toggle" id="confirm-password-toggle"></i>
                </div>
                <div class="error-message" id="register-error"></div>
                <button type="submit" class="btn btn-auth">
                    <i class="fas fa-user-plus"></i>S'inscrire
                </button>
                <div class="form-footer">
                    <p>Déjà un compte? <a href="#" id="show-login"><i class="fas fa-sign-in-alt"></i> Se connecter</a></p>
                </div>
            </form>
        </div>
    </div>
    
    <!-- Main App (hidden until login) -->
    <div id="app-container" class="page-section">
        <header>
            <div class="container header-container">
                <div class="logo">
                    <i class="fas fa-chart-line"></i>
                    Journal<span>Trade</span>
                </div>
                <nav>
                    <ul>
                        <li><a href="#" class="nav-link active" data-page="trade-form"><i class="fas fa-plus-circle"></i>Nouveau Trade</a></li>
                        <li><a href="#" class="nav-link" data-page="trade-history"><i class="fas fa-history"></i>Historique</a></li>
                        <li><a href="#" class="nav-link" data-page="dashboard"><i class="fas fa-chart-bar"></i>Dashboard</a></li>
                        <li><a href="#" class="nav-link" data-page="admin-panel"><i class="fas fa-cog"></i>Admin</a></li>
                    </ul>
                </nav>
                <div class="user-info">
                    <span id="welcome-user"><i class="fas fa-user"></i>Bienvenue, Trader</span>
                    <button class="btn btn-logout"><i class="fas fa-sign-out-alt"></i>Déconnexion</button>
                </div>
            </div>
        </header>
        
        <!-- Trade Form Section -->
        <section id="trade-form" class="page-section active">
            <div class="container">
                <h2 class="section-title"><i class="fas fa-plus-circle"></i>Saisir un nouveau trade</h2>
                
                <div class="form-header">
                    <i class="fas fa-edit"></i>Remplissez les détails de votre trade
                </div>
                
                <form id="trade-form">
                    <div class="form-row">
                        <div class="form-col">
                            <label for="market"><i class="fas fa-exchange-alt"></i> Marché</label>
                            <input type="text" id="market" class="form-control" placeholder="Ex: EUR/USD" required>
                        </div>
                        <div class="form-col">
                            <label for="month"><i class="far fa-calendar"></i> Mois</label>
                            <select id="month" class="form-control" required>
                                <option value="">Sélectionnez un mois</option>
                                <option value="janvier">Janvier</option>
                                <option value="février">Février</option>
                                <option value="mars">Mars</option>
                                <option value="avril">Avril</option>
                                <option value="mai">Mai</option>
                                <option value="juin">Juin</option>
                                <option value="juillet">Juillet</option>
                                <option value="août">Août</option>
                                <option value="septembre">Septembre</option>
                                <option value="octobre">Octobre</option>
                                <option value="novembre">Novembre</option>
                                <option value="décembre">Décembre</option>
                            </select>
                        </div>
                        <div class="form-col">
                            <label for="days"><i class="far fa-calendar-alt"></i> Nombre de jours</label>
                            <input type="number" id="days" class="form-control" min="1" required>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-col">
                            <label for="day-of-week"><i class="far fa-calendar-check"></i> Jour de la semaine</label>
                            <select id="day-of-week" class="form-control" required>
                                <option value="">Sélectionnez un jour</option>
                                <option value="lundi">Lundi</option>
                                <option value="mardi">Mardi</option>
                                <option value="mercredi">Mercredi</option>
                                <option value="jeudi">Jeudi</option>
                                <option value="vendredi">Vendredi</option>
                                <option value="samedi">Samedi</option>
                                <option value="dimanche">Dimanche</option>
                            </select>
                        </div>
                        <div class="form-col">
                            <label for="timeframe"><i class="far fa-clock"></i> Heure de la position</label>
                            <select id="timeframe" class="form-control" required>
                                <option value="">Sélectionnez une heure</option>
                                <option value="H12">H12</option>
                                <option value="H8">H8</option>
                                <option value="H6">H6</option>
                                <option value="H4">H4</option>
                            </select>
                        </div>
                        <div class="form-col">
                            <label for="position"><i class="fas fa-arrow-up"></i> Prise de position</label>
                            <select id="position" class="form-control" required>
                                <option value="">Sélectionnez une position</option>
                                <option value="buy">Buy</option>
                                <option value="sell">Sell</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-col">
                            <label for="trend"><i class="fas fa-chart-line"></i> Tendance de fond</label>
                            <select id="trend" class="form-control" required>
                                <option value="">Sélectionnez une tendance</option>
                                <option value="haussière">Haussière</option>
                                <option value="baissière">Baissière</option>
                            </select>
                        </div>
                        <div class="form-col">
                            <label for="reason"><i class="fas fa-lightbulb"></i> Raison du trade</label>
                            <select id="reason" class="form-control" required>
                                <option value="">Sélectionnez une raison</option>
                                <option value="stop-loss">Stop Loss</option>
                                <option value="anticipation">Anticipation</option>
                                <option value="take-profit">Take Profit</option>
                                <option value="retournement">Retournement de tendance</option>
                                <option value="money-management">Erreur du Money Management</option>
                            </select>
                        </div>
                        <div class="form-col">
                            <label for="chart-pattern"><i class="fas fa-shapes"></i> Figure chartiste</label>
                            <select id="chart-pattern" class="form-control" required>
                                <option value="">Sélectionnez une figure</option>
                                <option value="cassure-figure">Cassure d'une figure</option>
                                <option value="cassure-range">Cassure d'une range</option>
                                <option value="cassure-top-haussier">Cassure d'un top de tendance haussière</option>
                                <option value="cassure-top-baissier">Cassure d'un top de tendance baissière</option>
                                <option value="avalement-haussier">Avalement haussier</option>
                                <option value="avalement-baissier">Avalement baissier</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-col">
                            <label for="lots"><i class="fas fa-layer-group"></i> Lots tradés</label>
                            <input type="number" id="lots" class="form-control" step="0.01" min="0.01" required>
                        </div>
                        <div class="form-col">
                            <label for="amount"><i class="fas fa-money-bill-wave"></i> Montant gagné/perdu (USD)</label>
                            <input type="number" id="amount" class="form-control" step="0.01" required>
                        </div>
                        <div class="form-col">
                            <label for="image"><i class="fas fa-image"></i> Importer une image</label>
                            <input type="file" id="image" class="form-control" accept="image/*">
                            <div class="image-upload-container">
                                <img id="image-preview" class="image-preview" alt="Aperçu de l'image">
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-col">
                            <label for="entry-date"><i class="far fa-calendar-plus"></i> Date d'entrée</label>
                            <input type="date" id="entry-date" class="form-control" required>
                        </div>
                        <div class="form-col">
                            <label for="entry-price"><i class="fas fa-arrow-right"></i> Prix d'entrée</label>
                            <input type="number" id="entry-price" class="form-control" step="0.0001" required>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-col">
                            <label for="exit-date"><i class="far fa-calendar-minus"></i> Date de sortie</label>
                            <input type="date" id="exit-date" class="form-control" required>
                        </div>
                        <div class="form-col">
                            <label for="exit-price"><i class="fas fa-arrow-left"></i> Prix de sortie</label>
                            <input type="number" id="exit-price" class="form-control" step="0.0001" required>
                        </div>
                    </div>
                    
                    <div class="form-actions">
                        <button type="button" class="btn btn-gain" id="btn-gain">
                            <i class="fas fa-trophy"></i>Trade Gagnant
                        </button>
                        <button type="button" class="btn btn-loss" id="btn-loss">
                            <i class="fas fa-times-circle"></i>Trade Perdant
                        </button>
                    </div>
                </form>
            </div>
        </section>
        
        <!-- Trade History Section -->
        <section id="trade-history" class="page-section">
            <div class="container">
                <h2 class="section-title"><i class="fas fa-history"></i>Historique des Trades</h2>
                
                <div class="table-container">
                    <table id="trade-table">
                        <thead>
                            <tr>
                                <th><i class="far fa-calendar"></i> Mois</th>
                                <th><i class="far fa-calendar-alt"></i> Jour</th>
                                <th><i class="fas fa-exchange-alt"></i> Marché</th>
                                <th><i class="fas fa-layer-group"></i> Lots</th>
                                <th><i class="far fa-calendar-plus"></i> Date Entrée</th>
                                <th><i class="fas fa-arrow-right"></i> Prix Entrée</th>
                                <th><i class="far fa-clock"></i> Jours</th>
                                <th><i class="far fa-calendar-minus"></i> Date Sortie</th>
                                <th><i class="fas fa-arrow-left"></i> Prix Sortie</th>
                                <th><i class="far fa-clock"></i> Heure</th>
                                <th><i class="fas fa-chart-line"></i> Tendance</th>
                                <th><i class="fas fa-arrows-alt-v"></i> Position</th>
                                <th><i class="fas fa-lightbulb"></i> Raison</th>
                                <th><i class="fas fa-info-circle"></i> Statut</th>
                                <th><i class="fas fa-money-bill-wave"></i> Gain USD</th>
                                <th><i class="fas fa-shapes"></i> Figure</th>
                                <th><i class="fas fa-image"></i> Photo</th>
                                <th><i class="fas fa-cog"></i> Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <!-- Trade data will be populated by JavaScript -->
                        </tbody>
                    </table>
                </div>
            </div>
        </section>
        
        <!-- Dashboard Section -->
        <section id="dashboard" class="page-section">
            <div class="container">
                <h2 class="section-title"><i class="fas fa-chart-bar"></i>Tableau de Bord Statistique</h2>
                
                <div class="dashboard-insights-grid">
                    <div class="dashboard-insights-card">
                        <i class="fas fa-coins"></i>
                        <div class="dashboard-insights-value positive" id="dashboard-net-profit">$0</div>
                        <div class="dashboard-insights-label">Gain Net</div>
                    </div>
                    <div class="dashboard-insights-card">
                        <i class="fas fa-percentage"></i>
                        <div class="dashboard-insights-value" id="dashboard-win-rate">0%</div>
                        <div class="dashboard-insights-label">Taux de Réussite</div>
                    </div>
                    <div class="dashboard-insights-card">
                        <i class="fas fa-chart-line"></i>
                        <div class="dashboard-insights-value" id="dashboard-monthly-trades">0</div>
                        <div class="dashboard-insights-label">Trades ce mois</div>
                    </div>
                    <div class="dashboard-insights-card">
                        <i class="fas fa-globe"></i>
                        <div class="dashboard-insights-value" id="dashboard-best-market">N/A</div>
                        <div class="dashboard-insights-label">Meilleur marché</div>
                    </div>
                </div>

                <div class="dashboard-charts">
                    <!-- Évolution du capital -->
                    <div class="chart-container grid-2x2">
                        <div class="chart-header">
                            <h2 class="chart-title">1. Évolution du capital</h2>
                        </div>
                        <div class="chart-wrapper">
                            <canvas id="capitalChart"></canvas>
                        </div>
                    </div>

                    <!-- Transactions par jour -->
                    <div class="chart-container">
                        <div class="chart-header">
                            <h2 class="chart-title">2. Transactions par jour</h2>
                        </div>
                        <div class="chart-wrapper">
                            <canvas id="transactionsChart"></canvas>
                        </div>
                    </div>

                    <!-- Gain / Perte par mois -->
                    <div class="chart-container">
                        <div class="chart-header">
                            <h2 class="chart-title">3. Gain / Perte par mois</h2>
                        </div>
                        <div class="chart-wrapper">
                            <canvas id="monthlyGainLossChart"></canvas>
                        </div>
                    </div>

                    <!-- Répartition des gains par marché -->
                    <div class="chart-container">
                        <div class="chart-header">
                            <h2 class="chart-title">4. Répartition des gains par marché</h2>
                        </div>
                        <div class="chart-wrapper">
                            <canvas id="gainsByMarketChart"></canvas>
                        </div>
                    </div>

                    <!-- Top 5 marchés (par gain) -->
                    <div class="chart-container">
                        <div class="chart-header">
                            <h2 class="chart-title">5. Top 5 marchés (par gain)</h2>
                        </div>
                        <div class="chart-wrapper">
                            <canvas id="topMarketsChart"></canvas>
                        </div>
                    </div>

                    <!-- Statut (Gain / Perte) -->
                    <div class="chart-container">
                        <div class="chart-header">
                            <h2 class="chart-title">6. Statut (Gain / Perte)</h2>
                        </div>
                        <div class="chart-wrapper">
                            <canvas id="gainLossStatusChart"></canvas>
                        </div>
                    </div>

                    <!-- Positions Buy vs Sell -->
                    <div class="chart-container">
                        <div class="chart-header">
                            <h2 class="chart-title">7. Positions Buy vs Sell</h2>
                        </div>
                        <div class="chart-wrapper">
                            <canvas id="buySellChart"></canvas>
                        </div>
                    </div>

                    <!-- Répartition par tendance -->
                    <div class="chart-container">
                        <div class="chart-header">
                            <h2 class="chart-title">8. Répartition par tendance</h2>
                        </div>
                        <div class="chart-wrapper">
                            <canvas id="trendDistributionChart"></canvas>
                        </div>
                    </div>

                    <!-- Figures chartistes les plus utilisées -->
                    <div class="chart-container">
                        <div class="chart-header">
                            <h2 class="chart-title">9. Figures chartistes les plus utilisées</h2>
                        </div>
                        <div class="chart-wrapper">
                            <canvas id="chartPatternsChart"></canvas>
                        </div>
                    </div>

                    <!-- Raisons des trades -->
                    <div class="chart-container">
                        <div class="chart-header">
                            <h2 class="chart-title">10. Raisons des trades</h2>
                        </div>
                        <div class="chart-wrapper">
                            <canvas id="tradeReasonsChart"></canvas>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        
        <!-- Admin Panel -->
        <section id="admin-panel" class="page-section">
            <div class="container">
                <h2 class="section-title"><i class="fas fa-cog"></i>Panneau d'Administration</h2>
                
                <div class="admin-panel">
                    <h3 class="admin-title"><i class="fas fa-users"></i>Gestion des Utilisateurs</h3>
                    <div class="table-container">
                        <table class="admin-table">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Email</th>
                                    <th>Prénom</th>
                                    <th>Nom</th>
                                    <th>Créé le</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody id="users-table-body">
                                <tr>
                                    <td>1</td>
                                    <td>trader@example.com</td>
                                    <td>Jean</td>
                                    <td>Dupont</td>
                                    <td>2023-05-15</td>
                                    <td class="admin-actions">
                                        <button class="btn btn-edit btn-warning"><i class="fas fa-edit"></i></button>
                                        <button class="btn btn-delete btn-danger"><i class="fas fa-trash"></i></button>
                                    </td>
                                </tr>
                                <tr>
                                    <td>2</td>
                                    <td>analyst@example.com</td>
                                    <td>Marie</td>
                                    <td>Leroy</td>
                                    <td>2023-07-22</td>
                                    <td class="admin-actions">
                                        <button class="btn btn-edit btn-warning"><i class="fas fa-edit"></i></button>
                                        <button class="btn btn-delete btn-danger"><i class="fas fa-trash"></i></button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                
                <div class="admin-panel">
                    <h3 class="admin-title"><i class="fas fa-exchange-alt"></i>Gestion des Trades</h3>
                    <div class="table-container">
                        <table class="admin-table">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Marché</th>
                                    <th>Date</th>
                                    <th>Position</th>
                                    <th>Montant</th>
                                    <th>Statut</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody id="trades-table-body">
                                <tr>
                                    <td>101</td>
                                    <td>EUR/USD</td>
                                    <td>2023-08-04</td>
                                    <td>Buy</td>
                                    <td class="positive">+$250.00</td>
                                    <td class="status-gain">Gain</td>
                                    <td class="admin-actions">
                                        <button class="btn btn-edit btn-warning"><i class="fas fa-edit"></i></button>
                                        <button class="btn btn-delete btn-danger"><i class="fas fa-trash"></i></button>
                                    </td>
                                </tr>
                                <tr>
                                    <td>102</td>
                                    <td>BTC/USD</td>
                                    <td>2023-08-03</td>
                                    <td>Sell</td>
                                    <td class="negative">-$150.00</td>
                                    <td class="status-loss">Perte</td>
                                    <td class="admin-actions">
                                        <button class="btn btn-edit btn-warning"><i class="fas fa-edit"></i></button>
                                        <button class="btn btn-delete btn-danger"><i class="fas fa-trash"></i></button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                
                <div class="db-panel">
                    <h3 class="admin-title"><i class="fas fa-database"></i>Structure de la Base de Données</h3>
                    <div class="db-structure">
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(255) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    firstname VARCHAR(50),
    lastname VARCHAR(50),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE auth_tokens (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    token VARCHAR(64) NOT NULL,
    expires INT NOT NULL,
    FOREIGN KEY (user_id) REFERENCES users(id)
);

CREATE TABLE trades (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    market VARCHAR(20) NOT NULL,
    month VARCHAR(20) NOT NULL,
    days INT NOT NULL,
    day_of_week VARCHAR(20) NOT NULL,
    timeframe VARCHAR(10) NOT NULL,
    position ENUM('buy', 'sell') NOT NULL,
    trend ENUM('haussière', 'baissière') NOT NULL,
    reason VARCHAR(50) NOT NULL,
    chart_pattern VARCHAR(50) NOT NULL,
    lots DECIMAL(10,2) NOT NULL,
    amount DECIMAL(10,2) NOT NULL,
    entry_date DATE NOT NULL,
    entry_price DECIMAL(12,6) NOT NULL,
    exit_date DATE NOT NULL,
    exit_price DECIMAL(12,6) NOT NULL,
    status ENUM('gain', 'loss') NOT NULL,
    image_data TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id)
);
                    </div>
                </div>
            </div>
        </section>
    </div>

    <!-- Modal for image preview -->
    <div id="image-modal" class="photo-modal">
        <span class="close-modal">&times;</span>
        <img class="modal-content" id="modal-image">
    </div>

    <script>
        // Configuration globale de Chart.js
        Chart.defaults.font.family = "'Segoe UI', Tahoma, Geneva, Verdana, sans-serif";
        Chart.defaults.color = '#a3b1c6';
        Chart.defaults.borderColor = 'rgba(101, 160, 255, 0.1)';
        Chart.defaults.plugins.tooltip.backgroundColor = 'rgba(26, 42, 76, 0.9)';
        Chart.defaults.plugins.legend.labels.boxWidth = 12;

        // Constantes pour les clés de stockage
        const TOKEN_KEY = 'trading_jwt_token';
        const USER_DATA_KEY = 'trading_user_data';
        const TRADES_KEY = 'trading_trades';
        
        // Données de démonstration
        let sampleTrades = [];
        let currentUser = null;

        // Initialiser l'application
        document.addEventListener('DOMContentLoaded', function() {
            // Vérifier l'authentification
            checkAuth();
            
            // Configurer les bascules de mot de passe
            setupPasswordToggles();
            
            // Navigation entre les pages d'authentification
            document.getElementById('show-register').addEventListener('click', function(e) {
                e.preventDefault();
                document.getElementById('login-page').classList.remove('active');
                document.getElementById('register-page').classList.add('active');
            });
            
            document.getElementById('show-login').addEventListener('click', function(e) {
                e.preventDefault();
                document.getElementById('register-page').classList.remove('active');
                document.getElementById('login-page').classList.add('active');
            });
            
            // Gestion de la connexion
            const loginForm = document.getElementById('login-form');
            const loginError = document.getElementById('login-error');
            
            loginForm.addEventListener('submit', function(e) {
                e.preventDefault();
                const email = document.getElementById('login-email').value.trim();
                const password = document.getElementById('login-password').value.trim();
                
                loginError.textContent = '';
                
                // Simuler une requête API
                setTimeout(() => {
                    if (authenticateUser(email, password)) {
                        const token = generateToken(email);
                        localStorage.setItem(TOKEN_KEY, token);
                        
                        // Charger les données utilisateur
                        const userData = JSON.parse(localStorage.getItem(USER_DATA_KEY)) || {};
                        currentUser = userData;
                        
                        // Mettre à jour l'interface
                        document.getElementById('login-page').classList.remove('active');
                        document.getElementById('app-container').classList.add('active');
                        document.getElementById('welcome-user').innerHTML = `<i class="fas fa-user"></i>Bienvenue, ${userData.firstname || 'Trader'}`;
                        
                        // Charger les trades
                        loadTrades();
                    } else {
                        loginError.textContent = 'Identifiants incorrects. Veuillez réessayer.';
                        document.getElementById('login-password').value = '';
                        document.getElementById('login-password').focus();
                    }
                }, 800);
            });
            
            // Gestion de l'inscription
            const registerForm = document.getElementById('register-form');
            const registerError = document.getElementById('register-error');
            
            registerForm.addEventListener('submit', function(e) {
                e.preventDefault();
                const firstname = document.getElementById('register-firstname').value.trim();
                const lastname = document.getElementById('register-lastname').value.trim();
                const email = document.getElementById('register-email').value.trim();
                const password = document.getElementById('register-password').value;
                const confirmPassword = document.getElementById('register-confirm-password').value;
                
                registerError.textContent = '';
                
                // Validation
                const validation = validateRegistration(email, password, confirmPassword);
                if (validation.valid) {
                    // Simuler l'enregistrement dans la base de données
                    const userData = {
                        email,
                        password: hashPassword(password), // Hachage simulé
                        firstname,
                        lastname,
                        createdAt: new Date().toISOString()
                    };
                    
                    localStorage.setItem(USER_DATA_KEY, JSON.stringify(userData));
                    
                    // Afficher le succès
                    registerError.style.color = 'var(--success)';
                    registerError.textContent = 'Compte créé avec succès! Redirection...';
                    
                    // Rediriger après un délai
                    setTimeout(() => {
                        registerForm.reset();
                        document.getElementById('register-page').classList.remove('active');
                        document.getElementById('login-page').classList.add('active');
                        document.getElementById('login-email').value = email;
                    }, 1500);
                } else {
                    registerError.textContent = validation.message;
                }
            });
            
            // Indicateur de force du mot de passe
            document.getElementById('register-password').addEventListener('input', function() {
                const password = this.value;
                const strength = calculatePasswordStrength(password);
                const meter = document.getElementById('password-strength-meter');
                
                meter.style.width = strength.percentage + '%';
                meter.style.backgroundColor = strength.color;
            });
            
            // Navigation dans l'application
            const navLinks = document.querySelectorAll('.nav-link');
            const pageSections = document.querySelectorAll('.page-section');
            
            navLinks.forEach(link => {
                link.addEventListener('click', function(e) {
                    e.preventDefault();
                    const targetPage = this.getAttribute('data-page');
                    
                    navLinks.forEach(link => link.classList.remove('active'));
                    this.classList.add('active');
                    
                    pageSections.forEach(section => {
                        if (section.id === targetPage) {
                            section.classList.add('active');
                        } else if (section.id !== 'app-container') {
                            section.classList.remove('active');
                        }
                    });
                    
                    if (targetPage === 'dashboard') {
                        updateDashboardInsights();
                        initCharts(); // Initialiser les graphiques
                    }
                });
            });
            
            // Déconnexion
            const logoutBtn = document.querySelector('.btn-logout');
            logoutBtn.addEventListener('click', function() {
                localStorage.removeItem(TOKEN_KEY);
                document.getElementById('app-container').classList.remove('active');
                document.getElementById('login-page').classList.add('active');
                document.getElementById('login-email').value = '';
                document.getElementById('login-password').value = '';
                loginError.textContent = '';
            });
            
            // Boutons de formulaire de trade
            document.getElementById('btn-gain').addEventListener('click', function() {
                if (validateTradeForm()) {
                    saveTrade('gain');
                    resetTradeForm();
                    alert('Trade gagnant enregistré avec succès!');
                }
            });
            
            document.getElementById('btn-loss').addEventListener('click', function() {
                if (validateTradeForm()) {
                    saveTrade('loss');
                    resetTradeForm();
                    alert('Trade perdant enregistré avec succès!');
                }
            });
            
            // Initialiser les champs de date
            const today = new Date().toISOString().split('T')[0];
            document.getElementById('entry-date').value = today;
            document.getElementById('exit-date').value = today;
            
            // Prévisualisation d'image
            const imageInput = document.getElementById('image');
            const imagePreview = document.getElementById('image-preview');
            
            imageInput.addEventListener('change', function() {
                const file = this.files[0];
                if (file) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        imagePreview.src = e.target.result;
                        imagePreview.style.display = 'block';
                    }
                    reader.readAsDataURL(file);
                } else {
                    imagePreview.style.display = 'none';
                }
            });
            
            // Modal d'image
            const modal = document.getElementById('image-modal');
            const modalImg = document.getElementById('modal-image');
            const closeModal = document.getElementsByClassName('close-modal')[0];
            
            closeModal.addEventListener('click', function() {
                modal.style.display = 'none';
            });
            
            modal.addEventListener('click', function(e) {
                if (e.target === modal) {
                    modal.style.display = 'none';
                }
            });
        });
        
        // Vérifier l'état d'authentification
        function checkAuth() {
            const token = localStorage.getItem(TOKEN_KEY);
            if (token && isTokenValid(token)) {
                const userData = JSON.parse(localStorage.getItem(USER_DATA_KEY)) || {};
                currentUser = userData;
                
                document.getElementById('login-page').classList.remove('active');
                document.getElementById('app-container').classList.add('active');
                document.getElementById('welcome-user').innerHTML = `<i class="fas fa-user"></i>Bienvenue, ${userData.firstname || 'Trader'}`;
                
                loadTrades();
            }
        }
        
        // Générer un token JWT simulé
        function generateToken(email) {
            const payload = {
                email: email,
                exp: Date.now() + (24 * 60 * 60 * 1000) // Expire dans 24 heures
            };
            return btoa(JSON.stringify(payload));
        }
        
        // Vérifier la validité du token
        function isTokenValid(token) {
            try {
                const payload = JSON.parse(atob(token));
                return payload.exp > Date.now();
            } catch (e) {
                return false;
            }
        }
        
        // Configurer les bascules de mot de passe
        function setupPasswordToggles() {
            document.getElementById('login-password-toggle').addEventListener('click', function() {
                const passwordInput = document.getElementById('login-password');
                const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
                passwordInput.setAttribute('type', type);
                this.classList.toggle('fa-eye');
                this.classList.toggle('fa-eye-slash');
            });
            
            document.getElementById('register-password-toggle').addEventListener('click', function() {
                const passwordInput = document.getElementById('register-password');
                const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
                passwordInput.setAttribute('type', type);
                this.classList.toggle('fa-eye');
                this.classList.toggle('fa-eye-slash');
            });
            
            document.getElementById('confirm-password-toggle').addEventListener('click', function() {
                const passwordInput = document.getElementById('register-confirm-password');
                const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
                passwordInput.setAttribute('type', type);
                this.classList.toggle('fa-eye');
                this.classList.toggle('fa-eye-slash');
            });
        }
        
        // Authentifier l'utilisateur
        function authenticateUser(email, password) {
            const userData = JSON.parse(localStorage.getItem(USER_DATA_KEY));
            if (!userData) return false;
            
            return email === userData.email && verifyPassword(password, userData.password);
        }
        
        // Hacher le mot de passe (simulé)
        function hashPassword(password) {
            // Dans une application réelle, utiliser bcrypt
            return password.split('').reverse().join('') + '_hashed';
        }
        
        // Vérifier le mot de passe (simulé)
        function verifyPassword(password, hashedPassword) {
            return hashPassword(password) === hashedPassword;
        }
        
        // Valider l'inscription
        function validateRegistration(email, password, confirmPassword) {
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailRegex.test(email)) {
                return { valid: false, message: "Veuillez entrer une adresse email valide" };
            }
            
            const strength = calculatePasswordStrength(password);
            if (strength.score < 4) {
                return { valid: false, message: "Le mot de passe est trop faible. Utilisez au moins 12 caractères avec des chiffres, majuscules et caractères spéciaux." };
            }
            
            if (password !== confirmPassword) {
                return { valid: false, message: "Les mots de passe ne correspondent pas" };
            }
            
            const userData = JSON.parse(localStorage.getItem(USER_DATA_KEY));
            if (userData && userData.email === email) {
                return { valid: false, message: "Cet email est déjà enregistré" };
            }
            
            return { valid: true };
        }
        
        // Calculer la force du mot de passe
        function calculatePasswordStrength(password) {
            let score = 0;
            
            if (password.length >= 8) score += 1;
            if (password.length >= 12) score += 1;
            
            if (/[A-Z]/.test(password)) score += 1;
            if (/[a-z]/.test(password)) score += 1;
            if (/[0-9]/.test(password)) score += 1;
            if (/[^A-Za-z0-9]/.test(password)) score += 1;
            
            const percentage = Math.min(100, score * 20);
            
            let color;
            if (score <= 2) color = 'var(--danger)';
            else if (score <= 4) color = 'var(--warning)';
            else color = 'var(--success)';
            
            return { score, percentage, color };
        }
        
        // Valider le formulaire de trade
        function validateTradeForm() {
            const requiredFields = [
                'market', 'month', 'days', 'day-of-week', 'timeframe', 
                'position', 'trend', 'reason', 'chart-pattern',
                'lots', 'amount', 'entry-date', 'entry-price', 'exit-date', 'exit-price'
            ];
            
            let isValid = true;
            
            requiredFields.forEach(fieldId => {
                const field = document.getElementById(fieldId);
                if (!field.value) {
                    isValid = false;
                    field.style.borderColor = 'red';
                } else {
                    field.style.borderColor = '';
                }
            });
            
            if (!isValid) {
                alert('Veuillez remplir tous les champs obligatoires.');
            }
            
            return isValid;
        }
        
        // Sauvegarder un trade
        function saveTrade(status) {
            const imageInput = document.getElementById('image');
            const imagePreview = document.getElementById('image-preview');
            let imageData = null;
            
            if (imageInput.files.length > 0) {
                const file = imageInput.files[0];
                const reader = new FileReader();
                
                reader.onload = function(e) {
                    imageData = e.target.result;
                    createTrade(status, imageData);
                };
                
                reader.readAsDataURL(file);
            } else {
                createTrade(status, null);
            }
        }
        
        // Créer un trade
        function createTrade(status, imageData) {
            const trade = {
                id: Date.now(),
                market: document.getElementById('market').value,
                month: document.getElementById('month').value,
                days: parseInt(document.getElementById('days').value),
                dayOfWeek: document.getElementById('day-of-week').value,
                timeframe: document.getElementById('timeframe').value,
                position: document.getElementById('position').value,
                trend: document.getElementById('trend').value,
                reason: document.getElementById('reason').value,
                chartPattern: document.getElementById('chart-pattern').value,
                lots: parseFloat(document.getElementById('lots').value),
                amount: parseFloat(document.getElementById('amount').value),
                entryDate: document.getElementById('entry-date').value,
                entryPrice: parseFloat(document.getElementById('entry-price').value),
                exitDate: document.getElementById('exit-date').value,
                exitPrice: parseFloat(document.getElementById('exit-price').value),
                status: status,
                imageData: imageData
            };
            
            // Ajouter au tableau des trades
            sampleTrades.push(trade);
            
            // Sauvegarder dans le stockage local
            localStorage.setItem(TRADES_KEY, JSON.stringify(sampleTrades));
            
            // Mettre à jour l'interface
            updateDashboardInsights();
            populateTradeHistory();
        }
        
        // Réinitialiser le formulaire de trade
        function resetTradeForm() {
            document.getElementById('trade-form').reset();
            const today = new Date().toISOString().split('T')[0];
            document.getElementById('entry-date').value = today;
            document.getElementById('exit-date').value = today;
            document.getElementById('image').value = '';
            document.getElementById('image-preview').style.display = 'none';
        }
        
        // Charger les trades
        function loadTrades() {
            const savedTrades = localStorage.getItem(TRADES_KEY);
            if (savedTrades) {
                sampleTrades = JSON.parse(savedTrades);
            }
            
            updateDashboardInsights();
            populateTradeHistory();
        }
        
        // Peupler l'historique des trades
        function populateTradeHistory() {
            const tableBody = document.querySelector('#trade-table tbody');
            tableBody.innerHTML = '';
            
            sampleTrades.forEach(trade => {
                const row = document.createElement('tr');
                
                let imageHTML = 'Aucune';
                if (trade.imageData) {
                    imageHTML = `<img src="${trade.imageData}" alt="Trade chart" class="photo-preview" data-id="${trade.id}">`;
                }
                
                row.innerHTML = `
                    <td>${trade.month}</td>
                    <td>${trade.dayOfWeek}</td>
                    <td>${trade.market}</td>
                    <td>${trade.lots}</td>
                    <td>${trade.entryDate}</td>
                    <td>${trade.entryPrice.toFixed(4)}</td>
                    <td>${trade.days}</td>
                    <td>${trade.exitDate}</td>
                    <td>${trade.exitPrice.toFixed(4)}</td>
                    <td>${trade.timeframe}</td>
                    <td>${trade.trend === 'haussière' ? 'Haussière' : 'Baissière'}</td>
                    <td>${trade.position === 'buy' ? 'Buy' : 'Sell'}</td>
                    <td>${getReasonText(trade.reason)}</td>
                    <td class="${trade.status === 'gain' ? 'status-gain' : 'status-loss'}">
                        ${trade.status === 'gain' ? 'Gain' : 'Perte'}
                    </td>
                    <td class="${trade.amount > 0 ? 'status-gain' : 'status-loss'}">
                        ${trade.amount > 0 ? '+' : ''}${trade.amount.toFixed(2)}
                    </td>
                    <td>${getPatternText(trade.chartPattern)}</td>
                    <td>
                        ${imageHTML}
                    </td>
                    <td>
                        <button class="action-btn btn-edit" data-id="${trade.id}">
                            <i class="fas fa-edit"></i>Modifier
                        </button>
                        <button class="action-btn btn-delete" data-id="${trade.id}">
                            <i class="fas fa-trash-alt"></i>Supprimer
                        </button>
                    </td>
                `;
                
                tableBody.appendChild(row);
            });
            
            // Ajouter des écouteurs d'événements
            document.querySelectorAll('.btn-edit').forEach(btn => {
                btn.addEventListener('click', function() {
                    const tradeId = this.getAttribute('data-id');
                    editTrade(tradeId);
                });
            });
            
            document.querySelectorAll('.btn-delete').forEach(btn => {
                btn.addEventListener('click', function() {
                    const tradeId = this.getAttribute('data-id');
                    deleteTrade(tradeId);
                });
            });
            
            document.querySelectorAll('.photo-preview').forEach(img => {
                img.addEventListener('click', function() {
                    const modal = document.getElementById('image-modal');
                    const modalImg = document.getElementById('modal-image');
                    modalImg.src = this.src;
                    modal.style.display = 'block';
                });
            });
        }
        
        // Modifier un trade
        function editTrade(tradeId) {
            alert(`Modification du trade #${tradeId} - Cette fonctionnalité serait implémentée dans une version complète`);
        }
        
        // Supprimer un trade
        function deleteTrade(tradeId) {
            if (confirm('Voulez-vous vraiment supprimer ce trade?')) {
                const index = sampleTrades.findIndex(trade => trade.id == tradeId);
                if (index !== -1) {
                    sampleTrades.splice(index, 1);
                    localStorage.setItem(TRADES_KEY, JSON.stringify(sampleTrades));
                    
                    updateDashboardInsights();
                    populateTradeHistory();
                    alert('Trade supprimé avec succès!');
                }
            }
        }
        
        // Obtenir le texte de la raison
        function getReasonText(reason) {
            const reasons = {
                'stop-loss': 'Stop Loss',
                'anticipation': 'Anticipation',
                'take-profit': 'Take Profit',
                'retournement': 'Retournement de tendance',
                'money-management': 'Erreur Money Mgmt'
            };
            return reasons[reason] || reason;
        }
        
        // Obtenir le texte du motif
        function getPatternText(pattern) {
            const patterns = {
                'cassure-figure': 'Cassure figure',
                'cassure-range': 'Cassure range',
                'cassure-top-haussier': 'Cassure top haussier',
                'cassure-top-baissier': 'Cassure top baissier',
                'avalement-haussier': 'Avalement haussier',
                'avalement-baissier': 'Avalement baissier'
            };
            return patterns[pattern] || pattern;
        }
        
        // Calculer les insights des trades
        function calculateTradeInsights() {
            if (sampleTrades.length === 0) {
                return {
                    netProfit: 0,
                    winRate: 0,
                    monthlyTrades: 0,
                    bestMarket: "N/A"
                };
            }
            
            const winningTrades = sampleTrades.filter(trade => trade.amount > 0);
            
            const netProfit = sampleTrades.reduce((sum, trade) => sum + trade.amount, 0);
            const winRate = Math.round((winningTrades.length / sampleTrades.length) * 100);
            
            const marketProfits = {};
            sampleTrades.forEach(trade => {
                if (!marketProfits[trade.market]) {
                    marketProfits[trade.market] = 0;
                }
                marketProfits[trade.market] += trade.amount;
            });
            
            let bestMarket = "N/A";
            let bestProfit = -Infinity;
            for (const market in marketProfits) {
                if (marketProfits[market] > bestProfit) {
                    bestMarket = market;
                    bestProfit = marketProfits[market];
                }
            }
            
            // Calculer les trades du mois courant (simulation)
            const currentMonth = new Date().toLocaleString('fr-FR', { month: 'long' });
            const monthlyTrades = sampleTrades.filter(trade => trade.month.toLowerCase() === currentMonth.toLowerCase()).length;
            
            return {
                netProfit,
                winRate,
                bestMarket,
                monthlyTrades
            };
        }
        
        // Mettre à jour les insights du dashboard
        function updateDashboardInsights() {
            const insights = calculateTradeInsights();
            
            document.getElementById('dashboard-net-profit').textContent = 
                `${insights.netProfit >= 0 ? '+' : ''}$${insights.netProfit.toFixed(2)}`;
            document.getElementById('dashboard-net-profit').className = 
                `dashboard-insights-value ${insights.netProfit >= 0 ? 'positive' : 'negative'}`;
                
            document.getElementById('dashboard-win-rate').textContent = `${insights.winRate}%`;
            document.getElementById('dashboard-monthly-trades').textContent = insights.monthlyTrades;
            document.getElementById('dashboard-best-market').textContent = insights.bestMarket;
        }
        
        // Fonctions de calcul pour les graphiques basés sur les données réelles
        function calculateCapitalEvolution() {
            const capitalData = [10000];
            let currentCapital = 10000;
            
            // Trier les trades par date d'entrée
            const sortedTrades = [...sampleTrades].sort((a, b) => 
                new Date(a.entryDate) - new Date(b.entryDate)
            );
            
            sortedTrades.forEach(trade => {
                currentCapital += trade.amount;
                capitalData.push(currentCapital);
            });
            
            return capitalData;
        }
        
        function calculateTransactionsPerDay() {
            const days = ['lundi', 'mardi', 'mercredi', 'jeudi', 'vendredi', 'samedi', 'dimanche'];
            const transactions = [0, 0, 0, 0, 0, 0, 0];
            
            sampleTrades.forEach(trade => {
                const dayIndex = days.indexOf(trade.dayOfWeek.toLowerCase());
                if (dayIndex !== -1) {
                    transactions[dayIndex]++;
                }
            });
            
            return transactions;
        }
        
        function calculateMonthlyGainLoss() {
            const months = ['janvier', 'février', 'mars', 'avril', 'mai', 'juin', 'juillet', 'août', 'septembre', 'octobre', 'novembre', 'décembre'];
            const monthlyData = months.map(() => 0);
            
            sampleTrades.forEach(trade => {
                const monthIndex = months.indexOf(trade.month.toLowerCase());
                if (monthIndex !== -1) {
                    monthlyData[monthIndex] += trade.amount;
                }
            });
            
            return monthlyData;
        }
        
        function calculateGainsByMarket() {
            const marketProfits = {};
            
            sampleTrades.forEach(trade => {
                if (!marketProfits[trade.market]) {
                    marketProfits[trade.market] = 0;
                }
                marketProfits[trade.market] += trade.amount;
            });
            
            // Trier les marchés par profit décroissant
            const sortedMarkets = Object.entries(marketProfits)
                .sort((a, b) => b[1] - a[1]);
            
            return {
                labels: sortedMarkets.map(item => item[0]),
                data: sortedMarkets.map(item => item[1])
            };
        }
        
        function calculateTopMarkets() {
            const marketProfits = {};
            
            sampleTrades.forEach(trade => {
                if (!marketProfits[trade.market]) {
                    marketProfits[trade.market] = 0;
                }
                marketProfits[trade.market] += trade.amount;
            });
            
            // Trier les marchés par profit décroissant et prendre les 5 premiers
            const sortedMarkets = Object.entries(marketProfits)
                .sort((a, b) => b[1] - a[1])
                .slice(0, 5);
            
            return {
                labels: sortedMarkets.map(item => item[0]),
                data: sortedMarkets.map(item => item[1])
            };
        }
        
        function calculateGainLossStatus() {
            const winningTrades = sampleTrades.filter(trade => trade.amount > 0).length;
            const losingTrades = sampleTrades.filter(trade => trade.amount <= 0).length;
            
            return [winningTrades, losingTrades];
        }
        
        function calculateBuySellDistribution() {
            const buyTrades = sampleTrades.filter(trade => trade.position === 'buy').length;
            const sellTrades = sampleTrades.filter(trade => trade.position === 'sell').length;
            
            return [buyTrades, sellTrades];
        }
        
        function calculateTrendDistribution() {
            const bullish = sampleTrades.filter(trade => trade.trend === 'haussière').length;
            const bearish = sampleTrades.filter(trade => trade.trend === 'baissière').length;
            
            return [bullish, bearish];
        }
        
        function calculateChartPatterns() {
            const patterns = {};
            
            sampleTrades.forEach(trade => {
                const pattern = getPatternText(trade.chartPattern);
                if (!patterns[pattern]) {
                    patterns[pattern] = 0;
                }
                patterns[pattern]++;
            });
            
            // Trier par fréquence décroissante
            const sortedPatterns = Object.entries(patterns)
                .sort((a, b) => b[1] - a[1]);
            
            return {
                labels: sortedPatterns.map(item => item[0]),
                data: sortedPatterns.map(item => item[1])
            };
        }
        
        function calculateTradeReasons() {
            const reasons = {};
            
            sampleTrades.forEach(trade => {
                const reason = getReasonText(trade.reason);
                if (!reasons[reason]) {
                    reasons[reason] = 0;
                }
                reasons[reason]++;
            });
            
            // Trier par fréquence décroissante
            const sortedReasons = Object.entries(reasons)
                .sort((a, b) => b[1] - a[1]);
            
            return {
                labels: sortedReasons.map(item => item[0]),
                data: sortedReasons.map(item => item[1])
            };
        }
        
        // Initialiser les graphiques avec les données réelles
        function initCharts() {
            // Évolution du capital
            const capitalData = calculateCapitalEvolution();
            initCapitalChart(capitalData);
            
            // Transactions par jour
            const transactionsData = calculateTransactionsPerDay();
            initTransactionsChart(transactionsData);
            
            // Gain/Perte par mois
            const monthlyGainLoss = calculateMonthlyGainLoss();
            initMonthlyGainLossChart(monthlyGainLoss);
            
            // Répartition des gains par marché
            const gainsByMarket = calculateGainsByMarket();
            initGainsByMarketChart(gainsByMarket.labels, gainsByMarket.data);
            
            // Top 5 marchés par gain
            const topMarkets = calculateTopMarkets();
            initTopMarketsChart(topMarkets.labels, topMarkets.data);
            
            // Statut Gain/Perte
            const gainLossStatus = calculateGainLossStatus();
            initGainLossStatusChart(gainLossStatus);
            
            // Positions Buy vs Sell
            const buySell = calculateBuySellDistribution();
            initBuySellChart(buySell);
            
            // Répartition par tendance
            const trendDistribution = calculateTrendDistribution();
            initTrendDistributionChart(trendDistribution);
            
            // Figures chartistes
            const chartPatterns = calculateChartPatterns();
            initChartPatternsChart(chartPatterns.labels, chartPatterns.data);
            
            // Raisons des trades
            const tradeReasons = calculateTradeReasons();
            initTradeReasonsChart(tradeReasons.labels, tradeReasons.data);
        }
        
        // Initialiser le graphique d'évolution du capital
        function initCapitalChart(capitalData) {
            const capitalCtx = document.getElementById('capitalChart').getContext('2d');
            new Chart(capitalCtx, {
                type: 'line',
                data: {
                    labels: [...Array(capitalData.length).keys()].map(i => `Trade ${i+1}`),
                    datasets: [{
                        label: 'Capital ($)',
                        data: capitalData,
                        borderColor: '#3a86ff',
                        backgroundColor: 'rgba(58, 134, 255, 0.1)',
                        tension: 0.4,
                        fill: true,
                        pointRadius: 4,
                        pointBackgroundColor: '#3a86ff'
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    scales: {
                        y: { beginAtZero: false, grid: { color: 'rgba(101, 160, 255, 0.1)' } },
                        x: { grid: { display: false } }
                    }
                }
            });
        }
        
        // Initialiser le graphique des transactions par jour
        function initTransactionsChart(transactionsData) {
            const transactionsCtx = document.getElementById('transactionsChart').getContext('2d');
            new Chart(transactionsCtx, {
                type: 'bar',
                data: {
                    labels: ['Lun', 'Mar', 'Mer', 'Jeu', 'Ven', 'Sam', 'Dim'],
                    datasets: [{
                        label: 'Transactions',
                        data: transactionsData,
                        backgroundColor: 'rgba(58, 134, 255, 0.7)',
                        borderColor: 'rgba(58, 134, 255, 1)',
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    scales: {
                        y: { beginAtZero: true, grid: { color: 'rgba(101, 160, 255, 0.1)' } },
                        x: { grid: { display: false } }
                    }
                }
            });
        }
        
        // Initialiser le graphique de gain/perte par mois
        function initMonthlyGainLossChart(monthlyGainLoss) {
            const monthlyGainLossCtx = document.getElementById('monthlyGainLossChart').getContext('2d');
            new Chart(monthlyGainLossCtx, {
                type: 'bar',
                data: {
                    labels: ['Jan', 'Fév', 'Mar', 'Avr', 'Mai', 'Juin', 'Juil', 'Août', 'Sep', 'Oct', 'Nov', 'Déc'],
                    datasets: [{
                        label: 'Gain/Perte (€)',
                        data: monthlyGainLoss,
                        backgroundColor: function(context) {
                            const value = context.raw;
                            return value < 0 ? 'rgba(255, 107, 107, 0.7)' : 'rgba(58, 134, 255, 0.7)';
                        },
                        borderColor: function(context) {
                            const value = context.raw;
                            return value < 0 ? 'rgba(255, 107, 107, 1)' : 'rgba(58, 134, 255, 1)';
                        },
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    scales: {
                        y: { grid: { color: 'rgba(101, 160, 255, 0.1)' } },
                        x: { grid: { display: false } }
                    }
                }
            });
        }
        
        // Initialiser la répartition des gains par marché
        function initGainsByMarketChart(labels, data) {
            const gainsByMarketCtx = document.getElementById('gainsByMarketChart').getContext('2d');
            new Chart(gainsByMarketCtx, {
                type: 'pie',
                data: {
                    labels: labels,
                    datasets: [{
                        label: 'Gains (€)',
                        data: data,
                        backgroundColor: [
                            'rgba(58, 134, 255, 0.8)',
                            'rgba(0, 180, 216, 0.8)',
                            'rgba(153, 102, 255, 0.8)',
                            'rgba(255, 206, 86, 0.8)',
                            'rgba(255, 107, 107, 0.8)'
                        ],
                        borderColor: [
                            'rgba(58, 134, 255, 1)',
                            'rgba(0, 180, 216, 1)',
                            'rgba(153, 102, 255, 1)',
                            'rgba(255, 206, 86, 1)',
                            'rgba(255, 107, 107, 1)'
                        ],
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { position: 'right' } }
                }
            });
        }
        
        // Initialiser le top 5 des marchés
        function initTopMarketsChart(labels, data) {
            const topMarketsCtx = document.getElementById('topMarketsChart').getContext('2d');
            new Chart(topMarketsCtx, {
                type: 'bar',
                data: {
                    labels: labels,
                    datasets: [{
                        label: 'Gain (€)',
                        data: data,
                        backgroundColor: 'rgba(153, 102, 255, 0.7)',
                        borderColor: 'rgba(153, 102, 255, 1)',
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    indexAxis: 'y',
                    plugins: { legend: { display: false } },
                    scales: {
                        x: { beginAtZero: true, grid: { color: 'rgba(101, 160, 255, 0.1)' } },
                        y: { grid: { display: false } }
                    }
                }
            });
        }
        
        // Initialiser le statut gain/perte
        function initGainLossStatusChart(gainLossStatus) {
            const gainLossStatusCtx = document.getElementById('gainLossStatusChart').getContext('2d');
            new Chart(gainLossStatusCtx, {
                type: 'doughnut',
                data: {
                    labels: ['Trades Gagnants', 'Trades Perdants'],
                    datasets: [{
                        label: 'Trades',
                        data: gainLossStatus,
                        backgroundColor: [
                            'rgba(58, 134, 255, 0.8)',
                            'rgba(255, 107, 107, 0.8)'
                        ],
                        borderColor: [
                            'rgba(58, 134, 255, 1)',
                            'rgba(255, 107, 107, 1)'
                        ],
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { position: 'right' } }
                }
            });
        }
        
        // Initialiser les positions buy vs sell
        function initBuySellChart(buySell) {
            const buySellCtx = document.getElementById('buySellChart').getContext('2d');
            new Chart(buySellCtx, {
                type: 'pie',
                data: {
                    labels: ['Positions Buy', 'Positions Sell'],
                    datasets: [{
                        label: 'Positions',
                        data: buySell,
                        backgroundColor: [
                            'rgba(0, 180, 216, 0.8)',
                            'rgba(255, 158, 0, 0.8)'
                        ],
                        borderColor: [
                            'rgba(0, 180, 216, 1)',
                            'rgba(255, 158, 0, 1)'
                        ],
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { position: 'right' } }
                }
            });
        }
        
        // Initialiser la répartition par tendance
        function initTrendDistributionChart(trendDistribution) {
            const trendDistributionCtx = document.getElementById('trendDistributionChart').getContext('2d');
            new Chart(trendDistributionCtx, {
                type: 'doughnut',
                data: {
                    labels: ['Tendance haussière', 'Tendance baissière'],
                    datasets: [{
                        label: 'Tendances',
                        data: trendDistribution,
                        backgroundColor: [
                            'rgba(58, 134, 255, 0.8)',
                            'rgba(153, 102, 255, 0.8)'
                        ],
                        borderColor: [
                            'rgba(58, 134, 255, 1)',
                            'rgba(153, 102, 255, 1)'
                        ],
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { position: 'right' } }
                }
            });
        }
        
        // Initialiser les figures chartistes
        function initChartPatternsChart(labels, data) {
            const chartPatternsCtx = document.getElementById('chartPatternsChart').getContext('2d');
            new Chart(chartPatternsCtx, {
                type: 'bar',
                data: {
                    labels: labels,
                    datasets: [{
                        label: 'Utilisations',
                        data: data,
                        backgroundColor: 'rgba(255, 206, 86, 0.7)',
                        borderColor: 'rgba(255, 206, 86, 1)',
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    scales: {
                        y: { beginAtZero: true, grid: { color: 'rgba(101, 160, 255, 0.1)' } },
                        x: { grid: { display: false } }
                    }
                }
            });
        }
        
        // Initialiser les raisons des trades
        function initTradeReasonsChart(labels, data) {
            const tradeReasonsCtx = document.getElementById('tradeReasonsChart').getContext('2d');
            new Chart(tradeReasonsCtx, {
                type: 'bar',
                data: {
                    labels: labels,
                    datasets: [{
                        label: 'Fréquence',
                        data: data,
                        backgroundColor: [
                            'rgba(255, 107, 107, 0.7)',
                            'rgba(58, 134, 255, 0.7)',
                            'rgba(0, 180, 216, 0.7)',
                            'rgba(153, 102, 255, 0.7)',
                            'rgba(255, 206, 86, 0.7)'
                        ],
                        borderColor: [
                            'rgba(255, 107, 107, 1)',
                            'rgba(58, 134, 255, 1)',
                            'rgba(0, 180, 216, 1)',
                            'rgba(153, 102, 255, 1)',
                            'rgba(255, 206, 86, 1)'
                        ],
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    scales: {
                        y: { beginAtZero: true, grid: { color: 'rgba(101, 160, 255, 0.1)' } },
                        x: { grid: { display: false } }
                    }
                }
            });
        }
    </script>
</body>
</html>