<?php

/**
 * @file
 * Example: GET Section
 */

require __DIR__ . '/../../vendor/autoload.php';

use ChapterThree\AppleNewsAPI\PublisherAPI;

$api_key_id = "";
$api_key_secret = "";
$endpoint = "https://endpoint_url";

$publisherApi = new PublisherAPI(
  $api_key_id,
  $api_key_secret,
  $endpoint
);

// Fetches information about a single section.
$response = $publisherApi->get('/sections/{section_id}',
  [
    'section_id' => '[SECTION_ID]'
  ]
);
