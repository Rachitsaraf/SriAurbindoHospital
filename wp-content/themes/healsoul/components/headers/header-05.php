<header id="page-header" <?php Healsoul::header_class(); ?>>
	<div id="page-header-inner" class="page-header-inner" data-sticky="1">
		<div class="container-fluid">
			<div class="row">
				<div class="col-xs-12">
					<div class="header-wrap">

						<?php get_template_part( 'components/branding' ); ?>

						<?php get_template_part( 'components/navigation' ); ?>

						<div class="header-right">
							<?php Healsoul_Templates::header_search_button(); ?>

							<?php Healsoul_Woo::header_mini_cart(); ?>

							<?php Healsoul_Templates::header_open_mobile_menu_button(); ?>

							<?php Healsoul_Templates::header_open_canvas_sidebar_button(); ?>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>

	<?php get_template_part( 'components/off-canvas-about' ); ?>

</header>
