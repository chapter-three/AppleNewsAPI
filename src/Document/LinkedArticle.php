<?php

declare(strict_types=1);

/**
 * @file
 * An Apple News Document LinkedArticle.
 */

namespace ChapterThree\AppleNewsAPI\Document;

/**
 * An Apple News Document LinkedArticle.
 *
 * A relationship between your article and another Apple News article.
 *
 * Requires Apple News Format 1.7 or later.
 *
 * @see https://developer.apple.com/documentation/applenewsformat/linkedarticle
 */
class LinkedArticle extends Base {

  /** @var string|null */
  protected $relationship;
  /** @var string|null */
  protected $URL;

  /**
   * Implements __construct().
   *
   * @param string $relationship
   *   Relationship.
   * @param string $url
   *   Url.
   */
  public function __construct(string $relationship, string $url) {
    $this->setRelationship($relationship);
    $this->setUrl($url);
  }

  /**
   * Getter for relationship.
   *
   * @return string|null
   */
  public function getRelationship(): ?string {
    return $this->relationship;
  }

  /**
   * Setter for relationship.
   *
   * @param string $value
   *   Relationship.
   *
   * @return $this
   */
  public function setRelationship(string $value): static {
    if (!in_array($value, array('related', 'promoted'), TRUE)) {
      $this->triggerError('relationship is not valid');
    }
    else {
      $this->relationship = $value;
    }
    return $this;
  }

  /**
   * Getter for URL.
   *
   * @return string|null
   */
  public function getUrl(): ?string {
    return $this->URL;
  }

  /**
   * Setter for URL.
   *
   * @param string $value
   *   Url.
   *
   * @return $this
   */
  public function setUrl(string $value): static {
    $this->URL = $value;
    return $this;
  }

}
