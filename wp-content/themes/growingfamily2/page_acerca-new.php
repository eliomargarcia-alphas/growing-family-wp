<?php
/**
 * Template Name: Acerca V 2.0
 *
 * @package WordPress
 * @subpackage Twenty_Twenty
 * @since Twenty Twenty 1.0
 */

get_header();
?>

<main id="site-content grey">
    <!-- Hero Section -->
    <section class="overflow-hidden bg-surface pt-0">
        <div class="decorative-ement-1"></div>
        <div class="decorative-ement-2"></div>
        <div class="container">
            <!-- Migas Section -->
            <div class="col-xl-12 migas mt-3 pb-5">
                <p class="font-size-12 color-barium mb-0">
                    <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="color-barium text-decoration-none">Inicio
                    </a> > <span class="color-iron"><?php the_title(); ?></span>
                </p>
            </div>
            <div class="section-header reveal-item reveal-visible text-center">
                <h1 class="hero-title w-800-m-auto"><?php gwf_pt( 's1_titulo_1' ); ?></h1>
                <p class="section-subtitle"><?php gwf_pt( 's1_texto_1' ); ?></p>
                <div class="text-center">
                  <picture>
                    <source media="(min-width: 768px)" srcset="https://growing.family/wp-content/uploads/2026/09/imagen-elcambio-2-opt.webp" width="1024" height="502">
                    <?php gwf_pt_img( 's1_imagen_1', array( 'class' => 'transition-smooth img-fluid d-inline', 'fetchpriority' => 'high' ) ); ?>
                  </picture>
                </div>
                <p class="section-subtitle mt-4"><?php gwf_pt( 's1_texto_2' ); ?></p>
                <p class="section-subtitle"><?php gwf_pt( 's1_texto_3' ); ?></p>
            </div>
        </div>
    </section>
    <!-- En lo que creemos Section -->
    <section class="section-benefits">
        <div class="container">
            <div class="section-header reveal-item reveal-visible text-center">
                <h2 class="section-title mb-5"><?php gwf_pt( 's2_titulo_1' ); ?></h2>
            </div>

            <div class="grid-2 gap-xl">
                <div class="benefit-card reveal-item reveal-visible">
                    <div class="card-header-icon">
                        <div class="benefit-icon-box">
                            <?php gwf_pt_img( 's2_imagen_1', array( 'loading' => 'lazy', 'decoding' => 'async' ) ); ?>
                        </div>
                        <h3 class="section-desc"><?php gwf_pt( 's2_sub_1' ); ?></h3>
                    </div>
                    <p class="section-desc"><?php gwf_pt( 's2_texto_1' ); ?></p>
                </div>
                <div class="benefit-card reveal-item reveal-visible">
                    <div class="card-header-icon">
                        <div class="benefit-icon-box">
                            <?php gwf_pt_img( 's2_imagen_2', array( 'loading' => 'lazy', 'decoding' => 'async' ) ); ?>
                            
                        </div>
                        <h3 class="section-desc"><?php gwf_pt( 's2_sub_2' ); ?></h3>
                    </div>
                    <p class="section-desc"><?php gwf_pt( 's2_texto_2' ); ?></p>
                </div>
            </div>
        </div>
    </section>
    <!-- Qué es y qué no es Section -->
    <section class="section-benefits gradient-light-bg">
        <div class="container">
            <div class="section-header reveal-item reveal-visible text-center">
                <h2 class="section-title mb-5"><?php gwf_pt( 's3_titulo_1' ); ?></h2>
            </div>

            <div class="grid-2 gap-xl">
                <div class="benefit-card reveal-item reveal-visible b-green">
                    <h3 class="section-desc"><?php gwf_pt( 's3_sub_1' ); ?></h3>
                    <ul class="checklist ps-0">
                        <li class="check-item">
                            <span class="check-icon">✓</span>
                            <span><?php gwf_pt( 's3_texto_1' ); ?></span>
                        </li>
                        <li class="check-item">
                            <span class="check-icon">✓</span>
                            <span><?php gwf_pt( 's3_texto_2' ); ?></span>
                        </li>
                        <li class="check-item">
                            <span class="check-icon">✓</span>
                            <span><?php gwf_pt( 's3_texto_3' ); ?></span>
                        </li>
                        <li class="check-item">
                            <span class="check-icon">✓</span>
                            <span><?php gwf_pt( 's3_texto_4' ); ?></span>
                        </li>
                    </ul>
                </div>
                <div class="benefit-card reveal-item reveal-visible b-error"> 
                    <h3 class="section-desc"><?php gwf_pt( 's3_sub_2' ); ?></h3>
                    <ul class="checklist ps-0">
                        <li class="check-item">
                            <span class="check-icon not">x</span>
                            <span><?php gwf_pt( 's3_texto_5' ); ?></span>
                        </li>
                        <li class="check-item">
                            <span class="check-icon not">x</span>
                            <span><?php gwf_pt( 's3_texto_6' ); ?></span>
                        </li>
                        <li class="check-item">
                            <span class="check-icon not">x</span>
                            <span><?php gwf_pt( 's3_texto_7' ); ?></span>
                        </li>
                        <li class="check-item">
                            <span class="check-icon not">x</span>
                            <span><?php gwf_pt( 's3_texto_8' ); ?></span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </section>
    <!-- Cómo lo construimos Section -->
    <section class="section-focus white-bg">
        <div class="container grid-2-60-40">
            <div class="focus-content reveal-item reveal-visible order-2 order-md-1">
                <h2 class="section-title"><?php gwf_pt( 's4_titulo_1' ); ?></h2>
                <p class="section-desc"><?php gwf_pt( 's4_texto_1' ); ?></p>
                <p class="section-desc"><?php gwf_pt( 's4_texto_2' ); ?></p>
            </div>
            <div class="focus-image-wrapper reveal-item reveal-visible order-1 order-md-2">
                <?php gwf_pt_img( 's4_imagen_1', array( 'class' => 'border-radius-16 transition-smooth', 'loading' => 'lazy', 'decoding' => 'async' ) ); ?>
            </div>
        </div>
    </section>
    <!-- Quiénes caminamos contigo Section -->
    <section class="overflow-hidden bg-surface ">
        <div class="decorative-ement-1"></div>
        <div class="decorative-ement-2"></div>
        <div class="container">
            <div class="section-header reveal-item reveal-visible text-center">
                <h2 class="section-title w-800-m-auto"><?php gwf_pt( 's5_titulo_1' ); ?></h2>
                <p class="section-desc"><?php gwf_pt( 's5_texto_1' ); ?></p>
                <p class="section-desc"><?php gwf_pt( 's5_texto_2' ); ?></p>
            </div>
        </div>
    </section>
    <!-- Nuestro enfoque Section -->
    <section class="section-focus white-bg">
        <div class="container grid-2">
            <div class="focus-image-wrapper reveal-item reveal-visible">
                <?php gwf_pt_img( 's6_imagen_1', array( 'class' => 'border-radius-16 transition-smooth', 'loading' => 'lazy', 'decoding' => 'async' ) ); ?>
            </div>
            <div class="focus-content reveal-item reveal-visible">
                <h2 class="section-title"><?php gwf_pt( 's6_titulo_1' ); ?></h2>
                <p class="section-desc"><?php gwf_pt( 's6_texto_1' ); ?></p>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section id="suscripcion" class="section-cta acerca-de-bg-img py-md-5">
        <div class="cta-bg-mobile"></div>
        <div class="container cta-container py-md-5 ">
            <div class="cta-content reveal-item mx-wd-60">
                <h2 class="cta-title"><?php gwf_pt( 's7_titulo_1' ); ?></h2>
                <p class="cta-desc"><?php gwf_pt( 's7_texto_1' ); ?></p>
                <div class="cta-actions">
                     <a href="<?php gwf_pt_url( 's7_boton_1_url' ); ?>" class="btn btn-accent-light"><?php gwf_pt( 's7_boton_1' ); ?></a>
                </div>
            </div>
        </div>
    </section>

    <!-- Enlaces Section -->
    <section class="trust-bar">
        <div class="container">
            <div class="trust-container">
                <div class="trust-item-2 text-center">
                    <span class="section-desc w-100"><?php gwf_pt( 's8_texto_1' ); ?></span>
                </div>
                <div class="trust-item-2 text-center">
                    <span class="section-desc w-100"><a href="<?php gwf_pt_url( 's8_boton_1_url' ); ?>" class="text-white" style="text-decoration: underline;"><?php gwf_pt( 's8_boton_1' ); ?></a></span>
                </div>
            </div>
        </div>
    </section>
    


</main><!-- #site-content -->

<?php get_footer(); ?>
