<?php

declare(strict_types=1);

/**
 * @file
 * An Apple News Document Advertising Layout.
 */

namespace ChapterThree\AppleNewsAPI\Document\Layouts;

use ChapterThree\AppleNewsAPI\Document\Base;
use ChapterThree\AppleNewsAPI\Document\Margin;

/**
 * An Apple News Document Advertising Layout.
 *
 * @deprecated Deprecated by Apple: advertisement settings are now controlled in News Publisher.
 */
class AdvertisingLayout extends Base {

  /** @var \ChapterThree\AppleNewsAPI\Document\Margin|int|null */
  protected $margin;

  /**
   * Getter for margin.
   *
   * @return \ChapterThree\AppleNewsAPI\Document\Margin|int|null
   */
  public function getMargin(): Margin|int|null {
    return $this->margin;
  }

  /**
   * Setter for margin.
   *
   * @param Margin|int $value
   *   Margin.
   *
   * @return $this
   */
  public function setMargin(Margin|int $value): static {
    $this->margin = $value;
    return $this;
  }
}
