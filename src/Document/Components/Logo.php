<?php

declare(strict_types=1);

/**
 * @file
 * An Apple News Document Logo.
 */

namespace ChapterThree\AppleNewsAPI\Document\Components;

/**
 * An Apple News Document Logo.
 */
class Logo extends Image {

  /**
   * Implements __construct().
   *
   * @param string $url
   *   Image URL.
   * @param string|int|null $identifier
   *   Identifier.
   */
  public function __construct(string $url, string|int|null $identifier = NULL) {
    parent::__construct('logo', $url, $identifier);
  }

}
