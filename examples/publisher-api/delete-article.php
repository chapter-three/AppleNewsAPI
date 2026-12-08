<?php

/**
 * @file
 * Example: Delete articles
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

// Deletes an article.
$response = $publisherApi->delete('/articles/{article_id}',
  [
    'article_id' => '[ARTICLE_ID]'
  ]
);
