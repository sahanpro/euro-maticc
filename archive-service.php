<?php
/**
 * Service archive template.
 */
get_header();
?>
<section class="section">
    <div class="container">
        <h1 class="section-title"><?php esc_html_e('European Vehicle Repair Services', 'euro-maticc'); ?></h1>
        <p class="section-copy"><?php esc_html_e('Specialized repair and maintenance services for premium European vehicles.', 'euro-maticc'); ?></p>

        <?php if (have_posts()) : ?>
            <div class="grid-3" style="margin-top:24px;">
                <?php while (have_posts()) : the_post(); ?>
                    <article class="card">
                        <h2><?php the_title(); ?></h2>
                        <p><?php echo esc_html(get_the_excerpt()); ?></p>
                        <a class="btn btn-ghost" href="<?php the_permalink(); ?>"><?php esc_html_e('Read More', 'euro-maticc'); ?></a>
                    </article>
                <?php endwhile; ?>
            </div>
            <?php the_posts_pagination(); ?>
        <?php else : ?>
            <div class="card"><p><?php esc_html_e('No services published yet.', 'euro-maticc'); ?></p></div>
        <?php endif; ?>
    </div>
</section>
<?php get_footer();
