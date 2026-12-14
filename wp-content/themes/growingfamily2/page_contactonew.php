<?php
/**
 * Template Name: Contacto Nueva
 *
 * @package WordPress
 * @subpackage Twenty_Twenty
 * @since Twenty Twenty 1.0
 */

get_header();
?>

<main id="site-content grey">
    <!-- Migas Section -->
    <div class="container">
        <div class="col-xl-12 migas mt-3">
            <p class="font-size-12 color-barium mb-0">
                <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="color-barium text-decoration-none">Inicio
                </a> > <span class="color-iron"><?php the_title(); ?></span>
            </p>
        </div>
    </div>
    <!-- La diferencia Section -->
    <section class="section-focus white-bg">
        <div class="container">
            <div class="focus-content reveal-item reveal-visible text-center">
                <h2 class="hero-title"><?php gwf_pt( 's1_titulo_1' ); ?></h2>
                <p class="section-subtitle"><?php gwf_pt( 's1_texto_1' ); ?></p>
                <div class="focus-image-wrapper reveal-item reveal-visible">
                    <?php gwf_pt_img( 's1_imagen_1', array( 'class' => 'border-radius-16 transition-smooth', 'fetchpriority' => 'high' ) ); ?>
                </div>
            </div>
        </div>
    </section>
    <!-- FAQs Section -->
    <section class="section-faq gradient-light-bg">
        <div class="container">
            <h2 class="section-title text-center reveal-item"><?php gwf_pt( 's2_titulo_1' ); ?></h2>
            <p class="section-desc text-center reveal-item"><?php gwf_pt( 's2_texto_1' ); ?></p>

            <h2 class="section-title text-center reveal-item font-size-24 mt-5"><?php gwf_pt( 's2_titulo_2' ); ?></h2>
            <div class="faq-list reveal-item">
                    <?php gwf_pt_accordion( 's2_lista_1' ); ?>
                </div><p class="section-desc text-center mt-5 reveal-item"><?php gwf_pt( 's2_texto_2' ); ?></p>

            <h2 class="section-title text-center reveal-item font-size-24 mt-5"><?php gwf_pt( 's2_titulo_3' ); ?></h2>
            <div class="faq-list reveal-item">
                    <?php gwf_pt_accordion( 's2_lista_2' ); ?>
                </div><h2 class="section-title text-center reveal-item font-size-24 mt-5"><?php gwf_pt( 's2_titulo_4' ); ?></h2>
            <div class="faq-list reveal-item">
                    <?php gwf_pt_accordion( 's2_lista_3' ); ?>
                </div><p class="section-desc text-center mt-5 reveal-item"><?php gwf_pt( 's2_texto_3' ); ?></p>

            <h2 class="section-title text-center reveal-item font-size-24 mt-5"><?php gwf_pt( 's2_titulo_5' ); ?></h2>
            <div class="faq-list reveal-item">
                    <?php gwf_pt_accordion( 's2_lista_4' ); ?>
                </div><p class="section-desc text-center mt-5 reveal-item"><?php gwf_pt( 's2_texto_4' ); ?></p>
        </div>
    </section>
    <!-- Form Section -->
    <section class="section-focus white-bg" id="formulario">
        <div class="container">
            <div class="focus-content reveal-item reveal-visible text-center">
                <h2 class="hero-title"><?php gwf_pt( 's3_titulo_1' ); ?></h2>
                <p class="section-subtitle"><?php gwf_pt( 's3_texto_1' ); ?></p>
            </div>
            <div class="grid-2">
                <div class="focus-content reveal-item reveal-visible">
                    <?php echo do_shortcode('[contact-form-7 id="04dee6b" title="Formulario de Contacto nuevo"]') ?>
                </div>
                <div class="focus-content reveal-item reveal-visible">
                    <div class="benefit-icon-box">
                       <?php gwf_pt_img( 's3_imagen_1', array( 'loading' => 'lazy', 'decoding' => 'async' ) ); ?>
                    </div>
                    <p class="section-subtitle"><?php gwf_pt( 's3_texto_2' ); ?></p>
                    <p class="section-subtitle"><?php gwf_pt( 's3_texto_3' ); ?></p>
                    <p class="section-subtitle"><?php gwf_pt( 's3_texto_4' ); ?></p>
                </div>
            </div>
        </div>
    </section>

	


</main><!-- #site-content -->

<?php get_footer(); ?>
