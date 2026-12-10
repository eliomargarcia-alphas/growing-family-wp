<?php
/**
 * Template Name: Lista Espera
 *
 * @package WordPress
 * @subpackage Twenty_Twenty
 * @since Twenty Twenty 1.0
 */

get_header();
?>

<main id="site-content grey">
	<!-- Hero Section -->
	<section class="overflow-hidden bg-surface ">
		<div class="decorative-ement-1"></div>
		<div class="decorative-ement-2"></div>
        <div class="container">
            <div class="section-header reveal-item reveal-visible text-center">
                <h1 class="hero-title"><?php gwf_pt( 's1_titulo_1' ); ?></h1>
                <p class="section-subtitle mt-5 mb-3"><?php gwf_pt( 's1_texto_1' ); ?></p>
                <p class="section-subtitle"><?php gwf_pt( 's1_texto_2' ); ?></p>
                <p class="section-subtitle"><?php gwf_pt( 's1_texto_3' ); ?></p>
                <div class="hero-actions reveal-item reveal-visible">
                    <a href="<?php gwf_pt_url( 's1_boton_1_url' ); ?>" class="btn btn-accent"><?php gwf_pt( 's1_boton_1' ); ?></a>
                </div>
            </div>
        </div>
    </section>
    <!-- En lo que creemos Section -->
	<section class="section-benefits gradient-light-bg">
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
                        <h3 class="benefit-card-title"><?php gwf_pt( 's2_sub_1' ); ?></h3>
                    </div>
                    <p class="benefit-card-text"><?php gwf_pt( 's2_texto_1' ); ?></p>
                </div>
                <div class="benefit-card reveal-item reveal-visible">
                    <div class="card-header-icon">
                        <div class="benefit-icon-box">
                            <?php gwf_pt_img( 's2_imagen_2', array( 'loading' => 'lazy', 'decoding' => 'async' ) ); ?>
                        </div>
                        <h3 class="benefit-card-title"><?php gwf_pt( 's2_sub_2' ); ?></h3>
                    </div>
                    <p class="benefit-card-text"><?php gwf_pt( 's2_texto_2' ); ?></p>
                </div>
            </div>
        </div>
    </section>
    <!-- Quiénes caminamos contigo Section -->
    <section class="overflow-hidden bg-surface" id="ingresar-lista-espera">
        <div class="decorative-ement-1"></div>
        <div class="decorative-ement-2"></div>
        <div class="container">
            <div class="section-header reveal-item reveal-visible text-center">
                <h2 class="section-title w-800-m-auto"><?php gwf_pt( 's3_titulo_1' ); ?></h2>
                <p class="section-desc"><?php gwf_pt( 's3_texto_1' ); ?></p>
                <p class="section-desc"><?php gwf_pt( 's3_texto_2' ); ?></p>
                <p class="section-desc"><?php gwf_pt( 's3_texto_3' ); ?></p>
                <p class="section-desc mb-5"><?php gwf_pt( 's3_texto_4' ); ?></p>
            </div>
            <div class="reveal-item reveal-visible">
                <div id="mc_embed_shell">
                    <div id="mc_embed_signup">
                        <form action="https://academy.us17.list-manage.com/subscribe/post?u=ad1924b2d84ff3c8dd65ce9fe&amp;id=13fb45b1fa&amp;f_id=0056ebe3f0" method="post" id="mc-embedded-subscribe-form" name="mc-embedded-subscribe-form" class="validate" target="_self" novalidate="">
                            <div id="mc_embed_signup_scroll">
                                <div class="mc-field-group">
                                    <p><label for="mce-EMAIL">Tu correo:</p>
                                    <p><input type="email" name="EMAIL" class="required email" id="mce-EMAIL" required="" value=""></p>
                                </div>
                                <div class="mc-field-group input-group">
                                    <p class="checkbox">
                                        <input type="checkbox" name="group[351873][1]" id="mce-group[351873]-351873-0" value="">
                                        <label for="mce-group[351873]-351873-0">Estoy dispuesta o dispuesto a poner yo esos diez minutos, casi cada noche.</label>
                                    </p>
                                </div>
                                <div class="mc-field-group input-group gwf-consent">
                                    <p class="checkbox">
                                        <input type="checkbox" id="gwf-privacidad" required>
                                        <label for="gwf-privacidad">He leído y acepto la <a href="<?php echo esc_url( home_url( '/politica-de-privacidad/' ) ); ?>" target="_blank" rel="noopener">Política de privacidad</a> para gestionar mi inscripción en la lista de espera. (Obligatoria)</label>
                                    </p>
                                    <p class="gwf-consent-error" role="alert" hidden>Para unirte, marca que aceptas la Política de privacidad.</p>
                                </div>
                            <div id="mce-responses" class="clear">
                                <div class="response" id="mce-error-response" style="display: none;"></div>
                                <div class="response" id="mce-success-response" style="display: none;"></div>
                            </div><div aria-hidden="true" style="position: absolute; left: -5000px;"><input type="text" name="b_ad1924b2d84ff3c8dd65ce9fe_13fb45b1fa" tabindex="-1" value=""></div><div class="clear"><input type="submit" name="subscribe" id="mc-embedded-subscribe" class="btn btn-accent w-100" value="Súmate a la lista"></div>
                        </div>
                    </form>
                    <script>
                    // Revisión legal (2026-12-09): la casilla de privacidad es obligatoria. El formulario lleva novalidate (Mailchimp),
                    // así que se comprueba aquí. La casilla no tiene name: no se envía a Mailchimp.
                    (function () {
                        var form = document.getElementById('mc-embedded-subscribe-form');
                        var box = document.getElementById('gwf-privacidad');
                        var err = form && form.querySelector('.gwf-consent-error');
                        if (!form || !box) return;
                        form.addEventListener('submit', function (e) {
                            if (box.checked) { if (err) err.hidden = true; return; }
                            e.preventDefault();
                            if (err) err.hidden = false;
                            box.focus();
                        });
                        box.addEventListener('change', function () { if (box.checked && err) err.hidden = true; });
                    })();
                    </script>
                    </div>
                </div>
                <div class="reveal-item reveal-visible text-center mt-5">
                    <p class="section-desc"><?php gwf_pt( 's3_texto_5' ); ?></p>
                </div>
            </div>
        </div>
    </section>
    <!-- Nuestra promesa Section -->
    <section id="suscripcion" class="section-cta py-md-5 lista-bg-img">
            <div class="cta-bg-mobile"></div>
            <div class="container cta-container py-md-5">
                <div class="cta-content reveal-item">
                    <h2 class="section-title pt-md-5"><?php gwf_pt( 's4_titulo_1' ); ?></h2>
                    <p class="section-desc"><?php gwf_pt( 's4_texto_1' ); ?></p>
                </div>
            </div>
    </section>
	


</main><!-- #site-content -->

<?php get_footer(); ?>
