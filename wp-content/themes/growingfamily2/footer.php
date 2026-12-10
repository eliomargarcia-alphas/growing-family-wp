<?php
/**
 * The template for displaying the footer
 *
 * Contains the opening of the #site-footer div and all content after.
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package WordPress
 * @subpackage Twenty_Twenty
 * @since Twenty Twenty 1.0
 *
 * Textos editables en Apariencia → Textos del pie (gwf_footer_text(), inc/gwf-page-texts.php).
 */

?>
			
				<footer class="footer">
			        <div class="container footer-grid reveal-item">
			            <div class="footer-brand">
			                <img src="https://growing.family/wp-content/uploads/2026/08/Logo-blanco-opt.webp" alt="Growing Family Logo" class="footer-logo" width="197" height="56" loading="lazy" decoding="async">
			                <p class="footer-tagline"><?php gwf_footer_text( 'frase' ); ?></p>
			                <p class="footer-desc">
			                    <?php gwf_footer_text( 'texto' ); ?>
			                </p>
			            </div>

			            <div class="footer-links">
			                <h3 class="footer-title"><?php gwf_footer_text( 'enlaces' ); ?></h3>
			                <ul class="footer-list">
			                    <li><a href="<?php echo esc_url( home_url( '/acerca-de/' ) ); ?>" class="footer-link">Acerca de</a></li>
			                    <li><a href="<?php echo esc_url( home_url( '/lista-de-espera/' ) ); ?>" class="footer-link">Lista de espera</a></li>
			                    <li><a href="<?php echo esc_url( home_url( '/contacto-y-soporte/' ) ); ?>" class="footer-link">Contacto</a></li>
			                </ul>
			            </div>
			        </div>

			        <div class="container footer-bottom reveal-item">
			            <p class="copyright"><?php gwf_footer_text( 'copyright' ); ?></p>
			            <p class="medical-disclaimer">
			                <?php gwf_footer_text( 'aviso' ); ?> <a href="<?php echo esc_url( home_url( '/terminos-y-condiciones/' ) ); ?>">Términos y condiciones</a>, <a href="<?php echo esc_url( home_url( '/politica-de-privacidad/' ) ); ?>">Política de privacidad</a><?php if ( get_page_by_path( 'politica-de-cookies' ) ) : // La crea Complianz (aviso de cookies). ?> y <a href="<?php echo esc_url( home_url( '/politica-de-cookies/' ) ); ?>">Política de cookies</a><?php endif; ?>.
			            </p>
			            <p class="footer-company">
			                <?php gwf_footer_text( 'empresa' ); ?> · Atención, soporte y reclamos: <a href="<?php echo esc_url( home_url( '/contacto-y-soporte/' ) ); ?>">Contacto y soporte</a> · <a href="mailto:support@growing.family">support@growing.family</a> · <a href="<?php echo esc_url( home_url( '/politica-de-cookies/' ) ); ?>" class="gwf-cookie-settings">Configurar cookies</a>
			            </p>
			        </div>
			    </footer>
				


		<?php /* El JS interactivo del tema ahora vive en assets/js/gwf-main.js (encolado con defer en functions.php). Versión anterior: footer-bck081026.php */ ?>

		
		<?php wp_footer(); ?>

	</body>
</html>
