<?php
/**
 * Textos editables de las páginas hechas con plantilla PHP (portada, El método, Acerca de, La edad extraordinaria,
 * Lista de espera, Contacto y soporte).
 *
 * Cada plantilla declara sus campos en inc/page-texts/<nombre>.php: clave => array( pestaña, etiqueta, tipo, valor por defecto ).
 * El valor por defecto es el texto que había escrito en el PHP: si el campo está vacío, la página sigue mostrándolo.
 * Los campos se guardan como metadatos de la página con el prefijo GWF_PT_PREFIX y se editan con ACF (pestaña por sección).
 * `wp eval 'gwf_pt_fill_all();'` copia los valores por defecto en los campos vacíos para que el editor los vea escritos.
 *
 * Tipos: t = texto corto, p = párrafo, r = editor (acordeones: cada «Encabezado 3» abre un elemento), u = enlace, i = imagen.
 * En textos y párrafos: **negrita**, *cursiva* y saltos de línea; también HTML sencillo (b, i, strong, em, br, span, a).
 *
 * @package WordPress
 * @subpackage growingfamily2
 */

const GWF_PT_PREFIX = 'gwf_pg_';

/** Plantilla => archivo de campos (inc/page-texts/<archivo>.php) y nombre del grupo en el editor. */
const GWF_PT_TEMPLATES = array(
	'page_home-v3.php'              => array( 'home', 'Textos de la portada' ),
	'page_elmetodo.php'             => array( 'elmetodo', 'Textos de El método' ),
	'page_acerca-new.php'           => array( 'acerca', 'Textos de Acerca de' ),
	'page_laedadextraordinaria.php' => array( 'laedad', 'Textos de La edad extraordinaria' ),
	'page_listaespera.php'          => array( 'listaespera', 'Textos de Lista de espera' ),
	'page_contactonew.php'          => array( 'contacto', 'Textos de Contacto y soporte' ),
);

/** Campos de una plantilla (se cargan una sola vez). */
function gwf_pt_defs( $template ) {
	static $cache = array();
	if ( ! isset( GWF_PT_TEMPLATES[ $template ] ) ) {
		return array();
	}
	if ( ! isset( $cache[ $template ] ) ) {
		$file               = get_template_directory() . '/inc/page-texts/' . GWF_PT_TEMPLATES[ $template ][0] . '.php';
		$cache[ $template ] = is_readable( $file ) ? (array) require $file : array();
	}
	return $cache[ $template ];
}

/** Página que se está pintando (la portada es la página de inicio). */
function gwf_pt_post_id() {
	$id = (int) get_queried_object_id();
	return $id ? $id : (int) get_the_ID();
}

/** Definición de un campo de la página actual. */
function gwf_pt_def( $key, $post_id = 0 ) {
	$post_id = $post_id ? $post_id : gwf_pt_post_id();
	$defs    = gwf_pt_defs( get_page_template_slug( $post_id ) );
	return isset( $defs[ $key ] ) ? $defs[ $key ] : null;
}

/** Valor guardado del campo o, si está vacío, el texto original de la plantilla. */
function gwf_pt_raw( $key, $post_id = 0 ) {
	$post_id = $post_id ? $post_id : gwf_pt_post_id();
	$def     = gwf_pt_def( $key, $post_id );
	$value   = (string) get_post_meta( $post_id, GWF_PT_PREFIX . $key, true );
	if ( '' === trim( wp_strip_all_tags( $value ) ) && $def && 'i' !== $def[2] ) {
		$value = (string) $def[3];
	}
	return $value;
}

/** Etiquetas permitidas en textos cortos y párrafos. */
function gwf_pt_inline_tags() {
	$attrs = array( 'class' => true );
	return array(
		'b'      => $attrs,
		'strong' => $attrs,
		'i'      => $attrs,
		'em'     => $attrs,
		'u'      => $attrs,
		'br'     => array(),
		'span'   => array( 'class' => true, 'style' => true ),
		'a'      => array( 'href' => true, 'target' => true, 'rel' => true, 'class' => true, 'style' => true ),
	);
}

/** **negrita**, *cursiva* y saltos de línea → HTML, solo con las etiquetas permitidas. */
function gwf_pt_inline( $text ) {
	$text = preg_replace( '/\*\*(.+?)\*\*/s', '<b>$1</b>', $text );
	$text = preg_replace( '/(?<![\w*])\*(?!\s)(.+?)(?<!\s)\*(?![\w*])/su', '<i>$1</i>', $text );
	return wp_kses( nl2br( trim( $text ), false ), gwf_pt_inline_tags() );
}

/** Imprime un texto corto o un párrafo. */
function gwf_pt( $key ) {
	echo gwf_pt_inline( gwf_pt_raw( $key ) ); // phpcs:ignore WordPress.Security.EscapeOutput -- gwf_pt_inline filtra con wp_kses.
}

/** Imprime un enlace (URL completa, ruta o ancla). */
function gwf_pt_url( $key ) {
	echo esc_url( trim( gwf_pt_raw( $key ) ) );
}

/** Datos de una imagen: la elegida en el campo o la original de la plantilla. */
function gwf_pt_img_data( $key ) {
	$def  = gwf_pt_def( $key );
	$data = $def && is_array( $def[3] ) ? $def[3] : array( 'src' => '', 'alt' => '' );
	$id   = (int) get_post_meta( gwf_pt_post_id(), GWF_PT_PREFIX . $key, true );
	if ( $id ) {
		$src = wp_get_attachment_image_src( $id, 'full' );
		if ( $src ) {
			$alt  = trim( (string) get_post_meta( $id, '_wp_attachment_image_alt', true ) );
			$data = array(
				'src'    => $src[0],
				'alt'    => '' !== $alt ? $alt : $data['alt'],
				'width'  => $src[1],
				'height' => $src[2],
			);
		}
	}
	return $data;
}

/** URL de una imagen (para atributos como data-img). */
function gwf_pt_img_url( $key ) {
	echo esc_url( gwf_pt_img_data( $key )['src'] );
}

/** Imprime una imagen con sus atributos (clase, carga diferida…). */
function gwf_pt_img( $key, $attrs = array() ) {
	$data = gwf_pt_img_data( $key );
	$all  = array(
		'src' => $data['src'],
		'alt' => $data['alt'],
	);
	if ( ! empty( $data['width'] ) && ! empty( $data['height'] ) ) {
		$all['width']  = $data['width'];
		$all['height'] = $data['height'];
	}
	$all = array_merge( $all, $attrs );
	$out = '<img';
	foreach ( $all as $name => $value ) {
		$out .= ' ' . $name . '="' . ( 'src' === $name ? esc_url( $value ) : esc_attr( $value ) ) . '"';
	}
	echo $out . '>'; // phpcs:ignore WordPress.Security.EscapeOutput -- atributos escapados arriba.
}

/**
 * Elementos de un acordeón escrito en el editor: cada «Encabezado 3» es el título de un elemento y lo que sigue, su respuesta.
 *
 * @return array[] Lista de array( 'title' => HTML en línea, 'body' => HTML ).
 */
function gwf_pt_accordion_items( $key ) {
	$html  = wp_kses_post( wpautop( gwf_pt_raw( $key ) ) );
	$parts = preg_split( '/<h3[^>]*>(.*?)<\/h3>/s', $html, -1, PREG_SPLIT_DELIM_CAPTURE );
	$items = array();
	for ( $i = 1; $i < count( $parts ); $i += 2 ) {
		$title = trim( wp_kses( $parts[ $i ], gwf_pt_inline_tags() ) );
		$body  = trim( isset( $parts[ $i + 1 ] ) ? $parts[ $i + 1 ] : '' );
		if ( '' === $title ) {
			continue;
		}
		$items[] = array(
			'title' => $title,
			'body'  => str_replace( '<p>', '<p class="faq-answer">', $body ),
		);
	}
	return $items;
}

/** Imprime un acordeón con el marcado de siempre (.faq-item, lo abre gwf-main.js). */
function gwf_pt_accordion( $key ) {
	foreach ( gwf_pt_accordion_items( $key ) as $item ) {
		?>
		<div class="faq-item">
			<button class="faq-header">
				<span><?php echo $item['title']; // phpcs:ignore WordPress.Security.EscapeOutput -- filtrado en gwf_pt_accordion_items. ?></span>
				<span class="faq-toggle-icon">+</span>
			</button>
			<div class="faq-body">
				<?php echo $item['body']; // phpcs:ignore WordPress.Security.EscapeOutput -- wp_kses_post en gwf_pt_accordion_items. ?>
			</div>
		</div>
		<?php
	}
}

/** Campos ACF de cada plantilla: una pestaña por sección, con el texto original ya escrito como valor por defecto. */
function gwf_pt_register_fields() {
	if ( ! function_exists( 'acf_add_local_field_group' ) ) {
		return;
	}
	foreach ( GWF_PT_TEMPLATES as $template => $info ) {
		$fields = array(
			array(
				'key'     => 'field_gwf_pg_' . $info[0] . '_ayuda',
				'label'   => 'Cómo se editan',
				'name'    => '',
				'type'    => 'message',
				'message' => 'Cada pestaña es una sección de la página, en el mismo orden. En textos y párrafos: <code>**negrita**</code>, <code>*cursiva*</code> y saltos de línea. '
					. 'En las listas desplegables (preguntas, beneficios…), cada «Encabezado 3» es un elemento y el texto de debajo, su respuesta. '
					. 'Si dejas un campo vacío, la página muestra el texto o la imagen original.',
			),
		);
		$tab    = '';
		foreach ( gwf_pt_defs( $template ) as $key => $def ) {
			list( $tab_label, $label, $type, $default ) = $def;
			if ( $tab_label !== $tab ) {
				$tab      = $tab_label;
				$fields[] = array(
					'key'       => 'field_gwf_pg_' . $info[0] . '_tab_' . sanitize_key( $tab ),
					'label'     => $tab,
					'name'      => '',
					'type'      => 'tab',
					'placement' => 'left',
				);
			}
			$field = array(
				'key'   => 'field_' . GWF_PT_PREFIX . $key,
				'label' => $label,
				'name'  => GWF_PT_PREFIX . $key,
			);
			switch ( $type ) {
				case 'p':
					$field += array( 'type' => 'textarea', 'rows' => 3, 'new_lines' => '', 'default_value' => $default );
					break;
				case 'r':
					$field += array( 'type' => 'wysiwyg', 'toolbar' => 'basic', 'media_upload' => 0, 'tabs' => 'all', 'default_value' => $default );
					break;
				case 'i':
					$field += array(
						'type'          => 'image',
						'return_format' => 'id',
						'preview_size'  => 'medium',
						'library'       => 'all',
						'instructions'  => 'Vacía = imagen original (' . basename( wp_parse_url( $default['src'], PHP_URL_PATH ) ) . ').',
					);
					break;
				default:
					$field += array( 'type' => 'text', 'default_value' => $default );
			}
			$fields[] = $field;
		}
		acf_add_local_field_group(
			array(
				'key'                   => 'group_gwf_pg_' . $info[0],
				'title'                 => $info[1],
				'fields'                => $fields,
				'location'              => array( array( array( 'param' => 'page_template', 'operator' => '==', 'value' => $template ) ) ),
				'position'              => 'acf_after_title',
				'style'                 => 'seamless',
				'label_placement'       => 'top',
				'instruction_placement' => 'label',
			)
		);
	}
}
add_action( 'acf/init', 'gwf_pt_register_fields' );

/** ¿La página usa una plantilla con textos editables? */
function gwf_pt_page_has_texts( $post_id ) {
	return isset( GWF_PT_TEMPLATES[ get_page_template_slug( $post_id ) ] );
}

/** En esas páginas el contenido del editor no se pinta: editor clásico y sin la caja de contenido, para no confundir. */
function gwf_pt_no_block_editor( $use, $post ) {
	return ( $post && 'page' === $post->post_type && gwf_pt_page_has_texts( $post->ID ) ) ? false : $use;
}
add_filter( 'use_block_editor_for_post', 'gwf_pt_no_block_editor', 20, 2 );

function gwf_pt_hide_content_editor() {
	$id = isset( $_GET['post'] ) ? (int) $_GET['post'] : 0; // phpcs:ignore WordPress.Security.NonceVerification -- solo lectura.
	if ( $id && 'page' === get_post_type( $id ) && gwf_pt_page_has_texts( $id ) ) {
		remove_post_type_support( 'page', 'editor' );
	}
}
add_action( 'load-post.php', 'gwf_pt_hide_content_editor' );

/**
 * Copia los textos originales en los campos vacíos de una página (las imágenes no: vacías ya muestran la original).
 *
 * @return int Campos rellenados.
 */
function gwf_pt_fill( $post_id ) {
	$filled = 0;
	foreach ( gwf_pt_defs( get_page_template_slug( $post_id ) ) as $key => $def ) {
		if ( 'i' === $def[2] ) {
			continue;
		}
		$name = GWF_PT_PREFIX . $key;
		if ( '' === trim( (string) get_post_meta( $post_id, $name, true ) ) ) {
			update_post_meta( $post_id, $name, wp_slash( $def[3] ) );
			update_post_meta( $post_id, '_' . $name, 'field_' . $name );
			++$filled;
		}
	}
	return $filled;
}

/** Rellena todas las páginas que usan una plantilla con textos editables (WP-CLI). */
function gwf_pt_fill_all() {
	foreach ( array_keys( GWF_PT_TEMPLATES ) as $template ) {
		$pages = get_posts(
			array(
				'post_type'      => 'page',
				'post_status'    => array( 'publish', 'draft', 'private' ),
				'posts_per_page' => -1,
				'fields'         => 'ids',
				'meta_key'       => '_wp_page_template', // phpcs:ignore WordPress.DB.SlowDBQuery
				'meta_value'     => $template, // phpcs:ignore WordPress.DB.SlowDBQuery
			)
		);
		foreach ( $pages as $id ) {
			printf( "%s (%d): %d campos rellenados\n", $template, $id, gwf_pt_fill( $id ) );
		}
	}
}

/*
 * Textos del pie de página: Apariencia → Textos del pie (opción gwf_footer_texts). Vacío = texto original.
 * Los enlaces del pie y los de las páginas legales siguen en footer.php.
 */
const GWF_FOOTER_TEXTS = array(
	'frase'      => array( 'Frase bajo el logo', '¡Tu tiempo hoy guiará su camino!' ),
	'texto'      => array( 'Texto bajo la frase', 'Acompañamos el crecimiento de tu familia con ciencia y humanidad. Convertimos la intención en momentos que se quedan para siempre.' ),
	'enlaces'    => array( 'Título de la columna de enlaces', 'Enlaces' ),
	'copyright'  => array( 'Copyright', 'Copyright © 2026 Growing Family. Todos los derechos reservados.' ),
	'aviso'      => array( 'Aviso legal (antes de los enlaces a términos y políticas)', 'Growing Family es una plataforma de acompañamiento familiar. Su contenido tiene fines educativos y orientativos, no constituye una obligación de resultados y no sustituye la atención ni el consejo médico, psicológico, psicopedagógico ni terapéutico profesional. Consulta nuestros' ),
	'empresa'    => array( 'Empresa que opera el sitio (antes del canal de soporte y reclamos)', 'Operado por Human Rise Education LLC · 16025 NW 47th Ave, Opa Locka, FL 33054, EE. UU.' ),
);

/** Imprime un texto del pie (mismo formato que los de las páginas). */
function gwf_footer_text( $key ) {
	$saved = (array) get_option( 'gwf_footer_texts', array() );
	$value = isset( $saved[ $key ] ) ? trim( (string) $saved[ $key ] ) : '';
	if ( '' === $value && isset( GWF_FOOTER_TEXTS[ $key ] ) ) {
		$value = GWF_FOOTER_TEXTS[ $key ][1];
	}
	echo gwf_pt_inline( $value ); // phpcs:ignore WordPress.Security.EscapeOutput -- gwf_pt_inline filtra con wp_kses.
}

function gwf_footer_texts_menu() {
	add_theme_page( 'Textos del pie', 'Textos del pie', 'edit_theme_options', 'gwf-pie', 'gwf_footer_texts_page' );
}
add_action( 'admin_menu', 'gwf_footer_texts_menu' );

function gwf_footer_texts_register() {
	register_setting(
		'gwf_pie',
		'gwf_footer_texts',
		array(
			'type'              => 'array',
			'sanitize_callback' => function ( $input ) {
				$out = array();
				foreach ( array_keys( GWF_FOOTER_TEXTS ) as $key ) {
					$out[ $key ] = isset( $input[ $key ] ) ? wp_kses( wp_unslash( (string) $input[ $key ] ), gwf_pt_inline_tags() ) : '';
				}
				return $out;
			},
		)
	);
}
add_action( 'admin_init', 'gwf_footer_texts_register' );

function gwf_footer_texts_page() {
	$saved = (array) get_option( 'gwf_footer_texts', array() );
	?>
	<div class="wrap">
		<h1>Textos del pie de página</h1>
		<p>Se ven en todas las páginas. Formato: <code>**negrita**</code> y <code>*cursiva*</code>. Si dejas un campo vacío, se muestra el texto original.
		Los enlaces del pie (Acerca de, Lista de espera, Contacto) y los de términos y políticas se cambian en el código.</p>
		<form method="post" action="options.php">
			<?php settings_fields( 'gwf_pie' ); ?>
			<table class="form-table" role="presentation">
				<?php foreach ( GWF_FOOTER_TEXTS as $key => $def ) : ?>
					<?php $value = isset( $saved[ $key ] ) && '' !== trim( (string) $saved[ $key ] ) ? $saved[ $key ] : $def[1]; ?>
					<tr>
						<th scope="row"><label for="gwf-pie-<?php echo esc_attr( $key ); ?>"><?php echo esc_html( $def[0] ); ?></label></th>
						<td><textarea id="gwf-pie-<?php echo esc_attr( $key ); ?>" name="gwf_footer_texts[<?php echo esc_attr( $key ); ?>]" rows="<?php echo strlen( $def[1] ) > 120 ? 5 : 2; ?>" class="large-text"><?php echo esc_textarea( $value ); ?></textarea></td>
					</tr>
				<?php endforeach; ?>
			</table>
			<?php submit_button( 'Guardar' ); ?>
		</form>
	</div>
	<?php
}
