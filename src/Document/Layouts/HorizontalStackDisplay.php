<?php

declare(strict_types=1);

/**
 * @file
 * An Apple News Document HorizontalStackDisplay.
 */

namespace ChapterThree\AppleNewsAPI\Document\Layouts;

use ChapterThree\AppleNewsAPI\Document\Base;

/**
 * An Apple News Document HorizontalStackDisplay.
 *
 * The object for displaying components side by side in a Container component.
 *
 * Requires Apple News Format 1.9 or later.
 *
 * @see https://developer.apple.com/documentation/applenewsformat/horizontalstackdisplay
 */
class HorizontalStackDisplay extends Base {

  /** @var string|null */
  protected $type;

  /**
   * Implements __construct().
   */
  public function __construct() {
    $this->type = 'horizontal_stack';
  }

  /**
   * Getter for type.
   *
   * @return string|null
   */
  public function getType(): ?string {
    return $this->type;
  }

}
