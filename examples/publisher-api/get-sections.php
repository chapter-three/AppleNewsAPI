<?php

/**
 * @file
 * Example: GET Sections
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

// Fetches a list of all sections for a channel.
$response = $publisherApi->get('/channels/{channel_id}/sections',
  [
    'channel_id' =>'[CHANNEL_ID]'
  ]
);
