<?php

declare(strict_types=1);

/**
 * @file
 * An Apple News Document GradientFill.
 */

namespace ChapterThree\AppleNewsAPI\Document\Styles\Fills\Gradients;

use ChapterThree\AppleNewsAPI\Document\Base;
use ChapterThree\AppleNewsAPI\Document\Styles\Fills;

/**
 * An Apple News Document GradientFill.
 */
abstract class GradientFill extends Fills\Fill {

  /** @var \ChapterThree\AppleNewsAPI\Document\Styles\Fills\Gradients\ColorStop[]|null */
  protected $colorStops;

  /**
   * Implements __construct().
   *
   * @param string $type
   *   The type of gradient; e.g., linear_gradient.
   * @param \ChapterThree\AppleNewsAPI\Document\Styles\Fills\Gradients\ColorStop[] $color_stops
   *   URL.
   */
  public function __construct(string $type, array $color_stops) {
    parent::__construct($type);
    $this->setColorStops($color_stops);
  }

  /**
   * Getter for url.
   *
   * @return \ChapterThree\AppleNewsAPI\Document\Styles\Fills\Gradients\ColorStop[]|null
   */
  public function getColorStops(): ?array {
    return $this->colorStops;
  }

  /**
   * Setter for url.
   *
   * @param \ChapterThree\AppleNewsAPI\Document\Styles\Fills\Gradients\ColorStop[] $items
   *   An array of color stops. Each stop sets a color and percentage.
   *
   * @return $this
   */
  public function setColorStops(array $items): static {
    if (isset($items[0]) &&
        is_object($items[0]) &&
        !$items[0] instanceof Fills\Gradients\ColorStop
    ) {
      $this->triggerError('Object not of type Gradients\ColorStop');
    }
    else {
      $this->colorStops = $items;
    }
    return $this;
  }

}
