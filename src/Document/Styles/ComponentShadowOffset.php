<?php

declare(strict_types=1);

/**
 * @file
 * An Apple News Document ComponentShadowOffset.
 */

namespace ChapterThree\AppleNewsAPI\Document\Styles;

use ChapterThree\AppleNewsAPI\Document\Base;

/**
 * An Apple News Document ComponentShadowOffset.
 *
 * The object for setting an offset value to use with a component shadow.
 *
 * Requires Apple News Format 1.10 or later.
 *
 * @see https://developer.apple.com/documentation/applenewsformat/componentshadowoffset
 */
class ComponentShadowOffset extends Base {

  /** @var string|int|float|null */
  protected $x;
  /** @var string|int|float|null */
  protected $y;

  /**
   * Define optional properties.
   *
   * @return string[]
   *   Names of optional properties.
   */
  protected function optional(): array {
    return array_merge(parent::optional(), array(
      'x',
      'y',
    ));
  }

  /**
   * Getter for x.
   *
   * @return string|int|float|null
   */
  public function getX(): string|int|float|null {
    return $this->x;
  }

  /**
   * Setter for x.
   *
   * @param int|float|string $value
   *   X.
   *
   * @return $this
   */
  public function setX(int|float|string $value): static {
    $this->x = $value;
    return $this;
  }

  /**
   * Getter for y.
   *
   * @return string|int|float|null
   */
  public function getY(): string|int|float|null {
    return $this->y;
  }

  /**
   * Setter for y.
   *
   * @param int|float|string $value
   *   Y.
   *
   * @return $this
   */
  public function setY(int|float|string $value): static {
    $this->y = $value;
    return $this;
  }

}
