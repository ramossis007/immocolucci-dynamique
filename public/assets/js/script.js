// ============================================================
//  Immo Colucci — Script principal (Nettoyé & Optimisé)
// ============================================================
document.addEventListener('DOMContentLoaded', function () {
    'use strict';

    // ========================================================
    // 1. MENU BURGER (Mobile)
    // ========================================================
    const hamburger = document.getElementById('hamburgerBtn');
    const mainNav = document.getElementById('mainNav');

    if (hamburger && mainNav) {
        hamburger.addEventListener('click', () => {
            hamburger.classList.toggle('active');
            mainNav.classList.toggle('open');
            document.body.style.overflow = mainNav.classList.contains('open') ? 'hidden' : '';
        });

        document.querySelectorAll('.nav ul li a').forEach(link => {
            link.addEventListener('click', () => {
                hamburger.classList.remove('active');
                mainNav.classList.remove('open');
                document.body.style.overflow = '';
            });
        });

        document.addEventListener('click', (e) => {
            if (mainNav.classList.contains('open') &&
                !mainNav.contains(e.target) &&
                !hamburger.contains(e.target)) {
                hamburger.classList.remove('active');
                mainNav.classList.remove('open');
                document.body.style.overflow = '';
            }
        });
    }

    // ========================================================
    // 2. HEADER DYNAMIQUE AU SCROLL (Version corrigée - Garde la couleur)
    // ========================================================
    const header = document.querySelector('.header');
    if (header) {
        window.addEventListener('scroll', () => {
            if (window.scrollY > 50) {
                header.classList.add('scrolled');
            } else {
                header.classList.remove('scrolled');
            }
        });
    }

    // ========================================================
    // 3. BOUTON RETOUR EN HAUT
    // ========================================================
    const backToTopBtn = document.getElementById('backToTop');
    if (backToTopBtn) {
        window.addEventListener('scroll', function() {
            if (window.scrollY > 400) {
                backToTopBtn.classList.add('show');
            } else {
                backToTopBtn.classList.remove('show');
            }
        });

        backToTopBtn.addEventListener('click', function() {
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        });
    }

    // ========================================================
    // 4. ANIMATIONS AU SCROLL (Reveal)
    // ========================================================
    const reveals = document.querySelectorAll('.reveal, .reveal-left, .reveal-right');
    if (reveals.length > 0) {
        const revealObserver = new IntersectionObserver((entries, observer) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('active');
                    observer.unobserve(entry.target);
                }
            });
        }, {
            root: null,
            threshold: 0.1,
            rootMargin: "0px 0px -50px 0px"
        });
        reveals.forEach(reveal => revealObserver.observe(reveal));
    }

    // ========================================================
    // 5. FILTRES (Page Biens)
    // ========================================================
    const filterButtons = document.querySelectorAll('.filter-btn');
    const propertyCards = document.querySelectorAll('.property-card');

    if (filterButtons.length && propertyCards.length) {
        filterButtons.forEach(button => {
            button.addEventListener('click', () => {
                filterButtons.forEach(btn => btn.classList.remove('active'));
                button.classList.add('active');
                const filterValue = button.getAttribute('data-filter');

                propertyCards.forEach(card => {
                    const cardType = card.getAttribute('data-type');
                    const visible = (filterValue === 'all' || filterValue === cardType);
                    card.style.display = visible ? 'block' : 'none';
                });
            });
        });
    }

    // ========================================================
    // 6. FORMULAIRES (AJAX)
    // ========================================================
    function handleForm(formEl) {
        formEl.addEventListener('submit', async (e) => {
            e.preventDefault();
            const btn = formEl.querySelector('button[type="submit"]');
            if (btn) { 
                btn.disabled = true; 
                btn.dataset.orig = btn.innerHTML; 
                btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Envoi...'; 
            }

            try {
                const res = await fetch((window.BASE_PATH || '') + '/public/contact', {
                    method: 'POST',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json'
                    },
                    body: new FormData(formEl)
                });

                const data = await res.json();

                if (data.success) {
                    showToast(data.message || 'Merci ! Nous vous contacterons rapidement.', 'success');
                    formEl.reset();
                } else {
                    showToast(data.message || 'Une erreur est survenue.', 'error');
                }
            } catch (err) {
                console.error('Erreur:', err);
                showToast('Erreur réseau. Veuillez réessayer plus tard.', 'error');
            } finally {
                if (btn) { 
                    btn.disabled = false; 
                    btn.innerHTML = btn.dataset.orig; 
                }
            }
        });
    }

    document.querySelectorAll('#contactForm, #contactBienForm').forEach(handleForm);

    function showToast(message, type = 'success') {
        const oldToast = document.querySelector('.toast');
        if (oldToast) oldToast.remove();

        const toast = document.createElement('div');
        toast.className = `toast toast-${type}`;
        toast.innerHTML = `
            <i class="fas ${type === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle'}"></i>
            <span>${message}</span>
        `;
        document.body.appendChild(toast);
        setTimeout(() => toast.classList.add('show'), 100);
        setTimeout(() => {
            toast.classList.remove('show');
            setTimeout(() => toast.remove(), 300);
        }, 4000);
    }

    // ========================================================
    // 7. Liens "#" (Empêcher le saut en haut)
    // ========================================================
    document.querySelectorAll('a[href="#"]').forEach(link => {
        link.addEventListener('click', (e) => e.preventDefault());
    });
});