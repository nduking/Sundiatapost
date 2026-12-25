/**
 * Customizer sidebar: the homepage "Sections & order" list.
 * Writes "hero,intro,!lead,…" ("!" = hidden) to the hidden input, which the
 * Customizer saves as the sp_home_layout setting.
 */
( function ( $ ) {
	'use strict';

	function save( $list ) {
		var items = [];
		$list.children( '.sp-layout-item' ).each( function () {
			var $item = $( this );
			var visible = $item.find( '.sp-layout-visible' ).prop( 'checked' );
			$item.toggleClass( 'is-hidden', ! visible );
			items.push( ( visible ? '' : '!' ) + $item.data( 'key' ) );
		} );
		var $children = $list.children( '.sp-layout-item' );
		$children.find( '.sp-layout-up' ).prop( 'disabled', false ).first().prop( 'disabled', true );
		$children.find( '.sp-layout-down' ).prop( 'disabled', false ).last().prop( 'disabled', true );
		$list.siblings( '.sp-layout-value' ).val( items.join( ',' ) ).trigger( 'change' );
	}

	function init( $list ) {
		if ( $list.data( 'spReady' ) ) {
			return;
		}
		$list.data( 'spReady', true );

		$list.sortable( {
			handle: '.sp-layout-handle',
			axis: 'y',
			containment: 'parent',
			update: function () { save( $list ); }
		} );

		$list.on( 'change', '.sp-layout-visible', function () { save( $list ); } );

		$list.on( 'click', '.sp-layout-up, .sp-layout-down', function () {
			var $item = $( this ).closest( '.sp-layout-item' );
			if ( $( this ).hasClass( 'sp-layout-up' ) ) {
				$item.prev( '.sp-layout-item' ).before( $item );
			} else {
				$item.next( '.sp-layout-item' ).after( $item );
			}
			save( $list );
			$( this ).trigger( 'focus' );
		} );
	}

	wp.customize.bind( 'ready', function () {
		wp.customize.control( 'sp_home_layout', function ( control ) {
			control.deferred.embedded.done( function () {
				init( control.container.find( '.sp-layout-list' ) );
			} );
		} );
	} );
}( jQuery ) );
