/**
 * Customizer live preview support
 */
( function( $ ) {
    wp.customize( 'bbh_lite_copyright_text', function( value ) {
        value.bind( function( newval ) {
            var siteName = wp.customize( 'blogname' )();
            var year = new Date().getFullYear();
            var text = newval.replace( '{{year}}', year ).replace( '{{site}}', siteName );
            $( '.footer-copyright' ).html( text );
        } );
    } );

    wp.customize( 'blogname', function( value ) {
        value.bind( function( newval ) {
            $( '.site-title a' ).text( newval );
        } );
    } );

    wp.customize( 'blogdescription', function( value ) {
        value.bind( function( newval ) {
            $( '.site-description' ).text( newval );
        } );
    } );
} )( jQuery );
