/**
 * Scripts Frontend - JAA Multiservice
 */

document.addEventListener('DOMContentLoaded', () => {
    initMobileMenu();
    initHeroSlider();
    initProductCarouselScroll();
    initAjaxCart();
});

/**
 * 1. Menu Mobile Responsive
 */
function initMobileMenu() {
    const menuToggle = document.querySelector('.menu-toggle');
    const navMenu = document.querySelector('.nav-menu');
    
    if (menuToggle && navMenu) {
        menuToggle.addEventListener('click', () => {
            navMenu.classList.toggle('active');
            
            // Toggle hamburger icon if using classes
            const icon = menuToggle.querySelector('i');
            if (icon) {
                if (navMenu.classList.contains('active')) {
                    icon.classList.remove('fa-bars');
                    icon.classList.add('fa-xmark');
                } else {
                    icon.classList.remove('fa-xmark');
                    icon.classList.add('fa-bars');
                }
            }
        });
    }
}

/**
 * 2. Hero Slider (Page d'accueil)
 */
function initHeroSlider() {
    const slides = document.querySelectorAll('.slide');
    if (slides.length === 0) return;
    
    const prevBtn = document.querySelector('.slider-btn-prev');
    const nextBtn = document.querySelector('.slider-btn-next');
    let currentSlide = 0;
    let slideInterval;
    
    function showSlide(index) {
        slides.forEach(slide => slide.classList.remove('active'));
        
        currentSlide = (index + slides.length) % slides.length;
        slides[currentSlide].classList.add('active');
    }
    
    function nextSlide() {
        showSlide(currentSlide + 1);
    }
    
    function prevSlide() {
        showSlide(currentSlide - 1);
    }
    
    // Événements
    if (nextBtn) nextBtn.addEventListener('click', () => {
        nextSlide();
        resetTimer();
    });
    
    if (prevBtn) prevBtn.addEventListener('click', () => {
        prevSlide();
        resetTimer();
    });
    
    // Défilement automatique
    function startTimer() {
        slideInterval = setInterval(nextSlide, 5000);
    }
    
    function resetTimer() {
        clearInterval(slideInterval);
        startTimer();
    }
    
    // Initialisation
    showSlide(currentSlide);
    startTimer();
}

/**
 * 3. Contrôle du défilement du carrousel de produits
 */
function initProductCarouselScroll() {
    const carousels = document.querySelectorAll('.product-carousel');
    
    carousels.forEach(carousel => {
        const wrapper = carousel.closest('.carousel-wrapper');
        if (!wrapper) return;
        
        const prevBtn = wrapper.querySelector('.carousel-btn-prev');
        const nextBtn = wrapper.querySelector('.carousel-btn-next');
        
        if (prevBtn && nextBtn) {
            const scrollAmount = 300;
            
            prevBtn.addEventListener('click', () => {
                carousel.scrollBy({ left: -scrollAmount, behavior: 'smooth' });
            });
            
            nextBtn.addEventListener('click', () => {
                carousel.scrollBy({ left: scrollAmount, behavior: 'smooth' });
            });
        }
    });
}

/**
 * 4. Gestion du panier en AJAX
 */
function initAjaxCart() {
    const addCartButtons = document.querySelectorAll('.js-add-to-cart');
    
    addCartButtons.forEach(button => {
        button.addEventListener('click', (e) => {
            e.preventDefault();
            const productId = button.dataset.productId;
            
            if (!productId) return;
            
            // Animation du bouton pendant le clic
            button.style.transform = 'scale(0.85)';
            setTimeout(() => button.style.transform = '', 200);
            
            // Appel AJAX en POST
            const formData = new FormData();
            formData.append('action', 'add_ajax');
            formData.append('product_id', productId);
            
            fetch('cart.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Mettre à jour le compteur du panier dans le header
                    const cartCountElement = document.querySelector('.cart-count');
                    if (cartCountElement) {
                        cartCountElement.textContent = data.cart_count;
                        cartCountElement.style.animation = 'pulse 0.3s ease';
                        setTimeout(() => cartCountElement.style.animation = '', 300);
                    }
                    
                    // Afficher un toast notification élégant
                    showToast(`Article ajouté au panier ! Total : ${data.cart_count} article(s)`);
                } else {
                    showToast(data.message || "Erreur lors de l'ajout", 'error');
                }
            })
            .catch(error => {
                console.error('Erreur AJAX:', error);
                showToast("Impossible de contacter le serveur", 'error');
            });
        });
    });
}

/**
 * Affiche une notification Toast flottante
 */
function showToast(message, type = 'success') {
    // Vérifier s'il y a déjà un conteneur de toast
    let container = document.getElementById('toast-container');
    if (!container) {
        container = document.createElement('div');
        container.id = 'toast-container';
        container.style.position = 'fixed';
        container.style.bottom = '24px';
        container.style.right = '24px';
        container.style.zIndex = '9999';
        container.style.display = 'flex';
        container.style.flexDirection = 'column';
        container.style.gap = '10px';
        document.body.appendChild(container);
    }
    
    // Création du toast
    const toast = document.createElement('div');
    toast.className = `toast toast-${type}`;
    toast.style.background = type === 'success' ? '#10b981' : '#ef4444';
    toast.style.color = '#fff';
    toast.style.padding = '16px 24px';
    toast.style.borderRadius = '8px';
    toast.style.fontWeight = '500';
    toast.style.boxShadow = '0 10px 15px -3px rgba(0,0,0,0.1)';
    toast.style.transform = 'translateY(100px)';
    toast.style.opacity = '0';
    toast.style.transition = 'all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275)';
    toast.style.display = 'flex';
    toast.style.alignItems = 'center';
    toast.style.gap = '10px';
    
    // Icône du toast
    const icon = document.createElement('i');
    icon.className = type === 'success' ? 'fa-solid fa-circle-check' : 'fa-solid fa-circle-xmark';
    toast.appendChild(icon);
    
    // Texte du toast
    const text = document.createElement('span');
    text.textContent = message;
    toast.appendChild(text);
    
    container.appendChild(toast);
    
    // Trigger Reflow pour l'animation d'entrée
    setTimeout(() => {
        toast.style.transform = 'translateY(0)';
        toast.style.opacity = '1';
    }, 10);
    
    // Suppression automatique après 3.5 secondes
    setTimeout(() => {
        toast.style.transform = 'translateY(-20px)';
        toast.style.opacity = '0';
        setTimeout(() => {
            toast.remove();
            if (container.children.length === 0) {
                container.remove();
            }
        }, 400);
    }, 3500);
}

// Keyframes animations additionnels injectés dynamiquement
const style = document.createElement('style');
style.textContent = `
@keyframes pulse {
    0% { transform: scale(1); }
    50% { transform: scale(1.3); }
    100% { transform: scale(1); }
}
`;
document.head.appendChild(style);
