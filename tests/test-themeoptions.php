<?php

class ThemeOptionsTest extends \WP_UnitTestCase {
    use utilsTrait;

	/**
	 * @var \Pressbooks\Modules\ThemeOptions\Admin
	 * @group themeoptions
	 */
	protected $themeOptions;

	/**
	 * @group themeoptions
	 */
	public function set_up() {
		parent::set_up();
		$this->themeOptions = new \Pressbooks\Modules\ThemeOptions\Admin();
	}

	/**
	 * @group themeoptions
	 */
	public function test_getTabs() {
		$val = $this->themeOptions->getTabs();
		$this->assertTrue( is_array( $val ) );
		$this->assertArrayHasKey( 'web', $val );
	}

	/**
	 * @group themeoptions
	 */
	public function test_loadTabs() {
		global $wp_registered_settings;
		$this->_book(); // We need Book Info now :(

		$this->themeOptions->loadTabs();
		$this->assertArrayHasKey( 'pressbooks_theme_options_ebook', $wp_registered_settings );
	}

	/**
	 * @group themeoptions
	 */
	public function test_setPermissions() {
		$val = $this->themeOptions->setPermissions( '' );
		$this->assertEquals( 'edit_others_posts', $val );
	}

	/**
	 * @group themeoptions
	 */
	public function test_render() {
		ob_start();
		$this->themeOptions->render();
		$output = ob_get_clean();
		$this->assertStringContainsString( 'PDF Options', $output );
		$this->assertStringContainsString( '<nav class="nav-tab-wrapper" aria-label="Theme Options">', $output );
		$this->assertStringContainsString( 'aria-current="page"', $output );
	}

	/**
	 * @group themeoptions
	 */
	public function test_afterSwitchTheme() {
		$option = 'pressbooks_theme_options_pdf';
		$val = get_option( $option, 'notset' );
		$this->assertEquals( 'notset', $val );

		update_option( $option, [ 'pdf_body_font_size' => 9999 ] );
		$this->themeOptions->afterSwitchTheme();

		$val = get_option( $option, 0 );
		$this->assertTrue( is_array( $val ) );
		$this->assertArrayHasKey( 'pdf_body_font_size', $val );
		$this->assertNotEquals( 9999, $val['pdf_body_font_size'] );
	}

	/**
	 * @group themeoptions
	 */
	public function test_renderCollapseSections() {
		$args = [ __( 'Collapse sections in webbook', 'pressbooks' ) ];

		$options = new \Pressbooks\Modules\ThemeOptions\WebOptions( [ 'collapse_sections' => 1 ] );
		unset( $options->options['part_title'] );
		ob_start();
		$options->renderCollapseSections( $args );
		$buffer = ob_get_clean();
		$this->assertStringContainsString( 'name="pressbooks_theme_options_web[collapse_sections]"', $buffer );
		$this->assertMatchesRegularExpression( "/checked=['\"]checked['\"]/", $buffer );

		$options = new \Pressbooks\Modules\ThemeOptions\WebOptions(
			[
				'collapse_sections' => 1,
				'part_title' => 1,
			]
		);
		ob_start();
		$options->renderCollapseSections( $args );
		$buffer = ob_get_clean();
		$this->assertMatchesRegularExpression( "/checked=['\"]checked['\"]/", $buffer );

		$options = new \Pressbooks\Modules\ThemeOptions\WebOptions( [ 'part_title' => 1 ] );
		unset( $options->options['collapse_sections'] );
		ob_start();
		$options->renderCollapseSections( $args );
		$buffer = ob_get_clean();
		$this->assertStringNotContainsString( 'checked=', $buffer );

		$options = new \Pressbooks\Modules\ThemeOptions\WebOptions( [] );
		unset( $options->options['part_title'], $options->options['collapse_sections'] );
		ob_start();
		$options->renderCollapseSections( $args );
		$buffer = ob_get_clean();
		$this->assertStringNotContainsString( 'checked=', $buffer );
	}
}
