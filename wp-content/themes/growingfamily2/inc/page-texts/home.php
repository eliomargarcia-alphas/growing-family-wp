<?php
/**
 * Campos de la portada (page_home-v3.php). Ver inc/gwf-page-texts.php.
 * clave => array( pestaña, etiqueta, tipo, valor por defecto = texto original ).
 *
 * @package WordPress
 * @subpackage growingfamily2
 */

$up = 'https://growing.family/wp-content/uploads/';

$t_hero  = '1. Inicio';
$t_trust = '2. Diez minutos';
$t_pant  = '3. Entre pantallas';
$t_how   = '4. Una pausa en familia';
$t_filt  = '5. Esto no es para todos';
$t_hijo  = '6. Lo que se construye';
$t_ti    = '7. Para ti';
$t_feli  = '8. La felicidad instantánea';
$t_met   = '9. Método y ciencia';
$t_test  = '10. Testimonios';
$t_tec   = '11. La tecnología';
$t_faq   = '12. Preguntas frecuentes';
$t_cta   = '13. Llamada final';

$boton = 'Unirme a la lista de espera';
$lista = 'https://growing.family/lista-de-espera/#ingresar-lista-espera';

return array(
	// 1. Inicio.
	'hero_etiqueta'     => array( $t_hero, 'Etiqueta sobre el título', 't', 'Mucho más que un cuento: **un método para crecer en familia**' ),
	'hero_titulo'       => array( $t_hero, 'Título (H1)', 'p', "Aún eres su héroe.\nEsa ventana no se queda abierta para siempre" ),
	'hero_texto'        => array( $t_hero, 'Texto', 'p', 'Cada noche construyes vínculos que quedarán para siempre: tu voz, tu presencia y un momento que solo tú puedes darle.' ),
	'hero_boton_texto'  => array( $t_hero, 'Botón: texto', 't', $boton ),
	'hero_boton_url'    => array( $t_hero, 'Botón: enlace', 'u', $lista ),

	// 2. Diez minutos (barra de confianza).
	'trust_titulo'      => array( $t_trust, 'Título', 't', 'Diez minutos que se quedan para toda la vida' ),
	'trust_subtitulo'   => array( $t_trust, 'Subtítulo (en cursiva)', 'p', '<i>Una app para tus manos, que te acompaña mientras <b>tu voz les hace imaginar y reír</b> en un ritual sencillo antes de dormir.</i>' ),
	'trust_1_texto'     => array( $t_trust, 'Distintivo 1: texto', 't', 'Probado con familias reales' ),
	'trust_1_icono'     => array( $t_trust, 'Distintivo 1: icono', 'i', array( 'src' => $up . '2026/09/Family.svg', 'alt' => 'Familia' ) ),
	'trust_2_texto'     => array( $t_trust, 'Distintivo 2: texto', 't', 'Creado por expertos en primera infancia' ),
	'trust_2_icono'     => array( $t_trust, 'Distintivo 2: icono', 'i', array( 'src' => $up . '2026/09/toga.svg', 'alt' => 'Bases cientificas' ) ),
	'trust_3_texto'     => array( $t_trust, 'Distintivo 3: texto', 't', 'Basado en neurociencia y pedagogía' ),
	'trust_3_icono'     => array( $t_trust, 'Distintivo 3: icono', 'i', array( 'src' => $up . '2026/09/brain.svg', 'alt' => 'Conocimiento' ) ),
	'trust_4_texto'     => array( $t_trust, 'Distintivo 4: texto', 't', 'Para hijas e hijos de 4 a 6 años' ),
	'trust_4_icono'     => array( $t_trust, 'Distintivo 4: icono', 'i', array( 'src' => $up . '2026/09/corazon.svg', 'alt' => 'Corazon familiar' ) ),
	'trust_5_texto'     => array( $t_trust, 'Distintivo 5: texto', 't', 'El celular lo usas tú, no ellos' ),
	'trust_5_icono'     => array( $t_trust, 'Distintivo 5: icono', 'i', array( 'src' => $up . '2026/09/phone-opt.webp', 'alt' => 'Uso ceuluar', 'width' => 32, 'height' => 32 ) ),

	// 3. Entre pantallas y prisas.
	'pantallas_titulo'  => array( $t_pant, 'Título', 't', 'Entre pantallas y prisas, los días se nos escapan' ),
	'pantallas_imagen'  => array( $t_pant, 'Imagen', 'i', array( 'src' => $up . '2026/09/familia-en-casa-7-opt.webp', 'alt' => 'Familia en casa', 'width' => 1024, 'height' => 416 ) ),
	'pantallas_texto_1' => array( $t_pant, 'Párrafo 1', 'p', 'El día a día, las notificaciones y el cansancio. Sin darnos cuenta pasan las semanas, **y ese ratito de estar juntos se nos queda siempre para "mañana". No es falta de amor: es un mundo que no se detiene.**' ),
	'pantallas_texto_2' => array( $t_pant, 'Párrafo 2', 'p', 'Growing Family te ayuda a pelear por ese ratito sin que se vuelva una carga más. Se amolda a tus días los buenos y los difíciles. Y en los difíciles, tu esfuerzo por estar presente es el mejor ejemplo para ellos.' ),
	'pantallas_frase'   => array( $t_pant, 'Frase destacada', 't', '¡Tu tiempo hoy guiará su camino!' ),

	// 4. Así se siente una pausa en familia (pasos).
	'pausa_titulo'      => array( $t_how, 'Título', 't', 'Así se siente una pausa en familia con Growing Family' ),
	'pausa_texto_1'     => array( $t_how, 'Párrafo 1', 'p', 'Apaga el ruido y regresa a lo importante: diez minutos donde el celular está en tus manos y la app es tu guion; tú el narrador y tu hija o hijo son los verdaderos protagonistas.' ),
	'pausa_texto_2'     => array( $t_how, 'Párrafo 2 (negrita y cursiva)', 'p', '<b><i>¡Tu presencia y tu voz para imaginar, reír y estar de verdad!</i></b>' ),
	'paso_1_titulo'     => array( $t_how, 'Paso 1: título', 't', 'Apagar el ruido del mundo' ),
	'paso_1_texto'      => array( $t_how, 'Paso 1: texto', 'p', 'Juntos realizan un **Ritual de Inicio** para soltar la prisa y las distracciones del día, lo que les permite reencontrarse y llegar presentes a la historia.' ),
	'paso_1_imagen'     => array( $t_how, 'Paso 1: imagen', 'i', array( 'src' => $up . '2026/09/3_Func_P1-opt.webp?v=2', 'alt' => 'Mockup paso 1', 'width' => 488, 'height' => 608 ) ),
	'paso_2_titulo'     => array( $t_how, 'Paso 2: título', 't', 'Contar la historia' ),
	'paso_2_texto'      => array( $t_how, 'Paso 2: texto', 'p', '**Tú narras mientras te escucha y te mira.** La app te guía frase a frase con sencillez; tu voz y las preguntas crean la conexión.' ),
	'paso_2_imagen'     => array( $t_how, 'Paso 2: imagen', 'i', array( 'src' => $up . '2026/09/3_Func_P2-opt.webp', 'alt' => 'Mockup paso 2', 'width' => 488, 'height' => 608 ) ),
	'paso_3_titulo'     => array( $t_how, 'Paso 3: título', 't', 'Sellar el momento' ),
	'paso_3_texto'      => array( $t_how, 'Paso 3: texto', 'p', 'Cada noche juntos realizan un **Ritual de Cierre** que les da tranquilidad y seguridad, y construye un recuerdo que se queda para siempre.' ),
	'paso_3_imagen'     => array( $t_how, 'Paso 3: imagen', 'i', array( 'src' => $up . '2026/09/3_Func_P3-opt.webp', 'alt' => 'Mockup paso 3', 'width' => 488, 'height' => 608 ) ),
	'paso_4_titulo'     => array( $t_how, 'Paso 4: título', 't', 'Mirar cómo crece' ),
	'paso_4_texto'      => array( $t_how, 'Paso 4: texto', 'p', 'Puedes ver cómo **su tiempo compartido ayuda en el desarrollo y aprendizaje** de su hija o hijo.' ),
	'paso_4_imagen'     => array( $t_how, 'Paso 4: imagen', 'i', array( 'src' => $up . '2026/09/3_Func_P5-opt.webp?v=2', 'alt' => 'Mockup paso 5', 'width' => 488, 'height' => 608 ) ),
	'pausa_cierre'      => array( $t_how, 'Párrafo final', 'p', 'Una pausa que nos devuelve a nuestro centro y nos recarga para seguir un día más. **Redescubramos el enorme regalo de ser madre o padre.**' ),

	// 5. Esto no es para todos.
	'filtro_titulo'     => array( $t_filt, 'Título', 't', 'Esto no es para todos' ),
	'filtro_texto'      => array( $t_filt, 'Texto', 'p', 'No es para una madre o padre que busca que ocupe su lugar. Es para quienes queremos estar presentes y dispuestos a recuperar nuestro momento —a seguir adelante por ellos, aunque el día nos pese—, y solo nos falta el cómo, una guía, un estímulo para romper el ciclo. Si estás dispuesta o dispuesto a eso, esto es para ti.' ),

	// 6. Lo que se construye en tu hija o hijo.
	'hijo_titulo'       => array( $t_hijo, 'Título', 't', 'Lo que se construye en tu hija o hijo, cada noche' ),
	'hijo_texto'        => array( $t_hijo, 'Texto', 'p', '**Por fuera,** una actividad para reír e imaginar, con un personaje de su edad —Max o Ana— en quien reconocerse. **Por dentro, pasa algo mucho más grande:**' ),
	'hijo_lista'        => array(
		$t_hijo,
		'Lista desplegable (cada «Encabezado 3» es un elemento)',
		'r',
		'<h3>Aprende a nombrar y a calmar lo que siente</h3>' . "\n" . '<p>Entre los 4 y los 6 años, cuando la empatía y la calma apenas se están formando, cada noche le entrega herramientas para sostenerse cuando el mundo le apriete.</p>' . "\n"
		. '<h3>Siente seguridad y cariño</h3>' . "\n" . '<p>La cercanía de narrar, mirarse a los ojos, oírle reír y estar de verdad alimenta el vínculo que le da raíces.</p>' . "\n"
		. '<h3>Aprende a ponerse en el lugar del otro</h3>' . "\n" . '<p>La empatía se entrena conversando, en el ida y vuelta contigo; no frente a una pantalla que solo se mira.</p>' . "\n"
		. '<h3>Guarda recuerdos para toda la vida</h3>' . "\n" . '<p>Y de todo esto, lo que más le quedará no es lo que aprendió: es haber estado contigo.</p>' . "\n"
		. '<h3>Imagina sin límites</h3>' . "\n" . '<p>Tu voz abre un mundo que no está en ningún lado más que entre ustedes dos: el bosque, el miedo de Max, la risa de Ana. Tú lo cuentas y él o ella lo construye, y cada noche ese espacio compartido se hace un poco más grande. A esta edad la imaginación no tiene techo, y crecer imaginando a tu lado es lo que le enseña a crear, a soñar y a ver más allá de lo que tiene delante.</p>',
	),

	// 7. Para ti.
	'ti_titulo'         => array( $t_ti, 'Título', 't', 'Para ti, la certeza de que tu presencia deja huella' ),
	'ti_texto'          => array( $t_ti, 'Texto', 'p', 'No tienes que inventar nada. El plan de cada noche ya está listo y la app te guía paso a paso: tú solo tienes que estar presente. <b class="text-white">Y por dentro, tú también te llevas algo:</b>' ),
	'ti_lista'          => array(
		$t_ti,
		'Lista desplegable (cada «Encabezado 3» es un elemento)',
		'r',
		'<h3>Vínculos más profundos</h3>' . "\n" . '<p>Aun con poco tiempo, diez minutos de verdad valen más que una tarde a medias.</p>' . "\n"
		. '<h3>Tu presencia dejando huella</h3>' . "\n" . '<p>Cada noche que compartes con tu hija o hijo construye el legado que perdurará para siempre. Tu tiempo hoy guiará su camino.</p>' . "\n"
		. '<h3>Tu propia transformación</h3>' . "\n" . '<p>Cada noche es la excusa para estar presente y en el camino, también vives tu propia transformación como padre o madre presente.</p>' . "\n"
		. '<h3>Construcción de recuerdos</h3>' . "\n" . '<p>Sin darte cuenta, cada momento de conexión con tu hija o hijo construye recuerdos que van a atesorar cuando sea grande.</p>' . "\n"
		. '<h3>Tranquilidad de verlo crecer</h3>' . "\n" . '<p>Tu cercanía con tu hija o hijo abre espacio para que, con el tiempo, se abra emocionalmente y confíe en ti para contarte cosas.</p>',
	),

	// 8. La felicidad instantánea.
	'feli_titulo'       => array( $t_feli, 'Título', 't', 'La felicidad instantánea la promete todo el mundo' ),
	'feli_texto'        => array( $t_feli, 'Texto', 'p', 'Lo que de verdad queremos para nuestras hijas e hijos es algo más profundo y duradero: raíces firmes, seguridad y saber ponerle nombre a lo que sienten. Sobre esa base se construye una vida plena, y con los años, adultos capaces de sostenerse y de encontrar su propósito. Y eso no se descarga de golpe: se construye contigo, noche a noche.' ),
	'feli_boton_texto'  => array( $t_feli, 'Botón: texto', 't', $boton ),
	'feli_boton_url'    => array( $t_feli, 'Botón: enlace', 'u', $lista ),
	'feli_imagen'       => array( $t_feli, 'Imagen', 'i', array( 'src' => $up . '2026/09/imagen-felicidad-5-opt.webp?v=2', 'alt' => 'Momentos que definen el crecimiento del hijo', 'width' => 678, 'height' => 820 ) ),

	// 9. Método y ciencia.
	'metodo_titulo'     => array( $t_met, 'Título', 't', 'No son cuentos aislados. Es un camino, con método y con ciencia detrás' ),
	'metodo_lista'      => array(
		$t_met,
		'Lista desplegable (cada «Encabezado 3» es un elemento)',
		'r',
		'<h3>El método</h3>' . "\n" . '<p>Detrás de cada noche hay un método pensado al detalle: un camino de diez meses, en espirales por edad de 4, 5 y 6 años, diseñado por madres, padres, docentes, psicopedagogos y especialistas en microlearning. Un concepto por historia, diez minutos, un aprendizaje que avanza con su edad.</p>' . "\n"
		. '<p>Una estructura que te da dirección y confianza; el ritmo lo pones tú: empiezas con una noche, y cada noche suma. Sin reloj y sin culpa.</p>' . "\n"
		. '<h3>Lo que dice la ciencia</h3>' . "\n" . '<ul>' . "\n"
		. '<li><b>El cerebro se construye en el vínculo.</b> Las interacciones de ida y vuelta —el "servir y devolver" que estudia el Centro de Desarrollo Infantil de Harvard— moldean su arquitectura. Es justo lo que ocurre cuando tú narras y te responde.</li>' . "\n"
		. '<li><b>La cercanía crea apego.</b> Ese rato juntos, cada noche, profundiza el lazo.</li>' . "\n"
		. '<li><b>Los 4 a 6 años son una ventana sensible.</b> El momento en que la empatía y la regulación emocional están en plena formación.</li>' . "\n"
		. '<li><b>Lo socioemocional es el motor.</b> La economía del desarrollo, con el Nobel James Heckman, lo respalda: predice una adultez capaz y realizada mejor que cualquier coeficiente intelectual.</li>' . "\n"
		. '<li><b>Lo que más pesa en una vida plena son los vínculos.</b> El estudio sobre la felicidad más largo de Harvard —más de 85 años siguiendo vidas enteras— halló que no son el dinero ni los logros los que predicen una vida feliz y sana, sino las relaciones cercanas. Y ese vínculo empieza aquí, contigo.</li>' . "\n"
		. '</ul>' . "\n"
		. '<p class="gwf-sci-note px-4">Los estudios citados son literatura académica pública de referencia; su mención es informativa y no implica patrocinio ni aval institucional a Growing Family.</p>',
	),
	'metodo_nota'       => array( $t_met, 'Recuadro', 'p', '**La verdad que casi nadie te dice:** a pesar de todos nuestros años de investigación, del método y de toda la ciencia detrás, todo esto solo cobra sentido y se activa gracias a ti. Y el hecho de que estés aquí ya demuestra que tienes la iniciativa y la fuerza para darle el mejor regalo a tu hija o hijo: tu esfuerzo, tu tiempo y ese momento que le hace sentir especial.' ),
	'metodo_imagen'     => array( $t_met, 'Imagen', 'i', array( 'src' => $up . '2026/09/imagen-screens-opt.webp?v=2', 'alt' => 'Screens de app', 'width' => 588, 'height' => 581 ) ),

	// 10. Testimonios.
	'test_titulo'       => array( $t_test, 'Título', 't', 'Lo que nos cuentan las familias' ),
	'test_texto'        => array( $t_test, 'Texto', 'p', 'Esto es lo que nos escriben desde sus casas.' ),
	'test_1_nombre'     => array( $t_test, 'Testimonio 1: nombre', 't', 'Jorge' ),
	'test_1_rol'        => array( $t_test, 'Testimonio 1: de quién es madre o padre', 't', 'Papá de Pablo, 4 años' ),
	'test_1_texto'      => array( $t_test, 'Testimonio 1: texto', 'p', 'Al principio no fue fácil ayudarle a dedicar diez minutos sin "hacer nada"; pero luego de varios días es él quien me busca para que compartamos tiempo antes de dormir.' ),
	'test_1_foto'       => array( $t_test, 'Testimonio 1: foto', 'i', array( 'src' => $up . '2026/09/jorge-opt.webp', 'alt' => 'Avatar Jorge', 'width' => 80, 'height' => 80 ) ),
	'test_2_nombre'     => array( $t_test, 'Testimonio 2: nombre', 't', 'Carmen' ),
	'test_2_rol'        => array( $t_test, 'Testimonio 2: de quién es madre o padre', 't', 'Mamá de Mariana, 5 años' ),
	'test_2_texto'      => array( $t_test, 'Testimonio 2: texto', 'p', 'El paso a paso de la actividad cada noche me permite lograr un espacio de conexión con mi hija aunque esté muy cansada.' ),
	'test_2_foto'       => array( $t_test, 'Testimonio 2: foto', 'i', array( 'src' => $up . '2026/09/carmen-opt.webp', 'alt' => 'Avatar Carmen', 'width' => 80, 'height' => 77 ) ),
	'test_3_nombre'     => array( $t_test, 'Testimonio 3: nombre', 't', 'Daniela' ),
	'test_3_rol'        => array( $t_test, 'Testimonio 3: de quién es madre o padre', 't', 'Mamá de Sebastián, 6 años' ),
	'test_3_texto'      => array( $t_test, 'Testimonio 3: texto', 'p', 'Se agradece tener una excusa cada día que te obligue a salir del piloto automático para estar con ellos.' ),
	'test_3_foto'       => array( $t_test, 'Testimonio 3: foto', 'i', array( 'src' => $up . '2026/09/daniela-opt.webp', 'alt' => 'Avatar Daniela', 'width' => 80, 'height' => 82 ) ),
	'test_4_nombre'     => array( $t_test, 'Testimonio 4: nombre', 't', 'Paula' ),
	'test_4_rol'        => array( $t_test, 'Testimonio 4: de quién es madre o padre', 't', 'Mamá de Sarita, 6 años' ),
	'test_4_texto'      => array( $t_test, 'Testimonio 4: texto', 'p', 'Son diez minutos al día que hacen la diferencia, me da una excusa para compartir y estar juntas sin prisas.' ),
	'test_4_foto'       => array( $t_test, 'Testimonio 4: foto', 'i', array( 'src' => $up . '2026/09/paula-opt.webp', 'alt' => 'Avatar Paula', 'width' => 80, 'height' => 77 ) ),
	'test_5_nombre'     => array( $t_test, 'Testimonio 5: nombre', 't', 'Alejandro' ),
	'test_5_rol'        => array( $t_test, 'Testimonio 5: de quién es madre o padre', 't', 'Papá de Santi, 5 años' ),
	'test_5_texto'      => array( $t_test, 'Testimonio 5: texto', 'p', 'Es increíble la cantidad de detalles que han cuidado para hacer que todo encaje sin forzar y hacer que realmente esto funcione.' ),
	'test_5_foto'       => array( $t_test, 'Testimonio 5: foto', 'i', array( 'src' => $up . '2026/09/alejandro-opt.webp', 'alt' => 'Avatar Alejandro', 'width' => 80, 'height' => 77 ) ),
	'test_6_nombre'     => array( $t_test, 'Testimonio 6: nombre', 't', 'Paola' ),
	'test_6_rol'        => array( $t_test, 'Testimonio 6: de quién es madre o padre', 't', 'Mamá de Carol, 4 años' ),
	'test_6_texto'      => array( $t_test, 'Testimonio 6: texto', 'p', 'Me gusta mucho ver cómo cada historia le enseña algo de valor a mi hija. Mientras nos divertimos juntas, siento que está aprendiendo cosas nuevas.' ),
	'test_6_foto'       => array( $t_test, 'Testimonio 6: foto', 'i', array( 'src' => $up . '2026/09/paola-opt.webp', 'alt' => 'Avatar Paola', 'width' => 80, 'height' => 77 ) ),

	// 11. La tecnología puede generar cuentos.
	'tec_titulo'        => array( $t_tec, 'Título', 't', 'La tecnología puede generar cuentos. Solo tú puedes estar ahí, de verdad' ),
	'tec_texto_1'       => array( $t_tec, 'Párrafo 1', 'p', 'Nuestra humanidad evolucionó alrededor del fuego, narrando historias generación tras generación. Hoy las máquinas copian y reciclan estructuras para generar cuentos infinitos. Nosotros, en Growing Family, defendemos lo contrario: **el acto humano e insustituible de que seas tú quien narre, mire y abrace.** Y mientras la inteligencia artificial aprende a hacerlo todo, **lo que hará realmente a tu hija o hijo irremplazable en el futuro es lo más humano: imaginar, sentir, cuestionar, conectar y tener un propósito.** Eso es lo que cultivan juntos cada noche. Y está en tus manos: encender la hoguera.' ),
	'tec_texto_2'       => array( $t_tec, 'Párrafo 2', 'p', 'Seguramente te preguntarás: **¿No es una pantalla más?**' ),
	'tec_boton_texto'   => array( $t_tec, 'Botón: texto', 't', $boton ),
	'tec_boton_url'     => array( $t_tec, 'Botón: enlace', 'u', $lista ),
	'tec_imagen'        => array( $t_tec, 'Imagen', 'i', array( 'src' => $up . '2026/09/padres-hogar-2-opt.webp?v=2', 'alt' => 'Familia en la sala del hogar', 'width' => 449, 'height' => 406 ) ),

	// 12. Preguntas frecuentes.
	'faq_titulo'        => array( $t_faq, 'Título', 't', 'Todo lo que necesitas saber antes de empezar' ),
	'faq_lista'         => array(
		$t_faq,
		'Preguntas (cada «Encabezado 3» es una pregunta y el texto de debajo, su respuesta)',
		'r',
		'<h3>¿Para qué edades es Growing Family?</h3>' . "\n" . '<p>Está diseñado para hijas e hijos de 4 a 6 años, la ventana en la que más se moldean la empatía y la regulación emocional. Es disfrutable también en edades cercanas.</p>' . "\n"
		. '<h3>No sé narrar cuentos, ¿puedo hacerlo igual?</h3>' . "\n" . '<p>Sí. No necesitas experiencia ni poner voces: la app te guía frase a frase, con indicaciones de tono. Solo tienes que estar y narrar con tu hija o hijo.</p>' . "\n"
		. '<h3>¿Es malo el tiempo de pantalla para niñas y niños?</h3>' . "\n" . '<p>Aquí no hay pantalla para tu hija o hijo en ningún momento. El celular lo tienes tú y es tu guía para acompañar la actividad paso a paso; ella o él te escucha, te mira e imagina. Lo que la investigación señala como dañino —el consumo en solitario y pasivo— aquí simplemente no ocurre.</p>' . "\n"
		. '<h3>¿No es una pantalla más?</h3>' . "\n" . '<p>No. Aquí el celular es solo tuyo, y es tu guía para acompañar el momento paso a paso. Tu hija o hijo no toca la pantalla ni la mira en ningún momento: te escucha, imagina y te responde. Lo único que recibe es tu voz y tu presencia. No es más tiempo de pantalla para ella o para él: es más tiempo de familia.</p>' . "\n"
		. '<h3>¿Qué datos recogen de mi hija o hijo?</h3>' . "\n" . '<p>Los mínimos necesarios para personalizar la experiencia: su nombre (o apodo), su fecha de nacimiento, si es niña o niño, y sus preferencias y avance en las actividades. Usamos la fecha de nacimiento únicamente para adaptar el método a su etapa de crecimiento. No recogemos otros datos personales suyos y nunca los compartimos con terceros con fines comerciales.</p>' . "\n"
		. '<h3>¿Tengo que hacerlo todos los días durante diez meses?</h3>' . "\n" . '<p>A tu ritmo. El programa es de diez meses y recomendamos unas cinco noches por semana, pero no hay reloj ni culpa: una noche cuando puedas ya empieza a construir el hábito.</p>' . "\n"
		. '<h3>¿Sirve para más de una hija o hijo? ¿Y si queremos participar mamá y papá?</h3>' . "\n" . '<p>Sí a las dos cosas. Desde una misma cuenta puedes gestionar a varias hijas e hijos, entre los 4 y los 6 años. Y tanto la mamá como el papá pueden darse de alta y hacer las actividades: así los dos acompañan el proceso, cada uno a su manera.</p>' . "\n"
		. '<h3>¿Esto de verdad ayuda a mi hija o hijo?</h3>' . "\n" . '<p>El método está diseñado por madres y padres, docentes, psicopedagogos y especialistas en microlearning, y se apoya en la ciencia del desarrollo temprano. Lo esencial: fortalece el vínculo con tu hija o hijo y sus habilidades socioemocionales.</p>',
	),

	// 13. Llamada final.
	'cta_titulo'        => array( $t_cta, 'Título', 't', 'Aún eres el protagonista de su infancia' ),
	'cta_texto'         => array( $t_cta, 'Texto', 'p', 'Tu voz y tu presencia, para que se sienta importante. Eso es lo que le da seguridad y raíces. Y todo empieza con una decisión: la tuya.' ),
	'cta_boton_texto'   => array( $t_cta, 'Botón: texto', 't', $boton ),
	'cta_boton_url'     => array( $t_cta, 'Botón: enlace', 'u', $lista ),
);
