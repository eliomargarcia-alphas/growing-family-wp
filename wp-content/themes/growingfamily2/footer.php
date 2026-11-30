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
 */

?>
			
				<footer class="footer">
			        <div class="container footer-grid reveal-item">
			            <div class="footer-brand">
			                <img src="https://growing.family/wp-content/uploads/2026/08/Logo-blanco-opt.webp" alt="Growing Family Logo" class="footer-logo" width="197" height="56" loading="lazy" decoding="async">
			                <p class="footer-tagline">¡Tu tiempo hoy guiará su camino!</p>
			                <p class="footer-desc">
			                    Acompañamos el crecimiento de tu familia con ciencia y humanidad. Convertimos la intención en momentos que se quedan para siempre.
			                </p>
			            </div>

			            <div class="footer-links">
			                <h3 class="footer-title">Enlaces</h3>
			                <ul class="footer-list">
			                    <li><a href="<?php echo esc_url( home_url( '/acerca-de/' ) ); ?>" class="footer-link">Acerca de</a></li>
			                    <li><a href="<?php echo esc_url( home_url( '/lista-de-espera/' ) ); ?>" class="footer-link">Lista de espera</a></li>
			                    <li><a href="<?php echo esc_url( home_url( '/contacto-y-soporte/' ) ); ?>" class="footer-link">Contacto</a></li>
			                </ul>
			            </div>
			        </div>

			        <div class="container footer-bottom reveal-item">
			            <p class="copyright">Copyright © 2026 Growing Family. Todos los derechos reservados.</p>
			            <p class="medical-disclaimer">
			                Growing Family es un ecosistema informativo diseñado para orientar a las familias en la crianza. El contenido de este sitio, la app y sus recursos no sustituye el consejo, diagnóstico o tratamiento de profesionales de la salud o especialistas médicos. El uso de esta plataforma implica la aceptación de nuestros <a href="<?php echo esc_url( home_url( '/terminos-y-condiciones/' ) ); ?>">Términos y condiciones</a>, <a href="<?php echo esc_url( home_url( '/poltica-de-privacidad/' ) ); ?>">Política de privacidad</a><?php if ( get_page_by_path( 'politica-de-cookies' ) ) : // La crea Complianz (aviso de cookies). ?> y <a href="<?php echo esc_url( home_url( '/politica-de-cookies/' ) ); ?>">Política de cookies</a><?php endif; ?>.
			            </p>
			        </div>
			    </footer>
				


		<?php /* El JS interactivo del tema ahora vive en assets/js/gwf-main.js (encolado con defer en functions.php). Versión anterior: footer-bck081026.php */ ?>

		
		<?php wp_footer(); ?>

	</body>
</html>
