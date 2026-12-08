<?php

declare(strict_types=1);

/**
 * @file
 * An Apple News Document Music.
 */

namespace ChapterThree\AppleNewsAPI\Document\Components;

/**
 * An Apple News Document Music.
 */
class Music extends Audio {

  /**
   * Implements __construct().
   *
   * @param string $url
   *   URL.
   * @param string|int|null $identifier
   *   Identifier.
   */
  public function __construct(string $url, string|int|null $identifier = NULL) {
    parent::__construct('music', $url, $identifier);
  }

}
