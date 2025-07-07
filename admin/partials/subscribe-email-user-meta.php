<?php
/**
 * The code that runs during plugin activation.
 * 
 */
if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly
}

$title              = $args['title'];
$email_subscription = $args['email_subscription'];
$is_subscribed      = $args['is_subscribed'];

?>
<!-- <h3><?php //echo esc_html($title); ?></h3> -->
<table class="form-table">
    <tr>
        <th>
            <label for="sue_email_subscription">
                <?php esc_html_e('Subscribe to email notifications', sue_get_plugin_text_domain()); ?></label>
            </th>
        <td>
            <input 
                type="checkbox" 
                name="sue_email_subscription" 
                id="sue_email_subscription" 
                value="<?php echo $is_subscribed;?>" 
                <?php checked($is_subscribed, 1); ?> 
            />
            <span class="description">
                <?php esc_html_e('Subscribe to emails from ' . get_bloginfo('name') .' ', sue_get_plugin_text_domain()); ?>
            </span>
        </td>
    </tr>
</table>