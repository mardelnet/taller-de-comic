<?php if (!function_exists('get_field')) {return;} ?>

<?php
$args = [
    'post_type'      => 'post',
    'posts_per_page' => 4,
    'post__not_in'   => [ get_the_ID() ],
];
$query = new WP_Query($args);
?>

<?php get_header(); ?>

<main id="single">
    <a href="/" class="home-link" target="_self">
        <span>Inicio</span>
        <img src="<?php echo get_template_directory_uri() ;?>/assets/images/icon-home.png" />
    </a>
    <header style="background-image: url(<?php echo get_field('galeria')[0]['sizes']['large']; ?>)">
        <div class="overlay"></div>
        <div class="header-overlay"></div>
        <h1><?php echo esc_html( get_the_title() ); ?></h1>
    </header>
    <div class="container">
        <div class="last">
            <span>Fecha de Publicación:</span>
            <?php echo get_the_date(); ?>
        </div>
        <div class="comic">
            <?php $images = get_field('galeria'); if( $images ): ?>
                <div class="wp-block-gallery">
                    <?php foreach( $images as $image ): ?>
                        <a 
                            href="<?php echo esc_url($image['url']); ?>"
                            data-pswp-width="<?php echo esc_html($image['sizes']['2048x2048-width']); ?>" 
                            data-pswp-height="<?php echo esc_html($image['sizes']['2048x2048-height']); ?>" 
                            data-pswp-caption="<?php echo $image['caption'] ? 'Ilustración de ' . $image['caption'] : ''; ?>"
                            target="_blank"
                        >
                            <img 
                                src="<?php echo esc_url($image['sizes']['thumbnail']); ?>" 
                                alt="<?php echo $image['caption'] ? 'Ilustración de ' . $image['caption'] : ''; ?>"
                            >
                        </a>

                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
            <?php if (get_field("info_adicional")): ?>
                <div class="comic-data">
                    <div class="comic-data-title">Información Adicional:</div>
                    <?php echo get_field("info_adicional"); ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
    <section>
        <div class="container">
            <div class="items-container">
                <?php if ($query->have_posts()) : ?>
                    <?php while ($query->have_posts()) : $query->the_post(); ?>
                        <a href="<?php the_permalink(); ?>" target="_self">
                            <div class="item">
                                <div class="item-img">
                                    <div class="overlay"></div>
                                    <img src="<?php echo get_field('galeria')[0]['sizes']['medium']; ?>" />
                                </div>
                                <div class="item-author">
                                    <?php echo get_the_date(); ?>
                                </div>
                                <div class="item-title">
                                    <?php echo esc_html( get_the_title() ); ?>
                                </div>
                            </div>
                        </a>
                    <?php endwhile; ?>
                <?php endif; ?>
            </div>
            <?php wp_reset_postdata(); ?>
        </div>
    </section>
</main>

<?php get_footer(); ?>