<?php

class Modules_Export_VanillaWxrTest extends \WP_UnitTestCase {

	public function tear_down() {
		RecordingStreamWrapper::unregister();

		parent::tear_down();
	}

	/**
	 * The vanilla WXR export never needs to resolve an external entity, so the
	 * parser must neither open one nor substitute its contents into the WXR.
	 *
	 * @group export
	 */
	public function test_loadWxr_withExternalEntity_neverOpensIt() {
		$marker = 'PB-SECRET-' . wp_generate_password( 12, false );
		RecordingStreamWrapper::register( $marker );

		$wxr = '<?xml version="1.0" encoding="UTF-8"?>' .
			'<!DOCTYPE rss [<!ENTITY secret SYSTEM "pbtest://secret">]>' .
			'<rss><channel><item><post_type>post</post_type><title>Chapter &secret;</title></item></channel></rss>';

		$class = new \ReflectionClass( \Pressbooks\Modules\Export\WordPress\VanillaWxr::class );
		$dom = $class->getMethod( 'loadWxr' )->invoke( $class->newInstanceWithoutConstructor(), $wxr );

		$this->assertSame( [], RecordingStreamWrapper::$opened, 'The parser opened an external entity.' );
		$this->assertStringNotContainsString( $marker, $dom->textContent );
	}
}
