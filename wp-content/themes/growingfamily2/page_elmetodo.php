<?php
/**
 * Template Name: El Metodo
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
                </a> > <a href="<?php echo esc_url( home_url( '/acerca-de/' ) ); ?>" class="color-barium text-decoration-none">Acerca de</a> > <span class="color-iron"><?php the_title(); ?></span>
            </p>
        </div>
    </div>
    <!-- La diferencia Section -->
    <section class="section-focus white-bg">
        <div class="container grid-2-60-40-2">
            <h1 class="hero-title-2 reveal-item reveal-visible"><?php gwf_pt( 's1_titulo_1' ); ?></h1>
            <div class="focus-image-wrapper-2 reveal-item reveal-visible">
                <?php gwf_pt_img( 's1_imagen_1', array( 'class' => 'border-radius-16 transition-smooth', 'fetchpriority' => 'high' ) ); ?>
            </div>
            <div class="focus-text-body-2 reveal-item reveal-visible">
                <p class="section-subtitle"><?php gwf_pt( 's1_texto_1' ); ?></p>
                <p class="section-desc"><?php gwf_pt( 's1_texto_2' ); ?></p>
            </div>
        </div>
    </section>
    <!-- El aprendizaje en espiral Section -->
    <section class="section-benefits">
        <div class="container">
            <div class="section-header reveal-item reveal-visible text-center">
                <h2 class="section-title mb-5"><?php gwf_pt( 's2_titulo_1' ); ?></h2>
            </div>

            <div class="grid-3">
                <div class="benefit-card reveal-item reveal-visible">
                    <div class="card-header-icon">
                        <div class="benefit-icon-box">
                            <?php gwf_pt_img( 's2_imagen_1', array( 'loading' => 'lazy', 'decoding' => 'async' ) ); ?>
                        </div>
                        <h3 class="benefit-card-title"><?php gwf_pt( 's2_sub_1' ); ?></h3>
                    </div>
                    <p class="benefit-card-text"><?php gwf_pt( 's2_texto_1' ); ?></p>
                </div>
                <div class="benefit-card reveal-item reveal-visible gradient-light-bg">
                    <div class="card-header-icon">
                        <div class="benefit-icon-box">
                            <?php gwf_pt_img( 's2_imagen_2', array( 'loading' => 'lazy', 'decoding' => 'async' ) ); ?>
                        </div>
                        <h3 class="benefit-card-title"><?php gwf_pt( 's2_sub_2' ); ?></h3>
                    </div>
                    <p class="benefit-card-text"><?php gwf_pt( 's2_texto_2' ); ?></p>
                </div>
                <div class="benefit-card reveal-item reveal-visible">
                    <div class="card-header-icon">
                        <div class="benefit-icon-box">
                            <?php gwf_pt_img( 's2_imagen_3', array( 'loading' => 'lazy', 'decoding' => 'async' ) ); ?>
                        </div>
                        <h3 class="benefit-card-title"><?php gwf_pt( 's2_sub_3' ); ?></h3>
                    </div>
                    <p class="benefit-card-text"><?php gwf_pt( 's2_texto_3' ); ?></p>
                </div>
            </div>
        </div>
    </section>
    <!-- Se aprende mirándose en alguien igual Section -->
    <section class="section-focus white-bg gradient-light-bg">
        <div class="container grid-2">
            <div class="focus-image-wrapper reveal-item reveal-visible">
                <?php gwf_pt_img( 's3_imagen_1', array( 'class' => ' transition-smooth', 'loading' => 'lazy', 'decoding' => 'async' ) ); ?>
            </div>
            <div class="focus-content reveal-item reveal-visible">
                <h2 class="section-title"><?php gwf_pt( 's3_titulo_1' ); ?></h2>
                <p class="section-desc"><?php gwf_pt( 's3_texto_1' ); ?></p>
                <p class="section-desc"><?php gwf_pt( 's3_texto_2' ); ?></p>
            </div>
        </div>
    </section>
    <!-- Aquí no hay respuestas correctas Section -->
    <section class="overflow-hidden bg-surface ">
        <div class="decorative-ement-1"></div>
        <div class="decorative-ement-2"></div>
        <div class="container">
            <div class="section-header reveal-item reveal-visible text-center">
                <h2 class="section-title w-800-m-auto"><?php gwf_pt( 's4_titulo_1' ); ?></h2>
                <p class="section-desc"><?php gwf_pt( 's4_texto_1' ); ?></p>
            </div>
        </div>
    </section>
    <!-- Cómo está construido: la malla, y por qué diez minutos Section -->
    <section class="section-focus white-bg">
        <div class="container grid-2-60-40">
            <div class="focus-content reveal-item reveal-visible">
                <h2 class="section-title"><?php gwf_pt( 's5_titulo_1' ); ?></h2>
                <p class="section-desc"><?php gwf_pt( 's5_texto_1' ); ?></p>
                <p class="section-desc"><?php gwf_pt( 's5_texto_2' ); ?></p>
            </div>
            <div class="focus-image-wrapper reveal-item reveal-visible">
                <?php gwf_pt_img( 's5_imagen_1', array( 'class' => 'transition-smooth', 'loading' => 'lazy', 'decoding' => 'async' ) ); ?>
            </div>
        </div>
    </section>
    <!-- La forma del viaje de diez meses Section -->
    <section class="section-benefits">
        <div class="container">
            <div class="section-header reveal-item reveal-visible text-center">
                <h2 class="section-title mb-5"><?php gwf_pt( 's6_titulo_1' ); ?></h2>
            </div>

            <div class="grid-3">
                <div class="benefit-card reveal-item reveal-visible">
                    <div class="card-header-icon">
                        <div class="benefit-icon-box">
                            <?php gwf_pt_img( 's6_imagen_1', array( 'loading' => 'lazy', 'decoding' => 'async' ) ); ?>
                        </div>
                        <h3 class="benefit-card-title"><?php gwf_pt( 's6_sub_1' ); ?></h3>
                    </div>
                    <p class="benefit-card-text"><?php gwf_pt( 's6_texto_1' ); ?></p>
                </div>
                <div class="benefit-card reveal-item reveal-visible">
                    <div class="card-header-icon">
                        <div class="benefit-icon-box">
                            <?php gwf_pt_img( 's6_imagen_2', array( 'loading' => 'lazy', 'decoding' => 'async' ) ); ?>
                        </div>
                        <h3 class="benefit-card-title"><?php gwf_pt( 's6_sub_2' ); ?></h3>
                    </div>
                    <p class="benefit-card-text"><?php gwf_pt( 's6_texto_2' ); ?></p>
                </div>
                <div class="benefit-card reveal-item reveal-visible">
                    <div class="card-header-icon">
                        <div class="benefit-icon-box">
                            <?php gwf_pt_img( 's6_imagen_3', array( 'loading' => 'lazy', 'decoding' => 'async' ) ); ?>
                        </div>
                        <h3 class="benefit-card-title"><?php gwf_pt( 's6_sub_3' ); ?></h3>
                    </div>
                    <p class="benefit-card-text"><?php gwf_pt( 's6_texto_3' ); ?></p>
                </div>
            </div>
        </div>
    </section>
    <!-- Ritual Section -->
    <section class="section-benefits bg-titanium night-section">
        <div class="container">
            <div class="section-header reveal-item reveal-visible text-center mb-5 text-white">
                <h2 class="section-title"><?php gwf_pt( 's7_titulo_1' ); ?></h2>
                <h3 class="benefit-card-text"><?php gwf_pt( 's7_sub_1' ); ?></h3>
            </div>

            <div class="grid-3">
                <div class="benefit-card reveal-item reveal-visible p-0">
                    <div class="icard-header-image" style=" border-radius: 16px 16px 0 0; overflow: hidden;">
                        <?php gwf_pt_img( 's7_imagen_1', array( 'loading' => 'lazy', 'decoding' => 'async' ) ); ?>
                    </div>
                    <div class="card-header-icon px-4 pt-4">
                        <div class="benefit-icon-box p-2">
                            <?php gwf_pt_img( 's7_imagen_2', array( 'loading' => 'lazy', 'decoding' => 'async' ) ); ?>
                        </div>
                        <h3 class="benefit-card-title "><?php gwf_pt( 's7_sub_2' ); ?></h3>
                    </div>
                    <p class="benefit-card-text px-4 pb-4"><?php gwf_pt( 's7_texto_1' ); ?></p>
                    <p class="benefit-card-text px-4 py-2 bg-titanium mt-auto mb-0" style=" color: #333e56; border-radius: 0 0 16px 16px;"><?php gwf_pt( 's7_texto_2' ); ?></p>
                </div>
                <div class="benefit-card reveal-item reveal-visible p-0">
                    <div class="icard-header-image" style=" border-radius: 16px 16px 0 0; overflow: hidden;">
                        <?php gwf_pt_img( 's7_imagen_3', array( 'loading' => 'lazy', 'decoding' => 'async' ) ); ?>
                    </div>
                    <div class="card-header-icon px-4 pt-4">
                        <div class="benefit-icon-box p-1">
                            <?php gwf_pt_img( 's7_imagen_4', array( 'loading' => 'lazy', 'decoding' => 'async' ) ); ?>
                        </div>
                        <h3 class="benefit-card-title"><?php gwf_pt( 's7_sub_3' ); ?></h3>
                    </div>
                    <p class="benefit-card-text px-4 pb-4"><?php gwf_pt( 's7_texto_3' ); ?></p>
                    <p class="benefit-card-text px-4 py-2 bg-titanium mt-auto mb-0" style=" color: #333e56; border-radius: 0 0 16px 16px;"><?php gwf_pt( 's7_texto_4' ); ?></p>
                </div>
                <div class="benefit-card reveal-item reveal-visible p-0">
                    <div class="icard-header-image" style=" border-radius: 16px 16px 0 0; overflow: hidden;">
                        <?php gwf_pt_img( 's7_imagen_5', array( 'loading' => 'lazy', 'decoding' => 'async' ) ); ?>
                    </div>
                    <div class="card-header-icon px-4 pt-4">
                        <div class="benefit-icon-box p-2">
                            <?php gwf_pt_img( 's7_imagen_6', array( 'loading' => 'lazy', 'decoding' => 'async' ) ); ?>
                        </div>
                        <h3 class="benefit-card-title"><?php gwf_pt( 's7_sub_4' ); ?></h3>
                    </div>
                    <p class="benefit-card-text px-4 pb-4"><?php gwf_pt( 's7_texto_5' ); ?></p>
                    <p class="benefit-card-text px-4 py-2 bg-titanium mt-auto mb-0" style=" color: #333e56; border-radius: 0 0 16px 16px;"><?php gwf_pt( 's7_texto_6' ); ?></p>
                </div>
            </div>
        </div>
    </section>
    
    <!-- La tecnología, al servicio del método Section -->
    <section class="overflow-hidden bg-surface ">
        <div class="decorative-ement-1"></div>
        <div class="decorative-ement-2"></div>
        <div class="container">
            <div class="section-header reveal-item reveal-visible text-center">
                <h2 class="section-title w-800-m-auto"><?php gwf_pt( 's8_titulo_1' ); ?></h2>
            </div>
            <div class="reveal-item reveal-visible text-center mt-5">
                <p class="section-desc"><?php gwf_pt( 's8_texto_1' ); ?></p>
                <p class="section-desc"><?php gwf_pt( 's8_texto_2' ); ?></p>
                <p class="section-desc"><?php gwf_pt( 's8_texto_3' ); ?></p>
            </div>
        </div>
    </section>
    <!-- Adónde lleva todo esto Section -->
    <section class="section-focus white-bg">
        <div class="container">
            <div class="focus-content reveal-item reveal-visible">
                <h2 class="section-title"><?php gwf_pt( 's9_titulo_1' ); ?></h2>
                <p class="section-desc"><?php gwf_pt( 's9_texto_1' ); ?></p>
                <h3 class="font-size-24 mt-5 mb-4"><?php gwf_pt( 's9_sub_1' ); ?></h3>
                <div class="grid-2">
                    <div class="benefit-card reveal-item reveal-visible">
                        <div class="card-header-icon">
                            <div class="benefit-icon-box">
                                <?php gwf_pt_img( 's9_imagen_1', array( 'loading' => 'lazy', 'decoding' => 'async' ) ); ?>
                            </div>
                            <h4 class="benefit-card-title"><?php gwf_pt( 's9_sub_2' ); ?></h4>
                        </div>
                        <p class="benefit-card-text"><?php gwf_pt( 's9_texto_2' ); ?></p>
                    </div>
                    <div class="benefit-card reveal-item reveal-visible">
                        <div class="card-header-icon">
                            <div class="benefit-icon-box">
                                <?php gwf_pt_img( 's9_imagen_2', array( 'loading' => 'lazy', 'decoding' => 'async' ) ); ?>
                            </div>
                            <h4 class="benefit-card-title"><?php gwf_pt( 's9_sub_3' ); ?></h4>
                        </div>
                        <p class="benefit-card-text"><?php gwf_pt( 's9_texto_3' ); ?></p>
                    </div>
                </div>
                <h3 class="font-size-24 mt-5 mb-4"><?php gwf_pt( 's9_sub_4' ); ?></h3>
                <div class="grid-2">
                    <div class="benefit-card reveal-item reveal-visible">
                        <div class="card-header-icon">
                            <div class="benefit-icon-box">
                                <?php gwf_pt_img( 's9_imagen_3', array( 'loading' => 'lazy', 'decoding' => 'async' ) ); ?>
                            </div>
                            <h4 class="benefit-card-title"><?php gwf_pt( 's9_sub_5' ); ?></h4>
                        </div>
                        <p class="benefit-card-text"><?php gwf_pt( 's9_texto_4' ); ?></p>
                    </div>
                    <div class="benefit-card reveal-item reveal-visible">
                        <div class="card-header-icon">
                            <div class="benefit-icon-box">
                                <?php gwf_pt_img( 's9_imagen_4', array( 'loading' => 'lazy', 'decoding' => 'async' ) ); ?>
                            </div>
                            <h4 class="benefit-card-title"><?php gwf_pt( 's9_sub_6' ); ?></h4>
                        </div>
                        <p class="benefit-card-text"><?php gwf_pt( 's9_texto_5' ); ?></p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    

    <!-- Método con alma Section CTA -->
    <section id="suscripcion" class="section-cta elmetodo-bg-img">
            <div class="cta-bg-mobile"></div>
            <div class="container cta-container py-md-5">
                <div class="cta-content reveal-item mx-wd-65">
                    <h2 class="section-title pt-md-5"><?php gwf_pt( 's10_titulo_1' ); ?></h2>
                    <p class="section-desc"><?php gwf_pt( 's10_texto_1' ); ?></p>
                    <p class="section-desc"><?php gwf_pt( 's10_texto_2' ); ?></p>
                    <div class="cta-actions">
                        <a href="<?php gwf_pt_url( 's10_boton_1_url' ); ?>" class="btn btn-accent-light"><?php gwf_pt( 's10_boton_1' ); ?></a>
                    </div>
                </div>
            </div>
    </section>

    <!-- Enlaces Section -->
    <section class="trust-bar">
        <div class="container">
            <div class="trust-container">
                <div class="trust-item-2 text-center">
                    <span class="section-desc w-100"><?php gwf_pt( 's11_texto_1' ); ?></span>
                </div>
                <div class="trust-item-2 text-center">
                    <span class="section-desc w-100"><a href="<?php gwf_pt_url( 's11_boton_1_url' ); ?>" class="text-white" style="text-decoration: underline;"><?php gwf_pt( 's11_boton_1' ); ?></a></span>
                </div>
            </div>
        </div>
    </section>
    


</main><!-- #site-content -->

<?php get_footer(); ?>
