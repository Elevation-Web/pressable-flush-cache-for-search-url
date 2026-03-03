<?php
/**
 * Plugin Name: Flush Cache for Search URLs
 * Description: Flushes object cache for URLs containing ?s= (WordPress search pages)
 * Version: 1.0
 * Author: Inam (pressable support team)
 */

function flush_cache_on_search_pages() {
    if ( isset($_SERVER['REQUEST_URI']) && strpos($_SERVER['REQUEST_URI'], '?s=') !== false ) {
        global $advanced_post_cache_object;
        if ( is_object($advanced_post_cache_object) ) {
            $advanced_post_cache_object->flush_cache();
        }
    }
}

// Run early before the template loads
add_action('template_redirect', 'flush_cache_on_search_pages', 0);
