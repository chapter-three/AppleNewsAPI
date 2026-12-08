<?php

declare(strict_types=1);

/**
 * @file
 * An Apple News Document Container.
 */

namespace ChapterThree\AppleNewsAPI\Document\Components;

/**
 * An Apple News Document Container.
 */
class Container extends ComponentNested {

  /**
   * Implements __construct().
   *
   * @param string|int|null $identifier
   *   Identifier.
   */
  public function __construct(string|int|null $identifier = NULL) {
    parent::__construct('container', $identifier);
  }

}
