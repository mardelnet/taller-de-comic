<?php 
if (!function_exists('get_field')) {return;} 
$portada = get_field("image_de_portada", "options");
?>

<?php
$args = [
    'post_type'      => 'post',
    'posts_per_page' => -1,
];

$query = new WP_Query($args);
?>

<?php get_header(); ?>

<main id="index">
    <header style="background-image: url(<?php echo $portada; ?>);">
        <div class="overlay"></div>
        <div class="header-overlay"></div>
        <a href="/" target="_self">
            <h1><?php echo get_field("titulo_del_sitio_web", "options"); ?></h1>
            <h2><?php echo get_field("subtitulo_del_sitio_web", "options"); ?></h2>
        </a>
    </header>
    <div class="container">
        <div class="last last-home">
            modalidades de trabajo:
        </div>
        <div class="items-container">
            <?php if ($query->have_posts()) : ?>
                <?php while ($query->have_posts()) : $query->the_post(); ?>
                    <a href="<?php the_permalink(); ?>" target="_self">
                        <div class="item">
                            <div class="item-img">
                                <img src="<?php echo get_field('galeria')[0]['sizes']['medium'] ?? $portada; ?>" />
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
</main>

<?php get_footer(); ?>