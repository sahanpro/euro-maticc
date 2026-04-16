<?php
/**
 * Front page template.
 */
get_header();
?>
<section class="hero">
    <div class="container hero-grid">
        <div>
            <h1><?php esc_html_e('European Car Care with Precision, Trust, and Convenience', 'euro-maticc'); ?></h1>
            <p><?php esc_html_e('From expert diagnostics and repairs to premium accessories and concierge Pick and Drop service, Euro Maticc delivers a complete automotive experience for European vehicle owners in Sri Lanka.', 'euro-maticc'); ?></p>
            <div class="hero-actions">
                <a class="btn btn-primary" href="<?php echo esc_url(home_url('/book-a-service')); ?>"><?php esc_html_e('Book a Service', 'euro-maticc'); ?></a>
                <a class="btn btn-ghost" href="<?php echo esc_url(home_url('/shop')); ?>"><?php esc_html_e('Explore Accessories', 'euro-maticc'); ?></a>
            </div>
        </div>
        <div class="hero-card">
            <p><?php esc_html_e('Premium European service environment visual area. Replace with branded workshop photography in Elementor or the block editor.', 'euro-maticc'); ?></p>
        </div>
    </div>
</section>

<section class="section">
    <div class="container split">
        <div>
            <h2 class="section-title"><?php esc_html_e('A Service Experience Built Around Confidence', 'euro-maticc'); ?></h2>
            <p class="section-copy"><?php esc_html_e('Owning a European vehicle should feel rewarding, not stressful. At Euro Maticc, we combine technical expertise with a customer-first experience that makes every service visit transparent, comfortable, and dependable.', 'euro-maticc'); ?></p>
        </div>
        <div class="feature-panel">
            <h3><?php esc_html_e('Core Promise', 'euro-maticc'); ?></h3>
            <p class="section-copy"><?php esc_html_e('Trusted diagnostics, premium care, honest communication, and long-term vehicle health guidance.', 'euro-maticc'); ?></p>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <h2 class="section-title"><?php esc_html_e('Specialized Services for European Vehicles', 'euro-maticc'); ?></h2>
        <div class="grid-3">
            <?php
            $services = [
                __('Engine Performance and Repairs', 'euro-maticc'),
                __('Periodic Maintenance', 'euro-maticc'),
                __('Transmission and Drivetrain', 'euro-maticc'),
                __('Steering and Suspension', 'euro-maticc'),
                __('Electrical and A/C', 'euro-maticc'),
            ];
            foreach ($services as $service) :
                ?>
                <article class="card">
                    <h3><?php echo esc_html($service); ?></h3>
                    <p><?php esc_html_e('Specialist attention with OEM-aware procedures and modern diagnostic tools.', 'euro-maticc'); ?></p>
                    <a class="btn btn-ghost" href="<?php echo esc_url(home_url('/services')); ?>"><?php esc_html_e('Read More', 'euro-maticc'); ?></a>
                </article>
                <?php
            endforeach;
            ?>
        </div>
    </div>
</section>

<section class="section">
    <div class="container split">
        <div class="feature-panel">
            <h2 class="section-title"><?php esc_html_e('Luxury Convenience with Pick and Drop Service', 'euro-maticc'); ?></h2>
            <p class="section-copy"><?php esc_html_e('Your time matters. Schedule your appointment and our team handles the logistics while your vehicle receives expert attention.', 'euro-maticc'); ?></p>
            <p><a class="btn btn-primary" href="<?php echo esc_url(home_url('/pick-and-drop')); ?>"><?php esc_html_e('Schedule Pick and Drop', 'euro-maticc'); ?></a></p>
        </div>
        <div>
            <h3><?php esc_html_e('Why European Vehicle Owners Choose Euro Maticc', 'euro-maticc'); ?></h3>
            <div class="grid-3">
                <?php
                $benefits = [
                    __('Specialized expertise in European vehicles', 'euro-maticc'),
                    __('Premium customer care and transparent communication', 'euro-maticc'),
                    __('Advanced diagnostics and repair attention', 'euro-maticc'),
                    __('Convenient booking and Pick and Drop support', 'euro-maticc'),
                    __('Long-term vehicle health focus', 'euro-maticc'),
                ];
                foreach ($benefits as $benefit) :
                    echo '<div class="card"><p>' . esc_html($benefit) . '</p></div>';
                endforeach;
                ?>
            </div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <h2 class="section-title"><?php esc_html_e('Trending Accessories for Premium Vehicle Owners', 'euro-maticc'); ?></h2>
        <p class="section-copy"><?php esc_html_e('Use WooCommerce featured products here (Interior accessories, performance add-ons, car care essentials, travel accessories).', 'euro-maticc'); ?></p>
        <p><a class="btn btn-ghost" href="<?php echo esc_url(home_url('/shop')); ?>"><?php esc_html_e('Shop All Accessories', 'euro-maticc'); ?></a></p>
    </div>
</section>

<section class="section">
    <div class="container">
        <h2 class="section-title"><?php esc_html_e('Explore Our Vehicle Collection', 'euro-maticc'); ?></h2>
        <?php
        $vehicles = new WP_Query([
            'post_type' => 'vehicle',
            'posts_per_page' => 3,
        ]);
        if ($vehicles->have_posts()) :
            ?>
            <div class="grid-3">
                <?php
                while ($vehicles->have_posts()) :
                    $vehicles->the_post();
                    ?>
                    <article class="card">
                        <h3><?php the_title(); ?></h3>
                        <p><?php echo esc_html(get_the_excerpt() ?: __('Premium European model curated by Euro Maticc.', 'euro-maticc')); ?></p>
                        <a class="btn btn-ghost" href="<?php the_permalink(); ?>"><?php esc_html_e('View Details', 'euro-maticc'); ?></a>
                    </article>
                    <?php
                endwhile;
                wp_reset_postdata();
                ?>
            </div>
            <?php
        else :
            ?>
            <div class="card">
                <p><?php esc_html_e('Vehicle cards will appear here once you add entries to Vehicle Catalog in WordPress admin.', 'euro-maticc'); ?></p>
            </div>
            <?php
        endif;
        ?>
        <p><a class="btn btn-ghost" href="<?php echo esc_url(home_url('/catalog')); ?>"><?php esc_html_e('View Vehicle Catalog', 'euro-maticc'); ?></a></p>
    </div>
</section>

<section class="section">
    <div class="container">
        <h2 class="section-title"><?php esc_html_e('What Our Clients Say', 'euro-maticc'); ?></h2>
        <div class="grid-3">
            <blockquote class="card"><p><?php esc_html_e('Outstanding diagnostics and communication. My BMW drives better than ever.', 'euro-maticc'); ?></p><cite>— Client A</cite></blockquote>
            <blockquote class="card"><p><?php esc_html_e('Pick and Drop made servicing effortless with a truly premium experience.', 'euro-maticc'); ?></p><cite>— Client B</cite></blockquote>
            <blockquote class="card"><p><?php esc_html_e('Professional team with clear recommendations and no hidden surprises.', 'euro-maticc'); ?></p><cite>— Client C</cite></blockquote>
        </div>
    </div>
</section>

<section class="section">
    <div class="container cta-banner">
        <h2 class="section-title"><?php esc_html_e('Book Your Next Service with Confidence', 'euro-maticc'); ?></h2>
        <p class="section-copy"><?php esc_html_e('Whether you need routine maintenance, diagnostics, or expert repairs, Euro Maticc is ready to keep your vehicle performing at its best.', 'euro-maticc'); ?></p>
        <p><a class="btn btn-primary" href="<?php echo esc_url(home_url('/book-a-service')); ?>"><?php esc_html_e('Book Now', 'euro-maticc'); ?></a></p>
    </div>
</section>
<?php
get_footer();
