import './bootstrap';

document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('[data-dish]').forEach((item) => {
        const trigger = item.querySelector('.dish-trigger');
        if (!trigger || !item.querySelector('.dish-body')) return;

        trigger.addEventListener('click', () => {
            const isOpen = item.classList.contains('is-open');
            item.classList.toggle('is-open', !isOpen);
            trigger.setAttribute('aria-expanded', String(!isOpen));
        });
    });

    document.querySelectorAll('[data-promo]').forEach((item) => {
        const trigger = item.querySelector('.promo-ticket-trigger');
        if (!trigger) return;

        trigger.addEventListener('click', () => {
            const isOpen = item.classList.contains('is-open');
            item.classList.toggle('is-open', !isOpen);
            trigger.setAttribute('aria-expanded', String(!isOpen));
        });
    });

    const nav = document.getElementById('category-nav');
    if (!nav) return;

    enableDragScroll(nav);

    const catWrap = document.getElementById('cat-scroll-wrap');
    const links = nav.querySelectorAll('[data-category]');
    const sections = document.querySelectorAll('[data-section]');

    const getScrollOffset = () => (catWrap ? catWrap.offsetHeight : 0) + 8;

    const scrollToSection = (slug) => {
        const section = document.getElementById(`section-${slug}`);
        if (!section) return;

        const top = section.getBoundingClientRect().top + window.scrollY - getScrollOffset();
        window.scrollTo({ top, behavior: 'smooth' });
    };

    const scrollTileIntoView = (link) => {
        const navRect = nav.getBoundingClientRect();
        const linkRect = link.getBoundingClientRect();
        const current = nav.scrollLeft;
        const target = current + (linkRect.left - navRect.left) - (navRect.width / 2) + (linkRect.width / 2);

        nav.scrollTo({ left: target, behavior: 'smooth' });
    };

    const setActive = (slug) => {
        links.forEach((link) => {
            const active = link.dataset.category === slug;
            link.classList.toggle('cat-tile--active', active);
            if (active) scrollTileIntoView(link);
        });
    };

    links.forEach((link) => {
        link.addEventListener('click', (e) => {
            e.preventDefault();
            scrollToSection(link.dataset.category);
            setActive(link.dataset.category);
        });
    });

    const observer = new IntersectionObserver(
        (entries) => {
            const visible = entries
                .filter((e) => e.isIntersecting)
                .sort((a, b) => b.intersectionRatio - a.intersectionRatio)[0];

            if (visible) {
                setActive(visible.target.dataset.section);
            }
        },
        { rootMargin: `-${getScrollOffset() + 20}px 0px -55% 0px`, threshold: [0, 0.25, 0.5] }
    );

    sections.forEach((section) => observer.observe(section));
});

function enableDragScroll(el) {
    let isDown = false;
    let startX = 0;
    let scrollLeft = 0;
    let moved = false;

    el.addEventListener('mousedown', (e) => {
        isDown = true;
        moved = false;
        startX = e.pageX;
        scrollLeft = el.scrollLeft;
        el.classList.add('is-dragging');
    });

    el.addEventListener('mousemove', (e) => {
        if (!isDown) return;
        e.preventDefault();
        const walk = startX - e.pageX;
        if (Math.abs(walk) > 3) moved = true;
        el.scrollLeft = scrollLeft + walk;
    });

    const end = () => {
        isDown = false;
        el.classList.remove('is-dragging');
    };

    el.addEventListener('mouseup', end);
    el.addEventListener('mouseleave', end);

    el.querySelectorAll('a').forEach((link) => {
        link.addEventListener('click', (e) => {
            if (moved) {
                e.preventDefault();
                e.stopPropagation();
            }
        }, true);
    });
}
