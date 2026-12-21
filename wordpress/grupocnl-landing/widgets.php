<?php
/**
 * Bloques de Elementor de la portada de Grupo CNL.
 * Cada bloque imprime el mismo HTML del diseño original; los campos son los textos, imágenes y listas.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function cnl_widget_classes() {
	return array( 'CNL_W_Header', 'CNL_W_Hero', 'CNL_W_About', 'CNL_W_Services', 'CNL_W_Works', 'CNL_W_Meet', 'CNL_W_Boards', 'CNL_W_Contact', 'CNL_W_Footer' );
}

abstract class CNL_W_Base extends \Elementor\Widget_Base {

	const NOTE_EM = 'Lo que va entre *asteriscos* sale en naranja.';
	const MSG_GEN = 'Hola, quiero coordinar una reunión con Grupo CNL.';
	const MSG_INFO = 'Hola, solicito información sobre :';

	public function get_categories() {
		return array( 'grupo-cnl' );
	}
	public function get_icon() {
		return 'eicon-site-identity';
	}
	public function get_keywords() {
		return array( 'cnl', 'grupo cnl' );
	}
	protected function is_dynamic_content(): bool {
		return true;
	}

	/* --- Atajos para declarar campos --- */
	protected function sec( $id, $label ) {
		$this->start_controls_section( $id, array( 'label' => $label, 'tab' => \Elementor\Controls_Manager::TAB_CONTENT ) );
	}
	protected function t( $id, $label, $default, $desc = '' ) {
		$this->add_control( $id, array( 'label' => $label, 'type' => \Elementor\Controls_Manager::TEXT, 'default' => $default, 'label_block' => true, 'description' => $desc ) );
	}
	protected function ta( $id, $label, $default, $desc = '' ) {
		$this->add_control( $id, array( 'label' => $label, 'type' => \Elementor\Controls_Manager::TEXTAREA, 'default' => $default, 'rows' => 5, 'description' => $desc ) );
	}
	protected function img( $id, $label, $file ) {
		$this->add_control( $id, array( 'label' => $label, 'type' => \Elementor\Controls_Manager::MEDIA, 'default' => array( 'url' => cnl_asset( 'img/' . $file ) ) ) );
	}
	protected function rep( $id, $label, $fields, $defaults, $title ) {
		$r = new \Elementor\Repeater();
		foreach ( $fields as $fid => $flabel ) {
			$r->add_control( $fid, array( 'label' => $flabel, 'type' => \Elementor\Controls_Manager::TEXT, 'default' => '', 'label_block' => true ) );
		}
		$this->add_control( $id, array( 'label' => $label, 'type' => \Elementor\Controls_Manager::REPEATER, 'fields' => $r->get_controls(), 'default' => $defaults, 'title_field' => '{{{ ' . $title . ' }}}' ) );
	}
	protected function meet_fields( $msg ) {
		$this->sec( 'sec_meet', 'Botón de reunión' );
		$this->t( 'meet_text', 'Texto del botón', 'Agendar reunión' );
		$this->ta( 'meet_msg', 'Mensaje que se abre en WhatsApp', $msg );
		$this->end_controls_section();
	}

	/* --- Atajos para imprimir --- */
	protected function src( $s, $key, $file ) {
		$url = ( isset( $s[ $key ]['url'] ) && $s[ $key ]['url'] ) ? $s[ $key ]['url'] : cnl_asset( 'img/' . $file );
		return esc_url( $url );
	}
	protected function v( $s, $key ) {
		return isset( $s[ $key ] ) ? (string) $s[ $key ] : '';
	}
	protected function items( $s, $key ) {
		return ( isset( $s[ $key ] ) && is_array( $s[ $key ] ) ) ? $s[ $key ] : array();
	}
	protected function meet_btn( $s, $class ) {
		return '<a class="btn ' . esc_attr( $class ) . ' btn--meet" href="' . esc_url( cnl_wa( $this->v( $s, 'meet_msg' ) ) ) . '" target="_blank" rel="noopener"><span>' . esc_html( $this->v( $s, 'meet_text' ) ) . '</span>' . cnl_icon( 'wa' ) . '</a>';
	}
	protected function eyebrow( $text, $light, $attr = 'data-reveal' ) {
		return '<p class="eyebrow' . ( $light ? ' eyebrow--light' : '' ) . '" ' . $attr . '><span class="eyebrow__dot"></span>' . esc_html( $text ) . '</p>';
	}

	protected function render() {
		try {
			$this->out( $this->get_settings_for_display() );
		} catch ( \Throwable $e ) {
			if ( current_user_can( 'manage_options' ) ) {
				echo '<p style="padding:20px;color:#b00">' . esc_html( $e->getMessage() ) . '</p>';
			}
		}
	}
	abstract protected function out( $s );
}

/* ============ Encabezado ============ */
class CNL_W_Header extends CNL_W_Base {
	public function get_name() {
		return 'cnl-header';
	}
	public function get_title() {
		return 'CNL · Encabezado y menú';
	}
	protected function register_controls() {
		$this->sec( 'sec_main', 'Menú' );
		$this->img( 'logo', 'Logo', 'logo.png' );
		$this->rep(
			'nav',
			'Enlaces del menú',
			array( 'text' => 'Texto', 'link' => 'Enlace (ej.: #servicios)' ),
			array(
				array( 'text' => 'Home', 'link' => '#home' ),
				array( 'text' => 'Nosotros', 'link' => '#nosotros' ),
				array( 'text' => 'Servicios', 'link' => '#servicios' ),
				array( 'text' => 'Ejecución y supervisión', 'link' => '#ejecucion-supervision' ),
				array( 'text' => 'Tableros', 'link' => '#tableros' ),
				array( 'text' => 'Contacto', 'link' => '#contacto' ),
			),
			'text'
		);
		$this->t( 'cta_text', 'Texto del botón', 'Pedir presupuesto' );
		$this->ta( 'cta_msg', 'Mensaje que se abre en WhatsApp', self::MSG_INFO );
		$this->end_controls_section();
		$this->meet_fields( self::MSG_GEN );
	}
	protected function out( $s ) {
		$wa  = esc_url( cnl_wa( $this->v( $s, 'cta_msg' ) ) );
		$cta = esc_html( $this->v( $s, 'cta_text' ) );
		?>
		<a class="skip" href="#home">Saltar al contenido</a>
		<div class="topbar">
			<div class="wrap topbar__in">
				<div class="topbar__group">
					<span class="topbar__item"><?php echo cnl_icon( 'pin' ) . esc_html( cnl_opt( 'address' ) ); ?></span>
					<a class="topbar__item" href="tel:<?php echo esc_attr( cnl_opt( 'tel_link' ) ); ?>"><?php echo cnl_icon( 'phone' ) . esc_html( cnl_opt( 'tel_show' ) ); ?></a>
				</div>
				<div class="topbar__group">
					<a class="topbar__item topbar__mail" href="mailto:<?php echo esc_attr( cnl_opt( 'mail' ) ); ?>"><?php echo cnl_icon( 'mail' ) . esc_html( cnl_opt( 'mail' ) ); ?></a>
					<a class="topbar__wa" href="<?php echo $wa; ?>" target="_blank" rel="noopener" aria-label="WhatsApp"><?php echo cnl_icon( 'wa' ); ?></a>
				</div>
			</div>
		</div>
		<header class="nav" id="nav">
			<div class="wrap nav__in">
				<a class="nav__logo" href="#home" aria-label="Grupo CNL – Inicio"><img src="<?php echo $this->src( $s, 'logo', 'logo.png' ); ?>" alt="Grupo CNL – Mantenimiento y servicios eléctricos"></a>
				<nav class="nav__links" aria-label="Principal">
					<?php foreach ( $this->items( $s, 'nav' ) as $it ) : ?>
						<a href="<?php echo esc_url( $it['link'] ); ?>"><?php echo esc_html( $it['text'] ); ?></a>
					<?php endforeach; ?>
				</nav>
				<a class="btn btn--blue btn--sm nav__cta" href="<?php echo $wa; ?>" target="_blank" rel="noopener"><span><?php echo $cta; ?></span><?php echo cnl_icon( 'arrow' ); ?></a>
				<button class="nav__burger" id="burger" aria-label="Abrir menú" aria-expanded="false" aria-controls="menu"><span></span><span></span></button>
			</div>
			<div class="nav__progress"><span id="progress"></span></div>
			<div class="menu" id="menu">
				<?php
				$n = 0;
				foreach ( $this->items( $s, 'nav' ) as $it ) :
					$n++;
					?>
					<a href="<?php echo esc_url( $it['link'] ); ?>"><small><?php echo esc_html( sprintf( '%02d', $n ) ); ?></small><?php echo esc_html( $it['text'] ); ?></a>
				<?php endforeach; ?>
				<a class="btn btn--orange" href="<?php echo $wa; ?>" target="_blank" rel="noopener"><span><?php echo $cta; ?></span><?php echo cnl_icon( 'arrow' ); ?></a>
				<?php echo $this->meet_btn( $s, 'btn--blue' ); ?>
			</div>
		</header>
		<?php
	}
}

/* ============ Portada ============ */
class CNL_W_Hero extends CNL_W_Base {
	public function get_name() {
		return 'cnl-hero';
	}
	public function get_title() {
		return 'CNL · Portada';
	}
	protected function register_controls() {
		$this->sec( 'sec_main', 'Textos' );
		$this->t( 'eyebrow', 'Línea superior', 'Mantenimiento y servicios eléctricos' );
		$this->ta( 'title', 'Título', 'Servicios integrales de *ingeniería eléctrica*', self::NOTE_EM );
		$this->ta( 'lead', 'Texto', 'Para proyectos, ejecución de obras, supervisión y mantenimiento.' );
		$this->t( 'cta_text', 'Botón principal', 'Pedir presupuesto' );
		$this->ta( 'cta_msg', 'Mensaje que se abre en WhatsApp', self::MSG_INFO );
		$this->end_controls_section();
		$this->meet_fields( self::MSG_GEN );
		$this->sec( 'sec_img', 'Imagen' );
		$this->img( 'image', 'Imagen', 'edificios.jpg' );
		$this->t( 'image_alt', 'Descripción de la imagen', 'Edificios corporativos vistos desde abajo' );
		$this->t( 'tag_title', 'Etiqueta: título', 'Baja y media tensión' );
		$this->t( 'tag_sub', 'Etiqueta: detalle', 'Ingeniería · Montaje · Mantenimiento' );
		$this->end_controls_section();
		$this->sec( 'sec_cards', 'Accesos' );
		$this->rep(
			'cards',
			'Accesos',
			array( 'title' => 'Título', 'desc' => 'Detalle', 'link' => 'Enlace (ej.: #servicios)' ),
			array(
				array( 'title' => 'Ingeniería', 'desc' => 'Básica, detalle y conforme a obra', 'link' => '#servicios' ),
				array( 'title' => 'Ejecución y supervisión', 'desc' => 'Obras eléctricas', 'link' => '#ejecucion-supervision' ),
				array( 'title' => 'Tableros eléctricos', 'desc' => 'Diseño, construcción y puesta en funcionamiento', 'link' => '#tableros' ),
			),
			'title'
		);
		$this->end_controls_section();
	}
	protected function out( $s ) {
		?>
		<section class="hero" id="home">
			<div class="hero__grid" aria-hidden="true"></div>
			<div class="hero__glow" aria-hidden="true"></div>
			<svg class="hero__circuit" viewBox="0 0 1440 700" preserveAspectRatio="none" aria-hidden="true">
				<path class="circuit" d="M-20 560 H260 L320 500 H620 L680 560 H900 L960 620 H1460"/>
				<path class="circuit" d="M-20 120 H180 L230 170 H470"/>
				<path class="circuit circuit--o" d="M1460 90 H1180 L1130 140 H980"/>
			</svg>
			<div class="wrap hero__in">
				<div class="hero__copy">
					<?php echo $this->eyebrow( $this->v( $s, 'eyebrow' ), true, 'data-hero' ); ?>
					<h1 class="hero__title" id="hero-title"><?php echo cnl_em( $this->v( $s, 'title' ) ); ?></h1>
					<p class="hero__lead" data-hero><?php echo esc_html( $this->v( $s, 'lead' ) ); ?></p>
					<div class="hero__ctas" data-hero>
						<a class="btn btn--orange btn--lg" href="<?php echo esc_url( cnl_wa( $this->v( $s, 'cta_msg' ) ) ); ?>" target="_blank" rel="noopener"><span><?php echo esc_html( $this->v( $s, 'cta_text' ) ); ?></span><?php echo cnl_icon( 'arrow' ); ?></a>
						<?php echo $this->meet_btn( $s, 'btn--ghost btn--lg' ); ?>
					</div>
				</div>
				<div class="hero__media" data-hero-media>
					<div class="frame">
						<img src="<?php echo $this->src( $s, 'image', 'edificios.jpg' ); ?>" alt="<?php echo esc_attr( $this->v( $s, 'image_alt' ) ); ?>" fetchpriority="high">
					</div>
					<span class="frame__corner" aria-hidden="true"></span>
					<div class="hero__tag">
						<?php echo cnl_icon( 'bolt' ); ?>
						<div><strong><?php echo esc_html( $this->v( $s, 'tag_title' ) ); ?></strong><span><?php echo esc_html( $this->v( $s, 'tag_sub' ) ); ?></span></div>
					</div>
				</div>
			</div>
			<div class="wrap hero__cards">
				<?php
				$n = 0;
				foreach ( $this->items( $s, 'cards' ) as $it ) :
					$n++;
					?>
					<a class="hcard" href="<?php echo esc_url( $it['link'] ); ?>" data-hero-card>
						<span class="hcard__n"><?php echo esc_html( sprintf( '%02d', $n ) ); ?></span>
						<span class="hcard__t"><?php echo esc_html( $it['title'] ); ?></span>
						<span class="hcard__d"><?php echo esc_html( $it['desc'] ); ?></span>
						<?php echo cnl_icon( 'arrow' ); ?>
					</a>
				<?php endforeach; ?>
			</div>
		</section>
		<?php
	}
}

/* ============ Nosotros ============ */
class CNL_W_About extends CNL_W_Base {
	public function get_name() {
		return 'cnl-about';
	}
	public function get_title() {
		return 'CNL · Nosotros';
	}
	protected function register_controls() {
		$this->sec( 'sec_main', 'Textos' );
		$this->t( 'eyebrow', 'Línea superior', '01 — Nosotros' );
		$this->t( 'title', 'Título', 'Quiénes *somos*', self::NOTE_EM );
		$this->ta( 'lead', 'Texto', 'Somos una empresa compuesta por profesionales con vastos conocimientos en el campo eléctrico, cubriendo una amplia variedad de servicios de ingeniería, instalación, montaje y automatización, y complementando las actividades con el servicio de mantenimiento preventivo y correctivo.' );
		$this->rep(
			'pills',
			'Áreas',
			array( 'text' => 'Texto' ),
			array(
				array( 'text' => 'Ingeniería' ),
				array( 'text' => 'Instalación y montaje' ),
				array( 'text' => 'Automatización' ),
				array( 'text' => 'Mantenimiento preventivo y correctivo' ),
			),
			'text'
		);
		$this->ta( 'quote', 'Frase destacada', 'Estamos comprometidos con los más altos estándares de trabajo y el cumplimiento de la normativa vigente.' );
		$this->end_controls_section();
	}
	protected function out( $s ) {
		?>
		<section class="sec sec--light" id="nosotros">
			<div class="wrap about">
				<div class="about__head">
					<?php echo $this->eyebrow( $this->v( $s, 'eyebrow' ), false ); ?>
					<h2 class="h2" data-reveal><?php echo cnl_em( $this->v( $s, 'title' ) ); ?></h2>
				</div>
				<div class="about__body">
					<p class="about__lead" data-words><?php echo esc_html( $this->v( $s, 'lead' ) ); ?></p>
					<div class="about__grid" data-stagger>
						<?php foreach ( $this->items( $s, 'pills' ) as $it ) : ?>
							<div class="pill-card"><?php echo cnl_icon( 'bolt' ); ?><strong><?php echo esc_html( $it['text'] ); ?></strong></div>
						<?php endforeach; ?>
					</div>
					<blockquote class="commit" data-reveal>
						<span class="commit__bar" aria-hidden="true"></span>
						<p><?php echo esc_html( $this->v( $s, 'quote' ) ); ?></p>
					</blockquote>
				</div>
			</div>
		</section>
		<?php
	}
}

/* ============ Servicios: ingeniería ============ */
class CNL_W_Services extends CNL_W_Base {
	public function get_name() {
		return 'cnl-services';
	}
	public function get_title() {
		return 'CNL · Servicios (Ingeniería)';
	}
	protected function register_controls() {
		$this->sec( 'sec_main', 'Textos' );
		$this->t( 'eyebrow', 'Línea superior', '02 — Servicios' );
		$this->ta( 'title', 'Título', 'Ingeniería: básica, detalle y *conforme a obra*', self::NOTE_EM );
		$this->ta( 'lead', 'Texto', 'Recopilación y análisis de la información para generar la ingeniería según la necesidad y lineamientos del cliente. Esta contendrá toda la documentación necesaria para poner en marcha una instalación, renovar una ya existente o crear una nueva solución desde cero.' );
		$this->t( 'consult_text', 'Botón secundario (lleva a Contacto)', 'Consultar por ingeniería' );
		$list = array( 'Especificaciones técnicas', 'Planilla de cargas', 'Cronograma de trabajo', 'Especificaciones técnicas de equipos y materiales', 'Dimensionamiento de canalizaciones, tuberías e instalaciones eléctricas', 'Listado de equipos, instrumentación, accesorios y materiales', 'Layout canalizaciones', 'Selección de equipos', 'Cálculo de alimentadores', 'Cálculo de corto circuito', 'Planillas de interconexionado', 'Planos ubicación equipamiento de fuerza motriz e iluminación', 'Diagramas unifilares, trifilares, funcionales y topográficos', 'Listado de materiales', 'Certificados de productos' );
		$defs = array();
		foreach ( $list as $l ) {
			$defs[] = array( 'text' => $l );
		}
		$this->rep( 'items', 'Lista (se numera sola)', array( 'text' => 'Texto' ), $defs, 'text' );
		$this->end_controls_section();
		$this->meet_fields( 'Hola, quiero coordinar una reunión por un proyecto de ingeniería eléctrica.' );
	}
	protected function out( $s ) {
		?>
		<section class="sec sec--navy" id="servicios">
			<div class="sec__grid" aria-hidden="true"></div>
			<div class="wrap eng">
				<div class="eng__head">
					<?php echo $this->eyebrow( $this->v( $s, 'eyebrow' ), true ); ?>
					<h2 class="h2 h2--light" data-reveal><?php echo cnl_em( $this->v( $s, 'title' ) ); ?></h2>
					<p class="lead lead--light" data-reveal><?php echo esc_html( $this->v( $s, 'lead' ) ); ?></p>
					<div class="cta-row" data-reveal>
						<?php echo $this->meet_btn( $s, 'btn--orange' ); ?>
						<a class="btn btn--ghost" href="#contacto"><span><?php echo esc_html( $this->v( $s, 'consult_text' ) ); ?></span><?php echo cnl_icon( 'arrow' ); ?></a>
					</div>
				</div>
				<ol class="spec">
					<?php
					$n = 0;
					foreach ( $this->items( $s, 'items' ) as $it ) :
						$n++;
						?>
						<li><span><?php echo esc_html( sprintf( '%02d', $n ) ); ?></span><?php echo esc_html( $it['text'] ); ?></li>
					<?php endforeach; ?>
				</ol>
			</div>
		</section>
		<?php
	}
}

/* ============ Ejecución y supervisión ============ */
class CNL_W_Works extends CNL_W_Base {
	public function get_name() {
		return 'cnl-works';
	}
	public function get_title() {
		return 'CNL · Ejecución y supervisión';
	}
	protected function register_controls() {
		$this->sec( 'sec_main', 'Textos' );
		$this->t( 'eyebrow', 'Línea superior', '03 — Obras' );
		$this->ta( 'title', 'Título', 'Ejecución y supervisión de *obras eléctricas*', self::NOTE_EM );
		$this->ta( 'lead', 'Texto', 'Brindamos servicios de ejecución y supervisión de obras eléctricas. Dentro de nuestro expertise se encuentra el montaje de canalizaciones, tendido de cables alimentadores y montaje de los diferentes equipos requeridos según necesidad de cada cliente.' );
		$list = array( 'Montaje, conexión y puesta en servicio de tableros para sistemas de distribución de potencia, iluminación y centro control de motores.', 'Montaje, conexión y puesta en servicio de celdas y transformadores de media tensión.', 'Tendido de ramales de potencia alimentadores en baja y media tensión.', 'Montaje, conexión y puesta en marcha de sistemas de tensión UPS/Estabilizada.', 'Cableado y conectorizado de cables UTP para sistemas de datos.', 'Tendido y conectorizado de fibra óptica.', 'Mantenimiento predictivo y correctivo de instalaciones eléctricas en baja y media tensión.', 'Automatización industrial.' );
		$defs = array();
		foreach ( $list as $l ) {
			$defs[] = array( 'text' => $l );
		}
		$this->rep( 'items', 'Lista', array( 'text' => 'Texto' ), $defs, 'text' );
		$this->end_controls_section();
		$this->sec( 'sec_img', 'Imagen' );
		$this->img( 'image', 'Imagen', 'obra.jpg' );
		$this->t( 'image_alt', 'Descripción de la imagen', 'Dos profesionales supervisando una línea de alta tensión' );
		$this->end_controls_section();
		$this->meet_fields( 'Hola, quiero coordinar una reunión por la ejecución o supervisión de una obra eléctrica.' );
	}
	protected function out( $s ) {
		?>
		<section class="sec sec--white" id="ejecucion-supervision">
			<div class="wrap split">
				<div class="split__media">
					<div class="frame frame--tall" data-img>
						<img src="<?php echo $this->src( $s, 'image', 'obra.jpg' ); ?>" alt="<?php echo esc_attr( $this->v( $s, 'image_alt' ) ); ?>" loading="lazy">
					</div>
					<span class="frame__corner frame__corner--bl" aria-hidden="true"></span>
				</div>
				<div class="split__copy">
					<?php echo $this->eyebrow( $this->v( $s, 'eyebrow' ), false ); ?>
					<h2 class="h2" data-reveal><?php echo cnl_em( $this->v( $s, 'title' ) ); ?></h2>
					<p class="lead" data-reveal><?php echo esc_html( $this->v( $s, 'lead' ) ); ?></p>
					<ul class="checks">
						<?php foreach ( $this->items( $s, 'items' ) as $it ) : ?>
							<li><?php echo cnl_icon( 'check' ) . esc_html( $it['text'] ); ?></li>
						<?php endforeach; ?>
					</ul>
					<div class="cta-row" data-reveal>
						<?php echo $this->meet_btn( $s, 'btn--blue' ); ?>
					</div>
				</div>
			</div>
		</section>
		<?php
	}
}

/* ============ Banda de reunión ============ */
class CNL_W_Meet extends CNL_W_Base {
	public function get_name() {
		return 'cnl-meet';
	}
	public function get_title() {
		return 'CNL · Banda de reunión';
	}
	protected function register_controls() {
		$this->sec( 'sec_main', 'Textos' );
		$this->t( 'eyebrow', 'Línea superior', 'Reuniones' );
		$this->t( 'title', 'Título', 'Coordinemos una *reunión*', self::NOTE_EM );
		$this->ta( 'lead', 'Texto', 'Nos reunimos para conocer tu proyecto y brindarte un asesoramiento a la medida de tu empresa.' );
		$this->t( 'note', 'Aclaración bajo el botón', 'Se abre WhatsApp con el mensaje ya escrito.' );
		$this->end_controls_section();
		$this->meet_fields( self::MSG_GEN );
	}
	protected function out( $s ) {
		?>
		<section class="meet" id="reunion">
			<div class="meet__grid" aria-hidden="true"></div>
			<div class="wrap meet__in">
				<div class="meet__copy">
					<?php echo $this->eyebrow( $this->v( $s, 'eyebrow' ), true ); ?>
					<h2 class="h2 h2--light" data-reveal><?php echo cnl_em( $this->v( $s, 'title' ) ); ?></h2>
					<p class="lead lead--light" data-reveal><?php echo esc_html( $this->v( $s, 'lead' ) ); ?></p>
				</div>
				<div class="meet__cta" data-reveal>
					<?php echo $this->meet_btn( $s, 'btn--orange btn--lg' ); ?>
					<small><?php echo esc_html( $this->v( $s, 'note' ) ); ?></small>
				</div>
			</div>
		</section>
		<?php
	}
}

/* ============ Tableros ============ */
class CNL_W_Boards extends CNL_W_Base {
	public function get_name() {
		return 'cnl-boards';
	}
	public function get_title() {
		return 'CNL · Tableros';
	}
	protected function register_controls() {
		$this->sec( 'sec_main', 'Textos' );
		$this->t( 'eyebrow', 'Línea superior', '04 — Tableros' );
		$this->t( 'title', 'Título', 'Tableros *eléctricos*', self::NOTE_EM );
		$this->ta( 'lead', 'Texto', 'Diseñamos, construimos y ponemos en funcionamiento tableros industriales. De acuerdo a cada necesidad le brindamos la solución que mejor se ajuste a su sistema eléctrico.' );
		$this->rep(
			'items',
			'Tipos de tablero (llevan letra A, B, C… sola)',
			array( 'text' => 'Texto' ),
			array(
				array( 'text' => 'Tableros de distribución en media y baja tensión' ),
				array( 'text' => 'CCM’s (Control Central de Motores)' ),
				array( 'text' => 'Tableros de control con PLC’s, paneles de operación, etc.' ),
				array( 'text' => 'Tableros de comando neumático' ),
				array( 'text' => 'Junction Box' ),
			),
			'text'
		);
		$this->end_controls_section();
		$this->sec( 'sec_img', 'Imagen' );
		$this->img( 'image', 'Imagen', 'tableros.jpg' );
		$this->t( 'image_alt', 'Descripción de la imagen', 'Sala de tableros eléctricos industriales' );
		$this->end_controls_section();
		$this->meet_fields( 'Hola, quiero coordinar una reunión por tableros eléctricos.' );
	}
	protected function out( $s ) {
		?>
		<section class="sec sec--navy" id="tableros">
			<div class="wrap split split--rev">
				<div class="split__copy">
					<?php echo $this->eyebrow( $this->v( $s, 'eyebrow' ), true ); ?>
					<h2 class="h2 h2--light" data-reveal><?php echo cnl_em( $this->v( $s, 'title' ) ); ?></h2>
					<p class="lead lead--light" data-reveal><?php echo esc_html( $this->v( $s, 'lead' ) ); ?></p>
					<div class="boards" data-stagger>
						<?php
						$n = 0;
						foreach ( $this->items( $s, 'items' ) as $it ) :
							$letter = chr( 65 + ( $n % 26 ) );
							?>
							<div class="board<?php echo 0 === $n ? ' board--wide' : ''; ?>"><span><?php echo esc_html( $letter ); ?></span><?php echo esc_html( $it['text'] ); ?></div>
							<?php
							$n++;
						endforeach;
						?>
					</div>
					<div class="cta-row" data-reveal>
						<?php echo $this->meet_btn( $s, 'btn--orange' ); ?>
					</div>
				</div>
				<div class="split__media">
					<div class="frame frame--tall" data-img>
						<img src="<?php echo $this->src( $s, 'image', 'tableros.jpg' ); ?>" alt="<?php echo esc_attr( $this->v( $s, 'image_alt' ) ); ?>" loading="lazy">
					</div>
					<span class="frame__corner" aria-hidden="true"></span>
				</div>
			</div>
		</section>
		<?php
	}
}

/* ============ Contacto ============ */
class CNL_W_Contact extends CNL_W_Base {
	public function get_name() {
		return 'cnl-contact';
	}
	public function get_title() {
		return 'CNL · Contacto y formulario';
	}
	protected function register_controls() {
		$this->sec( 'sec_main', 'Textos' );
		$this->t( 'ask_title', 'Título de la píldora', '¿Tienes alguna consulta?' );
		$this->ta( 'ask_text', 'Texto de la píldora', 'No dudes en consultarnos para poder brindarte un asesoramiento a la medida de tu empresa.' );
		$this->t( 'data_title', 'Título de los datos', 'Datos de contacto' );
		$this->t( 'label_address', 'Rótulo de la dirección', 'Ubicación' );
		$this->t( 'label_mail', 'Rótulo del mail', 'Mail' );
		$this->t( 'label_tel', 'Rótulo del teléfono', 'Ventas y administración' );
		$this->t( 'wa_text', 'Botón de WhatsApp', 'WhatsApp' );
		$this->ta( 'wa_msg', 'Mensaje que se abre en WhatsApp', self::MSG_INFO );
		$this->t( 'form_title', 'Título del formulario', 'Envianos tu consulta' );
		$this->add_control(
			'note',
			array(
				'type'            => \Elementor\Controls_Manager::RAW_HTML,
				'raw'             => 'La dirección, el mail y el teléfono se cambian en Ajustes → Grupo CNL.',
				'content_classes' => 'elementor-descriptor',
			)
		);
		$this->end_controls_section();
		$this->meet_fields( self::MSG_GEN );
	}
	protected function out( $s ) {
		?>
		<section class="contact" id="contacto">
			<div class="wrap">
				<div class="ask" data-reveal>
					<h2 class="ask__t"><?php echo esc_html( $this->v( $s, 'ask_title' ) ); ?></h2>
					<p><?php echo esc_html( $this->v( $s, 'ask_text' ) ); ?></p>
				</div>
				<div class="contact__grid">
					<div class="contact__info">
						<h3 class="h3" data-reveal><?php echo esc_html( $this->v( $s, 'data_title' ) ); ?></h3>
						<ul class="data" data-stagger>
							<li>
								<span class="data__ic"><?php echo cnl_icon( 'pin' ); ?></span>
								<div><small><?php echo esc_html( $this->v( $s, 'label_address' ) ); ?></small><strong><?php echo esc_html( cnl_opt( 'address' ) ); ?></strong></div>
							</li>
							<li>
								<span class="data__ic"><?php echo cnl_icon( 'mail' ); ?></span>
								<div><small><?php echo esc_html( $this->v( $s, 'label_mail' ) ); ?></small><a href="mailto:<?php echo esc_attr( cnl_opt( 'mail' ) ); ?>"><strong><?php echo esc_html( cnl_opt( 'mail' ) ); ?></strong></a></div>
							</li>
							<li>
								<span class="data__ic"><?php echo cnl_icon( 'phone' ); ?></span>
								<div><small><?php echo esc_html( $this->v( $s, 'label_tel' ) ); ?></small><a href="tel:<?php echo esc_attr( cnl_opt( 'tel_link' ) ); ?>"><strong><?php echo esc_html( cnl_opt( 'tel_show' ) ); ?></strong></a></div>
							</li>
						</ul>
						<div class="cta-row" data-reveal>
							<a class="btn btn--wa" href="<?php echo esc_url( cnl_wa( $this->v( $s, 'wa_msg' ) ) ); ?>" target="_blank" rel="noopener"><?php echo cnl_icon( 'wa' ); ?><span><?php echo esc_html( $this->v( $s, 'wa_text' ) ); ?></span></a>
							<?php echo $this->meet_btn( $s, 'btn--navy' ); ?>
						</div>
					</div>
					<form class="form" id="form" novalidate data-reveal data-wa="<?php echo esc_attr( cnl_opt( 'wa' ) ); ?>" data-mail="<?php echo esc_attr( cnl_opt( 'mail' ) ); ?>">
						<h3 class="h3 h3--navy"><?php echo esc_html( $this->v( $s, 'form_title' ) ); ?></h3>
						<div class="form__row">
							<label class="field"><span>Nombre *</span><input type="text" name="nombre" autocomplete="name" required></label>
							<label class="field"><span>Empresa</span><input type="text" name="empresa" autocomplete="organization"></label>
						</div>
						<div class="form__row">
							<label class="field"><span>Email *</span><input type="email" name="email" autocomplete="email" required></label>
							<label class="field"><span>Teléfono</span><input type="tel" name="telefono" autocomplete="tel"></label>
						</div>
						<label class="field"><span>Consulta *</span><textarea name="consulta" rows="4" required></textarea></label>
						<div class="form__foot">
							<button class="btn btn--blue" type="submit"><span>Enviar por WhatsApp</span><?php echo cnl_icon( 'arrow' ); ?></button>
							<button class="form__alt" type="button" id="by-mail">o enviar por mail</button>
						</div>
						<p class="form__msg" id="form-msg" role="status" aria-live="polite"></p>
					</form>
				</div>
			</div>
		</section>
		<?php
	}
}

/* ============ Pie ============ */
class CNL_W_Footer extends CNL_W_Base {
	public function get_name() {
		return 'cnl-footer';
	}
	public function get_title() {
		return 'CNL · Pie de página';
	}
	protected function register_controls() {
		$this->sec( 'sec_main', 'Pie' );
		$this->img( 'logo', 'Logo', 'logo.png' );
		$this->rep(
			'nav',
			'Enlaces',
			array( 'text' => 'Texto', 'link' => 'Enlace (ej.: #servicios)' ),
			array(
				array( 'text' => 'Home', 'link' => '#home' ),
				array( 'text' => 'Nosotros', 'link' => '#nosotros' ),
				array( 'text' => 'Servicios', 'link' => '#servicios' ),
				array( 'text' => 'Ejecución y supervisión', 'link' => '#ejecucion-supervision' ),
				array( 'text' => 'Tableros', 'link' => '#tableros' ),
				array( 'text' => 'Contacto', 'link' => '#contacto' ),
			),
			'text'
		);
		$this->t( 'copy', 'Nombre en el copyright', 'Grupo CNL' );
		$this->ta( 'wa_msg', 'Botón flotante: mensaje que se abre en WhatsApp', self::MSG_INFO );
		$this->end_controls_section();
	}
	protected function out( $s ) {
		?>
		<footer class="footer">
			<div class="wrap footer__in">
				<a class="footer__logo" href="#home" aria-label="Grupo CNL"><img src="<?php echo $this->src( $s, 'logo', 'logo.png' ); ?>" alt="Grupo CNL" loading="lazy"></a>
				<nav class="footer__nav" aria-label="Pie">
					<?php foreach ( $this->items( $s, 'nav' ) as $it ) : ?>
						<a href="<?php echo esc_url( $it['link'] ); ?>"><?php echo esc_html( $it['text'] ); ?></a>
					<?php endforeach; ?>
				</nav>
			</div>
			<div class="wrap footer__bar">
				<span>© <span id="year"><?php echo esc_html( gmdate( 'Y' ) ); ?></span> <?php echo esc_html( $this->v( $s, 'copy' ) ); ?></span>
				<span>Created by <a href="http://dypconsultora.com/" target="_blank" rel="noopener">DYP Consultora</a></span>
			</div>
		</footer>
		<a class="wa-float" href="<?php echo esc_url( cnl_wa( $this->v( $s, 'wa_msg' ) ) ); ?>" target="_blank" rel="noopener" aria-label="Abrir chat de WhatsApp"><?php echo cnl_icon( 'wa' ); ?></a>
		<?php
	}
}
