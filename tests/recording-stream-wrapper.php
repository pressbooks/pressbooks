<?php

/**
 * A stream wrapper that records every URI opened through it and serves fixed contents.
 *
 * Point an XML external entity at it to see whether a parser dereferences the entity
 * at all, rather than only whether the contents end up in the output.
 */
class RecordingStreamWrapper {

	const SCHEME = 'pbtest';

	/**
	 * @var string[] URIs opened since register()
	 */
	public static $opened = [];

	/**
	 * @var string Served for any URI
	 */
	private static $contents = '';

	/**
	 * @var resource Set by PHP
	 */
	public $context;

	/**
	 * @var int
	 */
	private $position = 0;

	public static function register( string $contents ): void {
		self::$opened = [];
		self::$contents = $contents;
		stream_wrapper_register( self::SCHEME, self::class );
	}

	public static function unregister(): void {
		if ( in_array( self::SCHEME, stream_get_wrappers(), true ) ) {
			stream_wrapper_unregister( self::SCHEME );
		}
	}

	public function stream_open( $path, $mode, $options, &$opened_path ) {
		self::$opened[] = $path;
		$this->position = 0;

		return true;
	}

	public function stream_read( $count ) {
		$chunk = substr( self::$contents, $this->position, $count );
		$this->position += strlen( $chunk );

		return $chunk;
	}

	public function stream_eof() {
		return $this->position >= strlen( self::$contents );
	}

	public function stream_stat() {
		return [];
	}

	public function url_stat( $path, $flags ) {
		return [];
	}
}
