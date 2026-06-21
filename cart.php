<?php
/**
 * Gestion du Panier d'achat - JAA Multiservice
 */
require_once __DIR__ . '/config.php';

$action = isset($_POST['action']) ? sanitize($_POST['action']) : '';

// 1. GESTION DES ACTIONS DU PANIER (POST / AJAX)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $product_id = isset($_POST['product_id']) ? (int)$_POST['product_id'] : 0;
    
    // AJAX: Ajout rapide d'un article
    if ($action === 'add_ajax') {
        header('Content-Type: application/json');
        
        if ($product_id <= 0) {
            echo json_encode(['success' => false, 'message' => 'Identifiant de produit invalide.']);
            exit;
        }
        
        // Ajouter ou incrémenter
        if (isset($_SESSION['cart'][$product_id])) {
            $_SESSION['cart'][$product_id]++;
        } else {
            $_SESSION['cart'][$product_id] = 1;
        }
        
        // Calcul du total des articles dans la session
        $total_qty = array_sum($_SESSION['cart']);
        
        echo json_encode(['success' => true, 'cart_count' => $total_qty]);
        exit;
    }
    
    // Standard: Ajout depuis la page de détails avec quantité
    if ($action === 'add') {
        $quantity = isset($_POST['quantity']) ? (int)$_POST['quantity'] : 1;
        if ($quantity < 1) $quantity = 1;
        
        if ($product_id > 0) {
            if (isset($_SESSION['cart'][$product_id])) {
                $_SESSION['cart'][$product_id] += $quantity;
            } else {
                $_SESSION['cart'][$product_id] = $quantity;
            }
        }
        
        header("Location: " . SITE_URL . "/cart.php");
        exit;
    }
    
    // Standard: Mise à jour des quantités
    if ($action === 'update') {
        $quantities = isset($_POST['quantities']) && is_array($_POST['quantities']) ? $_POST['quantities'] : [];
        foreach ($quantities as $id => $qty) {
            $id = (int)$id;
            $qty = (int)$qty;
            if ($qty <= 0) {
                unset($_SESSION['cart'][$id]);
            } else {
                $_SESSION['cart'][$id] = $qty;
            }
        }
        header("Location: " . SITE_URL . "/cart.php");
        exit;
    }
    
    // Standard: Suppression d'un article
    if ($action === 'delete') {
        if ($product_id > 0) {
            unset($_SESSION['cart'][$product_id]);
        }
        header("Location: " . SITE_URL . "/cart.php");
        exit;
    }
    
    // Simulation de validation de commande
    if ($action === 'checkout') {
        // Vider le panier après commande réussie
        $_SESSION['cart'] = [];
        $_SESSION['order_success'] = true;
        header("Location: " . SITE_URL . "/cart.php");
        exit;
    }
}

// 2. RECUPERATION DES DETAILS DES ARTICLES DU PANIER
$cart_products = [];
$subtotal = 0;

if (count($_SESSION['cart']) > 0) {
    // Transformer les clés de tableau de session en liste d'IDs SQL
    $ids = array_keys($_SESSION['cart']);
    $placeholders = str_repeat('?,', count($ids) - 1) . '?';
    
    try {
        $stmt = $pdo->prepare("SELECT p.*, c.name as category_name 
                               FROM products p 
                               LEFT JOIN categories c ON p.category_id = c.id 
                               WHERE p.id IN ($placeholders)");
        $stmt->execute($ids);
        $products_data = $stmt->fetchAll();
        
        // Assemblage des quantités et calcul des sous-totaux
        foreach ($products_data as $product) {
            $id = $product['id'];
            $qty = $_SESSION['cart'][$id];
            $item_total = $product['price'] * $qty;
            $subtotal += $item_total;
            
            $product['qty'] = $qty;
            $product['total'] = $item_total;
            $cart_products[] = $product;
        }
    } catch (PDOException $e) {
        // En cas d'erreur de base de données
        $cart_products = [];
    }
}

$page_title = "Mon Panier";
require_once __DIR__ . '/includes/header.php';
?>

    <main class="container" style="margin-top: 48px; margin-bottom: 64px; min-height: 60vh;">
        <h1 class="section-title"><i class="fa-solid fa-cart-shopping" style="color: var(--accent); margin-right: 12px;"></i>Mon Panier d'Achat</h1>

        <!-- Notification de succès de commande simulée -->
        <?php if (isset($_SESSION['order_success']) && $_SESSION['order_success'] === true): ?>
            <?php unset($_SESSION['order_success']); ?>
            <div class="alert alert-success">
                <i class="fa-solid fa-circle-check" style="font-size: 1.5rem;"></i>
                <div>
                    <strong>Commande validée avec succès !</strong><br>
                    Merci pour votre achat chez JAA Multiservice. Nous allons préparer votre commande et vous contacter très prochainement.
                </div>
            </div>
        <?php endif; ?>

        <?php if (count($cart_products) > 0): ?>
            <!-- Formulaire global du panier -->
            <form action="cart.php" method="POST">
                <input type="hidden" name="action" value="update">
                
                <div class="cart-table-wrapper">
                    <table class="cart-table">
                        <thead>
                            <tr>
                                <th>Article</th>
                                <th>Prix</th>
                                <th>Quantité</th>
                                <th>Total</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($cart_products as $item): ?>
                                <tr>
                                    <td>
                                        <div class="cart-product-cell">
                                            <img src="<?php echo htmlspecialchars($item['image_url']); ?>" alt="<?php echo htmlspecialchars($item['name']); ?>" class="cart-product-img">
                                            <div>
                                                <span class="product-cat" style="font-size: 0.75rem;"><?php echo htmlspecialchars($item['category_name']); ?></span>
                                                <h4 style="font-family: var(--font-heading); color: var(--primary); margin: 4px 0; font-size: 1rem;">
                                                    <a href="product.php?id=<?php echo $item['id']; ?>"><?php echo htmlspecialchars($item['name']); ?></a>
                                                </h4>
                                            </div>
                                        </div>
                                    </td>
                                    <td style="font-weight: 600;"><?php echo formatPrice($item['price']); ?></td>
                                    <td>
                                        <input type="number" name="quantities[<?php echo $item['id']; ?>]" value="<?php echo $item['qty']; ?>" min="1" max="100" class="cart-qty-input" onchange="this.form.submit();">
                                    </td>
                                    <td style="font-weight: 700; color: var(--primary);"><?php echo formatPrice($item['total']); ?></td>
                                    <td>
                                        <!-- Bouton pour supprimer l'article -->
                                        <button type="submit" name="action" value="delete" onclick="document.getElementsByName('product_id')[0].value = <?php echo $item['id']; ?>; return true;" class="btn btn-secondary" style="padding: 8px 12px; color: var(--danger); border-color: rgba(239, 68, 68, 0.2);">
                                            <i class="fa-regular fa-trash-can"></i>
                                        </button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <!-- Champ caché pour stocker l'identifiant du produit à supprimer si besoin -->
                <input type="hidden" name="product_id" value="0">
            </form>

            <!-- Résumé et Caisse -->
            <div class="cart-summary">
                <h3 style="font-family: var(--font-heading); color: var(--primary); margin-bottom: 20px; border-bottom: 1px solid var(--border-color); padding-bottom: 12px;">Résumé de la commande</h3>
                <div class="summary-row">
                    <span>Sous-total</span>
                    <span style="font-weight: 600;"><?php echo formatPrice($subtotal); ?></span>
                </div>
                <div class="summary-row">
                    <span>Frais de livraison</span>
                    <span style="color: var(--success); font-weight: 600;">Gratuit</span>
                </div>
                <div class="summary-row total">
                    <span>Total</span>
                    <span><?php echo formatPrice($subtotal); ?></span>
                </div>

                <!-- Simulation de validation -->
                <form action="cart.php" method="POST" style="margin-top: 24px;">
                    <input type="hidden" name="action" value="checkout">
                    <button type="submit" class="btn btn-accent" style="width: 100%; padding: 14px; font-size: 1.05rem;">
                        <i class="fa-solid fa-credit-card"></i> Valider ma commande
                    </button>
                </form>
                
                <a href="<?php echo SITE_URL; ?>" style="display: block; text-align: center; margin-top: 16px; font-size: 0.9rem; font-weight: 600; color: var(--accent);">
                    <i class="fa-solid fa-arrow-left"></i> Continuer mes achats
                </a>
            </div>
        <?php else: ?>
            <!-- Panier vide -->
            <div style="text-align: center; padding: 80px 24px; background: white; border-radius: var(--radius-md); border: 1px solid var(--border-color); box-shadow: var(--shadow-sm);">
                <i class="fa-solid fa-cart-shopping" style="font-size: 4rem; color: var(--text-muted); margin-bottom: 24px; opacity: 0.5;"></i>
                <h2 style="font-family: var(--font-heading); color: var(--primary); margin-bottom: 8px;">Votre panier est actuellement vide</h2>
                <p style="color: var(--text-muted); margin-bottom: 32px;">Découvrez nos articles tendances et ajoutez-les à votre sélection !</p>
                <a href="<?php echo SITE_URL; ?>" class="btn btn-accent"><i class="fa-solid fa-house"></i> Retourner à l'accueil</a>
            </div>
        <?php endif; ?>
    </main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
