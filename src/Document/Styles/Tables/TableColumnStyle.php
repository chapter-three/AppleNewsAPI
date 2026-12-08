<?php

declare(strict_types=1);

/**
 * @file
 * An Apple News Document TableColumnStyle.
 */

namespace ChapterThree\AppleNewsAPI\Document\Styles\Tables;

use ChapterThree\AppleNewsAPI\Document\Base;

/**
 * An Apple News Document TableColumnStyle.
 *
 * The object for applying styles to columns in a table.
 *
 * Requires Apple News Format 1.7 or later.
 *
 * @see https://developer.apple.com/documentation/applenewsformat/tablecolumnstyle
 */
class TableColumnStyle extends Base {

  /** @var string|null */
  protected $backgroundColor;
  /** @var \ChapterThree\AppleNewsAPI\Document\Styles\Tables\ConditionalTableColumnStyle[]|null */
  protected $conditional;
  /** @var \ChapterThree\AppleNewsAPI\Document\Styles\Tables\TableStrokeStyle|null */
  protected $divider;
  /** @var string|int|float|null */
  protected $minimumWidth;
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
      'backgroundColor',
      'conditional',
      'divider',
      'minimumWidth',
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
   * Getter for conditional.
   *
   * @return \ChapterThree\AppleNewsAPI\Document\Styles\Tables\ConditionalTableColumnStyle[]|null
   */
  public function getConditional(): ?array {
    return $this->conditional;
  }

  /**
   * Setter for conditional.
   *
   * @param \ChapterThree\AppleNewsAPI\Document\Styles\Tables\ConditionalTableColumnStyle|\ChapterThree\AppleNewsAPI\Document\Styles\Tables\ConditionalTableColumnStyle[] $value
   *   One conditional object or an array of them.
   *
   * @return $this
   */
  public function setConditional(ConditionalTableColumnStyle|array $value): static {
    $this->conditional = array();
    foreach (is_array($value) ? $value : [$value] as $item) {
      $this->addConditional($item);
    }
    return $this;
  }

  /**
   * Adds an item to conditional.
   *
   * @param \ChapterThree\AppleNewsAPI\Document\Styles\Tables\ConditionalTableColumnStyle $value
   *   Conditional.
   *
   * @return $this
   */
  public function addConditional(ConditionalTableColumnStyle $value): static {
    $this->conditional[] = $value;
    return $this;
  }

  /**
   * Getter for divider.
   *
   * @return \ChapterThree\AppleNewsAPI\Document\Styles\Tables\TableStrokeStyle|null
   */
  public function getDivider(): ?TableStrokeStyle {
    return $this->divider;
  }

  /**
   * Setter for divider.
   *
   * @param \ChapterThree\AppleNewsAPI\Document\Styles\Tables\TableStrokeStyle $value
   *   Divider.
   *
   * @return $this
   */
  public function setDivider(TableStrokeStyle $value): static {
    $this->divider = $value;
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
