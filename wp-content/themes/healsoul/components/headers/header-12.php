<header id="page-header" <?php Healsoul::header_class(); ?>>
	<div id="page-header-inner" class="page-header-inner" data-sticky="1" data-header-position="left">
		<div class="header-wrap">
			<?php get_template_part( 'components/branding' ); ?>

			<?php Healsoul_Templates::header_search_form(); ?>
			<?php Healsoul_Templates::header_search_button(); ?>
			<?php Healsoul_Woo::header_mini_cart(); ?>
			<?php Healsoul_Templates::header_language_switcher(); ?>
			<?php get_template_part( 'components/navigation', 'vertical' ); ?>

			<div class="header-bottom">
				<?php Healsoul_Templates::header_social_networks( array(
					'tooltip_position' => 'top',
					'tooltip_enable'   => false,
				) ); ?>

				<?php Healsoul_Templates::header_text(); ?>

				<?php Healsoul_Templates::header_open_mobile_menu_button(); ?>
			</div>
		</div>
	</div>
</header>
