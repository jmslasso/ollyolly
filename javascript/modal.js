(() => {
    const modal = document.getElementById('quote-modal');
    if (!modal) return;

    const open = () => {
        modal.classList.remove('hidden');
        document.body.classList.add('overflow-hidden');
    };

    const close = () => {
        modal.classList.add('hidden');
        document.body.classList.remove('overflow-hidden');
    };

    document.addEventListener('click', (e) => {
        if (e.target.closest('[data-open-quote]')) {
            e.preventDefault();
            open();
        }

        if (e.target.closest('[data-close-modal]')) {
            close();
        }
    });

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') close();
    });
})();
