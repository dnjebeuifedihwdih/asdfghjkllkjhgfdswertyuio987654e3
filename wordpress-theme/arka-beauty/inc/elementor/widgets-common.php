<?php
/**
 * Shared Elementor Widgets under «آرکا استودیو · ووکامرس و برگه‌های استاندارد»:
 * Contact Us Form, FAQ Accordion, Interactive Shade Quiz & WooCommerce Cart/Checkout/Shop Embed.
 *
 * @package ArkaBeauty
 */

namespace ArkaBeauty\Elementor;

use Elementor\Controls_Manager;
use Elementor\Repeater;
use Elementor\Widget_Base;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Common_Contact_Studio_Widget extends Widget_Base {
	public function get_name(): string { return 'arka_contact_studio'; }
	public function get_title(): string { return esc_html__( 'فرم تماس با ما و اطلاعات بوتیک', 'arka-beauty' ); }
	public function get_icon(): string { return 'eicon-form-horizontal'; }
	public function get_categories(): array { return [ 'arka-studio-common' ]; }

	protected function register_controls(): void {
		$this->start_controls_section( 'contact_sec', [ 'label' => esc_html__( 'اطلاعات تماس و متن فرم', 'arka-beauty' ) ] );
		$this->add_control( 'kicker', [ 'label' => 'روتیتر', 'type' => Controls_Manager::TEXT, 'default' => 'پاسخگویی مستقیم مشاوران پوست و رنگ' ] );
		$this->add_control( 'heading', [ 'label' => 'تیتر', 'type' => Controls_Manager::TEXT, 'default' => 'ارتباط با مشاوران آرکا بیوتی' ] );
		$this->add_control( 'intro', [ 'label' => 'متن معرفی', 'type' => Controls_Manager::TEXTAREA, 'default' => 'هرگونه سوال درباره انتخاب رنگ، پیگیری سفارش و همکاری دارید برای ما بنویسید.' ] );
		$this->add_control( 'phone', [ 'label' => 'تلفن', 'type' => Controls_Manager::TEXT, 'default' => '۰۹۱۲۳۴۵۶۷۸۹' ] );
		$this->add_control( 'address', [ 'label' => 'نشانی', 'type' => Controls_Manager::TEXTAREA, 'default' => 'تهران، خیابان فرشته، نبش کوچه مریم، پلاک ۱۸' ] );
		$this->add_control( 'hours', [ 'label' => 'ساعات پاسخگویی', 'type' => Controls_Manager::TEXT, 'default' => 'شنبه تا پنج‌شنبه ۹ تا ۲۱' ] );
		$this->add_control( 'btn_text', [ 'label' => 'متن دکمه ارسال', 'type' => Controls_Manager::TEXT, 'default' => 'ارسال پیام' ] );
		$this->end_controls_section();
	}

	protected function render(): void {
		$s    = $this->get_settings_for_display();
		$demo = arka_get_active_demo();
		?>
		<section class="arka-container arka-sec-pad">
			<div class="arka-contact-grid">
				<div class="arka-contact-info">
					<span class="arka-kicker"><?php echo esc_html( $s['kicker'] ); ?></span>
					<h2><?php echo esc_html( $s['heading'] ); ?></h2>
					<p><?php echo esc_html( $s['intro'] ); ?></p>
					<ul>
						<li><strong>تلفن:</strong> <?php echo esc_html( $s['phone'] ); ?></li>
						<li><strong>نشانی:</strong> <?php echo esc_html( $s['address'] ); ?></li>
						<li><strong>ساعات پاسخگویی:</strong> <?php echo esc_html( $s['hours'] ); ?></li>
					</ul>
				</div>
				<form class="arka-contact-form js-arka-contact-form" data-demo="<?php echo esc_attr( $demo ); ?>">
					<label>نام و نام خانوادگی * <input type="text" name="name" required placeholder="مثلاً سارا محمدی" /></label>
					<label>شماره تماس <input type="tel" name="phone" placeholder="۰۹۱۲..." /></label>
					<label>ایمیل <input type="email" name="email" placeholder="example@mail.com" /></label>
					<label>متن پیام * <textarea name="message" rows="4" required placeholder="سوال یا درخواست خود را بنویسید..."></textarea></label>
					<button type="submit" class="arka-btn-accent"><?php echo esc_html( $s['btn_text'] ?: 'ارسال پیام' ); ?></button>
					<p class="arka-contact-feedback" aria-live="polite"></p>
				</form>
			</div>
		</section>
		<?php
	}
}

class Common_Faq_Accordion_Widget extends Widget_Base {
	public function get_name(): string { return 'arka_faq_accordion'; }
	public function get_title(): string { return esc_html__( 'پرسش‌های متداول و قوانین مرجوعی', 'arka-beauty' ); }
	public function get_icon(): string { return 'eicon-accordion'; }
	public function get_categories(): array { return [ 'arka-studio-common' ]; }

	protected function register_controls(): void {
		$this->start_controls_section( 'faq_sec', [ 'label' => esc_html__( 'سوالات و پاسخ‌ها', 'arka-beauty' ) ] );
		$this->add_control( 'heading', [ 'label' => 'تیتر', 'type' => Controls_Manager::TEXT, 'default' => 'پرسش‌های متداول مشتریان' ] );

		$rep = new Repeater();
		$rep->add_control( 'q', [ 'label' => 'سوال', 'type' => Controls_Manager::TEXT, 'default' => 'چگونه از اصالت کالاهای آرکا بیوتی مطمئن شوم؟' ] );
		$rep->add_control( 'a', [ 'label' => 'پاسخ', 'type' => Controls_Manager::TEXTAREA, 'default' => 'تمامی محصولات با ضمانت کتبی اصالت، درج شماره سری ساخت معتبر و تاریخ انقضای شفاف ارسال می‌شوند.' ] );
		$this->add_control( 'faqs', [
			'label'       => esc_html__( 'لیست پرسش‌ها', 'arka-beauty' ),
			'type'        => Controls_Manager::REPEATER,
			'fields'      => $rep->get_controls(),
			'title_field' => '{{{ q }}}',
			'default'     => [
				[ 'q' => 'چگونه از اصالت کالاهای آرکا بیوتی مطمئن شوم؟', 'a' => 'تمامی محصولات با ضمانت کتبی اصالت، درج شماره سری ساخت معتبر و تاریخ انقضای شفاف ارسال می‌شوند.' ],
				[ 'q' => 'شرایط مرجوعی ۷ روزه چگونه است؟', 'a' => 'در صورت پلمب بودن بسته‌بندی محصول یا مغایرت رنگ، تا ۷ روز کاری پس از تحویل امکان مرجوعی رایگان وجود دارد.' ],
				[ 'q' => 'ارسال سفارش‌ها چقدر زمان می‌برد؟', 'a' => 'در شهر تهران همان روز و در سایر استان‌ها ۲ تا ۳ روز کاری با پست پیشتاز ویژه.' ],
			],
		] );
		$this->end_controls_section();
	}

	protected function render(): void {
		$s    = $this->get_settings_for_display();
		$faqs = ! empty( $s['faqs'] ) && is_array( $s['faqs'] ) ? $s['faqs'] : [];
		?>
		<section class="arka-container arka-sec-pad">
			<h2 class="arka-sec-title-center"><?php echo esc_html( $s['heading'] ); ?></h2>
			<div class="arka-faq-list">
				<?php foreach ( $faqs as $item ) : ?>
					<details class="arka-faq-item">
						<summary><?php echo esc_html( $item['q'] ); ?></summary>
						<p><?php echo esc_html( $item['a'] ); ?></p>
					</details>
				<?php endforeach; ?>
			</div>
		</section>
		<?php
	}
}

class Common_Shade_Quiz_Widget extends Widget_Base {
	public function get_name(): string { return 'arka_shade_quiz'; }
	public function get_title(): string { return esc_html__( 'آزمون ۶۰ ثانیه‌ای کشف رنگ پوست', 'arka-beauty' ); }
	public function get_icon(): string { return 'eicon-eyedropper'; }
	public function get_categories(): array { return [ 'arka-studio-common' ]; }

	protected function register_controls(): void {
		$this->start_controls_section( 'quiz_sec', [ 'label' => esc_html__( 'گزینه‌های آزمون کشف شید', 'arka-beauty' ) ] );
		$this->add_control( 'kicker', [ 'label' => 'روتیتر', 'type' => Controls_Manager::TEXT, 'default' => 'مشاور هوشمند رنگ آرکا' ] );
		$this->add_control( 'heading', [ 'label' => 'تیتر', 'type' => Controls_Manager::TEXT, 'default' => 'کشف شید دقیق و آندرتون پوست در ۶۰ ثانیه' ] );
		$this->add_control( 'cta_text', [ 'label' => 'متن دکمه پیشنهاد', 'type' => Controls_Manager::TEXT, 'default' => 'مشاهده محصولات هم‌خوان ←' ] );

		$rep = new Repeater();
		$rep->add_control( 'label', [ 'label' => 'عنوان گزینه', 'type' => Controls_Manager::TEXT, 'default' => 'آندرتون سرد (رگ مچ آبی/بنفش)' ] );
		$rep->add_control( 'rec', [ 'label' => 'نتیجه پیشنهادی', 'type' => Controls_Manager::TEXT, 'default' => '۱۰ سرد (عاجی صورتی) + زرشکی درباری' ] );
		$this->add_control( 'options', [
			'label'       => esc_html__( 'گزینه‌های آندرتون', 'arka-beauty' ),
			'type'        => Controls_Manager::REPEATER,
			'fields'      => $rep->get_controls(),
			'title_field' => '{{{ label }}}',
			'default'     => [
				[ 'label' => 'آندرتون سرد (رگ مچ آبی/بنفش)', 'rec' => '۱۰ سرد (عاجی صورتی) + زرشکی درباری' ],
				[ 'label' => 'آندرتون خنثی (رگ مچ ترکیبی)', 'rec' => '۲۰ خنثی (وانیل طبیعی) + رز چوبی نود' ],
				[ 'label' => 'آندرتون گرم (رگ مچ سبز/زیتونی)', 'rec' => '۳۰ گرم (عسل روشن) + هلویی شهد' ],
			],
		] );
		$this->end_controls_section();
	}

	protected function render(): void {
		$s        = $this->get_settings_for_display();
		$shop_url = arka_get_demo_page_url( 'shop' );
		$opts     = ! empty( $s['options'] ) && is_array( $s['options'] ) ? $s['options'] : [];
		$first    = ! empty( $opts[0]['rec'] ) ? $opts[0]['rec'] : '۱۰ سرد (عاجی صورتی) + زرشکی درباری';
		?>
		<section class="arka-container arka-sec-pad">
			<div class="arka-quiz-card">
				<span class="arka-kicker"><?php echo esc_html( $s['kicker'] ); ?></span>
				<h2><?php echo esc_html( $s['heading'] ); ?></h2>
				<div class="arka-quiz-options">
					<?php foreach ( $opts as $idx => $op ) : ?>
						<button type="button" class="js-arka-quiz-pick <?php echo 0 === $idx ? 'is-active' : ''; ?>" data-rec="<?php echo esc_attr( $op['rec'] ); ?>"><?php echo esc_html( $op['label'] ); ?></button>
					<?php endforeach; ?>
				</div>
				<div class="arka-quiz-result">
					<strong>پیشنهاد آتلیه برای شما:</strong>
					<span id="arka-quiz-output"><?php echo esc_html( $first ); ?></span>
					<a href="<?php echo esc_url( $shop_url ); ?>" class="arka-btn-accent"><?php echo esc_html( $s['cta_text'] ); ?></a>
				</div>
			</div>
		</section>
		<?php
	}
}

class Common_Wc_Embed_Widget extends Widget_Base {
	public function get_name(): string { return 'arka_wc_checkout_cart_embed'; }
	public function get_title(): string { return esc_html__( 'جایگذاری فروشگاه / سبد / تسویه / حساب ووکامرس', 'arka-beauty' ); }
	public function get_icon(): string { return 'eicon-woocommerce'; }
	public function get_categories(): array { return [ 'arka-studio-common' ]; }

	protected function register_controls(): void {
		$this->start_controls_section( 'wc_sec', [ 'label' => esc_html__( 'نوع برگه ووکامرس', 'arka-beauty' ) ] );
		$this->add_control( 'mode', [
			'label'   => 'نمایش',
			'type'    => Controls_Manager::SELECT,
			'default' => 'shop',
			'options' => [
				'shop'      => 'کاتالوگ فروشگاه (۱۲ محصول)',
				'cart'      => 'صفحه سبد خرید اختصاصی',
				'checkout'  => 'صفحه تسویه حساب اختصاصی',
				'myaccount' => 'پورتال حساب کاربری',
			],
		] );
		$this->end_controls_section();
	}

	protected function render(): void {
		$s    = $this->get_settings_for_display();
		$demo = function_exists( 'arka_get_active_demo' ) ? arka_get_active_demo() : 'modern';
		$mode = $s['mode'] ?? 'shop';

		if ( function_exists( 'WC' ) && function_exists( 'wc_load_cart' ) && null === WC()->cart && in_array( $mode, [ 'cart', 'checkout' ], true ) ) {
			wc_load_cart();
		}

		echo '<div class="max-w-[1440px] mx-auto px-4 lg:px-8 py-6">';
		switch ( $mode ) {
			case 'cart':
				echo do_shortcode( '[woocommerce_cart]' );
				break;
			case 'checkout':
				echo do_shortcode( '[woocommerce_checkout]' );
				break;
			case 'myaccount':
				echo do_shortcode( '[woocommerce_my_account]' );
				break;
			default:
				$brand_q = ! empty( $_GET['brand'] ) ? sanitize_text_field( wp_unslash( $_GET['brand'] ) ) : ( ! empty( $_GET['arka_brand'] ) ? sanitize_text_field( wp_unslash( $_GET['arka_brand'] ) ) : '' );
				$cat_q   = ! empty( $_GET['cat'] ) ? sanitize_text_field( wp_unslash( $_GET['cat'] ) ) : '';
				if ( '' !== $brand_q || '' !== $cat_q ) {
					$cat_label = function_exists( 'arka_resolve_category_label' ) ? arka_resolve_category_label( $cat_q ) : $cat_q;
					$prods     = function_exists( 'arka_query_products' ) ? arka_query_products( [
						'demo'     => $demo,
						'limit'    => 16,
						'brand'    => $brand_q,
						'category' => $cat_label,
					] ) : [];
					echo '<div class="arka-filter-pills">';
					if ( '' !== $cat_label ) {
						echo '<span class="arka-filter-pill">دسته: ' . esc_html( $cat_label ) . '</span>';
					}
					if ( '' !== $brand_q ) {
						echo '<span class="arka-filter-pill">برند: ' . esc_html( $brand_q ) . '</span>';
					}
					echo '<a class="arka-filter-pill arka-filter-pill--reset" href="' . esc_url( arka_get_demo_page_url( 'shop', $demo ) ) . '">✕ حذف فیلترها</a>';
					echo '</div>';
					echo '<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">';
					if ( ! empty( $prods ) ) {
						foreach ( $prods as $wc_p ) {
							arka_render_product_card_html( $wc_p, [], $demo );
						}
					} elseif ( function_exists( 'arka_get_sample_products' ) ) {
						foreach ( arka_get_sample_products( $demo ) as $fb ) {
							if ( '' !== $brand_q && ( $fb['brand'] ?? '' ) !== $brand_q ) {
								continue;
							}
							if ( '' !== $cat_label && ( $fb['category'] ?? '' ) !== $cat_label ) {
								continue;
							}
							arka_render_product_card_html( null, $fb, $demo );
						}
					}
					echo '</div>';
				} else {
					echo do_shortcode( '[products limit="16" columns="4" paginate="true"]' );
				}
				break;
		}
		echo '</div>';
	}
}
