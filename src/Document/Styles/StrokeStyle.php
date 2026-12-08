<?php

declare(strict_types=1);

/**
 * @file
 * An Apple News Document StrokeStyle.
 */

namespace ChapterThree\AppleNewsAPI\Document\Styles;

use ChapterThree\AppleNewsAPI\Document\Base;

/**
 * An Apple News Document StrokeStyle.
 */
class StrokeStyle extends Base {

  /** @var string|null */
  protected $color;
  /** @var string|int|float|null */
  protected $width;
  /** @var string|null */
  protected $style;

  /**
   * Define optional properties.
   *
   * @return string[]
   *   Names of optional properties.
   */
  protected function optional(): array {
    return array_merge(parent::optional(), array(
      'color',
      'width',
      'style',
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
    if ($this->validateColor($value)) {
      $this->color = $value;
    }
    return $this;
  }

  /**
   * Getter for width.
   *
   * @return string|int|float|null
   */
  public function getWidth(): string|int|float|null {
    return $this->width;
  }

  /**
   * Setter for width.
   *
   * @param int|float|string $value
   *   Width.
   *
   * @return $this
   */
  public function setWidth(int|float|string $value): static {
    if ($this->validateWidth($value)) {
      $this->width = $value;
    }
    return $this;
  }

  /**
   * Getter for style.
   *
   * @return string|null
   */
  public function getStyle(): ?string {
    return $this->style;
  }

  /**
   * Setter for style.
   *
   * @param string $value
   *   Style.
   *
   * @return $this
   */
  public function setStyle(string $value): static {
    if ($this->validateStyle($value)) {
      $this->style = $value;
    }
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
   * Validates the width attribute.
   */
  protected function validateWidth(mixed $value): bool {
    if (!$this->isSupportedUnit($value)) {
      $this->triggerError('width is not valid');
      return FALSE;
    }
    return TRUE;
  }

  /**
   * Validates the style attribute.
   */
  protected function validateStyle(mixed $value): bool {
    if (!in_array($value, array(
        'solid',
        'dashed',
        'dotted',
      ))
    ) {
      $this->triggerError('style is not valid');
      return FALSE;
    }
    return TRUE;
  }

}
