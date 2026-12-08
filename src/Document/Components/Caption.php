<?php

declare(strict_types=1);

/**
 * @file
 * An Apple News Document Caption.
 */

namespace ChapterThree\AppleNewsAPI\Document\Components;

/**
 * An Apple News Document Caption Component.
 */
class Caption extends Text {

  /**
   * Implements __construct().
   *
   * @param string $text
   *   Text.
   * @param string|int|null $identifier
   *   Identifier.
   */
  public function __construct(string $text, string|int|null $identifier = NULL) {
    parent::__construct('caption', $text, $identifier);
  }

}
