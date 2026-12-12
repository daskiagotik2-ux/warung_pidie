import './bootstrap';

document.addEventListener('DOMContentLoaded', () => {
    const themePreference = window.matchMedia('(prefers-color-scheme: dark)');
    const themeButtons = document.querySelectorAll('[data-theme-toggle]');
    let hasSavedTheme = false;

    try {
        const savedTheme = window.localStorage.getItem('wdp-theme');
        hasSavedTheme = savedTheme === 'light' || savedTheme === 'dark';
    } catch {}

    const updateThemeButtons = (theme) => {
        themeButtons.forEach((button) => {
            const nextTheme = theme === 'dark' ? 'light' : 'dark';
            button.setAttribute('aria-label', `Ganti ke mode ${nextTheme === 'dark' ? 'gelap' : 'terang'}`);
            button.setAttribute('aria-pressed', String(theme === 'dark'));
            const label = button.querySelector('[data-theme-label]');
            if (label) label.textContent = `Mode ${nextTheme === 'dark' ? 'gelap' : 'terang'}`;
        });
    };

    const applyTheme = (theme) => {
        document.documentElement.dataset.theme = theme;
        updateThemeButtons(theme);
        document.dispatchEvent(new CustomEvent('themechange', { detail: { theme } }));
    };

    updateThemeButtons(document.documentElement.dataset.theme || 'light');
    themeButtons.forEach((button) => {
        button.addEventListener('click', () => {
            const theme = document.documentElement.dataset.theme === 'dark' ? 'light' : 'dark';
            hasSavedTheme = true;
            applyTheme(theme);
            try {
                window.localStorage.setItem('wdp-theme', theme);
            } catch {}
        });
    });

    themePreference.addEventListener('change', (event) => {
        if (!hasSavedTheme) applyTheme(event.matches ? 'dark' : 'light');
    });

    document.querySelectorAll('img[data-fallback-src]').forEach((image) => {
        const useFallback = () => {
            if (image.dataset.fallbackApplied === 'true') return;
            image.dataset.fallbackApplied = 'true';
            image.src = image.dataset.fallbackSrc;
        };

        image.addEventListener('error', useFallback);
        if (image.complete && image.naturalWidth === 0) useFallback();
    });

    document.querySelectorAll('[data-account-menu]').forEach((menu) => {
        const trigger = menu.querySelector('[data-account-menu-trigger]');
        const dropdown = menu.querySelector('.nav-account-dropdown');
        const avatarImage = menu.querySelector('[data-account-avatar-image]');
        if (!trigger || !dropdown) return;
        let closeTimer = null;

        const closeMenu = (restoreFocus = false) => {
            if (dropdown.hidden) return;
            dropdown.classList.remove('is-open');
            trigger.setAttribute('aria-expanded', 'false');
            window.clearTimeout(closeTimer);
            closeTimer = window.setTimeout(() => {
                dropdown.hidden = true;
            }, 150);
            if (restoreFocus) trigger.focus();
        };

        const openMenu = () => {
            window.clearTimeout(closeTimer);
            dropdown.hidden = false;
            trigger.setAttribute('aria-expanded', 'true');
            window.requestAnimationFrame(() => dropdown.classList.add('is-open'));
        };

        trigger.addEventListener('click', () => {
            if (dropdown.hidden) {
                openMenu();
            } else {
                closeMenu();
            }
        });
        document.addEventListener('pointerdown', (event) => {
            if (!menu.contains(event.target)) closeMenu();
        });
        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape' && !dropdown.hidden) {
                closeMenu(true);
            }
        });
        dropdown.querySelectorAll('a, button[type="submit"]').forEach((item) => {
            item.addEventListener('click', () => closeMenu());
        });

        if (avatarImage) {
            const showInitials = () => {
                avatarImage.hidden = true;
                menu.querySelector('.nav-account-initials')?.classList.add('is-visible');
            };
            avatarImage.addEventListener('error', showInitials);
            if (avatarImage.complete && avatarImage.naturalWidth === 0) showInitials();
        }
    });

    document.querySelectorAll('[data-admin-navigation]').forEach((navigation) => {
        const trigger = navigation.querySelector('[data-admin-navigation-trigger]');
        const backdrop = navigation.querySelector('[data-admin-navigation-backdrop]');
        const sidebar = navigation.querySelector('.admin-sidebar');
        if (!trigger || !backdrop || !sidebar) return;

        const closeNavigation = (restoreFocus = false) => {
            navigation.classList.remove('is-open');
            trigger.setAttribute('aria-expanded', 'false');
            backdrop.hidden = true;
            document.body.classList.remove('admin-navigation-open');
            if (restoreFocus) trigger.focus();
        };
        const openNavigation = () => {
            navigation.classList.add('is-open');
            trigger.setAttribute('aria-expanded', 'true');
            backdrop.hidden = false;
            document.body.classList.add('admin-navigation-open');
            sidebar.querySelector('a')?.focus();
        };

        trigger.addEventListener('click', () => {
            if (navigation.classList.contains('is-open')) closeNavigation();
            else openNavigation();
        });
        backdrop.addEventListener('click', () => closeNavigation(true));
        sidebar.querySelectorAll('a, button[type="submit"]').forEach((item) => {
            item.addEventListener('click', () => closeNavigation());
        });
        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape' && navigation.classList.contains('is-open')) closeNavigation(true);
        });
    });

    const confirmationModalElement = document.getElementById('adminConfirmModal');
    const confirmationMessage = confirmationModalElement?.querySelector('#adminConfirmMessage');
    const confirmationSubmit = confirmationModalElement?.querySelector('[data-admin-confirm-submit]');
    let pendingConfirmationForm = null;
    const confirmationModal = confirmationModalElement && window.bootstrap
        ? window.bootstrap.Modal.getOrCreateInstance(confirmationModalElement)
        : null;

    document.querySelectorAll('form[data-confirm-message]').forEach((form) => {
        form.addEventListener('submit', (event) => {
            if (form.dataset.confirmed === 'true') {
                delete form.dataset.confirmed;
                return;
            }

            if (!confirmationModal || !confirmationMessage) {
                if (!window.confirm(form.dataset.confirmMessage)) event.preventDefault();
                return;
            }

            event.preventDefault();
            pendingConfirmationForm = form;
            confirmationMessage.textContent = form.dataset.confirmMessage;
            confirmationModal.show();
        });
    });

    confirmationSubmit?.addEventListener('click', () => {
        if (!pendingConfirmationForm) return;
        const form = pendingConfirmationForm;
        pendingConfirmationForm = null;
        form.dataset.confirmed = 'true';
        form.requestSubmit();
        confirmationModal.hide();
    });

    const checkoutForm = document.querySelector('[data-shipping-rates]');
    if (checkoutForm) {
        const shippingRates = JSON.parse(checkoutForm.dataset.shippingRates);
        const districtSelect = checkoutForm.querySelector('[name="district"]');
        const shippingCost = checkoutForm.querySelector('[data-shipping-cost]');
        const shippingTotal = checkoutForm.querySelector('[data-shipping-total]');
        const subtotal = Number(checkoutForm.dataset.subtotal);
        const formatRupiah = (amount) => `Rp${new Intl.NumberFormat('id-ID').format(amount)}`;

        const updateShippingSummary = () => {
            const district = districtSelect.value;
            if (!Object.prototype.hasOwnProperty.call(shippingRates, district)) {
                shippingCost.textContent = 'Pilih kecamatan';
                shippingTotal.textContent = 'Pilih kecamatan';
                return;
            }

            const cost = Number(shippingRates[district]);
            shippingCost.textContent = formatRupiah(cost);
            shippingTotal.textContent = formatRupiah(subtotal + cost);
        };

        districtSelect.addEventListener('change', updateShippingSummary);
        updateShippingSummary();
    }

    const aboutCarousel = document.querySelector('[data-about-carousel]');

    if (aboutCarousel) {
        const slides = Array.from(aboutCarousel.querySelectorAll('[data-about-slide]'));
        const indicators = Array.from(aboutCarousel.querySelectorAll('[data-about-indicator]'));
        const previousButton = aboutCarousel.querySelector('[data-about-previous]');
        const nextButton = aboutCarousel.querySelector('[data-about-next]');
        let currentSlide = slides.findIndex((slide) => slide.classList.contains('is-active'));
        let autoplayTimer = null;
        let touchStartX = null;

        if (currentSlide < 0) currentSlide = 0;

        const scheduleAutoplay = () => {
            window.clearTimeout(autoplayTimer);
            if (document.hidden || slides.length < 2) return;

            autoplayTimer = window.setTimeout(() => {
                showSlide(currentSlide + 1);
            }, 5000);
        };

        const showSlide = (index) => {
            if (!slides.length) return;
            currentSlide = (index + slides.length) % slides.length;

            slides.forEach((slide, slideIndex) => {
                const isActive = slideIndex === currentSlide;
                slide.classList.toggle('is-active', isActive);
                slide.setAttribute('aria-hidden', String(!isActive));
            });
            indicators.forEach((indicator, indicatorIndex) => {
                indicator.setAttribute('aria-pressed', String(indicatorIndex === currentSlide));
            });
            scheduleAutoplay();
        };

        indicators.forEach((indicator, index) => {
            indicator.addEventListener('click', () => showSlide(index));
        });
        previousButton?.addEventListener('click', () => showSlide(currentSlide - 1));
        nextButton?.addEventListener('click', () => showSlide(currentSlide + 1));
        aboutCarousel.addEventListener('keydown', (event) => {
            if (event.key === 'ArrowLeft') {
                event.preventDefault();
                showSlide(currentSlide - 1);
            } else if (event.key === 'ArrowRight') {
                event.preventDefault();
                showSlide(currentSlide + 1);
            }
        });
        aboutCarousel.addEventListener('pointerdown', (event) => {
            touchStartX = event.pointerType === 'touch' ? event.clientX : null;
        });
        aboutCarousel.addEventListener('pointerup', (event) => {
            if (touchStartX === null) return;
            const swipeDistance = event.clientX - touchStartX;
            touchStartX = null;
            if (Math.abs(swipeDistance) >= 48) {
                showSlide(currentSlide + (swipeDistance < 0 ? 1 : -1));
            }
        });
        aboutCarousel.addEventListener('pointercancel', () => {
            touchStartX = null;
        });
        document.addEventListener('visibilitychange', scheduleAutoplay);
        window.addEventListener('pagehide', () => window.clearTimeout(autoplayTimer), { once: true });

        showSlide(currentSlide);
    }

    const navLinks = document.querySelectorAll('.navbar-nav .nav-link');
    const updateActiveNavLink = () => {
        const currentUrl = new URL(window.location.href);

        navLinks.forEach((link) => {
            const targetUrl = new URL(link.href, window.location.href);
            const isActive = targetUrl.pathname === currentUrl.pathname
                && (targetUrl.hash
                    ? targetUrl.hash === currentUrl.hash
                    : !currentUrl.hash);
            link.classList.toggle('nav-link-active', isActive);

            if (isActive) {
                link.setAttribute('aria-current', 'page');
            } else {
                link.removeAttribute('aria-current');
            }
        });
    };

    updateActiveNavLink();
    window.addEventListener('hashchange', updateActiveNavLink);
    window.addEventListener('popstate', updateActiveNavLink);

    document.querySelectorAll('a[href^="#"]').forEach((link) => {
        link.addEventListener('click', (event) => {
            const target = document.querySelector(link.getAttribute('href'));
            if (!target) return;
            event.preventDefault();
            target.scrollIntoView({ behavior: 'smooth', block: 'start' });
        });
    });

    const revealSelector = [
        'main section',
        'main h1, main h2, main h3, main h4, main h5, main h6',
        'main p, main img, main form',
        'main .section-kicker',
        '.category-card, .product-card, .store-card, .bestseller-card',
        '.stat-card, .order-row, .dashboard-links > a',
        '.site-footer',
    ].join(', ');
    const revealItems = document.querySelectorAll(revealSelector);

    document.body.classList.add('scroll-reveal-ready');

    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches || !('IntersectionObserver' in window)) {
        revealItems.forEach((item) => item.classList.add('is-visible'));
        return;
    }

    const staggerGroups = [
        '.category-grid', '.row', '.about-points', '.trust-strip',
        '.section-heading', '.district-inner', '.hero-content',
        '.hero-buttons', '.hero-benefits', '.filter-bar', '.footer-bottom',
    ].join(', ');
    const groupIndexes = new Map();
    const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            entry.target.classList.toggle('is-visible', entry.isIntersecting);
        });
    }, { threshold: 0 });

    revealItems.forEach((item) => {
        const group = item.closest(staggerGroups) || item.parentElement;
        const groupItem = group === item.parentElement
            ? item
            : Array.from(group.children).find((child) => child === item || child.contains(item)) || item;
        if (!groupIndexes.has(group)) groupIndexes.set(group, new Map());
        const indexes = groupIndexes.get(group);
        if (!indexes.has(groupItem)) indexes.set(groupItem, indexes.size);
        const index = indexes.get(groupItem);
        item.style.setProperty('--reveal-delay', `${Math.min(index, 9) * 80}ms`);
        observer.observe(item);
    });
});
