<?php
$text = Healsoul::setting( 'top_bar_style_06_text' );
?>
<div <?php Healsoul::top_bar_class(); ?>>
	<div class="container-fluid">
		<div class="row row-eq-height">
			<div class="col-md-4">
				<div class="top-bar-wrap top-bar-left">
					<?php Healsoul_Templates::top_bar_link_list(); ?>
				</div>
			</div>
			<div class="col-md-8">
				<div class="top-bar-wrap top-bar-right">
					<?php Healsoul_Templates::top_bar_info(); ?>
					<?php Healsoul_Templates::top_bar_language_switcher(); ?>
				</div>
			</div>
		</div>
	</div>
</div>
