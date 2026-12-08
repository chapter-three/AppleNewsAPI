<?php

declare(strict_types=1);

/**
 * @file
 * An Apple News Document BackgroundMotion.
 */

namespace ChapterThree\AppleNewsAPI\Document\Behaviors;

/**
 * An Apple News Document BackgroundMotion.
 *
 */
class BackgroundMotion extends Behavior {

  /**
   * Implements __construct().
   */
  public function __construct() {
    parent::__construct('background_motion');
  }

}
