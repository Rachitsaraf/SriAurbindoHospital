<?php
while ( $healsoul_query->have_posts() ) :
	$healsoul_query->the_post();
	$classes = array( 'case-study-item grid-item' );
	?>
	<div <?php post_class( implode( ' ', $classes ) ); ?>>
		<div class="post-item-wrap">
			<div class="post-thumbnail-wrap">
				<a href="<?php the_permalink(); ?>">
					<div class="post-thumbnail">
						<?php if ( has_post_thumbnail() ) { ?>
							<?php
							$image_url = get_the_post_thumbnail_url( null, 'full' );

							if ( $image_size !== '' ) {
								$_sizes  = explode( 'x', $image_size );
								$_width  = $_sizes[0];
								$_height = $_sizes[1];

								Healsoul_Helper::get_lazy_load_image( array(
									'url'    => $image_url,
									'width'  => $_width,
									'height' => $_height,
									'crop'   => true,
									'echo'   => true,
									'alt'    => get_the_title(),
								) );
							}
							?>
						<?php } else { ?>
							<?php Healsoul_Templates::image_placeholder( 370, 243 ); ?>
						<?php } ?>

					</div>
				</a>
			</div>
			<div class="post-info">
				<div class="post-categories">
					<?php echo get_the_term_list( get_the_ID(), 'case_study_category', '', ', ', '' ); ?>
				</div>
				<h5 class="post-title">
					<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
				</h5>
				<div class="post-excerpt">
					<?php Healsoul_Templates::excerpt( array(
						'limit' => 140,
						'type'  => 'character',
					) ); ?>
				</div>
				<div class="post-read-more">
					<a href="<?php the_permalink(); ?>" class="tm-button style-border-text tm-button-nm tm-button-secondary">
						<span class="btn-text" data-hover="<?php esc_attr_e( 'Learn More', 'healsoul' ) ?>">
							<?php esc_html_e( 'Learn More', 'healsoul' ); ?>
						</span>
					</a>
				</div>
			</div>
		</div>
	</div>
<?php endwhile;
