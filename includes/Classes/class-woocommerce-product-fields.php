<?php

/**
 * WooCommerce product-field adapter for registry-defined field groups.
 *
 * Developers opt a product field group into WooCommerce with
 * `editor => woocommerce`. This adapter renders supported controls in the
 * classic Product data tabs and saves values on the WC_Product object before
 * WooCommerce performs its normal save.
 *
 * @package Voxyframe\Integrations
 */

declare(strict_types=1);

namespace Voxyframe\Integrations;

use Voxyframe\Core\FieldValue;
use Voxyframe\Core\Registry;

defined('ABSPATH') || exit;

final class WooCommerceProductFields
{
    /** WooCommerce Product data tabs supported by stable public hooks. */
    private const TAB_HOOKS = [
        'general'   => 'woocommerce_product_options_general_product_data',
        'inventory' => 'woocommerce_product_options_inventory_product_data',
        'shipping'  => 'woocommerce_product_options_shipping',
        'linked'    => 'woocommerce_product_options_related',
        'advanced'  => 'woocommerce_product_options_advanced',
    ];

    /** Field types with a stable equivalent in WooCommerce's admin helpers. */
    private const SUPPORTED_TYPES = [
        'text',
        'textarea',
        'number',
        'range_slider',
        'date',
        'color',
        'url',
        'select',
        'radio',
        'checkbox',
        'toggle',
    ];

    /** Register integration hooks without requiring WooCommerce to be active. */
    public static function init(): void
    {
        foreach (self::TAB_HOOKS as $tab => $hook) {
            add_action($hook, static fn() => self::render_tab($tab));
        }

        add_action('woocommerce_admin_process_product_object', [self::class, 'save_product']);
    }

    /** Render all Voxycure product field groups assigned to one Product data tab. */
    public static function render_tab(string $tab): void
    {
        if (!function_exists('woocommerce_wp_text_input')) {
            return;
        }

        $product = self::current_product();
        foreach (self::product_groups($tab) as $group) {
            $group_id = sanitize_html_class((string) ($group->id ?? 'fields'));
            echo '<div class="options_group voxycure-product-fields voxycure-product-fields--' . esc_attr($group_id) . '">';

            $show_group_label = !isset($group->show_group_label) || !empty($group->show_group_label);
            if ($show_group_label && !empty($group->name)) {
                echo '<p class="form-field voxycure-product-fields__heading"><strong>'
                    . esc_html((string) ($group->name ?? ''))
                    . '</strong></p>';
            }

            foreach ((array) ($group->fields ?? []) as $field) {
                self::render_field((object) $field, $product);
            }

            echo '</div>';
        }
    }

    /**
     * Save registered values through the WC_Product CRUD object.
     *
     * WooCommerce fires this action after its product nonce/capability checks
     * and saves the same object immediately after callbacks complete.
     *
     * @param object $product WC_Product-compatible object.
     */
    public static function save_product($product): void
    {
        if (
            !is_object($product)
            || !method_exists($product, 'get_id')
            || !method_exists($product, 'update_meta_data')
            || !method_exists($product, 'delete_meta_data')
        ) {
            return;
        }

        $product_id = (int) $product->get_id();
        $nonce = isset($_POST['woocommerce_meta_nonce'])
            ? sanitize_text_field((string) wp_unslash($_POST['woocommerce_meta_nonce']))
            : '';
        if (
            $product_id < 1
            || !current_user_can('edit_post', $product_id)
            || '' === $nonce
            || !wp_verify_nonce($nonce, 'woocommerce_save_data')
        ) {
            return;
        }

        foreach (self::product_groups() as $group) {
            foreach ((array) ($group->fields ?? []) as $field) {
                $field = (object) $field;
                $key   = sanitize_key((string) ($field->field_key ?? ''));
                if ('' === $key) {
                    continue;
                }

                $type = (string) ($field->type ?? 'text');
                if (!in_array($type, self::SUPPORTED_TYPES, true)) {
                    continue;
                }
                if (in_array($type, ['checkbox', 'toggle'], true)) {
                    $raw_value = isset($_POST[$key]);
                } elseif (!isset($_POST[$key])) {
                    continue;
                } else {
                    $raw_value = wp_unslash($_POST[$key]);
                }

                if ('' === $raw_value || (is_array($raw_value) && [] === $raw_value)) {
                    $product->delete_meta_data($key);
                    continue;
                }

                $value = FieldValue::sanitize($raw_value, $field);
                if (in_array($type, ['select', 'radio'], true) && !self::is_allowed_option($value, $field)) {
                    $product->delete_meta_data($key);
                    continue;
                }

                if (false === $value && in_array($type, ['checkbox', 'toggle'], true)) {
                    $product->delete_meta_data($key);
                } else {
                    $product->update_meta_data($key, $value);
                }
            }
        }
    }

    /** Render one field through WooCommerce's stable admin field helpers. */
    private static function render_field(object $field, ?object $product): void
    {
        $key = sanitize_key((string) ($field->field_key ?? ''));
        if ('' === $key) {
            return;
        }

        $type  = (string) ($field->type ?? 'text');
        if (!in_array($type, self::SUPPORTED_TYPES, true)) {
            return;
        }
        $value = self::field_value($product, $key, $field->default_value ?? '');
        $args  = [
            'id'            => $key,
            'label'         => (string) ($field->label ?? $key),
            'description'   => (string) ($field->description ?? ''),
            'desc_tip'      => !empty($field->desc_tip),
            'placeholder'   => (string) ($field->placeholder ?? ''),
            'value'         => $value,
            'wrapper_class' => self::wrapper_class($field),
        ];

        $custom_attributes = self::custom_attributes($field);
        if ([] !== $custom_attributes) {
            $args['custom_attributes'] = $custom_attributes;
        }

        if ('textarea' === $type && function_exists('woocommerce_wp_textarea_input')) {
            woocommerce_wp_textarea_input($args);
            return;
        }

        if (in_array($type, ['checkbox', 'toggle'], true) && function_exists('woocommerce_wp_checkbox')) {
            $args['value']   = rest_sanitize_boolean($value) ? 'yes' : 'no';
            $args['cbvalue'] = 'yes';
            woocommerce_wp_checkbox($args);
            return;
        }

        if ('select' === $type && function_exists('woocommerce_wp_select')) {
            $args['options'] = self::options($field);
            woocommerce_wp_select($args);
            return;
        }

        if ('radio' === $type && function_exists('woocommerce_wp_radio')) {
            $args['options'] = self::options($field);
            woocommerce_wp_radio($args);
            return;
        }

        $args['type'] = match ($type) {
            'number', 'range_slider' => 'number',
            'date'                   => 'date',
            'color'                  => 'color',
            'url'                    => 'url',
            default                  => 'text',
        };
        woocommerce_wp_text_input($args);
    }

    /** @return object[] */
    private static function product_groups(?string $tab = null): array
    {
        $groups = [];
        foreach (Registry::instance()->objects('field_groups') as $group) {
            $post_types = array_map('sanitize_key', (array) ($group->post_types ?? []));
            if ('woocommerce' !== ($group->editor ?? '') || !in_array('product', $post_types, true)) {
                continue;
            }

            $group_tab = sanitize_key((string) ($group->woocommerce_tab ?? 'general'));
            if (!isset(self::TAB_HOOKS[$group_tab])) {
                $group_tab = 'general';
            }
            if (null === $tab || $tab === $group_tab) {
                $groups[] = $group;
            }
        }

        return $groups;
    }

    /** Resolve the WC_Product currently displayed by the classic editor. */
    private static function current_product(): ?object
    {
        global $product_object, $thepostid;

        if (is_object($product_object) && method_exists($product_object, 'get_meta')) {
            return $product_object;
        }
        if (!empty($thepostid) && function_exists('wc_get_product')) {
            $product = wc_get_product((int) $thepostid);
            return is_object($product) ? $product : null;
        }

        return null;
    }

    /** @param mixed $default @return mixed */
    private static function field_value(?object $product, string $key, $default)
    {
        if (!$product || !method_exists($product, 'get_meta')) {
            return $default;
        }

        $value = $product->get_meta($key, true, 'edit');
        return '' === $value ? $default : $value;
    }

    /** Add WooCommerce product-type visibility classes safely. */
    private static function wrapper_class(object $field): string
    {
        $classes = ['voxycure-product-field'];
        foreach ((array) ($field->product_types ?? []) as $product_type) {
            $product_type = sanitize_html_class((string) $product_type);
            if ('' !== $product_type) {
                $classes[] = 'show_if_' . $product_type;
            }
        }

        return implode(' ', $classes);
    }

    /** @return array<string,string> */
    private static function custom_attributes(object $field): array
    {
        $attributes = [];
        if (!empty($field->required)) {
            $attributes['required'] = 'required';
        }

        $range = $field->range_config ?? [];
        $range = is_object($range) ? get_object_vars($range) : (array) $range;
        foreach (['min', 'max', 'step'] as $key) {
            if (isset($range[$key]) && is_numeric($range[$key])) {
                $attributes[$key] = (string) $range[$key];
            }
        }

        return $attributes;
    }

    /** @return array<string,string> */
    private static function options(object $field): array
    {
        $options = [];
        foreach ((array) ($field->options ?? []) as $option) {
            $option = (object) $option;
            $value  = sanitize_text_field((string) ($option->value ?? ''));
            if ('' !== $value) {
                $options[$value] = sanitize_text_field((string) ($option->label ?? $value));
            }
        }

        return $options;
    }

    /** @param mixed $value */
    private static function is_allowed_option($value, object $field): bool
    {
        return array_key_exists((string) $value, self::options($field));
    }
}

WooCommerceProductFields::init();
