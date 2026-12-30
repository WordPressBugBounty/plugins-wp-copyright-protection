<?php
/**
 * Settings.
 *
 * @author dligthart
 * @package wpcp
 * @subpackage view
 * @version 1.0
 */
defined( 'ABSPATH' ) || exit;
?>
<div class="wrap">
    <div class="lh-review-head">
        <h1><?php esc_html_e('WP-Copyright-Protection', 'wp-copyright-protection'); ?></h1>
        <?php wpcp_review_invite(); ?>
    </div>
    <hr class="wp-header-end">
    <form method="post" action="options.php">
        <?php settings_fields('wpcp-group'); ?>

        <table class="form-table">
            <tr valign="top">
                <th scope="row"><?php esc_html_e('Exclude Pages', 'wp-copyright-protection'); ?></th>

                <td><input type="text" name="wpcp_exclude_pages"
                           value="<?php echo esc_attr(get_option('wpcp_exclude_pages', '')); ?>"/>
                    <p><?php esc_html_e('Enter page ids: comma-separated. e.g. 1,2,3,4', 'wp-copyright-protection'); ?></td>

            </tr>
            <tr>
                <th scope="row"><?php esc_html_e('Disable for registered users', 'wp-copyright-protection'); ?></th>
                <td>
                    <input type="checkbox" name="wpcp_disable_for_regusers"
                           value="1" <?php if (get_option('wpcp_disable_for_regusers')) {
                        echo 'checked="checked"';
                    } ?>/>
                    <p><?php esc_html_e('Toggle', 'wp-copyright-protection'); ?></p>
                </td>
            </tr>
        </table>
        <?php submit_button(); ?>
    </form>

    <article class="wpcp-advertorial" aria-labelledby="wpcp-advertorial-title">
        <header>
            <img src="<?php echo esc_url(plugins_url('assets/image/lightheart.svg?ver=2', __FILE__)); ?>" alt="" width="30" height="25">
            Lightheart Tech
            <small><?php esc_html_e('Advertorial', 'wp-copyright-protection'); ?></small>
        </header>
        <h2 id="wpcp-advertorial-title"><?php esc_html_e('Protect your words. Let visitors edit theirs.', 'wp-copyright-protection'); ?></h2>
        <p><?php esc_html_e('We updated this plugin so visitors can select text in forms while selection stays disabled elsewhere. Need a custom feature for your WordPress site?', 'wp-copyright-protection'); ?></p>
        <a href="https://lightheart.tech/"><?php esc_html_e('See more work at lightheart.tech', 'wp-copyright-protection'); ?>&nbsp;<span aria-hidden="true">↗</span></a>
    </article>
</div>
