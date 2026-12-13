<?php
/**
 * Custom post type "layanan" (service), taksonomi "ek_cat", dan "ek_lead".
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function ek_register_cpt() {
	register_post_type(
		'layanan',
		array(
			'labels'       => array(
				'name'          => 'Services',
				'singular_name' => 'Service',
				'add_new_item'  => 'Add New Service',
				'edit_item'     => 'Edit Service',
				'all_items'     => 'All Services',
			),
			'public'       => true,
			'has_archive'  => false,
			'rewrite'      => array( 'slug' => 'services', 'with_front' => false ),
			'menu_icon'    => 'dashicons-id-alt',
			'menu_position' => 5,
			'show_in_rest' => true,
			'supports'     => array( 'title', 'editor', 'excerpt', 'thumbnail', 'revisions' ),
			'taxonomies'   => array( 'ek_cat' ),
		)
	);

	register_taxonomy(
		'ek_cat',
		array( 'layanan' ),
		array(
			'labels'       => array(
				'name'          => 'Service Categories',
				'singular_name' => 'Service Category',
			),
			'public'       => true,
			'hierarchical' => true,
			'show_in_rest' => true,
			'rewrite'      => array( 'slug' => 'service-category', 'with_front' => false ),
		)
	);

	register_post_type(
		'ek_lead',
		array(
			'labels'          => array(
				'name'          => 'Leads',
				'singular_name' => 'Lead',
				'all_items'     => 'All Leads',
			),
			'public'          => false,
			'show_ui'         => true,
			'show_in_menu'    => true,
			'menu_icon'       => 'dashicons-email-alt',
			'menu_position'   => 6,
			'supports'        => array( 'title' ),
			'capability_type' => 'post',
			'capabilities'    => array( 'create_posts' => 'do_not_allow' ),
			'map_meta_cap'    => true,
		)
	);
}
add_action( 'init', 'ek_register_cpt', 5 );

/* Kolom admin Leads */
add_filter(
	'manage_ek_lead_posts_columns',
	function ( $cols ) {
		return array(
			'cb'       => $cols['cb'],
			'title'    => 'Name',
			'ek_email' => 'Email',
			'ek_wa'    => 'WhatsApp',
			'ek_svc'   => 'Service',
			'ek_nat'   => 'Nationality',
			'date'     => 'Date',
		);
	}
);
add_action(
	'manage_ek_lead_posts_custom_column',
	function ( $col, $id ) {
		$map = array( 'ek_email' => 'email', 'ek_wa' => 'whatsapp', 'ek_svc' => 'service', 'ek_nat' => 'nationality' );
		if ( isset( $map[ $col ] ) ) {
			echo esc_html( (string) get_post_meta( $id, '_ek_' . $map[ $col ], true ) );
		}
	},
	10,
	2
);

/** Metabox pesan lead (read-only). */
add_action(
	'add_meta_boxes_ek_lead',
	function () {
		add_meta_box(
			'ek_lead_msg',
			'Lead details',
			function ( $p ) {
				$f = array( 'message', 'email', 'whatsapp', 'nationality', 'service', 'lang', 'page', 'ip', 'mail' );
				echo '<table class="widefat striped"><tbody>';
				foreach ( $f as $k ) {
					printf( '<tr><th style="width:140px">%s</th><td>%s</td></tr>', esc_html( ucfirst( $k ) ), nl2br( esc_html( (string) get_post_meta( $p->ID, '_ek_' . $k, true ) ) ) );
				}
				echo '</tbody></table>';
			},
			'ek_lead',
			'normal',
			'high'
		);
	}
);
