<?php

declare(strict_types=1);

/**
 * @file
 * An Apple News Document ConditionalComponentStyle.
 */

namespace ChapterThree\AppleNewsAPI\Document\Conditionals;

use ChapterThree\AppleNewsAPI\Document\Styles\Border;
use ChapterThree\AppleNewsAPI\Document\Styles\ComponentShadow;
use ChapterThree\AppleNewsAPI\Document\Styles\CornerMask;
use ChapterThree\AppleNewsAPI\Document\Styles\Fills\Fill;
use ChapterThree\AppleNewsAPI\Document\Styles\Tables\TableStyle;

/**
 * An Apple News Document ConditionalComponentStyle.
 *
 * The object for defining conditional properties for a component style, and
 * when the conditional properties are in effect.
 *
 * Requires Apple News Format 1.9 or later.
 *
 * @see https://developer.apple.com/documentation/applenewsformat/conditionalcomponentstyle
 */
class ConditionalComponentStyle extends Conditional {

  /** @var string|null */
  protected $backgroundColor;
  /** @var \ChapterThree\AppleNewsAPI\Document\Styles\Border|string|null */
  protected $border;
  /** @var \ChapterThree\AppleNewsAPI\Document\Styles\Fills\Fill|string|null */
  protected $fill;
  /** @var \ChapterThree\AppleNewsAPI\Document\Styles\CornerMask|string|null */
  protected $mask;
  /** @var int|float|null */
  protected $opacity;
  /** @var \ChapterThree\AppleNewsAPI\Document\Styles\Tables\TableStyle|string|null */
  protected $tableStyle;
  /** @var \ChapterThree\AppleNewsAPI\Document\Styles\ComponentShadow|null */
  protected $shadow;

  /**
   * Implements __construct().
   *
   * @param \ChapterThree\AppleNewsAPI\Document\Conditionals\Condition|\ChapterThree\AppleNewsAPI\Document\Conditionals\Condition[] $conditions
   *   Conditions.
   */
  public function __construct(Condition|array $conditions) {
    parent::__construct($conditions);
  }

  /**
   * Define optional properties.
   *
   * @return string[]
   *   Names of optional properties.
   */
  protected function optional(): array {
    return array_merge(parent::optional(), array(
      'backgroundColor',
      'border',
      'fill',
      'mask',
      'opacity',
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
  public function setBackgroundColor(string $value): static {
    $this->backgroundColor = $value;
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
   * @param \ChapterThree\AppleNewsAPI\Document\Styles\Border|string $value
   *   Border.
   *
   * @return $this
   */
  public function setBorder(Border|string|\Stringable $value): static {
    if (is_object($value) && !$value instanceof Border) {
      $value = static::stringFromObject($value, __METHOD__);
    }
    $this->border = $value;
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
   * @param \ChapterThree\AppleNewsAPI\Document\Styles\Fills\Fill|string $value
   *   Fill.
   *
   * @return $this
   */
  public function setFill(Fill|string|\Stringable $value): static {
    if (is_object($value) && !$value instanceof Fill) {
      $value = static::stringFromObject($value, __METHOD__);
    }
    $this->fill = $value;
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
   * @param int|float $value
   *   Opacity.
   *
   * @return $this
   */
  public function setOpacity(int|float $value): static {
    $this->opacity = $value;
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

}
