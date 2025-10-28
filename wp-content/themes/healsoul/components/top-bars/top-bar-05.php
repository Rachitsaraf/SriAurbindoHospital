<?php
$text = Healsoul::setting( 'top_bar_style_05_text' );
?>
<div id="top-bar-notice" <?php Healsoul::top_bar_class(); ?>>
	<div class="container">
		<div class="row row-eq-height">
			<div class="col-md-12">
				<div class="top-bar-wrap">
					<?php echo '<div class="top-bar-text">' . $text . '<span id="topbar-remove" class="remove fal fa-times"></span>' . '</div>' ?>
				</div>
			</div>
		</div>
	</div>
</div>
