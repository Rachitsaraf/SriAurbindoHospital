<header id="page-header" <?php Healsoul::header_class(); ?>>
	<div id="page-header-inner" class="page-header-inner" data-sticky="1">
		<div class="container-fluid">
			<div class="row">
				<div class="col-xs-12">
					<div class="header-wrap">

						<?php get_template_part( 'components/branding' ); ?>

						<div class="header-right">
							<?php get_template_part( 'components/navigation' ); ?>

							<?php Healsoul_Templates::header_search_button(); ?>

							<?php Healsoul_Woo::header_mini_cart(); ?>

							<?php Healsoul_Templates::header_open_mobile_menu_button(); ?>

							<?php Healsoul_Templates::header_button( array( 'extra_class' => 'glint-effect' ) ); ?>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</header>
