<header id="page-header" <?php Healsoul::header_class(); ?>>
	<div id="page-header-inner" class="page-header-inner" data-sticky="1">
		<div class="container">
			<div class="row">
				<div class="col-xs-12">
					<div class="header-wrap">

						<?php get_template_part( 'components/branding' ); ?>

						<?php get_template_part( 'components/navigation' ); ?>

						<div class="header-right">
							<?php Healsoul_Templates::header_button(); ?>

							<?php Healsoul_Templates::header_open_mobile_menu_button(); ?>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>

	<div class="header-below">
		<div class="container">
			<div class="row">
				<div class="col-xs-12">
					<div class="header-below-inner">
						<div class="header-below-left">
							<?php Healsoul_Templates::header_info_slider( array(
								'gutter' => 0
							) ); ?>
						</div>
						<div class="header-below-right">
							<?php Healsoul_Templates::header_language_switcher(); ?>

							<?php Healsoul_Templates::header_social_networks(); ?>

							<?php Healsoul_Templates::header_search_button(); ?>

							<?php Healsoul_Woo::header_mini_cart(); ?>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>

</header>
