<?php
/**
 * ACF Hero Section
 *
 * @package ollyolly
 */

// Get main hero group
$main_hero = get_field('main_hero');

// Get CTAs group
$hero_ctas = get_field('hero_ctas');

// Get review banner group
$hero_review_banner = get_field('hero_review_banner');

// Bail early if no hero content exists
if (!$main_hero) {
    return;
}

// Main hero fields
$hero_bg_image = $main_hero['hero_bg_image'] ?? null;
$hero_main_text = $main_hero['hero_main_text'] ?? '';
$hero_sub_text = $main_hero['hero_sub_text'] ?? '';
$hero_description = $main_hero['hero_description'] ?? '';

// CTA fields
$hero_cta_1 = $hero_ctas['hero_cta_1'] ?? null;
$hero_cta_2 = $hero_ctas['hero_cta_2'] ?? null;

// Review banner fields
$review_icon = $hero_review_banner['hero_banner_icon'] ?? '';
$review_desc = $hero_review_banner['hero_review_desc'] ?? '';
$review_text = $hero_review_banner['hero_review'] ?? '';
?>

<section class="hero-section">

    <?php if ($hero_bg_image): ?>
        <div class="hero-section__bg" style="background-image: url('<?php echo esc_url($hero_bg_image['url']); ?>');">
        </div>
    <?php endif; ?>

    <div class="hero-section__inner container mx-auto px-4">

        <div class="hero-section__content">

            <?php if ($hero_main_text): ?>
                <h1 class="hero-section__title mb-3">
                    <?php echo esc_html($hero_main_text); ?>
                </h1>
            <?php endif; ?>

            <?php if ($hero_sub_text): ?>
                <p class="hero-section__subtitle mb-3">
                    <?php echo esc_html($hero_sub_text); ?>
                </p>
            <?php endif; ?>

            <?php if ($hero_description): ?>
                <p class="hero-section__description mb-6">
                    <?php echo esc_html($hero_description); ?>
                </p>
            <?php endif; ?>

            <?php if ($hero_cta_1 || $hero_cta_2): ?>
                <div class="hero-section__ctas">

                    <?php if ($hero_cta_1): ?>
                        <a href="<?php echo esc_url($hero_cta_1['url']); ?>"
                            target="<?php echo esc_attr($hero_cta_1['target'] ?: '_self'); ?>"
                            class="hero-section__cta hero-section__cta--primary border-2 border-transparent hover:border-black transition-colors duration-300 ease-in-out">
                            <?php echo esc_html($hero_cta_1['title']); ?>
                        </a>
                    <?php endif; ?>

                    <?php if ($hero_cta_2): ?>
                        <a href="<?php echo esc_url($hero_cta_2['url']); ?>"
                            target="<?php echo esc_attr($hero_cta_2['target'] ?: '_self'); ?>"
                            class="hero-section__cta hero-section__cta--secondary border-2 border-transparent hover:border-[#F1C500] transition-colors duration-300 ease-in-out">
                            <?php echo esc_html($hero_cta_2['title']); ?>
                        </a>
                    <?php endif; ?>

                </div>
            <?php endif; ?>

            <?php if ($review_desc || $review_text): ?>
                <div class="hero-section__review">

                    <?php if ($review_icon): ?>
                        <span class="hero-section__review-icon">
                            <img src="<?php echo esc_url($review_icon); ?>" alt="" loading="lazy" class="max-w-[56px]" />
                        </span>
                    <?php endif; ?>

                    <div class="hero-section__review-parent flex flex-col gap-2.5">
                        <?php if ($review_text): ?>
                            <div class="hero-section__review-wrapper flex gap-4 items-center">
                                <svg width="116" height="24" viewBox="0 0 116 24" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path
                                        d="M10.812 2.42527C11.06 1.6619 12.14 1.6619 12.388 2.42527L14.0183 7.44287C14.1293 7.78426 14.4474 8.0154 14.8064 8.0154H20.0822C20.8848 8.0154 21.2186 9.04251 20.5692 9.5143L16.301 12.6154C16.0106 12.8263 15.889 13.2003 16 13.5417L17.6303 18.5593C17.8783 19.3227 17.0046 19.9575 16.3553 19.4857L12.087 16.3846C11.7966 16.1737 11.4034 16.1737 11.113 16.3846L6.84475 19.4857C6.19539 19.9575 5.32167 19.3227 5.56971 18.5593L7.20003 13.5417C7.31095 13.2003 7.18944 12.8263 6.89903 12.6154L2.6308 9.5143C1.98144 9.04251 2.31517 8.0154 3.11782 8.0154H8.39365C8.7526 8.0154 9.07074 7.78426 9.18166 7.44287L10.812 2.42527Z"
                                        fill="#F1C500" />
                                    <path
                                        d="M34.0119 2.42527C34.26 1.6619 35.3399 1.6619 35.588 2.42527L37.2183 7.44287C37.3292 7.78426 37.6473 8.0154 38.0063 8.0154H43.2821C44.0848 8.0154 44.4185 9.04251 43.7691 9.5143L39.5009 12.6154C39.2105 12.8263 39.089 13.2003 39.1999 13.5417L40.8302 18.5593C41.0783 19.3227 40.2046 19.9575 39.5552 19.4857L35.287 16.3846C34.9966 16.1737 34.6033 16.1737 34.3129 16.3846L30.0447 19.4857C29.3953 19.9575 28.5216 19.3227 28.7697 18.5593L30.4 13.5417C30.5109 13.2003 30.3894 12.8263 30.099 12.6154L25.8308 9.5143C25.1814 9.04251 25.5151 8.0154 26.3178 8.0154H31.5936C31.9526 8.0154 32.2707 7.78426 32.3816 7.44287L34.0119 2.42527Z"
                                        fill="#F1C500" />
                                    <path
                                        d="M57.2119 2.42527C57.4599 1.6619 58.5399 1.6619 58.7879 2.42527L60.4182 7.44287C60.5292 7.78426 60.8473 8.0154 61.2063 8.0154H66.4821C67.2847 8.0154 67.6185 9.04251 66.9691 9.5143L62.7009 12.6154C62.4105 12.8263 62.289 13.2003 62.3999 13.5417L64.0302 18.5593C64.2782 19.3227 63.4045 19.9575 62.7552 19.4857L58.4869 16.3846C58.1965 16.1737 57.8033 16.1737 57.5129 16.3846L53.2447 19.4857C52.5953 19.9575 51.7216 19.3227 51.9696 18.5593L53.5999 13.5417C53.7109 13.2003 53.5893 12.8263 53.2989 12.6154L49.0307 9.5143C48.3813 9.04251 48.7151 8.0154 49.5177 8.0154H54.7935C55.1525 8.0154 55.4706 7.78426 55.5816 7.44287L57.2119 2.42527Z"
                                        fill="#F1C500" />
                                    <path
                                        d="M80.4121 2.42527C80.6601 1.6619 81.7401 1.6619 81.9881 2.42527L83.6184 7.44287C83.7294 7.78426 84.0475 8.0154 84.4065 8.0154H89.6823C90.4849 8.0154 90.8187 9.04251 90.1693 9.5143L85.9011 12.6154C85.6107 12.8263 85.4891 13.2003 85.6001 13.5417L87.2304 18.5593C87.4784 19.3227 86.6047 19.9575 85.9553 19.4857L81.6871 16.3846C81.3967 16.1737 81.0035 16.1737 80.7131 16.3846L76.4448 19.4857C75.7955 19.9575 74.9218 19.3227 75.1698 18.5593L76.8001 13.5417C76.911 13.2003 76.7895 12.8263 76.4991 12.6154L72.2309 9.5143C71.5815 9.04251 71.9153 8.0154 72.7179 8.0154H77.9937C78.3527 8.0154 78.6708 7.78426 78.7818 7.44287L80.4121 2.42527Z"
                                        fill="#F1C500" />
                                    <path
                                        d="M103.612 2.42527C103.86 1.6619 104.94 1.6619 105.188 2.42527L106.818 7.44287C106.929 7.78426 107.247 8.0154 107.606 8.0154H112.882C113.685 8.0154 114.019 9.04251 113.369 9.5143L109.101 12.6154C108.811 12.8263 108.689 13.2003 108.8 13.5417L110.43 18.5593C110.678 19.3227 109.805 19.9575 109.155 19.4857L104.887 16.3846C104.597 16.1737 104.203 16.1737 103.913 16.3846L99.6448 19.4857C98.9954 19.9575 98.1217 19.3227 98.3698 18.5593L100 13.5417C100.111 13.2003 99.9895 12.8263 99.6991 12.6154L95.4309 9.5143C94.7815 9.04251 95.1152 8.0154 95.9179 8.0154H101.194C101.553 8.0154 101.871 7.78426 101.982 7.44287L103.612 2.42527Z"
                                        fill="#F1C500" />
                                </svg>
                                <p class="hero-section__review-text">
                                    <?php echo esc_html($review_text); ?>
                                </p>
                            </div>
                        <?php endif; ?>

                        <?php if ($review_desc): ?>
                            <div class="hero-section__review-desc">
                                <?php echo wp_kses_post($review_desc); ?>
                            </div> <?php endif; ?>
                    </div> <?php endif; ?>
            </div>
        </div>

    </div>

</section>