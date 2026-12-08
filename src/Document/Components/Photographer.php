<?php

declare(strict_types=1);

/**
 * @file
 * An Apple News Document Photographer.
 */

namespace ChapterThree\AppleNewsAPI\Document\Components;

/**
 * An Apple News Document Photographer Component.
 */
class Photographer extends Text {

  /**
   * Implements __construct().
   *
   * @param string $text
   *   Text.
   * @param string|int|null $identifier
   *   Identifier.
   */
  public function __construct(string $text, string|int|null $identifier = NULL) {
    parent::__construct('photographer', $text, $identifier);
  }

}
