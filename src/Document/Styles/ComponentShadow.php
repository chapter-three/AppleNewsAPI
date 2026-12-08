<?php

declare(strict_types=1);

/**
 * @file
 * An Apple News Document ComponentShadow.
 */

namespace ChapterThree\AppleNewsAPI\Document\Styles;

use ChapterThree\AppleNewsAPI\Document\Base;

/**
 * An Apple News Document ComponentShadow.
 *
 * The object for creating a component shadow.
 *
 * Requires Apple News Format 1.10 or later.
 *
 * @see https://developer.apple.com/documentation/applenewsformat/componentshadow
 */
class ComponentShadow extends Base {

  /** @var string|null */
  protected $color;
  /** @var string|int|float|null */
  protected $radius;
  /** @var \ChapterThree\AppleNewsAPI\Document\Styles\ComponentShadowOffset|null */
  protected $offset;
  /** @var float|null */
  protected $opacity;

  /**
   * Implements __construct().
   *
   * @param string $color
   *   Color.
   * @param string|int|float $radius
   *   Radius.
   */
  public function __construct(string $color, string|int|float $radius) {
    $this->setColor($color);
    $this->setRadius($radius);
  }

  /**
   * Define optional properties.
   *
   * @return string[]
   *   Names of optional properties.
   */
  protected function optional(): array {
    return array_merge(parent::optional(), array(
      'offset',
      'opacity',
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
   *   Color.
   *
   * @return $this
   */
  public function setColor(string $value): static {
    $this->color = $value;
    return $this;
  }

  /**
   * Getter for radius.
   *
   * @return string|int|float|null
   */
  public function getRadius(): string|int|float|null {
    return $this->radius;
  }

  /**
   * Setter for radius.
   *
   * @param int|float|string $value
   *   Radius.
   *
   * @return $this
   */
  public function setRadius(int|float|string $value): static {
    $this->radius = $value;
    return $this;
  }

  /**
   * Getter for offset.
   *
   * @return \ChapterThree\AppleNewsAPI\Document\Styles\ComponentShadowOffset|null
   */
  public function getOffset(): ?ComponentShadowOffset {
    return $this->offset;
  }

  /**
   * Setter for offset.
   *
   * @param \ChapterThree\AppleNewsAPI\Document\Styles\ComponentShadowOffset $value
   *   Offset.
   *
   * @return $this
   */
  public function setOffset(ComponentShadowOffset $value): static {
    $this->offset = $value;
    return $this;
  }

  /**
   * Getter for opacity.
   *
   * @return float|null
   */
  public function getOpacity(): ?float {
    return $this->opacity;
  }

  /**
   * Setter for opacity.
   *
   * @param float $value
   *   Opacity.
   *
   * @return $this
   */
  public function setOpacity(float $value): static {
    $this->opacity = $value;
    return $this;
  }

}
