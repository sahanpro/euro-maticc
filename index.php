<?php
/**
 * Default template.
 */
get_header();
?>
<section class="section">
    <div class="container">
        <?php if (have_posts()) : ?>
            <?php while (have_posts()) : the_post(); ?>
                <article class="card" style="margin-bottom:16px;">
                    <h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
                    <p><?php the_excerpt(); ?></p>
                </article>
            <?php endwhile; ?>
            <?php the_posts_pagination(); ?>
        <?php else : ?>
            <div class="card"><p><?php esc_html_e('No content found.', 'euro-maticc'); ?></p></div>
        <?php endif; ?>
    </div>
</section>
<?php get_footer();
