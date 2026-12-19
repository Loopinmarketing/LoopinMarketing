/**
 * Contact form: character counter, inline errors and sending without a page
 * reload. Without JavaScript the form still works (the page reloads).
 */
( function () {
	var form = document.querySelector( '.loopin-form' );
	if ( ! form || ! window.fetch || ! window.FormData ) {
		return;
	}

	var message = form.querySelector( '#loopin-message' );
	var counter = form.querySelector( '[data-loopin-count]' );
	var result = form.querySelector( '.loopin-form__result' );
	var button = form.querySelector( '.loopin-form__submit' );
	var buttonText = button ? button.textContent : '';

	// Arriving from a price plan button (?service=...&plan=...): pick the service
	// and start the message with the chosen plan.
	if ( window.URLSearchParams ) {
		var params = new URLSearchParams( window.location.search );
		var wantService = ( params.get( 'service' ) || '' ).slice( 0, 60 );
		var wantPlan = ( params.get( 'plan' ) || '' ).slice( 0, 80 );
		var serviceSelect = form.querySelector( '#loopin-service' );

		if ( serviceSelect && wantService ) {
			Array.prototype.forEach.call( serviceSelect.options, function ( option ) {
				if ( option.value === wantService ) {
					serviceSelect.value = wantService;
				}
			} );
		}

		if ( message && wantPlan && serviceSelect && serviceSelect.value === wantService && '' === message.value ) {
			message.value = 'Hi, I’m interested in the ' + wantPlan + ' plan for ' + wantService + '.';
		}
	}

	if ( message && counter ) {
		var update = function () {
			counter.textContent = message.value.length;
		};
		message.addEventListener( 'input', update );
		update();
	}

	function clearErrors() {
		form.querySelectorAll( '.loopin-field__error' ).forEach( function ( el ) {
			el.remove();
		} );
		form.querySelectorAll( '[aria-invalid="true"]' ).forEach( function ( el ) {
			el.removeAttribute( 'aria-invalid' );
		} );
	}

	function showErrors( errors ) {
		var first = null;
		Object.keys( errors || {} ).forEach( function ( name ) {
			var input = form.querySelector( '[name="' + name + '"]' );
			if ( ! input ) {
				return;
			}
			input.setAttribute( 'aria-invalid', 'true' );
			var note = document.createElement( 'span' );
			note.className = 'loopin-field__error';
			note.id = name + '-error';
			note.textContent = errors[ name ];
			input.setAttribute( 'aria-describedby', note.id );
			( input.closest( '.loopin-field' ) || input.parentNode ).appendChild( note );
			first = first || input;
		} );
		if ( first ) {
			first.focus();
		}
	}

	function showResult( text, ok ) {
		result.innerHTML = '';
		var p = document.createElement( 'p' );
		p.className = 'loopin-form__notice ' + ( ok ? 'is-success' : 'is-error' );
		p.setAttribute( 'role', ok ? 'status' : 'alert' );
		p.textContent = text;
		result.appendChild( p );
	}

	form.addEventListener( 'submit', function ( event ) {
		event.preventDefault();
		clearErrors();
		result.innerHTML = '';
		button.disabled = true;
		button.textContent = 'Sending…';

		// getAttribute: form.action would return the hidden input named "action".
		fetch( form.getAttribute( 'action' ), {
			method: 'POST',
			body: new FormData( form ),
			headers: { Accept: 'application/json' },
			credentials: 'same-origin',
		} )
			.then( function ( response ) {
				return response.json();
			} )
			.then( function ( json ) {
				if ( json && json.success ) {
					form.reset();
					if ( counter ) {
						counter.textContent = '0';
					}
					showResult( json.data.message, true );
				} else {
					var data = ( json && json.data ) || {};
					showErrors( data.errors );
					showResult( data.message || 'Something went wrong. Please try again.', false );
				}
			} )
			.catch( function () {
				showResult( 'Could not send right now. Please try again in a minute.', false );
			} )
			.finally( function () {
				button.disabled = false;
				button.textContent = buttonText;
			} );
	} );
} )();
