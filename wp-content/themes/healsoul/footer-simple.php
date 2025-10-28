</div><!-- /.content-wrapper -->
<div class="page-footer simple-footer" id="page-footer">
	<div class="container">
		<div class="row row-xs-center">
			<div class="col-md-6">
				<div class="footer-text">
					<?php $copyright_text = Healsoul::setting( 'footer_simple_text' ); ?>
					<?php echo wp_kses( $copyright_text, 'healsoul-default' ); ?>
				</div>
			</div>
			<div class="col-md-6">
				<div class="social-networks">
					<div class="inner">
						<?php Healsoul_Templates::social_icons(); ?>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
</div><!-- /.site -->
<?php wp_footer(); ?>
</body>
</html>
