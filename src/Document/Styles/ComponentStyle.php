<?php

declare(strict_types=1);

/**
 * @file
 * An Apple News Document ComponentStyle.
 */

namespace ChapterThree\AppleNewsAPI\Document\Styles;

use ChapterThree\AppleNewsAPI\Document\Base;
use ChapterThree\AppleNewsAPI\Document\Styles\Fills\Fill;
use ChapterThree\AppleNewsAPI\Document\Conditionals\Conditional;
use ChapterThree\AppleNewsAPI\Document\Styles\Tables\TableStyle;

/**
 * An Apple News Document ComponentStyle.
 */
class ComponentStyle extends Base {

  /** @var string|null */
  protected $backgroundColor;
  /** @var \ChapterThree\AppleNewsAPI\Document\Styles\Fills\Fill|string|null */
  protected $fill;
  /** @var int|float|null */
  protected $opacity;
  /** @var \ChapterThree\AppleNewsAPI\Document\Styles\Border|string|null */
  protected $border;
  /** @var \ChapterThree\AppleNewsAPI\Document\Conditionals\Conditional[]|null */
  protected $conditional;
  /** @var \ChapterThree\AppleNewsAPI\Document\Styles\CornerMask|string|null */
  protected $mask;
  /** @var \ChapterThree\AppleNewsAPI\Document\Styles\Tables\TableStyle|string|null */
  protected $tableStyle;
  /** @var \ChapterThree\AppleNewsAPI\Document\Styles\ComponentShadow|null */
  protected $shadow;

  /**
   * Define optional properties.
   *
   * @return string[]
   *   Names of optional properties.
   */
  protected function optional(): array {
    return array_merge(parent::optional(), array(
      'backgroundColor',
      'fill',
      'opacity',
      'border',
      'conditional',
      'mask',
      'tableStyle',
      'shadow',
    ));
  }

  /**
   * Getter for backgroundColor.
   *
   * @return string|null
   */
  public function getBackgroundColor(): ?string {
    return $this->backgroundColor;
  }

  /**
   * Setter for backgroundColor.
   *
   * @param string $value
   *   BackgroundColor.
   *
   * @return $this
   */
  public function setBackgroundColor(string $value = 'transparent'): static {
    if ($this->validateBackgroundColor($value)) {
      $this->backgroundColor = $value;
    }
    return $this;
  }

  /**
   * Getter for opacity.
   *
   * @return int|float|null
   */
  public function getOpacity(): int|float|null {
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
  public function setOpacity(float $value = 1): static {
    if ($this->validateOpacity($value)) {
      $this->opacity = $value;
    }
    return $this;
  }

  /**
   * Getter for fill.
   *
   * @return \ChapterThree\AppleNewsAPI\Document\Styles\Fills\Fill|string|null
   */
  public function getFill(): Fill|string|null {
    return $this->fill;
  }

  /**
   * Setter for fill.
   *
   * @param Fill|string $value
   *   Fill.
   *
   * @return $this
   */
  public function setFill(Fill|string|\Stringable $value): static {
    if (is_object($value) && !$value instanceof Fill) {
      $value = static::stringFromObject($value, __METHOD__);
    }
    if (is_string($value) && $value !== 'none') {
      $this->triggerError('fill only accepts the string "none".');
      return $this;
    }
    $this->fill = $value;
    return $this;
  }

  /**
   * Getter for border.
   *
   * @return \ChapterThree\AppleNewsAPI\Document\Styles\Border|string|null
   */
  public function getBorder(): Border|string|null {
    return $this->border;
  }

  /**
   * Setter for border.
   *
   * @param Border|string $value
   *   Border.
   *
   * @return $this
   */
  public function setBorder(Border|string|\Stringable $value): static {
    if (is_object($value) && !$value instanceof Border) {
      $value = static::stringFromObject($value, __METHOD__);
    }
    if (is_string($value) && $value !== 'none') {
      $this->triggerError('border only accepts the string "none".');
      return $this;
    }
    $this->border = $value;
    return $this;
  }

  /**
   * Getter for conditional.
   *
   * @return \ChapterThree\AppleNewsAPI\Document\Conditionals\Conditional[]|null
   */
  public function getConditional(): ?array {
    return $this->conditional;
  }

  /**
   * Setter for conditional.
   *
   * @param \ChapterThree\AppleNewsAPI\Document\Conditionals\Conditional|\ChapterThree\AppleNewsAPI\Document\Conditionals\Conditional[] $value
   *   One conditional object or an array of them.
   *
   * @return $this
   */
  public function setConditional(Conditional|array $value): static {
    $this->conditional = array();
    foreach (is_array($value) ? $value : [$value] as $item) {
      $this->addConditional($item);
    }
    return $this;
  }

  /**
   * Adds an item to conditional.
   *
   * @param \ChapterThree\AppleNewsAPI\Document\Conditionals\Conditional $value
   *   Conditional.
   *
   * @return $this
   */
  public function addConditional(Conditional $value): static {
    $this->conditional[] = $value;
    return $this;
  }

  /**
   * Getter for mask.
   *
   * @return \ChapterThree\AppleNewsAPI\Document\Styles\CornerMask|string|null
   */
  public function getMask(): CornerMask|string|null {
    return $this->mask;
  }

  /**
   * Setter for mask.
   *
   * @param \ChapterThree\AppleNewsAPI\Document\Styles\CornerMask|string $value
   *   Mask.
   *
   * @return $this
   */
  public function setMask(CornerMask|string|\Stringable $value): static {
    if (is_object($value) && !$value instanceof CornerMask) {
      $value = static::stringFromObject($value, __METHOD__);
    }
    $this->mask = $value;
    return $this;
  }

  /**
   * Getter for tableStyle.
   *
   * @return \ChapterThree\AppleNewsAPI\Document\Styles\Tables\TableStyle|string|null
   */
  public function getTableStyle(): TableStyle|string|null {
    return $this->tableStyle;
  }

  /**
   * Setter for tableStyle.
   *
   * @param \ChapterThree\AppleNewsAPI\Document\Styles\Tables\TableStyle|string $value
   *   TableStyle.
   *
   * @return $this
   */
  public function setTableStyle(TableStyle|string|\Stringable $value): static {
    if (is_object($value) && !$value instanceof TableStyle) {
      $value = static::stringFromObject($value, __METHOD__);
    }
    $this->tableStyle = $value;
    return $this;
  }

  /**
   * Getter for shadow.
   *
   * @return \ChapterThree\AppleNewsAPI\Document\Styles\ComponentShadow|null
   */
  public function getShadow(): ?ComponentShadow {
    return $this->shadow;
  }

  /**
   * Setter for shadow.
   *
   * @param \ChapterThree\AppleNewsAPI\Document\Styles\ComponentShadow $value
   *   Shadow.
   *
   * @return $this
   */
  public function setShadow(ComponentShadow $value): static {
    $this->shadow = $value;
    return $this;
  }

  /**
   * Implements JsonSerializable::jsonSerialize().
   */
  public function jsonSerialize(): mixed {
    $valid = (!isset($this->backgroundColor) ||
        $this->validateBackgroundColor($this->backgroundColor)) &&
      (!isset($this->opacity) ||
        $this->validateOpacity($this->opacity));
    if (!$valid) {
      return NULL;
    }
    return parent::jsonSerialize();
  }

  /**
   * Validates the backgroundColor attribute.
   */
  protected function validateBackgroundColor(mixed $value): bool {
    if (!$this->isHexColor($value)) {
      $this->triggerError('backgroundColor is not valid');
      return FALSE;
    }
    return TRUE;
  }

  /**
   * Validates the opacity attribute.
   */
  protected function validateOpacity(mixed $value): bool {
    if (!$this->isUnitInterval($value)) {
      $this->triggerError('opacity is not valid');
      return FALSE;
    }
    return TRUE;
  }

}
