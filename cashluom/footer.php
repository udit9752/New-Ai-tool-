<?php
/**
 * The template for displaying the footer
 *
 * Contains the closing of the #content div and all content after.
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package Cashluom
 */

?>

	</main><!-- #content -->

	<footer id="colophon" class="site-footer">
		<div class="container">
			<nav class="footer-menu">
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'footer',
						'menu_id'        => 'footer-menu',
						'container'      => '',
						'items_wrap'     => '<ul>%3$s</ul>',
						'depth'          => 1, // Only top-level items
					)
				);
				?>
			</nav>
			<div class="site-info">
				&copy; <?php echo date( 'Y' ); ?> <?php bloginfo( 'name' ); ?>. <?php esc_html_e( 'All Rights Reserved.', 'cashluom' ); ?>
			</div><!-- .site-info -->
		</div>
	</footer><!-- #colophon -->
</div><!-- #page -->

<?php wp_footer(); ?>

</body>
</html>
