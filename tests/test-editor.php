<?php

class EditorTest extends \WP_UnitTestCase {
	use utilsTrait;

	/**
	 * @group editor
	 */
	public function test_mce_valid_word_elements() {
		$array = Pressbooks\Editor\mce_valid_word_elements( [] );

		$this->assertArrayHasKey( 'paste_word_valid_elements', $array );
	}

	/**
	 * @group editor
	 */
	public function test_update_editor_style() {
		$this->_book( 'pressbooks-clarke' );
		Pressbooks\Editor\update_editor_style();

		global $blog_id;

		$this->assertFileExists( WP_CONTENT_DIR . '/uploads/sites/' . $blog_id . '/pressbooks/css/editor.css' );
	}

	/**
	 * @group editor
	 */
	public function test_add_editor_style() {
		$this->_book( 'pressbooks-clarke' );

		$file = \Pressbooks\Container::get( 'Sass' )->pathToUserGeneratedCss() . '/editor.css';
		if ( file_exists( $file ) ) {
			@unlink( $file );
		}
		$result = Pressbooks\Editor\add_editor_style();
		$this->assertFalse( $result, "Test failed. Maybe delete ($file) and try again?" );

		Pressbooks\Editor\update_editor_style();
		$result = Pressbooks\Editor\add_editor_style();
		$this->assertTrue( $result );
	}

	/**
	 * @group editor
	 */
	public function test_add_languages() {
		$array = Pressbooks\Editor\add_languages( [] );

		$this->assertContains( PB_PLUGIN_DIR . 'languages/tinymce.php', $array );
	}

	/**
	 * @group editor
	 */
	public function test_mce_buttons_2() {
		$buttons = Pressbooks\Editor\mce_buttons_2( [ 'formatselect' ] );

		$this->assertContains( 'styleselect', $buttons );
	}

	/**
	 * @group editor
	 */
	public function test_mce_buttons_3() {
		$buttons = Pressbooks\Editor\mce_buttons_3( [] );

		$this->assertContains( 'anchor', $buttons );
		$this->assertContains( 'footnote', $buttons );
		$this->assertContains( 'ftnref_convert', $buttons );
		$this->assertContains( 'latex', $buttons );
		$this->assertContains( 'glossary', $buttons );
		$this->assertContains( 'glossary_all', $buttons );
		$this->assertContains( 'wp_code', $buttons );
	}

	/**
	 * @group editor
	 */
	public function test_admin_enqueue_scripts() {
		\Pressbooks\Editor\admin_enqueue_scripts( 'post.php' );
		$this->assertTrue( wp_script_is( 'my_custom_quicktags', 'queue' ) );
		$this->assertTrue( wp_script_is( 'wp-api', 'queue' ) );
	}

	/**
	 * @group editor
	 */
	public function test_mce_button_scripts() {
		$x = Pressbooks\Editor\mce_button_scripts( [] );

		$this->assertArrayHasKey( 'table', $x );
		$this->assertArrayHasKey( 'footnote', $x );
		$this->assertArrayHasKey( 'ftnref_convert', $x );
		$this->assertArrayHasKey( 'latex', $x );
		$this->assertArrayHasKey( 'glossary', $x );
	}

	/**
	 * @group editor
	 */
	public function test_mce_before_init_insert_formats() {
		$x = Pressbooks\Editor\mce_before_init_insert_formats( [] );

		$this->assertArrayHasKey( 'style_formats', $x );
	}

	/**
	 * @group editor
	 */
	public function test_metadata_manager_default_editor_args() {
		$x = Pressbooks\Editor\metadata_manager_default_editor_args( [] );

		$this->assertArrayHasKey( 'tinymce', $x );
	}

	/**
	 * @group editor
	 */
	public function test_mce_table_editor_options() {
		$x = Pressbooks\Editor\mce_table_editor_options( [] );

		$this->assertArrayHasKey( 'table_class_list', $x );
		$this->assertArrayHasKey( 'table_cell_class_list', $x );
		$this->assertArrayHasKey( 'table_row_class_list', $x );
		$this->assertFalse( $x['table_advtab'] );
		$this->assertFalse( $x['table_cell_advtab'] );
		$this->assertFalse( $x['table_row_advtab'] );
		$this->assertTrue( $x['table_responsive_width'] );
		$this->assertTrue( $x['table_appearance_options'] );
		$this->assertTrue( $x['table_style_by_css'] );
	}

	/**
	 * @group editor
	 */
	public function test_customize_wp_link_query_args() {
		$x = \Pressbooks\Editor\customize_wp_link_query_args( [ 'post_type' => [ 'post' ] ] );

		$this->assertFalse( in_array( 'post', $x['post_type'] ) );
		$this->assertTrue( in_array( 'chapter', $x['post_type'] ) );
	}

	/**
	 * @group editor
	 */
	public function test_add_anchors_to_wp_link_query() {
		$post_title = 'Chapter With Anchor: ' . rand();
		$new_post = [
			'post_title' => $post_title,
			'post_type' => 'chapter',
			'post_status' => 'publish',
			'post_content' => "<a id='anchor1'></a>Anchor's away! <a id='anchor2'></a>Anchors going my way?",
		];
		$post_id = $this->factory()->post->create_object( $new_post );

		$results[] = [ 'ID' => $post_id, 'title' => $post_title, 'permalink' => 'https://pressbooks.test/book/chapter/anchor/', 'info' => 'Chapter' ];
		$results[] = [ 'ID' => $post_id + 2, 'title' => 'Appendix', 'permalink' => 'https://pressbooks.test/book/back-matter/appendix/', 'info' => 'Back Matter' ];
		$results[] = [ 'ID' => $post_id + 3, 'title' => 'Introduction', 'permalink' => 'https://pressbooks.test/book/front-matter/introduction/', 'info' => 'Front Matter' ];
		$results[] = [ 'ID' => $post_id + 4, 'title' => 'Main Body', 'permalink' => 'https://pressbooks.test/book/part/main-body/', 'info' => 'Part' ];
		$results[] = [ 'ID' => $post_id + 5, 'title' => 'Chapter 1', 'permalink' => 'https://pressbooks.test/book/chapter/chapter-1/', 'info' => 'Chapter' ];

		$query = [];


		// Relative to self
		$_SERVER['HTTP_REFERER'] = "https://pressbooks.test/book/wp-admin/post.php?post={$post_id}&action=edit";
		$new_results = \Pressbooks\Editor\add_anchors_to_wp_link_query( $results, $query );
		$this->assertEquals( $new_results[1]['permalink'], '#anchor1' );
		$this->assertEquals( $new_results[2]['permalink'], '#anchor2' );

		// Link to another chapter
		$_SERVER['HTTP_REFERER'] = "https://pressbooks.test/book/wp-admin/post.php?post=" . ( $post_id + 999 ) . "&action=edit";
		$new_results = \Pressbooks\Editor\add_anchors_to_wp_link_query( $results, $query );
		$this->assertEquals( $new_results[1]['permalink'], 'https://pressbooks.test/book/chapter/anchor#anchor1' );
		$this->assertEquals( $new_results[2]['permalink'], 'https://pressbooks.test/book/chapter/anchor#anchor2' );

		// An empty results array should not be modified
		$new_results = \Pressbooks\Editor\add_anchors_to_wp_link_query( [], $query );
		$this->assertEmpty( $new_results );
	}

	/**
	 * @group editor
	 */
	public function test_show_kitchen_sink() {
		$result = \Pressbooks\Editor\show_kitchen_sink( [] );
		$this->assertFalse( $result['wordpress_adv_hidden'] );
	}

	/**
	 * @group editor
	 */
	public function test_force_classic_editor_mode() {
		update_option( 'classic-editor-replace', 'no-replace' );
		$this->assertEquals( 'no-replace', get_option( 'classic-editor-replace' ) );
		\Pressbooks\Editor\hide_gutenberg();
		$this->assertTrue( has_filter( 'use_block_editor_for_post_type' ) );
		$this->assertFalse( is_plugin_active( 'gutenberg/gutenberg.php' ) );
		$this->assertEquals( 'replace', get_option( 'classic-editor-replace' ) );
	}

	/**
	 * @group editor
	 */
	public function test_fix_table_header_cells() {
		// Test comprehensive table: td→th conversion, attributes, empty cells, tbody preservation
		$input = '<table class="grid" border="0"><thead><tr><td>Header 1</td><td class="test">Header 2</td><td colspan="2">Header 3</td><td></td><th>  </th><th colspan="1" class="existing">Already TH</th></tr></thead><tbody><tr><td>Data 1</td><td>Data 2</td><td>Data 3</td><td></td></tr></tbody></table>';
		$result = \Pressbooks\Editor\fix_table_header_cells( wp_slash( $input ) );

		// Non-empty td should convert to th with attributes preserved
		$this->assertStringContainsString( '<th>Header 1</th>', $result );
		$this->assertStringContainsString( '<th class=\"test\">Header 2</th>', $result );
		$this->assertStringContainsString( '<th colspan=\"2\">Header 3</th>', $result );
		$this->assertStringContainsString( '<th colspan=\"1\" class=\"existing\">Already TH</th>', $result );
		// Empty cells should become td
		$this->assertStringContainsString( '<td></td>', $result );
		$this->assertStringContainsString( '<th>  </th>', $result );
		// Table attributes preserved without double-encoding
		$this->assertStringContainsString( 'class=\"grid\"', $result );
		$this->assertStringContainsString( 'border=\"0\"', $result );
		$this->assertStringNotContainsString( '&quot;&quot;', $result );
		// tbody should remain unchanged
		$this->assertStringContainsString( '<tbody><tr><td>Data 1</td><td>Data 2</td><td>Data 3</td><td></td></tr></tbody>', $result );

		// Test edge cases: no thead, no tables, empty content
		$this->assertEquals( wp_slash( '<table><tbody><tr><td>Data</td></tr></tbody></table>' ), \Pressbooks\Editor\fix_table_header_cells( wp_slash( '<table><tbody><tr><td>Data</td></tr></tbody></table>' ) ) );
		$this->assertEquals( wp_slash( '<p>Just text</p>' ), \Pressbooks\Editor\fix_table_header_cells( wp_slash( '<p>Just text</p>' ) ) );
		$this->assertEquals( '', \Pressbooks\Editor\fix_table_header_cells( '' ) );

		// Test comprehensive content: LaTeX, UTF-8, quotes, mixed HTML
		$input_complex = '<p>LaTeX: \[ f(x) = \frac{1}{2} \]</p><p>There are "double quotes" and \'single quotes\'.</p><span class="strong">Bold</span><table><thead><tr><td>\[ x = y \]</td><td>Café</td><td>Niño</td><td>"Curly"</td><td>中文</td><td>\sum_{i=1}^{n} i</td></tr></thead><tbody><tr><td>Data</td></tr></tbody></table><p>After</p>';
		$result_complex = \Pressbooks\Editor\fix_table_header_cells( wp_slash( $input_complex ) );
		// LaTeX preserved with double backslashes (slashed output)
		$this->assertStringContainsString( '\\\\[ f(x) = \\\\frac{1}{2} \\\\]', $result_complex );
		$this->assertStringContainsString( '<th>\\\\[ x = y \\\\]</th>', $result_complex );
		$this->assertStringContainsString( '<th>\\\\sum_{i=1}^{n} i</th>', $result_complex );
		// UTF-8 characters preserved as HTML entities
		$this->assertStringContainsString( '<th>Caf&eacute;</th>', $result_complex );
		$this->assertStringContainsString( '<th>Ni&ntilde;o</th>', $result_complex );
		$this->assertStringContainsString( '<th>&#20013;&#25991;</th>', $result_complex );
		$this->assertStringContainsString( '<th>\"Curly\"</th>', $result_complex );
		// Quotes and HTML elements preserved
		$this->assertStringContainsString( '\"double quotes\"', $result_complex );
		$this->assertStringContainsString( "\\'single quotes\\'", $result_complex );
		$this->assertStringContainsString( '<span class=\"strong\">Bold</span>', $result_complex );
		$this->assertStringContainsString( '<p>After</p>', $result_complex );
		// tbody unchanged
		$this->assertStringContainsString( '<tbody><tr><td>Data</td></tr></tbody>', $result_complex );
	}
}
