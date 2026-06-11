<?php
// Registrace taxonomie kategorie
add_action('init', function () {
    register_taxonomy('affilink_category', 'affiliate_offer', [
        'labels' => [
            'name' => 'Kategorie',
            'singular_name' => 'Kategorie',
        ],
        'hierarchical' => true,
        'public' => true,
        'rewrite' => ['slug' => 'nabidka-kategorie'],
    ]);
});

// Registrace taxonomie značky (štítky)
add_action('init', function () {
    register_taxonomy('affilink_tag', 'affiliate_offer', [
        'labels' => [
            'name' => 'Značky',
            'singular_name' => 'Značka',
        ],
        'hierarchical' => false,
        'public' => true,
        'rewrite' => ['slug' => 'nabidka-znacky'],
    ]);
});

// Shortcode pro výpis affiliate nabídek s AMP podporou
add_shortcode('affilink_catalog', function ($atts) {
    $atts = shortcode_atts(['category' => ''], $atts);
    $tax_query = [];

    if (!empty($atts['category'])) {
        $tax_query[] = [
            'taxonomy' => 'affilink_category',
            'field' => 'slug',
            'terms' => $atts['category'],
        ];
    }

    $offers = get_posts([
        'post_type' => 'affiliate_offer',
        'posts_per_page' => -1,
        $meta_query = [];

        if (!empty($atts['date'])) {
            $target = $atts['date'] === 'today' ? date('Y-m-d') :
                      ($atts['date'] === 'tomorrow' ? date('Y-m-d', strtotime('+1 day')) : $atts['date']);

            $meta_query[] = [
                'key' => '_affil_valid_from',
                'value' => $target,
                'compare' => '<=',
                'type' => 'DATE'
            ];
            $meta_query[] = [
                'key' => '_affil_valid_to',
                'value' => $target,
                'compare' => '>=',
                'type' => 'DATE'
            ];
        }

        'meta_query' => $meta_query,
        'tax_query' => $tax_query
    ]);

    $is_amp = function_exists('is_amp_endpoint') && is_amp_endpoint();

    ob_start();
    echo '<div class="affilink-catalog" style="display:grid;gap:1em;">';
    foreach ($offers as $offer) {
        $link = home_url('/go/' . $offer->post_name . '/');
        $box_style = '';
        $style_class = 'affilink-style-karta'; // default
        if (!empty($casino_terms)) {
            $term_style = get_term_meta($term->term_id, 'term_style', true);
            if ($term_style) {
                $style_class = 'affilink-style-' . sanitize_html_class($term_style);
            }
        }
    
        $casino_terms = get_the_terms($offer->ID, 'affilink_casino');
        if (!empty($casino_terms) && !is_wp_error($casino_terms)) {
            $term = $casino_terms[0];
            $logo_url = get_term_meta($term->term_id, 'term_logo', true);
            $term_color = get_term_meta($term->term_id, 'term_color', true);
            if ($term_color) {
                $box_style = 'background-color:' . esc_attr($term_color) . ';';
            }
            if ($logo_url) {
                if ($is_amp) {
                    echo '<amp-img src="' . esc_url($logo_url) . '" width="120" height="60" layout="fixed" alt="logo" style="margin-bottom:8px;"></amp-img>';
                } else {
                    echo '<img src="' . esc_url($logo_url) . '" alt="logo" style="max-width:120px;margin-bottom:8px;"><br>';
                }
            }
        }
    
        $casino_terms = get_the_terms($offer->ID, 'affilink_casino');
        if (!empty($casino_terms) && !is_wp_error($casino_terms)) {
            $logo_url = get_term_meta($casino_terms[0]->term_id, 'term_logo', true);
            if ($logo_url) {
                if ($is_amp) {
                    echo '<amp-img src="' . esc_url($logo_url) . '" width="120" height="60" layout="fixed" alt="logo" style="margin-bottom:8px;"></amp-img>';
                } else {
                    echo '<img src="' . esc_url($logo_url) . '" alt="logo" style="max-width:120px;margin-bottom:8px;"><br>';
                }
            }
        }
    
        $thumb = get_the_post_thumbnail_url($offer->ID, 'medium');
        echo '<div class="affilink-offer ' . esc_attr($style_class) . '"' style="border:1px solid #ccc;padding:1em;' . $box_style . '">';
        if ($thumb) {
            if ($is_amp) {
                echo '<amp-img src="' . esc_url($thumb) . '" width="400" height="250" layout="responsive" alt=""></amp-img><br>';
            } else {
                echo '<img src="' . esc_url($thumb) . '" alt="" style="max-width:150px;"><br>';
            }
        }
        echo '<h3>' . esc_html($offer->post_title) . '</h3>';
        echo '<div>' . wp_kses_post(wpautop($offer->post_content)) . '</div>';
        echo '<a href="' . esc_url($link) . '" class="button" target="_blank" rel="nofollow noopener">Navštívit nabídku</a>';
        echo '</div>';
    }
    echo '</div>';
    return ob_get_clean();
});
