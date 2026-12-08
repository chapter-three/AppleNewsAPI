<?php

declare(strict_types=1);

/**
 * @file
 * An Apple News Document ArticleLink.
 */

namespace ChapterThree\AppleNewsAPI\Document\Components;

/**
 * An Apple News Document ArticleLink.
 *
 * The container component for creating a link to an article.
 *
 * Requires Apple News Format 1.9 or later.
 *
 * @see https://developer.apple.com/documentation/applenewsformat/articlelink
 */
class ArticleLink extends ComponentNested {

  /** @var string|null */
  protected $articleIdentifier;

  /**
   * Implements __construct().
   *
   * @param string|int|null $identifier
   *   Identifier.
   */
  public function __construct(string|int|null $identifier = NULL) {
    parent::__construct('article_link', $identifier);
  }

  /**
   * Define optional properties.
   *
   * @return string[]
   *   Names of optional properties.
   */
  protected function optional(): array {
    return array_merge(parent::optional(), array(
      'articleIdentifier',
    ));
  }

  /**
   * Getter for articleIdentifier.
   *
   * @return string|null
   */
  public function getArticleIdentifier(): ?string {
    return $this->articleIdentifier;
  }

  /**
   * Setter for articleIdentifier.
   *
   * @param string $value
   *   ArticleIdentifier.
   *
   * @return $this
   */
  public function setArticleIdentifier(string $value): static {
    $this->articleIdentifier = $value;
    return $this;
  }

}
