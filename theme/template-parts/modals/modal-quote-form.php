<div id="quote-modal" class="ms-modal hidden">
    <div class="ms-modal__overlay" data-close-modal></div>

    <div class="ms-modal__content">

        <!-- HEADER SIEMPRE VISIBLE -->
        <header class="ms-form-header">
            <h2 class="ms-form-title text-[28px] lg:text-4xl leading-9 lg:leading-11 font-bold mb-3">
                <?php echo esc_html('Don’t wait any longer!'); ?>
            </h2>
            <p class="ms-form-subtitle text-sm leading-6 tracking-[0.5px] font-normal">
                <?php echo esc_html('Fill out this form and we’ll create the landscape of your dreams.'); ?>
            </p>
        </header>

        <!-- FORM -->
        <div class="ms-modal__form">
            <?php echo do_shortcode('[fluentform id="1"]'); ?>
        </div>

        <div class="ms-form-success hidden py-8 gap-5">
            <div class="ms-success-icon">
                <svg width="40" height="40" viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <rect width="40" height="40" rx="20" fill="#22B712" />
                    <path
                        d="M16.0036 24.4784L10.9009 19.3757L9.19995 21.0766L16.0036 27.8802L30.5827 13.301L28.8818 11.6001L16.0036 24.4784Z"
                        fill="white" />
                </svg>
            </div>
            <div class="ms-success-final flex flex-col gap-4">
                <h3 class="text-[#161E20] text-2xl leading-8 font-semibold">
                    <?php echo esc_html('Thank you!'); ?>
                </h3>
                <p class="text-[#161E20] text-sm leading-6 tracking-[0.5px] font-normal">
                    <?php echo esc_html('We’ve received your information and we’ll get back to you.'); ?>
                </p>
            </div>
        </div>

        <!-- PROGRESS -->
        <div class="ms-progress w-full justify-between">
            <span></span><span></span><span></span><span></span>
        </div>

    </div>
</div>