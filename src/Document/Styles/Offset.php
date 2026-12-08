<?php

declare(strict_types=1);

/**
 * @file
 * An Apple News component offset.
 */

namespace ChapterThree\AppleNewsAPI\Document\Styles;

use ChapterThree\AppleNewsAPI\Document\Base;

/**
 * An Apple News Offset component.
 */
class Offset extends Base {

  /**
   * X coordinate
   *
   * @var float
   */
  protected $x;

  /**
   * Y coordinate
   *
   * @var float
   */
  protected $y;

  /**
   * Implements __construct().
   *
   * @param int|float $x
   *   X offset.
   *
   * @param int|float $y
   *   Y offset.
   */
  public function __construct(int|float $x, int|float $y) {
    $this->setX($x);
    $this->setY($y);
  }

  /**
   * Gets x
   *
   * @return float
   */
  public function getX(): int|float|null {
    return $this->x;
  }

  /**
   * Sets x
   *
   * @param int|float $x
   *   X.
   *
   * @return $this
   */
  public function setX(int|float $x): static {
    if ($this->validateOffset($x)) {
      $this->x = round($x, 1);
    }
    return $this;
  }

  /**
   * Gets y
   *
   * @return float
   */
  public function getY(): int|float|null {
    return $this->y;
  }

  /**
   * Sets y
   *
   * @param int|float $y
   *   Y.
   *
   * @return $this
   */
  public function setY(int|float $y): static {
    if ($this->validateOffset($y)) {
      $this->y = round($y, 1);
    }
    return $this;
  }

  /**
   * Validates the offset.
   *
   * @param mixed $value
   *
   * @return bool
   */
  protected function validateOffset(mixed $value): bool {
    return is_numeric($value) && $value >= -50 && $value <= 50;
  }
}
