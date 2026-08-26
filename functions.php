<?php
function isee_theme_setup() {
    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );
}
add_action( 'after_setup_theme', 'isee_theme_setup' );

function isee_theme_scripts() {
    // Google Fonts
    wp_enqueue_style( 'isee-google-fonts', 'https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap', array(), null );

    // Tailwind CSS CDN
    wp_enqueue_script( 'tailwindcss-cdn', 'https://cdn.tailwindcss.com', array(), null, false );

    // JS Assets
    wp_enqueue_script( 'isee-animations', get_template_directory_uri() . '/assets/animations.js', array(), null, true );
    wp_enqueue_script( 'isee-social-proof', get_template_directory_uri() . '/assets/social-proof.js', array(), null, true );
    wp_enqueue_script( 'isee-main', get_template_directory_uri() . '/assets/main.js', array(), null, true );
}
add_action( 'wp_enqueue_scripts', 'isee_theme_scripts' );

// ==========================================
// AJAX Handler untuk Filter & Search Artikel
// ==========================================
function isee_ajax_filter_articles() {
    $category = isset($_POST['category']) ? sanitize_text_field($_POST['category']) : 'all';
    $search = isset($_POST['search']) ? sanitize_text_field($_POST['search']) : '';
    
    $args = array(
        'post_type' => 'post',
        'post_status' => 'publish',
        'posts_per_page' => -1, // Menampilkan semua hasil filter
    );
    
    if ($category !== 'all') {
        $args['cat'] = $category;
    }
    
    if (!empty($search)) {
        $args['s'] = $search;
    }
    
    $query = new WP_Query($args);
    
    if ($query->have_posts()) {
        while ($query->have_posts()) {
            $query->the_post();
            ?>
            <div class="bg-white rounded-3xl shadow-sm border border-slate-100 hover:shadow-xl transition-all duration-300 article-card">
                <a href="<?php the_permalink(); ?>" class="block relative">
                    <?php if ( has_post_thumbnail() ) : ?>
                        <!-- PERBAIKAN GAMBAR -->
                        <?php the_post_thumbnail('large', array('class' => 'w-full h-56 object-cover rounded-t-3xl')); ?>
                    <?php else : ?>
                        <img src="https://images.unsplash.com/photo-1432888498266-38ffec3eaf0a?auto=format&fit=crop&w=800&q=80" alt="Placeholder" class="w-full h-56 object-cover rounded-t-3xl">
                    <?php endif; ?>
                    <div class="absolute -bottom-6 left-6 w-14 h-14 bg-white rounded-full shadow-md flex flex-col justify-center items-center border border-slate-50">
                        <span class="text-brand-blue font-extrabold text-lg leading-none"><?php echo get_the_date('j'); ?></span>
                        <span class="text-slate-400 text-[10px] uppercase font-bold mt-0.5"><?php echo get_the_date('M'); ?></span>
                    </div>
                </a>
                <div class="p-6 pt-10">
                    <div class="flex items-center gap-2 text-xs text-slate-400 mb-3 font-medium">
                        <span class="flex items-center gap-1">👤 <?php the_author(); ?></span>
                        <span>&bull;</span>
                        <span class="flex items-center gap-1 category-label">📁 
                            <?php 
                                $categories = get_the_category();
                                if ( ! empty( $categories ) ) {
                                    echo esc_html( $categories[0]->name );
                                }
                            ?>
                        </span>
                    </div>
                    <a href="<?php the_permalink(); ?>">
                        <h3 class="font-bold text-brand-navy text-lg leading-snug hover:text-brand-blue transition-colors line-clamp-2"><?php the_title(); ?></h3>
                    </a>
                    <div class="text-sm text-slate-500 mt-2 line-clamp-3">
                        <?php the_excerpt(); ?>
                    </div>
                </div>
            </div>
            <?php
        }
        wp_reset_postdata();
    } else {
        ?>
        <div class="col-span-full flex flex-col items-center justify-center py-20 text-center">
            <svg class="w-24 h-24 text-slate-200 mb-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
            </svg>
            <h3 class="text-2xl font-bold text-brand-navy mb-2">Pencarian Tidak Ditemukan</h3>
            <p class="text-slate-500 max-w-md mx-auto">Maaf, kami tidak menemukan artikel untuk pencarian Anda.</p>
        </div>
        <?php
    }
    
    wp_die();
}
add_action('wp_ajax_filter_articles', 'isee_ajax_filter_articles');
add_action('wp_ajax_nopriv_filter_articles', 'isee_ajax_filter_articles');

// ==========================================
// Perbaikan URL Gambar Artikel (Replace Domain)
// ==========================================
function isee_fix_thumbnail_url($html, $post_id, $post_thumbnail_id, $size, $attr) {
    if (empty($html)) {
        // Fallback jika tidak ada gambar
        $fallback_url = 'https://images.unsplash.com/photo-1432888498266-38ffec3eaf0a?auto=format&fit=crop&w=800&q=80';
        return '<img src="' . esc_url($fallback_url) . '" alt="Placeholder" class="w-full h-56 object-cover rounded-t-3xl">';
    }
    
    // Ganti domain lama ke path lokal (localhost) dinamis
    $home_url = untrailingslashit(home_url());
    
    // RegEx mencari src="..." atau srcset="..." yang berisi domain lama + /wp-content/
    // dan me-replace domain depannya dengan home_url()
    $html = preg_replace('#https?://[^/"\'\s]+/wp-content/#i', $home_url . '/wp-content/', $html);
    
    return $html;
}
add_filter('post_thumbnail_html', 'isee_fix_thumbnail_url', 10, 5);
