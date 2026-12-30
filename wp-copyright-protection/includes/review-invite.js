/* Keep unsaved settings and the current report in place when dismissing. */
( function () {
	'use strict';
	if ( ! window.fetch || ! window.FormData ) {
		return;
	}
	document.addEventListener( 'submit', async function ( event ) {
		const form = event.target;
		if ( ! form.matches( 'form.lh-review-invite' ) ) {
			return;
		}
		event.preventDefault();
		const button = form.querySelector( 'button' );
		const error = form.querySelector( '[role=status]' );
		button.disabled = true;
		error.hidden = true;
		const body = new FormData( form );
		body.set( 'async', '1' );
		try {
			const response = await fetch( form.getAttribute( 'action' ), { method: 'POST', mode: 'same-origin', body } );
			if ( response.ok && ( await response.json() ).success ) {
				form.remove();
				return;
			}
		} catch ( exception ) {
			// Leave the invitation available for a retry.
		}
		button.disabled = false;
		error.hidden = false;
	} );
}() );
