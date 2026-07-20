<?php

/**
 * Storefront engine room
 *
 * @package storefront
 */

/**
 * Assign the Storefront version to a var
 */
$theme              = wp_get_theme('storefront');
$storefront_version = $theme['Version'];

/**
 * Set the content width based on the theme's design and stylesheet.
 */
if (!isset($content_width)) {
    $content_width = 980; /* pixels */
}

$storefront = (object) array(
    'version'    => $storefront_version,

    /**
     * Initialize all the things.
     */
    'main'       => require 'inc/class-storefront.php',
    'customizer' => require 'inc/customizer/class-storefront-customizer.php',
);

require 'inc/storefront-functions.php';
require 'inc/storefront-template-hooks.php';
require 'inc/storefront-template-functions.php';
require 'inc/wordpress-shims.php';

if (class_exists('Jetpack')) {
    $storefront->jetpack = require 'inc/jetpack/class-storefront-jetpack.php';
}

if (storefront_is_woocommerce_activated()) {
    $storefront->woocommerce            = require 'inc/woocommerce/class-storefront-woocommerce.php';
    $storefront->woocommerce_customizer = require 'inc/woocommerce/class-storefront-woocommerce-customizer.php';

    require 'inc/woocommerce/class-storefront-woocommerce-adjacent-products.php';

    require 'inc/woocommerce/storefront-woocommerce-template-hooks.php';
    require 'inc/woocommerce/storefront-woocommerce-template-functions.php';
    require 'inc/woocommerce/storefront-woocommerce-functions.php';
}

if (is_admin()) {
    $storefront->admin = require 'inc/admin/class-storefront-admin.php';

    require 'inc/admin/class-storefront-plugin-install.php';
}

/**
 * NUX
 * Only load if wp version is 4.7.3 or above because of this issue;
 * https://core.trac.wordpress.org/ticket/39610?cversion=1&cnum_hist=2
 */
if (version_compare(get_bloginfo('version'), '4.7.3', '>=') && (is_admin() || is_customize_preview())) {
    require 'inc/nux/class-storefront-nux-admin.php';
    require 'inc/nux/class-storefront-nux-guided-tour.php';
    require 'inc/nux/class-storefront-nux-starter-content.php';
}

/**
 * Note: Do not add any custom code here. Please use a custom plugin so that your customizations aren't lost during updates.
 * https://github.com/woocommerce/theme-customisations
 */

if (function_exists('acf_add_options_page')) {
    acf_add_options_page();
}




add_action('init', 'register_orderdata_post_type');
function register_orderdata_post_type()
{
    register_post_type(
        'orderdata',
        array(
            'labels' => array(
                'name' => 'Order Data',
                'menu_name' => 'Order Data',
                'singular_name' => 'Order Data',
                'all_items' => 'All Order Data'
            ),
            'public' => true,
            'publicly_queryable' => true,
            'show_ui' => true,
            'show_in_menu' => true,
            'show_in_nav_menus' => true,
            'supports' => array('title', 'custom-fields'),
            'hierarchical' => false,
            'has_archive' => 'orderdata',
        )
    );
}

// add_action('woocommerce_product_set_stock', 'stock_changed');
// add_action('woocommerce_variation_set_stock', 'stock_changed');
// function stock_changed($product)
// {

//     $parentData = $product->get_parent_id();
//     $variableProduct = new WC_Product_Variable($parentData);
//     $product_variations = $variableProduct->get_available_variations();

//     // $product_variations = $product->get_children();
//     if (count((array)$product_variations) == 0) {
//         // $admin_email = get_option('admin_email');
//         $admin_email = "symentix.pooja@gmail.com";
//         $to = "dashrath009@gmail.com";
//         $subject = "All breaks have been purchased";
//         $message = "All breaks from product ID " . get_permalink($parentData) . " have been purchased.";

//         wp_mail($admin_email, $subject, $message);
//     }
// }





// add_action('woocommerce_product_set_stock', 'stock_changed');
// add_action('woocommerce_variation_set_stock', 'stock_changed');

// function stock_changed($product)
// {
// $parentData = $product->get_parent_id();
// $variableProduct = new WC_Product_Variable($parentData);
// $product_variations = $variableProduct->get_available_variations();

//     if (count((array)$product_variations) == 0) {
//      $admin_email = get_option('admin_email');
//    $subject = "All breaks have been purchased";
//  $product_permalink = get_permalink($parentData);
//  if ($product_permalink) {
//      $message = "All breaks from product ID " . $product_permalink . " have been purchased.";
//  } else {
//     $message = "All breaks from product ID " . get_permalink($product->get_id()) . " have been purchased.";
//  }
//  wp_mail($admin_email, $subject, $message);
// }
//  }



add_action('woocommerce_product_set_stock_status', 'check_stock_status_change', 10, 2);
add_action('woocommerce_variation_set_stock_status', 'check_stock_status_change', 10, 2);

function check_stock_status_change($product_id, $status)
{
    $product = wc_get_product($product_id);
    // Check if product is out of stock
    if ($status === 'outofstock' && $product->get_stock_quantity() === 0) {
        if ($product->is_type('simple')) {
            send_stock_notification($product);
        } else {
            $parentData = $product->get_parent_id();
            $variableProduct = new WC_Product_Variable($parentData);
            $product_variations = $variableProduct->get_available_variations();

            if (count((array)$product_variations) == 0) {
                send_stock_notification($product);
            }
        }
    }
}

function send_stock_notification($product)
{

    $admins = get_users(array('role' => 'administrator'));
    if (!empty($admins)) {
        foreach ($admins as $admin) {
            $admin_email = $admin->user_email;
            $subject = "All breaks have been purchased";
            $message = "All breaks for " . $product->get_title() . " have been purchased.";

            wp_mail($admin_email, $subject, $message);
        }
    }
}




function storefront_credit()
{
?>
    <div class="site-info">
        <div class="footer-bottom-left">
            <?php the_field("footer_left_title", "option"); ?>
        </div>
        <div class="footer-bottom-center">
            <?php the_field("footer_center_title", "option"); ?>
        </div>
        <div class="footer-bottom-right socia-site-icons row">
            <?php $Case = get_field('footer_right_icon', "option");
            if (is_array($Case)) {
                foreach ($Case as $Case_list) {
            ?>
                    <div class="social-icon-app">
                        <a target="_blank" href="<?php echo $Case_list['footer_icon_url']; ?>">
                            <img src="<?php echo $Case_list['footer_icon_text']; ?>" alt="">
                        </a>
                    </div>
            <?php
                }
            }
            ?>
        </div>

    </div><!-- .site-info -->
<?php
}
?>