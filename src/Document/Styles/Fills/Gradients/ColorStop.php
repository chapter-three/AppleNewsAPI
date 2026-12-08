<?php

declare(strict_types=1);

/**
 * @file
 * An Apple News Document ColorStop.
 */

namespace ChapterThree\AppleNewsAPI\Document\Styles\Fills\Gradients;

use ChapterThree\AppleNewsAPI\Document\Base;

/**
 * An Apple News Document GradientFill.
 */
class ColorStop extends Base {

  /** @var string|null */
  protected $color;
  /** @var int|float|null */
  protected $location;

  /**
   * Implements __construct().
   *
   * @param string $color
   */
  public function __construct(string $color) {
    $this->setColor($color);
  }

  /**
   * Define optional properties.
   *
   * @return string[]
   *   Names of optional properties.
   */
  protected function optional(): array {
    return array_merge(parent::optional(), array(
      'location',
    ));
  }

  /**
   * Getter for color.
   *
   * @return string|null
   */
  public function getColor(): ?string {
    return $this->color;
  }

  /**
   * Setter for color.
   *
   * @param string $value
   *   The color of this color stop, defined as a 3- to 8-character RGBA
   *   hexadecimal string; e.g., #000 for black or #FF00007F for red with
   *   an alpha (opacity) of 50%.
   *
   * @return $this
   */
  public function setColor(string $value): static {
    $this->color = $value;
    return $this;
  }

  /**
   * Getter for location.
   *
   * @return int|float|null
   */
  public function getLocation(): int|float|null {
    return $this->location;
  }

  /**
   * Setter for location.
   *
   * @param float $value
   *   An optional location of the color stop within the gradient, as a
   *   percentage of the gradient size. If location is omitted, the 
   *   length of the stop is calculated by first subtracting color stops
   *   with specified locations from the full length, then equally distributing
   *   the remaining length.
   *
   * @return $this
   */
  public function setLocation(float $value): static {
    $this->location = $value;
    return $this;
  }

}
