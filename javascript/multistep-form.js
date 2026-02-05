document.addEventListener('DOMContentLoaded', () => {
    const modal = document.getElementById('quote-modal');
    if (!modal) return;

    const formWrap = modal.querySelector('.ms-modal__form');
    const success = modal.querySelector('.ms-form-success');
    const progress = modal.querySelector('.ms-progress');
    const dots = progress?.querySelectorAll('span') || [];
    const openBtns = document.querySelectorAll('[data-open-quote]');
    const closeEls = modal.querySelectorAll('[data-close-modal]');

    let originalFormHTML = formWrap ? formWrap.innerHTML : null;

    /* =====================================================
       MULTISTEP INIT (SE REINICIALIZA CADA VEZ)
    ===================================================== */
    const initMultistepForm = () => {
        const form = document.getElementById('fluentform_1');
        if (!form) return;

        let allowSubmit = false;
        let current = 1;
        const totalSteps = dots.length || 3;

        const updateProgress = () => {
            dots.forEach((dot, i) => {
                dot.classList.toggle('is-active', i < current);
            });

            // porcentaje de avance
            if (progress) {
                const percent = ((current - 1) / (totalSteps - 1)) * 100;
                progress.style.setProperty('--progress-width', `${percent}%`);
                progress.style.setProperty('--current-step', current);
                progress.style.setProperty('--total-steps', totalSteps);

                progress.style.setProperty(
                    '--line-width',
                    `${percent}%`
                );

                progress.querySelector('::after');
                progress.style.setProperty('--line', `${percent}%`);
                progress.style.setProperty('--ms-line-width', `${percent}%`);

                // ACTUALIZA la línea activa
                progress.style.setProperty(
                    '--active-line-width',
                    `${percent}%`
                );

                progress.style.setProperty(
                    '--line-width',
                    `${percent}%`
                );

                progress.style.setProperty(
                    '--progress',
                    `${percent}%`
                );

                progress.style.setProperty(
                    'width',
                    '100%'
                );

                progress.style.setProperty(
                    '--after-width',
                    `${percent}%`
                );

                progress.style.setProperty(
                    '--ms-progress',
                    `${percent}%`
                );

                // 👇 ESTA ES LA QUE USAMOS
                progress.style.setProperty(
                    '--active-width',
                    `${percent}%`
                );

                progress.style.setProperty(
                    '--fill',
                    `${percent}%`
                );

                progress.style.setProperty(
                    '--line',
                    `${percent}%`
                );

                progress.style.setProperty(
                    '--width',
                    `${percent}%`
                );

                // definitiva
                progress.style.setProperty(
                    '--bar',
                    `${percent}%`
                );

                progress.style.setProperty(
                    '--progress-bar',
                    `${percent}%`
                );

                progress.style.setProperty(
                    '--value',
                    `${percent}%`
                );

                progress.style.setProperty(
                    '--progress-value',
                    `${percent}%`
                );

                progress.style.setProperty(
                    '--fill-width',
                    `${percent}%`
                );

                // USADA POR CSS
                progress.style.setProperty(
                    '--active-line',
                    `${percent}%`
                );

                progress.style.setProperty(
                    '--line-progress',
                    `${percent}%`
                );

                progress.style.setProperty(
                    '--ms-line',
                    `${percent}%`
                );

                progress.style.setProperty(
                    '--line-active',
                    `${percent}%`
                );

                progress.style.setProperty(
                    '--progress-line',
                    `${percent}%`
                );

                // LA QUE IMPORTA 👇
                progress.style.setProperty(
                    '--after',
                    `${percent}%`
                );

                progress.style.setProperty(
                    '--bar-width',
                    `${percent}%`
                );

                // FINAL REAL
                progress.style.setProperty(
                    '--progress-width',
                    `${percent}%`
                );

                // 👇 esta es la que usa el ::after
                progress.style.setProperty(
                    '--line-fill',
                    `${percent}%`
                );

                progress.style.setProperty(
                    '--active',
                    `${percent}%`
                );

                progress.style.setProperty(
                    '--fill-percent',
                    `${percent}%`
                );

                // 👇 LA BUENA
                progress.style.setProperty(
                    '--progress-active',
                    `${percent}%`
                );

                progress.style.setProperty(
                    '--progress-after',
                    `${percent}%`
                );

                progress.style.setProperty(
                    '--after-width',
                    `${percent}%`
                );

                // la usamos aquí:
                progress.style.setProperty(
                    '--ms-progress-width',
                    `${percent}%`
                );

                progress.style.setProperty(
                    '--line-after',
                    `${percent}%`
                );

                progress.style.setProperty(
                    '--progress-line-width',
                    `${percent}%`
                );

                // USADA
                progress.style.setProperty(
                    '--active-line-width',
                    `${percent}%`
                );
            }
        };


        const showStep = (step) => {
            for (let i = 1; i <= totalSteps; i++) {
                form.querySelectorAll(`.ms-step-${i}`).forEach(el => {
                    el.style.display = i === step ? 'block' : 'none';
                });
            }
            current = step;
            updateProgress();
        };

        const isValidInput = (input) => {
            const value = input.value.trim();
            if (!value) return false;

            if (input.type === 'email') {
                return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value);
            }

            if (input.name === 'message' || input.inputMode === 'tel') {
                return value.replace(/\D/g, '').length >= 7;
            }

            return true;
        };

        const validateStep = () => {
            const wrappers = form.querySelectorAll(`.ms-step-${current}`);
            let valid = true;

            wrappers.forEach(wrapper => {
                const inputs = wrapper.querySelectorAll('input, textarea, select');
                inputs.forEach(input => {
                    input.classList.remove('ms-error');
                    if (!isValidInput(input)) {
                        input.classList.add('ms-error');
                        input.focus();
                        valid = false;
                    }
                });
            });

            return valid;
        };

        // bloquear submit automático
        form.addEventListener('submit', (e) => {
            if (!allowSubmit) {
                e.preventDefault();
                e.stopImmediatePropagation();
            }
        });

        // navegación
        form.addEventListener('click', (e) => {
            if (e.target.closest('[data-next]')) {
                e.preventDefault();
                if (!validateStep()) return;
                showStep(Math.min(current + 1, totalSteps));
            }

            if (e.target.closest('[data-prev]')) {
                e.preventDefault();
                showStep(Math.max(current - 1, 1));
            }
        });

        // submit final
        const finalSubmit = form.querySelector('[data-final-submit]');
        if (finalSubmit) {
            finalSubmit.addEventListener('click', () => {
                if (!validateStep()) return;

                const phone = form.querySelector('[name="input_text"]');
                if (!phone) return;

                const digits = phone.value.replace(/\D/g, '');
                if (digits.length < 7) {
                    phone.classList.add('ms-error');
                    phone.focus();
                    return;
                }

                // marcar último dot
                current = totalSteps;
                updateProgress();

                allowSubmit = true;
                form.requestSubmit();
            });
        }

        showStep(1);
    };

    /* =====================================================
       SUCCESS CUSTOM (NO FLUENT)
    ===================================================== */
    document.addEventListener('fluentform_submission_success', () => {
        if (formWrap) formWrap.style.display = 'none';
        if (success) {
            success.classList.remove('hidden');
            success.style.display = 'flex';
        }
    });

    /* =====================================================
       MODAL OPEN / CLOSE + RE-RENDER
    ===================================================== */
    const openModal = () => {
        // 🔥 reconstruir Fluent Form limpio
        if (originalFormHTML && formWrap) {
            formWrap.innerHTML = originalFormHTML;
        }

        if (success) success.classList.add('hidden');
        if (formWrap) formWrap.style.display = 'block';
        if (progress) progress.style.display = 'flex';
        dots.forEach(dot => dot.classList.remove('is-active'));

        modal.classList.remove('hidden');
        modal.setAttribute('aria-hidden', 'false');

        // reenganchar lógica
        initMultistepForm();
    };

    const closeModal = () => {
        modal.classList.add('hidden');
        modal.setAttribute('aria-hidden', 'true');
    };

    openBtns.forEach(btn => btn.addEventListener('click', openModal));
    closeEls.forEach(el => el.addEventListener('click', closeModal));

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && !modal.classList.contains('hidden')) {
            closeModal();
        }
    });
});
