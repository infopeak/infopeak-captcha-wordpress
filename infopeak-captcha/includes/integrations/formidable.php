<?php
/**
 * Formidable Forms. Loaded when Formidable Forms is active.
 *
 * Formidable may come with InfoPeak Captcha as one of its own captcha types (Formidable >
 * Global Settings > Captcha/Spam). A form with a Captcha field, while that type is chosen and
 * has a site key, is left to Formidable: no second widget and no second check.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// True when InfoPeak Captcha is Formidable's chosen captcha type and has a site key, so
// Formidable shows and checks its own Captcha fields with it. Formidable falls back to
// reCAPTCHA for a type it does not know, so the widget's class name tells which one it is.
function ipkcap_frm_own_type_is_infopeak() {
	if ( class_exists( 'FrmCaptchaFactory' ) && is_callable( array( 'FrmCaptchaFactory', 'get_settings_object' ) ) ) {
		$own = FrmCaptchaFactory::get_settings_object();
		if ( is_object( $own ) && method_exists( $own, 'get_element_class_name' ) && method_exists( $own, 'has_pubkey' ) ) {
			return 'infopeak-captcha' === $own->get_element_class_name() && $own->has_pubkey();
		}
	}
	// The settings Formidable keeps it under, should the classes look different in another version.
	$settings = is_callable( array( 'FrmAppHelper', 'get_settings' ) ) ? FrmAppHelper::get_settings() : null;
	return is_object( $settings ) && isset( $settings->active_captcha ) && 'infopeak' === $settings->active_captcha && ! empty( $settings->infopeak_pubkey );
}

// True when Formidable's own InfoPeak Captcha protects this form.
function ipkcap_frm_has_own_captcha( $form_id ) {
	$form_id = (int) $form_id;
	if ( ! $form_id || ! is_callable( array( 'FrmField', 'get_all_types_in_form' ) ) || ! ipkcap_frm_own_type_is_infopeak() ) {
		return false;
	}
	return ! empty( FrmField::get_all_types_in_form( $form_id, 'captcha' ) );
}

// True when the site owner put a widget in the form themselves, in an HTML field or the
// form's own custom HTML. That widget is the one that is checked.
function ipkcap_frm_has_placed_widget( $form ) {
	$html = array();
	if ( isset( $form->options ) && is_array( $form->options ) ) {
		foreach ( array( 'before_html', 'after_html', 'submit_html' ) as $key ) {
			if ( isset( $form->options[ $key ] ) && is_string( $form->options[ $key ] ) ) {
				$html[] = $form->options[ $key ];
			}
		}
	}
	foreach ( (array) FrmField::get_all_types_in_form( $form->id, 'html' ) as $field ) {
		if ( is_object( $field ) && isset( $field->description ) && is_string( $field->description ) ) {
			$html[] = $field->description;
		}
	}
	return (bool) preg_match( '~class\s*=\s*["\'][^"\']*(?<![\w-])infopeak-captcha(?![\w-])~i', implode( ' ', $html ) );
}

// Right in front of the submit button. Formidable fires this for the form's own submit
// button and for a Submit field, whatever the button's custom HTML looks like.
add_action( 'frm_before_submit_btn', function ( $args = array() ) {
	$form = is_array( $args ) && isset( $args['form'] ) && is_object( $args['form'] ) && isset( $args['form']->id ) ? $args['form'] : null;
	if ( ! ipkcap_integration_active( 'enable_formidable' ) || ( $form && ipkcap_frm_has_own_captcha( $form->id ) ) ) {
		return;
	}
	ipkcap_enqueue_for_forms();
	if ( $form && ipkcap_frm_has_placed_widget( $form ) ) {
		return;
	}
	ipkcap_print_widget();
} );

// Runs in Formidable's own validation (FrmEntryValidate::validate), for normal and AJAX
// submissions alike, before the entry is created and before any email or other action.
add_filter( 'frm_validate_entry', function ( $errors, $values ) {
	$form_id = is_array( $values ) && isset( $values['form_id'] ) ? (int) $values['form_id'] : 0;
	if ( ! $form_id || ! ipkcap_integration_active( 'enable_formidable' ) || ipkcap_frm_has_own_captcha( $form_id ) ) {
		return $errors;
	}
	// Entries added or edited in wp-admin have no widget.
	if ( is_admin() && ! wp_doing_ajax() ) {
		return $errors;
	}
	// Another field already failed, so nothing is saved: keep the token unspent and the
	// quota untouched.
	if ( ! empty( $errors ) ) {
		return $errors;
	}
	// A token can be confirmed once. Should Formidable validate twice in the same request,
	// the first answer stands; it is never kept beyond this request.
	if ( ! empty( $GLOBALS['ipkcap_frm_passed'][ $form_id ] ) ) {
		return $errors;
	}
	if ( ipkcap_posted_token_valid() ) {
		$GLOBALS['ipkcap_frm_passed'][ $form_id ] = true;
	} else {
		// Not a field ID, so Formidable shows it with the errors for the whole form.
		$errors['infopeak-captcha'] = ipkcap_error_message();
	}
	return $errors;
}, 10, 2 );

// After a refused AJAX submit Formidable fires frmFormErrors on the document with the
// form. When it draws the form again after a submit (for example "show the form" after
// the message), the widget in the new markup has not been started; running the loader
// again starts it, as the loader only sets up widgets it has not seen before.
ipkcap_add_form_script(
	<<<'JS'
(function () {
	ipkcapForms.resetOn('frmFormErrors', function (e, form) { return form; }, { jquery: true });
	var loader = null;
	function startNew() {
		var tag = document.getElementById('infopeak-captcha-js');
		if (loader || !tag || !tag.src || !document.querySelector('.frm_forms .infopeak-captcha:not(.ipk-cap)')) return;
		loader = document.createElement('script');
		loader.src = tag.src;
		loader.onload = loader.onerror = function () { loader.remove(); loader = null; };
		document.body.appendChild(loader);
	}
	if (window.jQuery) jQuery(document).on('frmFormComplete', startNew);
})();
JS
);
