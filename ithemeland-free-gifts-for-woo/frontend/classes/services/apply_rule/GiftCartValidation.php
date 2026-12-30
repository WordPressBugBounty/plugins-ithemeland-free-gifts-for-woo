<?php

namespace ITFreeGift\frontend\classes\services\apply_rule;

defined('ABSPATH') || exit;

/** Validate existing allocations; do not calculate a second set of rule entitlements. */
class GiftCartValidation
{
    public static function valid_metadata($meta)
    {
        if (!is_array($meta)) return false;
        foreach (['rule_gift_key', 'rule_id', 'product_id', 'method', 'type', 'time_add', 'price', 'base_price'] as $field) {
            if (!isset($meta[$field]) || !is_scalar($meta[$field])) return false;
        }
        return in_array($meta['type'], ['auto', 'manual'], true)
            && is_numeric($meta['price']) && is_finite((float) $meta['price']) && (float) $meta['price'] >= 0
            && is_numeric($meta['base_price']) && is_finite((float) $meta['base_price']);
    }

    public static function quantities(array $contents, array $allocation, array $excluded = [])
    {
        $result = [];
        $rule_used = [];
        $product_used = [];
        foreach ($contents as $key => $item) {
            if (!array_key_exists('it_free_gift', $item)) {
                continue;
            }
            $result[$key] = 0;
            $meta = $item['it_free_gift'];
            if (!self::valid_metadata($meta)) {
                continue;
            }
            $gift_key = (string) $meta['rule_gift_key'];
            $gift = $allocation['all_gifts'][$gift_key] ?? null;
            if (!is_array($gift) || !isset($gift['uid'], $gift['id_product'])) {
                continue;
            }
            $uid = $gift['uid'];
            $rule = $allocation[$uid] ?? null;
            $product_id = (int) (!empty($item['variation_id']) ? $item['variation_id'] : ($item['product_id'] ?? 0));
            if (!is_array($rule) || $product_id < 1 || (int) $gift['id_product'] !== $product_id
                || !isset($meta['rule_id'], $meta['product_id'], $meta['method'], $meta['time_add'])
                || (string) $meta['rule_id'] !== (string) $uid || (int) $meta['product_id'] !== $product_id
                || $meta['method'] !== ($rule['method'] ?? null)
                || (string) $meta['time_add'] !== (string) ($allocation['rule_time'] ?? '')
                || in_array($product_id, array_map('intval', (array) ($excluded[$uid] ?? [])), true)) {
                continue;
            }
            $quantity = isset($item['quantity']) && is_numeric($item['quantity']) ? (float) $item['quantity'] : 0;
            if (!is_finite($quantity) || $quantity <= 0) {
                continue;
            }
            $limit = $rule['pw_number_gift_allowed'] ?? 0;
            $limit = is_numeric($limit) && is_finite((float) $limit) ? max(0, (int) $limit) : 0;
            $product_limit = ($rule['can_several_gift'] ?? '') === 'no' ? min(1, $limit) : $limit;
            $allowed = min((int) $quantity, max(0, $product_limit - ($product_used[$gift_key] ?? 0)), max(0, $limit - ($rule_used[$uid] ?? 0)));
            $result[$key] = $allowed;
            $rule_used[$uid] = ($rule_used[$uid] ?? 0) + $allowed;
            $product_used[$gift_key] = ($product_used[$gift_key] ?? 0) + $allowed;
        }
        return $result;
    }

    /** Protect explicit gift pools only for the methods actually supported by Free. */
    public static function protected_product_ids()
    {
        $settings = itfreegift_get_settings();
        if (($settings['hide-addtocart'] ?? 'false') !== 'true') {
            return [];
        }
        $repository = \ITFreeGift\classes\repositories\Rule::get_instance();
        $rules = $repository->get();
        $ids = [];
        foreach ((array) ($rules['items'] ?? []) as $rule) {
            if (($rule['status'] ?? 'disable') === 'disable'
                || !in_array($rule['method'] ?? '', ['simple', 'subtotal'], true)) {
                continue;
            }
            $products = $repository->get_option_cache($rule);
            $ids = array_merge($ids, (array) ($products['pw_gifts_cache_simple_variation_'] ?? []), (array) ($products['pw_gifts_cache_simple_childes_'] ?? []));
        }
        return array_values(array_unique(array_map('intval', $ids)));
    }
}
