<?php

declare(strict_types=1);

/**
 * @file
 * An Apple News Document ComponentLink.
 */

namespace ChapterThree\AppleNewsAPI\Document\Additions;

/**
 * An Apple News Document ComponentLink.
 *
 * Makes a whole component interactive, opening a link when tapped.
 *
 * @see https://developer.apple.com/documentation/applenewsformat/componentlink
 */
class ComponentLink extends ComponentAddition {

  /** @var string|null */
  protected $URL;

  /**
   * Implements __construct().
   *
   * @param string $url
   *   URL.
   */
  public function __construct(string $url) {
    parent::__construct('link');
    $this->setUrl($url);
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
