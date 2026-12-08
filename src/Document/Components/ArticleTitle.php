<?php

declare(strict_types=1);

/**
 * @file
 * An Apple News Document ArticleTitle.
 */

namespace ChapterThree\AppleNewsAPI\Document\Components;

/**
 * An Apple News Document ArticleTitle.
 *
 * Displays an article title inside an ArticleLink component. When no text is
 * given, Apple News uses the title of the linked article.
 *
 * Requires Apple News Format 1.9 or later.
 *
 * @see https://developer.apple.com/documentation/applenewsformat/articletitle
 */
class ArticleTitle extends Text {

  /**
   * Implements __construct().
   *
   * @param string|null $text
   *   Text, or NULL to use the title of the linked article.
   * @param string|int|null $identifier
   *   Identifier.
   */
  public function __construct(?string $text = NULL, string|int|null $identifier = NULL) {
    parent::__construct('article_title', (string) $text, $identifier);
  }

  /**
   * {@inheritdoc}
   *
   * @return string[]
   *   Names of optional properties.
   */
  protected function optional(): array {
    return array_merge(parent::optional(), array(
      'text',
    ));
  }

}
