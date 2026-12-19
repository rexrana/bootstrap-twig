/**
 * Bootstrap form validation: prevent submitting forms with the `needs-validation`
 * class while they have invalid fields, and show Bootstrap's validation styles.
 * Used by the comment form. See https://getbootstrap.com/docs/5.3/forms/validation/
 */
document.querySelectorAll( '.needs-validation' ).forEach( ( form ) => {
	form.addEventListener( 'submit', ( event ) => {
		if ( ! form.checkValidity() ) {
			event.preventDefault();
			event.stopPropagation();
		}
		form.classList.add( 'was-validated' );
	} );
} );
