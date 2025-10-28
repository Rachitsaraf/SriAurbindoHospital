<header id="page-header" <?php Healsoul::header_class(); ?>>
	<div id="page-header-inner" class="page-header-inner" data-sticky="1">
		<div class="container-fluid">
			<div class="row">
				<div class="col-xs-12">
					<div class="header-wrap">

						<?php get_template_part( 'components/branding' ); ?>

						<?php get_template_part( 'components/navigation' ); ?>

						<div class="header-right">
							<?php
							$info_icon     = Healsoul::setting( 'header_style_22_info_icon' );
							$info_text     = Healsoul::setting( 'header_style_22_info_text' );
							$info_sub_text = Healsoul::setting( 'header_style_22_info_sub_text' );
							$info_link     = Healsoul::setting( 'header_style_22_info_link' );
							?>

							<?php if ( $info_text !== '' || $info_sub_text !== '' ): ?>
								<?php if ( $info_link !== '' ) : ?>
									<a href="<?php echo esc_url( $info_link ) ?>">
								<?php endif; ?>

										<div class="header-right-info">
											<div class="info-wrap">
												<?php if ( $info_icon !== '' ): ?>
													<div class="info-icon">
														<span class="<?php echo esc_attr( $info_icon ); ?>"></span>
													</div>
												<?php endif; ?>

												<div class="info-content">
													<?php if ( $info_text !== '' ): ?>
														<div class="info-text"><?php echo esc_html( $info_text ); ?></div>
													<?php endif; ?>

													<?php if ( $info_sub_text !== '' ): ?>
														<h6 class="info-sub-text"><?php echo esc_html( $info_sub_text ); ?></h6>
													<?php endif; ?>
												</div>

											</div>
										</div>

								<?php if ( $info_link !== '' ) : ?>
									</a>
								<?php endif; ?>
							<?php endif; ?>

							<?php Healsoul_Templates::header_social_networks( array(
								                                                  'tooltip_position' => 'bottom',
							                                                  ) ); ?>
							<?php Healsoul_Templates::header_language_switcher(); ?>
							<?php Healsoul_Templates::header_search_button(); ?>
							<?php Healsoul_Woo::header_mini_cart(); ?>
							<?php Healsoul_Templates::header_open_mobile_menu_button(); ?>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</header>
