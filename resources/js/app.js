import './password-toggle.js';
import './meta-pixel.js';
import './google-analytics.js';

function initMobileMenu() {
    const header = document.querySelector('.site-header');
    const menuToggle = document.querySelector('.menu-toggle');
    const navLinks = document.querySelectorAll('.primary-nav a');

    if (!header || !menuToggle) {
        return;
    }

    menuToggle.addEventListener('click', () => {
        const isOpen = header.classList.toggle('is-open');
        menuToggle.setAttribute('aria-expanded', String(isOpen));
        menuToggle.setAttribute('aria-label', isOpen ? 'Close menu' : 'Open menu');
    });

    navLinks.forEach((link) => {
        link.addEventListener('click', () => {
            header.classList.remove('is-open');
            menuToggle.setAttribute('aria-expanded', 'false');
            menuToggle.setAttribute('aria-label', 'Open menu');
        });
    });
}

function initRevealAnimations() {
    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    if (prefersReducedMotion || !('IntersectionObserver' in window)) {
        return;
    }

    const targets = document.querySelectorAll(
        [
            '.section',
            '.feature-grid article',
            '.pdp-section > *',
            '.product-band > *',
            '.cards > *',
            '.detail-columns > *',
            '.gan-details > *',
            '.section-heading',
        ].join(', '),
    );

    const observer = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting || entry.boundingClientRect.top < 0) {
                    entry.target.classList.add('in-view');
                    observer.unobserve(entry.target);
                }
            });
        },
        { threshold: 0.12, rootMargin: '0px 0px -8% 0px' },
    );

    targets.forEach((target, index) => {
        target.classList.add('reveal');
        target.style.setProperty('--reveal-delay', `${Math.min(index % 4, 3) * 60}ms`);
        observer.observe(target);
    });
}

function initCarousels() {
    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const mobileQuery = window.matchMedia('(max-width: 620px)');

    document.querySelectorAll('.carousel-shell').forEach((shell) => {
        const track = shell.querySelector('[data-carousel]');
        const dotsContainer = shell.querySelector('.carousel-dots');
        const slides = track ? Array.from(track.children) : [];

        if (!track || !dotsContainer || slides.length < 2) {
            return;
        }

        let activeIndex = 0;
        let autoplayTimer;

        const dots = slides.map((_, index) => {
            const button = document.createElement('button');
            button.type = 'button';
            button.setAttribute('aria-label', `Go to slide ${index + 1}`);
            dotsContainer.append(button);
            return button;
        });

        const updateDots = () => {
            dots.forEach((dot, index) => {
                dot.classList.toggle('is-active', index === activeIndex);
            });
        };

        const goToSlide = (index) => {
            activeIndex = (index + slides.length) % slides.length;
            track.scrollTo({
                left: slides[activeIndex].offsetLeft - track.offsetLeft,
                behavior: 'smooth',
            });
            updateDots();
        };

        const restartAutoplay = () => {
            if (prefersReducedMotion || !mobileQuery.matches) {
                return;
            }

            window.clearInterval(autoplayTimer);
            autoplayTimer = window.setInterval(() => goToSlide(activeIndex + 1), 3600);
        };

        dots.forEach((dot, index) => {
            dot.addEventListener('click', () => {
                goToSlide(index);
                restartAutoplay();
            });
        });

        track.addEventListener('scroll', () => {
            const nearest = slides.reduce(
                (closest, slide, index) => {
                    const distance = Math.abs(track.scrollLeft - (slide.offsetLeft - track.offsetLeft));
                    return distance < closest.distance ? { index, distance } : closest;
                },
                { index: activeIndex, distance: Number.POSITIVE_INFINITY },
            );

            if (nearest.index !== activeIndex) {
                activeIndex = nearest.index;
                updateDots();
            }
        });

        updateDots();
        restartAutoplay();
    });
}

function initStoreFinder() {
    const page = document.querySelector('[data-retail-outlets-page]');
    const finder = document.querySelector('[data-store-finder]');
    const stateSelect = finder?.querySelector('[data-store-state]');
    const directory = document.querySelector('[data-outlet-directory]');
    const directoryTitle = directory?.querySelector('[data-outlet-title]');
    const directoryMessage = directory?.querySelector('[data-outlet-message]');
    const directoryList = directory?.querySelector('[data-outlet-list]');
    const dealersUrl = finder?.dataset.dealersUrl;

    if (!finder || !stateSelect || !directory || !directoryTitle || !directoryMessage || !directoryList || !dealersUrl) {
        return;
    }

    const setPageState = (state) => {
        if (!page) {
            return;
        }

        page.classList.toggle('is-searching', state === 'searching');
        page.classList.toggle('has-results', state === 'results');
    };

    const toTitleCase = (value) =>
        String(value)
            .toLowerCase()
            .replace(/(^|[^a-z0-9])([a-z])/g, (_, boundary, letter) => boundary + letter.toUpperCase())
            .replace(/\bPin\b/g, 'PIN');

    const formatAddress = (address, storeName) => {
        let formattedAddress = address.replace(/\s+/g, ' ').trim();
        const escapedStoreName = storeName.replace(/[.*+?^${}()|[\]\\]/g, '\\$&');

        formattedAddress = formattedAddress.replace(
            new RegExp(`^${escapedStoreName}\\s*[,.-]*\\s*`, 'i'),
            '',
        );

        formattedAddress = formattedAddress.replace(
            /\s*(?:PIN|Pin|pin)(?:\s*Code)?\s*[:\-]?\s*/,
            '\nPIN ',
        );

        if (!/\nPIN\b/i.test(formattedAddress)) {
            formattedAddress = formattedAddress.replace(/(?:,\s*|\s+)(\d{6})\b/, '\nPIN $1');
        }

        return toTitleCase(formattedAddress);
    };

    const renderDistricts = (state, districts) => {
        directoryTitle.textContent = `Stores in ${state}`;
        directoryList.replaceChildren();

        if (!districts.length) {
            directoryMessage.textContent = `No retail outlet addresses have been published for ${state} yet.`;
            setPageState('results');
            return;
        }

        const storeCount = districts.reduce((total, group) => total + (group.outlets?.length || 0), 0);
        directoryMessage.textContent = `${storeCount} outlet${storeCount === 1 ? '' : 's'} found in ${state}.`;

        districts.forEach((subRegion) => {
            const group = document.createElement('article');
            const heading = document.createElement('h3');
            const outletList = document.createElement('ul');

            group.className = 'outlet-subregion';
            heading.textContent = subRegion.name;

            (subRegion.outlets || []).forEach((outlet) => {
                const item = document.createElement('li');
                const name = document.createElement('strong');
                const address = document.createElement('span');

                const dealerName = outlet.name || '';
                name.textContent = dealerName.toUpperCase();
                address.className = 'outlet-address';
                address.textContent = formatAddress(outlet.address || '', dealerName);
                item.append(name);

                if (outlet.is_prime) {
                    const badge = document.createElement('span');
                    badge.className = 'outlet-prime-badge';
                    badge.innerHTML = '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2.6l2.7 5.5 6.1.9-4.4 4.3 1 6.1L12 16.6 6.6 19.4l1-6.1-4.4-4.3 6.1-.9L12 2.6z"/></svg><span>Prime Dealership</span>';
                    item.append(badge);
                }

                item.append(address);

                if (outlet.phone) {
                    const phone = document.createElement('a');
                    phone.className = 'outlet-phone';
                    phone.href = `tel:+91${String(outlet.phone).replace(/\D/g, '')}`;
                    phone.textContent = `Phone: ${outlet.phone}`;
                    item.append(phone);
                }

                const isTouchDevice = window.matchMedia('(hover: none) and (pointer: coarse)').matches;
                const links = [
                    {
                        href: outlet.instagram_url,
                        label: 'Instagram',
                        openInNewTab: !isTouchDevice,
                        icon: '<svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3.5" y="3.5" width="17" height="17" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.2" cy="6.8" r="1"/></svg>',
                    },
                    {
                        href: outlet.youtube_url,
                        label: 'YouTube',
                        openInNewTab: !isTouchDevice,
                        icon: '<svg viewBox="0 0 24 24" aria-hidden="true"><rect x="2.5" y="6.5" width="19" height="11" rx="3"/><path d="M10.5 9.7v4.6L15.2 12z"/></svg>',
                    },
                    {
                        href: outlet.website_url,
                        label: 'Website',
                        openInNewTab: true,
                        icon: '<svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="8.5"/><path d="M3.5 12h17M12 3.5c2.3 2.6 3.5 5.4 3.5 8.5s-1.2 5.9-3.5 8.5M12 3.5C9.7 6.1 8.5 8.9 8.5 12s1.2 5.9 3.5 8.5"/></svg>',
                    },
                    {
                        href: outlet.map_url,
                        label: 'Location',
                        openInNewTab: !isTouchDevice,
                        icon: '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 21s6.2-5.1 6.2-10A6.2 6.2 0 0 0 12 4.8 6.2 6.2 0 0 0 5.8 11c0 4.9 6.2 10 6.2 10z"/><circle cx="12" cy="11" r="2.1"/></svg>',
                    },
                ].filter((link) => Boolean(link.href));

                if (links.length) {
                    const actions = document.createElement('div');
                    actions.className = 'outlet-link-icons';

                    links.forEach((link) => {
                        const anchor = document.createElement('a');
                        anchor.className = 'outlet-link-icon';
                        anchor.href = link.href;
                        anchor.setAttribute('aria-label', link.label);
                        anchor.title = link.label;
                        anchor.innerHTML = link.icon;

                        if (link.openInNewTab) {
                            anchor.target = '_blank';
                            anchor.rel = 'noopener';
                        }

                        actions.append(anchor);
                    });

                    item.append(actions);
                }

                outletList.append(item);
            });

            group.append(heading, outletList);
            directoryList.append(group);
        });

        setPageState('results');
    };

    const resetDirectory = () => {
        directoryTitle.textContent = 'Choose a region to see stores.';
        directoryMessage.textContent = 'Store addresses will appear here as soon as you select a region.';
        directoryList.replaceChildren();
        setPageState('idle');
    };

    const revealResults = () => {
        directory.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
    };

    const showOutlets = async () => {
        const state = stateSelect.value;

        if (!state) {
            resetDirectory();
            return;
        }

        setPageState('searching');
        directoryTitle.textContent = `Stores in ${state}`;
        directoryMessage.textContent = 'Looking up retail outlets…';
        directoryList.replaceChildren();
        revealResults();

        try {
            const url = new URL(dealersUrl, window.location.origin);
            url.searchParams.set('state', state);

            const response = await fetch(url.toString(), {
                headers: {
                    Accept: 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                },
            });

            if (!response.ok) {
                throw new Error('Unable to load dealers.');
            }

            const payload = await response.json();
            renderDistricts(payload.state || state, payload.districts || []);
            revealResults();
        } catch {
            directoryMessage.textContent = 'Something went wrong while loading stores. Please try again.';
            directoryList.replaceChildren();
            setPageState('results');
        }
    };

    stateSelect.addEventListener('change', () => {
        void showOutlets();
    });
}

initMobileMenu();
initRevealAnimations();
initCarousels();
initStoreFinder();
