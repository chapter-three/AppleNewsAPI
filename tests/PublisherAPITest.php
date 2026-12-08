<?php

/**
 * @file
 * Tests for ChapterThree\AppleNewsAPI.
 */

use org\bovigo\vfs\vfsStream;
use org\bovigo\vfs\vfsStreamDirectory;
use org\bovigo\vfs\content\LargeFileContent;

/**
 * A test class for PushAPI.
 */
class PublisherAPITest extends \PHPUnit\Framework\TestCase {

  /** @var (const) CRLF */
  const EOL = "\r\n";

  /** @var (string) API Key ID */
  private static $api_key = '';

  /** @var (string) API Key Secret */
  private static $api_key_secret = '';

  /** @var (string) API Endpoint full URL */
  private static $endpoint = '';

  /** @var (string) Endpoint method to test */
  private static $endpoint_method = '';

  /** @var (string) Endpoint path to test */
  private static $endpoint_path = '';

  /** @var (object) PushAPI class object */
  private $publisherApi;

  /** @var (const) Contents of the test GIF file */
  const BASE64_1X1_GIF = 'R0lGODlhAQABAIAAAAAAAP///yH5BAEAAAAALAAAAAABAAEAAAIBRAA7';

  /** @var (string) File path generated via vfsStream. */
  private $fileroot;

  /** @var (array) Array of files to upload via multipart data. */
  private $files = [];

  /**
   * Check PushAPI credentials.
   */
  private function checkPushAPICredentials() {
    if (empty(static::$api_key) && empty(static::$api_key_secret) && empty(static::$endpoint)) {
      return false;
    }
    else {
      return true;
    }
  }

  /**
   * Run before all tests.
   */
  public static function setUpBeforeClass(): void {
    // Credentials and the endpoint to exercise come from the environment.
    static::$api_key = (string) getenv('APPLENEWS_API_KEY');
    static::$api_key_secret = (string) getenv('APPLENEWS_API_SECRET');
    static::$endpoint = (string) getenv('APPLENEWS_ENDPOINT');
    static::$endpoint_method = strtolower((string) getenv('APPLENEWS_METHOD'));
    static::$endpoint_path = (string) getenv('APPLENEWS_PATH');

    fwrite(STDOUT, "\nPushAPI Unit Tests:\n\n");
    // Make sure user provides credentials to test PublisherAPI endpoints.
    if (empty(static::$api_key) && empty(static::$api_key_secret) && empty(static::$endpoint)) {
      fwrite(STDOUT, "Please specify PublisherAPI credentials. See documentation for more details about PublisherAPI unit tests.\n");
      fwrite(STDOUT, "When no credentials specified, only PublisherAPI helper methods will be tested.\n\n");
    }

  }

  /**
   *  Create objects against which we will test.
   */
  protected function setUp(): void {

    // Set up PublisherAPI object.
    $this->publisherApi = new \ChapterThree\AppleNewsAPI\PublisherAPI(
      self::$api_key,
      self::$api_key_secret,
      self::$endpoint
    );

    // Set up virtual file system.
    $this->fileroot = vfsStream::setup();

    // Generate file in vfs.
    $file = vfsStream::newFile('image.gif')
      ->withContent(base64_decode(static::BASE64_1X1_GIF))
      ->at($this->fileroot);

    // Add file path to files.
    $this->files[] = $file->url();

  }

  /**
   * Test PublisherAPI::get().
   *
   * Usage:
   *   APPLENEWS_API_KEY=... APPLENEWS_API_SECRET=... APPLENEWS_ENDPOINT=...
   *   APPLENEWS_METHOD=get APPLENEWS_PATH=/channels/{channel_id}
   *   ./vendor/bin/phpunit tests/PublisherAPITest.php
   */
  public function testGet() {

    if (static::$endpoint_method == 'get' && $this->checkPushAPICredentials()) {

      $response = $this->publisherApi->get(static::$endpoint_path);
      if (isset($response->errors)) {
        $this->assertTrue(false);
      }
      else {
        fwrite(STDOUT, "Successfully passed GET method test.\n");
        $this->assertTrue(true);
      }

    }
    else {
      $this->markTestSkipped('Set the APPLENEWS_* environment variables to run live API tests.');
    }

  }

  /**
   * Test PublisherAPI::delete().
   *
   * Usage:
   *   APPLENEWS_API_KEY=... APPLENEWS_API_SECRET=... APPLENEWS_ENDPOINT=...
   *   APPLENEWS_METHOD=delete APPLENEWS_PATH=/articles/{article_id}
   *   ./vendor/bin/phpunit tests/PublisherAPITest.php
   */
  public function testDelete() {

    if (static::$endpoint_method == 'delete' && $this->checkPushAPICredentials()) {

      $response = $this->publisherApi->delete(static::$endpoint_path);
      if (isset($response->errors)) {
        $this->assertTrue(false);
      }
      else {
        fwrite(STDOUT, "Successfully passed DELETE method test.\n");
        $this->assertTrue(true);
      }

    }
    else {
      $this->markTestSkipped('Set the APPLENEWS_* environment variables to run live API tests.');
    }

  }


  /**
   * Test PublisherAPI::post().
   *
   * Usage:
   *   APPLENEWS_API_KEY=... APPLENEWS_API_SECRET=... APPLENEWS_ENDPOINT=...
   *   APPLENEWS_METHOD=post APPLENEWS_PATH=/channels/{channel_id}/articles
   *   ./vendor/bin/phpunit tests/PublisherAPITest.php
   */
  public function testPost() {

    if (static::$endpoint_method == 'post' && $this->checkPushAPICredentials()) {

      // Add test article.json file.
      $this->files[] = __DIR__ . '/PublisherAPI/article.json';

      $response = $this->publisherApi->post(static::$endpoint_path, [],
        [
          'files' => $this->files,
          'json'  => '',
        ]
      );

      if (isset($response->errors)) {
        $this->assertTrue(false);
      }
      else {
        fwrite(STDOUT, "Successfully passed POST method test.\n");
        $this->assertTrue(true);
      }

    }
    else {
      $this->markTestSkipped('Set the APPLENEWS_* environment variables to run live API tests.');
    }

  }

  /**
   * Test PublisherAPI::getFileInformation().
   */
  public function testGetFileInformation() {

    fwrite(STDOUT, "Tested GetFileInformation().\n");

    $reflection = new \ReflectionClass('\ChapterThree\AppleNewsAPI\PublisherAPI');
    $method = $reflection->getMethod('getFileInformation');

    // Process each file and generate multipart form data.
    foreach ($this->files as $path) {
      // Load file information.
      $file = $method->invokeArgs($this->publisherApi, [$path]);
      $expected =
  	    [
  	      'name'      => 'image',
  	      'filename'  => 'image.gif',
  	      'extension' => 'gif',
  	      'mimetype'  => 'image/gif',
  	      'contents'  => base64_decode(static::BASE64_1X1_GIF),
  	      'size'      => strlen(base64_decode(static::BASE64_1X1_GIF))
  	    ];
  	    // Check file information
      $this->assertEquals(0, count(array_diff($file, $expected)));
    }

  }

  /**
   * Test PublisherAPI::getFileInformation().
   * Test PublisherAPI::multipartPart().
   * Test PublisherAPI::multipartFinalize().
   */
  public function testMultipartPart() {

    fwrite(STDOUT, "Tested multipart generator methods.\n");

    $reflection = new \ReflectionClass('\ChapterThree\AppleNewsAPI\PublisherAPI\Curl');

    // Access protected method getFileInformation().
    $getFileInformation = $reflection->getMethod('getFileInformation');

    // Access protected method multipartPart().
    $multipartPart = $reflection->getMethod('multipartPart');

    // Access protected method multipartFinalize().
    $multipartFinalize = $reflection->getMethod('multipartFinalize');

    // Get private property.
    $getBoundary = $reflection->getProperty('boundary');
    $boundary = $getBoundary->getValue($this->publisherApi);

    // Multiparts
    $multiparts = [];

    // Process each file and generate multipart form data.
    foreach ($this->files as $path) {
      // Load file information.
      $file = $getFileInformation->invokeArgs($this->publisherApi, [$path]);
      $multiparts[] = $multipartPart->invokeArgs(
      	$this->publisherApi,
      	[
          [
            'filename'   => $file['filename'],
            'name'       => $file['name'],
            'size'       => $file['size']
          ],
          $file['mimetype'],
          $file['contents']
        ]
      );
    }

    // Generate finalized version of the multipart data.
    $contents = $multipartFinalize->invokeArgs($this->publisherApi, [$multiparts]);
    // Get rid of first boundary.
    $multipart1 = '--' . $boundary . static::EOL .  preg_replace('/^[^\n]+\n/', '', $contents);

    // Load test file.
    $file = $getFileInformation->invokeArgs($this->publisherApi, [$this->files[0]]);

    // Expected multipart content.
    $multipart2 = '--' . $boundary . static::EOL;
    $multipart2 .= 'Content-Type: image/gif'. static::EOL;
    $multipart2 .= 'Content-Disposition: form-data; filename=image.gif; name=image; size=42' . static::EOL;
    $multipart2 .= static::EOL . $file['contents'] . static::EOL;
    $multipart2 .= '--' . $boundary . '--' . static::EOL;

    // Test Multipart data headers and content.
    $this->assertEquals($multipart1, $multipart2);

  }

}
