<?php 
    if (!function_exists('get_field')) {return;} 
    $portada = get_field("image_de_portada", "options");
?>

<?php get_header(); ?>

<main id="single">
    <a href="/" class="home-link" target="_self">
        <span>Inicio</span>
        <img src="<?php echo get_template_directory_uri() ;?>/assets/images/icon-home.png" />
    </a>
    <header style="background-image: url(<?php echo get_field('galeria')[0]['sizes']['medium'] ?? $portada; ?>)">
        <div class="overlay"></div>
        <div class="header-overlay"></div>
        <h1><?php echo esc_html( get_the_title() ); ?></h1>
    </header>
    <div class="container">
        <div class="comic">
            <?php if (get_field("info_adicional")): ?>
                <div class="comic-data">
                    <?php echo get_field("info_adicional"); ?>
                </div>
            <?php endif; ?>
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
        </div>
        <?php echo do_shortcode('[addtoany]'); ?>
    </div>
    <section>
        <div class="container">
            <?php the_post_navigation([
                'prev_text' => '← %title',
                'next_text' => '%title →',
            ]); ?>
        </div>
    </section>
</main>

<?php get_footer(); ?>