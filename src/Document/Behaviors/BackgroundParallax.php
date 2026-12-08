<?php

declare(strict_types=1);

/**
 * @file
 * An Apple News Document BackgroundParallax.
 */

namespace ChapterThree\AppleNewsAPI\Document\Behaviors;

/**
 * An Apple News Document BackgroundParallax.
 *
 */
class BackgroundParallax extends Behavior {

  /**
   * Implements __construct().
   */
  public function __construct() {
    parent::__construct('background_parallax');
  }

}
