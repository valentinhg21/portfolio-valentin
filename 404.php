<?php get_header(); ?>
    <section class="error-page">
        <div class="container">
            <div class="content">
                <h1>ERROR 404</h1>
                <p>
                    La página que buscás no existe o fue movida. Volvé al inicio para seguir navegando el sitio.
                </p>
                <div class="button__container justify-center w-100 mt-sm-4 mt-2">
                    <a class="btn white-transparent" href="<?php echo get_home_url();?>" title="Volver al inicio" aria-label="Volver al incio">
                        Volver al inicio
                    </a>
                </div>
            </div>
        </div>
    </section>
<?php get_footer(); ?>