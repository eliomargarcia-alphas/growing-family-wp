<?php
/**
 * Template Name: Home V3
 *
 * Los textos e imágenes se editan en la página (campos «Textos de la portada», inc/page-texts/home.php);
 * vacíos, se muestra el texto original.
 *
 * @package WordPress
 * @subpackage Twenty_Twenty
 * @since Twenty Twenty 1.0
 */

get_header();
?>

<main id="site-content">

	    <!-- Hero Section -->
        <section class="hero">
            <div class="hero-bg-mobile"></div>
            <div class="container hero-container">
                <div class="hero-content">
                    <div class="hero-badge reveal-item txt-shadow-0212">
                        <span><?php gwf_pt( 'hero_etiqueta' ); ?></span>
                    </div>
                    <h1 class="hero-title reveal-item txt-shadow-0212"><?php gwf_pt( 'hero_titulo' ); ?></h1>
                    <p class="hero-desc reveal-item txt-shadow-0212">
                        <?php gwf_pt( 'hero_texto' ); ?>
                    </p>
                    <div class="hero-actions reveal-item">
                        <a href="<?php gwf_pt_url( 'hero_boton_url' ); ?>" class="btn btn-accent"><?php gwf_pt( 'hero_boton_texto' ); ?></a>
                    </div>
                </div>
            </div>
        </section>

        <!-- Trust Indicators Bar -->
        <section class="trust-bar">
            <div class="container">
                <h2 class="section-title text-white text-md-center"><?php gwf_pt( 'trust_titulo' ); ?></h2>
                <p class="section-subtitle text-white text-md-center"><?php gwf_pt( 'trust_subtitulo' ); ?></p>
                <div class="trust-container">
                    <?php for ( $gwf_i = 1; $gwf_i <= 5; $gwf_i++ ) : ?>
                    <div class="trust-item">
                        <div class="trust-icon">
                            <?php gwf_pt_img( "trust_{$gwf_i}_icono", array( 'loading' => 'lazy', 'decoding' => 'async' ) ); ?>
                        </div>
                        <span class="trust-text"><?php gwf_pt( "trust_{$gwf_i}_texto" ); ?></span>
                    </div>
                    <?php endfor; ?>
                </div>
            </div>
        </section>

        <!-- Entre pantallas y prisas Section -->
        <section class="overflow-hidden bg-titanium">
            <div class="container">
                <div class="section-header reveal-item reveal-visible">
                    <h2 class="section-title"><?php gwf_pt( 'pantallas_titulo' ); ?></h2>
                    <p class="text-center">
                        <?php gwf_pt_img( 'pantallas_imagen', array( 'class' => 'border-radius-16 b-1-gray box-shadow-sm transition-smooth w-100', 'loading' => 'lazy', 'decoding' => 'async' ) ); ?>
                    </p>
                    <p class="section-desc mt-4"><?php gwf_pt( 'pantallas_texto_1' ); ?></p>
                    <p class="section-desc"><?php gwf_pt( 'pantallas_texto_2' ); ?></p>
                    <p>
                        <span class="focus-quote"><?php gwf_pt( 'pantallas_frase' ); ?></span>
                    </p>
                </div>
            </div>
        </section>

         <!-- Así se siente una pausa en familia con Growing Family Section -->
        <section class="section-how white-bg">
            <div class="container">
                <h2 class="section-title reveal-item"><?php gwf_pt( 'pausa_titulo' ); ?></h2>
                <p class="section-desc"><?php gwf_pt( 'pausa_texto_1' ); ?></p>
                <p class="section-desc"><?php gwf_pt( 'pausa_texto_2' ); ?></p>

                <div class="grid-2-how reveal-item">
                    <!-- Selector de Pasos (Izquierda) -->
                    <div class="how-steps" id="steps-container">
                        <?php
                        // data-step conserva los valores de siempre (el cuarto paso era el 5).
                        foreach ( array( 1 => 1, 2 => 2, 3 => 3, 4 => 5 ) as $gwf_i => $gwf_step ) :
                            ?>
                        <div class="step-item<?php echo 1 === $gwf_i ? ' active' : ''; ?>" data-step="<?php echo (int) $gwf_step; ?>" data-img="<?php gwf_pt_img_url( "paso_{$gwf_i}_imagen" ); ?>">
                            <div class="step-header">
                                <span class="step-num"><?php echo (int) $gwf_i; ?></span>
                                <h3 class="step-title"><?php gwf_pt( "paso_{$gwf_i}_titulo" ); ?></h3>
                                <svg class="step-arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <polyline points="6 9 12 15 18 9"></polyline>
                                </svg>
                            </div>
                            <div class="step-body">
                                <p class="step-desc">
                                    <?php gwf_pt( "paso_{$gwf_i}_texto" ); ?>
                                </p>
                                <div class="step-mobile-card">
                                    <div class="how-card-img-wrapper">
                                        <?php gwf_pt_img( "paso_{$gwf_i}_imagen", array( 'class' => 'how-card-img', 'loading' => 'lazy', 'decoding' => 'async' ) ); ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>

                    </div>

                    <!-- Panel Tarjeta Interactiva (Derecha - Desktop) -->
                    <div class="how-mockup-panel" aria-hidden="true">
                        <div class="how-card" id="how-desktop-card">
                            <div class="how-card-header">
                                <span class="how-card-num" id="how-desktop-num">1</span>
                                <h3 class="how-card-title" id="how-desktop-title"><?php gwf_pt( 'paso_1_titulo' ); ?></h3>
                            </div>
                            <p class="how-card-desc" id="how-desktop-desc">
                                <?php gwf_pt( 'paso_1_texto' ); ?>
                            </p>
                            <div class="how-card-img-wrapper">
                                <?php gwf_pt_img( 'paso_1_imagen', array( 'id' => 'how-desktop-mockup', 'alt' => 'Mockup de la aplicación', 'class' => 'how-card-img', 'loading' => 'lazy', 'decoding' => 'async' ) ); ?>
                            </div>
                        </div>
                    </div>
                </div>

                <p class="section-desc mt-5"><?php gwf_pt( 'pausa_cierre' ); ?></p>
            </div>
        </section> 

         <!-- Esto no es para todos Section -->
        <section class="section-filtro">
            <div class="container">
                <div class="reveal-item">
                    <h2 class="section-title text-white"><?php gwf_pt( 'filtro_titulo' ); ?></h2>
                    <p class="section-desc text-white">
                        <?php gwf_pt( 'filtro_texto' ); ?>
                    </p>
                </div>
            </div>
        </section>

        <!-- Lo que se construye en tu hija o hijo, cada noche Section -->
        <section class="section-parallax sky-bg">
            <div class="container">
                <div class="reveal-item text-center">
                    <h2 class="section-title mt-4"><?php gwf_pt( 'hijo_titulo' ); ?></h2>
                    <p class="section-desc"><?php gwf_pt( 'hijo_texto' ); ?></p>
                </div>
                <div class="faq-list reveal-item mt-5 teal-faq">
                    <?php gwf_pt_accordion( 'hijo_lista' ); ?>
                </div>
            </div>

            <!-- Grassy Hills Landscape and Parallax Characters -->
            <div class="hills-container">
                <!-- Parallax Characters -->
                <div class="parallax-scene" id="parallax-scene">
                    <img src="https://growing.family/wp-content/uploads/2026/08/max-opt.webp" alt="Personaje Max" class="parallax-char char-max" data-speed="-1.4" width="240" height="421" loading="lazy" decoding="async">
                    <img src="https://growing.family/wp-content/uploads/2026/08/coco-opt.webp" alt="Personaje Coco" class="parallax-char char-coco" data-speed="1.5" width="240" height="421" loading="lazy" decoding="async">
                    <img src="https://growing.family/wp-content/uploads/2026/08/milo-opt.webp" alt="Personaje Milo" class="parallax-char char-milo" data-speed="-0.8" width="240" height="421" loading="lazy" decoding="async">
                    <img src="https://growing.family/wp-content/uploads/2026/08/alex-opt.webp" alt="Personaje Alex" class="parallax-char char-alex" data-speed="1.2" width="240" height="421" loading="lazy" decoding="async">
                    <img src="https://growing.family/wp-content/uploads/2026/08/ana-opt.webp" alt="Personaje Ana" class="parallax-char char-ana" data-speed="0.9" width="240" height="421" loading="lazy" decoding="async">
                </div>
            </div>
        </section>

        <!-- Para ti, la certeza de que tu presencia deja huella Section -->
        <section class="section-neurobiology teal-bg">
            <div class="container">
                <div class="section-header reveal-item text-center">
                    <h2 class="section-title text-white"><?php gwf_pt( 'ti_titulo' ); ?></h2>
                    <p class="section-subtitle text-light-teal text-left"><?php gwf_pt( 'ti_texto' ); ?></p>
                </div>

                <div class="faq-list reveal-item mt-5 green-faq">
                    <?php gwf_pt_accordion( 'ti_lista' ); ?>
                </div>
            </div>
        </section>

        <!-- La felicidad instantánea la promete todo el mundo Section -->
        <section id="acerca" class="section-focus bg-titanium">
            <div class="container grid-2">
                <div class="focus-content reveal-item order-2 order-md-1">
                    <h2 class="section-title"><?php gwf_pt( 'feli_titulo' ); ?></h2>
                    <p class="section-desc"><?php gwf_pt( 'feli_texto' ); ?></p>
                    <div class="hero-actions reveal-item">
                        <a href="<?php gwf_pt_url( 'feli_boton_url' ); ?>" class="btn btn-accent"><?php gwf_pt( 'feli_boton_texto' ); ?></a>
                    </div>
                </div>
                <div class="focus-image-wrapper reveal-item order-1 order-md-2">
                    <?php gwf_pt_img( 'feli_imagen', array( 'class' => 'transition-smooth w-100', 'loading' => 'lazy', 'decoding' => 'async' ) ); ?>
                </div>
            </div>
        </section>

        <!-- No son cuentos aislados Section -->
        <section id="acerca" class="section-focus">
            <div class="container grid-2-60-40">
                <div class="focus-content reveal-item order-2 order-md-1">
                    <h2 class="section-title"><?php gwf_pt( 'metodo_titulo' ); ?></h2>
                    <div class="faq-list reveal-item gray-faq">
                        <?php gwf_pt_accordion( 'metodo_lista' ); ?>
                    </div>
                    <div class="card-plasticity-w-border">
                        <p>
                            <?php gwf_pt( 'metodo_nota' ); ?>
                        </p>
                    </div>
                </div>
                <div class="focus-image-wrapper reveal-item order-1 order-md-2">
                    <?php gwf_pt_img( 'metodo_imagen', array( 'class' => 'transition-smooth', 'loading' => 'lazy', 'decoding' => 'async' ) ); ?>
                </div>
            </div>
        </section> 

        <!--  Testimonial Section -->
        <section class="section-testimonials">
            <div class="testimonials-bg-cover" id="testimonials-bg"></div>
            <div class="container testimonials-content">
                <div class="reveal-item">
                    <h2 class="section-title text-white"><?php gwf_pt( 'test_titulo' ); ?></h2>
                    <p class="section-desc text-white"><?php gwf_pt( 'test_texto' ); ?></p>
                </div>

                <!-- Testimonial Carousel -->
                <div class="slider-outer reveal-item">
                    <button class="slider-arrow arrow-left" id="prev-slide" aria-label="Anterior testimonio">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <polyline points="15 18 9 12 15 6"></polyline>
                        </svg>
                    </button>
                    
                    <div class="slider-wrapper">
                        <div class="slider-track" id="slider-track">
                            <?php for ( $gwf_i = 1; $gwf_i <= 6; $gwf_i++ ) : ?>
                            <div class="slide-item">
                                <div class="testimonial-card">
                                    <div class="testimonial-avatar-wrapper">
                                        <?php gwf_pt_img( "test_{$gwf_i}_foto", array( 'class' => 'testimonial-avatar', 'loading' => 'lazy', 'decoding' => 'async' ) ); ?>
                                    </div>
                                    <h3 class="testimonial-name"><?php gwf_pt( "test_{$gwf_i}_nombre" ); ?></h3>
                                    <p class="testimonial-role"><?php gwf_pt( "test_{$gwf_i}_rol" ); ?></p>
                                    <p class="testimonial-comment"><?php gwf_pt( "test_{$gwf_i}_texto" ); ?></p>
                                </div>
                            </div>
                            <?php endfor; ?>
                        </div>
                    </div>

                    <button class="slider-arrow arrow-right" id="next-slide" aria-label="Siguiente testimonio">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <polyline points="9 18 15 12 9 6"></polyline>
                        </svg>
                    </button>
                </div>

                <!-- Dot Indicators -->
                <div class="slider-dots" id="slider-dots">
                    <span class="dot active" data-index="0"></span>
                    <span class="dot" data-index="1"></span>
                    <span class="dot" data-index="2"></span>
                    <span class="dot" data-index="3"></span>
                    <span class="dot" data-index="4"></span>
                    <span class="dot" data-index="5"></span>
                </div>
                <?php
                // Enlace a «De dónde salen estos testimonios» solo si la página existe y está publicada (en producción aún no).
                $gwf_testimonios = get_page_by_path( 'acerca-de/testimonios' );
                if ( $gwf_testimonios && 'publish' === $gwf_testimonios->post_status ) :
                    ?>
                    <p class="testimonials-source"><a href="<?php echo esc_url( get_permalink( $gwf_testimonios ) ); ?>">¿De dónde salen estos testimonios?</a></p>
                <?php endif; ?>
            </div>
        </section> 

        <!-- La tecnología puede generar cuentos Section -->
        <section id="acerca" class="section-focus">
            <div class="container grid-2-60-40">
                <div class="focus-content reveal-item order-2 order-md-1">
                    <h2 class="section-title"><?php gwf_pt( 'tec_titulo' ); ?></h2>
                    <p class="section-desc"><?php gwf_pt( 'tec_texto_1' ); ?></p>
                    <p class="section-desc"><?php gwf_pt( 'tec_texto_2' ); ?></p>
                    <div class="hero-actions reveal-item">
                        <a href="<?php gwf_pt_url( 'tec_boton_url' ); ?>" class="btn btn-accent"><?php gwf_pt( 'tec_boton_texto' ); ?></a>
                    </div>
                </div>
                <div class="focus-image-wrapper reveal-item order-1 order-md-2">
                    <?php gwf_pt_img( 'tec_imagen', array( 'class' => 'transition-smooth', 'loading' => 'lazy', 'decoding' => 'async' ) ); ?>
                </div>
            </div>
        </section>

         <!-- FAQ Section -->
        <section class="section-faq gradient-light-bg">
            <div class="container">
                <h2 class="section-title text-center reveal-item"><?php gwf_pt( 'faq_titulo' ); ?></h2>

                <div class="faq-list reveal-item">
                    <?php gwf_pt_accordion( 'faq_lista' ); ?>
                </div>
            </div>
        </section>

        <!-- CTA Section -->
        <section id="suscripcion" class="section-cta py-md-5">
            <div class="cta-bg-mobile"></div>
            <div class="container cta-container py-md-5">
                <div class="cta-content reveal-item">
                    <h2 class="cta-title"><?php gwf_pt( 'cta_titulo' ); ?></h2>
                    <p class="cta-desc">
                        <?php gwf_pt( 'cta_texto' ); ?>
                    </p>
                    <div class="cta-actions">
                        <a href="<?php gwf_pt_url( 'cta_boton_url' ); ?>" class="btn btn-accent-light"><?php gwf_pt( 'cta_boton_texto' ); ?></a>
                    </div>
                </div>
            </div>
        </section>

        <!-- Blog Section 
        <section id="articulos" class="section-blog white-bg">
            <div class="container">
                <h2 class="section-title reveal-item">Recursos para madres y padres que quieren estar presentes en la etapa más importante de la vida de sus hijas e hijos</h2>

                <div class="grid-3 reveal-item">
                    <?php
                    $args = array(
                        'post_type'      => 'post',
                        'posts_per_page' => 3,
                        'post_status'    => 'publish',
                    );

                    $latest_posts = new WP_Query($args);

                    if ($latest_posts->have_posts()) :
                        while ($latest_posts->have_posts()) : $latest_posts->the_post(); 
                            // Cálculo dinámico de tiempo de lectura (aprox. 200 palabras por min)
                            $word_count = str_word_count(strip_tags(get_the_content()));
                            $reading_time = ceil($word_count / 200);
                            if ($reading_time < 1) { $reading_time = 1; }
                            ?>
                            <article class="blog-card">
                                <div class="blog-image-wrapper">
                                    <?php if (has_post_thumbnail()) : ?>
                                        <?php the_post_thumbnail('medium_large', array('class' => 'blog-image', 'alt' => get_the_title())); ?>
                                    <?php else : ?>
                                        <?php echo gwf_placeholder_img( 'blog-image' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
                                    <?php endif; ?>
                                </div>
                                <div class="blog-card-body">
                                    <h3 class="blog-card-title"><?php the_title(); ?></h3>
                                    <div class="blog-meta"><?php echo $reading_time; ?> min de lectura</div>
                                    <a href="<?php the_permalink(); ?>" class="btn btn-outline btn-sm">Leer más</a>
                                </div>
                            </article>
                            <?php
                        endwhile;
                        wp_reset_postdata();
                    endif;
                    ?>
                </div>
            </div>
        </section> -->
        
        

       

        


</main><!-- #site-content -->

<?php get_footer(); ?>
