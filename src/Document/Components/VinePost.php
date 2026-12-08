<?php

declare(strict_types=1);

/**
 * @file
 * An Apple News Document Vine Post.
 */

namespace ChapterThree\AppleNewsAPI\Document\Components;

/**
 * An Apple News Document Vine Post.
 *
 * @deprecated No longer part of Apple News Format.
 */
class VinePost extends Component {

  /** @var mixed */
  protected $URL;

  /**
   * Implements __construct().
   *
   * @param string $url
   *   Role.
   * @param string|int|null $identifier
   *   Identifier.
   */
  public function __construct(string $url, string|int|null $identifier = NULL) {
    parent::__construct('vine_post', $identifier);
    $this->setUrl($url);
  }

  /**
   * Getter for url.
   *
   * @return mixed
   */
  public function getUrl(): mixed {
    return $this->URL;
  }

  /**
   * Setter for url.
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
