// Select2 library for catalog admin and other pages that need it
// We need to attach select2 to the global jQuery (loaded by WordPress admin)
// so that inline scripts can use $().select2()
import select2 from 'select2';
import 'select2/dist/css/select2.css';

// The bundled module exports a function that registers the plugin on the jQuery instance passed to it
if ( window.jQuery && window.jQuery.fn && ! window.jQuery.fn.select2 ) {
	select2( window, window.jQuery );
}
