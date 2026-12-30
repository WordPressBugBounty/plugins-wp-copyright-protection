<?php
/*
Plugin Name: WP-Copyright-Protection
Plugin URI: https://wordpress.com/plugins/wp-copyright-protection
Description: Discourages copying by limiting text selection, image dragging and right-clicks. Includes a keyboard-triggered overlay and page exclusions.
Author: dave.ligthart
Version: 1.9.4
Requires at least: 4.7
License: GPLv2 or later
Text Domain: wp-copyright-protection
Author URI: https://lightheart.tech
*/

/**
 * Main.
 *
 * @author dligthart
 * @package wpcp
 * @subpackage core
 * @version 1.9.4
 */

defined( 'ABSPATH' ) || exit;

/** Back-End **/

if (is_admin()) { // admin actions
    require_once dirname(__FILE__) . '/includes/review-invite.php';
    add_action('admin_menu', 'wpcp_create_menu');
    add_action('admin_init', 'wpcp_register_options');
    add_action('admin_enqueue_scripts', 'wpcp_enqueue_settings_style');
}
add_action('wp_head', 'wp_copyright_protection');


/**
 * wpcp_create_menu function.
 *
 * @access public
 * @return void
 */
function wpcp_create_menu()
{
    add_options_page(
        'WP-Copyright-Protection',
        'WP-Copyright-Protection',
        'manage_options',
        'wpcp_options',
        'wpcp_render_settings_page'
    );
}


function wpcp_enqueue_settings_style($hook_suffix)
{
    if ('settings_page_wpcp_options' === $hook_suffix) {
        wp_enqueue_style(
            'wpcp-settings',
            plugins_url('assets/css/style.css', __FILE__),
            array(),
            (string) filemtime(dirname(__FILE__) . '/assets/css/style.css')
        );
    }
}


/**
 * wpcp_register_options function.
 *
 * @access public
 * @return void
 */
function wpcp_register_options()
{
    register_setting('wpcp-group', 'wpcp_exclude_pages', array('sanitize_callback' => 'sanitize_text_field'));
    register_setting('wpcp-group', 'wpcp_disable_for_regusers', array('sanitize_callback' => 'wpcp_sanitize_checkbox'));
}

function wpcp_sanitize_checkbox($value)
{
    return '1' === $value ? '1' : '';
}


/**
 * wpcp_render_settings_page function.
 *
 * @access public
 * @return void
 */
function wpcp_render_settings_page()
{
    require('settings.php');
}


/**
 * wpcp_is_excluded function.
 *
 * @access public
 * @return boolean
 */
function wpcp_is_excluded()
{

    $excludedPages = explode(',', (string) get_option('wpcp_exclude_pages', ''));
    foreach ($excludedPages as $pageId) {
        $pageId = trim($pageId);
        if ($pageId !== '' && is_page($pageId)) {
            return true;
        }
    }

    return false;
}


/**
 * wpcp_is_disabled function.
 *
 * @access public
 * @return boolean
 */
function wpcp_is_disabled()
{

    $disabledForRegisteredUsers = get_option('wpcp_disable_for_regusers');

    if ($disabledForRegisteredUsers) {

        if (is_user_logged_in()) {

            return true;
        }
    }

    return false;
}


/** Front-End **/


/**
 * wp_copyright_protection function.
 *
 * @access public
 * @return void
 */
function wp_copyright_protection()
{

    if (!wpcp_is_excluded() && !wpcp_is_disabled()) {

        ?>
        <!-- Copyright protection script -->
        <meta http-equiv="imagetoolbar" content="no">
        <script>
            /*<![CDATA[*/
            document.oncontextmenu = function () {
                return false;
            };
            /*]]>*/
        </script>
        <script type="text/javascript">
            /*<![CDATA[*/
            document.onselectstart = function (event) {
                var target = event.target || event.srcElement;
                return /^(INPUT|TEXTAREA|SELECT)$/i.test(target.nodeName) || target.isContentEditable === true;
            };
            if (window.sidebar) {
                document.onmousedown = function (e) {
                    var obj = e.target;
                    if (obj.tagName.toUpperCase() === 'SELECT'
                        || obj.tagName.toUpperCase() === "INPUT"
                        || obj.tagName.toUpperCase() === "TEXTAREA"
                        || obj.tagName.toUpperCase() === "PASSWORD") {
                        return true;
                    } else {
                        return false;
                    }
                };
            }
            window.onload = function () {
                document.body.style.webkitTouchCallout = 'none';
                document.body.style.KhtmlUserSelect = 'none';
            }
            /*]]>*/
        </script>
        <script type="text/javascript">
            /*<![CDATA[*/
            if (parent.frames.length > 0) {
                top.location.replace(document.location);
            }
            /*]]>*/
        </script>
        <script type="text/javascript">
            /*<![CDATA[*/
            document.ondragstart = function () {
                return false;
            };
            /*]]>*/
        </script>
        <script type="text/javascript">

            document.addEventListener('DOMContentLoaded', () => {
                const overlay = document.createElement('div');
                overlay.id = 'overlay';

                Object.assign(overlay.style, {
                    position: 'fixed',
                    top: '0',
                    left: '0',
                    width: '100%',
                    height: '100%',
                    backgroundColor: 'rgba(255, 255, 255, 0.9)',
                    display: 'none',
                    zIndex: '9999'
                });

                document.body.appendChild(overlay);

                document.addEventListener('keydown', (event) => {
                    if (event.metaKey || event.ctrlKey) {
                        overlay.style.display = 'block';
                    }
                });

                document.addEventListener('keyup', (event) => {
                    if (!event.metaKey && !event.ctrlKey) {
                        overlay.style.display = 'none';
                    }
                });
            });
        </script>
        <style type="text/css">
            * {
                -webkit-touch-callout: none;
                -webkit-user-select: none;
                -moz-user-select: none;
                user-select: none;
            }

            img {
                -webkit-touch-callout: none;
                -webkit-user-select: none;
                -moz-user-select: none;
                user-select: none;
            }

            input,
            textarea,
            select {
                -webkit-user-select: auto;
                -moz-user-select: auto;
                user-select: auto;
            }
        </style>
        <!-- End Copyright protection script -->

        <!-- Source hidden -->

        <?php
    }
}
