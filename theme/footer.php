<?php
/**
 * The template for displaying the footer
 *
 * Contains the closing of the `#content` element and all content thereafter.
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package ollyolly
 */

?>

</div><!-- #content -->

<?php get_template_part('template-parts/layout/footer', 'content'); ?>

<?php get_template_part('template-parts/modals/modal-quote-form'); ?>
</div><!-- #page -->

<?php wp_footer(); ?>




</body>

</html>