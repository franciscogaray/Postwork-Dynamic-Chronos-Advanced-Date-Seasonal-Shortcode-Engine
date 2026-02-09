<?php
/**
 * Plugin Name: Dynamic Chronos
 * Description: Advanced Date & Seasonal Shortcode Engine for Vinyl & Vine.
 * Version: 1.0
 * Author: Francisco Garay
 * Author URI: https://franciscogaray.me
 */

if (!defined('ABSPATH')) exit;

require_once plugin_dir_path(__FILE__) . 'admin-settings.php';

class DynamicChronos {

    public function __construct() {
        add_shortcode('chronos', array($this, 'handle_shortcode'));
    }

    /**
     * Shortcode Handler: [chronos format="F j, Y" offset="+3 days" type="date"]
     */
    public function handle_shortcode($atts) {
        $atts = shortcode_atts(array(
            'format' => 'Y',         // Standard PHP date formats
            'offset' => 'now',       // e.g., "+3 days", "next Monday"
            'type'   => 'date',      // 'date' or 'season'
        ), $atts, 'chronos');

        if ($atts['type'] === 'season') {
            return $this->get_current_season();
        }

        try {
            $date = new DateTime($atts['offset']);
            return esc_html($date->format($atts['format']));
        } catch (Exception $e) {
            return 'Invalid Date';
        }
    }

    /**
     * Logic to determine season based on Admin settings
     */
    private function get_current_season() {
        $seasons = get_option('chronos_seasons', array());
        $current_date = date('m-d');

        foreach ($seasons as $season) {
            $start = $season['start'];
            $end = $season['end'];

            // Handle seasons that wrap around the year (e.g., Dec to Jan)
            if ($start <= $end) {
                if ($current_date >= $start && $current_date <= $end) {
                    return esc_html($season['name']);
                }
            } else {
                if ($current_date >= $start || $current_date <= $end) {
                    return esc_html($season['name']);
                }
            }
        }

        return 'Year-Round Collection'; // Fallback
    }
}

new DynamicChronos();