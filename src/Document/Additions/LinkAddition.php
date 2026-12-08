<?php

declare(strict_types=1);

/**
 * @file
 * An Apple News Document LinkAddition.
 */

namespace ChapterThree\AppleNewsAPI\Document\Additions;

/**
 * An Apple News Document LinkAddition.
 *
 * Defines a link on a range of text in a text component that does not use
 * HTML or Markdown formatting.
 *
 * Requires Apple News Format 1.11 or later.
 *
 * @see https://developer.apple.com/documentation/applenewsformat/linkaddition
 */
class LinkAddition extends Addition {

  /** @var string|null */
  protected $URL;

  /**
   * Implements __construct().
   *
   * @param string $url
   *   URL.
   * @param int $range_start
   *   RangeStart.
   * @param int $range_length
   *   RangeLength.
   */
  public function __construct(string $url, int $range_start, int $range_length) {
    parent::__construct('link');
    $this->setUrl($url);
    $this->setRangeStart($range_start);
    $this->setRangeLength($range_length);
  }

  /**
   * Define optional properties.
   *
   * A range starting at 0 is valid, so rangeStart is never dropped.
   *
   * @return string[]
   *   Names of optional properties.
   */
  protected function optional(): array {
    return array();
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
