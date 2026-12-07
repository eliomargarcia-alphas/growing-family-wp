<?php
/**
 * Template Name: La edad extraordinaria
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
    <!-- Lo que está pasando en su cabeza ahora mismo Section -->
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
    <!-- A los 4 Section -->
    <section class="section-focus white-bg gradient-light-bg">
        <div class="container grid-2-40-60">
            <div class="focus-image-wrapper reveal-item reveal-visible">
                <?php gwf_pt_img( 's2_imagen_1', array( 'class' => 'border-radius-16 transition-smooth', 'loading' => 'lazy', 'decoding' => 'async' ) ); ?>
            </div>
            <div class="focus-content reveal-item reveal-visible">
                <h2 class="section-title"><?php gwf_pt( 's2_titulo_1' ); ?></h2>
                <p class="section-desc"><?php gwf_pt( 's2_texto_1' ); ?></p>
                <p class="section-desc"><?php gwf_pt( 's2_texto_2' ); ?></p>
            </div>
        </div>
    </section>
    <!-- A los 5 Section -->
    <section class="overflow-hidden bg-surface ">
        <div class="decorative-ement-1"></div>
        <div class="decorative-ement-2"></div>
        <div class="container grid-2-40-60">
            <div class="focus-image-wrapper reveal-item reveal-visible">
                <?php gwf_pt_img( 's3_imagen_1', array( 'class' => 'border-radius-16 transition-smooth', 'loading' => 'lazy', 'decoding' => 'async' ) ); ?>
            </div>
            <div class="focus-content reveal-item reveal-visible">
                <h2 class="section-title"><?php gwf_pt( 's3_titulo_1' ); ?></h2>
                <p class="section-desc"><?php gwf_pt( 's3_texto_1' ); ?></p>
                <p class="section-desc"><?php gwf_pt( 's3_texto_2' ); ?></p>
            </div>
        </div>
    </section>
    <!-- A los 6 Section -->
    <section class="section-focus white-bg gradient-light-bg">
        <div class="container grid-2-40-60">
            <div class="focus-image-wrapper reveal-item reveal-visible">
                <?php gwf_pt_img( 's4_imagen_1', array( 'class' => 'border-radius-16 transition-smooth', 'loading' => 'lazy', 'decoding' => 'async' ) ); ?>
            </div>
            <div class="focus-content reveal-item reveal-visible">
                <h2 class="section-title"><?php gwf_pt( 's4_titulo_1' ); ?></h2>
                <p class="section-desc"><?php gwf_pt( 's4_texto_1' ); ?></p>
                <p class="section-desc"><?php gwf_pt( 's4_texto_2' ); ?></p>
            </div>
        </div>
    </section>
    <!-- La ventana que no vuelve Section -->
    <section class="section-benefits">
        <div class="container">
            <div class="section-header reveal-item reveal-visible text-center">
                <h2 class="section-title mb-5"><?php gwf_pt( 's5_titulo_1' ); ?></h2>
            </div>

            <div class="grid-2 gap-xl">
                <div class="benefit-card reveal-item reveal-visible">
                    <div class="card-header-icon">
                        <div class="benefit-icon-box">
                            <svg width="44" height="44" viewBox="0 0 44 44" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M11.4473 11.7437L15.4269 15.8" stroke="#0049DB" stroke-width="2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path>
                                    <path d="M15.0898 9.73511L18.125 12.8542" stroke="#0049DB" stroke-width="2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path>
                                    <path d="M22.3281 11.3367L29.2811 18.2678C29.2811 18.2678 27.2285 20.3056 26.3854 22.2117C25.7109 24.2911 27.2285 26.5438 27.2285 26.5438" stroke="#0049DB" stroke-width="2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path>
                                    <path d="M22.0014 33.6487L24.3621 34.2552L26.9266 34.8083L28.7727 32.9621M11.5469 23.0785L8.17445 19.7861C7.49997 19.0929 7.44568 17.7187 8.12016 17.0256C8.79465 16.1592 10.3665 16.1471 11.041 17.0135L9.3548 15.2807C8.68031 14.4143 8.72475 13.2977 9.52342 12.5082C10.2363 11.7444 11.3782 11.6418 12.2214 12.5082L10.3665 10.6021C9.69204 9.73566 9.83537 8.59165 10.5351 7.82955C11.1432 7.16735 12.39 6.96313 13.0645 7.65626L15.0879 9.73566C14.4134 9.04253 14.7009 7.7776 15.3754 7.08448C16.0499 6.39137 17.28 6.27 17.9545 6.96313L18.6298 7.63852L20.1576 9.21581M21.7584 10.8078L25.0365 14.0677C23.3503 11.2952 26.2169 9.21581 26.2169 9.21581L33.1303 16.3204L34.8165 26.5441L32.7931 28.6235M30.9264 30.5005L30.3111 31.1159" stroke="#0049DB" stroke-width="2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path>
                                    <path d="M27.7352 38.4999L26.8921 37.6335C26.049 36.7671 26.049 35.5541 26.8921 34.861L28.7735 32.9614M38.0039 27.7305L37.1779 27.0632C36.1578 26.192 35.4625 25.9409 34.6194 26.8074L32.7734 28.6535" stroke="#0049DB" stroke-width="2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path>
                                    <path d="M10.0742 35.6576C9.68907 36.0534 9.68907 36.6951 10.0742 37.0909C10.4594 37.4867 11.0839 37.4867 11.469 37.0909L10.7716 36.3743L10.0742 35.6576ZM5.30497 30.7564C4.91981 31.1523 4.91981 31.794 5.30497 32.1898C5.69013 32.5856 6.31459 32.5856 6.69975 32.1898L6.00236 31.4731L5.30497 30.7564ZM9.42408 30.8235L8.72669 31.5402L10.7064 33.5746L11.4038 32.8579L12.1012 32.1412L10.1215 30.1068L9.42408 30.8235ZM11.4038 35.7246L10.7064 35.0079L10.0742 35.6576L10.7716 36.3743L11.469 37.0909L12.1012 36.4413L11.4038 35.7246ZM6.00236 31.4731L6.69975 32.1898L7.3319 31.5402L6.63451 30.8235L5.93712 30.1068L5.30497 30.7564L6.00236 31.4731ZM11.4038 32.8579L10.7064 33.5746C11.0915 33.9704 11.0915 34.6121 10.7064 35.0079L11.4038 35.7246L12.1012 36.4413C13.2566 35.2539 13.2566 33.3287 12.1012 32.1412L11.4038 32.8579ZM9.42408 30.8235L10.1215 30.1068C8.966 28.9194 7.0926 28.9194 5.93712 30.1068L6.63451 30.8235L7.3319 31.5402C7.71706 31.1444 8.34153 31.1444 8.72669 31.5402L9.42408 30.8235Z" fill="#0049DB"></path>
                                    <path d="M21.834 28.7968C21.1596 28.1037 19.642 28.4502 18.7989 29.1434L22.9341 25.1031C23.44 24.5833 23.4778 23.9143 22.9719 23.3945C22.6574 23.0712 21.9098 22.8938 21.4226 23.3945L20.2134 24.4818L22.6318 22.3072C23.1377 21.7873 23.2033 21.0305 22.6318 20.4432C22.0272 19.8219 21.116 20.1324 20.818 20.4432L18.7019 22.6178L19.9792 21.3052C20.4851 20.7853 20.4362 19.785 20.1 19.4395C19.7639 19.094 18.8278 18.8899 18.293 19.4395L16.0379 21.8655L16.8574 20.9838C17.3633 20.464 17.1904 19.8218 16.7754 19.3752C16.3605 18.9286 15.3766 19.2006 15.0892 19.4395L8.85026 25.851C8.3444 26.7174 8.17578 29.6632 8.17578 29.6632L12.7285 34.3419L17.4499 33.6487C17.9558 33.4754 18.3996 33.4909 19.0042 32.8696L21.834 30.2095C22.5085 29.5164 22.1713 29.1434 21.834 28.7968Z" stroke="#0049DB" stroke-width="2" stroke-miterlimit="10" stroke-linejoin="round"></path>
                            </svg>
                        </div>
                        <h3 class="benefit-card-title"><?php gwf_pt( 's5_sub_1' ); ?></h3>
                    </div>
                    <p class="benefit-card-text"><?php gwf_pt( 's5_texto_1' ); ?></p>
                </div>
                <div class="benefit-card reveal-item reveal-visible">
                    <div class="card-header-icon">
                        <div class="benefit-icon-box">
                            <svg width="44" height="44" viewBox="0 0 44 44" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M15.8101 38V29.3645C8.59178 27.3333 6.93067 19.9487 8.59178 15.0256C10.5297 9.28205 15.2359 6 21.0494 6C27.6892 6 30.7973 10.7673 32 13.3724M27.5877 38V31.955H32.135C32.4112 31.955 32.635 31.7312 32.635 31.455V25.0464H35.3047C35.6464 25.0464 35.8874 24.7112 35.7787 24.3873L34.3175 20.036L33.8969 18.7834M33.1346 16.5134L32.8848 15.7695" stroke="#0049DB" stroke-width="2" stroke-linecap="round"></path>
                                    <path d="M22.6755 17.2997C19.0755 17.096 18.5517 21.9998 22.6755 21.9998C29.5992 21.9998 29.9992 13.2 23.9992 13.2C21.9992 9.2 15.5992 11.1998 16.3992 15.2002C16.3992 15.2002 13.1992 15.2018 13.1992 18.8002C13.1992 22.3986 16.3992 22.3983 16.3992 22.3983C16.7992 26 20.3992 26 20.3992 26V28.8" stroke="#0049DB" stroke-width="2" stroke-linecap="round"></path>
                            </svg>
                        </div>
                        <h3 class="benefit-card-title"><?php gwf_pt( 's5_sub_2' ); ?></h3>
                    </div>
                    <p class="benefit-card-text"><?php gwf_pt( 's5_texto_2' ); ?></p>
                </div>
            </div>
        </div>
    </section>
    <!-- Por eso, ahora Section -->
    <section class="white-bg pt-0">
        <div class="container">
            <div class="section-header reveal-item reveal-visible text-center">
                <h2 class="section-title w-800-m-auto"><?php gwf_pt( 's6_titulo_1' ); ?></h2>
                <p class="section-desc"><?php gwf_pt( 's6_texto_1' ); ?></p>
                <p class="section-desc"><?php gwf_pt( 's6_texto_2' ); ?></p>
            </div>
        </div>
    </section>
    
    <!-- CTA Section -->
    <section id="suscripcion" class="section-cta laedad-bg-img py-md-5">
        <div class="cta-bg-mobile"></div>
        <div class="container cta-container py-md-5">
            <div class="cta-content reveal-item mx-wd-65">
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
                    <span class="section-desc w-100"><?php gwf_pt( 's8_texto_2' ); ?></span>
                </div>
            </div>
        </div>
    </section>
	


</main><!-- #site-content -->

<?php get_footer(); ?>
