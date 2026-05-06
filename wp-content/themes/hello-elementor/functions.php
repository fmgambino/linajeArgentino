<?php
/**
 * Theme functions and definitions
 *
 * @package HelloElementor
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

define( 'HELLO_ELEMENTOR_VERSION', '3.4.7' );
define( 'EHP_THEME_SLUG', 'hello-elementor' );

define( 'HELLO_THEME_PATH', get_template_directory() );
define( 'HELLO_THEME_URL', get_template_directory_uri() );
define( 'HELLO_THEME_ASSETS_PATH', HELLO_THEME_PATH . '/assets/' );
define( 'HELLO_THEME_ASSETS_URL', HELLO_THEME_URL . '/assets/' );
define( 'HELLO_THEME_SCRIPTS_PATH', HELLO_THEME_ASSETS_PATH . 'js/' );
define( 'HELLO_THEME_SCRIPTS_URL', HELLO_THEME_ASSETS_URL . 'js/' );
define( 'HELLO_THEME_STYLE_PATH', HELLO_THEME_ASSETS_PATH . 'css/' );
define( 'HELLO_THEME_STYLE_URL', HELLO_THEME_ASSETS_URL . 'css/' );
define( 'HELLO_THEME_IMAGES_PATH', HELLO_THEME_ASSETS_PATH . 'images/' );
define( 'HELLO_THEME_IMAGES_URL', HELLO_THEME_ASSETS_URL . 'images/' );

if ( ! isset( $content_width ) ) {
	$content_width = 800; // Pixels.
}

if ( ! function_exists( 'hello_elementor_setup' ) ) {
	/**
	 * Set up theme support.
	 *
	 * @return void
	 */
	function hello_elementor_setup() {
		if ( is_admin() ) {
			hello_maybe_update_theme_version_in_db();
		}

		if ( apply_filters( 'hello_elementor_register_menus', true ) ) {
			register_nav_menus( [ 'menu-1' => esc_html__( 'Header', 'hello-elementor' ) ] );
			register_nav_menus( [ 'menu-2' => esc_html__( 'Footer', 'hello-elementor' ) ] );
		}

		if ( apply_filters( 'hello_elementor_post_type_support', true ) ) {
			add_post_type_support( 'page', 'excerpt' );
		}

		if ( apply_filters( 'hello_elementor_add_theme_support', true ) ) {
			add_theme_support( 'post-thumbnails' );
			add_theme_support( 'automatic-feed-links' );
			add_theme_support( 'title-tag' );
			add_theme_support(
				'html5',
				[
					'search-form',
					'comment-form',
					'comment-list',
					'gallery',
					'caption',
					'script',
					'style',
					'navigation-widgets',
				]
			);
			add_theme_support(
				'custom-logo',
				[
					'height'      => 100,
					'width'       => 350,
					'flex-height' => true,
					'flex-width'  => true,
				]
			);
			add_theme_support( 'align-wide' );
			add_theme_support( 'responsive-embeds' );

			/*
			 * Editor Styles
			 */
			add_theme_support( 'editor-styles' );
			add_editor_style( 'assets/css/editor-styles.css' );

			/*
			 * WooCommerce.
			 */
			if ( apply_filters( 'hello_elementor_add_woocommerce_support', true ) ) {
				// WooCommerce in general.
				add_theme_support( 'woocommerce' );
				// Enabling WooCommerce product gallery features (are off by default since WC 3.0.0).
				// zoom.
				add_theme_support( 'wc-product-gallery-zoom' );
				// lightbox.
				add_theme_support( 'wc-product-gallery-lightbox' );
				// swipe.
				add_theme_support( 'wc-product-gallery-slider' );
			}
		}
	}
}
add_action( 'after_setup_theme', 'hello_elementor_setup' );

function hello_maybe_update_theme_version_in_db() {
	$theme_version_option_name = 'hello_theme_version';
	// The theme version saved in the database.
	$hello_theme_db_version = get_option( $theme_version_option_name );

	// If the 'hello_theme_version' option does not exist in the DB, or the version needs to be updated, do the update.
	if ( ! $hello_theme_db_version || version_compare( $hello_theme_db_version, HELLO_ELEMENTOR_VERSION, '<' ) ) {
		update_option( $theme_version_option_name, HELLO_ELEMENTOR_VERSION );
	}
}

if ( ! function_exists( 'hello_elementor_display_header_footer' ) ) {
	/**
	 * Check whether to display header footer.
	 *
	 * @return bool
	 */
	function hello_elementor_display_header_footer() {
		$hello_elementor_header_footer = true;

		return apply_filters( 'hello_elementor_header_footer', $hello_elementor_header_footer );
	}
}

if ( ! function_exists( 'hello_elementor_scripts_styles' ) ) {
	/**
	 * Theme Scripts & Styles.
	 *
	 * @return void
	 */
	function hello_elementor_scripts_styles() {
		if ( apply_filters( 'hello_elementor_enqueue_style', true ) ) {
			wp_enqueue_style(
				'hello-elementor',
				HELLO_THEME_STYLE_URL . 'reset.css',
				[],
				HELLO_ELEMENTOR_VERSION
			);
		}

		if ( apply_filters( 'hello_elementor_enqueue_theme_style', true ) ) {
			wp_enqueue_style(
				'hello-elementor-theme-style',
				HELLO_THEME_STYLE_URL . 'theme.css',
				[],
				HELLO_ELEMENTOR_VERSION
			);
		}

		if ( hello_elementor_display_header_footer() ) {
			wp_enqueue_style(
				'hello-elementor-header-footer',
				HELLO_THEME_STYLE_URL . 'header-footer.css',
				[],
				HELLO_ELEMENTOR_VERSION
			);
		}
	}
}
add_action( 'wp_enqueue_scripts', 'hello_elementor_scripts_styles' );

if ( ! function_exists( 'hello_elementor_register_elementor_locations' ) ) {
	/**
	 * Register Elementor Locations.
	 *
	 * @param ElementorPro\Modules\ThemeBuilder\Classes\Locations_Manager $elementor_theme_manager theme manager.
	 *
	 * @return void
	 */
	function hello_elementor_register_elementor_locations( $elementor_theme_manager ) {
		if ( apply_filters( 'hello_elementor_register_elementor_locations', true ) ) {
			$elementor_theme_manager->register_all_core_location();
		}
	}
}
add_action( 'elementor/theme/register_locations', 'hello_elementor_register_elementor_locations' );

if ( ! function_exists( 'hello_elementor_content_width' ) ) {
	/**
	 * Set default content width.
	 *
	 * @return void
	 */
	function hello_elementor_content_width() {
		$GLOBALS['content_width'] = apply_filters( 'hello_elementor_content_width', 800 );
	}
}
add_action( 'after_setup_theme', 'hello_elementor_content_width', 0 );

if ( ! function_exists( 'hello_elementor_add_description_meta_tag' ) ) {
	/**
	 * Add description meta tag with excerpt text.
	 *
	 * @return void
	 */
	function hello_elementor_add_description_meta_tag() {
		if ( ! apply_filters( 'hello_elementor_description_meta_tag', true ) ) {
			return;
		}

		if ( ! is_singular() ) {
			return;
		}

		$post = get_queried_object();
		if ( empty( $post->post_excerpt ) ) {
			return;
		}

		echo '<meta name="description" content="' . esc_attr( wp_strip_all_tags( $post->post_excerpt ) ) . '">' . "\n";
	}
}
add_action( 'wp_head', 'hello_elementor_add_description_meta_tag' );

// Settings page
require get_template_directory() . '/includes/settings-functions.php';

// Header & footer styling option, inside Elementor
require get_template_directory() . '/includes/elementor-functions.php';

if ( ! function_exists( 'hello_elementor_customizer' ) ) {
	// Customizer controls
	function hello_elementor_customizer() {
		if ( ! is_customize_preview() ) {
			return;
		}

		if ( ! hello_elementor_display_header_footer() ) {
			return;
		}

		require get_template_directory() . '/includes/customizer-functions.php';
	}
}
add_action( 'init', 'hello_elementor_customizer' );

if ( ! function_exists( 'hello_elementor_check_hide_title' ) ) {
	/**
	 * Check whether to display the page title.
	 *
	 * @param bool $val default value.
	 *
	 * @return bool
	 */
	function hello_elementor_check_hide_title( $val ) {
		if ( defined( 'ELEMENTOR_VERSION' ) ) {
			$current_doc = Elementor\Plugin::instance()->documents->get( get_the_ID() );
			if ( $current_doc && 'yes' === $current_doc->get_settings( 'hide_title' ) ) {
				$val = false;
			}
		}
		return $val;
	}
}
add_filter( 'hello_elementor_page_title', 'hello_elementor_check_hide_title' );

/**
 * BC:
 * In v2.7.0 the theme removed the `hello_elementor_body_open()` from `header.php` replacing it with `wp_body_open()`.
 * The following code prevents fatal errors in child themes that still use this function.
 */
if ( ! function_exists( 'hello_elementor_body_open' ) ) {
	function hello_elementor_body_open() {
		wp_body_open();
	}
}

require HELLO_THEME_PATH . '/theme.php';

HelloTheme\Theme::instance();

/**
 * UPSell bajo "Transferencia" + ahorro ARS correcto + fee -10% (rojo) + redirección.
 * Pegar en Code Snippets o en functions.php del child theme.
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

/* =========================================================
 * 0) Utilidades
 * ========================================================= */
function altay_is_checkout() {
    return function_exists('is_checkout') && is_checkout();
}

/* =========================================================
 * 1) UPSell debajo de la descripción de BACS, ahorro calculado en servidor
 *    (vía fragments) y formateado ARS es-AR
 * ========================================================= */
add_action( 'wp_enqueue_scripts', function () {
    if ( ! altay_is_checkout() ) return;

    // ---- CSS ----
    $css = '
    .payment_method_bacs .altay-upsell-transferencia{
        display:none;
        margin:12px 0 30px 0;
        padding:14px 16px;
        padding-bottom:26px; /* ← CAMBIÁ ESTE VALOR para más/menos separación */
        border:2px dashed #22c55e;
        border-radius:12px;
        background:#f0fdf4;
        font-size:15px; line-height:1.45;
    }
    .altay-upsell-transferencia .altay-upsell-title{
        display:flex; align-items:center; gap:8px; margin-bottom:6px; font-weight:700;
    }
    .altay-upsell-transferencia .altay-chip{
        display:inline-block; padding:2px 8px; border-radius:999px; background:#dcfce7; font-size:12px;
    }
    /* Muestra el importe del fee en rojo y negrita */
    .altay-discount-amount{ color:#dc2626; font-weight:700; }
    .altay-discount-label{ color:#dc2626; font-weight:700; }
    ';

    // ---- JS ----
    $js = '
    (function($){
        const ARS_PREFIX = "ARS $";

        // Lee el "base" fresco que viene en el fragment #altay-savings-json
        function getSavingsBase(){
            var $frag = $("#altay-savings-json");
            var base = parseFloat($frag.data("base"));
            return isNaN(base) ? 0 : base;
        }

        function formatARS(n){
            n = parseFloat(n); if(isNaN(n)) n = 0;
            return ARS_PREFIX + n.toLocaleString("es-AR",{minimumFractionDigits:2, maximumFractionDigits:2});
        }

        function ensureUpsellBox(){
            var $li = $("li.payment_method_bacs");
            if(!$li.length) return $();
            var $box = $li.find(".altay-upsell-transferencia");
            if($box.length) return $box;

            $box = $("<div/>", {"class":"altay-upsell-transferencia", "aria-live":"polite"})
                .html(\'<div class="altay-upsell-title">💸 Descuento por transferencia <span class="altay-chip">-10%</span></div>\'
                    + \'<div class="altay-upsell-body">Pagando por transferencia obtenés <strong>10% OFF</strong>. Tu ahorro estimado es <strong class="altay-amount"></strong>.</div>\');

            var $desc = $li.find(".payment_box");
            if($desc.length) $desc.after($box); else $li.append($box);
            return $box;
        }

        function updateUpsell(){
            var method = $("input[name=\'payment_method\']:checked").val();
            var $box = ensureUpsellBox(); if(!$box.length) return;

            if(method === "bacs"){ // CAMBIAR si tu ID de gateway es otro
                var base = getSavingsBase();
                var ahorro = base * 0.10;
                $box.find(".altay-amount").text( formatARS(ahorro) );
                $box.stop(true,true).slideDown(150);
            }else{
                $box.stop(true,true).slideUp(150);
            }
        }

        // Cuando el usuario cambia de método, avisamos al servidor para que recalcule el fee
        $(document).on("change","input[name=\'payment_method\']",function(){
            var method = $(this).val();
            $.post( wc_checkout_params.ajax_url, { action: "altay_set_payment_method", method: method }, function(){
                $(document.body).trigger("update_checkout");
            });
        });

        // Recalcular/mostrar cuando Woo refresca los fragments
        $(document.body).on("updated_checkout payment_method_selected", updateUpsell);
        $(updateUpsell);
    })(jQuery);
    ';

    wp_add_inline_style( 'woocommerce-inline', $css );
    wp_register_script( 'altay-upsell-transferencia', '', [ 'jquery' ], '1.4', true );
    wp_enqueue_script( 'altay-upsell-transferencia' );
    wp_add_inline_script( 'altay-upsell-transferencia', $js );
});

/* --- Fragment con la base para calcular el 10% (productos + envío) --- */
add_filter( 'woocommerce_update_order_review_fragments', function( $fragments ){
    if ( ! WC()->cart ) return $fragments;
    // Base = productos + envío (lo que ves en total, antes de impuestos). Cambiá si querés otra base.
    $base = (float) WC()->cart->get_cart_contents_total() + (float) WC()->cart->get_shipping_total();
    $value = wc_format_decimal( $base, wc_get_price_decimals() );
    $fragments['#altay-savings-json'] = '<span id="altay-savings-json" data-base="' . esc_attr( $value ) . '" style="display:none"></span>';
    return $fragments;
});

/* --- Inserta el contenedor del fragment al cargar la página --- */
add_action( 'woocommerce_before_checkout_form', function(){
    echo '<span id="altay-savings-json" data-base="0" style="display:none"></span>';
}, 1 );

/* =========================================================
 * 2) Sesión del método elegido
 *    - Se actualiza en el order review (AJAX nativo) y también
 *      por un AJAX propio al cambiar el radio de pago.
 * ========================================================= */
add_action( 'woocommerce_checkout_update_order_review', function( $post_data ){
    parse_str( $post_data, $data );
    if ( isset( $data['payment_method'] ) ) {
        WC()->session->set( 'altay_chosen_payment_method', sanitize_text_field( $data['payment_method'] ) );
    }
});
add_action( 'wp_ajax_altay_set_payment_method', function(){
    if ( isset($_POST['method']) ) {
        WC()->session->set( 'altay_chosen_payment_method', sanitize_text_field( wp_unslash($_POST['method']) ) );
    }
    wp_die();
});
add_action( 'wp_ajax_nopriv_altay_set_payment_method', function(){
    if ( isset($_POST['method']) ) {
        WC()->session->set( 'altay_chosen_payment_method', sanitize_text_field( wp_unslash($_POST['method']) ) );
    }
    wp_die();
});

/* =========================================================
 * 3) Descuento automático (-10%) como fee NEGATIVO
 *    Base = productos + envío  (coincide con el Total de tu columna)
 *    Aparece en ROJO y en negrita
 * ========================================================= */
add_action( 'woocommerce_cart_calculate_fees', function( $cart ){
    if ( is_admin() && ! defined( 'DOING_AJAX' ) ) return;
    if ( ! WC()->session ) return;
    if ( did_action( 'woocommerce_cart_calculate_fees' ) > 1 ) return;

    $chosen = WC()->session->get( 'altay_chosen_payment_method' );
    if ( $chosen !== 'bacs' ) return; // CAMBIAR si tu gateway usa otro ID

    // Base del 10%:
    $base = (float) $cart->get_cart_contents_total() + (float) $cart->get_shipping_total();
    if ( $base <= 0 ) return;

    $discount = round( $base * 0.10, wc_get_price_decimals() );
    $name     = __( 'Descuento 10% por transferencia', 'altay' );
    $taxable  = false;

    // Evitar duplicado si el checkout se recalcula muchas veces
    foreach ( $cart->get_fees() as $fee ) {
        if ( $fee->name === $name ) return;
    }

    $cart->add_fee( $name, -$discount, $taxable );
}, 99 );

/* --- Pintar el fee en rojo en el resumen del total --- */
add_filter( 'woocommerce_cart_totals_fee_html', function( $fee_html, $fee ){
    if ( $fee && $fee->name === 'Descuento 10% por transferencia' ) {
        $fee_html = '<span class="altay-discount-amount">' . $fee_html . '</span>';
    }
    return $fee_html;
}, 10, 2 );
add_filter( 'woocommerce_cart_totals_fee_label', function( $label, $fee ){
    if ( $fee && $fee->name === 'Descuento 10% por transferencia' ) {
        $label = '<span class="altay-discount-label">Descuento 10% por transferencia</span>';
    }
    return $label;
}, 10, 2 );

/* =========================================================
 * 4) Redirección al finalizar si pagó con Transferencia
 * ========================================================= */
add_filter( 'woocommerce_payment_successful_result', function( $result, $order_id ){
    $order = wc_get_order( $order_id );
    if ( $order && $order->get_payment_method() === 'bacs' ) { // CAMBIAR si tu ID es otro
        $result['redirect'] = 'https://tapirbook.com/transferencia/';
    }
    return $result;
}, 10, 2 );


/**
 * Email: mostrar descuento por transferencia y monto a transferir (cliente y admin)
 * Pegar en Code Snippets o functions.php del child theme.
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

/** Formato ARS coherente en emails */
function altay_email_price_ars( WC_Order $order, $amount ){
    $formatted = wp_strip_all_tags( wc_price( $amount, ['currency' => $order->get_currency()] ) );
    // Prefijar "ARS " si la moneda de la tienda es ARS y el string no lo contiene
    if ( $order->get_currency() === 'ARS' && strpos( $formatted, 'ARS' ) === false ) {
        $formatted = 'ARS ' . $formatted;
    }
    return $formatted;
}

/**
 * Inserta el bloque en los emails (después de la tabla del pedido).
 * Corre para cliente y admin; solo si el método es transferencia (bacs).
 */
add_action( 'woocommerce_email_after_order_table', function( $order, $sent_to_admin, $plain_text, $email ){
    if ( ! $order instanceof WC_Order ) {
        $order = wc_get_order( $order );
        if ( ! $order ) { return; }
    }

    // Mostrar solo si el método de pago es Transferencia
    if ( $order->get_payment_method() !== 'bacs' ) { // ← CAMBIAR si tu gateway tiene otro ID
        return;
    }

    // Buscar el fee negativo de descuento aplicado (por claridad en el mail)
    $discount_total = 0;
    foreach ( $order->get_items('fee') as $fee_item ) {
        if ( $fee_item->get_name() === 'Descuento 10% por transferencia' ) {
            $discount_total += abs( (float) $fee_item->get_total() + (float) $fee_item->get_total_tax() );
        }
    }

    // Monto a transferir = TOTAL del pedido
    $amount_to_transfer = (float) $order->get_total();

    // Contenidos en HTML o Texto plano
    if ( $plain_text ) {
        echo "\n";
        echo "=== Pago por Transferencia ===\n";
        if ( $discount_total > 0 ) {
            echo "Descuento aplicado: -" . altay_email_price_ars( $order, $discount_total ) . "\n";
        } else {
            echo "Descuento aplicado: -10% (ya incluido en el total)\n";
        }
        echo "Monto a transferir: " . altay_email_price_ars( $order, $amount_to_transfer ) . "\n";
        echo "Datos y pasos: https://tapirbook.com/transferencia/\n";
        echo "\n";
        return;
    }

    // HTML (con estilos inline compatibles con email)
    ?>
    <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%" style="margin:16px 0 30px 0;">
        <tr>
            <td style="padding:0;">
                <div style="border:2px dashed #22c55e;background:#f0fdf4;border-radius:12px;padding:14px 16px;">
                    <div style="font-weight:700;margin-bottom:6px;">
                        💸 Descuento por transferencia <span style="display:inline-block;background:#dcfce7;border-radius:999px;padding:2px 8px;font-size:12px;vertical-align:middle;">-10%</span>
                    </div>

                    <?php if ( $discount_total > 0 ) : ?>
                        <p style="margin:0 0 6px 0;line-height:1.5;">
                            Descuento aplicado: <strong style="color:#dc2626;">-<?= esc_html( altay_email_price_ars( $order, $discount_total ) ); ?></strong>
                        </p>
                    <?php else : ?>
                        <p style="margin:0 0 6px 0;line-height:1.5;">
                            Descuento del <strong>10%</strong> aplicado (incluido en el total).
                        </p>
                    <?php endif; ?>

                    <p style="margin:0;line-height:1.5;">
                        <span>📌 Monto a transferir:</span>
                        <strong style="font-size:16px;"><?= esc_html( altay_email_price_ars( $order, $amount_to_transfer ) ); ?></strong>
                    </p>

                    <p style="margin:8px 0 0 0;line-height:1.5;">
                        Instrucciones y datos bancarios: <a href="https://tapirbook.com/transferencia/" target="_blank" style="color:#0ea5e9;">tapirbook.com/transferencia/</a>
                    </p>
                </div>
            </td>
        </tr>
    </table>
    <?php
}, 9, 4 );

/**
 * ALTAY: Shortcode para /transferencia con "Monto ahorrado" y "TOTAL a transferir"
 * + Redirección con order y key en la URL (método bacs)
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

/* ==============================
 * 1) Redirección post-pago (BACS)
 *    -> añade ?order={ID}&key={order_key}
 * ============================== */
add_filter( 'woocommerce_payment_successful_result', function( $result, $order_id ){
    $order = wc_get_order( $order_id );
    if ( $order && $order->get_payment_method() === 'bacs' ) { // ← cambia "bacs" si tu gateway de transferencia usa otro ID
        $args = array(
            'order' => $order->get_id(),
            'key'   => $order->get_order_key(),
        );
        $result['redirect'] = add_query_arg( $args, 'https://tapirbook.com/transferencia/' );
    }
    return $result;
}, 10, 2 );

/* ==============================
 * 2) Shortcode [altay_transferencia_resumen]
 *    Muestra ahorro y total a transferir con estilo upsell
 * ============================== */
function altay_format_price_ars( $order, $amount ){
    // Usa la moneda del pedido (si tu tienda está en ARS mostrará ARS)
    $formatted = wc_price( $amount, array( 'currency' => $order ? $order->get_currency() : get_woocommerce_currency() ) );
    // Prefijo explícito "ARS $" si corresponde
    $currency = $order ? $order->get_currency() : get_woocommerce_currency();
    if ( $currency === 'ARS' && stripos( $formatted, 'ARS' ) === false ) {
        // aseguro "ARS $" al comienzo (algunos formatos locales omiten el código)
        $formatted = 'ARS ' . wp_strip_all_tags( $formatted );
    }
    return $formatted;
}

function altay_transferencia_resumen_shortcode(){
    // 1) Ubicar el pedido por ?order y ?key
    $order_id = isset($_GET['order']) ? absint($_GET['order']) : 0;
    $order_key = isset($_GET['key']) ? sanitize_text_field($_GET['key']) : '';

    $order = $order_id ? wc_get_order( $order_id ) : false;

    // Fallback: si no pasaron ambos parámetros, intentar último pedido “en espera” de la sesión
    if ( ! $order ) {
        $last_id = WC()->session ? absint( WC()->session->get('last_order_id') ) : 0;
        if ( $last_id ) $order = wc_get_order( $last_id );
    }

    // Validaciones básicas
    if ( ! $order ) {
        return '<div class="altay-up-tx altay-up-tx--error">❗ No encontramos tu pedido. Revisá el link del email o contactanos.</div>';
    }
    if ( $order_key && $order_key !== $order->get_order_key() ) {
        return '<div class="altay-up-tx altay-up-tx--error">❗ Llave de pedido inválida. Revisá el link del email.</div>';
    }
    if ( $order->get_payment_method() !== 'bacs' ) {
        // Mostrar igual el total, pero avisar que no es transferencia.
        $total = altay_format_price_ars( $order, (float) $order->get_total() );
        return '
        <div class="altay-up-tx">
          <div class="altay-up-tx__title">🧾 Resumen del pedido</div>
          <div class="altay-up-tx__row">Método de pago: <strong>No es transferencia</strong></div>
          <div class="altay-up-tx__row">Total del pedido: <strong>'.$total.'</strong></div>
        </div>';
    }

    // 2) Calcular “ahorro” leyendo el fee negativo del pedido (el que agregamos en checkout)
    $discount_total = 0;
    foreach ( $order->get_items('fee') as $fee_item ) {
        if ( $fee_item->get_name() === 'Descuento 10% por transferencia' ) {
            // el fee total puede incluir impuestos; sumo ambos en positivo
            $discount_total += abs( (float) $fee_item->get_total() + (float) $fee_item->get_total_tax() );
        }
    }

    // 3) Total a transferir (total del pedido)
    $amount_to_transfer = (float) $order->get_total();

    // 4) Formatear
    $discount_html = $discount_total > 0
        ? '<span class="altay-amount altay-amount--neg">-'. altay_format_price_ars( $order, $discount_total ) .'</span>'
        : '<span class="altay-amount altay-amount--neg">-10% (incluido en total)</span>';

    $total_html = '<span class="altay-amount altay-amount--total">'. altay_format_price_ars( $order, $amount_to_transfer ) .'</span>';

    // 5) Estilos minimalistas (incrustados para que funcione en cualquier builder)
    ob_start(); ?>
    <style>
    .altay-up-tx{border:2px dashed #22c55e;background:#f0fdf4;border-radius:14px;padding:16px 18px;margin:8px 0 22px 0;font-size:16px;line-height:1.55;}
    .altay-up-tx__title{font-weight:700;margin-bottom:8px;display:flex;gap:8px;align-items:center}
    .altay-up-tx__row{margin:4px 0}
    .altay-chip{display:inline-block;background:#dcfce7;border-radius:999px;padding:2px 10px;font-size:12px;margin-left:6px}
    .altay-amount{font-weight:800}
    .altay-amount--neg{color:#dc2626}
    .altay-amount--total{color:#0f766e}
    .altay-up-tx--error{border-color:#ef4444;background:#fef2f2}
    </style>
    <div class="altay-up-tx">
      <div class="altay-up-tx__title">💸 Descuento por transferencia <span class="altay-chip">-10%</span></div>
      <div class="altay-up-tx__row">Ahorro aplicado: <?php echo $discount_html; ?></div>
      <div class="altay-up-tx__row">💰 Monto <strong>TOTAL a transferir</strong>: <?php echo $total_html; ?></div>
      <div class="altay-up-tx__row">✅ Usá tu número de pedido como referencia. ¡Gracias!</div>
    </div>
    <?php
    return ob_get_clean();
}
add_shortcode( 'altay_transferencia_resumen', 'altay_transferencia_resumen_shortcode' );


/**
 * Shortcode ALTAY: Info de impuestos + Cuotas MercadoPago (actualiza con variaciones)
 * Uso: [altay_info_pago logo="URL_DEL_LOGO"]
 */
if ( ! defined( 'ABSPATH' ) ) exit;

function altay_info_pago_shortcode( $atts = [] ) {

    $atts = shortcode_atts([
        'logo' => '',
    ], $atts);

    global $product;
    if ( ! $product instanceof WC_Product ) return '';

    ob_start();
    ?>
    <style>
        .altay-prices{ 
            margin:0 0 10px 0;
            font-size:15px;
            line-height:1.4;
            color:#374151;
        }
        .altay-prices strong{ font-weight:600; }

        .altay-paybox{
            background:#f6f7f8;
            border-radius:10px;
            padding:14px 16px;
            display:flex;
            gap:10px;
            align-items:flex-start;
            margin:12px 0 18px 0;
        }
        .altay-paybox__icon img{ max-width:28px; height:auto; }
        .altay-paybox__body{ font-size:15px; line-height:1.45; }
        .altay-paybox__link{
            display:inline-block;
            margin-top:4px;
            color:#16a34a;
            font-weight:700;
            text-decoration:none;
        }
        .altay-paybox__link:hover{ text-decoration:underline; }
    </style>

    <!-- CONTENEDOR QUE SE ACTUALIZA -->
    <div id="altay-price-tax-box"></div>

    <script>
    (function($){
        function updateAltayBox(price){
            let price_excl = price.excl_tax;
            let tax = price.tax;

            $("#altay-price-tax-box").html(`
                <div class="altay-prices">
                    <div><strong>Precio sin impuestos nacionales:</strong> ${price_excl}</div>
                    <div><strong>Impuestos Nacionales:</strong> ${tax}</div>
                </div>
                <div class="altay-paybox">
                    <div class="altay-paybox__icon">
                        <?php if ( $atts['logo'] ) : ?>
                            <img src="<?php echo esc_url($atts['logo']); ?>" alt="MercadoPago"/>
                        <?php else: ?>
                            <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="#000" stroke-width="2">
                                <rect x="2" y="5" width="20" height="14" rx="2"/><line x1="4" y1="10" x2="20" y2="10"/>
                            </svg>
                        <?php endif; ?>
                    </div>
                    <div class="altay-paybox__body">
                        Hasta <b>3 cuotas</b> sin interés mediante <b>Mercado Pago</b> con <b>Visa Bancarizada y NX</b><br>
                        <a class="altay-paybox__link" href="/pagosycuotas">Ver medios de pago y cuotas</a>
                    </div>
                </div>
            `);
        }

        function calculateForProduct(product_price, tax_data){
            let excl = parseFloat(product_price) - parseFloat(tax_data);
            excl = excl < 0 ? 0 : excl;

            return {
                excl_tax: "ARS " + excl.toLocaleString("es-AR", {minimumFractionDigits:2}),
                tax: "ARS " + parseFloat(tax_data).toLocaleString("es-AR", {minimumFractionDigits:2})
            };
        }

        // Inicial
        $(document).ready(function(){
            let product_price = <?php echo json_encode( wc_get_price_including_tax($product) ); ?>;
            let product_price_excl = <?php echo json_encode( wc_get_price_excluding_tax($product) ); ?>;
            let tax_amount = product_price - product_price_excl;

            updateAltayBox( calculateForProduct(product_price, tax_amount) );
        });

        // Variaciones WooCommerce → detecta cambios
        $(document).on("found_variation", function(event, variation){
            if(variation && variation.display_price){
                let price_incl = variation.display_price;
                let price_excl = variation.display_price - variation.display_tax;
                let tax_amount = price_incl - price_excl;

                updateAltayBox( calculateForProduct(price_incl, tax_amount) );
            }
        });

    })(jQuery);
    </script>

    <?php
    return ob_get_clean();
}
add_shortcode( 'altay_info_pago', 'altay_info_pago_shortcode' );


// ===============================
// FUNCIÓN COMPARTIDA: porcentaje según cantidad total en carrito
// ===============================
if ( ! function_exists( 'mi_obtener_porcentaje_descuento_por_cantidad' ) ) {
    function mi_obtener_porcentaje_descuento_por_cantidad( $cantidad_total ) {
        $porcentaje = 0;

        if ( $cantidad_total >= 4 ) {
            $porcentaje = 0.15; // 15%
        } elseif ( $cantidad_total == 3 ) {
            $porcentaje = 0.10; // 10%
        } elseif ( $cantidad_total == 2 ) {
            $porcentaje = 0.05; // 5%;
        }

        return $porcentaje;
    }
}

// ===============================
// DESCUENTO AUTOMÁTICO EN EL CARRITO (SIN HTML EN EL LABEL)
// ===============================
add_action( 'woocommerce_cart_calculate_fees', 'mi_descuento_por_cantidad', 20, 1 );
function mi_descuento_por_cantidad( $cart ) {

    if ( is_admin() && ! defined( 'DOING_AJAX' ) ) {
        return;
    }

    if ( ! WC()->cart ) {
        return;
    }

    $cantidad_total       = $cart->get_cart_contents_count();
    $porcentaje_descuento = mi_obtener_porcentaje_descuento_por_cantidad( $cantidad_total );

    if ( $porcentaje_descuento <= 0 ) {
        return;
    }

    $subtotal        = $cart->get_subtotal();
    $monto_descuento = $subtotal * $porcentaje_descuento;
    $porcentaje_num  = $porcentaje_descuento * 100;

    // → SOLO TEXTO, SIN HTML
    $label = sprintf( 'Descuento por cantidad (%s%% OFF)', $porcentaje_num );

    $cart->add_fee( $label, -$monto_descuento );
}


// ===============================
// SWEETALERT2 AL AGREGAR AL CARRITO DESDE LA PÁGINA DEL PRODUCTO
// ===============================
add_action( 'wp_enqueue_scripts', 'mi_sweetalert2_add_to_cart_single' );
function mi_sweetalert2_add_to_cart_single() {

    if ( ! is_product() ) {
        return;
    }

    wp_enqueue_script(
        'sweetalert2',
        'https://cdn.jsdelivr.net/npm/sweetalert2@11',
        array( 'jquery' ),
        null,
        true
    );

    $script = "
    jQuery(function($){

        $(document).on('click', 'form.cart .single_add_to_cart_button', function(){

            var \$form = $(this).closest('form.cart');
            var qty    = parseInt(\$form.find('input.qty').val()) || 1;
            var discount = 0;

            if (qty >= 4) {
                discount = 15;
            } else if (qty === 3) {
                discount = 10;
            } else if (qty === 2) {
                discount = 5;
            }

            if (discount > 0) {
                Swal.fire({
                    icon: 'success',
                    title: '¡Descuento aplicado!',
                    text: 'Se aplicará un ' + discount + '% de descuento por cantidad en tu carrito.',
                    confirmButtonText: 'Aceptar'
                });
            }

            // NO usamos return false ni preventDefault
        });
    });
    ";

    wp_add_inline_script( 'sweetalert2', $script );
}

