<?php
/**
 * Tableau de Bord Admin - JAA Multiservice
 */
require_once __DIR__ . '/../config.php';

// Vérification de connexion
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: login.php");
    exit;
}

// Gestion de la déconnexion
if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: login.php");
    exit;
}

$success_message = '';
$error_message = '';

// Récupération des catégories pour le formulaire d'ajout
try {
    $stmt = $pdo->query("SELECT * FROM categories ORDER BY id ASC");
    $categories = $stmt->fetchAll();
} catch (PDOException $e) {
    $categories = [];
}

// --- GESTION DES ACTIONS (AJOUT ET SUPPRESSION) ---
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = isset($_POST['action']) ? sanitize($_POST['action']) : '';
    
    // 1. AJOUT DE PRODUIT
    if ($action === 'add') {
        $name = sanitize($_POST['name']);
        $description = sanitize($_POST['description']);
        $price = (float)$_POST['price'];
        $category_id = (int)$_POST['category_id'];
        $is_featured = isset($_POST['is_featured']) ? 1 : 0;
        $image_url = sanitize($_POST['image_url']);
        
        $upload_error = '';
        
        // Gestion de l'upload d'image si un fichier est fourni
        if (isset($_FILES['image_file']) && $_FILES['image_file']['error'] !== UPLOAD_ERR_NO_FILE) {
            if ($_FILES['image_file']['error'] !== UPLOAD_ERR_OK) {
                switch ($_FILES['image_file']['error']) {
                    case UPLOAD_ERR_INI_SIZE:
                        $upload_error = 'Le fichier image est trop volumineux (dépasse la limite autorisée par PHP).';
                        break;
                    case UPLOAD_ERR_CANT_WRITE:
                        $upload_error = 'Erreur d\'écriture sur le disque (problème de droits/permissions du dossier uploads).';
                        break;
                    default:
                        $upload_error = 'Erreur d\'upload (Code d\'erreur PHP : ' . $_FILES['image_file']['error'] . ').';
                        break;
                }
            } else {
                $file_tmp = $_FILES['image_file']['tmp_name'];
                $file_name = basename($_FILES['image_file']['name']);
                // Nettoyage du nom de fichier
                $file_name = preg_replace("/[^A-Za-z0-9\.\-_]/", '', $file_name);
                
                // Dossier de destination
                $upload_dir = __DIR__ . '/../uploads/';
                if (!is_dir($upload_dir)) {
                    if (!mkdir($upload_dir, 0755, true)) {
                        $upload_error = 'Impossible de créer le dossier "uploads/". Vérifiez les permissions de votre serveur.';
                    }
                }
                
                if (empty($upload_error)) {
                    $file_dest = $upload_dir . time() . '_' . $file_name;
                    if (move_uploaded_file($file_tmp, $file_dest)) {
                        // Utiliser le chemin relatif pour l'image
                        $image_url = SITE_URL . '/uploads/' . time() . '_' . $file_name;
                    } else {
                        $upload_error = 'Échec du déplacement du fichier temporaire vers le dossier uploads.';
                    }
                }
            }
        }
        
        // Validation des champs
        if (empty($name) || empty($description) || $price <= 0 || empty($image_url) || $category_id <= 0) {
            $error_message = 'Veuillez remplir correctement tous les champs obligatoires (nom, description, prix, catégorie).';
            if (!empty($upload_error)) {
                $error_message .= '<br><strong>Erreur d\'image :</strong> ' . $upload_error;
            } elseif (empty($image_url)) {
                $error_message .= '<br><strong>Erreur d\'image :</strong> Vous devez fournir une URL d\'image ou téléverser un fichier image valide.';
            }
        } else {
            try {
                $stmt = $pdo->prepare("INSERT INTO products (name, description, price, image_url, category_id, is_featured) 
                                       VALUES (?, ?, ?, ?, ?, ?)");
                $stmt->execute([$name, $description, $price, $image_url, $category_id, $is_featured]);
                $success_message = 'Le produit a été ajouté avec succès !';
            } catch (PDOException $e) {
                $error_message = 'Erreur lors de l\'ajout en base de données : ' . $e->getMessage();
            }
        }
    }
    
    // 2. SUPPRESSION DE PRODUIT
    if ($action === 'delete') {
        $product_id = (int)$_POST['product_id'];
        if ($product_id > 0) {
            try {
                $stmt = $pdo->prepare("DELETE FROM products WHERE id = ?");
                $stmt->execute([$product_id]);
                $success_message = 'Le produit a été supprimé avec succès !';
            } catch (PDOException $e) {
                $error_message = 'Erreur lors de la suppression du produit : ' . $e->getMessage();
            }
        }
    }
}

// --- RECUPERATION DE LA LISTE DES PRODUITS ---
try {
    $stmt = $pdo->query("SELECT p.*, c.name as category_name 
                         FROM products p 
                         LEFT JOIN categories c ON p.category_id = c.id 
                         ORDER BY p.id DESC");
    $products = $stmt->fetchAll();
} catch (PDOException $e) {
    $products = [];
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administration Dashboard - JAA Multiservice</title>
    <!-- FontAwesome pour les icônes -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- CSS principal -->
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

    <div class="admin-layout">
        <!-- Barre Latérale (Sidebar) -->
        <aside class="admin-sidebar">
            <h2>JAA Admin</h2>
            <div style="margin-bottom: 24px; font-size: 0.9rem; color: rgba(255,255,255,0.7);">
                Connecté en tant que : <br>
                <strong style="color: white;"><?php echo htmlspecialchars($_SESSION['admin_user']); ?></strong>
            </div>
            
            <nav class="admin-nav">
                <a href="dashboard.php" class="admin-nav-link active">
                    <i class="fa-solid fa-boxes-stacked"></i> Produits
                </a>
                <a href="../index.php" class="admin-nav-link" target="_blank">
                    <i class="fa-solid fa-earth-americas"></i> Voir le site
                </a>
                <a href="dashboard.php?logout=1" class="admin-nav-link" style="margin-top: 40px; color: #f87171;">
                    <i class="fa-solid fa-right-from-bracket"></i> Déconnexion
                </a>
            </nav>
        </aside>

        <!-- Contenu Principal -->
        <main class="admin-content">
            <div class="admin-header">
                <h1 style="font-family: var(--font-heading); color: var(--primary);">Gestion des Articles</h1>
                <div style="font-size: 0.95rem; color: var(--text-muted);">
                    Total : <strong><?php echo count($products); ?></strong> produit(s)
                </div>
            </div>

            <!-- Messages de statut -->
            <?php if (!empty($success_message)): ?>
                <div class="alert alert-success">
                    <i class="fa-solid fa-circle-check"></i> <?php echo $success_message; ?>
                </div>
            <?php endif; ?>

            <?php if (!empty($error_message)): ?>
                <div class="alert alert-danger">
                    <i class="fa-solid fa-triangle-exclamation"></i> <?php echo $error_message; ?>
                </div>
            <?php endif; ?>

            <!-- Formulaire d'Ajout de Produit -->
            <div style="background: white; border-radius: var(--radius-md); padding: 28px; margin-bottom: 40px; box-shadow: var(--shadow-sm); border: 1px solid var(--border-color);">
                <h2 style="font-family: var(--font-heading); color: var(--primary); margin-bottom: 20px; font-size: 1.3rem;">Ajouter un nouvel article</h2>
                
                <form action="dashboard.php" method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="action" value="add">
                    
                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px;">
                        <!-- Nom -->
                        <div class="form-group">
                            <label for="name">Nom du produit *</label>
                            <input type="text" id="name" name="name" class="form-control" placeholder="ex: Basket Nike Air" required>
                        </div>
                        
                        <!-- Catégorie -->
                        <div class="form-group">
                            <label for="category_id">Catégorie *</label>
                            <select id="category_id" name="category_id" class="form-control" required>
                                <option value="">Choisir...</option>
                                <?php foreach ($categories as $cat): ?>
                                    <option value="<?php echo $cat['id']; ?>"><?php echo htmlspecialchars($cat['name']); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <!-- Prix -->
                        <div class="form-group">
                            <label for="price">Prix (€) *</label>
                            <input type="number" id="price" name="price" step="0.01" min="0.01" class="form-control" placeholder="ex: 89.99" required>
                        </div>
                    </div>

                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin-top: 10px;">
                        <!-- URL d'image existante -->
                        <div class="form-group">
                            <label for="image_url">URL de l'image (Optionnel si fichier choisi)</label>
                            <input type="url" id="image_url" name="image_url" class="form-control" placeholder="https://image-exemple.com/photo.jpg">
                        </div>

                        <!-- Fichier image à uploader -->
                        <div class="form-group">
                            <label for="image_file">Ou uploader un fichier image</label>
                            <input type="file" id="image_file" name="image_file" accept="image/*" class="form-control">
                        </div>
                        
                        <!-- Article Vedette (Slider) -->
                        <div class="form-group" style="display: flex; align-items: center; gap: 10px; padding-top: 36px;">
                            <input type="checkbox" id="is_featured" name="is_featured" style="width: 20px; height: 20px; cursor: pointer;">
                            <label for="is_featured" style="margin-bottom: 0; cursor: pointer; font-weight: 600;">Mettre en vedette (Slider d'accueil)</label>
                        </div>
                    </div>

                    <!-- Description -->
                    <div class="form-group" style="margin-top: 16px;">
                        <label for="description">Description de l'article *</label>
                        <textarea id="description" name="description" rows="4" class="form-control" placeholder="Saisissez la description complète de l'article..." required></textarea>
                    </div>

                    <button type="submit" class="btn btn-accent" style="margin-top: 10px; padding: 12px 24px;">
                        <i class="fa-solid fa-circle-plus"></i> Ajouter l'article
                    </button>
                </form>
            </div>

            <!-- Liste des produits existants -->
            <div class="admin-table-wrapper">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Image</th>
                            <th>Nom</th>
                            <th>Catégorie</th>
                            <th>Prix</th>
                            <th>Vedette</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($products) > 0): ?>
                            <?php foreach ($products as $prod): ?>
                                <tr>
                                    <td>
                                        <img src="<?php echo htmlspecialchars($prod['image_url']); ?>" alt="<?php echo htmlspecialchars($prod['name']); ?>" class="admin-thumb">
                                    </td>
                                    <td style="font-weight: 600; color: var(--primary);"><?php echo htmlspecialchars($prod['name']); ?></td>
                                    <td><?php echo htmlspecialchars($prod['category_name']); ?></td>
                                    <td style="font-weight: 700;"><?php echo formatPrice($prod['price']); ?></td>
                                    <td>
                                        <?php if ($prod['is_featured']): ?>
                                            <span style="background-color: var(--accent-light); color: var(--accent); padding: 4px 8px; border-radius: 4px; font-size: 0.8rem; font-weight: 700;">Oui</span>
                                        <?php else: ?>
                                            <span style="background-color: #f1f5f9; color: var(--text-muted); padding: 4px 8px; border-radius: 4px; font-size: 0.8rem;">Non</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <!-- Action de Suppression -->
                                        <form action="dashboard.php" method="POST" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cet article ?');" style="display: inline-block;">
                                            <input type="hidden" name="action" value="delete">
                                            <input type="hidden" name="product_id" value="<?php echo $prod['id']; ?>">
                                            <button type="submit" class="btn btn-danger" style="padding: 8px 12px; font-size: 0.85rem;">
                                                <i class="fa-regular fa-trash-can"></i> Supprimer
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" style="text-align: center; padding: 40px; color: var(--text-muted);">
                                    Aucun article dans la base de données. Ajoutez-en un ci-dessus !
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>

</body>
</html>
