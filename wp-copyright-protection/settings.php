<?php
/**
 * Settings.
 *
 * @author dligthart
 * @package wpcp
 * @subpackage view
 * @version 1.0
 */
?>
<div class="wrap">
    <form method="post" action="options.php">
        <?php settings_fields('wpcp-group'); ?>

        <h2><?php _e('WP-Copyright-Protection', 'wpcp'); ?></h2>

        <table class="form-table">
            <tr valign="top">
                <th scope="row"><?php _e('Exclude Pages', 'wpcp'); ?></th>

                <td><input type="text" name="wpcp_exclude_pages"
                           value="<?php echo esc_attr(get_option('wpcp_exclude_pages', '')); ?>"/>
                    <p><?php _e('Enter page ids: comma-separated. e.g. 1,2,3,4', 'wpcp'); ?></td>

            </tr>
            <tr>
                <th scope="row"><?php _e('Disable for registered users', 'wpcp'); ?></th>
                <td>
                    <input type="checkbox" name="wpcp_disable_for_regusers"
                           value="1" <?php if (get_option('wpcp_disable_for_regusers')) {
                        echo 'checked="checked"';
                    } ?>/>
                    <p><?php _e('Toggle', 'wpcp'); ?></p>
                </td>
            </tr>
        </table>
        <?php submit_button(); ?>
    </form>

    <article class="wpcp-advertorial" aria-labelledby="wpcp-advertorial-title">
        <header>
            <img src="<?php echo esc_url(plugins_url('assets/image/lightheart.svg', __FILE__)); ?>" alt="" width="30" height="27">
            Lightheart Tech
            <small><?php esc_html_e('Advertorial', 'wpcp'); ?></small>
        </header>
        <h2 id="wpcp-advertorial-title"><?php esc_html_e('Protect your words. Let visitors edit theirs.', 'wpcp'); ?></h2>
        <p><?php esc_html_e('We updated this plugin so visitors can select text in forms while selection stays disabled elsewhere. Need a custom feature for your WordPress site?', 'wpcp'); ?></p>
        <a href="https://lightheart.tech/"><?php esc_html_e('See more work at lightheart.tech', 'wpcp'); ?>&nbsp;<span aria-hidden="true">↗</span></a>
    </article>
</div>
