<?php
/**
 * The template for displaying all single posts
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/#single-post
 *
 * @package Cashluom
 */

get_header();
?>

<div class="container">

	<?php
	while ( have_posts() ) :
		the_post();
		?>

		<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
			<header class="single-post-header">
				<h1 class="single-post-title"><?php the_title(); ?></h1>
				<div class="single-post-meta">
					<span><?php echo get_the_date(); ?></span> / <span><?php the_author(); ?></span>
				</div>
			</header><!-- .entry-header -->

			<?php if ( has_post_thumbnail() ) : ?>
				<div class="single-post-thumbnail">
					<?php the_post_thumbnail( 'full' ); ?>
				</div>
			<?php endif; ?>

			<div class="post-content">
				<?php
				the_content();

				wp_link_pages(
					array(
						'before' => '<div class="page-links">' . esc_html__( 'Pages:', 'cashluom' ),
						'after'  => '</div>',
					)
				);
				?>
			</div><!-- .post-content -->

		</article><!-- #post-<?php the_ID(); ?> -->

		<?php
		// If comments are open or we have at least one comment, load up the comment template.
		if ( comments_open() || get_comments_number() ) :
			comments_template();
		endif;

	endwhile; // End of the loop.
	?>

</div><!-- .container -->

<?php
get_footer();
