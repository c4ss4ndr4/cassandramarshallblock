<?php
/**
 * Plugin Name: Cassandra Marshall Custom Blocks
 * Description: Custom Gutenberg blocks for WordPress - Date Display, Notice, and Callout blocks
 * Version: 1.0.0
 * Author: Cassandra Marshall
 * License: MIT
 */

if (!defined('ABSPATH')) {
    exit;
}

class CassandraMarshallBlocks {
    
    public function __construct() {
        add_action('init', array($this, 'init'));
        add_action('enqueue_block_editor_assets', array($this, 'enqueue_editor_assets'));
        add_action('wp_enqueue_scripts', array($this, 'enqueue_frontend_assets'));
        add_action('init', array($this, 'register_shortcodes'));
        add_filter('the_content', array($this, 'process_content'));
        add_filter('block_categories_all', array($this, 'add_block_category'), 10, 2);
    }
    
    public function init() {
        // Register all custom blocks
        $this->register_blocks();
    }
    
    public function register_blocks() {
        $blocks_dir = plugin_dir_path(__FILE__) . 'blocks/';
        
        // Register Date Display block
        register_block_type($blocks_dir . 'date-display', array(
            'editor_script' => 'cassandramarshall-blocks-editor',
        ));
        
        // Register Notice block
        register_block_type($blocks_dir . 'notice', array(
            'editor_script' => 'cassandramarshall-blocks-editor',
        ));
        
        // Register Callout block
        register_block_type($blocks_dir . 'callout', array(
            'editor_script' => 'cassandramarshall-blocks-editor',
        ));
    }
    
    public function enqueue_editor_assets() {
        $asset_file = plugin_dir_path(__FILE__) . 'build/index.asset.php';
        $asset = file_exists($asset_file) ? include $asset_file : array(
            'dependencies' => array(),
            'version' => '1.0.0'
        );
        
        wp_enqueue_script(
            'cassandramarshall-blocks-editor',
            plugin_dir_url(__FILE__) . 'build/index.js',
            $asset['dependencies'],
            $asset['version'],
            true
        );
        
        wp_enqueue_style(
            'cassandramarshall-blocks-editor-style',
            plugin_dir_url(__FILE__) . 'build/style-index.css',
            array(),
            $asset['version']
        );
    }
    
    public function enqueue_frontend_assets() {
        $asset_file = plugin_dir_path(__FILE__) . 'build/index.asset.php';
        $asset = file_exists($asset_file) ? include $asset_file : array(
            'dependencies' => array(),
            'version' => '1.0.0'
        );
        
        wp_enqueue_style(
            'cassandramarshall-blocks-style',
            plugin_dir_url(__FILE__) . 'build/style-index.css',
            array(),
            $asset['version']
        );
    }
    
    public function register_shortcodes() {
        add_shortcode('current_date', array($this, 'current_date_shortcode'));
    }
    
    public function current_date_shortcode($atts) {
        $atts = shortcode_atts(array(
            'format' => get_option('date_format'),
            'show_time' => false,
            'time_format' => get_option('time_format')
        ), $atts, 'current_date');
        
        $date_format = $atts['format'];
        $show_time = filter_var($atts['show_time'], FILTER_VALIDATE_BOOLEAN);
        $time_format = $atts['time_format'];
        
        $output = date_i18n($date_format);
        
        if ($show_time) {
            $output .= ' ' . date_i18n($time_format);
        }
        
        return '<time datetime="' . esc_attr(date('c')) . '">' . esc_html($output) . '</time>';
    }
    
    public function process_content($content) {
        // Process shortcodes first
        $content = do_shortcode($content);
        
        // Add security attributes to external links
        $content = preg_replace('/<a([^>]+target=([\'"])_blank\\2)(?![^>]*rel=)/i', '<a$1 rel="noopener">', $content);
        
        // Add lazy loading to images for performance
        $content = preg_replace('/<img([^>]+)(?<!loading=)/i', '<img$1 loading="lazy"', $content);
        
        // Add smooth scrolling to anchor links
        $content = preg_replace('/<a([^>]+href=([\'"])#([^\'"]+)\\2)/i', '<a$1 data-smooth-scroll', $content);
        
        return $content;
    }
    
    public function add_block_category($categories, $post) {
        return array_merge($categories, array(
            array(
                'slug' => 'cassandramarshall-blocks',
                'title' => __('Cassandra Marshall Blocks', 'cassandramarshall-blocks'),
                'icon' => 'admin-customizer'
            )
        ));
    }
}

// Initialize the plugin
new CassandraMarshallBlocks();
