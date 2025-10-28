<?php
$section             = 'sidebars';
$priority            = 1;
$prefix              = 'sidebars_';
$sidebar_positions   = Healsoul_Helper::get_list_sidebar_positions();
$registered_sidebars = Healsoul_Helper::get_registered_sidebars();

Healsoul_Kirki::add_field( 'theme', array(
	'type'     => 'custom',
	'settings' => $prefix . 'group_title_' . $priority ++,
	'section'  => $section,
	'priority' => $priority ++,
	'default'  => sprintf( '<div class="desc">
			<strong class="insight-label insight-label-info">%s</strong>
			<p>%s</p>
			<p>%s</p>
		</div>', esc_html__( 'IMPORTANT NOTE: ', 'healsoul' ), esc_html__( 'Sidebar 2 can only be used if sidebar 1 is selected.', 'healsoul' ), esc_html__( 'Sidebar position option will control the position of sidebar 1. If sidebar 2 is selected, it will display on the opposite side.', 'healsoul' ) ),
) );

Healsoul_Kirki::add_field( 'theme', array(
	'type'     => 'custom',
	'settings' => $prefix . 'group_title_' . $priority ++,
	'section'  => $section,
	'priority' => $priority ++,
	'default'  => '<div class="big_title">' . esc_html__( 'General Settings', 'healsoul' ) . '</div>',
) );

Healsoul_Kirki::add_field( 'theme', array(
	'type'        => 'number',
	'settings'    => 'one_sidebar_breakpoint',
	'label'       => esc_html__( 'One Sidebar Breakpoint', 'healsoul' ),
	'description' => esc_html__( 'Controls the breakpoint when has only one sidebar to make the sidebar 100% width.', 'healsoul' ),
	'section'     => $section,
	'priority'    => $priority ++,
	'transport'   => 'postMessage',
	'default'     => 992,
	'choices'     => array(
		'min'  => 460,
		'max'  => 1300,
		'step' => 10,
	),
) );

Healsoul_Kirki::add_field( 'theme', array(
	'type'        => 'number',
	'settings'    => 'both_sidebar_breakpoint',
	'label'       => esc_html__( 'Both Sidebars Breakpoint', 'healsoul' ),
	'description' => esc_html__( 'Controls the breakpoint when has both sidebars to make sidebars 100% width.', 'healsoul' ),
	'section'     => $section,
	'priority'    => $priority ++,
	'transport'   => 'postMessage',
	'default'     => 1199,
	'choices'     => array(
		'min'  => 460,
		'max'  => 1300,
		'step' => 10,
	),
) );

Healsoul_Kirki::add_field( 'theme', array(
	'type'        => 'radio-buttonset',
	'settings'    => 'sidebars_below_content_mobile',
	'label'       => esc_html__( 'Sidebars Below Content', 'healsoul' ),
	'description' => esc_html__( 'Move sidebars display after main content on smaller screens.', 'healsoul' ),
	'section'     => $section,
	'priority'    => $priority ++,
	'default'     => '1',
	'choices'     => array(
		'0' => esc_html__( 'No', 'healsoul' ),
		'1' => esc_html__( 'Yes', 'healsoul' ),
	),
) );

Healsoul_Kirki::add_field( 'theme', array(
	'type'      => 'color-alpha',
	'settings'  => 'siderbar_bg_color',
	'label'     => esc_html__( 'Sidebar Background Color', 'healsoul' ),
	'section'   => $section,
	'priority'  => $priority ++,
	'transport' => 'auto',
	'default'   => '#EBF5F5',
	'output'    => array(
		array(
			'element'  => '
				.page-sidebar .page-sidebar-content,
				.page-sidebar .page-sidebar-content:after,
				.page-sidebar.page-sidebar-right .page-sidebar-content:before
			',
			'property' => 'background-color',
		),
	),
) );

Healsoul_Kirki::add_field( 'theme', array(
	'type'     => 'custom',
	'settings' => $prefix . 'group_title_' . $priority ++,
	'section'  => $section,
	'priority' => $priority ++,
	'default'  => '<div class="big_title">' . esc_html__( 'Single Sidebar Layouts', 'healsoul' ) . '</div>',
) );

Healsoul_Kirki::add_field( 'theme', array(
	'type'        => 'number',
	'settings'    => 'single_sidebar_width',
	'label'       => esc_html__( 'Single Sidebar Width', 'healsoul' ),
	'description' => esc_html__( 'Controls the width of the sidebar when only one sidebar is present. Input value as % unit, e.g 33.33333', 'healsoul' ),
	'section'     => $section,
	'priority'    => $priority ++,
	'default'     => '33.33333',
) );

Healsoul_Kirki::add_field( 'theme', array(
	'type'        => 'dimension',
	'settings'    => 'single_sidebar_offset',
	'label'       => esc_html__( 'Single Sidebar Offset', 'healsoul' ),
	'description' => esc_html__( 'Controls the offset of the sidebar when only one sidebar is present. Enter value including any valid CSS unit, e.g 70px.', 'healsoul' ),
	'section'     => $section,
	'priority'    => $priority ++,
	'default'     => '0',
) );

Healsoul_Kirki::add_field( 'theme', array(
	'type'     => 'custom',
	'settings' => $prefix . 'group_title_' . $priority ++,
	'section'  => $section,
	'priority' => $priority ++,
	'default'  => '<div class="big_title">' . esc_html__( 'Dual Sidebar Layouts', 'healsoul' ) . '</div>',
) );

Healsoul_Kirki::add_field( 'theme', array(
	'type'        => 'number',
	'settings'    => 'dual_sidebar_width',
	'label'       => esc_html__( 'Dual Sidebar Width', 'healsoul' ),
	'description' => esc_html__( 'Controls the width of sidebars when dual sidebars are present. Enter value including any valid CSS unit, e.g 33.33333.', 'healsoul' ),
	'section'     => $section,
	'priority'    => $priority ++,
	'default'     => '25',
) );

Healsoul_Kirki::add_field( 'theme', array(
	'type'        => 'dimension',
	'settings'    => 'dual_sidebar_offset',
	'label'       => esc_html__( 'Dual Sidebar Offset', 'healsoul' ),
	'description' => esc_html__( 'Controls the offset of sidebars when dual sidebars are present. Enter value including any valid CSS unit, e.g 70px.', 'healsoul' ),
	'section'     => $section,
	'priority'    => $priority ++,
	'default'     => '0',
) );

Healsoul_Kirki::add_field( 'theme', array(
	'type'     => 'custom',
	'settings' => $prefix . 'group_title_' . $priority ++,
	'section'  => $section,
	'priority' => $priority ++,
	'default'  => '<div class="big_title">' . esc_html__( 'Pages', 'healsoul' ) . '</div>',
) );

Healsoul_Kirki::add_field( 'theme', array(
	'type'        => 'select',
	'settings'    => 'page_sidebar_1',
	'label'       => esc_html__( 'Sidebar 1', 'healsoul' ),
	'description' => esc_html__( 'Select sidebar 1 that will display on all pages.', 'healsoul' ),
	'section'     => $section,
	'priority'    => $priority ++,
	'default'     => 'none',
	'choices'     => $registered_sidebars,
) );

Healsoul_Kirki::add_field( 'theme', array(
	'type'        => 'select',
	'settings'    => 'page_sidebar_2',
	'label'       => esc_html__( 'Sidebar 2', 'healsoul' ),
	'description' => esc_html__( 'Select sidebar 2 that will display on all pages.', 'healsoul' ),
	'section'     => $section,
	'priority'    => $priority ++,
	'default'     => 'none',
	'choices'     => $registered_sidebars,
) );

Healsoul_Kirki::add_field( 'theme', array(
	'type'     => 'radio-buttonset',
	'settings' => 'page_sidebar_position',
	'label'    => esc_html__( 'Sidebar Position', 'healsoul' ),
	'section'  => $section,
	'priority' => $priority ++,
	'default'  => 'right',
	'choices'  => $sidebar_positions,
) );


Healsoul_Kirki::add_field( 'theme', array(
	'type'        => 'select',
	'settings'    => 'page_sidebar_special',
	'label'       => esc_html__( 'Special Sidebar', 'healsoul' ),
	'description' => esc_html__( 'Select special sidebar that will display below of first sidebar on all pages.', 'healsoul' ),
	'section'     => $section,
	'priority'    => $priority ++,
	'default'     => 'special_sidebar',
	'choices'     => $registered_sidebars,
) );

Healsoul_Kirki::add_field( 'theme', array(
	'type'     => 'custom',
	'settings' => $prefix . 'group_title_' . $priority ++,
	'section'  => $section,
	'priority' => $priority ++,
	'default'  => '<div class="big_title">' . esc_html__( 'Search Page', 'healsoul' ) . '</div>',
) );

Healsoul_Kirki::add_field( 'theme', array(
	'type'        => 'select',
	'settings'    => 'search_page_sidebar_1',
	'label'       => esc_html__( 'Sidebar 1', 'healsoul' ),
	'description' => esc_html__( 'Select sidebar 1 that will display on search results page.', 'healsoul' ),
	'section'     => $section,
	'priority'    => $priority ++,
	'default'     => 'blog_sidebar',
	'choices'     => $registered_sidebars,
) );

Healsoul_Kirki::add_field( 'theme', array(
	'type'        => 'select',
	'settings'    => 'search_page_sidebar_2',
	'label'       => esc_html__( 'Sidebar 2', 'healsoul' ),
	'description' => esc_html__( 'Select sidebar 2 that will display on search results page.', 'healsoul' ),
	'section'     => $section,
	'priority'    => $priority ++,
	'default'     => 'none',
	'choices'     => $registered_sidebars,
) );

Healsoul_Kirki::add_field( 'theme', array(
	'type'     => 'radio-buttonset',
	'settings' => 'search_page_sidebar_position',
	'label'    => esc_html__( 'Sidebar Position', 'healsoul' ),
	'section'  => $section,
	'priority' => $priority ++,
	'default'  => 'right',
	'choices'  => $sidebar_positions,
) );

Healsoul_Kirki::add_field( 'theme', array(
	'type'        => 'select',
	'settings'    => 'search_page_sidebar_special',
	'label'       => esc_html__( 'Special Sidebar', 'healsoul' ),
	'description' => esc_html__( 'Select special sidebar that will display below of first sidebar on search page.', 'healsoul' ),
	'section'     => $section,
	'priority'    => $priority ++,
	'default'     => 'special_sidebar',
	'choices'     => $registered_sidebars,
) );

Healsoul_Kirki::add_field( 'theme', array(
	'type'     => 'custom',
	'settings' => $prefix . 'group_title_' . $priority ++,
	'section'  => $section,
	'priority' => $priority ++,
	'default'  => '<div class="big_title">' . esc_html__( 'Front Latest Posts Page', 'healsoul' ) . '</div>',
) );

Healsoul_Kirki::add_field( 'theme', array(
	'type'        => 'select',
	'settings'    => 'home_page_sidebar_1',
	'label'       => esc_html__( 'Sidebar 1', 'healsoul' ),
	'description' => esc_html__( 'Select sidebar 1 that will display on front latest posts page.', 'healsoul' ),
	'section'     => $section,
	'priority'    => $priority ++,
	'default'     => 'blog_sidebar',
	'choices'     => $registered_sidebars,
) );

Healsoul_Kirki::add_field( 'theme', array(
	'type'        => 'select',
	'settings'    => 'home_page_sidebar_2',
	'label'       => esc_html__( 'Sidebar 2', 'healsoul' ),
	'description' => esc_html__( 'Select sidebar 2 that will display on front latest posts page.', 'healsoul' ),
	'section'     => $section,
	'priority'    => $priority ++,
	'default'     => 'none',
	'choices'     => $registered_sidebars,
) );

Healsoul_Kirki::add_field( 'theme', array(
	'type'     => 'radio-buttonset',
	'settings' => 'home_page_sidebar_position',
	'label'    => esc_html__( 'Sidebar Position', 'healsoul' ),
	'section'  => $section,
	'priority' => $priority ++,
	'default'  => 'right',
	'choices'  => $sidebar_positions,
) );

Healsoul_Kirki::add_field( 'theme', array(
	'type'        => 'select',
	'settings'    => 'home_page_sidebar_special',
	'label'       => esc_html__( 'Special Sidebar', 'healsoul' ),
	'description' => esc_html__( 'Select special sidebar that will display below of first sidebar front latest posts page.', 'healsoul' ),
	'section'     => $section,
	'priority'    => $priority ++,
	'default'     => 'special_sidebar',
	'choices'     => $registered_sidebars,
) );

Healsoul_Kirki::add_field( 'theme', array(
	'type'     => 'custom',
	'settings' => $prefix . 'group_title_' . $priority ++,
	'section'  => $section,
	'priority' => $priority ++,
	'default'  => '<div class="big_title">' . esc_html__( 'Blog Posts', 'healsoul' ) . '</div>',
) );

Healsoul_Kirki::add_field( 'theme', array(
	'type'        => 'select',
	'settings'    => 'post_page_sidebar_1',
	'label'       => esc_html__( 'Sidebar 1', 'healsoul' ),
	'description' => esc_html__( 'Select sidebar 1 that will display on single blog post pages.', 'healsoul' ),
	'section'     => $section,
	'priority'    => $priority ++,
	'default'     => 'blog_sidebar',
	'choices'     => $registered_sidebars,
) );

Healsoul_Kirki::add_field( 'theme', array(
	'type'        => 'select',
	'settings'    => 'post_page_sidebar_2',
	'label'       => esc_html__( 'Sidebar 2', 'healsoul' ),
	'description' => esc_html__( 'Select sidebar 2 that will display on single blog post pages.', 'healsoul' ),
	'section'     => $section,
	'priority'    => $priority ++,
	'default'     => 'none',
	'choices'     => $registered_sidebars,
) );

Healsoul_Kirki::add_field( 'theme', array(
	'type'     => 'radio-buttonset',
	'settings' => 'post_page_sidebar_position',
	'label'    => esc_html__( 'Sidebar Position', 'healsoul' ),
	'section'  => $section,
	'priority' => $priority ++,
	'default'  => 'right',
	'choices'  => $sidebar_positions,
) );

Healsoul_Kirki::add_field( 'theme', array(
	'type'        => 'select',
	'settings'    => 'post_page_sidebar_special',
	'label'       => esc_html__( 'Special Sidebar', 'healsoul' ),
	'description' => esc_html__( 'Select special sidebar that will display below of first sidebar on single blog post pages.', 'healsoul' ),
	'section'     => $section,
	'priority'    => $priority ++,
	'default'     => 'special_sidebar',
	'choices'     => $registered_sidebars,
) );

Healsoul_Kirki::add_field( 'theme', array(
	'type'     => 'custom',
	'settings' => $prefix . 'group_title_' . $priority ++,
	'section'  => $section,
	'priority' => $priority ++,
	'default'  => '<div class="big_title">' . esc_html__( 'Blog Archive', 'healsoul' ) . '</div>',
) );

Healsoul_Kirki::add_field( 'theme', array(
	'type'        => 'select',
	'settings'    => 'blog_archive_page_sidebar_1',
	'label'       => esc_html__( 'Sidebar 1', 'healsoul' ),
	'description' => esc_html__( 'Select sidebar 1 that will display on blog archive pages.', 'healsoul' ),
	'section'     => $section,
	'priority'    => $priority ++,
	'default'     => 'blog_sidebar',
	'choices'     => $registered_sidebars,
) );

Healsoul_Kirki::add_field( 'theme', array(
	'type'        => 'select',
	'settings'    => 'blog_archive_page_sidebar_2',
	'label'       => esc_html__( 'Sidebar 2', 'healsoul' ),
	'description' => esc_html__( 'Select sidebar 2 that will display on blog archive pages.', 'healsoul' ),
	'section'     => $section,
	'priority'    => $priority ++,
	'default'     => 'none',
	'choices'     => $registered_sidebars,
) );

Healsoul_Kirki::add_field( 'theme', array(
	'type'     => 'radio-buttonset',
	'settings' => 'blog_archive_page_sidebar_position',
	'label'    => esc_html__( 'Sidebar Position', 'healsoul' ),
	'section'  => $section,
	'priority' => $priority ++,
	'default'  => 'right',
	'choices'  => $sidebar_positions,
) );

Healsoul_Kirki::add_field( 'theme', array(
	'type'        => 'select',
	'settings'    => 'blog_archive_page_sidebar_special',
	'label'       => esc_html__( 'Special Sidebar', 'healsoul' ),
	'description' => esc_html__( 'Select special sidebar that will display below of first sidebar on blog archive pages.', 'healsoul' ),
	'section'     => $section,
	'priority'    => $priority ++,
	'default'     => 'special_sidebar',
	'choices'     => $registered_sidebars,
) );

Healsoul_Kirki::add_field( 'theme', array(
	'type'     => 'custom',
	'settings' => $prefix . 'group_title_' . $priority ++,
	'section'  => $section,
	'priority' => $priority ++,
	'default'  => '<div class="big_title">' . esc_html__( 'Single Product', 'healsoul' ) . '</div>',
) );

Healsoul_Kirki::add_field( 'theme', array(
	'type'        => 'select',
	'settings'    => 'product_page_sidebar_1',
	'label'       => esc_html__( 'Sidebar 1', 'healsoul' ),
	'description' => esc_html__( 'Select sidebar 1 that will display on single product pages.', 'healsoul' ),
	'section'     => $section,
	'priority'    => $priority ++,
	'default'     => 'none',
	'choices'     => $registered_sidebars,
) );

Healsoul_Kirki::add_field( 'theme', array(
	'type'        => 'select',
	'settings'    => 'product_page_sidebar_2',
	'label'       => esc_html__( 'Sidebar 2', 'healsoul' ),
	'description' => esc_html__( 'Select sidebar 2 that will display on single product pages.', 'healsoul' ),
	'section'     => $section,
	'priority'    => $priority ++,
	'default'     => 'none',
	'choices'     => $registered_sidebars,
) );

Healsoul_Kirki::add_field( 'theme', array(
	'type'     => 'radio-buttonset',
	'settings' => 'product_page_sidebar_position',
	'label'    => esc_html__( 'Sidebar Position', 'healsoul' ),
	'section'  => $section,
	'priority' => $priority ++,
	'default'  => 'right',
	'choices'  => $sidebar_positions,
) );

Healsoul_Kirki::add_field( 'theme', array(
	'type'        => 'select',
	'settings'    => 'product_page_sidebar_special',
	'label'       => esc_html__( 'Special Sidebar', 'healsoul' ),
	'description' => esc_html__( 'Select special sidebar that will display below of first sidebar on single product pages.', 'healsoul' ),
	'section'     => $section,
	'priority'    => $priority ++,
	'default'     => 'special_sidebar',
	'choices'     => $registered_sidebars,
) );

Healsoul_Kirki::add_field( 'theme', array(
	'type'     => 'custom',
	'settings' => $prefix . 'group_title_' . $priority ++,
	'section'  => $section,
	'priority' => $priority ++,
	'default'  => '<div class="big_title">' . esc_html__( 'Product Archive', 'healsoul' ) . '</div>',
) );

Healsoul_Kirki::add_field( 'theme', array(
	'type'        => 'select',
	'settings'    => 'product_archive_page_sidebar_1',
	'label'       => esc_html__( 'Sidebar 1', 'healsoul' ),
	'description' => esc_html__( 'Select sidebar 1 that will display on product archive pages.', 'healsoul' ),
	'section'     => $section,
	'priority'    => $priority ++,
	'default'     => 'none',
	'choices'     => $registered_sidebars,
) );

Healsoul_Kirki::add_field( 'theme', array(
	'type'        => 'select',
	'settings'    => 'product_archive_page_sidebar_2',
	'label'       => esc_html__( 'Sidebar 2', 'healsoul' ),
	'description' => esc_html__( 'Select sidebar 2 that will display on product archive pages.', 'healsoul' ),
	'section'     => $section,
	'priority'    => $priority ++,
	'default'     => 'none',
	'choices'     => $registered_sidebars,
) );

Healsoul_Kirki::add_field( 'theme', array(
	'type'     => 'radio-buttonset',
	'settings' => 'product_archive_page_sidebar_position',
	'label'    => esc_html__( 'Sidebar Position', 'healsoul' ),
	'section'  => $section,
	'priority' => $priority ++,
	'default'  => 'left',
	'choices'  => $sidebar_positions,
) );

Healsoul_Kirki::add_field( 'theme', array(
	'type'        => 'select',
	'settings'    => 'product_archive_page_sidebar_special',
	'label'       => esc_html__( 'Special Sidebar', 'healsoul' ),
	'description' => esc_html__( 'Select special sidebar that will display below of first sidebar on product archive pages.', 'healsoul' ),
	'section'     => $section,
	'priority'    => $priority ++,
	'default'     => 'special_sidebar',
	'choices'     => $registered_sidebars,
) );

Healsoul_Kirki::add_field( 'theme', array(
	'type'     => 'custom',
	'settings' => $prefix . 'group_title_' . $priority ++,
	'section'  => $section,
	'priority' => $priority ++,
	'default'  => '<div class="big_title">' . esc_html__( 'Single Resource', 'healsoul' ) . '</div>',
) );

Healsoul_Kirki::add_field( 'theme', array(
	'type'        => 'select',
	'settings'    => 'case_study_page_sidebar_1',
	'label'       => esc_html__( 'Sidebar 1', 'healsoul' ),
	'description' => esc_html__( 'Select sidebar 1 that will display on single resource pages.', 'healsoul' ),
	'section'     => $section,
	'priority'    => $priority ++,
	'default'     => 'case_study_sidebar',
	'choices'     => $registered_sidebars,
) );

Healsoul_Kirki::add_field( 'theme', array(
	'type'        => 'select',
	'settings'    => 'case_study_page_sidebar_2',
	'label'       => esc_html__( 'Sidebar 2', 'healsoul' ),
	'description' => esc_html__( 'Select sidebar 2 that will display on single resource pages.', 'healsoul' ),
	'section'     => $section,
	'priority'    => $priority ++,
	'default'     => 'none',
	'choices'     => $registered_sidebars,
) );

Healsoul_Kirki::add_field( 'theme', array(
	'type'     => 'radio-buttonset',
	'settings' => 'case_study_page_sidebar_position',
	'label'    => esc_html__( 'Sidebar Position', 'healsoul' ),
	'section'  => $section,
	'priority' => $priority ++,
	'default'  => 'right',
	'choices'  => $sidebar_positions,
) );

Healsoul_Kirki::add_field( 'theme', array(
	'type'        => 'select',
	'settings'    => 'case_study_page_sidebar_special',
	'label'       => esc_html__( 'Special Sidebar', 'healsoul' ),
	'description' => esc_html__( 'Select special sidebar that will display below of first sidebar on single resource pages.', 'healsoul' ),
	'section'     => $section,
	'priority'    => $priority ++,
	'default'     => 'special_sidebar',
	'choices'     => $registered_sidebars,
) );

Healsoul_Kirki::add_field( 'theme', array(
	'type'     => 'custom',
	'settings' => $prefix . 'group_title_' . $priority ++,
	'section'  => $section,
	'priority' => $priority ++,
	'default'  => '<div class="big_title">' . esc_html__( 'Resource Archive', 'healsoul' ) . '</div>',
) );

Healsoul_Kirki::add_field( 'theme', array(
	'type'        => 'select',
	'settings'    => 'case_study_archive_page_sidebar_1',
	'label'       => esc_html__( 'Sidebar 1', 'healsoul' ),
	'description' => esc_html__( 'Select sidebar 1 that will display on resource archive pages.', 'healsoul' ),
	'section'     => $section,
	'priority'    => $priority ++,
	'default'     => 'none',
	'choices'     => $registered_sidebars,
) );

Healsoul_Kirki::add_field( 'theme', array(
	'type'        => 'select',
	'settings'    => 'case_study_archive_page_sidebar_2',
	'label'       => esc_html__( 'Sidebar 2', 'healsoul' ),
	'description' => esc_html__( 'Select sidebar 2 that will display on resource archive pages.', 'healsoul' ),
	'section'     => $section,
	'priority'    => $priority ++,
	'default'     => 'none',
	'choices'     => $registered_sidebars,
) );

Healsoul_Kirki::add_field( 'theme', array(
	'type'     => 'radio-buttonset',
	'settings' => 'case_study_archive_page_sidebar_position',
	'label'    => esc_html__( 'Sidebar Position', 'healsoul' ),
	'section'  => $section,
	'priority' => $priority ++,
	'default'  => 'left',
	'choices'  => $sidebar_positions,
) );

Healsoul_Kirki::add_field( 'theme', array(
	'type'        => 'select',
	'settings'    => 'case_study_archive_page_sidebar_special',
	'label'       => esc_html__( 'Special Sidebar', 'healsoul' ),
	'description' => esc_html__( 'Select special sidebar that will display below of first sidebar on resource archive pages.', 'healsoul' ),
	'section'     => $section,
	'priority'    => $priority ++,
	'default'     => 'special_sidebar',
	'choices'     => $registered_sidebars,
) );

Healsoul_Kirki::add_field( 'theme', array(
	'type'     => 'custom',
	'settings' => $prefix . 'group_title_' . $priority ++,
	'section'  => $section,
	'priority' => $priority ++,
	'default'  => '<div class="big_title">' . esc_html__( 'Single Caregiver', 'healsoul' ) . '</div>',
) );

Healsoul_Kirki::add_field( 'theme', array(
	'type'        => 'select',
	'settings'    => 'caregiver_page_sidebar_1',
	'label'       => esc_html__( 'Sidebar 1', 'healsoul' ),
	'description' => esc_html__( 'Select sidebar 1 that will display on single caregiver pages.', 'healsoul' ),
	'section'     => $section,
	'priority'    => $priority ++,
	'default'     => 'none',
	'choices'     => $registered_sidebars,
) );

Healsoul_Kirki::add_field( 'theme', array(
	'type'        => 'select',
	'settings'    => 'caregiver_page_sidebar_2',
	'label'       => esc_html__( 'Sidebar 2', 'healsoul' ),
	'description' => esc_html__( 'Select sidebar 2 that will display on single caregiver pages.', 'healsoul' ),
	'section'     => $section,
	'priority'    => $priority ++,
	'default'     => 'none',
	'choices'     => $registered_sidebars,
) );

Healsoul_Kirki::add_field( 'theme', array(
	'type'     => 'radio-buttonset',
	'settings' => 'caregiver_page_sidebar_position',
	'label'    => esc_html__( 'Sidebar Position', 'healsoul' ),
	'section'  => $section,
	'priority' => $priority ++,
	'default'  => 'left',
	'choices'  => $sidebar_positions,
) );

Healsoul_Kirki::add_field( 'theme', array(
	'type'        => 'select',
	'settings'    => 'caregiver_page_sidebar_special',
	'label'       => esc_html__( 'Special Sidebar', 'healsoul' ),
	'description' => esc_html__( 'Select special sidebar that will display below of first sidebar on single caregiver pages.', 'healsoul' ),
	'section'     => $section,
	'priority'    => $priority ++,
	'default'     => 'special_sidebar',
	'choices'     => $registered_sidebars,
) );

Healsoul_Kirki::add_field( 'theme', array(
	'type'     => 'custom',
	'settings' => $prefix . 'group_title_' . $priority ++,
	'section'  => $section,
	'priority' => $priority ++,
	'default'  => '<div class="big_title">' . esc_html__( 'Caregiver Archive', 'healsoul' ) . '</div>',
) );

Healsoul_Kirki::add_field( 'theme', array(
	'type'        => 'select',
	'settings'    => 'caregiver_archive_page_sidebar_1',
	'label'       => esc_html__( 'Sidebar 1', 'healsoul' ),
	'description' => esc_html__( 'Select sidebar 1 that will display on caregiver archive pages.', 'healsoul' ),
	'section'     => $section,
	'priority'    => $priority ++,
	'default'     => 'none',
	'choices'     => $registered_sidebars,
) );

Healsoul_Kirki::add_field( 'theme', array(
	'type'        => 'select',
	'settings'    => 'caregiver_archive_page_sidebar_2',
	'label'       => esc_html__( 'Sidebar 2', 'healsoul' ),
	'description' => esc_html__( 'Select sidebar 2 that will display on caregiver archive pages.', 'healsoul' ),
	'section'     => $section,
	'priority'    => $priority ++,
	'default'     => 'none',
	'choices'     => $registered_sidebars,
) );

Healsoul_Kirki::add_field( 'theme', array(
	'type'     => 'radio-buttonset',
	'settings' => 'caregiver_archive_page_sidebar_position',
	'label'    => esc_html__( 'Sidebar Position', 'healsoul' ),
	'section'  => $section,
	'priority' => $priority ++,
	'default'  => 'left',
	'choices'  => $sidebar_positions,
) );

Healsoul_Kirki::add_field( 'theme', array(
	'type'        => 'select',
	'settings'    => 'caregiver_archive_page_sidebar_special',
	'label'       => esc_html__( 'Special Sidebar', 'healsoul' ),
	'description' => esc_html__( 'Select special sidebar that will display below of first sidebar on caregiver archive pages.', 'healsoul' ),
	'section'     => $section,
	'priority'    => $priority ++,
	'default'     => 'special_sidebar',
	'choices'     => $registered_sidebars,
) );

Healsoul_Kirki::add_field( 'theme', array(
	'type'     => 'custom',
	'settings' => $prefix . 'group_title_' . $priority ++,
	'section'  => $section,
	'priority' => $priority ++,
	'default'  => '<div class="big_title">' . esc_html__( 'Single Service', 'healsoul' ) . '</div>',
) );

Healsoul_Kirki::add_field( 'theme', array(
	'type'        => 'select',
	'settings'    => 'service_page_sidebar_1',
	'label'       => esc_html__( 'Sidebar 1', 'healsoul' ),
	'description' => esc_html__( 'Select sidebar 1 that will display on single service pages.', 'healsoul' ),
	'section'     => $section,
	'priority'    => $priority ++,
	'default'     => 'service_sidebar',
	'choices'     => $registered_sidebars,
) );

Healsoul_Kirki::add_field( 'theme', array(
	'type'        => 'select',
	'settings'    => 'service_page_sidebar_2',
	'label'       => esc_html__( 'Sidebar 2', 'healsoul' ),
	'description' => esc_html__( 'Select sidebar 2 that will display on single service pages.', 'healsoul' ),
	'section'     => $section,
	'priority'    => $priority ++,
	'default'     => 'none',
	'choices'     => $registered_sidebars,
) );

Healsoul_Kirki::add_field( 'theme', array(
	'type'     => 'radio-buttonset',
	'settings' => 'service_page_sidebar_position',
	'label'    => esc_html__( 'Sidebar Position', 'healsoul' ),
	'section'  => $section,
	'priority' => $priority ++,
	'default'  => 'right',
	'choices'  => $sidebar_positions,
) );

Healsoul_Kirki::add_field( 'theme', array(
	'type'        => 'select',
	'settings'    => 'service_page_sidebar_special',
	'label'       => esc_html__( 'Special Sidebar', 'healsoul' ),
	'description' => esc_html__( 'Select special sidebar that will display below of first sidebar on single service pages.', 'healsoul' ),
	'section'     => $section,
	'priority'    => $priority ++,
	'default'     => 'special_sidebar',
	'choices'     => $registered_sidebars,
) );

Healsoul_Kirki::add_field( 'theme', array(
	'type'        => 'number',
	'settings'    => 'service_page_single_sidebar_width',
	'label'       => esc_html__( 'Single Sidebar Width', 'healsoul' ),
	'description' => esc_html__( 'Controls the width of the sidebar when only one sidebar is present. Input value as % unit, e.g 33.33333. This setting will be override global sidebar with, If leave blank then use global sidebar width.', 'healsoul' ),
	'section'     => $section,
	'priority'    => $priority ++,
	'default'     => '33.333333',
) );

Healsoul_Kirki::add_field( 'theme', array(
	'type'     => 'custom',
	'settings' => $prefix . 'group_title_' . $priority ++,
	'section'  => $section,
	'priority' => $priority ++,
	'default'  => '<div class="big_title">' . esc_html__( 'Service Archive', 'healsoul' ) . '</div>',
) );

Healsoul_Kirki::add_field( 'theme', array(
	'type'        => 'select',
	'settings'    => 'service_archive_page_sidebar_1',
	'label'       => esc_html__( 'Sidebar 1', 'healsoul' ),
	'description' => esc_html__( 'Select sidebar 1 that will display on service archive pages.', 'healsoul' ),
	'section'     => $section,
	'priority'    => $priority ++,
	'default'     => 'none',
	'choices'     => $registered_sidebars,
) );

Healsoul_Kirki::add_field( 'theme', array(
	'type'        => 'select',
	'settings'    => 'service_archive_page_sidebar_2',
	'label'       => esc_html__( 'Sidebar 2', 'healsoul' ),
	'description' => esc_html__( 'Select sidebar 2 that will display on service archive pages.', 'healsoul' ),
	'section'     => $section,
	'priority'    => $priority ++,
	'default'     => 'none',
	'choices'     => $registered_sidebars,
) );

Healsoul_Kirki::add_field( 'theme', array(
	'type'     => 'radio-buttonset',
	'settings' => 'service_archive_page_sidebar_position',
	'label'    => esc_html__( 'Sidebar Position', 'healsoul' ),
	'section'  => $section,
	'priority' => $priority ++,
	'default'  => 'left',
	'choices'  => $sidebar_positions,
) );

Healsoul_Kirki::add_field( 'theme', array(
	'type'        => 'select',
	'settings'    => 'service_archive_page_sidebar_special',
	'label'       => esc_html__( 'Special Sidebar', 'healsoul' ),
	'description' => esc_html__( 'Select special sidebar that will display below of first sidebar on service archive pages.', 'healsoul' ),
	'section'     => $section,
	'priority'    => $priority ++,
	'default'     => 'special_sidebar',
	'choices'     => $registered_sidebars,
) );
