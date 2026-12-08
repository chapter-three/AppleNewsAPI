# AppleNewsAPI

[![Tests](https://github.com/chapter-three/AppleNewsAPI/actions/workflows/tests.yml/badge.svg)](https://github.com/chapter-three/AppleNewsAPI/actions/workflows/tests.yml)

A PHP library for publishing to Apple News. It has two independent parts:

- **`Document`** builds articles in [Apple News Format](https://developer.apple.com/documentation/applenewsformat) (the `article.json`).
- **`PublisherAPI`** talks to the [Apple News API](https://developer.apple.com/documentation/applenewsapi): create, update, read, search and delete articles, and read channels and sections.

[API Documentation](http://chapter-three.github.io/AppleNewsAPI/)

## Contents

- [Requirements](#requirements)
- [Installation](#installation)
- [Building a document](#building-a-document)
- [Publishing with PublisherAPI](#publishing-with-publisherapi)
- [Examples](#examples)
- [Upgrading to 1.0](#upgrading-to-10)
- [Contribute](#contribute)

## Requirements

- PHP 8.3 or later (tested on 8.3, 8.4 and 8.5).
- Extensions: `curl`, `dom`, `fileinfo`, `json`.
- An Apple News channel with an API key and secret, to publish.

## Installation

```shell
composer require chapter-three/apple-news-api
```

To work on the library itself:

```shell
git clone git@github.com:chapter-three/AppleNewsAPI.git
cd AppleNewsAPI
composer install
```

## Building a document

```php
use ChapterThree\AppleNewsAPI\Document;
use ChapterThree\AppleNewsAPI\Document\Components\Body;
use ChapterThree\AppleNewsAPI\Document\Layouts\Layout;
use ChapterThree\AppleNewsAPI\Document\Styles\ComponentTextStyle;

$obj = new Document(uniqid(), 'title', 'en', new Layout(7, 1024));
$obj->addComponent(new Body('body text'))
  ->addComponentTextStyle('default', new ComponentTextStyle());

$json = $obj->json();
```

### How it works

- **One class per format object.** Class and property names follow Apple's reference.
- **Required values go in the constructor**, optional ones in setters.
- **Setters are fluent**: each returns the object, so calls chain.
- **`json()` returns the JSON string**, or `FALSE` if a required property is missing.
- **Setters and constructors are typed.** A value of the wrong type throws a `TypeError`.
- **Out-of-range values are not thrown.** A value of the right type that Apple does not allow (an unknown alignment, a bad colour) raises an `E_USER_NOTICE` and is ignored.

### What is covered

| Namespace | Contents |
| --- | --- |
| `Document\Components` | Text (title, heading, body, quote...), images, galleries, audio, video, maps, tables, social embeds, containers and sections |
| `Document\Layouts` | Document grid, component layouts, collection and horizontal stack displays |
| `Document\Styles` | Text styles, component styles, fills, borders, shadows, masks, table styles |
| `Document\Conditionals` | Conditions and conditional variants of components, layouts and styles |
| `Document\Animations`, `Document\Behaviors` | Component animations, header scenes, motion and parallax |
| `Document\Additions` | Links on text ranges and on whole components |
| `Document\Tables` | Data table records, descriptors, formats and sorting |

### Named layouts and styles

Define a layout or style once on the document, then refer to it by name.
When the document is converted to JSON, any name that is not defined anywhere in the document raises an
`E_USER_NOTICE`; `$obj->getUndefinedReferences()` returns the same list.

```php
$obj->addComponentLayout('bodyLayout', (new ComponentLayout())->setColumnStart(1)->setColumnSpan(5));
$body->setLayout('bodyLayout');
```

### Conditional properties

```php
use ChapterThree\AppleNewsAPI\Document\Conditionals\Condition;
use ChapterThree\AppleNewsAPI\Document\Conditionals\ConditionalText;

// Use a different text style in Dark Mode.
$dark = (new Condition())->setPreferredColorScheme('dark');
$body = new Body('body text');
$body->addConditional((new ConditionalText($dark))->setTextStyle('dark-body'));
```

### HTML to Markdown

Apple News Markdown can be generated from HTML:

```php
use ChapterThree\AppleNewsAPI\Document\Markdown;

$markdown = (new Markdown())->convert('<h2>Hi</h2><p>Some <strong>bold</strong> text</p>');
$body = (new Body($markdown))->setFormat('markdown');
```

### Format version

The document declares Apple News Format `1.14` by default. Apple requires the
version to be at least that of the newest feature you use, and a higher
version limits which OS releases can display the article (see the
[version history](https://developer.apple.com/documentation/applenews/apple-news-format-version-history)),
so raise it only as far as you need:

```php
$obj->setVersion('1.18');
```

## Publishing with PublisherAPI

```php
$api_key_id = "";
$api_key_secret = "";
$endpoint = "https://news-api.apple.com";

$publisherApi = new ChapterThree\AppleNewsAPI\PublisherAPI(
  $api_key_id,
  $api_key_secret,
  $endpoint
);
```

### How it works

- **Three methods map to HTTP verbs**: `get()`, `post()` and `delete()`. `postJson()` sends a plain JSON body.
- **Path tokens** such as `{channel_id}` are filled from the second argument.
- **Requests are signed for you** with your key and secret (HHMAC).
- **The decoded response is returned** as an object.
- **HTTP errors are not thrown.** They raise an `E_USER_NOTICE` containing the status code and response.
- **Asset files** must be JPEG, PNG or GIF images (or `application/octet-stream`).

#### GET Channel

```php
// Fetches information about a channel.
$response = $publisherApi->get('/channels/{channel_id}',
  [
    'channel_id' => CHANNEL_ID
  ]
);
```

#### GET Sections

```php
// Fetches a list of all sections for a channel.
$response = $publisherApi->get('/channels/{channel_id}/sections',
  [
    'channel_id' => CHANNEL_ID
  ]
);
```

#### GET Section

```php
// Fetches information about a single section.
$response = $publisherApi->get('/sections/{section_id}',
  [
    'section_id' => SECTION_ID
  ]
);
```

#### GET Article

```php
// Fetches an article.
$response = $publisherApi->get('/articles/{article_id}',
  [
    'article_id' => ARTICLE_ID
  ]
);
```

#### GET Channel Quota

```php
// Fetches the remaining create/update quota for a channel.
$response = $publisherApi->get('/channels/{channel_id}/quota',
  [
    'channel_id' => CHANNEL_ID
  ]
);
```

#### Search Articles

```php
// Lists articles in a channel (or a section, via /sections/{section_id}/articles).
$response = $publisherApi->get('/channels/{channel_id}/articles',
  [
    'channel_id' => CHANNEL_ID
  ],
  [
    // Optional query parameters.
    'pageSize' => 20,
    'sortDir' => 'DESC',
    'fromDate' => '2026-01-01T00:00:00Z',
  ]
);
```

#### POST Article

```php
// Publishes a new article to a channel.
// $response contains an article ID and revision ID.
$response = $publisherApi->post('/channels/{channel_id}/articles',
  [
    'channel_id' => CHANNEL_ID
  ],
  [
    // List of files to POST
    'files' => [], // optional. A list of article assets [uri => path]
    // Metadata: a JSON string or an array.
    'metadata' => ['data' => ['isPreview' => true]],
    // The article: a JSON string, an array, or a Document object.
    'json' => $document, // required
  ]
);
```

#### UPDATE Article

```php
// Metadata information `revision` is required.
$metadata = json_encode([
  'data' => [
    'revision' => REVISION_ID
  ]
]);
// Updates an existing article.
// See $response variable to get a new revision ID.
$response = $publisherApi->post('/articles/{article_id}',
  [
    'article_id' => ARTICLE_ID
  ],
  [
    // List of files to POST
    'files' => [], // optional. A list of article assets [uri => path]
    // JSON metadata string
    'metadata' => $metadata, // required
    // Apple News Native formatted JSON string. See examples.
    'json' => '', // required.
  ]
);
```

#### Promote Articles in a Section

```php
// Replaces the list of promoted articles for a section.
$response = $publisherApi->postJson('/sections/{section_id}/promotedArticles',
  [
    'section_id' => SECTION_ID
  ],
  [
    'data' => [
      'promotedArticles' => [ARTICLE_ID]
    ]
  ]
);
```

#### DELETE Article

```php
// Deletes an article.
$response = $publisherApi->delete('/articles/{article_id}',
  [
    'article_id' => ARTICLE_ID
  ]
);
```

## Examples

Runnable scripts are in [`examples/`](examples/README.md):

- `examples/layouts/` builds complete articles: a basic article, a hero header, a photo essay and a card grid.
- `examples/publisher-api/` has one script per API call.

```shell
php examples/layouts/basic-article.php
```

## Upgrading to 1.0

- **PHP 8.3 is the minimum.** PHP 7 and 8.0 to 8.2 are no longer supported.
- **Setters and constructors have parameter types** taken from Apple's reference. Passing the wrong type now throws a `TypeError` where it used to raise a notice. Overriding subclasses must keep compatible types.
- **Getters have return types**, nullable until a value is set.
- **Methods have return types.** A subclass that overrides a setter, `optional()`, `jsonSerialize()` or `setHTTPClient()` must declare the same return type.
- **`Container`, `Section` and `Chapter`** no longer take the unused second `$role` constructor argument.
- **Default format version is `1.14`** (was `1.2`). Call `setVersion()` to change it.
- **Deprecated by Apple**, still available: `AdvertisingSettings`, `BannerAdvertisement`, `MediumRectangleAdvertisement`, `VinePost`.

## Contribute

### Run Unit Tests

```shell
composer test
```

Tests run on PHPUnit 12 and fail on any deprecation, warning or notice.

### Run Static Analysis

```shell
composer analyse
```

PHPStan runs at its strictest level (`max`) on `src/`.

### Test Against the Live API

To test PublisherAPI GET/POST/DELETE methods against the live API, pass your
credentials and the request to make as environment variables:

```shell
APPLENEWS_API_KEY=[API_KEY] APPLENEWS_API_SECRET=[API_SECRET] \
APPLENEWS_ENDPOINT=[ENDPOINT_URL] APPLENEWS_METHOD=[get|post|delete] \
APPLENEWS_PATH=[ENDPOINT_PATH] ./vendor/bin/phpunit tests/PublisherAPITest.php
```

Without them those tests are skipped.

### Generate PHPDoc

phpDocumentor is no longer a dev dependency; download `phpDocumentor.phar` from https://phpdoc.org and run:

```shell
git clone --branch gh-pages git@github.com:chapter-three/AppleNewsAPI.git ../AppleNewsAPI_phpdoc
php phpDocumentor.phar run --title="chapter-three/apple-news-api v$(php -r 'require "vendor/autoload.php"; echo ChapterThree\AppleNewsAPI\PublisherAPI::VERSION;')" -d ./ -i vendor/,tests/ -t ../AppleNewsAPI_phpdoc
```
