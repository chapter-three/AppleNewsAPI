<?php

declare(strict_types=1);

/**
 * @file
 * An Apple News Document CornerMask.
 */

namespace ChapterThree\AppleNewsAPI\Document\Styles;

use ChapterThree\AppleNewsAPI\Document\Base;

/**
 * An Apple News Document CornerMask.
 *
 * The object for creating rounded corners.
 *
 * Requires Apple News Format 1.9 or later.
 *
 * @see https://developer.apple.com/documentation/applenewsformat/cornermask
 */
class CornerMask extends Base {

  /** @var bool|null */
  protected $bottomLeft;
  /** @var bool|null */
  protected $bottomRight;
  /** @var string|null */
  protected $curve;
  /** @var string|int|float|null */
  protected $radius;
  /** @var bool|null */
  protected $topLeft;
  /** @var bool|null */
  protected $topRight;
  /** @var string|null */
  protected $type;

  /**
   * Define optional properties.
   *
   * @return string[]
   *   Names of optional properties.
   */
  protected function optional(): array {
    return array_merge(parent::optional(), array(
      'bottomLeft',
      'bottomRight',
      'curve',
      'radius',
      'topLeft',
      'topRight',
      'type',
    ));
  }

  /**
   * Getter for bottomLeft.
   *
   * @return bool|null
   */
  public function getBottomLeft(): ?bool {
    return $this->bottomLeft;
  }

  /**
   * Setter for bottomLeft.
   *
   * @param bool $value
   *   BottomLeft.
   *
   * @return $this
   */
  public function setBottomLeft(bool $value): static {
    $this->bottomLeft = (bool) $value;
    return $this;
  }

  /**
   * Getter for bottomRight.
   *
   * @return bool|null
   */
  public function getBottomRight(): ?bool {
    return $this->bottomRight;
  }

  /**
   * Setter for bottomRight.
   *
   * @param bool $value
   *   BottomRight.
   *
   * @return $this
   */
  public function setBottomRight(bool $value): static {
    $this->bottomRight = (bool) $value;
    return $this;
  }

  /**
   * Getter for curve.
   *
   * @return string|null
   */
  public function getCurve(): ?string {
    return $this->curve;
  }

  /**
   * Setter for curve.
   *
   * @param string $value
   *   Curve.
   *
   * @return $this
   */
  public function setCurve(string $value): static {
    if (!in_array($value, array('circular', 'continuous'), TRUE)) {
      $this->triggerError('curve is not valid');
    }
    else {
      $this->curve = $value;
    }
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
   * Getter for topLeft.
   *
   * @return bool|null
   */
  public function getTopLeft(): ?bool {
    return $this->topLeft;
  }

  /**
   * Setter for topLeft.
   *
   * @param bool $value
   *   TopLeft.
   *
   * @return $this
   */
  public function setTopLeft(bool $value): static {
    $this->topLeft = (bool) $value;
    return $this;
  }

  /**
   * Getter for topRight.
   *
   * @return bool|null
   */
  public function getTopRight(): ?bool {
    return $this->topRight;
  }

  /**
   * Setter for topRight.
   *
   * @param bool $value
   *   TopRight.
   *
   * @return $this
   */
  public function setTopRight(bool $value): static {
    $this->topRight = (bool) $value;
    return $this;
  }

  /**
   * Getter for type.
   *
   * @return string|null
   */
  public function getType(): ?string {
    return $this->type;
  }

  /**
   * Setter for type.
   *
   * @param string $value
   *   Type.
   *
   * @return $this
   */
  public function setType(string $value): static {
    if (!in_array($value, array('corners'), TRUE)) {
      $this->triggerError('type is not valid');
    }
    else {
      $this->type = $value;
    }
    return $this;
  }

}
