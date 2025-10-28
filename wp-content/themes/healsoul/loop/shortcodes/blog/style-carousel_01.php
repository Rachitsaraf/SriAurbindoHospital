<?php
while ( $healsoul_query->have_posts() ) :
	$healsoul_query->the_post();
	$classes = array( 'post-item swiper-slide' );
	?>
	<div <?php post_class( implode( ' ', $classes ) ); ?>>
		<div class="post-item-wrap">
			<div class="post-feature-wrap">
				<?php get_template_part( 'loop/blog-classic/format' ); ?>
				<div class="post-date">
					<?php echo get_the_date( 'M d, Y' ); ?>
				</div>
			</div>

			<div class="post-info">
				<?php if ( has_category() ) : ?>
					<div class="post-categories">
						<?php the_category( ', ' ); ?>
					</div>
				<?php endif; ?>

				<?php get_template_part( 'loop/blog/title' ); ?>
			</div>
		</div>
	</div>
<?php endwhile;
