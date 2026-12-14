<?php

class Modules_Import_OdfTest extends \WP_UnitTestCase {
	use utilsTrait;

	/**
	 * @var \Pressbooks\Modules\Import\Odf\Odt
	 */
	protected $odt;

	/**
	 * @var string
	 */
	protected $tmp_dir;

	/**
	 * @group import
	 */
	public function set_up() {
		parent::set_up();

		$this->odt = new \Pressbooks\Modules\Import\Odf\Odt();
		$this->tmp_dir = $this->_createTmpDir();
	}

	public function tear_down() {
		RecordingStreamWrapper::unregister();
		\Pressbooks\Utility\rmrdir( $this->tmp_dir );

		parent::tear_down();
	}

	/**
	 * A document that declares a DTD is rejected whatever its encoding, and its
	 * external entities are never opened: not read into the chapter titles shown
	 * to the uploader, nor fetched at all. UTF-16 hides the DOCTYPE from a check
	 * on the raw bytes.
	 *
	 * @group import
	 * @dataProvider xmlEncodingProvider
	 */
	public function test_setCurrentImportOption_withExternalEntity_rejectsDocumentWithoutOpeningEntity( string $encoding ) {
		$tmp_dir = $this->tmp_dir;
		$marker = 'PB-SECRET-' . wp_generate_password( 12, false );
		RecordingStreamWrapper::register( $marker );

		$content = '<?xml version="1.0" encoding="' . $encoding . '"?>' .
			'<!DOCTYPE office:document-content [<!ENTITY secret SYSTEM "pbtest://secret">]>' .
			'<office:document-content xmlns:office="urn:oasis:names:tc:opendocument:xmlns:office:1.0" xmlns:text="urn:oasis:names:tc:opendocument:xmlns:text:1.0" office:version="1.2">' .
			'<office:body><office:text><text:h text:outline-level="1">Chapter &secret;</text:h></office:text></office:body>' .
			'</office:document-content>';
		$upload = $this->createOdtUpload( "{$tmp_dir}/test.odt", $this->_encodeXml( $content, $encoding ) );

		$result = $this->odt->setCurrentImportOption( $upload );

		$this->assertSame( [], RecordingStreamWrapper::$opened, 'The parser opened an external entity.' );
		$this->assertFalse( $result );
		$this->assertStringNotContainsString( $marker, serialize( get_option( 'pressbooks_current_import' ) ) );
	}

	/**
	 * @group import
	 * @dataProvider xmlEncodingProvider
	 */
	public function test_setCurrentImportOption_withHeading_readsChapterTitleInEitherEncoding( string $encoding ) {
		$tmp_dir = $this->tmp_dir;

		$content = '<?xml version="1.0" encoding="' . $encoding . '"?>' .
			'<office:document-content xmlns:office="urn:oasis:names:tc:opendocument:xmlns:office:1.0" xmlns:text="urn:oasis:names:tc:opendocument:xmlns:text:1.0" office:version="1.2">' .
			'<office:body><office:text>' .
			'<text:h text:outline-level="1">Chapitre Ünë &amp; Deux</text:h>' .
			'<text:p>Body text.</text:p>' .
			'</office:text></office:body>' .
			'</office:document-content>';
		$upload = $this->createOdtUpload( "{$tmp_dir}/test.odt", $this->_encodeXml( $content, $encoding ) );

		$result = $this->odt->setCurrentImportOption( $upload );

		$this->assertTrue( $result );
		$this->assertSame( [ 'Chapitre Ünë & Deux' ], get_option( 'pressbooks_current_import' )['chapters'] );
	}

	public function xmlEncodingProvider(): array {
		return [
			'UTF-8' => [ 'UTF-8' ],
			'UTF-16' => [ 'UTF-16' ],
		];
	}

	/**
	 * Build a minimal .odt: the mimetype, the manifest and the content part.
	 */
	private function createOdtUpload( string $path, string $content_xml ): array {
		$manifest = '<?xml version="1.0" encoding="UTF-8"?>' .
			'<manifest:manifest xmlns:manifest="urn:oasis:names:tc:opendocument:xmlns:manifest:1.0" manifest:version="1.2">' .
			'<manifest:file-entry manifest:full-path="/" manifest:media-type="application/vnd.oasis.opendocument.text"/>' .
			'<manifest:file-entry manifest:full-path="content.xml" manifest:media-type="text/xml"/>' .
			'</manifest:manifest>';

		return [
			'file' => $this->_createZip( $path, [
				'mimetype' => 'application/vnd.oasis.opendocument.text',
				'META-INF/manifest.xml' => $manifest,
				'content.xml' => $content_xml,
			] ),
			'url' => null,
			'type' => 'application/vnd.oasis.opendocument.text',
		];
	}
}
