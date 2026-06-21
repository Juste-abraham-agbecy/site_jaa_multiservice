-- Initialisation de la base de données JAA Multiservice

CREATE DATABASE IF NOT EXISTS jaa_multiservice DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE jaa_multiservice;

-- Table des catégories
CREATE TABLE IF NOT EXISTS categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    slug VARCHAR(255) NOT NULL UNIQUE,
    icon VARCHAR(100) NOT NULL
) ENGINE=InnoDB;

-- Table des produits
CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    description TEXT NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    image_url VARCHAR(500) NOT NULL,
    category_id INT NOT NULL,
    is_featured BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Table des administrateurs
CREATE TABLE IF NOT EXISTS admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Insertion des catégories
INSERT INTO categories (id, name, slug, icon) VALUES
(1, 'Chaussures', 'chaussures', 'fa-shoe-prints'),
(2, 'Sacs', 'sacs', 'fa-bag-shopping'),
(3, 'Mode Homme', 'mode-homme', 'fa-user-tie'),
(4, 'Mode Femme', 'mode-femme', 'fa-person-dress'),
(5, 'Mode Enfant', 'mode-enfant', 'fa-child'),
(6, 'Électroménager', 'electromenager', 'fa-plug-circle-bolt'),
(7, 'Autres', 'autres', 'fa-circle-ellipsis')
ON DUPLICATE KEY UPDATE name=VALUES(name), slug=VALUES(slug), icon=VALUES(icon);

-- Insertion de l'administrateur par défaut (admin / admin123)
-- Hash de "admin123" généré via password_hash()
INSERT INTO admins (id, username, password) VALUES
(1, 'admin', '$2y$10$XdbL8Gsnc2VlZ/Dk.bK69.J/jQz/tV42h4Z1J5U75C417O79mK12y')
ON DUPLICATE KEY UPDATE password=VALUES(password);

-- Insertion de produits fictifs
INSERT INTO products (name, description, price, image_url, category_id, is_featured) VALUES
-- Chaussures
('Baskets Urban Style Red', 'Des baskets confortables au design moderne et épuré. Idéales pour le quotidien et les activités sportives légères. Tige respirante et semelle ultra-amortissante.', 75.00, 'https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=800', 1, 1),
('Mocassins Classiques Cuir', 'Mocassins élégants en cuir véritable pour homme. Confortables et souples, parfaits pour les réunions professionnelles ou les événements formels.', 110.00, 'https://images.unsplash.com/photo-1549298916-b41d501d3772?w=800', 1, 0),
('Baskets Confort Trail', 'Baskets de running conçues pour le plein air. Semelle crantée anti-dérapante pour une adhérence optimale sur tous types de sols.', 85.00, 'https://images.unsplash.com/photo-1539185441755-769473a23570?w=800', 1, 0),

-- Sacs
('Sac à main Luxe Cuir Rouge', 'Un sac à main d''exception en cuir italien rouge verni. Compartiment principal spacieux avec fermeture zippée et détails dorés.', 180.00, 'https://images.unsplash.com/photo-1584917865442-de89df76afd3?w=800', 2, 1),
('Sac à dos Aventure Marron', 'Sac à dos robuste et imperméable en toile de coton ciré et finitions en cuir. Idéal pour les randonnées ou les trajets urbains quotidiens.', 95.00, 'https://images.unsplash.com/photo-1553062407-98eeb64c6a62?w=800', 2, 0),
('Sac à main Vintage Noir', 'Sac bandoulière rétro noir en cuir grainé. Un classique indémodable qui s''associe avec toutes vos tenues.', 120.00, 'https://images.unsplash.com/photo-1590874103328-eac38a683ce7?w=800', 2, 0),

-- Mode Homme
('Veste Blazer Casual Slim', 'Blazer moderne ajusté pour homme. Textile léger et respirant, parfait pour un look chic décontracté.', 130.00, 'https://images.unsplash.com/photo-1617137968427-85924c800a22?w=800', 3, 1),
('Veste en Jean Classic Blue', 'Veste en denim haut de gamme. Coupe classique intemporelle, poches à rabat sur la poitrine. Un essentiel du vestiaire masculin.', 70.00, 'https://images.unsplash.com/photo-1505022610485-0249ba5b3675?w=800', 3, 0),

-- Mode Femme
('Robe de Soirée Scarlet', 'Une robe de cocktail d''un rouge éclatant, coupe ajustée avec élégant décolleté dans le dos. Tissu fluide de haute qualité.', 150.00, 'https://images.unsplash.com/photo-1595777457583-95e059d581b8?w=800', 4, 1),
('Manteau d''Hiver Cachemire', 'Manteau long ceinturé en laine et cachemire. Col tailleur élégant, poches latérales passepoilées. Chaud, doux et très chic.', 240.00, 'https://images.unsplash.com/photo-1618244972963-dbee1a7edc95?w=800', 4, 0),

-- Mode Enfant
('Ensemble Color Fun Enfant', 'Ensemble comprenant un t-shirt imprimé 100% coton biologique et un short confortable en coton molletonné.', 35.00, 'https://images.unsplash.com/photo-1519457431-44ccd64a579b?w=800', 5, 0),
('Salopette Denim Enfant', 'Salopette en denim souple et résistant avec bretelles ajustables. Pratique et mignonne pour les activités de tous les jours.', 42.00, 'https://images.unsplash.com/photo-1519238263530-99bdd11df2ea?w=800', 5, 0),

-- Électroménager
('Machine à Café Espresso Barista', 'Machine expresso avec broyeur à grains intégré. Pression de 15 bars pour un café riche en arômes et une mousse parfaite. Buse vapeur inox.', 350.00, 'https://images.unsplash.com/photo-1584269600464-37b1b58a9fe7?w=800', 6, 1),
('Robot Pâtissier Multifonction', 'Robot de cuisine doté d''un bol en acier inoxydable de 4,8L. Livré avec un fouet ballon, un batteur plat et un crochet pétrisseur.', 299.00, 'https://images.unsplash.com/photo-1583863788434-e58a36330cf0?w=800', 6, 0),

-- Autres
('Casque Audio Bluetooth ANC', 'Casque audio circum-aural sans fil avec réduction active du bruit (ANC). Jusqu''à 40 heures d''autonomie et son haute résolution.', 199.00, 'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?w=800', 7, 1);
