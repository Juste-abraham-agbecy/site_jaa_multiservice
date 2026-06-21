<?php
/**
 * Page de Catégorie - JAA Multiservice
 */
require_once __DIR__ . '/config.php';

// Récupération de la catégorie via le slug
$current_cat_slug = isset($_GET['slug']) ? sanitize($_GET['slug']) : '';

try {
    $stmt = $pdo->prepare("SELECT * FROM categories WHERE slug = ?");
    $stmt->execute([$current_cat_slug]);
    $category = $stmt->fetch();
    
    if (!$category) {
        // Redirection si la catégorie n'existe pas
        header("Location: " . SITE_URL);
        exit;
    }
} catch (PDOException $e) {
    die("Erreur de base de données : " . $e->getMessage());
}

$page_title = $category['name'];
require_once __DIR__ . '/includes/header.php';

// Filtres et Recherche
$search = isset($_GET['search']) ? sanitize($_GET['search']) : '';
$sort = isset($_GET['sort']) ? sanitize($_GET['sort']) : 'latest';

// Construction de la requête SQL de filtrage
$sql = "SELECT p.*, c.name as category_name 
        FROM products p 
        LEFT JOIN categories c ON p.category_id = c.id 
        WHERE p.category_id = :category_id";
        
if (!empty($search)) {
    $sql .= " AND (p.name LIKE :search OR p.description LIKE :search)";
}

switch ($sort) {
    case 'price_asc':
        $sql .= " ORDER BY p.price ASC";
        break;
    case 'price_desc':
        $sql .= " ORDER BY p.price DESC";
        break;
    case 'latest':
    default:
        $sql .= " ORDER BY p.id DESC";
        break;
}

try {
    $stmt = $pdo->prepare($sql);
    $params = ['category_id' => $category['id']];
    
    if (!empty($search)) {
        $params['search'] = '%' . $search . '%';
    }
    
    $stmt->execute($params);
    $products = $stmt->fetchAll();
} catch (PDOException $e) {
    $products = [];
}
?>

    <main class="container" style="margin-top: 48px; margin-bottom: 64px; min-height: 60vh;">
        <!-- Titre Catégorie -->
        <h1 class="section-title">
            <i class="fa-solid <?php echo htmlspecialchars($category['icon']); ?>" style="color: var(--accent); margin-right: 12px;"></i>
            <?php echo htmlspecialchars($category['name']); ?>
        </h1>
        
        <!-- Section Filtres -->
        <div style="background: white; border: 1px solid var(--border-color); border-radius: var(--radius-md); padding: 20px; margin-bottom: 32px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 16px; box-shadow: var(--shadow-sm);">
            <!-- Recherche -->
            <form method="GET" action="category.php" style="display: flex; gap: 8px; flex-grow: 1; max-width: 400px;">
                <input type="hidden" name="slug" value="<?php echo htmlspecialchars($current_cat_slug); ?>">
                <input type="text" name="search" placeholder="Rechercher un article..." value="<?php echo htmlspecialchars($search); ?>" class="form-control" style="padding: 8px 12px; font-size: 0.95rem;">
                <button type="submit" class="btn btn-primary" style="padding: 8px 16px;"><i class="fa-solid fa-magnifying-glass"></i></button>
            </form>

            <!-- Tri -->
            <div style="display: flex; align-items: center; gap: 8px;">
                <label for="sort" style="font-weight: 600; font-size: 0.9rem; color: var(--text-muted);">Trier par :</label>
                <select id="sort" onchange="location = this.value;" class="form-control" style="padding: 8px 12px; font-size: 0.95rem; width: auto; cursor: pointer;">
                    <option value="category.php?slug=<?php echo $current_cat_slug; ?>&search=<?php echo urlencode($search); ?>&sort=latest" <?php echo $sort == 'latest' ? 'selected' : ''; ?>>Nouveautés</option>
                    <option value="category.php?slug=<?php echo $current_cat_slug; ?>&search=<?php echo urlencode($search); ?>&sort=price_asc" <?php echo $sort == 'price_asc' ? 'selected' : ''; ?>>Prix croissants</option>
                    <option value="category.php?slug=<?php echo $current_cat_slug; ?>&search=<?php echo urlencode($search); ?>&sort=price_desc" <?php echo $sort == 'price_desc' ? 'selected' : ''; ?>>Prix décroissants</option>
                </select>
            </div>
        </div>

        <!-- Grille de Produits -->
        <?php if (count($products) > 0): ?>
            <div class="products-grid">
                <?php foreach ($products as $product): ?>
                    <div class="product-card">
                        <div class="product-img-wrapper">
                            <?php if ($product['is_featured']): ?>
                                <span class="product-badge">Populaire</span>
                            <?php endif; ?>
                            <a href="<?php echo SITE_URL; ?>/product.php?id=<?php echo $product['id']; ?>">
                                <img src="<?php echo htmlspecialchars($product['image_url']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
                            </a>
                        </div>
                        <div class="product-info">
                            <span class="product-cat"><?php echo htmlspecialchars($product['category_name']); ?></span>
                            <a href="<?php echo SITE_URL; ?>/product.php?id=<?php echo $product['id']; ?>" class="product-name">
                                <?php echo htmlspecialchars($product['name']); ?>
                            </a>
                            <div class="product-bottom">
                                <span class="product-price"><?php echo formatPrice($product['price']); ?></span>
                                <button class="btn-add-cart js-add-to-cart" data-product-id="<?php echo $product['id']; ?>" title="Ajouter au panier">
                                    <i class="fa-solid fa-cart-plus"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div style="text-align: center; padding: 64px 24px; background: white; border-radius: var(--radius-md); border: 1px solid var(--border-color); box-shadow: var(--shadow-sm);">
                <i class="fa-solid fa-box-open" style="font-size: 3rem; color: var(--text-muted); margin-bottom: 16px;"></i>
                <h3 style="font-family: var(--font-heading); color: var(--primary); margin-bottom: 8px;">Aucun article trouvé</h3>
                <p style="color: var(--text-muted);">Essayez de modifier votre recherche ou revenez plus tard.</p>
                <a href="<?php echo SITE_URL; ?>/category.php?slug=<?php echo $current_cat_slug; ?>" class="btn btn-primary" style="margin-top: 24px;">Voir tous les articles</a>
            </div>
        <?php endif; ?>
    </main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
