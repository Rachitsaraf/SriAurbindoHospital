<?php
extract( $healsoul_shortcode_atts );
?>
<a href="<?php echo esc_url( $video ); ?>">
	<div class="video-play">
		<i class="fas fa-play"></i>
	</div>
	<div class="video-text">
		<?php echo esc_html( $video_text ); ?>
	</div>
</a>
