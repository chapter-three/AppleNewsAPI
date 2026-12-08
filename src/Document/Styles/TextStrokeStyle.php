<?php

declare(strict_types=1);

/**
 * @file
 * An Apple News Document TextStrokeStyle.
 */

namespace ChapterThree\AppleNewsAPI\Document\Styles;

use ChapterThree\AppleNewsAPI\Document\Base;

/**
 * An Apple News Document TextStrokeStyle.
 */
class TextStrokeStyle extends Base {

  /** @var string|null */
  protected $color;
  /** @var int|null */
  protected $width;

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
   * @return int|null
   */
  public function getWidth(): ?int {
    return $this->width;
  }

  /**
   * Setter for width.
   *
   * @param int $value
   *   Width.
   *
   * @return $this
   */
  public function setWidth(int $value): static {
    $this->width = $value;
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

}
