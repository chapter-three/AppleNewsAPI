<?php

declare(strict_types=1);

/**
 * @file
 * An Apple News Document Shadow style.
 */

namespace ChapterThree\AppleNewsAPI\Document\Styles;

use ChapterThree\AppleNewsAPI\Document\Base;

/**
 * An Apple News Document ShadowStyle.
 */
class ShadowStyle extends Base {

  /** @var string|null */
  protected $color;
  /** @var int|float|null */
  protected $radius;
  /** @var int|float|string|null */
  protected $opacity;
  /** @var \ChapterThree\AppleNewsAPI\Document\Styles\Offset|null */
  protected $offset;

  /**
   * Define optional properties.
   *
   * @return string[]
   *   Names of optional properties.
   */
  protected function optional(): array {
    return array_merge(parent::optional(), array(
      'opacity',
      'offset',
    ));
  }

  /**
   * Implements __construct().
   *
   * @param string $color
   *   Color HEX.
   *
   * @param int|float $radius
   *   Radius.
   */
  public function __construct(string $color, int|float $radius) {
    $this->setColor($color);
    $this->setRadius($radius);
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
    if ($this->validateColor($value)) {
      $this->color = $value;
    }
    return $this;
  }

  /**
   * Getter for radius.
   *
   * @return int|float|null
   */
  public function getRadius(): int|float|null {
    return $this->radius;
  }

  /**
   * Setter for radius.
   *
   * @param int|float $value
   *   Width.
   *
   * @return $this
   */
  public function setRadius(int|float $value): static {
    if ($this->validateRadius($value)) {
      $this->radius = $value;
    }
    return $this;
  }

  /**
   * Getter for opacity.
   *
   * @return int|float|string|null
   */
  public function getOpacity(): string|int|float|null {
    return $this->opacity;
  }

  /**
   * Setter for opacity.
   *
   * @param int|float $value
   *   Opacity, a number between 0 and 100.
   *
   * @return $this
   */
  public function setOpacity(int|float $value): static {
    if ($this->validateOpacity($value)) {
      $this->opacity = $value;
    }
    return $this;
  }

  /**
   * Getter for Offset.
   *
   * @return \ChapterThree\AppleNewsAPI\Document\Styles\Offset|null
   */
  public function getOffset(): ?Offset {
    return $this->offset;
  }

  /**
   * Setter for Offset
   *
   * @param \ChapterThree\AppleNewsAPI\Document\Styles\Offset $offset
   *   Offset.
   *
   * @return $this
   */
  public function setOffset(Offset $offset): static {
    $this->offset = $offset;
    return $this;
  }

  /**
   * Implements JsonSerializable::jsonSerialize().
   */
  public function jsonSerialize(): mixed {
    $valid = (!isset($this->color) ||
      $this->validateColor($this->color));
    if (!$valid) {
      return NULL;
    }
    return parent::jsonSerialize();
  }

  /**
   * Validates the color attribute.
   */
  protected function validateColor(mixed $value): bool {
    if (!$this->isHexColor($value)) {
      $this->triggerError('color is not valid');
      return FALSE;
    }
    return TRUE;
  }

  /**
   * Validates the opacity attribute.
   */
  protected function validateOpacity(mixed $value): bool {
    if (!is_numeric($value) || $value < 0 || $value > 100) {
      $this->triggerError('opacity is not valid');
      return FALSE;
    }
    return TRUE;
  }

  /**
   * Validates the radius attribute.
   */
  protected function validateRadius(mixed $value): bool {
    if (!is_numeric($value) || $value < 0 || $value > 100) {
      $this->triggerError('radius is not valid');
      return FALSE;
    }
    return TRUE;
  }

}
