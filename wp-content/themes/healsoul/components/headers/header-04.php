<header id="page-header" <?php Healsoul::header_class(); ?>>
	<div id="page-header-inner" class="page-header-inner" data-sticky="1">
		<div class="container-fluid">
			<div class="row">
				<div class="col-xs-12">
					<div class="header-wrap">

						<?php get_template_part( 'components/branding' ); ?>

						<div class="header-right">
							<?php get_template_part( 'components/navigation' ); ?>
							<div class="header-right-wrap">
								<?php Healsoul_Templates::header_search_form(); ?>

								<?php Healsoul_Templates::header_language_switcher(); ?>

								<?php Healsoul_Woo::header_mini_cart(); ?>

								<?php Healsoul_Templates::header_social_networks( array(
									'tooltip_position' => 'bottom',
									'tooltip_skin'     => 'primary',
									'link_classes'     => 'circle-style',
								) ); ?>

								<?php Healsoul_Templates::header_open_mobile_menu_button(); ?>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</header>
