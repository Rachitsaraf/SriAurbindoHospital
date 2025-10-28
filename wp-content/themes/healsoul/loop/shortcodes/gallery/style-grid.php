<?php
// Line 1
extract( $healsoul_shortcode_atts );
$images = explode( ',', $images );
?>
<?php
foreach ( $images as $image ) {
    // Line 7
    $classes = array( 'gallery-item grid-item' );

    // Line 9: Fetch the image information
    $image_full = Healsoul_Helper::get_attachment_info( $image );
    
    // Line 11: *** THE FIX IS HERE: Check if the data is a valid array ***
    if ( is_array( $image_full ) ) {
        
        // --- Code that was previously causing warnings if $image_full was false ---
        $_sub_html = '';
        if ( isset( $image_full['title'] ) && $image_full['title'] !== '' ) {
            $_sub_html .= "<h4>{$image_full['title']}</h4>";
        }
    
        if ( isset( $image_full['caption'] ) && $image_full['caption'] !== '' ) {
            $_sub_html .= "<p>{$image_full['caption']}</p>";
        }
        ?>
        <div class="<?php echo esc_attr( implode( ' ', $classes ) ); ?>">
            <a href="<?php echo esc_url( $image_full['src'] ); ?>" class="zoom"
               data-sub-html="<?php echo esc_attr( $_sub_html ); ?>">
    
                <?php Healsoul_Helper::get_attachment_by_id( $image, $image_size, $image_size_width, $image_size_height, true ); ?>
    
                <?php get_template_part( 'loop/shortcodes/gallery/hover', $hover_style ); ?>
            </a>
        </div>
        <?php
    }
    // Line 34: The closing bracket for the image data check is here
}
?>