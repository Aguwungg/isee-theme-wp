<?php get_header(); ?>

    <!-- MAIN ARTICLE CONTENT SECTION -->
    <main class="pt-36 pb-24">
        <article class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <!-- Tombol Kembali Ke Artikel (Atas) -->
            <div class="mb-8">
                <a href="<?php echo home_url('/artikel'); ?>" class="inline-flex items-center gap-2 bg-white border border-slate-200 text-slate-700 hover:text-brand-blue hover:border-brand-blue px-5 py-2.5 rounded-full text-sm font-extrabold shadow-sm hover:shadow-md transition-all">
                    <span>←</span> Kembali ke Artikel
                </a>
            </div>

            <?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
            <!-- Container Tempat Render Detail Artikel -->
            <div id="post-detail-container">
                <!-- Header Artikel -->
                <div class="text-center mb-10">
                    <div class="inline-flex items-center gap-2 bg-blue-50 border border-blue-100 text-brand-blue font-bold px-4 py-1.5 rounded-full text-xs uppercase tracking-wider mb-4 shadow-sm">
                        📁 <?php 
                        $categories = get_the_category();
                        if ( ! empty( $categories ) ) {
                            echo esc_html( $categories[0]->name );
                        } else {
                            echo 'Uncategorized';
                        }
                        ?>
                    </div>
                    <h1 class="text-3xl md:text-4xl lg:text-5xl font-extrabold text-brand-navy leading-tight mb-6 tracking-tight">
                        <?php the_title(); ?>
                    </h1>
                    <div class="flex items-center justify-center gap-3 text-sm text-slate-500 font-semibold">
                        <span>👤 <?php the_author(); ?></span>
                        <span>•</span>
                        <span>📅 <?php the_date(); ?></span>
                    </div>
                </div>

                <!-- Featured Image -->
                <?php if ( has_post_thumbnail() ) : ?>
                <div class="mb-12 rounded-3xl overflow-hidden shadow-xl border border-slate-100">
                    <?php the_post_thumbnail('full', array('class' => 'w-full max-h-[480px] object-cover')); ?>
                </div>
                <?php endif; ?>

                <!-- Article Body Content -->
                <div class="wp-article-content bg-white p-8 sm:p-12 rounded-3xl shadow-sm border border-slate-100">
                    <?php the_content(); ?>
                </div>
            </div>
            <?php endwhile; endif; ?>

            <!-- Tombol Kembali Ke Artikel (Bawah) -->
            <div class="mt-16 pt-8 border-t border-slate-200 flex justify-between items-center">
                <a href="<?php echo home_url('/artikel'); ?>" class="inline-flex items-center gap-2 bg-brand-navy text-white hover:bg-brand-blue px-6 py-3 rounded-full text-sm font-extrabold shadow-md hover:shadow-lg transition-all transform hover:-translate-y-0.5">
                    <span>←</span> Kembali ke Artikel
                </a>
                <a href="<?php echo home_url('/kontak'); ?>" class="inline-flex items-center gap-2 bg-brand-yellow text-brand-navy hover:bg-yellow-400 px-6 py-3 rounded-full text-sm font-extrabold shadow-md transition-all">
                    Konsultasi Digital Marketing →
                </a>
            </div>

        </article>
    </main>

<?php get_footer(); ?>
