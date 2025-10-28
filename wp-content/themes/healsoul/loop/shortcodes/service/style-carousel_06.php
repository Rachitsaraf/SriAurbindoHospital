<?php
while ( $healsoul_query->have_posts() ) :
	$healsoul_query->the_post();
	$classes = array( 'service-item swiper-slide' );

	$meta        = unserialize( get_post_meta( get_the_ID(), 'insight_service_options', true ) );
	$service_icon = Healsoul_Helper::get_the_post_meta( $meta, 'service_icon', '' );
	$service_trending = Healsoul_Helper::get_the_post_meta( $meta, 'service_trending', '' );
	?>
	<div <?php post_class( implode( ' ', $classes ) ); ?>>
		<div class="post-item-wrap">
			<?php
			if($service_trending === 'yes') { ?>
				<div class="trending-label">
					<i class="fas fa-star"></i>
				</div>
			<?php }
			?>

			<?php if ( $service_icon !== '' ) { ?>
				<div class="post-icon-wrap">
					<div class="post-icon">
						<i class="<?php echo esc_attr( $service_icon ); ?>"></i>
					</div>
					<div class="post-icon-overlay"></div>
				</div>
			<?php } ?>

			<div class="post-info">

				<h3 class="post-title">
					<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
				</h3>

				<div class="post-excerpt text-color">
					<?php Healsoul_Templates::excerpt( array(
						'limit' => 90,
						'type'  => 'character',
					) ); ?>
				</div>

				<div class="post-read-more">
					<a href="<?php the_permalink(); ?>">
						<span class="btn-text">
							<?php esc_html_e( 'More Details', 'healsoul' ); ?>
						</span>
						<span class="btn-icon fas fa-angle-double-right"></span>
					</a>
				</div>

			</div>
		</div>
	</div>
<?php endwhile;
