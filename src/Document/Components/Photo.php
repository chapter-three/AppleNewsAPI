<?php

declare(strict_types=1);

/**
 * @file
 * An Apple News Document Photo.
 */

namespace ChapterThree\AppleNewsAPI\Document\Components;

/**
 * An Apple News Document Photo.
 */
class Photo extends ScalableImage {

  /**
   * Implements __construct().
   *
   * @param string $url
   *   Role.
   * @param string|int|null $identifier
   *   Identifier.
   */
  public function __construct(string $url, string|int|null $identifier = NULL) {
    parent::__construct('photo', $url, $identifier);
  }

}
