<?php

use Pressbooks\Admin\Dashboard\Invitations;

class Admin_InvitationsTest extends \WP_UnitTestCase {
	use utilsTrait;

	/**
	 * @test
	 */
	public function it_retrieves_pending_invitations(): void {
		$this->_book();

		$role = [ 'name' => 'author'];
		$key = wp_generate_password( 20, false );
		$user = get_userdata( $this->factory()->user->create() );

		wp_set_current_user( $user->ID );

		$meta_key = 'new_user_' . $key;

		$this->assertEmpty( Invitations::getPendingInvitations() );

		add_option( $meta_key, [
			'user_id' => $user->ID,
			'email' => $user->user_email,
			'role' => $role['name'],
		] );

		do_action( 'invite_user', $user->ID, $role, $key );

		$invitations = Invitations::getPendingInvitations();

		$this->assertNotEmpty( $invitations );

		$invitation = $invitations->first();

		$this->assertArrayHasKey( 'accept_link', $invitation );
		$this->assertArrayHasKey( 'role', $invitation );
		$this->assertArrayHasKey( 'book_url', $invitation );

		$this->assertEquals( 'Author', $invitation['role'] );
		$this->assertStringContainsString( home_url( "/newbloguser/{$key}" ), $invitation['accept_link'] );
		$this->assertStringContainsString( home_url(), $invitation['book_url'] );
	}

	/**
	 * @test
	 */
	public function it_translates_the_invited_books_role_name_and_restores_the_blog(): void {
		$this->_book();
		$book_id = get_current_blog_id();
		$user_id = $this->factory()->user->create();
		wp_set_current_user( $user_id );
		add_role( 'book_reviewer', 'Book Reviewer', [ 'read' => true ] );
		add_user_meta( $user_id, 'new_user_localized_role', [
			'blog_id' => $book_id,
			'role' => 'book_reviewer',
			'key' => 'localized-role',
		] );

		$translate_role = static function ( $translation, $text, $context, $domain ) {
			if ( $text === 'Book Reviewer' && $context === 'User role' && $domain === 'default' ) {
				return 'Bokgranskare';
			}
			return $translation;
		};
		add_filter( 'gettext_with_context', $translate_role, 10, 4 );
		switch_to_blog( get_main_site_id() );
		$original_blog_id = get_current_blog_id();
		$original_stack = $GLOBALS['_wp_switched_stack'];

		try {
			$invitation = Invitations::getPendingInvitations()->first();
			$this->assertSame( 'Bokgranskare', $invitation['role'] );
			$this->assertSame( $original_blog_id, get_current_blog_id() );
			$this->assertSame( $original_stack, $GLOBALS['_wp_switched_stack'] );
		} finally {
			remove_filter( 'gettext_with_context', $translate_role, 10 );
			restore_current_blog();
			remove_role( 'book_reviewer' );
		}
	}

	/**
	 * @test
	 */
	public function it_preserves_unknown_role_names(): void {
		$this->_book();
		$user_id = $this->factory()->user->create();
		wp_set_current_user( $user_id );
		add_user_meta( $user_id, 'new_user_unknown_role', [
			'blog_id' => get_current_blog_id(),
			'role' => 'retired_custom_role',
			'key' => 'unknown-role',
		] );

		$invitation = Invitations::getPendingInvitations()->first();
		$this->assertSame( 'retired_custom_role', $invitation['role'] );
	}
}
