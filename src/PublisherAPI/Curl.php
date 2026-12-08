<?php

declare(strict_types=1);

/**
 * @file
 * PublisherAPI cURL HTTP client integration class.
 */

namespace ChapterThree\AppleNewsAPI\PublisherAPI;

/**
 * PublisherAPI cURL HTTP client.
 * 
 * @package    ChapterThree\AppleNewsAPI\PublisherAPI\Curl
 * @subpackage ChapterThree\AppleNewsAPI\PublisherAPI\Base
 */
class Curl extends Base {

  /** @var string CRLF */
  const EOL = "\r\n";

  /** @var \Curl\Curl HTTP client. */
  public $client;

  /** @var string Multipat data boundary unique string. */
  private $boundary;

  /**
   * Initialize variables needed in the communication with the API.
   *
   * @param string $key API Key.
   * @param string $secret API Secret Key.
   * @param string $endpoint API endpoint URL.
   */
  public function __construct($key, $secret, $endpoint) {
    parent::__construct($key, $secret, $endpoint);
    $this->boundary = md5(uniqid() . microtime());
  }

  /**
   * Setup HTTP client to make requests.
   */
  public function setHTTPClient(): void {
    // Use PHP Curl Class
    // @see https://github.com/php-curl-class/php-curl-class
    $this->client = new \Curl\Curl;
    // Apple requires TLS 1.2 or later.
    $this->client->setOpt(CURLOPT_SSLVERSION, CURL_SSLVERSION_TLSv1_2);
  }

  /**
   * Set HTTP headers.
   *
   * @param array<string, string|int> $headers Associative array [header field name => value].
   */
  protected function setHeaders(array $headers = []): void {
    foreach ($headers as $property => $value) {
      $this->client->setHeader($property, $value);
    }
  }

  /**
   * Remove specified header names from HTTP request.
   *
   * @param string[] $headers List of header names [header1, header2, ..., headerN].
   */
  protected function unsetHeaders(array $headers = []): void {
    foreach ($headers as $property) {
      $this->client->unsetHeader($property);
    }
  }

  /**
   * Create HTTP request.
   *
   * @param array<string, mixed>|string $data Raw content of the request or associative array to pass to endpoints.
   *
   * @return mixed Decoded response body.
   */
  protected function request($data) {
    $response = NULL;
    try {
      if ($this->method == 'delete') {
        $response = $this->client->{$this->method}($this->path(), [], $data);
      }
      else {
        $response = $this->client->{$this->method}($this->path(), $data);
      }
    }
    catch (\Exception $e) {
      // Throw an expection if something goes wrong.
      $this->triggerError($e->getMessage());
    }
    return $this->response($response);
  }

  /**
   * Preprocess HTTP response.
   *
   * @param mixed $response Decoded response body.
   *
   * @return mixed Decoded response body.
   */
  protected function response($response) {
    // Check for HTTP response error codes.
    if ($this->client->error) {
      $this->onErrorResponse(
        is_int($this->client->errorCode) ? $this->client->errorCode : 0,
        is_string($this->client->errorMessage) ? $this->client->errorMessage : '',
        $response
      );
    }
    else {
      $this->onSuccessfulResponse($response);
    }
    return $response;
  }

  /**
   * Create GET request to a specified endpoint.
   *
   * @param string $path API endpoint path.
   * @param array<string, string|int> $path_args Endpoint path arguments to replace tokens in the path.
   * @param array<string, mixed> $data Query parameters, e.g. pageSize, pageToken, fromDate,
   *   toDate and sortDir for the article search endpoints.
   *
   * @return mixed Decoded response body: an object for a JSON response, NULL when
   *   there is no body (for example 204 No Content).
   */
  public function get($path, array $path_args = [], array $data = []) {
    parent::get($path, $path_args, $data);
    // Query parameters are part of the URL that gets signed.
    if (!empty($data)) {
      $this->path .= (strpos($this->path, '?') === FALSE ? '?' : '&') .
        http_build_query($data, '', '&', PHP_QUERY_RFC3986);
      $data = [];
    }
    $this->setHeaders(
      [
        'Authorization' => $this->auth()
      ]
    );
    // Drop headers left over from a previous POST on the same client.
    $this->unsetHeaders(
      [
        'Content-Type',
        'Content-Length'
      ]
    );
    return $this->request($data);
  }

  /**
   * Create DELETE request to a specified endpoint.
   *
   * @param string $path API endpoint path.
   * @param array<string, string|int> $path_args Endpoint path arguments to replace tokens in the path.
   * @param array<string, mixed> $data Raw content of the request or associative array to pass to endpoints.
   *
   * @return mixed Decoded response body: an object for a JSON response, NULL when
   *   there is no body (for example 204 No Content).
   */
  public function delete($path, array $path_args = [], array $data = []) {
    parent::delete($path, $path_args, $data);
    $this->setHeaders(
      [
        'Authorization' => $this->auth()
      ]
    );
    // Drop headers left over from a previous POST on the same client.
    $this->unsetHeaders(
      [
        'Content-Type',
        'Content-Length'
      ]
    );
    // Likewise drop the body of a previous POST: without this the reused
    // handle would send it again with the DELETE request.
    $this->client->setOpt(CURLOPT_HTTPGET, TRUE);
    return $this->request($data);
  }

  /**
   * Create POST request to a specified endpoint.
   *
   * @param string $path API endpoint path.
   * @param array<string, string|int> $path_args Endpoint path arguments to replace tokens in the
   *   path.
   * @param array<string, mixed> $data Associative array to pass to endpoints, with keys:
   *   - json - JSON string.
   *   - files - Array of file paths keyed on URL used to reference file in json.
   *   - metadata - JSON string, or an array to encode as JSON.
   *
   * @return mixed Decoded response body: an object for a JSON response, NULL when
   *   there is no body (for example 204 No Content).
   */
  public function post($path, array $path_args, array $data = []) {
    parent::post($path, $path_args, $data);

    // JSON string to be posted to PublisherAPI instead of article.json file.
    $json = $this->jsonPart($data['json'] ?? NULL, 'json');

    // Article assests (article.json, images, fonts etc...).
    $files = isset($data['files']) && is_array($data['files']) ? $data['files'] : [];

    // Raw HTTP contents of the POST request.
    $multiparts = [];

    // Make sure you don't submit article.json if you passing json
    // as a parameter to Post method.
    if (!empty($json)) {
      $multiparts[] = $this->multipartPart(
        [
          'name'      => 'article',
          'filename'  => 'article.json',
          'mimetype'  => 'application/json',
          'size'      => strlen($json)
        ],
        'application/json',
        $json
      );
    }

    // Article metadata.
    $metadata = $this->jsonPart($data['metadata'] ?? NULL, 'metadata');
    if (!empty($metadata)) {
      $multiparts[] = $this->multipartPart(
        [
          'name' => 'metadata'
        ],
        'application/json',
        $metadata
      );
    }

    // Process each file and generate multipart form data.
    foreach ($files as $url => $path) {
      if (!is_string($path)) {
        $this->triggerError('File path for ' . $url . ' is not a string.');
        continue;
      }
      $url = (string) $url;
      // Load file information.
      $info = $this->getFileInformation($path);
      $multiparts[] = $this->multipartPart(
        [
          'filename'   => pathinfo($url, PATHINFO_BASENAME),
          'name'       => pathinfo($url, PATHINFO_FILENAME),
          'size'       => $info['size'],
        ],
        ($info['extension'] == 'json') ? 'application/json' : $info['mimetype'],
        $info['contents']
      );
    }

    // Set content type and boundary token.
    $content_type = sprintf('multipart/form-data; boundary=%s', $this->boundary);

    // Put together all the multipart data.
    $contents = $this->multipartFinalize($multiparts);

    // String to add to generate Authorization hash.
    $string = $content_type . $contents;

    // Make sure no USERAGENET in headers.
    $this->client->setOpt(CURLOPT_USERAGENT, NULL);
    $this->setHeaders(
      [
        'Accept'          => 'application/json',
        'Content-Type'    => $content_type,
        'Content-Length'  => strlen($contents),
        'Authorization'   => $this->auth($string)
      ]
    );
    // Send POST request.
    return $this->request($contents);
  }

  /**
   * Prepares the article or metadata part of a POST request.
   *
   * @param mixed $value A JSON string, or an array or object (for example a
   *   Document) to encode as JSON. NULL or an empty value means no part.
   * @param string $name Name of the part, for error messages.
   *
   * @return string JSON string; empty if there is nothing to send.
   */
  protected function jsonPart(mixed $value, string $name): string {
    if ($value === NULL || $value === '' || $value === []) {
      return '';
    }
    if (is_string($value)) {
      return $value;
    }
    if (!is_array($value) && !is_object($value)) {
      throw new \InvalidArgumentException('"' . $name . '" must be a JSON string, an array or an object.');
    }
    $json = json_encode($value, JSON_UNESCAPED_SLASHES);
    if ($json === FALSE || $json === 'null') {
      throw new \InvalidArgumentException('"' . $name . '" could not be encoded as JSON: ' . json_last_error_msg());
    }
    return $json;
  }

  /**
   * Create POST request with a JSON body to a specified endpoint.
   *
   * Used by endpoints that do not take multipart data, such as promoting
   * articles in a section:
   * @code
   * $api->postJson('/sections/{section_id}/promotedArticles',
   *   ['section_id' => SECTION_ID],
   *   ['data' => ['promotedArticles' => [ARTICLE_ID]]]
   * );
   * @endcode
   *
   * @param string $path API endpoint path.
   * @param array<string, string|int> $path_args Endpoint path arguments to replace tokens in the
   *   path.
   * @param array<string, mixed>|string $data Request body, either as a JSON string or as
   *   an array to encode.
   *
   * @return mixed Decoded response body: an object for a JSON response, NULL when
   *   there is no body (for example 204 No Content).
   */
  public function postJson($path, array $path_args = [], $data = []) {
    $this->initVars('post', $path, $path_args, []);

    $contents = is_string($data) ? $data : json_encode($data, JSON_UNESCAPED_SLASHES);
    if ($contents === FALSE) {
      throw new \InvalidArgumentException('Request body could not be encoded as JSON: ' . json_last_error_msg());
    }
    $content_type = 'application/json';

    $this->setHeaders(
      [
        'Accept'          => 'application/json',
        'Content-Type'    => $content_type,
        'Content-Length'  => strlen($contents),
        'Authorization'   => $this->auth($content_type . $contents)
      ]
    );
    // Send POST request.
    return $this->request($contents);
  }

  /**
   * Get file information and its contents to upload.
   *
   * @param string $path Path to a file included in the POST request.
   *
   * @return array{name: string, filename: string, extension: string, mimetype: string, contents: string, size: int}
   *   Information about the file and its contents.
   */
  protected function getFileInformation($path) {
    $file = pathinfo($path);

    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mimetype = $finfo ? (string) finfo_file($finfo, $path) : '';
    // Check if mimetype is supported.
    if (!in_array($mimetype, $this->valid_mimes)) {
      if ($mimetype == 'text/plain') {
        $mimetype = 'application/octet-stream';
      }
      else {
        $this->triggerError('Unsupported mime type: ' . $mimetype);
      }
    }

    $contents = file_get_contents($path);
    if ($contents === FALSE) {
      $this->triggerError('Unable to read file: ' . $path);
      $contents = '';
    }

    return [
      'name'      => str_replace(' ', '-', $file['filename']),
      'filename'  => $file['basename'],
      'extension' => $file['extension'] ?? '',
      'mimetype'  => $mimetype,
      'contents'  => $contents,
      'size'      => strlen($contents)
    ];
  }

  /**
   * Generate individual multipart data parts.
   *
   * @param array<string, string|int> $attributes Associative array with information about each file (mimetype, filename, size).
   * @param string $mimetype Multipart mime type.
   * @param string $contents Contents of the multipart content chunk.
   *
   * @return string Raw HTTP multipart chunk formatted according to the RFC.
   *
   * @see https://www.ietf.org/rfc/rfc2388.txt
   */
  protected function multipartPart(array $attributes, $mimetype = null, $contents = null) {
    $multipart = '';
    $headers = [];
    foreach ($attributes as $name => $value) {
      $headers[] = $name . '=' . $value;
    }
    // Generate multipart data and contents.
    $multipart .= '--' . $this->boundary . static::EOL;
    $multipart .= 'Content-Type: ' . $mimetype . static::EOL;
    $multipart .= 'Content-Disposition: form-data; ' . join('; ', $headers) . static::EOL;
    $multipart .= static::EOL . $contents . static::EOL;
    return $multipart;
  }

  /**
   * Finalize multipart data.
   *
   * @param string[] $multiparts Multipart data with its headers.
   *
   * @return string Raw HTTP multipart data formatted according to the RFC.
   *
   * @see https://www.ietf.org/rfc/rfc2388.txt
   */
  protected function multipartFinalize(array $multiparts = []) {
    $contents = '';
    foreach ($multiparts as $multipart) {
      $contents .= $multipart;
    }
    $contents .= '--' . $this->boundary  . '--';
    $contents .= static::EOL;
    return $contents;
  }

}
