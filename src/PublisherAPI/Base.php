<?php

declare(strict_types=1);

/**
 * @file
 * PublisherAPI Base abstract class.
 */

namespace ChapterThree\AppleNewsAPI\PublisherAPI;

/**
 * PublisherAPI Abstract class
 * 
 * @package    ChapterThree\AppleNewsAPI\PublisherAPI\Base
 */
abstract class Base {

  /** @var string PublisherAPI API Key ID. */
  public $api_key_id = '';

  /** @var string PublisherAPI Secret Key. */
  public $api_key_secret = '';

  /** @var string PublisherAPI Endpoint base URL. */
  public $endpoint = '';

  /** @var object HTTP client class. */
  public $client;

  /** @var string Endpoint path. */
  public $path = '';

  /** @var string HTTP Method (GET/DELETE/POST). */
  public $method = '';

  /** @var array<string, string|int> Endpoint path variables to replace. */
  public $path_args = [];

  /** @var string ISO 8601 datetime. */
  public $datetime;

  /** @var string[] Valid values for resource part Content-Type. */
  protected $valid_mimes = [
    'image/jpeg',
    'image/png',
    'image/gif',
    'application/octet-stream'
  ];

  /**
   * Initialize variables needed in the communication with the API.
   *
   * @param string $key API Key.
   * @param string $secret API Secret Key.
   * @param string $endpoint API endpoint URL.
   */
  public function __construct($key, $secret, $endpoint) {
    // Set API required variables.
    $this->api_key_id = $key;
    $this->api_key_secret = $secret;
    $this->endpoint = $endpoint;
    // ISO 8601 date and time format.
    $this->datetime = gmdate(\DateTime::ISO8601);
    // Initialize HTTP client.
    $this->setHTTPClient();
  }

  /**
   * Generate HMAC cryptographic hash.
   *
   * @param string $string Message to be hashed.
   * @param string $api_key_secret Shared secret key used for generating the HMAC.
   *
   * @return string Authorization token used in the HTTP headers.
   */
  final protected function hhmac($string, $api_key_secret) {
    $key = base64_decode($api_key_secret);
    $hashed = hash_hmac('sha256', $string, $key, true);
    $encoded = base64_encode($hashed);
    $signature = rtrim($encoded, "\n");
    return strval($signature);
  }

  /**
   * Create canonical version of the request as a byte-wise concatenation.
   *
   * @param string $string String to concatenate (see POST method).
   *
   * @return string HMAC cryptographic hash
   */
  final protected function auth($string = '') {
    $canonical = strtoupper($this->method) . $this->path() . strval($this->datetime) . $string;
    $signature = $this->hhmac($canonical, $this->api_key_secret);
    return sprintf('HHMAC; key=%s; signature=%s; date=%s',
      $this->api_key_id, $signature,
      $this->datetime
    );
  }

  /**
   * Setup HTTP client to make requests.
   */
  public function setHTTPClient(): void {
    // Example: $this->client = new \Curl\Curl;
    throw new \RuntimeException('No HTTP Client found');
  }

  /**
   * Generate HTTP request URL.
   *
   * @return string URL to create request.
   */
  protected function path() {
    $params = [];
    // Take arguments and pass them to the path by replacing {argument} tokens.
    foreach ($this->path_args as $argument => $value) {
      $params["{{$argument}}"] = (string) $value;
    }
    $path = str_replace(array_keys($params), array_values($params), $this->path);
    return $this->endpoint . $path;
  }

  /**
   * Initialize variables needed to make a request.
   *
   * @param string $method Request method (POST/GET/DELETE).
   * @param string $path Path to API endpoint.
   * @param array<string, string|int> $path_args Endpoint path arguments to replace tokens in the path.
   * @param array<string, mixed> $data Data to pass to the endpoint.
   *
   * @see PublisherAPI::post().
   */
  protected function initVars($method, $path, array $path_args, array $data): void {
    $this->method = $method;
    // Requests are signed with the current time, so refresh it every time.
    $this->datetime = gmdate(\DateTime::ISO8601);
    $this->path = $path;
    $this->path_args = $path_args;
  }

  /**
   * Set HTTP headers.
   *
   * @param array<string, string|int> $headers Associative array [header field name => value].
   */
  abstract protected function setHeaders(array $headers = []): void;

  /**
   * Remove specified header names from HTTP request.
   *
   * @param string[] $headers List of header names [header1, header2, ..., headerN].
   */
  abstract protected function unsetHeaders(array $headers = []): void;

  /**
   * Create HTTP request.
   *
   * @param array<string, mixed>|string $data Raw content of the request or associative array to pass to endpoints.
   *
   * @return mixed Decoded response body.
   */
  abstract protected function request($data);

  /**
   * Preprocess HTTP response.
   *
   * @param mixed $response Decoded response body.
   *
   * @return mixed Decoded response body.
   */
  protected function response($response) {
    // Process responsed data.
    return $response;
  }

  /**
   * Callback for successful HTTP response.
   *
   * @param mixed $response Decoded response body.
   */
  protected function onSuccessfulResponse($response): void {
    // Perform some operations on success response.
  }

  /**
   * Callback for error HTTP response.
   *
   * @param int $error_code HTTP status code.
   * @param string $error_message HTTP status message.
   * @param mixed $response Decoded response body.
   */
  protected function onErrorResponse($error_code, $error_message, $response): void {
    $message = print_r(
      [
        'code'      => $error_code,
        'message'   => $error_message,
        'response'  => $response
      ],
      true
    );
    $this->triggerError($message);
  }

  /**
   * Create GET request to a specified endpoint.
   *
   * @param string $path Path to API endpoint.
   * @param array<string, string|int> $path_args Endpoint path arguments to replace tokens in the path.
   * @param array<string, mixed> $data Raw content of the request or associative array to pass to endpoints.
   *
   * @return object|null Preprocessed structured object; NULL here, as the
   *   request itself is made by the HTTP client subclass.
   */
  public function get($path, array $path_args, array $data) {
    $this->initVars(__FUNCTION__, $path, $path_args, $data);
    return NULL;
  }

  /**
   * Create POST request to a specified endpoint.
   *
   * @param string $path Path to API endpoint.
   * @param array<string, string|int> $path_args Endpoint path arguments to replace tokens in the path.
   * @param array<string, mixed> $data Raw content of the request or associative array to pass to endpoints.
   *
   * @return object|null Preprocessed structured object; NULL here, as the
   *   request itself is made by the HTTP client subclass.
   */
  public function post($path, array $path_args, array $data) {
    $this->initVars(__FUNCTION__, $path, $path_args, $data);
    return NULL;
  }

  /**
   * Create DELETE request to a specified endpoint.
   *
   * @param string $path Path to API endpoint.
   * @param array<string, string|int> $path_args Endpoint path arguments to replace tokens in the path.
   * @param array<string, mixed> $data Raw content of the request or associative array to pass to endpoints.
   *
   * @return object|null Preprocessed structured object; NULL here, as the
   *   request itself is made by the HTTP client subclass.
   */
  public function delete($path, array $path_args, array $data) {
    $this->initVars(__FUNCTION__, $path, $path_args, $data);
    return NULL;
  }

  /**
   * Implements __get().
   *
   * @param string $name Property name.
   *
   * @return mixed Property value.
   */
  public function __get(string $name) {
    return $this->$name;
  }

  /**
   * Implements __set().
   *
   * @param string $name Property name.
   * @param mixed $value Property value. 
   */
  public function __set(string $name, $value): void {
    $this->triggerError('Undefined property via __set(): ' . $name);
  }

  /**
   * Implements __isset().
   *
   * @param string $name Property name.
   */
  public function __isset(string $name): bool {
    return isset($this->$name);
  }

  /**
   * Implements __unset().
   *
   * @param string $name Property name.
   */
  public function __unset(string $name): void {
    unset($this->$name);
  }

  /**
   * Error handler.
   *
   * @param string $message Error message to display.
   * @param int $message_type Predefined Constants
   *
   * @see http://php.net/manual/en/errorfunc.constants.php
   */
  public function triggerError($message, $message_type = E_USER_NOTICE): void {
    $trace = debug_backtrace(DEBUG_BACKTRACE_IGNORE_ARGS, 1);
    $file = $trace[0]['file'] ?? 'unknown file';
    $line = $trace[0]['line'] ?? 0;
    trigger_error($message . ' in ' . $file . ' on line ' . $line, $message_type);
  }

}
