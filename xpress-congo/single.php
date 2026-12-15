<?php
/**
 * Article individuel.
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

				<header class="xc-article-hero">
					<div style="display:flex;align-items:center;gap:10px;flex-wrap:wrap;">
						<?php echo xc_category_link(); ?>
						<?php xc_sponsored_badge(); ?>
					</div>
					<h1><?php the_title(); ?></h1>
					<?php
					$xc_dek = get_the_excerpt();
					if ( $xc_dek && has_excerpt() ) :
						?>
						<p class="xc-dek"><?php echo esc_html( $xc_dek ); ?></p>
						<?php
					endif;
					?>
					<div class="xc-article-meta">
						<?php xc_author_inline(); ?>
						<span class="xc-meta__sep">·</span>
						<span><?php echo xc_date(); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
						<span class="xc-meta__sep">·</span>
						<span><?php echo esc_html( xc_reading_time() ); ?></span>
						<span class="xc-article-meta__spacer"></span>
						<?php xc_share_buttons(); ?>
					</div>
				</header>

				<?php if ( has_post_thumbnail() ) : ?>
					<figure class="xc-article-figure">
						<?php
						echo get_the_post_thumbnail( null, 'xc-hero', array( 'class' => 'xc-thumb' ) ); // phpcs:ignore WordPress.Security.EscapeOutput
						$xc_caption = get_the_post_thumbnail_caption();
						if ( $xc_caption ) :
							?>
							<figcaption class="xc-caption"><?php echo wp_kses_post( $xc_caption ); ?></figcaption>
							<?php
						endif;
						?>
					</figure>
				<?php endif; ?>

				<?php
				$xc_modified = get_the_modified_time( 'U' );
				$xc_published = get_the_time( 'U' );
				if ( $xc_modified && ( $xc_modified - $xc_published ) > 86400 ) :
					?>
					<p class="xc-update-note">
						<?php
						printf(
							/* translators: %s: date de mise à jour */
							esc_html__( 'Article mis à jour le %s. Les mises à jour et corrections sont signalées de manière visible.', 'xpress-congo' ),
							esc_html( get_the_modified_date() )
						);
						?>
					</p>
				<?php endif; ?>

				<div class="xc-split">
					<div>
						<div class="xc-entry">
							<?php the_content(); ?>
							<?php
							wp_link_pages( array(
								'before' => '<div class="xc-pagination"><div class="nav-links">',
								'after'  => '</div></div>',
							) );
							?>
						</div>

						<?php the_tags( '<div class="xc-tags">', '', '</div>' ); ?>

						<div class="xc-author-box">
							<?php echo get_avatar( get_the_author_meta( 'ID' ), 56 ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
							<div>
								<h3><?php echo esc_html( get_the_author() ); ?></h3>
								<p><?php echo esc_html( get_the_author_meta( 'description' ) ? get_the_author_meta( 'description' ) : __( 'Journaliste à la rédaction de Xpress Congo.', 'xpress-congo' ) ); ?></p>
							</div>
						</div>

						<?php
						// Articles liés.
						$xc_cats = wp_get_post_categories( get_the_ID() );
						if ( $xc_cats ) :
							$xc_related = new WP_Query( array(
								'category__in'        => $xc_cats,
								'post__not_in'        => array( get_the_ID() ),
								'posts_per_page'      => 3,
								'ignore_sticky_posts' => true,
								'no_found_rows'       => true,
							) );
							if ( $xc_related->have_posts() ) :
								?>
								<section class="xc-section" style="max-width:760px;margin-inline:auto;">
									<div class="xc-section__head">
										<h2 class="xc-section__title"><?php esc_html_e( 'À lire aussi', 'xpress-congo' ); ?></h2>
									</div>
									<div class="xc-grid-3 is-fixed">
										<?php
										while ( $xc_related->have_posts() ) :
											$xc_related->the_post();
											?>
											<article <?php post_class( 'xc-card' ); ?>>
												<?php xc_thumbnail( 'xc-card', '4x3' ); ?>
												<h3 class="xc-card__title" style="font-size:.98rem;"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
												<div class="xc-meta"><span><?php echo esc_html( get_the_date() ); ?></span></div>
											</article>
											<?php
										endwhile;
										wp_reset_postdata();
										?>
									</div>
								</section>
								<?php
							endif;
						endif;
						?>

					</div>

					<?php get_sidebar(); ?>
				</div>

			</article>
			<?php
		endwhile;
		?>
	</div>
</main>

<?php
get_footer();
