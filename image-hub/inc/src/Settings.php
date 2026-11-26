<?php

namespace ImageHub;

use ImageHub\Utils;

class Settings
{

    public $settings = [];

    // API key options and the header name the image service expects for each one.
    const API_KEY_HEADERS = array(
        'image_hub_api_keys_giphy_api_key'           => 'giphy-api-key',
        'image_hub_api_keys_openverse_client_id'     => 'openverse-client-id',
        'image_hub_api_keys_openverse_client_secret' => 'openverse-client-secret',
        'image_hub_api_keys_pexels_api_key'          => 'pexels-api-key',
        'image_hub_api_keys_pixabay_api_key'         => 'pixabay-api-key',
        'image_hub_api_keys_unsplash_access_key'     => 'unsplash-access-key',
    );

    const PROVIDERS = array('unsplash', 'openverse', 'pixabay', 'pexels', 'giphy');

    // Used until the Image Sizes settings are saved. A saved 0 / blank means "no limit".
    const DEFAULT_MAX_IMAGE_WIDTH  = 1600;
    const DEFAULT_MAX_IMAGE_HEIGHT = 1200;

    /**
     * Max. width / height, with the defaults when they were never saved. The settings are read
     * before init registers the setting defaults, so get_option() needs them passed explicitly.
     */
    public static function get_max_image_width()
    {
        return get_option('image_hub_max_image_width', self::DEFAULT_MAX_IMAGE_WIDTH);
    }

    public static function get_max_image_height()
    {
        return get_option('image_hub_max_image_height', self::DEFAULT_MAX_IMAGE_HEIGHT);
    }

    public function __construct()
    {
        add_action('init', array($this, 'image_hub_register_settings'));
        add_action('init', array($this, 'image_hub_get_settings'));
        add_action('admin_menu', array($this, 'image_hub_add_settings_page'));
        add_action('admin_enqueue_scripts', array($this, 'image_hub_enqueue_admin_settings_assets'));
        add_action('wp_ajax_image_hub_update_settings', array($this, 'image_hub_update_settings'));

        $this->image_hub_get_settings();
    }

    public function image_hub_update_settings()
    {

        if (
            !isset($_POST['nonce']) ||
            !wp_verify_nonce(sanitize_key(wp_unslash($_POST['nonce'])), 'image_hub_nonce')
        ) {
            wp_send_json_error('Nonce verification failed.');
        }

        if (!current_user_can('manage_options')) {
            wp_send_json_error('You are not allowed to change these settings.', 403);
        }

        if (!isset($_POST['data'])) {
            wp_send_json_error('No data received.');
        }

        $safeData = sanitize_text_field(wp_unslash($_POST['data']));

        $updates = json_decode(stripslashes($safeData), true);
        if (!is_array($updates)) {
            wp_send_json_error('Invalid data format.');
        }

        $valid_keys = array(
            'image_hub_api_keys_giphy_api_key',
            'image_hub_api_keys_openverse_client_id',
            'image_hub_api_keys_openverse_client_secret',
            'image_hub_api_keys_pexels_api_key',
            'image_hub_api_keys_pixabay_api_key',
            'image_hub_api_keys_unsplash_access_key',
            'image_hub_max_image_height',
            'image_hub_max_image_width',
            'image_hub_enable_unsplash',
            'image_hub_enable_openverse',
            'image_hub_enable_pixabay',
            'image_hub_enable_pexels',
            'image_hub_enable_giphy',
            'image_hub_enable_image_attribution',
            'image_hub_enable_media_modal',
            'image_hub_use_default_keys'
        );
        $updated = [];

        foreach ($updates as $key => $value) {
            if (in_array($key, $valid_keys)) {
                if (strpos($key, 'enable_') !== false) {
                    $value = (bool)$value ? 1 : 0;
                }
                update_option($key, $value);
                $updated[] = $key;
            }
        }
        wp_send_json_success(['updated_keys' => $updated]);
    }

    public function image_hub_get_settings()
    {
        $this->settings = array(
            'image_hub_api_keys_giphy_api_key'      => get_option('image_hub_api_keys_giphy_api_key'),
            'image_hub_api_keys_openverse_client_id' => get_option('image_hub_api_keys_openverse_client_id'),
            'image_hub_api_keys_openverse_client_secret' => get_option('image_hub_api_keys_openverse_client_secret'),
            'image_hub_api_keys_pexels_api_key'     => get_option('image_hub_api_keys_pexels_api_key'),
            'image_hub_api_keys_pixabay_api_key'    => get_option('image_hub_api_keys_pixabay_api_key'),
            'image_hub_api_keys_unsplash_access_key' => get_option('image_hub_api_keys_unsplash_access_key'),
            'image_hub_max_image_height'            => self::get_max_image_height(),
            'image_hub_max_image_width'             => self::get_max_image_width(),
            'image_hub_enable_unsplash'             => (bool) get_option('image_hub_enable_unsplash', true),
            'image_hub_enable_openverse'            => (bool) get_option('image_hub_enable_openverse', true),
            'image_hub_enable_pixabay'              => (bool) get_option('image_hub_enable_pixabay', true),
            'image_hub_enable_pexels'               => (bool) get_option('image_hub_enable_pexels', true),
            'image_hub_enable_giphy'                => (bool) get_option('image_hub_enable_giphy', true),
            'image_hub_enable_image_attribution'    => (bool) get_option('image_hub_enable_image_attribution', false),
            'image_hub_enable_media_modal'          => (bool) get_option('image_hub_enable_media_modal', true),
            'image_hub_use_default_keys'          => (bool) get_option('image_hub_use_default_keys', true),
        );
    }

    /**
     * Settings that are safe to print in pages any media user can open.
     * The API keys are replaced by "has a key" flags for each provider.
     */
    public function get_public_settings()
    {
        $public = array_diff_key($this->settings, self::API_KEY_HEADERS);

        foreach (self::PROVIDERS as $provider) {
            $has_key = false;
            foreach (array_keys(self::API_KEY_HEADERS) as $option) {
                if (strpos($option, 'image_hub_api_keys_' . $provider) === 0 && !empty($this->settings[$option])) {
                    $has_key = true;
                }
            }
            $public['image_hub_has_api_key_' . $provider] = $has_key;
        }

        return $public;
    }

    /**
     * Headers with the site's own API keys, sent to the image service when
     * the default keys are turned off.
     */
    public static function get_api_key_headers()
    {
        $headers = array();
        if (get_option('image_hub_use_default_keys', true)) {
            return $headers;
        }

        foreach (self::API_KEY_HEADERS as $option => $header) {
            $value = get_option($option);
            if ($value) {
                $headers[$header] = $value;
            }
        }

        return $headers;
    }
	function image_hub_force_store_boolean($value)
	{
		$value = sanitize_text_field($value);
		return (bool) $value;
	}
	function image_hub_sanitize_number($value)
	{
		$value = sanitize_text_field($value);
		return absint($value);
	}
    public function image_hub_register_settings()
    {

		// phpcs:ignore PluginCheck.CodeAnalysis.SettingSanitization.register_settingDynamic
        register_setting(
            'image_hub_options',
            'image_hub_api_keys_giphy_api_key',
            [
                'type' => 'string',
                'sanitize_callback' => 'sanitize_text_field',
                'show_in_rest' => true,
            ]
        );
		// phpcs:ignore PluginCheck.CodeAnalysis.SettingSanitization.register_settingDynamic
        register_setting('image_hub_options', 'image_hub_api_keys_openverse_client_id', [
            'type' => 'string',
            'sanitize_callback' => 'sanitize_text_field',
            'show_in_rest' => true,
        ]);
		// phpcs:ignore PluginCheck.CodeAnalysis.SettingSanitization.register_settingDynamic
        register_setting('image_hub_options', 'image_hub_api_keys_openverse_client_secret', [
            'type' => 'string',
            'sanitize_callback' => 'sanitize_text_field',
            'show_in_rest' => true,
        ]);
		// phpcs:ignore PluginCheck.CodeAnalysis.SettingSanitization.register_settingDynamic
        register_setting('image_hub_options', 'image_hub_api_keys_pexels_api_key', [
            'type' => 'string',
            'sanitize_callback' => 'sanitize_text_field',
            'show_in_rest' => true,
        ]);
		// phpcs:ignore PluginCheck.CodeAnalysis.SettingSanitization.register_settingDynamic
        register_setting('image_hub_options', 'image_hub_api_keys_pixabay_api_key', [
            'type' => 'string',
            'sanitize_callback' => 'sanitize_text_field',
            'show_in_rest' => true,
        ]);
		// phpcs:ignore PluginCheck.CodeAnalysis.SettingSanitization.register_settingDynamic
        register_setting('image_hub_options', 'image_hub_api_keys_unsplash_access_key', [
            'type' => 'string',
            'sanitize_callback' => 'sanitize_text_field',
            'show_in_rest' => true,
        ]);






		// phpcs:ignore PluginCheck.CodeAnalysis.SettingSanitization.register_settingDynamic
        register_setting(
            'image_hub_options',
            'image_hub_max_image_height',
            array(
                'type'              => 'integer',
                'default'           => self::DEFAULT_MAX_IMAGE_HEIGHT,
                'sanitize_callback' => array($this, 'image_hub_sanitize_number'),
                'show_in_rest'      => true,
            )
        );
		// phpcs:ignore PluginCheck.CodeAnalysis.SettingSanitization.register_settingDynamic
        register_setting(
            'image_hub_options',
            'image_hub_max_image_width',
            array(
                'type'              => 'integer',
                'default'           => self::DEFAULT_MAX_IMAGE_WIDTH,
                'sanitize_callback' => array($this,'image_hub_sanitize_number'),
                'show_in_rest'      => true,
            )
        );

        $providers = ['unsplash', 'openverse', 'pixabay', 'pexels', 'giphy'];

        foreach ($providers as $provider) {

			// phpcs:ignore PluginCheck.CodeAnalysis.SettingSanitization.register_settingDynamic
            register_setting(
                'image_hub_options',
                'image_hub_enable_' . $provider,
                array(
                    'type'              => 'boolean',
                    'default'           => true,
                    'sanitize_callback' => array($this, 'image_hub_force_store_boolean'),
                    'show_in_rest'      => true,
                )
            );
        }

		// phpcs:ignore PluginCheck.CodeAnalysis.SettingSanitization.register_settingDynamic
        register_setting(
            'image_hub_options',
            'image_hub_enable_image_attribution',
            array(
                'type'              => 'boolean',
                'default'           => false,
                'sanitize_callback' => array($this, 'image_hub_force_store_boolean'),
                'show_in_rest'      => true,
            )
        );
		// phpcs:ignore PluginCheck.CodeAnalysis.SettingSanitization.register_settingDynamic
        register_setting(
            'image_hub_options',
            'image_hub_enable_media_modal',
            array(
                'type'              => 'boolean',
                'default'           => true,
                'sanitize_callback' => array($this, 'image_hub_force_store_boolean'),
                'show_in_rest'      => true,
            )
        );
        register_setting(
            'image_hub_options',
            'image_hub_use_default_keys',
            array(
                'type'              => 'boolean',
                'default'           => true,
                'sanitize_callback' => array($this, 'image_hub_force_store_boolean'),
                'show_in_rest'      => true,
            )
        );
    }


    public function image_hub_add_settings_page()
    {
        add_options_page(
            "Image Hub Settings",
            "Image Hub",
            'manage_options',
            'image-hub-settings-page',
            array($this, 'image_hub_settings_page_renderer')
        );
    }

    public function image_hub_settings_page_renderer()
    {
?>
        <div class="wrap">
            <div id="image-hub-settings-root"></div>
        </div>
<?php
    }

    public function image_hub_enqueue_admin_settings_assets($hook)
    {
        if ('settings_page_image-hub-settings-page' !== $hook) {
            return;
        }

        wp_enqueue_style(
            'image-hub-style',
            IMAGE_HUB_ROOT_URL . '/assets/css/settings.css',
            array(),
            Utils::get_version()
        );

        Utils::enque_image_hub_script('settings', true);
        wp_enqueue_style('wp-components');

        // Only admins reach this page, so it gets the keys for the API keys form.
        wp_localize_script('image-hub-settings', 'image_hub_settings', array_merge($this->get_public_settings(), $this->settings));
        Utils::localize_props('image-hub-settings');

        wp_set_script_translations('image-hub-settings', 'image-hub');
    }
}
