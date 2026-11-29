jQuery( function( $ ) {

	// Refresh the cart menu item (and its dropdown) when an item is added or removed.
	$( document.body ).on( 'edd_cart_item_removed edd_cart_item_added', function() {
		var data = {
			security: wpbf_edd_fragments.nonce,
			action: 'wpbf_edd_fragments',
		};

		$.ajax( {
			type: 'POST',
			url: wpbf_edd_fragments.ajaxurl,
			data: data,
			success: function( response ) {
				var $fresh = $( $.parseHTML( String( response ).trim() ) ).filter( '.wpbf-edd-menu-item' ).first();

				if ( ! $fresh.length ) {
					return;
				}

				// Replace each cart menu item (the menu's li, the mobile header's div) with the fresh one, keeping its
				// own tag. Putting the markup inside the old item nested a cart item in a cart item.
				$( '.wpbf-edd-menu-item' ).each( function() {
					var $item   = $( this );
					var hovered = $item.is( ':hover' );
					var $new    = $( '<' + this.tagName.toLowerCase() + '>' ).attr( 'class', $fresh.attr( 'class' ) ).html( $fresh.html() );

					$item.replaceWith( $new );

					// Keep the dropdown open while the pointer is still on it.
					if ( hovered ) {
						$new.find( '.wpbf-edd-sub-menu' ).show();
					}
				} );
			}
		} );

	} );

} );
