<?php
/**
 * The front page template file
 *
 * This is the most generic template file in a WordPress theme
 * and one of the two required files for a theme (the other being style.css).
 * It is used to display a page when nothing more specific matches a query.
 * E.g., it puts together the home page when no home.php file exists.
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package Cashluom
 */

get_header();
?>

<div class="container">

	<header class="blog-header">
		<div class="blog-badge">Cashluom Blog</div>
		<?php get_search_form(); ?>
	</header>

	<?php if ( have_posts() ) : ?>

		<div class="post-grid">

			<?php
			/* Start the Loop */
			while ( have_posts() ) :
				the_post();
				?>
				<article id="post-<?php the_ID(); ?>" <?php post_class( 'card' ); ?>>
					<?php if ( has_post_thumbnail() ) : ?>
						<a href="<?php the_permalink(); ?>">
							<?php the_post_thumbnail( 'large', array( 'class' => 'card-image' ) ); ?>
						</a>
					<?php endif; ?>

					<div class="card-content">
						<div class="card-category">
							<?php
							$categories = get_the_category();
							if ( ! empty( $categories ) ) {
								echo esc_html( $categories[0]->name );
							}
							?>
						</div>

						<h2 class="card-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>

						<div class="card-excerpt">
							<?php the_excerpt(); ?>
						</div>

						<div class="card-meta">
							<span><?php echo get_the_date(); ?></span> / <span><?php the_author(); ?></span>
						</div>

						<footer class="card-footer">
							<a href="<?php the_permalink(); ?>" class="card-read-more"><?php esc_html_e( 'Read article →', 'cashluom' ); ?></a>
						</footer>
					</div>
				</article><!-- #post-<?php the_ID(); ?> -->
				<?php
			endwhile;
			?>
		</div><!-- .post-grid -->

		<div class="pagination">
			<?php
			echo paginate_links(
				array(
					'prev_text' => __( '← Prev', 'cashluom' ),
					'next_text' => __( 'Next →', 'cashluom' ),
				)
			);
			?>
		</div>

	<?php else : ?>

		<h2><?php esc_html_e( 'Nothing Found', 'cashluom' ); ?></h2>
		<p><?php esc_html_e( 'It seems we can&rsquo;t find what you&rsquo;re looking for. Perhaps searching can help.', 'cashluom' ); ?></p>
		<?php get_search_form(); ?>

	<?php endif; ?>

</div><!-- .container -->

<?php
get_footer();
