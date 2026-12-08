# Examples

This directory contains usage examples of the `AppleNewsAPI\PublisherAPI` and
`AppleNewsAPI\Document` PHP libraries. Run `composer install` in the project
root first; every example loads `vendor/autoload.php`.

## layouts

Each script builds a complete document and prints its `article.json`:

```shell
php examples/layouts/basic-article.php
```

| Example | What it shows |
| --- | --- |
| `layouts/basic-article.php` | Single reading column: title, byline, intro, divider, body text and a pull quote, with named layouts and text styles. |
| `layouts/hero-header.php` | Full-bleed header filled with an image and a parallax scene, title anchored over it, a drop cap, and a photo that body text wraps around. |
| `layouts/photo-essay.php` | Dark page with a full-width lead photo, a gallery, a mosaic, and a photo and text side by side in a container. |
| `layouts/card-grid.php` | Responsive grid of linked cards using a collection display, rounded corners and shadows, with conditional styles for narrow screens and Dark Mode. |

Image URLs starting with `bundle://` refer to files you post together with the
article (the `files` key of `PublisherAPI::post()`); replace them with your own
images or with `https://` URLs.

## publisher-api

One script per API call. Fill in your API key, secret, endpoint and the IDs in
square brackets before running them.

| Example | API call |
| --- | --- |
| `publisher-api/get-channel.php` | Read channel information |
| `publisher-api/get-sections.php` | List the sections of a channel |
| `publisher-api/get-section.php` | Read section information |
| `publisher-api/get-article.php` | Read article information |
| `publisher-api/post-article.php` | Create an article |
| `publisher-api/update-article.php` | Update an article |
| `publisher-api/delete-article.php` | Delete an article |
