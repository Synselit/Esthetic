const header = document.querySelector('.site-header');
const menuToggle = document.querySelector('.menu-toggle');
const navigation = document.querySelector('#site-nav');

if (header && menuToggle && navigation) {
    const menuLabel = menuToggle.querySelector('span');
    const compactHeader = matchMedia('(max-width: 63.99rem)');
    const menuIsOpen = () => menuToggle.getAttribute('aria-expanded') === 'true';

    const setMenuOpen = (open) => {
        menuToggle.setAttribute('aria-expanded', String(open));
        menuLabel.textContent = open ? 'Закрити' : 'Меню';
        navigation.toggleAttribute('data-collapsed', !open);
    };

    const markCurrentSection = () => {
        navigation.querySelectorAll('a').forEach((link) => {
            if (link.hash === location.hash) link.setAttribute('aria-current', 'location');
            else link.removeAttribute('aria-current');
        });
    };

    setMenuOpen(false);
    menuToggle.hidden = false;
    markCurrentSection();
    window.addEventListener('hashchange', markCurrentSection);
    compactHeader.addEventListener('change', () => setMenuOpen(false));

    menuToggle.addEventListener('click', () => setMenuOpen(!menuIsOpen()));

    navigation.addEventListener('click', (event) => {
        const link = event.target.closest('a');
        if (!link || !menuIsOpen() || event.altKey || event.ctrlKey || event.metaKey || event.shiftKey) return;

        const heading = document.getElementById(link.hash.slice(1))?.querySelector('h2');
        if (heading) {
            heading.setAttribute('tabindex', '-1');
            heading.focus({ preventScroll: true });
        }
        setMenuOpen(false);
    });

    const closeMenuOutside = (event) => {
        if (menuIsOpen() && !header.contains(event.target)) setMenuOpen(false);
    };
    document.addEventListener('pointerdown', closeMenuOutside);
    document.addEventListener('focusin', closeMenuOutside);

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && menuIsOpen()) {
            setMenuOpen(false);
            menuToggle.focus();
        }
    });
}

const dialog = document.querySelector('.gallery-dialog');
const galleryLinks = Array.from(document.querySelectorAll('.gallery-link'));

if (dialog && typeof dialog.showModal === 'function' && galleryLinks.length) {
    const photo = dialog.querySelector('img');
    const caption = dialog.querySelector('.dialog-title');
    const position = dialog.querySelector('.dialog-position');
    const previous = dialog.querySelector('.dialog-prev');
    const next = dialog.querySelector('.dialog-next');
    let currentIndex = 0;
    let trigger;

    const showPhoto = (index) => {
        currentIndex = (index + galleryLinks.length) % galleryLinks.length;
        const link = galleryLinks[currentIndex];
        photo.src = link.href;
        photo.alt = link.querySelector('img').alt;
        caption.textContent = link.dataset.galleryTitle;
        position.textContent = (currentIndex + 1) + ' / ' + galleryLinks.length;
    };

    previous.hidden = next.hidden = galleryLinks.length < 2;

    galleryLinks.forEach((link, index) => {
        link.addEventListener('click', (event) => {
            if (event.altKey || event.ctrlKey || event.metaKey || event.shiftKey) return;

            event.preventDefault();
            trigger = link;
            showPhoto(index);
            dialog.showModal();
        });
    });

    previous.addEventListener('click', () => showPhoto(currentIndex - 1));
    next.addEventListener('click', () => showPhoto(currentIndex + 1));
    dialog.querySelector('.dialog-close').addEventListener('click', () => dialog.close());

    dialog.addEventListener('keydown', (event) => {
        if (event.key === 'ArrowLeft' || event.key === 'ArrowRight') {
            event.preventDefault();
            showPhoto(currentIndex + (event.key === 'ArrowLeft' ? -1 : 1));
        }
    });

    dialog.addEventListener('close', () => {
        photo.removeAttribute('src');
        trigger?.focus({ preventScroll: true });
    });
}

if ('IntersectionObserver' in window && matchMedia('(prefers-reduced-motion: no-preference)').matches) {
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(({ isIntersecting, target }) => {
            if (!isIntersecting) return;

            target.removeAttribute('data-enter-pending');
            observer.unobserve(target);
        });
    });

    document.querySelectorAll('[data-enter]').forEach((element) => {
        if (element.getBoundingClientRect().top >= window.innerHeight) {
            element.setAttribute('data-enter-pending', '');
            observer.observe(element);
        }
    });
}
