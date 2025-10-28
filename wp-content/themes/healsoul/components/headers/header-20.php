<header id="page-header" <?php Healsoul::header_class(); ?>>
	<div id="page-header-inner" class="page-header-inner" data-sticky="1">
		<div class="header-above-wrap">
			<div class="container-fluid">
				<div class="row">
					<div class="col-xs-12">
						<div class="header-above">
							<?php Healsoul_Templates::header_link_list(); ?>
							<?php Healsoul_Templates::header_social_networks(); ?>
						</div>
					</div>
				</div>
			</div>
		</div>

		<div class="header-below-wrap">
			<div class="container-fluid">
				<div class="row">
					<div class="col-xs-12">
						<div class="header-below">
							<div class="header-left">
								<?php get_template_part( 'components/branding' ); ?>
							</div>

							<?php get_template_part( 'components/navigation' ); ?>

							<div class="header-right">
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
	</div>
</header>
