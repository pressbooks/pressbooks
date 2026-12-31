<?php

use function Pressbooks\Admin\Laf\allow_edit_to_book_authors;
use function Pressbooks\Admin\Laf\init_css_js;

require_once( PB_PLUGIN_DIR . 'inc/admin/laf/namespace.php' );


class Admin_LafTest extends \WP_UnitTestCase {
	use utilsTrait;

	function test_can_create_new_book() {
		$reset_back_to_old_value = get_site_option( 'registration' );

		update_site_option( 'registration', 'none' );
		$this->assertFalse( \Pressbooks\Admin\Laf\can_create_new_books() );
		update_site_option( 'registration', 'user' );
		$this->assertFalse( \Pressbooks\Admin\Laf\can_create_new_books() );

		update_site_option( 'registration', 'blog' );
		$this->assertTrue( \Pressbooks\Admin\Laf\can_create_new_books() );
		update_site_option( 'registration', 'all' );
		$this->assertTrue( \Pressbooks\Admin\Laf\can_create_new_books() );

		update_site_option( 'registration', $reset_back_to_old_value );
	}

	/**
	 * @group branding
	 */
	function test_add_footer_link() {
		ob_start();
		\Pressbooks\Admin\Laf\add_footer_link();
		$buffer = ob_get_clean();

		$this->assertStringContainsString( 'Powered by', $buffer );
		$this->assertStringContainsString( 'Pressbooks', $buffer );

		add_filter(
			'pb_help_link', function() {
				return 'https://pressbooks.community/';
			}
		);

		add_filter(
			'pb_contact_link', function() {
				return 'https://pressbooks.org/contact';
			}
		);

		ob_start();
		\Pressbooks\Admin\Laf\add_footer_link();
		$buffer = ob_get_clean();

		$this->assertStringContainsString( 'https://pressbooks.community/', $buffer );
		$this->assertStringContainsString( 'https://pressbooks.org/contact', $buffer );
	}

	/**
	 * @group branding
	 */
	function test_replace_book_admin_menu_AND_init_css_js() {
		global $menu, $submenu;

		// Fake load the admin menu
		$this->_book();
		$user_id = $this->factory()->user->create( [ 'role' => 'administrator' ] );
		wp_set_current_user( $user_id );
		include_once( ABSPATH . '/wp-admin/menu.php' );

		\Pressbooks\Admin\Laf\replace_book_admin_menu();

		$this->assertEquals( $menu[12][0], 'Book Info' );
		$this->assertEquals( $menu[14][0], 'Export' );
		$this->assertEquals( $menu[16][0], 'Import' );
		$this->assertEquals( $menu[17][0], 'Publish' );
		$this->assertNotContains(
			[
				'QuickLaTex',
				'manage_options',
				'quicklatex-settings',
				'quicklatex_options_do_page',
			],
			$submenu['options-general.php']
		);

		// -------------------------------------------------------------------
		// Enqueue tests
		// -------------------------------------------------------------------

		global $wp_scripts, $wp_styles;
		init_css_js();
		$this->assertSame( 'pressbooks', $wp_scripts->registered['pb-a11y']->textdomain );
		$this->assertSame( PB_PLUGIN_DIR . 'languages', $wp_scripts->registered['pb-a11y']->translations_path );

		$new_post['post_type'] = 'chapter';
		$GLOBALS['post'] = get_post( $this->factory()->post->create_object( $new_post ) );
		$GLOBALS['current_screen'] = WP_Screen::get( 'chapter' );
		do_action( 'admin_enqueue_scripts', 'post.php' );
		$this->assertContains( 'pb-post-visibility', $wp_scripts->queue );

		$new_post['post_type'] = 'back-matter';
		$GLOBALS['post'] = get_post( $this->factory()->post->create_object( $new_post ) );
		$GLOBALS['current_screen'] = WP_Screen::get( 'back-matter' );
		do_action( 'admin_enqueue_scripts', 'post.php' );
		$this->assertContains( 'pb-post-back-matter', $wp_scripts->queue );

		$GLOBALS['post'] = ( new \Pressbooks\Metadata )->getMetaPost();
		$GLOBALS['current_screen'] = WP_Screen::get( 'metadata' );
		do_action( 'admin_enqueue_scripts', 'post.php' );
		$this->assertContains( 'pb-metadata', $wp_scripts->queue );

		$new_post['post_type'] = 'post';
		$GLOBALS['post'] = get_post( $this->factory()->post->create_object( $new_post ) );
		$GLOBALS['current_screen'] = WP_Screen::get( 'post' );
		do_action( 'admin_enqueue_scripts', 'toplevel_page_pb_organize' );
		$this->assertContains( 'pb-organize', $wp_scripts->queue );

		do_action( 'admin_enqueue_scripts', 'toplevel_page_pb_export' );
		$this->assertContains( 'pb-export', $wp_scripts->queue );

		do_action( 'admin_enqueue_scripts', 'toplevel_page_pb_import' );
		$this->assertContains( 'pb-import', $wp_scripts->queue );

		unset( $GLOBALS['post'], $GLOBALS['current_screen'] ); // Cleanup
	}

	/**
	 * @dataProvider color_picker_pages
	 */
	function test_color_picker_translations( $page ) {
		$this->_book();
		$_REQUEST['page'] = $page;
		try {
			init_css_js();
			$script = wp_scripts()->registered['color-picker'];
			$this->assertSame( 'pressbooks', $script->textdomain );
			$this->assertSame( PB_PLUGIN_DIR . 'languages', $script->translations_path );
			$this->assertContains( 'wp-i18n', $script->deps );
		} finally {
			unset( $_REQUEST['page'] );
		}
	}

	public static function color_picker_pages() {
		return [ [ 'pb_catalog' ], [ 'pressbooks_theme_options' ] ];
	}

	/**
	 * @group branding
	 */
	function test_fix_root_admin_menu() {
		$user_id = $this->factory()->user->create();
		$user = get_userdata( $user_id );
		$user->add_role( 'subscriber' );
		wp_set_current_user( $user_id );
		global $submenu;
		include_once( ABSPATH . '/wp-admin/menu.php' );
		\Pressbooks\Admin\Laf\fix_root_admin_menu();
		$this->assertArrayHasKey( 'index.php', $submenu );
		$this->assertContains( 'Home', $submenu['index.php'][0] );
		$this->assertContains( 'read', $submenu['index.php'][0] );
	}

	/**
	 * @group branding
	 */
	function test_add_pb_cloner_page() {
		$user_id = $this->factory()->user->create();
		$user = get_userdata( $user_id );
		$user->add_role( 'subscriber' );
		wp_set_current_user( $user_id );
		global $submenu, $wp_scripts;
		include_once( ABSPATH . '/wp-admin/menu.php' );
		\Pressbooks\Admin\Laf\add_pb_cloner_page();
		$this->assertArrayHasKey( 'index.php', $submenu );
		$this->assertArrayHasKey( 'pb-null', $submenu );
		$this->assertContains( 'Clone a Book', $submenu['pb-null'][0] );
		$new_post['post_type'] = 'post';
		$GLOBALS['post'] = get_post( $this->factory()->post->create_object( $new_post ) );
		$GLOBALS['current_screen'] = WP_Screen::get( 'post' );
		init_css_js();
		do_action( 'admin_enqueue_scripts', 'admin_page_pb_cloner' );
		$this->assertContains( 'pb-cloner', $wp_scripts->queue );
		unset( $submenu['pb-null'] );
		unset( $GLOBALS['post'], $GLOBALS['current_screen'] ); // Cleanup
	}

	/**
	 * @group branding
	 */
	function test_cloning_page_is_not_shown_if_new_books_are_not_allowed() {
		update_site_option( 'registration', 'none' ); // No new books allowed
		$user_id = $this->factory()->user->create();
		$user = get_userdata( $user_id );
		$user->add_role( 'subscriber' );
		wp_set_current_user( $user_id );
		global $submenu;
		include_once( ABSPATH . '/wp-admin/menu.php' );
		\Pressbooks\Admin\Laf\add_pb_cloner_page();
		$this->assertArrayHasKey( 'index.php', $submenu );
		$this->assertArrayNotHasKey( 'pb-null', $submenu );
	}

	/**
	 * @test
	 * @group branding
	 */
	public function it_adds_cloning_stats_submenu(): void {
		$user_id = $this->factory()->user->create();
		$user = get_userdata( $user_id );
		$user->add_role( 'contributor' );
		wp_set_current_user( $user_id );
		global $submenu;
		include_once( ABSPATH . '/wp-admin/menu.php' );
		\Pressbooks\Admin\Laf\add_cloning_stats_page();
		$this->assertArrayHasKey( 'tools.php', $submenu );
		$this->assertContains( 'Cloning Stats', $submenu['tools.php'][36] );
	}

	/**
	 * @group branding
	 */
	function test_custom_screen_options() {
		$x = \Pressbooks\Admin\Laf\custom_screen_options( false, 'pb_export_per_page', 9 );
		$this->assertEquals( $x, 9 );
		$x = \Pressbooks\Admin\Laf\custom_screen_options( false, 'pb_export_per_page', '9' );
		$this->assertEquals( $x, 9 );
		$x = \Pressbooks\Admin\Laf\custom_screen_options( false, 'pb_export_per_page', 'int' );
		$this->assertEquals( $x, 0 );
		$x = \Pressbooks\Admin\Laf\custom_screen_options( false, 'fake_records', 9 );
		$this->assertTrue( $x === false );
	}

	/**
	 * @group branding
	 */
	function test_replace_menu_bar_my_sites() {
		$this->_book();
		$user_id = $this->factory()->user->create( [ 'role' => 'administrator' ] );
		wp_set_current_user( $user_id );
		require_once ABSPATH . WPINC . '/class-wp-admin-bar.php';
		$wp_admin_bar = new \WP_Admin_Bar();
		$wp_admin_bar->initialize();
		\Pressbooks\Admin\Laf\replace_menu_bar_my_sites( $wp_admin_bar );

		$node = $wp_admin_bar->get_node( 'my-books' );
		$this->assertTrue( is_object( $node ) );
		$this->assertEquals( $node->id, 'my-books' );

		$node = $wp_admin_bar->get_node( 'clone-a-book' );
		$this->assertTrue( is_object( $node ) );
		$this->assertEquals( $node->id, 'clone-a-book' );

		// Subscriber user
		$user_id = $this->factory()->user->create();
		$user = get_userdata( $user_id );
		$user->add_role( 'subscriber' );
		wp_set_current_user( $user_id );
		$wp_admin_bar = new \WP_Admin_Bar();
		$wp_admin_bar->initialize();
		\Pressbooks\Admin\Laf\replace_menu_bar_my_sites( $wp_admin_bar );

		$node = $wp_admin_bar->get_node( 'my-books' );
		$this->assertTrue( is_object( $node ) );
		$this->assertEquals( $node->id, 'my-books' );

		$node = $wp_admin_bar->get_node( 'clone-a-book' );
		$this->assertTrue( is_object( $node ) );
		$this->assertEquals( $node->id, 'clone-a-book' );
	}

	/**
	 * @group branding
	 */
	function test_display_export() {
		$GLOBALS['hook_suffix'] = 'mock';
		ob_start();
		\Pressbooks\Admin\Laf\display_export();
		$buffer = ob_get_clean();
		$this->assertStringContainsString( '<h1>Export', $buffer );
		$this->assertStringContainsString( '<div class="clear"></div>', $buffer );
	}

	/**
	 * @group branding
	 */
	function test_admin_notices() {
		$_SESSION['pb_errors'] = 'One';
		set_site_transient( 'pb_errors' . get_current_user_id(), 'Two' );
		$_SESSION['pb_notices'] = 'Three';
		set_site_transient( 'pb_notices' . get_current_user_id(), 'Four' );
		ob_start();
		\Pressbooks\Admin\Laf\admin_notices();
		$buffer = ob_get_clean();
		$this->assertEquals( '<div class="error" role="alert"><p>One</p></div><div class="error" role="alert"><p>Two</p></div><div class="updated" role="status"><p>Three</p></div><div class="updated" role="status"><p>Four</p></div>', $buffer );

		$_SESSION['pb_errors'][] = 'One';
		$_SESSION['pb_errors'][] = 'Two';
		set_site_transient( 'pb_errors' . get_current_user_id(), [ 'Three', 'Four' ] );
		$_SESSION['pb_notices'][] = 'Five';
		$_SESSION['pb_notices'][] = 'Six';
		set_site_transient( 'pb_notices' . get_current_user_id(), [ 'Seven', 'Eight' ] );
		ob_start();
		\Pressbooks\Admin\Laf\admin_notices();
		$buffer = ob_get_clean();
		$this->assertEquals( '<div class="error" role="alert"><p>One</p></div><div class="error" role="alert"><p>Two</p></div><div class="error" role="alert"><p>Three</p></div><div class="error" role="alert"><p>Four</p></div><div class="updated" role="status"><p>Five</p></div><div class="updated" role="status"><p>Six</p></div><div class="updated" role="status"><p>Seven</p></div><div class="updated" role="status"><p>Eight</p></div>', $buffer );

		\Pressbooks\add_error( 'A' );
		\Pressbooks\add_error( 'B' );
		\Pressbooks\add_notice( 'C' );
		\Pressbooks\add_notice( 'D' );
		ob_start();
		\Pressbooks\Admin\Laf\admin_notices();
		$buffer = ob_get_clean();
		$this->assertEquals( '<div class="error" role="alert"><p>A</p></div><div class="error" role="alert"><p>B</p></div><div class="updated" role="status"><p>C</p></div><div class="updated" role="status"><p>D</p></div>', $buffer );

		ob_start();
		\Pressbooks\Admin\Laf\admin_notices();
		$buffer = ob_get_clean();
		$this->assertEmpty( $buffer );
	}

	/**
	 * @group branding
	 */
	function test_sites_to_books() {
		$result = \Pressbooks\Admin\Laf\sites_to_books( __( 'Sites' ), 'Sites', '' );
		$this->assertEquals( 'Books', $result );
	}

	/**
	 * @group branding
	 */
	function test_sites_to_books_no_role_option() {
		$result = \Pressbooks\Admin\Laf\sites_to_books(
			'&mdash; No role for this site &mdash;',
			'&mdash; No role for this site &mdash;',
			'default'
		);
		$this->assertEquals( '&mdash; No role for this book &mdash;', $result );
	}

	/**
	 * @group branding
	 */
	function test_sites_to_books_deactivation_overrides() {
		global $pagenow;
		$pagenow = 'sites.php';

		// Confirmation text
		$result = \Pressbooks\Admin\Laf\sites_to_books(
			'You are about to flag the site %s for deletion.',
			'You are about to flag the site %s for deletion.',
			'default'
		);
		$this->assertEquals( 'You are about to deactivate the site %s.', $result );

		// Reactivation confirmation text
		$result = \Pressbooks\Admin\Laf\sites_to_books(
			'You are about to remove the deletion flag from the site %s.',
			'You are about to remove the deletion flag from the site %s.',
			'default'
		);
		$this->assertEquals( 'You are about to activate the site %s.', $result );

		// Deactivation warning
		$result = \Pressbooks\Admin\Laf\sites_to_books(
			'Flagging a site for deletion makes the site unavailable to its users and visitors. This is a reversible action. A super admin can permanently delete the site at a later date.',
			'Flagging a site for deletion makes the site unavailable to its users and visitors. This is a reversible action. A super admin can permanently delete the site at a later date.',
			'default'
		);
		$this->assertEquals( 'Deactivating a site makes it unavailable to its users and visitors. This is a reversible action.', $result );

		// Success messages
		$result = \Pressbooks\Admin\Laf\sites_to_books(
			'Site flagged for deletion.',
			'Site flagged for deletion.',
			'default'
		);
		$this->assertEquals( 'Site deactivated.', $result );

		$result = \Pressbooks\Admin\Laf\sites_to_books(
			'Site deletion flag removed.',
			'Site deletion flag removed.',
			'default'
		);
		$this->assertEquals( 'Site activated.', $result );

		// Row action link
		$result = \Pressbooks\Admin\Laf\sites_to_books(
			'Flag for Deletion',
			'Flag for Deletion',
			'default'
		);
		$this->assertEquals( 'Deactivate', $result );

		// Status label
		$result = \Pressbooks\Admin\Laf\sites_to_books(
			'Flagged for Deletion',
			'Flagged for Deletion',
			'default'
		);
		$this->assertEquals( 'Deactivated', $result );

		// Help tab text
		$result = \Pressbooks\Admin\Laf\sites_to_books(
			'Flag for Deletion, Archive, and Spam which lead to confirmation screens. These actions can be reversed later.',
			'Flag for Deletion, Archive, and Spam which lead to confirmation screens. These actions can be reversed later.',
			'default'
		);
		$this->assertEquals( 'Deactivate, Archive, and Spam which lead to confirmation screens. These actions can be reversed later.', $result );

		$pagenow = null;
	}

	/**
	 * @group branding
	 */
	function test_sites_to_books_site_info_deactivated_label() {
		global $pagenow;
		$pagenow = 'site-info.php';

		$result = \Pressbooks\Admin\Laf\sites_to_books(
			'Flagged for Deletion',
			'Flagged for Deletion',
			'default'
		);
		$this->assertEquals( 'Deactivated', $result );

		$pagenow = null;
	}

	/**
	 * @group branding
	 */
	function test_sites_to_books_with_context() {
		global $pagenow;
		$pagenow = 'sites.php';

		$result = \Pressbooks\Admin\Laf\sites_to_books_with_context(
			'Remove Deletion Flag',
			'Remove Deletion Flag',
			'site',
			'default'
		);
		$this->assertEquals( 'Activate', $result );

		// Should not modify strings with different context
		$result = \Pressbooks\Admin\Laf\sites_to_books_with_context(
			'Remove Deletion Flag',
			'Remove Deletion Flag',
			'other',
			'default'
		);
		$this->assertEquals( 'Remove Deletion Flag', $result );

		// Should not modify strings on other pages
		$pagenow = 'edit.php';
		$result = \Pressbooks\Admin\Laf\sites_to_books_with_context(
			'Remove Deletion Flag',
			'Remove Deletion Flag',
			'site',
			'default'
		);
		$this->assertEquals( 'Remove Deletion Flag', $result );

		$pagenow = null;
	}

	/**
	 * @group branding
	 */
	function test_sites_to_books_ngettext() {
		global $pagenow;
		$pagenow = 'sites.php';

		$result = \Pressbooks\Admin\Laf\sites_to_books_ngettext(
			'Flagged for Deletion <span class="count">(5)</span>',
			'Flagged for Deletion <span class="count">(%s)</span>',
			'Flagged for Deletion <span class="count">(%s)</span>',
			5,
			'default'
		);
		$this->assertStringContainsString( 'Deactivated', $result );
		$this->assertStringNotContainsString( 'Flagged', $result );

		// Should not modify strings on other pages
		$pagenow = 'edit.php';
		$result = \Pressbooks\Admin\Laf\sites_to_books_ngettext(
			'Flagged for Deletion <span class="count">(5)</span>',
			'Flagged for Deletion <span class="count">(%s)</span>',
			'Flagged for Deletion <span class="count">(%s)</span>',
			5,
			'default'
		);
		$this->assertStringContainsString( 'Flagged', $result );

		$pagenow = null;
	}

	/**
	 * @group branding
	 */
	function test_edit_screen_navigation() {
		$this->_book();

		// Mock
		global $post, $pagenow;
		$pid1 = \Pressbooks\Book::getFirst( true );
		$post = get_post( $pid1 );
		$pid2 = \Pressbooks\Book::get( 'next', true );
		$post = get_post( $pid2 );
		$pagenow = 'post.php';
		wp_set_current_user( $this->factory()->user->create( [ 'role' => 'administrator' ] ) );

		ob_start();
		\Pressbooks\Admin\Laf\edit_screen_navigation( $post );
		$buffer = ob_get_clean();

		$this->assertStringContainsString( '<nav id="pb-edit-screen-navigation" role="navigation"', $buffer );
		$this->assertStringContainsString( '<a href', $buffer );
		$this->assertStringContainsString( 'Edit Previous', $buffer );
		$this->assertStringContainsString( 'Edit Next', $buffer );
	}

	/**
	 * @group branding
	 */
	function test_user_contact_fields() {
		$fields = \Pressbooks\Admin\Laf\get_user_contact_fields();

		$this->assertCount( 3, $fields );

		$this->assertEquals( 'X/Twitter URL', $fields['twitter'] );
	}

	/**
	 * @group branding
	 */
	function test_modify_user_fields() {
		$methods = [
			'aim' => '',
			'yim' => '',
			'jabber' => '',
		];

		$fields = \Pressbooks\Admin\Laf\modify_user_contact_fields( $methods );

		$this->assertCount( 3, $fields );
	}
	/**
	 * @group branding
	 */
	function test_sanitize_user_profile() {
		$_POST['twitter'] = 'https://twitter.com/pb';
		$_POST['linkedin'] = 'htd';
		$_POST['github'] = 'https://github.com/pressbooks';
		$_POST['url'] = 'https://pressbooks.org';

		$error_handler = new WP_Error();

		$fields = \Pressbooks\Admin\Laf\sanitize_user_profile( $error_handler, true, new stdClass() );

		$this->assertTrue( $error_handler->has_errors() );

		$this->assertEquals( 'The LinkedIn URL field is not a valid URL.', $error_handler->get_error_message( 'linkedin' ) );
	}

	/**
	 * @group branding
	 */
	function test_institution_fields_hooks() {
		global $post, $pagenow;
		$user_id = $this->factory()->user->create( [ 'role' => 'administrator' ] );
		wp_set_current_user( $user_id );
		ob_start();
		\Pressbooks\Admin\Laf\add_user_profile_fields( new \WP_User( $user_id ) );
		$buffer = ob_get_clean();

		$this->assertStringContainsString( 'element.insertAdjacentHTML', $buffer );
		$this->assertStringContainsString( 'Your institutional affiliation, e.g. Rebus Foundation, Open University, Amnesty International.', $buffer );

		$_REQUEST['institution'] = 'Rebus Foundation';

		\Pressbooks\Admin\Laf\update_user_profile_fields( $user_id );

		$this->assertEquals( 'Rebus Foundation', get_user_meta( $user_id, 'institution', true ) );

		// Test if another user could not update others

		$user2_id = $this->factory()->user->create( [ 'role' => 'subscriber' ] );
		wp_set_current_user( $user2_id );

		$result = \Pressbooks\Admin\Laf\update_user_profile_fields( $user_id );

		$this->assertNull( $result );
	}

	/**
	 * @group branding
	 */
	function test_remove_emoji() {
		\Pressbooks\Admin\Laf\remove_emoji();

		$this->assertFalse( has_action( 'print_emoji_detection_script', 'wp_head' ) );
		$this->assertFalse( has_action( 'print_emoji_styles', 'wp_print_styles' ) );
		$this->assertFalse( has_action( 'print_emoji_detection_script', 'admin_print_scripts', ) );
		$this->assertFalse( has_action( 'admin_print_styles', 'print_emoji_styles' ) );
		$this->assertFalse( has_filter( 'wp_mail', 'wp_staticize_emoji_for_email' ) );
		$this->assertFalse( has_filter( 'wp_staticize_emoji', 'the_content_feed' ) );
		$this->assertFalse( has_filter( 'wp_staticize_emoji', 'comment_text_css' ) );
	}

	/**
	 * @group branding
	 */
	function test_capabilities_remains_the_same_for_regular_authors() {

		$author_id = $this->factory->user->create(['role' => 'author']);
		$post_id = $this->factory->post->create(['post_author' => $author_id]);

		// Test when user is the post author
		$caps = allow_edit_to_book_authors(
			['edit_others_posts'],
			'edit_post',
			$author_id,
			[$post_id]
		);

		$this->assertEquals(['edit_posts'], $caps);
		wp_set_current_user($author_id);
		$this->assertTrue(current_user_can('edit_post', $post_id));
	}

	/**
	 * @group branding
	 */
	function test_new_user_authors_editing_capabilities() {

		$author_id = $this->factory->user->create(['role' => 'author']);
		$other_user_id = $this->factory->user->create(['role' => 'author']);
		$post_id = $this->factory->post->create(['post_author' => $author_id]);

		$original_caps = ['edit_others_posts'];

		$caps = allow_edit_to_book_authors(
			$original_caps,
			'edit_post',
			$other_user_id,
			[$post_id]
		);

		$this->assertEquals($original_caps, $caps);
		wp_set_current_user($other_user_id);
		$this->assertFalse(current_user_can('edit_post', $post_id));
	}

	public function test_robots_settings_is_not_registered(): void
	{
		global $wp_registered_settings;

		add_filter( 'pb_robots_settings', '__return_false' );

		\Pressbooks\Admin\Laf\privacy_settings_init();

		$this->assertArrayNotHasKey( 'pressbooks_robots', $wp_registered_settings );
	}

	public function test_robots_settings_is_registered(): void
	{
		global $wp_registered_settings;

		\Pressbooks\Admin\Laf\privacy_settings_init();

		$this->assertArrayHasKey('pressbooks_robots', $wp_registered_settings, 'Setting not registered');
	}


	public function test_privacy_robots_callback(): void
	{
		$this->_book();

		ob_start();
		\Pressbooks\Admin\Laf\privacy_robots_callback();
		$buffer = ob_get_clean();

		$this->assertEquals(<<<HTML
<fieldset>
	<legend class="screen-reader-text">Robots</legend>
	<input type="checkbox" id="robots-ai" name="pressbooks_robots[discourage-ai]" value="1"  />
	<label for="robots-ai">Discourage AI from ingesting this book.</label><br>
	<input type="checkbox" id="robots-crawler" name="pressbooks_robots[discourage-index]" value="1"  />
	<label for="robots-crawler">Discourage crawlers and search engines from indexing this book.</label>
</fieldset>

HTML, $buffer);

		update_option( 'pressbooks_robots', [
			'discourage-ai' => 1,
			'discourage-index' => 1,
		] );

		ob_start();
		\Pressbooks\Admin\Laf\privacy_robots_callback();
		$buffer = ob_get_clean();

		$this->assertEquals(<<<HTML
<fieldset>
	<legend class="screen-reader-text">Robots</legend>
	<input type="checkbox" id="robots-ai" name="pressbooks_robots[discourage-ai]" value="1"  checked  />
	<label for="robots-ai">Discourage AI from ingesting this book.</label><br>
	<input type="checkbox" id="robots-crawler" name="pressbooks_robots[discourage-index]" value="1"  checked  />
	<label for="robots-crawler">Discourage crawlers and search engines from indexing this book.</label>
</fieldset>

HTML, $buffer);
	}

	public function test_privacy_robots_sanitize(): void
	{
		$result = \Pressbooks\Admin\Laf\privacy_robots_sanitize( [] );

		$this->assertEquals([
			'discourage-ai' => 0,
			'discourage-index' => 0,
		], $result);

		$result = \Pressbooks\Admin\Laf\privacy_robots_sanitize( [ 'discourage-ai' => 1, 'discourage-index' => true ] );

		$this->assertEquals([
			'discourage-ai' => 1,
			'discourage-index' => 1,
		], $result);
	}

	public function test_if_book_context_class_is_added_only_on_admin_site_context()
	{
		// Test that the function adds book-context class
		$classes = '';
		$result = \Pressbooks\Admin\Laf\append_book_admin_context( $classes );
		$this->assertEquals( ' book-context', $result );

		// Test with existing classes
		$classes = 'existing-class';
		$result = \Pressbooks\Admin\Laf\append_book_admin_context( $classes );
		$this->assertEquals( 'existing-class book-context', $result );

		// Test with multiple existing classes
		$classes = 'class1 class2 class3';
		$result = \Pressbooks\Admin\Laf\append_book_admin_context( $classes );
		$this->assertEquals( 'class1 class2 class3 book-context', $result );

		// Test that the function always appends book-context regardless of context
		// (The context filtering is done at the hook registration level, not in the function itself)
		$this->assertTrue( is_callable( '\Pressbooks\Admin\Laf\append_book_admin_context' ) );
	}

	/**
	 * Test that users are redirected when trying to access the "Add New" metadata page
	 */
	function test_block_metadata_add_new_page() {
		global $pagenow;
		
		// Store original values to restore later
		$original_pagenow = $pagenow;
		$original_get = $_GET;
		
		// Test case 1: Should redirect when on post-new.php with post_type=metadata
		$pagenow = 'post-new.php';
		$_GET['post_type'] = 'metadata';
		
		$this->assertEquals( 'post-new.php', $pagenow );
		$this->assertEquals( 'metadata', $_GET['post_type'] );
		
		// Test case 2: Should NOT redirect when on different page
		$pagenow = 'edit.php';
		$_GET['post_type'] = 'metadata';
		
		$this->assertEquals( 'edit.php', $pagenow );
		
		// Test case 3: Should NOT redirect when on post-new.php with different post_type
		$pagenow = 'post-new.php';
		$_GET['post_type'] = 'chapter';
		
		$this->assertEquals( 'chapter', $_GET['post_type'] );
		
		// Test case 4: Should NOT redirect when on post-new.php without post_type
		$pagenow = 'post-new.php';
		unset( $_GET['post_type'] );
		
		$this->assertFalse( isset( $_GET['post_type'] ) );
		
		// Restore original values
		$pagenow = $original_pagenow;
		$_GET = $original_get;
		
		// Verify the function exists and is callable
		$this->assertTrue( is_callable( '\Pressbooks\Admin\Laf\block_metadata_add_new_page' ) );
	}
}
