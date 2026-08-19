document.addEventListener('DOMContentLoaded', () => {
    const navContainer = document.getElementById('nav-links-container');
    const indicator = document.getElementById('nav-indicator');
    const navItems = document.querySelectorAll('.nav-item');

    if (navContainer && indicator && navItems.length > 0) {
        let activeItem = document.querySelector('.nav-item[data-active="true"]') || navItems[0];

        const moveIndicator = (element) => {
            indicator.style.width = `${element.offsetWidth}px`;
            indicator.style.left = `${element.offsetLeft}px`;
            indicator.style.height = `${element.offsetHeight}px`;
            indicator.style.top = `${element.offsetTop}px`;
        };

        const updateTextColors = (hoveredElement) => {
            navItems.forEach(item => {
                if (item === hoveredElement) {
                    item.classList.remove('text-slate-600', 'hover:text-brand-navy');
                    item.classList.add('text-white', 'font-bold');
                } else {
                    item.classList.remove('text-white', 'font-bold');
                    item.classList.add('text-slate-600', 'hover:text-brand-navy');
                }
            });
        };

        setTimeout(() => {
            moveIndicator(activeItem);
            updateTextColors(activeItem);
            indicator.style.opacity = '1';
        }, 100);

        navItems.forEach(item => {
            item.addEventListener('mouseenter', (e) => {
                moveIndicator(e.target);
                updateTextColors(e.target);
            });
        });

        navContainer.addEventListener('mouseleave', () => {
            moveIndicator(activeItem);
            updateTextColors(activeItem);
        });

        navItems.forEach(item => {
            item.addEventListener('click', (e) => {
                activeItem = e.target;
                moveIndicator(activeItem);
                updateTextColors(activeItem);
            });
        });

        window.addEventListener('resize', () => {
            moveIndicator(activeItem);
        });
    }
});
