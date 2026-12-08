<?php

declare(strict_types=1);

/**
 * @file
 * An Apple News Document ConditionalTableCellStyle.
 */

namespace ChapterThree\AppleNewsAPI\Document\Styles\Tables;

use ChapterThree\AppleNewsAPI\Document\Base;
use ChapterThree\AppleNewsAPI\Document\Layouts\Padding;
use ChapterThree\AppleNewsAPI\Document\Styles\ComponentTextStyle;

/**
 * An Apple News Document ConditionalTableCellStyle.
 *
 * The object for applying a style to table cells that meet certain
 * conditions.
 *
 * Requires Apple News Format 1.7 or later.
 *
 * @see https://developer.apple.com/documentation/applenewsformat/conditionaltablecellstyle
 */
class ConditionalTableCellStyle extends Base {

  /** @var string|null */
  protected $backgroundColor;
  /** @var \ChapterThree\AppleNewsAPI\Document\Styles\Tables\TableBorder|null */
  protected $border;
  /** @var string|int|float|null */
  protected $height;
  /** @var string|null */
  protected $horizontalAlignment;
  /** @var string|int|float|null */
  protected $minimumWidth;
  /** @var string|\ChapterThree\AppleNewsAPI\Document\Layouts\Padding|int|float|null */
  protected $padding;
  /** @var \ChapterThree\AppleNewsAPI\Document\Styles\Tables\TableCellSelector[]|null */
  protected $selectors;
  /** @var \ChapterThree\AppleNewsAPI\Document\Styles\ComponentTextStyle|string|null */
  protected $textStyle;
  /** @var string|null */
  protected $verticalAlignment;
  /** @var int|null */
  protected $width;

  /**
   * Implements __construct().
   *
   * @param \ChapterThree\AppleNewsAPI\Document\Styles\Tables\TableCellSelector[] $selectors
   *   Selectors.
   */
  public function __construct(array $selectors) {
    $this->setSelectors($selectors);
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
      'height',
      'horizontalAlignment',
      'minimumWidth',
      'padding',
      'textStyle',
      'verticalAlignment',
      'width',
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
   * @return \ChapterThree\AppleNewsAPI\Document\Styles\Tables\TableBorder|null
   */
  public function getBorder(): ?TableBorder {
    return $this->border;
  }

  /**
   * Setter for border.
   *
   * @param \ChapterThree\AppleNewsAPI\Document\Styles\Tables\TableBorder $value
   *   Border.
   *
   * @return $this
   */
  public function setBorder(TableBorder $value): static {
    $this->border = $value;
    return $this;
  }

  /**
   * Getter for height.
   *
   * @return string|int|float|null
   */
  public function getHeight(): string|int|float|null {
    return $this->height;
  }

  /**
   * Setter for height.
   *
   * @param int|float|string $value
   *   Height.
   *
   * @return $this
   */
  public function setHeight(int|float|string $value): static {
    $this->height = $value;
    return $this;
  }

  /**
   * Getter for horizontalAlignment.
   *
   * @return string|null
   */
  public function getHorizontalAlignment(): ?string {
    return $this->horizontalAlignment;
  }

  /**
   * Setter for horizontalAlignment.
   *
   * @param string $value
   *   HorizontalAlignment.
   *
   * @return $this
   */
  public function setHorizontalAlignment(string $value): static {
    if (!in_array($value, array('left', 'center', 'right'), TRUE)) {
      $this->triggerError('horizontalAlignment is not valid');
    }
    else {
      $this->horizontalAlignment = $value;
    }
    return $this;
  }

  /**
   * Getter for minimumWidth.
   *
   * @return string|int|float|null
   */
  public function getMinimumWidth(): string|int|float|null {
    return $this->minimumWidth;
  }

  /**
   * Setter for minimumWidth.
   *
   * @param int|float|string $value
   *   MinimumWidth.
   *
   * @return $this
   */
  public function setMinimumWidth(int|float|string $value): static {
    $this->minimumWidth = $value;
    return $this;
  }

  /**
   * Getter for padding.
   *
   * @return string|\ChapterThree\AppleNewsAPI\Document\Layouts\Padding|int|float|null
   */
  public function getPadding(): Padding|string|int|float|null {
    return $this->padding;
  }

  /**
   * Setter for padding.
   *
   * @param \ChapterThree\AppleNewsAPI\Document\Layouts\Padding|string|float $value
   *   Padding.
   *
   * @return $this
   */
  public function setPadding(Padding|string|float|\Stringable $value): static {
    if (is_object($value) && !$value instanceof Padding) {
      $value = static::stringFromObject($value, __METHOD__);
    }
    $this->padding = $value;
    return $this;
  }

  /**
   * Getter for selectors.
   *
   * @return \ChapterThree\AppleNewsAPI\Document\Styles\Tables\TableCellSelector[]|null
   */
  public function getSelectors(): ?array {
    return $this->selectors;
  }

  /**
   * Setter for selectors.
   *
   * @param \ChapterThree\AppleNewsAPI\Document\Styles\Tables\TableCellSelector[] $value
   *   Selectors.
   *
   * @return $this
   */
  public function setSelectors(array $value): static {
    $this->selectors = array();
    foreach ($value as $item) {
      $this->addSelector($item);
    }
    return $this;
  }

  /**
   * Adds an item to selectors.
   *
   * @param \ChapterThree\AppleNewsAPI\Document\Styles\Tables\TableCellSelector $value
   *   Selector.
   *
   * @return $this
   */
  public function addSelector(TableCellSelector $value): static {
    $this->selectors[] = $value;
    return $this;
  }

  /**
   * Getter for textStyle.
   *
   * @return \ChapterThree\AppleNewsAPI\Document\Styles\ComponentTextStyle|string|null
   */
  public function getTextStyle(): ComponentTextStyle|string|null {
    return $this->textStyle;
  }

  /**
   * Setter for textStyle.
   *
   * @param \ChapterThree\AppleNewsAPI\Document\Styles\ComponentTextStyle|string $value
   *   TextStyle.
   *
   * @return $this
   */
  public function setTextStyle(ComponentTextStyle|string|\Stringable $value): static {
    if (is_object($value) && !$value instanceof ComponentTextStyle) {
      $value = static::stringFromObject($value, __METHOD__);
    }
    $this->textStyle = $value;
    return $this;
  }

  /**
   * Getter for verticalAlignment.
   *
   * @return string|null
   */
  public function getVerticalAlignment(): ?string {
    return $this->verticalAlignment;
  }

  /**
   * Setter for verticalAlignment.
   *
   * @param string $value
   *   VerticalAlignment.
   *
   * @return $this
   */
  public function setVerticalAlignment(string $value): static {
    if (!in_array($value, array('top', 'center', 'bottom'), TRUE)) {
      $this->triggerError('verticalAlignment is not valid');
    }
    else {
      $this->verticalAlignment = $value;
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

}
