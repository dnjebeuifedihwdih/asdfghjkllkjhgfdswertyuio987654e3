<?php
/**
 * Custom My Account Endpoint: Shade Profile & Skin Type Editor.
 *
 * @package ArkaBeauty
 */

defined( 'ABSPATH' ) || exit;

$uid       = get_current_user_id();
$skin_type = get_user_meta( $uid, '_arka_skin_type', true ) ?: 'مختلط';
$undertone = get_user_meta( $uid, '_arka_undertone', true ) ?: 'خنثی';
$concern   = get_user_meta( $uid, '_arka_skin_concern', true ) ?: '';
?>
<div class="arka-acc-welcome-panel">
	<h3>مشخصات پوست و کد رنگ اختصاصی شما</h3>
	<p>این اطلاعات در حساب کاربری شما ذخیره می‌شود تا پیشنهادات روتین و انتخاب شید کرم‌پودر دقیق‌تری دریافت کنید.</p>

	<form method="post" class="arka-skin-form">
		<?php wp_nonce_field( 'arka_skin_profile_save', 'arka_skin_nonce' ); ?>
		<label>
			<span>نوع پوست:</span>
			<select name="skin_type">
				<?php foreach ( [ 'خشک', 'چرب', 'مختلط', 'نرمال', 'حساس' ] as $opt ) : ?>
					<option value="<?php echo esc_attr( $opt ); ?>" <?php selected( $skin_type, $opt ); ?>><?php echo esc_html( $opt ); ?></option>
				<?php endforeach; ?>
			</select>
		</label>

		<label>
			<span>آندرتون (ته‌رنگ پوست):</span>
			<select name="undertone">
				<?php foreach ( [ 'سرد (صورتی/آبی)', 'خنثی (متعادل)', 'گرم (طلایی/زیتونی)' ] as $opt ) : ?>
					<option value="<?php echo esc_attr( $opt ); ?>" <?php selected( $undertone, $opt ); ?>><?php echo esc_html( $opt ); ?></option>
				<?php endforeach; ?>
			</select>
		</label>

		<label>
			<span>نیاز یا دغدغه اصلی پوست (اختیاری):</span>
			<input type="text" name="skin_concern" value="<?php echo esc_attr( $concern ); ?>" placeholder="مثلاً کم‌آبی، جای لک، کدری پوست" />
		</label>

		<button type="submit" name="arka_save_skin_profile" value="1" class="arka-btn-accent">ذخیره مشخصات پوست ←</button>
	</form>
</div>
