/**
 * Customizer preview: apply colour, font and layout changes straight away,
 * mirroring sp_design_css() in inc/customizer.php.
 */
( function ( api, cfg ) {
	'use strict';

	var style = document.createElement( 'style' );
	style.id = 'sp-design-live';
	document.head.appendChild( style );

	// Same colour maths as sp_mix_color(): amount > 0 mixes with white, < 0 with black.
	function mix( hex, amount ) {
		hex = String( hex || '' ).replace( '#', '' );
		if ( hex.length === 3 ) {
			hex = hex[0] + hex[0] + hex[1] + hex[1] + hex[2] + hex[2];
		}
		if ( ! /^[0-9a-f]{6}$/i.test( hex ) ) {
			return null;
		}
		var target = amount > 0 ? 255 : 0;
		var a = Math.abs( amount );
		var out = '#';
		for ( var i = 0; i < 6; i += 2 ) {
			var c = parseInt( hex.substr( i, 2 ), 16 );
			var v = Math.round( c + ( target - c ) * a );
			out += ( v < 16 ? '0' : '' ) + v.toString( 16 );
		}
		return out;
	}

	function get( id ) {
		var s = api( id );
		return s ? s.get() : undefined;
	}

	function render() {
		var vars = {};
		var css = '';

		var primary = get( 'sp_color_primary' );
		if ( primary && primary.toLowerCase() !== cfg.colors.sp_color_primary ) {
			vars[ '--sp-navy' ] = primary;
			vars[ '--sp-primary' ] = primary;
			vars[ '--sp-primary-20' ] = mix( primary, -0.25 );
			vars[ '--sp-navy-deep' ] = mix( primary, -0.55 );
			vars[ '--sp-primary-30' ] = mix( primary, 0.12 );
			vars[ '--sp-primary-90' ] = mix( primary, 0.85 );
			vars[ '--sp-primary-container' ] = mix( primary, 0.85 );
			vars[ '--sp-on-primary-container' ] = mix( primary, -0.7 );
		}
		var accent = get( 'sp_color_accent' );
		if ( accent && accent.toLowerCase() !== cfg.colors.sp_color_accent ) {
			vars[ '--sp-secondary' ] = accent;
			vars[ '--sp-vermilion' ] = mix( accent, 0.15 );
			vars[ '--sp-secondary-50' ] = mix( accent, 0.15 );
			vars[ '--sp-secondary-container' ] = mix( accent, 0.92 );
			vars[ '--sp-on-secondary-container' ] = mix( accent, -0.75 );
		}
		var background = get( 'sp_color_background' );
		if ( background && background.toLowerCase() !== cfg.colors.sp_color_background ) {
			vars[ '--sp-surface' ] = background;
		}
		var text = get( 'sp_color_text' );
		if ( text && text.toLowerCase() !== cfg.colors.sp_color_text ) {
			vars[ '--sp-on-surface' ] = text;
		}

		var heading = get( 'sp_font_heading' );
		if ( heading && cfg.fonts[ heading ] ) {
			vars[ '--sp-font-display' ] = cfg.fonts[ heading ];
		}
		var body = get( 'sp_font_body' );
		if ( body && cfg.fonts[ body ] ) {
			vars[ '--sp-font-body' ] = cfg.fonts[ body ];
		}

		var spacing = cfg.presets.spacing[ get( 'sp_section_spacing' ) ];
		if ( spacing ) {
			vars[ '--sp-section-gap' ] = spacing[0] + 'px';
			vars[ '--sp-section' ] = spacing[1] + 'px';
			vars[ '--sp-section-lg' ] = spacing[2] + 'px';
		}
		var corners = cfg.presets.corners[ get( 'sp_corner_style' ) ];
		if ( corners ) {
			vars[ '--sp-radius-sm' ] = corners[0] + 'px';
			vars[ '--sp-radius' ] = corners[1] + 'px';
		}

		css += ':root{';
		Object.keys( vars ).forEach( function ( name ) {
			if ( vars[ name ] ) {
				css += name + ':' + vars[ name ] + ';';
			}
		} );
		css += '}';

		var width = get( 'sp_page_width' );
		if ( width ) {
			css += '.sp-container{max-width:' + parseInt( width, 10 ) + 'px;}';
		}

		style.textContent = css;
	}

	[
		'sp_color_primary', 'sp_color_accent', 'sp_color_background', 'sp_color_text',
		'sp_font_heading', 'sp_font_body',
		'sp_page_width', 'sp_section_spacing', 'sp_corner_style'
	].forEach( function ( id ) {
		api( id, function ( setting ) {
			setting.bind( render );
		} );
	} );
}( wp.customize, window.spDesign ) );
