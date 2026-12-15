<?php
/**
 * Pages statiques (À propos, Contact, Mentions légales…).
 *
 * @package Xpress_Congo
 */

get_header();
?>

<main id="xc-content" class="xc-main">
	<div class="xc-container">
		<?php
		while ( have_posts() ) :
			the_post();
			?>
			<article <?php post_class(); ?>>
				<header class="xc-page-head" style="max-width:760px;margin-inline:auto;">
					<h1><?php the_title(); ?></h1>
					<?php if ( has_excerpt() ) : ?>
						<p class="xc-page-head__desc"><?php echo esc_html( get_the_excerpt() ); ?></p>
					<?php endif; ?>
				</header>

				<?php if ( has_post_thumbnail() ) : ?>
					<figure class="xc-article-figure" style="max-width:760px;">
						<?php echo get_the_post_thumbnail( null, 'xc-hero', array( 'class' => 'xc-thumb' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
					</figure>
				<?php endif; ?>

				<div class="xc-entry">
					<?php the_content(); ?>
					<?php
					wp_link_pages( array(
						'before' => '<div class="xc-pagination"><div class="nav-links">',
						'after'  => '</div></div>',
					) );
					?>
				</div>

				<?php if ( comments_open() || get_comments_number() ) : ?>
					<div class="xc-comments"><?php comments_template(); ?></div>
				<?php endif; ?>
			</article>
			<?php
		endwhile;
		?>
	</div>
</main>

<?php
get_footer();
