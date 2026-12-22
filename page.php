<?php if (!function_exists('get_field')) {return;} ?>

<?php get_header(); ?>

<main id="single">
    <a href="/" class="home-link" target="_self">
        <span>Inicio</span>
        <img src="<?php echo get_template_directory_uri() ;?>/assets/images/icon-home.png" />
    </a>
    <header style="background-image: url(<?php echo get_field("image_de_portada", "options"); ?>)">
        <div class="overlay"></div>
        <div class="header-overlay"></div>
        <h1><?php echo esc_html( get_the_title() ); ?></h1>
    </header>
    <div class="container">
        <div class="comic">
            <?php while (have_posts()) : ?>
                <?php the_post(); ?>
                <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
                    <div class="entry-content">
                        <?php the_content(); ?>
                        <?php wp_link_pages(); ?>
                    </div>
                </article>
            <?php endwhile; ?>
        </div>
    </div>
</main>


<?php get_footer(); ?>