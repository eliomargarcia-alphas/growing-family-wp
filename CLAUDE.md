# CLAUDE.md — growing.family

Código propio del WordPress de https://growing.family (SiteGround, detrás de Cloudflare).
Producción en vivo: actuar con cuidado. Responder al usuario en español.

## Pendientes
- Lista viva de pendientes en el Claude Doc «Pendientes — Growing Family web»: https://claude.ai/artifact/FksnbLCZWARHyN82seUQtF
  (doc `778038ac-1872-4a33-b3b9-04e612dafd60`, cuerpo `d304cabf-885e`; se edita con el conector de Docs, no por web).
  Al terminar algo, marcarlo hecho ahí; si surge un pendiente nuevo, añadirlo como tarea en su sección.

## Antes de cualquier cambio: revisar git (varias sesiones trabajan a la vez)
Varias sesiones de Claude trabajan en paralelo sobre este repositorio, staging3 y producción. Antes de editar o desplegar:
1. `git pull` y `git status`: partir siempre del último `origin/main` y sin cambios ajenos a medias.
2. Ver qué tiene cada entorno: `ssh siteground 'cat ~/backups/deploys/LAST_DEPLOYED ~/backups/deploys-staging3/LAST_DEPLOYED'`
   y `git log --oneline <commit>..origin/main` para saber cuánto va cada uno por detrás.
3. `scripts/site.sh diff` (y `TARGET=staging3 scripts/site.sh diff`): detectar cambios hechos fuera de git.
   Ojo: `diff` compara con HEAD; si producción va atrasada, comparar con su `LAST_DEPLOYED` para saber si hay cambios ajenos.
4. **Producción puede ir muy por detrás de staging3.** Nunca desplegar `main` a producción sin que el usuario lo pida:
   arrastraría todo lo que solo estaba aprobado para staging3. Un arreglo urgente en producción se hace en una rama
   creada desde su `LAST_DEPLOYED` (git worktree), se despliega desde ahí y después se lleva a `main` con cherry-pick
   (ejemplo: rama `hotfix/prod-imagenes-v2`, 2026-10-29).
5. Si otra sesión dejó cambios sin commitear o el `diff` muestra algo inesperado: parar y preguntar, no sobrescribir.

## Qué hay en el repo
- `wp-content/themes/growingfamily2` — tema activo "Growing Family 2.0" (basado en Twenty Twenty).
- `wp-content/plugins/gwf-*` — 3 bloques propios.
- No se versiona: core, plugins de terceros, `uploads/`, `wp-config.php`, base de datos.
- `.gitattributes` tiene `* -text`: los archivos se guardan byte a byte igual que en el servidor. No cambiar finales de línea.

## Git
- Autoría en este repo: `Eliomar Garcia <eliomar.garcia@alphasremote.team>` (ya en `git config` local).
- Remoto: `github.com/eliomargarcia-alphas/growing-family-wp` (privado), rama `main`.

## Acceso al servidor
- SSH: alias `siteground` en `~/.ssh/config` → IP `34.174.211.179`, puerto `18765`, clave `~/.ssh/siteground_ed25519`.
  No usar `ssh.growing.family`: pasa por el proxy de Cloudflare y SSH hace timeout.
- WordPress: `~/www/growing.family/public_html`. Staging: `~/www/staging3.growing.family/public_html` (https://staging3.growing.family, copia de producción creada con la herramienta de SiteGround el 2026-10-23). WP-CLI disponible (`wp`).
- Backups: `~/backups/` (zips antiguos) y `~/backups/deploys/` (backups automáticos de cada deploy + `LAST_DEPLOYED`).
- WPVibe (conector MCP, plugin `vibe-ai`): para contenido (entradas, páginas, medios, REST). El sitio usa SeedProd:
  cargar `load_skill({ name: "seedprod" })` antes de editar páginas hechas con él.
  SiteGround Antibot puede desafiar peticiones directas a `/wp-json/`; el relay de WPVibe sí funciona.

## Flujo para cambios de código
1. `scripts/site.sh diff` — verificar que producción no se editó fuera de git. Si difiere: `scripts/site.sh pull`, revisar `git diff`, commitear.
2. Editar, commit, `git push`.
3. `scripts/site.sh deploy` — **pedir confirmación al usuario antes**. Hace backup remoto, sube HEAD, purga caché SG
   y se niega si hay cambios sin commitear o drift en producción. Se despliega directo a producción (decisión del usuario).
4. Si se editan archivos del tema vía WPVibe o por SSH directamente, después hacer `pull` + commit para no perderlos.

## Convenciones de rendimiento
- Imágenes de plantillas: usar la versión `*-opt.webp` (generada en el servidor con `cwebp -q 82`, a ~2x su
  tamaño en pantalla; el original queda junto a ella en uploads). Toda `<img>` lleva `width`/`height`;
  `loading="lazy" decoding="async"` bajo el pliegue, `fetchpriority="high"` en la imagen principal.
- `twentytwenty-*.min.css` lo genera SG Optimizer (Minify CSS) desde `style.css`: no se versiona ni se edita.
- Bootstrap: el tema imprime `assets/css/bootstrap-gwf.min.css` (solo clases usadas) **en línea** en el `<head>`. Si una plantilla nueva
  usa clases de Bootstrap que no estén ahí, regenerarlo desde `bootstrap.min.css`.
- Fuentes locales en `assets/fonts` (Open Sans variable + Cal Sans, subconjunto latin), declaradas en
  `gwf_self_hosted_fonts()`. No volver a enlazar Google Fonts ni Font Awesome.

- Plugins por página: `gwf_trim_plugin_assets()` en functions.php quita CSS/JS de plugins donde no se usan
  (ULike, Easy TOC, AddToAny, CF7 fuera de Contacto, Ajax Search Lite).
  AddToAny sí se carga en guías y cuentos (2026-11-26). Compartir en blog, guías y cuentos: `gwf_g_like( true )` (`inc/gwf-guias-view.php`)
  pinta «¿Te ha gustado…?» y «Compártelo con otra familia» en un bloque de dos columnas (apiladas en móvil) y oculta el bloque
  automático de AddToAny; nada de compartir en el panel lateral (lo alargaba y salía scroll). Las páginas ya **no cargan jQuery**:
  si una plantilla nueva lo necesita, encolarlo explícitamente (`wp_enqueue_script( 'jquery' )`).
  Si se añade un formulario CF7 en otra página, añadirla a la condición de `is_page( 'contacto-y-soporte' )`.
  Spam en el formulario de contacto (CF7 2060, 2026-12-14): campo trampa propio `gwf_web` (`gwf_cf7_honeypot_field/_check`, oculto con `.gwf-hp`;
  probado en producción: devuelve «spam» sin enviar correo) + Cloudflare Turnstile del módulo de CF7 (etiqueta `[turnstile]` antes del botón en el
  formulario de los dos entornos; claves en Contacto → Integración, las pega el usuario). El script de Turnstile solo se carga en Contacto y soporte.
- Mailchimp, audiencia de la lista de espera «Growing Family» (`13fb45b1fa`), 2026-12-14: `notify_on_subscribe` = support@growing.family
  (aviso por cada alta) y `double_optin` = true (antes vacío y false; cambiado con la API de Mailchimp for WP). El formulario de
  /lista-de-espera/ es el incrustado de Mailchimp y usa estos ajustes de la audiencia. MCP de Mailchimp añadido para la carpeta GWF
  (`claude mcp add --transport http mailchimp https://mcp.mailchimp.com/mcp`, ámbito local).

- Analítica: solo Google Analytics (gtag G-VDD509FKDM escrito en header.php). Jetpack Stats y Cloudflare
  Web Analytics están desactivados a propósito. Site Kit tiene Analytics conectado (informes en el escritorio) pero con
  «colocar el código» desactivado (`useSnippet: false` en `googlesitekit_analytics-4_settings`, 2026-10-26): su etiqueta GT-MR4NGBKC
  envía a la misma G-VDD509FKDM y con las dos se contaban las visitas doble. Copia del ajuste en `~/backups/sitekit-analytics-settings-*.json`. No duplicar la etiqueta.

- Caché (`.htaccess` raíz, **fuera del repo**; backups en `~/backups/htaccess-*.bak`): el bloque "Disable Cache"
  pone `Cache-Control: private` a todo. **No poner `Cache-Control: public` desde .htaccess**: lo probamos el
  2026-10-08 y la caché nginx de SiteGround (X-Proxy-Cache) guardó respuestas `304 Not Modified` y se las sirvió a
  todos los visitantes → imágenes rotas en todo el sitio. Se revirtió. Si se quiere caché de estáticos, hacerlo
  desde Cloudflare (Cache Rules) o con la opción de SG Optimizer, y probar con una petición condicional
  (If-None-Match) seguida de una normal: la normal debe devolver 200 con cuerpo.
- Google Analytics se carga en la primera interacción o 5 s tras `load` (snippet en header.php).
- Aviso de cookies (2026-11-30, staging3 y producción): plugin **Complianz** gratuito (no se versiona), criterio europeo (opt-in) para todas
  las visitas, sin cuenta en complianz.io (escaneo y cookiedatabase sin activar; servicios y cookies `_ga`/`_ga_*` declarados a mano).
  Consent Mode v2 (de pago en Complianz) lo hace nuestro snippet de header.php: `gtag('consent','default', denied)` + escucha
  `cmplz_fire_categories` (statistics → analytics_storage, marketing → ad_*). El `<script>` lleva `data-category="functional"` para que el
  bloqueador de Complianz no lo toque. Sin Complianz activo el snippet queda como antes.
  Complianz en es_ES siempre (2026-12-09): su es_CO apareció después, incompleta, de «usted» y con erratas; `gwf_complianz_es_file()`
  (filtros `load_translation_file` y `load_textdomain_mofile`) la cambia por la es_ES (`wp language plugin install complianz-gdpr es_ES` en cada entorno).
  Si el aviso vuelve al texto por defecto («Gestionar consentimiento»), restaurar la fila de `cmplz_cookiebanners` desde staging3 (pasó en producción entre el 30-11 y el 09-12, causa no aclarada).
  Página «Política de cookies» (`/politica-de-cookies/`, ID 2399 staging3 / 2356 producción, bloque `complianz/document`, plantilla legal),
  en «Legal» de los menús 54 y 55 y en el pie (`footer.php`, solo si la página existe). En esa página, sin Easy TOC y la finalidad en español
  (filtros en functions.php). Estilos del aviso: variables `--cmplz_*` al final de `style.css`. Textos del aviso: Complianz → Consent Banner → Texts.
  La configuración de producción se copió de staging3 con `wp eval-file` (opciones `cmplz_*` + tablas `cmplz_cookiebanners/services/cookies`).
  Backups: `~/backups/staging3-db-antes-cookies-20261130-200138.sql.gz`, `~/backups/db-antes-cookies-20261130-203736.sql.gz`.
- Revisión legal de Paola (2026-12-09): URL de la política de privacidad corregida a `/politica-de-privacidad/` (la antigua `/poltica-de-privacidad/`
  redirige con 301 en el bloque «GWF redirecciones» del `.htaccess` de los dos entornos); notas de borrador quitadas de Privacidad y Términos.
  Backups: `~/backups/db-antes-legal-paola-20261209-193211.sql.gz`, `~/backups/staging3-db-antes-legal-paola-20261209-193211.sql.gz` y los `.htaccess`.
  2.ª tanda (2026-12-10, staging3 y producción; script `legal2.php` idempotente): Política de cookies con texto propio (Paola) en vez del documento
  de Complianz (`cookie-statement = custom` + `cmplz_cookie-statement_custom_page`); pie con descargo corto (campo «aviso») + Contacto y soporte + «Configurar cookies» (`.gwf-cookie-settings` reabre el aviso con
  `cmplz_set_banner_status('show')`); Términos 11.1 (obligación de medios) + nota sobre referencias científicas; Privacidad: interés superior
  del menor y alcance «de habla hispana»; portada (datos del menor = fecha de nacimiento, como Soporte y Privacidad) y nota `.gwf-sci-note`
  tras las menciones a Harvard/Heckman (portada, Acerca de, La edad extraordinaria); Soporte: reembolsos sin perjuicio del retracto.
  Lista de espera (`page_listaespera.php`, formulario incrustado de Mailchimp): casilla obligatoria de privacidad comprobada en JS (sin name).
  La casilla opcional de novedades está pendiente (necesita grupo o etiqueta en Mailchimp). Los filtros `gwf_waitlist_*` de functions.php
  son para el formulario 673 de Mailchimp for WP, que hoy no se usa en ninguna página.
  Pendiente de confirmar con el equipo de la app antes de publicar (textos de Paola guardados en la conversación): aviso antes de cobrar,
  preaviso de cambios, cobro por el portal web, cuentas con dos adultos y plazos ARCO de 10/30 días hábiles. Correo privacidad@ aún no existe:
  los textos usan support@. Backup: `~/backups/db-antes-legal-paola-2-20261210-201304.sql.gz`.
  Correo de soporte **no visible** en la web (2026-12-14): Términos, Privacidad, Cookies y Contacto enlazan al formulario
  (`/contacto-y-soporte/#formulario`; en la página de contacto `#formulario`; para datos personales «tema «Privacidad»»). No volver a escribir
  support@ en textos públicos. Pie en un solo párrafo `.medical-disclaimer` (razón social, descargo, enlaces legales, Contacto y soporte,
  «Configurar cookies»), sin dirección: la dirección solo está en Privacidad y Términos. Script `sin-correo.php`; backups
  `~/backups/db-antes-sin-correo-20261214-192621.sql.gz` y `~/backups/staging3-db-antes-sin-correo-*.sql.gz`.

## Textos editables de las páginas de plantilla PHP (staging3 desde 2026-12-07, producción desde 2026-12-09)
- Portada, El método, Acerca de, La edad extraordinaria, Lista de espera y Contacto y soporte tenían el texto escrito en el PHP.
  `inc/gwf-page-texts.php` (sistema) + `inc/page-texts/<página>.php` (campos: clave => pestaña, etiqueta, tipo, texto original).
  Metadatos `gwf_pg_*` editados con ACF (grupo por plantilla, una pestaña por sección, `GWF_PT_TEMPLATES`). Vacío → texto original.
  En la plantilla: `gwf_pt()`, `gwf_pt_url()`, `gwf_pt_img()` / `gwf_pt_img_url()`, `gwf_pt_accordion()` (WYSIWYG: cada «Encabezado 3» = elemento).
  Formato en textos: `**negrita**`, `*cursiva*`, saltos de línea y HTML sencillo (b, i, strong, em, br, span, a).
  Esas páginas usan el editor clásico sin caja de contenido. La búsqueda mira también `gwf_pg_*`.
  Al pasar una página: comparar el HTML renderizado antes y después (`render-page.php` por SSH) y luego `wp eval 'gwf_pt_fill_all();'` en cada entorno.
- Staging3 (2026-12-07): las 6 páginas (portada a mano; el resto generado desde el texto original con un conversor: claves `sN_titulo_k`,
  `sN_texto_k`, `sN_sub_k`, `sN_boton_k(_url)`, `sN_imagen_k`, `sN_lista_k`). Formularios, migas e iconos siguen en el código.
  Comprobado: texto, imágenes y enlaces idénticos antes/después (las únicas diferencias de HTML: `<ul>` fuera de un `<p>` y un `;` del style).
  Backups: `~/backups/staging3-postmeta-antes-textos-portada-20261207-130313.sql.gz` y `…-textos-paginas-20261207-131347.sql.gz`.
- Pie: Apariencia → Textos del pie (opción `gwf_footer_texts`, `gwf_footer_text()`): frase, texto, título de enlaces, copyright y aviso legal.
  Los enlaces del pie siguen en `footer.php`.
- Producción (2026-12-09): desplegado (85c656a) y campos rellenados con `gwf_pt_fill_all()` (234 campos en las 6 páginas); comprobado igual
  que antes. Backup `~/backups/db-antes-textos-editables-20261209-142935.sql.gz` (postmeta + options).

## Blog (capa 5) — preparado, sin publicar
- URLs: entradas en `/blog/<slug>/`, categorías en `/blog/tema/<slug>/`, etiquetas en `/blog/etiqueta/<slug>/` (2026-10-22).
- Categorías = temas del mapa de preguntas (anexo A de la estrategia): 11 de las capas 2 y 3 + "Vivencias de crianza"
  (capa 5, ID 1, por defecto). Las 44 antiguas se borraron; qué tenía cada borrador está en
  `~/backups/borradores-categorias-antes-20261022.csv`. Yoast `company_name` = "Growing Family".
- Producción: página "Blog" (ID 133) y las 52 entradas en **borrador**, sin Blog en el menú. Staging3 (2026-10-28): página Blog publicada y en los dos menús.
- Vídeos del blog (staging3, 2026-10-28): página `/videos/` (ID 2339, plantilla «Vídeos» `templates/template-videos.php`) con el feed del
  plugin Feeds for YouTube Pro: `[youtube-feed feed=3]`. El feed 3 es una **muestra temporal** (canal UNICEF en español,
  `UCt6zKuXhnBMfJKjLYTz-UmA`) porque el canal propio (@growingfamilyacademy, feed 2) está vacío: cuando tenga vídeos, cambiar el
  shortcode de la página a `feed=2` (o editar el feed). Copia de la tabla de feeds en `~/backups/staging3-sby-feeds-*.sql`.
  Menú: Blog → Entradas (/blog/) y Vídeos; migas Inicio › Blog › Vídeos (`gwf_videos_breadcrumb()`).
- Single de entrada: `single-post.php` (diseño de guías: ficha lateral, puente `.gwf-g-bridge`, «¿Te ha gustado…?» y relacionados) para **todas** las entradas,
  aunque tengan una plantilla antigua asignada (`gwf_post_single_template()` en `inc/gwf-blog.php`). Firma: redactor con ficha o «Equipo editorial Growing Family» enlazado al comité.
- `inc/gwf-blog.php`: firma pública sin email (fallback "Equipo Growing Family"; también en Yoast meta author y schema),
  enlace de autoría = campo "Sitio web" del usuario **solo si es una URL de growing.family**, archivos de autor
  redirigidos a la portada, noindex en etiquetas y categorías vacías, campos ACF del puente (guía relacionada y
  método) y WebP: sirve `<imagen>.jpg.webp` en el HTML si existe junto al original (Open Graph sigue en JPG).
- WebP de las imágenes de los borradores generados el 2026-10-22 (lista en `~/backups/blog-webp-lista.txt`).
  Para imágenes nuevas: `cwebp -q 80 -m 6 -metadata none archivo.jpg -o archivo.jpg.webp` (todos sus tamaños).
- Backups previos: `~/backups/db-antes-blog-20261022-*.sql.gz`, `borradores-categorias-antes-20261022.csv`.

## Staging3
- Protegido con contraseña (URLs protegidas de SiteGround: todo responde 401 sin credenciales; las credenciales las
  guarda el usuario, no se usan ni se copian aquí). DNS en Cloudflare con proxy.
- Sin indexar: `blog_public=0` + cabecera `X-Robots-Tag: noindex, nofollow, noarchive` en su `.htaccess`
  (bloque "GWF staging noindex"). Google Analytics solo se imprime si `home_url()` es growing.family (header.php).
- Plugins desactivados a propósito en staging3 (2026-10-23, para no dar errores en el admin): Jetpack, Site Kit y Coming Soon Page.
- Desplegar ahí: `TARGET=staging3 scripts/site.sh deploy` (backups en `~/backups/deploys-staging3/`).
  Ojo: la base de datos de staging3 es independiente; los cambios por WP-CLI hay que repetirlos o probarlos primero ahí.

## Guías (plugin gwf-guias) — activo en producción desde 2026-11-23 (sin enlace en los menús)
- Producción (2026-11-23): gwf-guias activo; guía de problema 2328 «[PRUEBA] Berrinches…» en **borrador** (copiada de staging3 2307,
  autor `equipo-editorial`, revisor el comité, sin fecha de revisión). Sin «Guías» en los menús 54 y 55 (no añadir hasta que se pida).
  Backup previo: `~/backups/db-antes-guias-20261123-193259.sql.gz`. /guias/ y /desarrollo/ llevan noindex mientras no haya nada publicado.
- Revisor = **Comité editorial Growing Family**: usuario `comite-editorial` (ID 5 en producción, 7 en staging3; rol Revisor experto,
  sin contraseña conocida, correo `.invalid`) con la meta `gwf_revisor_organizacion = 1`. Los editores lo eligen en «Revisado por» y ponen
  la fecha a mano. En el schema es la Organization `#/schema/comite-editorial` (no Person) en guías, pilares, cuentos y actividades
  (`gwf_guias_is_org_reviewer()`); su «ficha» es la página /comite-editorial/ si está publicada (en producción todavía no existe).
- Plan: «Plan de implementación de guías en WordPress». Hechas las etapas 1 a 8 (2026-10-26): base, regla de publicación, plantilla de guía de problema, vídeo con `VideoObject` (includes/schema.php), plantilla del pilar (`single-desarrollo.php`), listados y SEO.
- Etapa 8 (GA4, en `assets/js/gwf-guias.js`): `gwf_puente_click`, `gwf_cuando_consultar_click` (`ubicacion`), `gwf_video_inicio`, `gwf_video_75`
  (API de YouTube solo tras pulsar) y `gwf_cuento_click` (espera `data-gwf-cuento`). Todos con `guia_origen` y `tipo_contenido` (data-* del `<main>`).
  Sin gtag (staging) van a `dataLayer`; `?gwf_debug=1` los escribe en la consola.
- Etapa 7: `includes/schema.php` añade Article (autor «Equipo editorial Growing Family» como organización), la persona revisora (Person) y
  `reviewedBy` + `lastReviewed` en el WebPage (en schema.org son de WebPage, no de Article); fechas modificadas = fecha de revisión.
  `includes/seo.php`: title «<pregunta> | Growing Family» (solo la pregunta si pasa de 60) y description desde respuesta/definición (155), salvo valores propios en Yoast.
  `includes/admin.php`: columna «Enlazado», aviso de guías sin pilar y filtro `?gwf_huerfanas=1`. El pilar lista también las guías que lo eligieron (`gwf_guias_pillar_guides()`).
- Plantilla `single-guia.php` + `assets/css/gwf-guias.css` + `assets/js/gwf-guias.js` (solo en guías). La columna
  principal es un `<div>`, no `<article>`: las reglas antiguas del blog `.single article h2/p` (con !important) la romperían.
  En guías `overflow-x: clip` en html/body (el `hidden` del tema rompe el panel sticky). SG Optimizer genera
  `gwf-guias.min.css` (ignorado en git y en el control de cambios de site.sh).
- Listados (etapa 6, `includes/listings.php` + `template-parts/gwf-listado.php`): /guias/, /guias/tema/x/, /guias/edad/x/,
  /desarrollo/, /desarrollo/tema/x/, /desarrollo/edad/x/. Orden Destacado (`gwf_destacado`) → «me gusta» (tabla `{prefix}ulike_meta`,
  `count_distinct_like`) → fecha; 12 por página; noindex con < 3 guías y en /edad/x/ a secas. Diseño del listado del blog (`.blog-card`: tema principal y «me gusta» de WP ULike sobre la foto, «Leer más»; filtros en columna izquierda ≥ 1200px y chips debajo).
- Piezas comunes de las dos plantillas en `inc/gwf-guias-view.php` (reloj, tarjetas con imagen destacada, revisor, autoría, fuentes, «me gusta», puente).
  Puente al método: `gwf_g_bridge( $texto )` en guías, pilares, actividades, cuentos y blog (azul claro, «Hazlo parte de cada noche»,
  10 minutos · Antes de dormir · En familia, «Conoce el método» y la app en `assets/images/gwf-app-metodo.webp`). Fichas: `gwf_g_fact()`. Gran tema se asigna también a guías: el pilar de un tema lista sus guías; el de edad, las de su edad (`gwf_guias_down_links()`).
- Contenido de prueba en staging3 (todo «[PRUEBA]»): guías 2307 (berrinches, con vídeo y desacuerdo) y 2309
  (no me hace caso, sin opcionales) y pilar 2305 (desarrollo, 4 años). Fuentes en example.org.
- Ver staging3 sin iniciar sesión: renderizar por SSH con `wp eval` (query_posts + include de la plantilla) y servir
  el HTML en local con los assets del tema copiados por SSH.
- Tipos `guia` (/guias/) y `desarrollo` (/desarrollo/); taxonomías `edad` (/edad/), `tema` (/guias/tema/, temas de la
  capa 2 del mapa) y `gran_tema` (/desarrollo/tema/). Permisos propios `*_guias`; rol `gwf_revisor` (no publica).
- Editor clásico a propósito: los campos ACF y la regla de publicación viajan en el mismo envío.
- Sin ACF PRO: las listas (`gwf_pasos`, `gwf_evitar`, `gwf_fuentes`, `gwf_hitos`) son texto «a | b» por líneas.
  Leerlas siempre con `gwf_guias_items()`; con PRO pasan a repetidores con el mismo nombre (falta migrar y crear subcampos).
- Títulos de las secciones 3 a 9 de la guía de problema editables (2026-11-23): campos `gwf_titulo_*` con el título por defecto ya escrito;
  vacíos o iguales al de por defecto → `GWF_GUIAS_SECTION_TITLES` (`includes/template-tags.php`). Plantilla e índice usan
  `gwf_guias_section_title()` / `gwf_guias_toc_label()` (el índice usa la versión corta mientras el título sea el de por defecto).
  Solo los títulos propios cuentan en la huella de revisión. «Cuándo consultar» va al final, tras «Cómo sostenerlo» (2026-11-24, como en el documento de cada guía);
  el bloque 8 se titula
  «¿Y si en casa cada adulto responde distinto?».
- Bloques opcionales que solo se rellenan si el texto de la guía los trae (2026-11-23, plugin 0.4.0): `gwf_si_no_funciona`
  (5b, tras los pasos), `gwf_sostener` (9b, tras el cuento; está en la Estrategia v1.6) y `gwf_secciones_extra` (WYSIWYG,
  grupo compartido con `desarrollo`): cada «Encabezado 2» abre un bloque propio con entrada en el índice
  (`gwf_guias_extra_sections()`); en la guía de problema van tras el bloque 8, en el pilar tras «Cómo lo trabajamos».
  Nunca pegar secciones sin título dentro del texto del editor. Los tres solo entran en la huella de revisión si tienen texto.
- Formato del documento (2026-11-24, plugin 0.5.0): los textos de bloque (`gwf_ya_intentaste`, `gwf_si_no_funciona`,
  `gwf_cuando_consultar`, `gwf_desacuerdo`, `gwf_sostener`, `gwf_curriculo`) son WYSIWYG «basic» (negrita, listas, enlaces) y se
  pintan con `gwf_guias_rich()` (el texto plano antiguo se ve igual). Los elementos de `gwf_pasos` y `gwf_evitar` admiten negrita
  en línea (`<strong>` o `**texto**`, `gwf_guias_inline()`). Textos opcionales alrededor de las listas: `gwf_pasos_intro`,
  `gwf_pasos_nota` y `gwf_evitar_nota` (solo en la huella si tienen texto). «Por qué pasa a esta edad» lleva su título como H2
  (`.gwf-g-body-title`); los «Encabezado 2» del editor se ven como subtítulos.
- Regla: `gwf_guias_check()` (revisor, fecha, 2 fuentes y bloques obligatorios). Sin cumplirla → «Pendiente de revisión»
  (o 400 por REST). Aprobación del revisor guarda nombre, fecha y `_gwf_hash_revisado`.
- Fichas del equipo (2026-10-27, `includes/people.php` + `author.php` + `template-parts/gwf-persona.php`): `/equipo/<user_nicename>/` para
  revisores y redactores únicos. Campos en el perfil de cualquier usuario: Ficha pública, Rol (revisa / redacta / ambos), Comité, cargo, foto,
  formación («Título | Institución | Año»), experiencia, temas, enlaces («Texto | URL»). Sin ficha pública el archivo de autor redirige a la portada.
  La consulta lista lo que revisa (`gwf_revisado_por`) y/o firma (autor). Firma: guías y pilares muestran el autor (enlazado si es redactor con ficha);
  el blog solo muestra «Escrito por» si lo firma un redactor con ficha. Schema: Person `#/schema/person/equipo-<id>` + ProfilePage y migas propias
  (Yoast no las genera para quien no tiene entradas). Comité y política editorial se enlazan solos porque esas páginas existen.
- Comité editorial (2026-10-27): página `/comite-editorial/` (ID 2326 en staging3) con la plantilla `templates/template-comite.php`
  (Template Name «Comité editorial») + `includes/committee.php`. Miembros = usuarios con «Miembro del comité», agrupados por el campo
  «Área del comité» (Revisión clínica, Pedagogía, Redacción y producción, Fundador); textos de los bloques = campos de la página.
  Schema AboutPage + Organization `#/schema/comite-editorial` con `member`. Botones de empresa (`/acerca-de/empresa/`, ID 2324),
  política editorial (`/politica-editorial/`, ID 2325) y método solo si la página existe. Las tres páginas son de staging3, con textos borrador.
  Producción (2026-12-02): copiadas de staging3 **en borrador** (autor equipo-editorial): empresa 2360, política editorial 2361,
  testimonios 2362 (/acerca-de/testimonios/) y comité 2363 (su «Página de empresa» apunta a 2360). Backup `~/backups/db-antes-paginas-borrador-20261202-140840.sql.gz`.
  Al publicarlas se activan solos los enlaces (testimonios bajo el carrusel de la portada, botones del comité y de la política).
- Usuarios de prueba en staging3: `prueba-revisora` (rol Revisor experto, ficha pública, comité), `prueba-redactor` (autor, ficha pública, redacta;
  autor de la guía 2309, antes era `equipo-editorial`) y `equipo-editorial` (editor), sin contraseña conocida.

## Actividades (plugin gwf-actividades) — activo solo en staging3 (2026-10-27)
- Plugin propio, independiente de gwf-guias (si está activo comparte la Edad, el pilar y la ficha del revisor). `site.sh` lo despliega;
  en producción no está activado.
- Tipo `actividad` en `/actividades/<slug>/`; taxonomías Edad y «Qué trabaja» (`trabaja`, `/actividades/trabaja/x/`); listados
  `/actividades/`, `/actividades/edad/x/` con las mismas piezas que guías y blog. Plantillas `single-actividad.php`,
  `archive-actividad.php`, `taxonomy-trabaja.php`, `template-parts/gwf-listado-actividades.php`; `taxonomy-edad.php` elige según el tipo.
- Campos sin ACF PRO: pasos «Título | Texto | Para ti» por líneas + 8 imágenes de paso, materiales por líneas, imprimible (PDF), por qué + fuente.
- Imprimible: formulario → `admin-post.php?action=gwf_act_imprimible` → alta en la lista de Mailchimp de la lista de espera (`13fb45b1fa`)
  con la etiqueta `actividad-<slug>` y el interés de compromiso `2ca320de4b`, vía el plugin Mailchimp for WP. **Solo escribe en Mailchimp
  si `home_url` es growing.family** (en staging se registra en el log; forzar con la constante `GWF_ACT_MAILCHIMP_LIVE`).
  WordPress envía el correo con el enlace firmado `?gwf_imprimible=<id>&k=<firma>`, que sirve el PDF con `X-Robots-Tag: noindex`.
- GA4: `gwf_imprimible_envio` (con `compromiso`). Schema: Article sin HowTo. Prueba en staging3: actividad 2328 y PDF 2327, todo «[PRUEBA]».

## Cuentos (plugin gwf-cuentos) — en producción desde 2026-11-20 (staging3 desde 2026-10-29)
- Producción (2026-11-26, plugin 2.0.1): cuentos 2346 «Ana y la música de las hojas» (imágenes 2343–2345) y 2350 «Max y la Piedra de la Alegría»
  (imágenes 2347–2349), un solo protagonista cada uno, autor `equipo-editorial` (ID 4, rol Editor, sin contraseña conocida), copiados de staging3 (2397 y 2398).
  «Cuentos» en los menús 54 (ítem 2351, `nav-link`) y 55 (ítem 2352, `drawer-link`), justo después de «Guías» / «Guías de problema».
  El cuento 1.0 «{Ana|Max} y la Piedra de la Alegría» (2315 y su copia 2329) está en la papelera; su URL `/cuentos/la-piedra-de-la-alegria/`
  redirige (301) al de Max con un bloque «GWF redirecciones» en el `.htaccess` raíz (fuera del repo; backup `~/backups/htaccess-20261126-142102-antes-redir-cuento.bak`).
  Backups: `~/backups/db-antes-cuentos-20261120-194040.sql.gz` (1.0) y `~/backups/db-antes-cuentos-2-0-20261126-141936.sql.gz` (2.0).
- «Próximo Estreno» (tarjeta + modal de aviso del listado) solo se muestra si el host contiene «staging» (`$gwf_show_soon`).
- **GWF Cuentos 2.0** (2.0.1 en `main`, staging3 y producción desde 2026-11-26; la 1.0 = 0.2.0 queda en la etiqueta git `gwf-cuentos-1.0`).
  La 2.0.1 quita el icono de tono de los párrafos (se confundía con un emoji); los estilos `is-style-gwf-tono-*` siguen en el editor sin efecto visible.
 
  cada cuento es de Ana, de Max o de los dos con selector. Campo `gwf_cue_selector` (true_false, por defecto 0) junto a `gwf_cue_protagonista`.
  `gwf_cue_has_selector()`, `gwf_cue_protagonist_names()`, `gwf_cue_post_variants()` (sin selector, variantes resueltas y sin spans).
  Sin selector: sin botones, sin portada alternativa, `data-selector="0"` en el `<main>` (el JS no aplica `?con=` ni la preferencia),
  tarjeta «Para leer con: <nombre>», `character` solo su protagonista y «Otro cuento» prefiere el mismo protagonista.
  Migración al cambiar de versión (`gwf_cue_migrate_selector()`): los cuentos sin el campo vienen de la 1.0 → `gwf_cue_selector = 1`.
  Para el live basta con desplegar (plugin + tema). El tema usa `function_exists` y funciona también con la 1.0.
  En staging3 hay una copia desactivada `wp-content/plugins/gwf-cuentos-1-0/` («GWF Cuentos 1.0 (archivada)», fuera de `site.sh`):
  no activarla a la vez que la 2.0 (mismas funciones). Prueba: cuento 2387 «[PRUEBA] … (solo Max)».
- Indexación (2.0.2, 2026-11-27): /cuentos/ y /cuentos/emocion|situacion|para-contar|edad/x/ se indexan desde el primer cuento;
  noindex solo vacíos y en búsquedas (`gwf_cue_listing_robots()`).
- Fuentes del cuento opcionales. Variantes `{Ana | Max}` con espacios se aceptan (se recortan); el H1 cambia con el selector.
- Subir cuentos: prompt para editores en `GWF/prompt-subir-cuento-wpvibe.md` (WPVibe solo funciona en el live; en staging3, por SSH).
- Plan: «Plan de implementación de cuentos en WordPress — Recorrido enfocado» (docx en la carpeta GWF; wireframes `wireframes/cuento-enfocado-*`).
  Etapa 1 hecha: tipo `cuento` (`/cuentos/<slug>/`, editor de bloques), taxonomías Edad (compartida), `emocion`, `situacion`, `para_contar`
  (`/cuentos/emocion/x/`…), campos ACF, Cuentos → Ajustes (recomendaciones del espacio, «Cómo contarlo» por defecto, puente).
- Sin ACF PRO: cada página del cuento = bloques entre dos «Salto de página» (`gwf_cue_pages()`); notas de lectura = estilos de párrafo
  `is-style-gwf-pregunta` y `is-style-gwf-tono-{alegre,sorpresa,susurro,grito,triste}`; imágenes `is-style-gwf-solo-ana` / `-solo-max`
  (sin estilo = para los dos). Los estilos se registran en JS solo en el editor de cuentos. Fuentes «Título | Organismo | URL» por líneas.
- `{Ana|Max}` / `{asustada|asustado}`: `gwf_cue_variants()` deja la versión del protagonista por defecto y las dos en `data-ana`/`data-max`
  (solo en el texto visible; en atributos queda la de por defecto). Minutos: campo o palabras / 90.
- Recorrido (etapas 3 a 7, `single-cuento.php` + `assets/js/gwf-cuentos.js`): página del cuento con selector Ana/Max (`gwf_cuento_prota`),
  «Antes de empezar» (`<dialog id="como-contarlo">`, una vez: `gwf_cuento_antes_visto`), modo lectura (`<dialog id="gwf-cue-reader">`, mueve el
  mismo `#leer`; `#leer`, `#pagina-n`, `#fin`), modo nocturno (`.is-night`, `gwf_cuento_noche`, propuesto con `prefers-color-scheme: dark`,
  Wake Lock) y pantalla final (`.gwf-cue-end`; el «me gusta» de WP ULike se mueve allí). GA4: `cuento_*` (ver el doc de pendientes).
  Lectura como libro sobre la mesa: fondo `--r-desk` azul muy claro, tarjeta `.gwf-cue-r-book` con hojas debajo (sombras), cinta
  `.gwf-cue-r-ribbon` con la página, título en la página 1 (`.gwf-cue-page-title`). `gwf_cue_pages()` devuelve `art` (bloques Imagen y
  Galería) y `text`: en escritorio ≥ 900px, dos columnas con lomo; en móvil, ilustración arriba. Paso de página `is-enter-next|prev`.
- Listados (etapa 8, `includes/listings.php` + `template-parts/gwf-listado-cuentos.php`): /cuentos/, /cuentos/emocion|situacion|para-contar/x/,
  /cuentos/edad/x/. Destacado (`gwf_cue_destacado`) → «me gusta» → fecha; 12 por página; filtros Emoción, Situación y Edad.
- SEO y conexión (etapa 9): `includes/schema.php` (title «<título> | Growing Family» ≤ 60, descripción desde extracto o «Así empieza»,
  Article con `character` Ana y Max, `timeRequired`, autor = equipo editorial → comité, o el redactor con ficha; reviewedBy si requiere firma)
  y `includes/links.php`: la relación vive en el cuento (`gwf_cue_guia`, `gwf_cue_pilar`). `gwf_cue_for_guide()` → bloque 9 de la guía
  (`#cuento`, `data-gwf-cuento` → `gwf_cuento_click`), `gwf_cue_for_pillar()` → «Cuentos · edad» del pilar, `gwf_cue_for_activity()` → actividad
  (misma edad). Columnas «Enlazado» en Cuentos y Guías. «Cuentos» en los menús 54 y 55 de staging3.
- Prueba en staging3: cuentos 2343 (celos, Ana, 4 páginas con notas, tonos e imágenes por protagonista) y 2344 (miedo, Max, 3 páginas; también 5 años para probar «otro cuento»).
- `site.sh`: una carpeta nueva copiada a mano al servidor e idéntica a HEAD ya no bloquea el deploy (primer deploy de un plugin).

## Seguridad de los plugins (revisión 2026-11-04)
- Campos con autoridad: la ficha del equipo y el área del comité (perfil) solo los editan administradores (`edit_users`);
  «Revisado por» y su fecha (guías, cuentos, actividades) solo editores y administradores (`edit_others_posts`). Se ocultan
  con `acf/prepare_field` y se quitan de `$_POST['acf']` en `acf/save_post` prioridad 1 (`gwf-guias/includes/security.php`,
  y al final de `fields.php` en cuentos y actividades). El revisor experto firma con «Aprobar revisión».
- Imprimible: el PDF no sale en `/wp-json/wp/v2/media` (anónimos); límites 5/h por IP, 3/día por correo, 60/h en total;
  el log guarda el correo enmascarado. El formulario no lleva nonce a propósito (páginas en caché).
- Al tocar plantillas: escapar todo (`esc_html`, `esc_attr`, `esc_url`, `wp_kses_post`); en JS, `textContent`, nunca `innerHTML` con datos.

## Navegación (2026-11-04)
- «Lista de Espera» como botón al final del menú en los dos entornos (producción desde 2026-11-26): ítem 2081 del menú 54 con `nav-link nav-cta`
  e ítem 2079 del menú 55 con `drawer-link drawer-cta` (backup `~/backups/db-antes-menu-cta-20261126-210711.sql.gz`).
  Menú móvil de producción (2026-11-26): «Acerca de» (2027, con el hijo nuevo 2353 «Acerca de Growing Family») y «Legal» (2354, `#`)
  agrupados como en staging3 (backup `~/backups/db-antes-menu-movil-grupos-20261126-210942.sql.gz`).
- Móvil: menú 55 con padres Acerca de, Guías, Blog y Legal (los despliega `gwf-main.js`, el padre no navega) y «Lista de Espera»
  con la clase `drawer-cta` (botón al final). Panel con scroll propio y bloqueo real del scroll de la página (`lockScroll`).
- Búsqueda: `<dialog id="gwf-search">` en `header.php` (búsqueda normal de WordPress, `?s=`), abierto con `[data-gwf-search]`:
  lupa junto a la hamburguesa (móvil) y al final del menú 54 (escritorio).
- Resultados: `search.php` + `inc/gwf-search.php` (cuentos, guías y pilares, actividades y blog; `?tipo=cuentos|guias|actividades|blog`;
  12 por página; sin las categorías ocultas del blog). Formulario único `template-parts/gwf-buscador.php`. Ajax Search Lite sustituía
  los resultados de la búsqueda principal (salían vacíos): `gwf_search_query()` le quita ese filtro (en staging3 ya está desactivado).
  Busca también en los campos de `GWF_SEARCH_META_KEYS` (guías, pilares, actividades, cuentos, comité, descripción de Yoast) y en los
  nombres de términos (`GWF_SEARCH_TAXONOMIES`) con `posts_search` (`gwf_search_where`). Incluye páginas (`?tipo=paginas`); fuera
  portada, página del blog y lo marcado noindex en Yoast. Al crear un campo de texto nuevo, añadirlo a `GWF_SEARCH_META_KEYS`.
- Sugerencias mientras se escribe: `admin-ajax.php?action=gwf_buscar&s=` (`gwf_search_suggest`, 6 primeras de la misma búsqueda,
  caché de 10 min con versión `gwf_search_version` que cambia al guardar contenido) + `initSuggest()` en `gwf-main.js` sobre
  `form[data-gwf-suggest]`. Solo texto (tipo + título). Fuera de la búsqueda: legales, comité y política editorial (`GWF_SEARCH_HIDDEN_PAGES`).

## Diseño
- Paleta: solo los azules de la marca (`--color-navy`, azul claro `#eaf2fd`, `--color-sky*`). **Nada de naranja ni beige**: en los
  wireframes el naranja solo resaltaba cosas del boceto.

## Reglas
- Backup antes de tocar cualquier archivo del servidor fuera del script; confirmar antes de borrar o sobrescribir.
- Nunca commitear ni mostrar secretos (`wp-config.php`, claves, Application Passwords).
- Tras cambios de CSS/JS/PHP, la caché (SG Optimizer + Cloudflare) puede servir la versión vieja: `wp sg purge`.
