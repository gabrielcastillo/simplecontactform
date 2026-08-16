<?php

/**
 * Simple Nonce Class
 *
 * @author Gabriel Castillo <gabriel@gabrielcastillo.net>
 * @version     1.02
 */

class SimpleNonceClass {

	protected string $form_id = '';

	private int $salt_length = 10;

	private int $expiry_time = 24;

	protected string $nonce = '';

	private string $secret = 'fHTg5VpAdKlkhJT8BhfrUt8WmreHYR0C';

	public function __construct( $form_id, $length = 10, $expiry_time = 24 ) {
		// Make sure the session has been started with sendmail.php file.
		if ( session_status() === PHP_SESSION_NONE ) {
			session_start();
		}

		$this->salt_length = $length;
		$this->form_id     = $this->sanitize( $form_id );
		$this->expiry_time = $expiry_time;
	}

    /**
     * Generate input with nonce token.
     *
     * @return string          Returns completed nonce string.
     * @throws JsonException
     */
	public function generate_nonce(): string
    {
		$data = array();

		$data['token'] = $this->generate_token();

		return json_encode(array('data' => $data), JSON_THROW_ON_ERROR);
	}

	/**
	 * Verify nonce with user submission.
	 *
	 * @param  string $nonce Colon seperated string passed from the user data.
	 * @return boolean        True/False Check if form data matches PHP Session
	 *                                   data. Using form_id as the key.
	 */
	public function verify_nonce( string $nonce ): bool
    {
		$data = $this->get_nonce_data( $nonce ); // Create array with nonce string

		$form_id = $data['form_id'];
		$secret  = $this->secret;
		$salt    = $data['salt'];
		$time    = $data['time'];
		$hash    = $data['hash'];

		if ( time() > $time ) {
			error_log( 'SESSION TIME NOT FOUND' );
			return false;
		}

		if ( isset( $_SESSION['nonce'][ $form_id ] ) ) {
			if (isset( $_SESSION['nonce'][ $form_id ] ) != md5( $nonce ) ) {
				error_log( 'SESSION NONCE MISMATCH' );
				return false;
			}
		} else {
			error_log( 'SESSION NOT FOUND' );
			return false;
		}

		$to_hash = $secret . $salt . $time;
		$re_hash = hash( 'sha256', $to_hash );

		if ( $re_hash !== $hash ) {
			return false;
		}

		return true;
	}

	/**
	 * Genreate string salt.
	 *
	 * @return string random salt string
	 */
	protected function generate_nonce_salt(): string
    {
		$chars = '1234567890qwertyuiopasdfghjklzxcvbnmQWERTYUIOPASDFGHJKLZXCVBNM';

		$char_len = strlen( $chars ) - 1;

		$output = '';

		while ( strlen( $output ) < $this->salt_length ) {
			$output .= $chars[ rand( 0, $char_len ) ];
		}

		return $output;
	}

    /**
     * Generate user nonce.
     *
     * @return string               Return colon seperated string with salt, form id, hash.
     */
	protected function generate_token(): string
    {
		$salt = $this->generate_nonce_salt();

		$time = time() + (60 * (int) $this->expiry_time);

		$to_hash = $this->secret . $salt . $time;

		$token = $salt . ':' . $this->form_id . ':' . $time . ':' . hash( 'sha256', $to_hash );

		$this->store_nonce( $token );

		return $token;
	}

	/**
	 * Converts nonce string into array
	 *
	 * @param  String  $nonce Nonce string retrieved from session data.
	 *
	 * @return Array        Nonce data string converted to array.
	 */
	protected function get_nonce_data(String $nonce ): array
    {

		$split = explode( ':', $nonce );

		if ( count( $split ) !== 4 ) {
			throw new InvalidArgumentException( 'Invalid nonce data' );
		}

		$args = array();

		$args['salt']    = $this->sanitize( $split[0] );
		$args['form_id'] = $this->sanitize( $split[1] );
		$args['time']    = (int) $this->sanitize($split[2]);
		$args['hash']    = $this->sanitize( $split[3] );

		return $args;
	}


	/**
	 * Sanitize user input
	 *
	 * @param string $value Data passed by the user
	 *
	 * @return string clean string data.
	 */
	protected function sanitize( string $value = '' ): string
    {
		$value = trim( $value );
		$value = stripslashes( $value );
		$value = htmlspecialchars( $value );

		try {
			if ( ! $this->is_valid_string( $value ) ) {
				throw new \RuntimeException( 'Validation Failed: Invalid Form ID.' );
			}
		} catch ( Exception $e ) {
			return 'Caught Exception: ' . $e->getMessage() . "\n";
		}

		return $value;
	}

	/**
	 * Validate String
	 *
	 * @param  string  $value Used form ID as value
	 *
	 * @return boolean        Checks if value is a-zA-Z0-9_-
	 */
	protected function is_valid_string(string $value ): bool
    {

		return preg_match( '/^[\p{L}\p{N}_-]+$/u', $value );
	}

    /**
     * Save user nonce data in PHP session variable.
     *
     * @param  string  $nonce  Colon seperated string, passed from form data.
     *
     * @return void          Throws exception if form id is not passed
     */
	private function store_nonce( string $nonce ): void
    {
		$_SESSION['nonce'][ $this->form_id ] = md5( $nonce );
    }
}
