<?php
/**
 * AccessPress Assets
 *
 * @package AccessPress
 * @subpackage Assets
 * @since 1.0.0
 */
namespace AccessPress\Assets;

use AccessPress\Includes\Functions\Helpers\ImageHelper;
use AccessPress\Includes\Functions\Helpers\LoaderHelper;
use AccessPress\Includes\Functions\Helpers\RequestHelper;
use AccessPress\Includes\Functions\Helpers\SanitizationHelper;

if (!defined("ABSPATH")) {
    exit();
}

class Assets {
    /**
     * Array to hold registered assets for different pages.
     *
     * @var array
     * @since 1.0.0
     */
    private array $pages = [];
    /**
     * Array to hold registered asset groups.
     *
     * @var array
     * @since 1.0.0
     */
    private array $groups = [];
    /**
     * Array to hold registered asset tabs.
     *
     * @var array
     * @since 1.0.0
     */
    private array $tabs = [];
    /**
     * Registers the default assets for the plugin.
     *
     * @return void
     */
    public function register(): void {
        new LoaderHelper()
            ->register_component($this, [
                [
                    "type" => "filter",
                    "hook" => "accesspress_base_assets",
                    "callback" => "default_assets",
                    "priority" => 90,
                    "accepted_args" => 2,
                ],
                [
                    "type" => "action",
                    "hook" => "wp_enqueue_scripts",
                    "callback" => "enqueue_frontend",
                ],
                [
                    "type" => "action",
                    "hook" => "admin_enqueue_scripts",
                    "callback" => "enqueue_admin",
                ],
            ])
            ->run();
    }
    /**
     * Registers assets for a specific page.
     *
     * @param string $page The page identifier.
     * @param array  $assets The assets to register for the page.
     * @return void
     */
    public function register_page(string $page, array $assets): void {
        $page = SanitizationHelper::key($page);
        $this->pages[$page] = [
            "styles" => array_merge($this->pages[$page]["styles"] ?? [], $assets["styles"] ?? []),
            "scripts" => array_merge($this->pages[$page]["scripts"] ?? [], $assets["scripts"] ?? []),
        ];
    }
    /**
     * Registers assets for a specific group.
     *
     * @param string $group The group identifier.
     * @param array  $assets The assets to register for the group.
     * @return void
     */
    public function register_group(string $group, array $assets): void {
        $group = SanitizationHelper::key($group);
        $this->groups[$group] = [
            "styles" => array_merge($this->groups[$group]["styles"] ?? [], $assets["styles"] ?? []),
            "scripts" => array_merge($this->groups[$group]["scripts"] ?? [], $assets["scripts"] ?? []),
        ];
    }
    /**
     * Registers assets for a specific tab.
     *
     * @param string $tab The tab identifier.
     * @param array  $assets The assets to register for the tab.
     * @return void
     */
    public function register_tab(string $tab, array $assets): void {
        $tab = SanitizationHelper::key($tab);
        $this->tabs[$tab] = [
            "styles" => array_merge($this->tabs[$tab]["styles"] ?? [], $assets["styles"] ?? []),
            "scripts" => array_merge($this->tabs[$tab]["scripts"] ?? [], $assets["scripts"] ?? []),
        ];
    }
    /**
     * Returns the default assets for the plugin.
     *
     * @param array  $assets The current assets.
     * @param string $context The context (e.g., 'frontend', 'admin').
     * @return array The default assets.
     */
    public function default_assets(array $assets, string $context): array {
        $defaults = [
            "styles" => [
                [
                    "handle" => "accesspress-wp-override",
                    "src" => ACCESSPRESS_ASSETS_URL . "/dist/css/wpoverride.css",
                    "deps" => ["forms"],
                ],
                [
                    "handle" => "accesspress-bootstrap",
                    "src" => ACCESSPRESS_ASSETS_URL . "/dist/css/bootstrap.css",
                    "version" => "5.3.8",
                    "deps" => ["accesspress-wp-override"],
                ],
                [
                    "handle" => "accesspress-bootstrap-select",
                    "src" => ACCESSPRESS_ASSETS_URL . "/dist/css/bootstrap-select.min.css",
                    "version" => "1.2.2",
                    "deps" => ["accesspress-bootstrap"],
                ],
                [
                    "handle" => "accesspress-bs-country-data",
                    "src" => ACCESSPRESS_ASSETS_URL . "/dist/css/bs-country-data.min.css",
                    "version" => "1.0.4",
                    "deps" => ["accesspress-bootstrap-select"],
                ],
                [
                    "handle" => "accesspress-admin-ui",
                    "src" => ACCESSPRESS_ASSETS_URL . "/dist/css/admin.ui.css",
                    "version" => ACCESSPRESS_VERSION,
                    "deps" => ["accesspress-bootstrap"],
                ],
            ],
            "scripts" => [
                [
                    "handle" => "accesspress-bootstrap",
                    "src" => ACCESSPRESS_ASSETS_URL . "/dist/js/bootstrap.js",
                    "version" => "5.3.8",
                    "in_footer" => true,
                ],
                [
                    "handle" => "accesspress-bootstrap-select",
                    "src" => ACCESSPRESS_ASSETS_URL . "/dist/js/bootstrap-select.min.js",
                    "version" => "1.2.2",
                    "deps" => ["accesspress-bootstrap"],
                    "in_footer" => true,
                ],
                [
                    "handle" => "accesspress-bs-country-data",
                    "src" => ACCESSPRESS_ASSETS_URL . "/dist/js/bs-country-data.min.js",
                    "version" => "1.0.4",
                    "deps" => ["accesspress-bootstrap-select"],
                    "in_footer" => true,
                ],
                [
                    "handle" => "accesspress-admin-ui",
                    "src" => ACCESSPRESS_ASSETS_URL . "/dist/js/admin.ui.js",
                    "version" => ACCESSPRESS_VERSION,
                    "deps" => ["accesspress-bootstrap"],
                    "in_footer" => true,
                ],
            ],
        ];

        return ["base" => $defaults] + $defaults;
    }

    /**
     * Enqueues the frontend assets for the plugin.
     *
     * @return void
     * @since 1.0.0
     */
    public function enqueue_frontend(): void {
        if (!is_singular("accesspress_page")) {
            return;
        }

        $assets = apply_filters("accesspress_base_assets", [], "frontend");
        $this->enqueue_registered("frontend", [
            "styles" => array_merge($assets["base"]["styles"] ?? [], [
                [
                    "handle" => "accesspress-public",
                    "src" => ACCESSPRESS_ASSETS_URL . "/dist/css/public.css",
                    "version" => ACCESSPRESS_VERSION,
                ],
            ]),
            "scripts" => array_merge($assets["base"]["scripts"] ?? [], [
                [
                    "handle" => "accesspress-public",
                    "src" => ACCESSPRESS_ASSETS_URL . "/dist/js/public.js",
                    "version" => ACCESSPRESS_VERSION,
                    "in_footer" => true,
                ],
            ]),
        ]);
    }
    /**
     * Enqueues the admin assets for the plugin.
     *
     * @param string $hook_suffix The current admin page hook suffix.
     * @return void
     * @since 1.0.0
     */
    public function enqueue_admin(string $hook_suffix): void {
        if (false === strpos($hook_suffix, "accesspress")) {
            return;
        }

        $page = RequestHelper::get_key("page", "accesspress");
        $group = RequestHelper::get_key("group", "");
        $tab = RequestHelper::get_key("tab", "");
        $registered = [];
        $registered = $this->merge_registered_assets($registered, $this->pages[$page] ?? []);
        if ("" !== $group) {
            $registered = $this->merge_registered_assets($registered, $this->groups[$group] ?? []);
        }
        if ("" !== $tab) {
            $registered = $this->merge_registered_assets($registered, $this->tabs[$tab] ?? []);
        }
        $base = apply_filters("accesspress_base_assets", [], "admin");
        $this->enqueue_registered("admin", [
            "styles" => array_merge($base["styles"] ?? [], $registered["styles"] ?? []),
            "scripts" => array_merge(
                $base["scripts"] ?? [],
                [
                    [
                        "handle" => "accesspress-admin-ajax",
                        "src" => ACCESSPRESS_ASSETS_URL . "/dist/js/admin.ajax.js",
                        "version" => ACCESSPRESS_VERSION,
                        "deps" => ["accesspress-bootstrap"],
                        "in_footer" => true,
                    ],
                ],
                $registered["scripts"] ?? [],
            ),
        ]);
    }
    /**
     * Enqueues the registered assets for a given context.
     *
     * @param string $context The context (e.g., 'frontend', 'admin').
     * @param array  $assets The assets to enqueue.
     * @return void
     * @since 1.0.0
     */
    protected function enqueue_registered(string $context, array $assets): void {
        $assets = apply_filters("accesspress_" . $context . "_assets", $assets, $context);
        $this->enqueue_bundle($assets);
    }

    /**
     * Merge registered style and script bundles once by handle.
     *
     * @param array<string, array<int, array<string, mixed>>> $target Current bundle.
     * @param array<string, array<int, array<string, mixed>>> $source Registered bundle.
     * @return array<string, array<int, array<string, mixed>>>
     */
    private function merge_registered_assets(array $target, array $source): array {
        $target["styles"] = array_merge($target["styles"] ?? [], $source["styles"] ?? []);
        $target["scripts"] = array_merge($target["scripts"] ?? [], $source["scripts"] ?? []);

        foreach (["styles", "scripts"] as $type) {
            $seen = [];
            $unique = [];
            foreach ($target[$type] ?? [] as $asset) {
                $handle = (string) ($asset["handle"] ?? "");
                if ("" !== $handle && isset($seen[$handle])) {
                    continue;
                }
                if ("" !== $handle) {
                    $seen[$handle] = true;
                }
                $unique[] = $asset;
            }
            $target[$type] = $unique;
        }

        return $target;
    }
    /**
     * Enqueues a bundle of assets (styles and scripts).
     *
     * @param array $assets The assets to enqueue.
     * @return void
     * @since 1.0.0
     */
    protected function enqueue_bundle(array $assets): void {
        $enqueued_styles = [];
        foreach ($assets["styles"] ?? [] as $style) {
            $handle = (string) ($style["handle"] ?? "");
            if ("" === $handle || isset($enqueued_styles[$handle])) {
                continue;
            }
            $enqueued_styles[$handle] = true;
            LoaderHelper::enqueue_style(
                $style["handle"],
                $style["src"],
                $style["deps"] ?? [],
                $style["version"] ?? ACCESSPRESS_VERSION,
                $style["media"] ?? "all",
            );
        }
        $enqueued_scripts = [];
        foreach ($assets["scripts"] ?? [] as $script) {
            $handle = (string) ($script["handle"] ?? "");
            if ("" === $handle || isset($enqueued_scripts[$handle])) {
                continue;
            }
            $enqueued_scripts[$handle] = true;
            LoaderHelper::enqueue_script(
                $script["handle"],
                $script["src"],
                $script["deps"] ?? [],
                $script["version"] ?? ACCESSPRESS_VERSION,
                $script["in_footer"] ?? true,
            );
            if (isset($script["localize"]["object_name"], $script["localize"]["data"])) {
                LoaderHelper::localize_script(
                    $script["handle"],
                    $script["localize"]["object_name"],
                    $script["localize"]["data"],
                );
            }
        }

        if (wp_script_is("accesspress-admin-ui", "enqueued")) {
            LoaderHelper::localize_script("accesspress-admin-ui", "accesspressOnboarding", [
                "ajaxUrl" => admin_url("admin-ajax.php"),
                "nonce" => wp_create_nonce("accesspress_dismiss_onboarding"),
            ]);
        }

        $route = $this->current_admin_route();
        $settings_page = "accesspress" === $route["page"] && "settings" === $route["group"];
        $plugin_tab = in_array($route["tab"], ["plugins", "third-party"], true);

        if ($settings_page && $plugin_tab) {
            $settings_config = [
                "ajaxUrl" => admin_url("admin-ajax.php"),
                "nonce" => wp_create_nonce("accesspress_settings_tabs"),
                "pluginNonce" => wp_create_nonce("wp_rest"),
                "pluginSettingsNonce" => wp_create_nonce("wp_rest"),
                "restUrl" => rest_url("accesspress/v1/"),
                "restNonce" => wp_create_nonce("wp_rest"),
            ];
            foreach (["accesspress-admin-settings", "accesspress-admin-plugins"] as $handle) {
                if (wp_script_is($handle, "enqueued")) {
                    LoaderHelper::localize_script($handle, "accesspressSettingsTabs", $settings_config);
                }
            }
            if (wp_script_is("accesspress-admin-ajax", "enqueued")) {
                LoaderHelper::localize_script("accesspress-admin-ajax", "accesspressManager", [
                    "restUrl" => rest_url("accesspress/v1/"),
                    "restNonce" => wp_create_nonce("wp_rest"),
                    "nonce" => wp_create_nonce("wp_rest"),
                ]);
            }
        }
        if (
            "accesspress" === $route["page"] &&
            in_array($route["group"], ["wiki-manager", "wikis"], true) &&
            wp_script_is("accesspress-admin", "enqueued")
        ) {
            LoaderHelper::localize_script("accesspress-admin", "accesspressManager", [
                "ajaxUrl" => admin_url("admin-ajax.php"),
                "nonce" => wp_create_nonce("accesspress_manage"),
            ]);
        }
    }

    /**
     * Get the current admin route values.
     *
     * @return array{page:string,group:string,tab:string}
     */
    private function current_admin_route(): array {
        return [
            "page" => RequestHelper::get_key("page", ""),
            "group" => RequestHelper::get_key("group", ""),
            "tab" => RequestHelper::get_key("tab", ""),
        ];
    }
    /**
     * Retrieves the URL of an image asset.
     *
     * @param string $file The image file name.
     * @return string The URL of the image asset.
     * @since 1.0.0
     */
    public static function get_image(string $file): string {
        return ImageHelper::get_image_url("core", $file);
    }
}
