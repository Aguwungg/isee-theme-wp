<?php
/**
 * Template Name: Blog / Home
 */
get_header(); 
?>

    <main class="pb-24">
        <!-- 3. HERO SECTION ARTIKEL -->
        <section class="bg-brand-navy pt-40 pb-24 text-center px-4">
            <h1 class="text-3xl md:text-4xl lg:text-5xl font-extrabold text-white mb-4 tracking-tight">Artikel &amp; Wawasan Digital</h1>
            <p class="text-slate-300 text-sm md:text-base leading-relaxed max-w-2xl mx-auto">
                Pelajari strategi terbaru dan tips seputar dunia digital marketing langsung dari blog resmi Isee Digital Marketing.
            </p>
        </section>

        <!-- 4. PENCARIAN & FILTER KATEGORI -->
        <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 -mt-8 relative z-10 mb-12">
            <div class="bg-white rounded-3xl lg:rounded-full shadow-lg border border-slate-100 p-4 sm:p-5 flex flex-col lg:flex-row items-stretch lg:items-center justify-between gap-4">
                <!-- Search Bar -->
                <form id="ajax-search-form" role="search" method="get" class="flex-1 min-w-[280px] group flex items-center bg-slate-50/80 rounded-2xl lg:rounded-full px-5 py-3 border border-slate-200/80 shadow-sm focus-within:shadow-md focus-within:border-brand-blue focus-within:ring-2 focus-within:ring-brand-blue/20 transition-all duration-300" onsubmit="return false;">
                    <svg class="w-5 h-5 text-slate-400 group-focus-within:text-brand-blue transition-colors mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    <input type="search" id="ajax-search-input" name="s" value="<?php echo get_search_query(); ?>" placeholder="Cari artikel inspiratif..." class="bg-transparent border-none outline-none w-full text-sm text-brand-navy placeholder-slate-400 font-medium">
                </form>
                
                <!-- Filter Pills -->
                <div class="w-full lg:w-auto overflow-hidden">
                    <div class="flex items-center gap-1.5 overflow-x-auto no-scrollbar bg-white/90 backdrop-blur-md shadow-lg border border-slate-100 p-2 rounded-2xl lg:rounded-full">
                        <style>
                            .no-scrollbar::-webkit-scrollbar { display: none; }
                            .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
                        </style>
                        <?php
                        $categories = get_categories();
                        $current_cat = is_category() ? get_queried_object_id() : 'all';
                        
                        $all_classes = ($current_cat === 'all' && !is_search()) ? 'bg-brand-navy text-white shadow-md' : 'bg-transparent text-slate-500 hover:text-brand-blue hover:bg-slate-50';
                        echo '<button type="button" data-cat="all" class="ajax-filter-btn '. $all_classes .' px-5 py-2.5 rounded-full text-xs sm:text-sm font-semibold transition-all duration-300 ease-out whitespace-nowrap">Semua</button>';

                        foreach($categories as $category) {
                            $cat_classes = ($current_cat === $category->term_id) ? 'bg-brand-navy text-white shadow-md' : 'bg-transparent text-slate-500 hover:text-brand-blue hover:bg-slate-50';
                            echo '<button type="button" data-cat="'. esc_attr($category->term_id) .'" class="ajax-filter-btn '. $cat_classes .' px-5 py-2.5 rounded-full text-xs sm:text-sm font-semibold transition-all duration-300 ease-out whitespace-nowrap">'. esc_html($category->name) .'</button>';
                        }
                        ?>
                    </div>
                </div>
            </div>
        </section>

        <!-- 5. GRID ARTIKEL -->
        <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative min-h-[400px]">
            <!-- Loading Indicator -->
            <div id="ajax-loading" class="hidden absolute inset-0 bg-white/80 z-20 flex items-center justify-center rounded-3xl backdrop-blur-sm">
                <svg class="animate-spin h-10 w-10 text-brand-blue" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
            </div>

            <div id="article-grid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 gap-y-12">
                <?php if ( have_posts() ) : ?>
                    <?php while ( have_posts() ) : the_post(); ?>
                        <div class="bg-white rounded-3xl shadow-sm border border-slate-100 hover:shadow-xl transition-all duration-300 article-card">
                            <a href="<?php the_permalink(); ?>" class="block relative">
                                <?php if ( has_post_thumbnail() ) : ?>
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
                    <?php endwhile; ?>
                <?php else : ?>
                    <div class="col-span-full flex flex-col items-center justify-center py-20 text-center">
                        <svg class="w-24 h-24 text-slate-200 mb-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                        <h3 class="text-2xl font-bold text-brand-navy mb-2">Pencarian Tidak Ditemukan</h3>
                        <p class="text-slate-500 max-w-md mx-auto">Maaf, kami tidak menemukan artikel untuk pencarian Anda.</p>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Bottom Pagination Controls -->
            <div id="pagination-container" class="mt-16 flex flex-wrap justify-center items-center gap-2">
                <?php
                echo paginate_links( array(
                    'prev_text' => '<span class="w-8 h-8 flex items-center justify-center rounded-full text-slate-400 hover:text-brand-navy transition-colors">&lsaquo;</span>',
                    'next_text' => '<span class="w-8 h-8 flex items-center justify-center rounded-full text-slate-400 hover:text-brand-navy transition-colors">&rsaquo;</span>',
                    'type' => 'plain',
                    'before_page_number' => '<span class="page-btn w-8 h-8 flex items-center justify-center rounded-full text-slate-500 hover:bg-slate-200 transition-colors font-medium">',
                    'after_page_number' => '</span>',
                ) );
                ?>
            </div>
            
            <style>
                /* Styling wp pagination to match design */
                .page-numbers.current .page-btn {
                    background-color: #046BD2;
                    color: white;
                    font-weight: bold;
                    box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
                }
            </style>
        </section>
    </main>

    <!-- Script AJAX Filter & Search -->
    <script>
    document.addEventListener("DOMContentLoaded", function() {
        const searchInput = document.getElementById('ajax-search-input');
        const filterBtns = document.querySelectorAll('.ajax-filter-btn');
        const articleGrid = document.getElementById('article-grid');
        const loadingOverlay = document.getElementById('ajax-loading');
        const paginationContainer = document.getElementById('pagination-container');
        
        let currentCat = 'all';
        let currentSearch = '';
        const ajaxUrl = "<?php echo admin_url('admin-ajax.php'); ?>";

        function fetchArticles() {
            loadingOverlay.classList.remove('hidden');
            
            const formData = new FormData();
            formData.append('action', 'filter_articles');
            formData.append('category', currentCat);
            formData.append('search', currentSearch);
            
            fetch(ajaxUrl, {
                method: 'POST',
                body: formData
            })
            .then(response => response.text())
            .then(data => {
                articleGrid.innerHTML = data;
                loadingOverlay.classList.add('hidden');
                // Sembunyikan pagination bawaan karena AJAX me-load semua yg relevan
                if (paginationContainer) paginationContainer.style.display = 'none';
            })
            .catch(error => {
                console.error('Error fetching articles:', error);
                loadingOverlay.classList.add('hidden');
            });
        }

        filterBtns.forEach(btn => {
            btn.addEventListener('click', function(e) {
                e.preventDefault();
                filterBtns.forEach(b => {
                    b.classList.remove('bg-brand-navy', 'text-white', 'shadow-md');
                    b.classList.add('bg-transparent', 'text-slate-500');
                });
                this.classList.remove('bg-transparent', 'text-slate-500');
                this.classList.add('bg-brand-navy', 'text-white', 'shadow-md');
                
                currentCat = this.getAttribute('data-cat');
                fetchArticles();
            });
        });

        let timeout = null;
        searchInput.addEventListener('keyup', function(e) {
            clearTimeout(timeout);
            currentSearch = this.value;
            timeout = setTimeout(() => {
                fetchArticles();
            }, 500); 
        });
    });
    </script>


<?php get_footer(); ?>
