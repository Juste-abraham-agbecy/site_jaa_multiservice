<?php
/**
 * Layout Pied de page - JAA Multiservice
 */
?>
    <!-- Section de Réassurance -->
    <section class="reassurance-section">
        <div class="container reassurance-grid">
            <div class="reassurance-item">
                <i class="fa-solid fa-truck-fast"></i>
                <h3>Livraison Rapide</h3>
                <p>Expédition rapide et sécurisée à votre porte.</p>
            </div>
            <div class="reassurance-item">
                <i class="fa-solid fa-shield-halved"></i>
                <h3>Paiement Sécurisé</h3>
                <p>Vos transactions sont 100% sécurisées.</p>
            </div>
            <div class="reassurance-item">
                <i class="fa-solid fa-headset"></i>
                <h3>Service Client 24/7</h3>
                <p>Une équipe dédiée à votre entière écoute.</p>
            </div>
        </div>
    </section>

    <!-- Pied de page -->
    <footer>
        <div class="container footer-grid">
            <!-- Colonne 1: À propos -->
            <div class="footer-column">
                <h3>JAA Multiservice</h3>
                <p style="font-size: 0.95rem; line-height: 1.8;">
                    Votre boutique de référence pour la mode, les chaussures, les sacs de luxe, les vêtements pour toute la famille ainsi que l'électroménager de qualité supérieure.
                </p>
            </div>

            <!-- Colonne 2: Liens Utiles -->
            <div class="footer-column">
                <h3>Liens Rapides</h3>
                <ul>
                    <li><a href="<?php echo SITE_URL; ?>">Accueil</a></li>
                    <li><a href="<?php echo SITE_URL; ?>/cart.php">Mon Panier</a></li>
                    <li><a href="<?php echo SITE_URL; ?>/admin/login.php">Administration</a></li>
                </ul>
            </div>

            <!-- Colonne 3: Contact -->
            <div class="footer-column">
                <h3>Nous Contacter</h3>
                <ul style="gap: 16px;">
                    <li><i class="fa-solid fa-envelope" style="color: var(--accent); margin-right: 8px;"></i> contact@jaa-multiservice.com</li>
                    <li><i class="fa-solid fa-phone" style="color: var(--accent); margin-right: 8px;"></i> +33 1 23 45 67 89</li>
                    <li><i class="fa-solid fa-location-dot" style="color: var(--accent); margin-right: 8px;"></i> 123 Rue de la JAA, Paris, France</li>
                </ul>
            </div>
        </div>

        <div class="container footer-bottom">
            <p>&copy; <?php echo date('Y'); ?> JAA Multiservice. Tous droits réservés.</p>
            <p style="font-size: 0.85rem;">Conçu avec élégance et dynamisme.</p>
        </div>
    </footer>

    <!-- Script Javascript -->
    <script src="<?php echo SITE_URL; ?>/assets/js/script.js"></script>
</body>
</html>
