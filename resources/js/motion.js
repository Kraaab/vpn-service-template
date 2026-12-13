const reduced = matchMedia('(prefers-reduced-motion: reduce)');

if (!reduced.matches && 'IntersectionObserver' in window) {
    const observer = new IntersectionObserver((entries) => {
        for (const entry of entries) {
            if (!entry.isIntersecting) continue;
            entry.target.classList.add('reveal');
            observer.unobserve(entry.target);
        }
    });
    document.querySelectorAll('.steps li, .device-scene, .platforms, .questions, .closing').forEach(el => observer.observe(el));
}

// Keep the native summary keyboard behavior and delay closing until the height reaches the summary.
for (const item of document.querySelectorAll('.questions details')) {
    const header = item.querySelector('summary');
    let animation;
    let expanding;
    header.addEventListener('click', (event) => {
        if (reduced.matches || !item.animate) return;
        event.preventDefault();
        const from = item.offsetHeight;
        expanding = animation ? !expanding : !item.open;
        animation?.cancel();
        item.open = expanding;
        const to = item.offsetHeight;
        item.open = true;
        animation = item.animate([{height: from + 'px'}, {height: to + 'px'}], {
            duration: 330, easing: 'cubic-bezier(.22,.7,.22,1)',
        });
        animation.onfinish = () => {
            item.open = expanding;
            animation = null;
        };
    });
}
