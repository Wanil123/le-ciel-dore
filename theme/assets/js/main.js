/**
 * Le Ciel Doré — JavaScript Principal
 *
 * @package LeCielDore
 */

(function () {
    'use strict';

    /* ===========================
       1. PAGE LOADER
       =========================== */
    const loader = document.querySelector('.lcd-page-loader');
    if (loader) {
        window.addEventListener('load', function () {
            setTimeout(function () {
                loader.classList.add('lcd-loaded');
            }, 600);
        });
        // Fallback — force hide after 3s
        setTimeout(function () {
            loader.classList.add('lcd-loaded');
        }, 3000);
    }

    /* ===========================
       2. HEADER SCROLL
       =========================== */
    const header = document.querySelector('.lcd-header');
    let lastScroll = 0;

    function handleScroll() {
        var scrollY = window.pageYOffset || document.documentElement.scrollTop;

        if (header) {
            if (scrollY > 80) {
                header.classList.add('lcd-scrolled');
            } else {
                header.classList.remove('lcd-scrolled');
            }
        }

        lastScroll = scrollY;
    }

    window.addEventListener('scroll', handleScroll, { passive: true });
    handleScroll();

    /* ===========================
       3. MOBILE MENU
       =========================== */
    const menuToggle = document.querySelector('.lcd-menu-toggle');
    const nav = document.querySelector('.lcd-nav');

    if (menuToggle && nav) {
        menuToggle.addEventListener('click', function () {
            var isOpen = menuToggle.classList.toggle('lcd-active');
            nav.classList.toggle('lcd-nav-open');
            document.body.style.overflow = isOpen ? 'hidden' : '';
        });

        // Close on link click
        nav.querySelectorAll('a').forEach(function (link) {
            link.addEventListener('click', function () {
                menuToggle.classList.remove('lcd-active');
                nav.classList.remove('lcd-nav-open');
                document.body.style.overflow = '';
            });
        });

        // Close on escape
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && nav.classList.contains('lcd-nav-open')) {
                menuToggle.classList.remove('lcd-active');
                nav.classList.remove('lcd-nav-open');
                document.body.style.overflow = '';
            }
        });
    }

    /* ===========================
       4. SPECIALS BANNER CLOSE
       =========================== */
    var bannerClose = document.querySelector('.lcd-specials-close');
    if (bannerClose) {
        bannerClose.addEventListener('click', function () {
            var banner = document.querySelector('.lcd-specials-banner');
            if (banner) {
                banner.style.transition = 'transform 0.4s ease, opacity 0.4s ease';
                banner.style.transform = 'translateY(-100%)';
                banner.style.opacity = '0';
                setTimeout(function () {
                    banner.style.display = 'none';
                }, 400);
            }
        });
    }

    /* ===========================
       5. INTERSECTION OBSERVER — Scroll Animations
       =========================== */
    var animatedElements = document.querySelectorAll(
        '.lcd-animate-fadeInUp, .lcd-animate-fadeInDown, .lcd-animate-slideLeft, ' +
        '.lcd-animate-slideRight, .lcd-animate-scaleIn, .lcd-animate-rotateIn'
    );

    if ('IntersectionObserver' in window && animatedElements.length > 0) {
        var observer = new IntersectionObserver(
            function (entries) {
                entries.forEach(function (entry) {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('lcd-visible');
                        observer.unobserve(entry.target);
                    }
                });
            },
            {
                threshold: 0.15,
                rootMargin: '0px 0px -50px 0px',
            }
        );

        animatedElements.forEach(function (el) {
            observer.observe(el);
        });
    } else {
        // Fallback : show all elements immediately
        animatedElements.forEach(function (el) {
            el.classList.add('lcd-visible');
        });
    }

    /* ===========================
       6. SMOOTH SCROLL — Ancres internes
       =========================== */
    document.querySelectorAll('a[href^="#"]').forEach(function (anchor) {
        anchor.addEventListener('click', function (e) {
            var targetId = this.getAttribute('href');
            if (targetId === '#' || targetId.length <= 1) return;
            var target = document.querySelector(targetId);
            if (target) {
                e.preventDefault();
                var offset = header ? header.offsetHeight + 20 : 80;
                var top = target.getBoundingClientRect().top + window.pageYOffset - offset;
                window.scrollTo({ top: top, behavior: 'smooth' });
            }
        });
    });

    /* ===========================
       7. COUNTER ANIMATION — Stats
       =========================== */
    var statNumbers = document.querySelectorAll('.lcd-stat-number');

    function animateCounter(el) {
        var target = parseInt(el.getAttribute('data-count'), 10);
        if (isNaN(target)) return;
        var duration = 2000;
        var start = 0;
        var startTime = null;

        function step(timestamp) {
            if (!startTime) startTime = timestamp;
            var progress = Math.min((timestamp - startTime) / duration, 1);
            // Ease out cubic
            var eased = 1 - Math.pow(1 - progress, 3);
            var current = Math.floor(eased * target);
            el.textContent = current;
            if (progress < 1) {
                requestAnimationFrame(step);
            } else {
                el.textContent = target;
                el.classList.add('lcd-counted');
            }
        }

        requestAnimationFrame(step);
    }

    if ('IntersectionObserver' in window && statNumbers.length > 0) {
        var counterObserver = new IntersectionObserver(
            function (entries) {
                entries.forEach(function (entry) {
                    if (entry.isIntersecting) {
                        animateCounter(entry.target);
                        counterObserver.unobserve(entry.target);
                    }
                });
            },
            { threshold: 0.5 }
        );

        statNumbers.forEach(function (el) {
            counterObserver.observe(el);
        });
    }

    /* ===========================
       8. SCROLL PROGRESS BAR
       =========================== */
    var progressBar = document.querySelector('.lcd-scroll-progress');
    if (progressBar) {
        window.addEventListener(
            'scroll',
            function () {
                var scrollTop = window.pageYOffset || document.documentElement.scrollTop;
                var docHeight = document.documentElement.scrollHeight - window.innerHeight;
                var progress = docHeight > 0 ? (scrollTop / docHeight) * 100 : 0;
                progressBar.style.width = progress + '%';
            },
            { passive: true }
        );
    }

    /* ===========================
       9. RESERVATION FORM HANDLER
       =========================== */
    var reservationForm = document.getElementById('lcd-reservation-form');
    var formSuccess = document.getElementById('lcd-form-success');

    if (reservationForm && formSuccess) {
        reservationForm.addEventListener('submit', function (e) {
            e.preventDefault();

            // Simple animation — hide form, show success
            reservationForm.style.transition = 'opacity 0.4s ease';
            reservationForm.style.opacity = '0';

            setTimeout(function () {
                reservationForm.style.display = 'none';
                formSuccess.style.display = 'block';
                formSuccess.style.opacity = '0';
                formSuccess.style.transition = 'opacity 0.5s ease';
                setTimeout(function () {
                    formSuccess.style.opacity = '1';
                }, 50);
            }, 400);
        });
    }

    /* ===========================
       10. NEWSLETTER FORM HANDLER
       =========================== */
    document.querySelectorAll('.lcd-newsletter-form').forEach(function (form) {
        form.addEventListener('submit', function (e) {
            e.preventDefault();
            var btn = form.querySelector('button');
            var input = form.querySelector('input[type="email"]');
            if (btn && input) {
                var originalText = btn.textContent;
                btn.textContent = '✓';
                btn.style.background = '#2E7D32';
                input.value = '';
                input.disabled = true;
                btn.disabled = true;

                setTimeout(function () {
                    btn.textContent = originalText;
                    btn.style.background = '';
                    input.disabled = false;
                    btn.disabled = false;
                }, 3000);
            }
        });
    });

    /* ===========================
       11. LANGUAGE SWITCHER — Préserve la page
       =========================== */
    document.querySelectorAll('.lcd-lang-option').forEach(function (btn) {
        btn.addEventListener('click', function (e) {
            e.preventDefault();
            var lang = this.href.split('lang=')[1];
            if (lang) {
                document.cookie = 'lcd_lang=' + lang + ';path=/;max-age=' + 60 * 60 * 24 * 365;
                var url = new URL(window.location.href);
                url.searchParams.set('lang', lang);
                window.location.href = url.toString();
            }
        });
    });

    /* ===========================
       12. SET MIN DATE ON RESERVATION
       =========================== */
    var dateInput = document.getElementById('lcd-date');
    if (dateInput) {
        var today = new Date();
        var yyyy = today.getFullYear();
        var mm = String(today.getMonth() + 1).padStart(2, '0');
        var dd = String(today.getDate() + 1).padStart(2, '0'); // Tomorrow minimum
        dateInput.setAttribute('min', yyyy + '-' + mm + '-' + dd);
    }

})();
