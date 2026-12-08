<?php

declare(strict_types=1);

/**
 * @file
 * An Apple News Document Header.
 */

namespace ChapterThree\AppleNewsAPI\Document\Components;

/**
 * An Apple News Document Header.
 */
class Header extends ComponentNested {

  /**
   * Implements __construct().
   *
   * @param string|int|null $identifier
   *   Identifier.
   */
  public function __construct(string|int|null $identifier = NULL) {
    parent::__construct('header', $identifier);
  }

}
