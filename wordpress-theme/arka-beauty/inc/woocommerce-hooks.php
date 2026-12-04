<?php
/**
 * WooCommerce Integration, Per-Demo Query Isolation, Shop Archive Filtering & Secure AJAX Handlers.
 *
 * @package ArkaBeauty
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Helper: Format price cleanly with Persian digits & Toman label.
 */
function arka_format_toman( $amount ): string {
	$num = (int) $amount;
	return number_format_i18n( $num ) . ' ' . __( 'تومان', 'arka-beauty' );
}

/**
 * Helper: Get theme-bundled image URL for a given sample filename.
 */
function arka_theme_img( string $filename ): string {
	return ARKA_THEME_URI . '/assets/images/' . ltrim( $filename, '/' );
}

/**
 * Build isolated WooCommerce product meta_query array for the specified demo (`modern`, `classic`, `glass`).
 */
function arka_build_demo_product_meta_query( string $demo, string $brand = '', string $cat_group = '' ): array {
	$meta_query = [
		'relation' => 'AND',
		[
			'key'     => '_arka_demo_skin',
			'value'   => $demo,
			'compare' => '=',
		],
	];

	if ( '' !== trim( $brand ) ) {
		$meta_query[] = [
			'key'     => '_arka_brand',
			'value'   => trim( $brand ),
			'compare' => '=',
		];
	}

	if ( '' !== trim( $cat_group ) ) {
		$meta_query[] = [
			'key'     => '_arka_cat_group',
			'value'   => trim( $cat_group ),
			'compare' => '=',
		];
	}

	return $meta_query;
}

/**
 * Unified, Demo-Isolated Product Query Engine used by Modern, Classic & Glass Widgets and WooCommerce Shop.
 *
 * Supported args:
 * - demo (string): 'modern' | 'classic' | 'glass' (defaults to active admin demo)
 * - limit (int): default 8
 * - category / cat (string): category slug ('lips', 'eyes', 'skincare', ...) or Persian name
 * - cat_group (string): 'lips_face' | 'skincare' | 'eyes_fragrance'
 * - brand (string): exact Persian brand filter ('وِلوِت رُز', 'سولاریس', ...)
 * - on_sale (bool): filter only discounted products
 * - s (string): search keyword
 * - orderby (string): default 'menu_order'
 */
function arka_query_products( array $args = [] ): array {
	if ( ! function_exists( 'wc_get_products' ) ) {
		return [];
	}

	$valid_demos = function_exists( 'arka_get_valid_demos' ) ? arka_get_valid_demos() : [ 'modern', 'classic', 'glass' ];
	$demo        = ! empty( $args['demo'] ) && in_array( $args['demo'], $valid_demos, true )
		? $args['demo']
		: arka_get_active_demo();

	$limit     = isset( $args['limit'] ) ? (int) $args['limit'] : 8;
	$brand     = isset( $args['brand'] ) ? trim( (string) $args['brand'] ) : '';
	$cat_raw   = isset( $args['category'] ) ? (string) $args['category'] : ( isset( $args['cat'] ) ? (string) $args['cat'] : '' );
	$cat_group = isset( $args['cat_group'] ) ? trim( (string) $args['cat_group'] ) : '';
	$on_sale   = ! empty( $args['on_sale'] );
	$search    = isset( $args['s'] ) ? trim( (string) $args['s'] ) : '';

	$wc_args = [
		'status'     => 'publish',
		'limit'      => $limit,
		'meta_query' => arka_build_demo_product_meta_query( $demo, $brand, $cat_group ),
	];

	if ( '' !== $search ) {
		$wc_args['s'] = $search;
	}

	if ( '' !== trim( $cat_raw ) ) {
		$resolved_label = function_exists( 'arka_resolve_category_label' ) ? arka_resolve_category_label( $cat_raw ) : $cat_raw;
		$term_slugs     = [];

		$term_by_name = get_term_by( 'name', $resolved_label, 'product_cat' );
		if ( $term_by_name && ! is_wp_error( $term_by_name ) ) {
			$term_slugs[] = $term_by_name->slug;
		}
		$term_by_slug = get_term_by( 'slug', sanitize_title( $cat_raw ), 'product_cat' );
		if ( $term_by_slug && ! is_wp_error( $term_by_slug ) && ! in_array( $term_by_slug->slug, $term_slugs, true ) ) {
			$term_slugs[] = $term_by_slug->slug;
		}

		if ( ! empty( $term_slugs ) ) {
			$wc_args['category'] = $term_slugs;
		} else {
			$wc_args['meta_query'][] = [
				'key'     => '_arka_cat_slug',
				'value'   => sanitize_key( $cat_raw ),
				'compare' => '=',
			];
		}
	}

	if ( $on_sale ) {
		$sale_ids = wc_get_product_ids_on_sale();
		if ( empty( $sale_ids ) ) {
			return [];
		}
		$wc_args['include'] = $sale_ids;
	}

	$products = wc_get_products( $wc_args );

	// Graceful fallback if isolated products for this demo have not yet been seeded in WP Admin:
	// only fall back when there are literally zero isolated products for ANY demo in DB (first install before demo import).
	if ( empty( $products ) && '' === $brand && '' === $cat_raw && '' === $search ) {
		$any_isolated = wc_get_products( [
			'status'     => 'publish',
			'limit'      => 1,
			'return'     => 'ids',
			'meta_query' => [
				[
					'key'     => '_arka_demo_skin',
					'value'   => $demo,
					'compare' => '=',
				],
			],
		] );
		if ( empty( $any_isolated ) ) {
			return [];
		}
	}

	return is_array( $products ) ? $products : [];
}

/**
 * Convenience wrapper for widgets fetching WooCommerce products for a demo.
 */
function arka_query_wc_products( int $limit = 8, string $cat_slug = '', bool $only_on_sale = false, string $demo = '' ): array {
	return arka_query_products( [
		'demo'     => $demo,
		'limit'    => $limit,
		'category' => $cat_slug,
		'on_sale'  => $only_on_sale,
	] );
}

/**
 * Isolate native WooCommerce Shop & Taxonomy archives strictly to the active demo's products,
 * and apply ?brand= / ?arka_brand= / ?cat= filters cleanly.
 */
add_action( 'woocommerce_product_query', function ( \WP_Query $q ): void {
	if ( is_admin() ) {
		return;
	}

	$demo = arka_get_active_demo();

	// Only restrict to _arka_demo_skin if isolated products exist for this demo.
	$has_isolated = get_posts( [
		'post_type'      => 'product',
		'post_status'    => 'publish',
		'posts_per_page' => 1,
		'fields'         => 'ids',
		'meta_key'       => '_arka_demo_skin',
		'meta_value'     => $demo,
	] );

	$meta_query = (array) $q->get( 'meta_query', [] );
	if ( ! empty( $has_isolated ) ) {
		$meta_query[] = [
			'key'     => '_arka_demo_skin',
			'value'   => $demo,
			'compare' => '=',
		];
	}

	$brand_q = '';
	if ( ! empty( $_GET['brand'] ) ) {
		$brand_q = sanitize_text_field( wp_unslash( $_GET['brand'] ) );
	} elseif ( ! empty( $_GET['arka_brand'] ) ) {
		$brand_q = sanitize_text_field( wp_unslash( $_GET['arka_brand'] ) );
	}
	if ( '' !== $brand_q ) {
		$meta_query[] = [
			'key'     => '_arka_brand',
			'value'   => $brand_q,
			'compare' => '=',
		];
	}

	if ( ! empty( $meta_query ) ) {
		$q->set( 'meta_query', $meta_query );
	}

	if ( ! empty( $_GET['cat'] ) ) {
		$cat_raw   = sanitize_text_field( wp_unslash( $_GET['cat'] ) );
		$cat_label = function_exists( 'arka_resolve_category_label' ) ? arka_resolve_category_label( $cat_raw ) : $cat_raw;
		if ( '' !== $cat_label ) {
			$term = get_term_by( 'name', $cat_label, 'product_cat' );
			if ( $term && ! is_wp_error( $term ) ) {
				$tax_query   = (array) $q->get( 'tax_query', [] );
				$tax_query[] = [
					'taxonomy' => 'product_cat',
					'field'    => 'term_id',
					'terms'    => [ (int) $term->term_id ],
				];
				$q->set( 'tax_query', $tax_query );
			}
		}
	}
} );

/**
 * Prevent WooCommerce single product / query pollution in standard shortcode loops (`[products]`) on Shop page.
 */
add_filter( 'woocommerce_shortcode_products_query', function ( array $query_args ): array {
	$demo = arka_get_active_demo();
	$has_isolated = get_posts( [
		'post_type'      => 'product',
		'post_status'    => 'publish',
		'posts_per_page' => 1,
		'fields'         => 'ids',
		'meta_key'       => '_arka_demo_skin',
		'meta_value'     => $demo,
	] );
	if ( empty( $has_isolated ) ) {
		return $query_args;
	}

	$meta_query   = isset( $query_args['meta_query'] ) && is_array( $query_args['meta_query'] ) ? $query_args['meta_query'] : [];
	$meta_query[] = [
		'key'     => '_arka_demo_skin',
		'value'   => $demo,
		'compare' => '=',
	];

	$brand_q = '';
	if ( ! empty( $_GET['brand'] ) ) {
		$brand_q = sanitize_text_field( wp_unslash( $_GET['brand'] ) );
	} elseif ( ! empty( $_GET['arka_brand'] ) ) {
		$brand_q = sanitize_text_field( wp_unslash( $_GET['arka_brand'] ) );
	}
	if ( '' !== $brand_q ) {
		$meta_query[] = [
			'key'     => '_arka_brand',
			'value'   => $brand_q,
			'compare' => '=',
		];
	}

	$query_args['meta_query'] = $meta_query;

	if ( ! empty( $_GET['cat'] ) ) {
		$cat_raw   = sanitize_text_field( wp_unslash( $_GET['cat'] ) );
		$cat_label = function_exists( 'arka_resolve_category_label' ) ? arka_resolve_category_label( $cat_raw ) : $cat_raw;
		if ( '' !== $cat_label ) {
			$term = get_term_by( 'name', $cat_label, 'product_cat' );
			if ( $term && ! is_wp_error( $term ) ) {
				$tax_query               = isset( $query_args['tax_query'] ) && is_array( $query_args['tax_query'] ) ? $query_args['tax_query'] : [];
				$tax_query[]             = [
					'taxonomy' => 'product_cat',
					'field'    => 'term_id',
					'terms'    => [ (int) $term->term_id ],
				];
				$query_args['tax_query'] = $tax_query;
			}
		}
	}

	return $query_args;
} );

/**
 * Register Custom WooCommerce My Account Endpoints (`shade-profile`, `wishlist`).
 */
add_action( 'init', function (): void {
	add_rewrite_endpoint( 'shade-profile', EP_ROOT | EP_PAGES );
	add_rewrite_endpoint( 'wishlist', EP_ROOT | EP_PAGES );
} );

add_filter( 'woocommerce_account_menu_items', function ( array $items ): array {
	return [
		'dashboard'       => __( 'پیشخوان استودیو', 'arka-beauty' ),
		'orders'          => __( 'سفارش‌های من', 'arka-beauty' ),
		'shade-profile'   => __( 'مشخصات پوست و رنگ', 'arka-beauty' ),
		'wishlist'        => __( 'علاقه‌مندی‌ها', 'arka-beauty' ),
		'edit-address'    => __( 'آدرس‌های ارسال', 'arka-beauty' ),
		'edit-account'    => __( 'اطلاعات کاربری', 'arka-beauty' ),
		'customer-logout' => __( 'خروج از حساب', 'arka-beauty' ),
	];
} );

/**
 * Save user Skin Type & Undertone profile securely on My Account -> Shade Profile.
 */
add_action( 'template_redirect', function (): void {
	if ( ! is_user_logged_in() || ! isset( $_POST['arka_save_skin_profile'] ) ) {
		return;
	}
	if ( ! isset( $_POST['arka_skin_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['arka_skin_nonce'] ) ), 'arka_skin_profile_save' ) ) {
		return;
	}

	$uid       = get_current_user_id();
	$skin_type = isset( $_POST['skin_type'] ) ? sanitize_text_field( wp_unslash( $_POST['skin_type'] ) ) : '';
	$undertone = isset( $_POST['undertone'] ) ? sanitize_text_field( wp_unslash( $_POST['undertone'] ) ) : '';
	$concern   = isset( $_POST['skin_concern'] ) ? sanitize_text_field( wp_unslash( $_POST['skin_concern'] ) ) : '';

	update_user_meta( $uid, '_arka_skin_type', $skin_type );
	update_user_meta( $uid, '_arka_undertone', $undertone );
	update_user_meta( $uid, '_arka_skin_concern', $concern );

	if ( function_exists( 'wc_add_notice' ) ) {
		wc_add_notice( __( 'پروفایل پوست و ته‌رنگ شما با موفقیت ذخیره شد.', 'arka-beauty' ), 'success' );
	}
} );

add_action( 'woocommerce_account_shade-profile_endpoint', function (): void {
	wc_get_template( 'myaccount/shade-profile.php' );
} );

add_action( 'woocommerce_account_wishlist_endpoint', function (): void {
	wc_get_template( 'myaccount/wishlist.php' );
} );

/**
 * Cart Fragments for Slide-Over Mini Cart Drawer.
 */
add_filter( 'woocommerce_add_to_cart_fragments', function ( array $fragments ): array {
	if ( ! function_exists( 'WC' ) || ! WC()->cart ) {
		return $fragments;
	}
	ob_start();
	?>
	<span class="arka-cart-count-badge"><?php echo esc_html( WC()->cart->get_cart_contents_count() ); ?></span>
	<?php
	$fragments['.arka-cart-count-badge'] = ob_get_clean();

	ob_start();
	get_template_part( 'template-parts/cart-drawer-items' );
	$fragments['#arka-cart-drawer-body'] = ob_get_clean();

	return $fragments;
} );

/**
 * AJAX Handler: Toggle Wishlist (Stored in user_meta when logged in).
 */
add_action( 'wp_ajax_arka_toggle_wishlist', 'arka_ajax_toggle_wishlist' );
add_action( 'wp_ajax_nopriv_arka_toggle_wishlist', 'arka_ajax_toggle_wishlist' );
function arka_ajax_toggle_wishlist(): void {
	check_ajax_referer( 'arka_frontend_nonce', 'nonce' );
	$product_id = isset( $_POST['product_id'] ) ? absint( $_POST['product_id'] ) : 0;
	if ( ! $product_id ) {
		wp_send_json_error( [ 'message' => 'شناسه نامعتبر' ] );
	}

	if ( is_user_logged_in() ) {
		$uid  = get_current_user_id();
		$list = get_user_meta( $uid, '_arka_wishlist', true );
		$list = is_array( $list ) ? array_map( 'absint', $list ) : [];
		if ( in_array( $product_id, $list, true ) ) {
			$list  = array_values( array_diff( $list, [ $product_id ] ) );
			$added = false;
		} else {
			$list[] = $product_id;
			$added  = true;
		}
		update_user_meta( $uid, '_arka_wishlist', $list );
		wp_send_json_success( [ 'added' => $added, 'count' => count( $list ) ] );
	}

	wp_send_json_success( [ 'added' => true, 'count' => 1 ] );
}

/**
 * AJAX Handler: Add Multiple Published Products to WooCommerce Cart in 1 Click (Combos & Routines).
 */
add_action( 'wp_ajax_arka_add_bundle', 'arka_ajax_add_bundle' );
add_action( 'wp_ajax_nopriv_arka_add_bundle', 'arka_ajax_add_bundle' );
function arka_ajax_add_bundle(): void {
	check_ajax_referer( 'arka_frontend_nonce', 'nonce' );
	if ( ! function_exists( 'WC' ) || ! WC()->cart ) {
		wp_send_json_error( [ 'message' => 'ووکامرس فعال نیست' ] );
	}

	$raw_ids = isset( $_POST['product_ids'] ) && is_array( $_POST['product_ids'] ) ? $_POST['product_ids'] : [];
	$added   = 0;
	foreach ( $raw_ids as $id ) {
		$pid = absint( $id );
		if ( $pid > 0 && 'publish' === get_post_status( $pid ) && WC()->cart->add_to_cart( $pid, 1 ) ) {
			++$added;
		}
	}

	wp_send_json_success( [
		'added'     => $added,
		'cartCount' => WC()->cart->get_cart_contents_count(),
	] );
}

/**
 * AJAX Handler: Contact Us Form Submission (Saved isolated per demo).
 */
add_action( 'wp_ajax_arka_submit_contact', 'arka_ajax_submit_contact' );
add_action( 'wp_ajax_nopriv_arka_submit_contact', 'arka_ajax_submit_contact' );
function arka_ajax_submit_contact(): void {
	check_ajax_referer( 'arka_frontend_nonce', 'nonce' );
	global $wpdb;

	$demo    = isset( $_POST['demo'] ) ? sanitize_key( wp_unslash( $_POST['demo'] ) ) : arka_get_active_demo();
	$name    = isset( $_POST['name'] ) ? sanitize_text_field( wp_unslash( $_POST['name'] ) ) : '';
	$phone   = isset( $_POST['phone'] ) ? sanitize_text_field( wp_unslash( $_POST['phone'] ) ) : '';
	$email   = isset( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '';
	$message = isset( $_POST['message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['message'] ) ) : '';

	if ( '' === $name || '' === $message ) {
		wp_send_json_error( [ 'message' => __( 'لطفاً نام و پیام خود را وارد کنید.', 'arka-beauty' ) ] );
	}

	$table = $wpdb->prefix . 'arka_demo_inquiries';
	// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery
	$wpdb->insert(
		$table,
		[
			'demo_slug'    => in_array( $demo, arka_get_valid_demos(), true ) ? $demo : 'modern',
			'sender_name'  => $name,
			'sender_phone' => $phone,
			'sender_email' => $email,
			'message'      => $message,
			'created_at'   => current_time( 'mysql' ),
		],
		[ '%s', '%s', '%s', '%s', '%s', '%s' ]
	);

	wp_send_json_success( [ 'message' => __( 'پیام شما با موفقیت ثبت شد. مشاوران ما به‌زودی پاسخ می‌دهند.', 'arka-beauty' ) ] );
}

/**
 * AJAX Handler: Instant Live Product Search isolated strictly to active demo's products.
 */
add_action( 'wp_ajax_arka_live_search', 'arka_ajax_live_search' );
add_action( 'wp_ajax_nopriv_arka_live_search', 'arka_ajax_live_search' );
function arka_ajax_live_search(): void {
	check_ajax_referer( 'arka_frontend_nonce', 'nonce' );
	$q     = isset( $_GET['q'] ) ? sanitize_text_field( wp_unslash( $_GET['q'] ) ) : '';
	$demo  = arka_get_active_demo();
	$items = [];

	if ( function_exists( 'wc_get_products' ) ) {
		$products = arka_query_products( [
			'demo'  => $demo,
			'limit' => 6,
			's'     => $q,
		] );
		foreach ( $products as $p ) {
			$img     = wp_get_attachment_image_url( $p->get_image_id(), 'thumbnail' );
			$items[] = [
				'id'    => $p->get_id(),
				'name'  => $p->get_name(),
				'price' => arka_format_toman( $p->get_price() ),
				'url'   => get_permalink( $p->get_id() ),
				'image' => $img ?: arka_theme_img( 'velvet_lipstick_editorial_1796322818393.jpg' ),
			];
		}
	}

	wp_send_json_success( [ 'items' => $items ] );
}
