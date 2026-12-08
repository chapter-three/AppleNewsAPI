<?php

declare(strict_types=1);

/**
 * @file
 * An Apple News Document Motion.
 */

namespace ChapterThree\AppleNewsAPI\Document\Behaviors;

/**
 * An Apple News Document Motion.
 *
 */
class Motion extends Behavior {

  /**
   * Implements __construct().
   */
  public function __construct() {
    parent::__construct('motion');
  }

}
