<?php
/**
 * Phone number helpers, used by the `clean_phone` and `format_phone` Twig filters:
 *
 *   <a href="tel:{{ phone|clean_phone }}">{{ phone|format_phone }}</a>
 *
 * These replace earlier versions that used the giggsey/libphonenumber-for-php
 * library with Canada as the default region. They handle North American (NANP)
 * numbers without a library; other numbers are passed through, cleaned but not
 * reformatted. For full international support, use libphonenumber instead.
 *
 * @package BootstrapTwig
 */

/**
 * Clean a phone number for use in a `tel:` link.
 *
 * Returns E.164 format (e.g. "+16045551234") for 10-digit North American numbers,
 * with or without a leading 1. Numbers written with a leading "+" keep their
 * country code. Anything else is reduced to its digits.
 *
 * @param string|null $phone Phone number as entered, e.g. "(604) 555-1234".
 * @return string Cleaned number, or an empty string if it has no digits.
 */
function bootstrap_twig_clean_phone( $phone ) {
	$phone  = trim( (string) $phone );
	$digits = preg_replace( '/\D+/', '', $phone );

	if ( '' === $digits ) {
		return '';
	}

	if ( str_starts_with( $phone, '+' ) ) {
		return '+' . $digits;
	}

	if ( 10 === strlen( $digits ) ) {
		return '+1' . $digits;
	}

	if ( 11 === strlen( $digits ) && '1' === $digits[0] ) {
		return '+' . $digits;
	}

	return $digits;
}

/**
 * Format a phone number for display.
 *
 * North American numbers are formatted as "(604) 555-1234". Other numbers are
 * returned unchanged (trimmed), since formatting them correctly needs
 * country-specific rules.
 *
 * @param string|null $phone Phone number as entered, e.g. "604.555.1234".
 * @return string Formatted number.
 */
function bootstrap_twig_format_phone( $phone ) {
	$clean = bootstrap_twig_clean_phone( $phone );

	if ( 12 === strlen( $clean ) && str_starts_with( $clean, '+1' ) ) {
		return sprintf( '(%s) %s-%s', substr( $clean, 2, 3 ), substr( $clean, 5, 3 ), substr( $clean, 8 ) );
	}

	return trim( (string) $phone );
}
