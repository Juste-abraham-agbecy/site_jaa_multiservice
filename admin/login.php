<?php
/**
 * Connexion Administration - JAA Multiservice
 */
require_once __DIR__ . '/../config.php';

// Si déjà connecté, redirection vers le tableau de bord
if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
    header("Location: dashboard.php");
    exit;
}

$error_message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = sanitize($_POST['username']);
    $password = sanitize($_POST['password']);
    
    if (empty($username) || empty($password)) {
        $error_message = 'Veuillez remplir tous les champs.';
    } else {
        try {
            // Recherche de l'admin dans la base de données
            $stmt = $pdo->prepare("SELECT * FROM admins WHERE username = ?");
            $stmt->execute([$username]);
            $admin = $stmt->fetch();
            
            if ($admin && password_verify($password, $admin['password'])) {
                // Connexion réussie
                $_SESSION['admin_logged_in'] = true;
                $_SESSION['admin_user'] = $admin['username'];
                
                header("Location: dashboard.php");
                exit;
            } else {
                $error_message = 'Identifiants incorrects.';
            }
        } catch (PDOException $e) {
            $error_message = 'Erreur serveur : ' . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion Administration - JAA Multiservice</title>
    <!-- FontAwesome pour les icônes -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- CSS principal -->
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="admin-login-body">

    <div class="admin-login-card">
        <div style="text-align: center; margin-bottom: 24px;">
            <a href="../index.php" style="font-family: var(--font-heading); font-size: 1.8rem; font-weight: 800; color: var(--primary); display: inline-flex; align-items: center; gap: 8px;">
                <i class="fa-solid fa-store" style="color: var(--accent);"></i>
                JAA <span>Multiservice</span>
            </a>
            <p style="color: var(--text-muted); margin-top: 8px; font-size: 0.9rem;">Espace Administration</p>
        </div>

        <?php if (!empty($error_message)): ?>
            <div class="alert alert-danger" style="padding: 12px 16px; font-size: 0.9rem; margin-bottom: 20px;">
                <i class="fa-solid fa-triangle-exclamation"></i> <?php echo $error_message; ?>
            </div>
        <?php endif; ?>

        <form action="login.php" method="POST">
            <div class="form-group">
                <label for="username">Nom d'utilisateur</label>
                <div style="position: relative;">
                    <i class="fa-regular fa-user" style="position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: var(--text-muted);"></i>
                    <input type="text" id="username" name="username" class="form-control" placeholder="Entrez votre identifiant" style="padding-left: 40px;" required>
                </div>
            </div>

            <div class="form-group">
                <label for="password">Mot de passe</label>
                <div style="position: relative;">
                    <i class="fa-solid fa-lock" style="position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: var(--text-muted);"></i>
                    <input type="password" id="password" name="password" class="form-control" placeholder="Entrez votre mot de passe" style="padding-left: 40px;" required>
                </div>
            </div>

            <button type="submit" class="btn btn-accent" style="width: 100%; padding: 14px; font-size: 1.05rem; margin-top: 10px;">
                <i class="fa-solid fa-right-to-bracket"></i> Se connecter
            </button>
        </form>

        <a href="../index.php" style="display: block; text-align: center; margin-top: 24px; font-size: 0.9rem; font-weight: 500; color: var(--text-muted);">
            <i class="fa-solid fa-arrow-left"></i> Retourner au site
        </a>
    </div>

</body>
</html>
