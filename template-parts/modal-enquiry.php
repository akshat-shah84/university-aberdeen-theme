<?php
/**
 * Accessible native dialog modal for "Register your interest" lead capture form.
 *
 * @package Aberdeen
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$enquirers = aberdeen_get_enquirer_options();
$levels    = aberdeen_get_level_options();
$countries = aberdeen_get_country_options();

$consent_text = aberdeen_get_mod(
	'aberdeen_form_consent_text',
	__( 'By clicking the button below, you agree to receive communications via Email/Call/WhatsApp/SMS about this academic program and other academic programs from University of Aberdeen or its trusted third-party partners and service providers.', 'aberdeen' )
);

$privacy_override = aberdeen_get_mod( 'aberdeen_privacy_url', '' );
$privacy_url      = $privacy_override ? $privacy_override : get_privacy_policy_url();
if ( ! $privacy_url ) {
	$privacy_url = home_url( '/privacy-policy/' );
}
?>
<dialog
	id="enquiry-modal"
	class="enquiry-dialog"
	closedby="any"
	aria-labelledby="enquiry-modal-title"
>
	<div class="enquiry-dialog__surface">
		<header class="enquiry-dialog__header">
			<h2 id="enquiry-modal-title" class="enquiry-dialog__title">
				<?php esc_html_e( 'Register your interest', 'aberdeen' ); ?>
			</h2>
			<button
				type="button"
				class="enquiry-dialog__close"
				data-dialog-close
				aria-label="<?php esc_attr_e( 'Close Register your interest dialog', 'aberdeen' ); ?>"
			>
				<svg width="20" height="20" viewBox="0 0 20 20" fill="none" aria-hidden="true">
					<path d="M4 4L16 16M16 4L4 16" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
				</svg>
			</button>
		</header>

		<div class="enquiry-dialog__body">
			<form id="enquiry-form" class="enquiry-form" novalidate>
				<div class="visually-hidden" aria-hidden="true">
					<label for="enquiry-company-website"><?php esc_html_e( 'Website', 'aberdeen' ); ?></label>
					<input type="text" id="enquiry-company-website" name="company_website" tabindex="-1" autocomplete="off">
				</div>

				<div class="enquiry-form__grid">
					<div class="form-field form-field--full">
						<label class="form-field__label" for="enq-enquiring-as">
							<?php esc_html_e( 'I am enquiring as', 'aberdeen' ); ?> <span class="req-star" aria-hidden="true">*</span>
						</label>
						<select
							id="enq-enquiring-as"
							name="enquiring_as"
							class="form-field__control"
							required
							aria-invalid="false"
							data-error="err-enquiring-as"
						>
							<option value="" disabled selected><?php esc_html_e( 'Select an option', 'aberdeen' ); ?></option>
							<?php foreach ( $enquirers as $value => $label ) : ?>
								<option value="<?php echo esc_attr( $value ); ?>"><?php echo esc_html( $label ); ?></option>
							<?php endforeach; ?>
						</select>
						<p id="err-enquiring-as" class="field-error" hidden>
							<?php esc_html_e( 'Please select who you are enquiring as.', 'aberdeen' ); ?>
						</p>
					</div>

					<div class="form-field">
						<label class="form-field__label" for="enq-level">
							<?php esc_html_e( 'Level of interest', 'aberdeen' ); ?> <span class="req-star" aria-hidden="true">*</span>
						</label>
						<select
							id="enq-level"
							name="level"
							class="form-field__control"
							required
							aria-invalid="false"
							data-error="err-level"
						>
							<option value="" disabled selected><?php esc_html_e( 'Select an option', 'aberdeen' ); ?></option>
							<?php foreach ( $levels as $value => $label ) : ?>
								<option value="<?php echo esc_attr( $value ); ?>"><?php echo esc_html( $label ); ?></option>
							<?php endforeach; ?>
						</select>
						<p id="err-level" class="field-error" hidden>
							<?php esc_html_e( 'Please select a level of interest.', 'aberdeen' ); ?>
						</p>
					</div>

					<div class="form-field">
						<label class="form-field__label" for="enq-programme">
							<?php esc_html_e( 'Programme of interest', 'aberdeen' ); ?> <span class="req-star" aria-hidden="true">*</span>
						</label>
						<select
							id="enq-programme"
							name="programme"
							class="form-field__control"
							required
							aria-invalid="false"
							data-error="err-programme"
						>
							<option value="" disabled selected><?php esc_html_e( 'Select an option', 'aberdeen' ); ?></option>
						</select>
						<p id="err-programme" class="field-error" hidden>
							<?php esc_html_e( 'Please select a programme of interest.', 'aberdeen' ); ?>
						</p>
					</div>

					<div class="form-field">
						<label class="form-field__label" for="enq-first-name">
							<?php esc_html_e( 'First name', 'aberdeen' ); ?> <span class="req-star" aria-hidden="true">*</span>
						</label>
						<input
							type="text"
							id="enq-first-name"
							name="first_name"
							class="form-field__control"
							autocomplete="given-name"
							required
							aria-invalid="false"
							data-error="err-first-name"
						>
						<p id="err-first-name" class="field-error" hidden>
							<?php esc_html_e( 'Please enter your first name.', 'aberdeen' ); ?>
						</p>
					</div>

					<div class="form-field">
						<label class="form-field__label" for="enq-last-name">
							<?php esc_html_e( 'Last name', 'aberdeen' ); ?> <span class="req-star" aria-hidden="true">*</span>
						</label>
						<input
							type="text"
							id="enq-last-name"
							name="last_name"
							class="form-field__control"
							autocomplete="family-name"
							required
							aria-invalid="false"
							data-error="err-last-name"
						>
						<p id="err-last-name" class="field-error" hidden>
							<?php esc_html_e( 'Please enter your last name.', 'aberdeen' ); ?>
						</p>
					</div>

					<div class="form-field">
						<label class="form-field__label" for="enq-country">
							<?php esc_html_e( 'Country', 'aberdeen' ); ?> <span class="req-star" aria-hidden="true">*</span>
						</label>
						<select
							id="enq-country"
							name="country"
							class="form-field__control"
							autocomplete="country-name"
							required
							aria-invalid="false"
							data-error="err-country"
						>
							<option value="" disabled selected><?php esc_html_e( 'Select an option', 'aberdeen' ); ?></option>
							<?php foreach ( $countries as $country ) : ?>
								<option value="<?php echo esc_attr( $country ); ?>"><?php echo esc_html( $country ); ?></option>
							<?php endforeach; ?>
						</select>
						<p id="err-country" class="field-error" hidden>
							<?php esc_html_e( 'Please select a country.', 'aberdeen' ); ?>
						</p>
					</div>

					<div class="form-field">
						<label class="form-field__label" for="enq-city">
							<?php esc_html_e( 'City', 'aberdeen' ); ?> <span class="req-star" aria-hidden="true">*</span>
						</label>
						<select
							id="enq-city"
							name="city"
							class="form-field__control"
							required
							aria-invalid="false"
							data-error="err-city"
						>
							<option value="" disabled selected><?php esc_html_e( 'Select an option', 'aberdeen' ); ?></option>
						</select>
						<p id="err-city" class="field-error" hidden>
							<?php esc_html_e( 'Please select a city.', 'aberdeen' ); ?>
						</p>
					</div>

					<div class="form-field">
						<label class="form-field__label" for="enq-phone">
							<?php esc_html_e( 'Phone number', 'aberdeen' ); ?> <span class="req-star" aria-hidden="true">*</span>
						</label>
						<input
							type="tel"
							id="enq-phone"
							name="phone"
							class="form-field__control"
							value="+91 "
							autocomplete="tel"
							required
							pattern="^\+?[0-9\s\-()]{7,22}$"
							aria-invalid="false"
							data-error="err-phone"
						>
						<p id="err-phone" class="field-error" hidden>
							<?php esc_html_e( 'Please enter a valid phone number (e.g. +91 9876543210).', 'aberdeen' ); ?>
						</p>
					</div>

					<div class="form-field">
						<label class="form-field__label" for="enq-email">
							<?php esc_html_e( 'Email', 'aberdeen' ); ?> <span class="req-star" aria-hidden="true">*</span>
						</label>
						<input
							type="email"
							id="enq-email"
							name="email"
							class="form-field__control"
							autocomplete="email"
							required
							aria-invalid="false"
							data-error="err-email"
						>
						<p id="err-email" class="field-error" hidden>
							<?php esc_html_e( 'Please enter a valid email address (for example name@example.com).', 'aberdeen' ); ?>
						</p>
					</div>
				</div>

				<div class="enquiry-form__footer">
					<p class="enquiry-form__consent">
						<?php echo esc_html( $consent_text ); ?>
						<a href="<?php echo esc_url( $privacy_url ); ?>" target="_blank" rel="noopener noreferrer">
							<?php esc_html_e( 'Privacy Policy', 'aberdeen' ); ?>
						</a>
					</p>

					<p id="enquiry-form-status" class="enquiry-form__status" role="status" aria-live="polite" hidden></p>

					<button type="submit" class="btn btn--yellow enquiry-form__submit" id="enquiry-submit-btn">
						<?php esc_html_e( 'Submit', 'aberdeen' ); ?>
					</button>
				</div>
			</form>

			<div id="enquiry-thankyou" class="enquiry-thankyou" role="status" aria-live="polite" hidden>
				<div class="enquiry-thankyou__icon" aria-hidden="true">
					<svg width="24" height="24" viewBox="0 0 24 24" fill="none">
						<circle cx="12" cy="12" r="9.5" stroke="currentColor" stroke-width="1.6"/>
						<path d="M8.2 12.2L10.8 14.8L16 9.4" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
					</svg>
				</div>
				<div class="enquiry-thankyou__content">
					<h3 class="enquiry-thankyou__title" data-thankyou-title>
						<?php echo esc_html( aberdeen_get_mod( 'aberdeen_thankyou_title', __( 'Thank you for registering your interest', 'aberdeen' ) ) ); ?>
					</h3>
					<p class="enquiry-thankyou__text" data-thankyou-message>
						<?php echo esc_html( aberdeen_get_mod( 'aberdeen_thankyou_message', __( "We'll send you helpful information and updates about this programme, the application process, and more.", 'aberdeen' ) ) ); ?>
					</p>
				</div>
			</div>
		</div>
	</div>
</dialog>
