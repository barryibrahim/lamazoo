<?php
session_start();

require_once __DIR__ . '/../pages/header.php';

$page = $_GET['page'] ?? 'accueil';

switch ($page) {

    case 'accueil':
        require_once __DIR__ . '/../pages/accueil.php';
        break;

    case 'connexion':
        require_once __DIR__ . '/../pages/connexion.php';
        break;

    case 'role':
        require_once __DIR__ . '/../pages/roles.php';
        break;

    case 'affectation':   
        require_once __DIR__ . '/../pages/affectation.php';
        break;
    case 'droits':
        require_once __DIR__ . '/../pages/droits.php';
        break;
              
    default:
        require_once __DIR__ . '/../pages/404.php';
        break;
}

require_once __DIR__ . '/../pages/footer.php';
