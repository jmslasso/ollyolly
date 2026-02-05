<?php
/**
 * Header layout
 *
 * @package ollyolly
 */

// ACF Group field (page-level, not options)
$header_settings = get_field('header_settings');

$header_logo = $header_settings['header_logo'] ?? null;
$header_cta = $header_settings['header_cta'] ?? null;

// Get primary menu items manually
$locations = get_nav_menu_locations();
$menu_id = $locations['menu-1'] ?? null; // adjust slug if needed
$menu_items = $menu_id ? wp_get_nav_menu_items($menu_id) : [];
?>

<header id="masthead" class="site-header">
	<?php get_template_part('template-parts/layout/header-banner'); ?>
	<div class="site-header__inner flex  items-center justify-between container mx-auto px-4 py-3 lg:py-7">

		<!-- Logo -->
		<div class="site-header__brand">
			<a href="<?php echo esc_url(home_url('/')); ?>" rel="home">
				<?php if ($header_logo): ?>
					<img src="<?php echo esc_url($header_logo['url']); ?>"
						alt="<?php echo esc_attr($header_logo['alt']); ?>" class="max-w-[160px] lg:max-w-[273px]" loading="lazy" />
				<?php else: ?>
					<?php bloginfo('name'); ?>
				<?php endif; ?>
			</a>
		</div>

		<!-- Navigation -->
		<nav id="site-navigation" class="site-header__nav flex-1 justify-end hidden lg:flex"
			aria-label="<?php esc_attr_e('Main Navigation', 'ollyolly'); ?>">
			<ul id="primary-menu" class="site-header__menu flex items-center gap-8">

				<?php foreach ($menu_items as $item): ?>
					<li class="<?php echo esc_attr(
						implode(
							' ',
							array_filter(
								array_merge(
									$item->classes ?? [],
									['site-header__menu-item font-bold tracking-[0.5px] text-[#32484D] hover:border-b hover:border-b-[#18800c] hover:text-[#18800c] transition-colors duration-300 ease-in-out']
								)
							)
						)
					); ?>">
						<a href="<?php echo esc_url($item->url); ?>" class="site-header__menu-link" <?php if (in_array('current-menu-item', $item->classes ?? [], true)): ?>
								aria-current="page"
							<?php endif; ?>
							>
							<?php echo esc_html($item->title); ?>
						</a>
					</li>
				<?php endforeach; ?>

			</ul>
		</nav>

		<!-- Header CTA -->
		<?php if ($header_cta): ?>
			<a href="<?php echo esc_url($header_cta['url']); ?>"
				target="<?php echo esc_attr($header_cta['target'] ?: '_self'); ?>" class="site-header__cta ml-0 py-2 px-2 lg:py-4 lg:px-6 lg:ml-12 border-2 border-transparent hover:border-black transition-colors duration-300 ease-in-out"
				data-open-quote>
				<?php echo esc_html($header_cta['title']); ?>
			</a>
		<?php endif; ?>

	</div>

</header>