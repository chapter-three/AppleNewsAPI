<?php

declare(strict_types=1);

/**
 * @file
 * An Apple News Document Intro.
 */

namespace ChapterThree\AppleNewsAPI\Document\Components;

/**
 * An Apple News Document Intro Component.
 */
class Intro extends Text {

  /**
   * Implements __construct().
   *
   * @param string $text
   *   Text.
   * @param string|int|null $identifier
   *   Identifier.
   */
  public function __construct(string $text, string|int|null $identifier = NULL) {
    parent::__construct('intro', $text, $identifier);
  }

}
