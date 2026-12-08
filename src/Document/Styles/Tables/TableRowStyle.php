<?php

declare(strict_types=1);

/**
 * @file
 * An Apple News Document TableRowStyle.
 */

namespace ChapterThree\AppleNewsAPI\Document\Styles\Tables;

use ChapterThree\AppleNewsAPI\Document\Base;

/**
 * An Apple News Document TableRowStyle.
 *
 * The object for applying styles to rows in a table.
 *
 * Requires Apple News Format 1.7 or later.
 *
 * @see https://developer.apple.com/documentation/applenewsformat/tablerowstyle
 */
class TableRowStyle extends Base {

  /** @var string|null */
  protected $backgroundColor;
  /** @var \ChapterThree\AppleNewsAPI\Document\Styles\Tables\ConditionalTableRowStyle[]|null */
  protected $conditional;
  /** @var \ChapterThree\AppleNewsAPI\Document\Styles\Tables\TableStrokeStyle|null */
  protected $divider;
  /** @var string|int|float|null */
  protected $height;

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
      'height',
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
   * @return \ChapterThree\AppleNewsAPI\Document\Styles\Tables\ConditionalTableRowStyle[]|null
   */
  public function getConditional(): ?array {
    return $this->conditional;
  }

  /**
   * Setter for conditional.
   *
   * @param \ChapterThree\AppleNewsAPI\Document\Styles\Tables\ConditionalTableRowStyle|\ChapterThree\AppleNewsAPI\Document\Styles\Tables\ConditionalTableRowStyle[] $value
   *   One conditional object or an array of them.
   *
   * @return $this
   */
  public function setConditional(ConditionalTableRowStyle|array $value): static {
    $this->conditional = array();
    foreach (is_array($value) ? $value : [$value] as $item) {
      $this->addConditional($item);
    }
    return $this;
  }

  /**
   * Adds an item to conditional.
   *
   * @param \ChapterThree\AppleNewsAPI\Document\Styles\Tables\ConditionalTableRowStyle $value
   *   Conditional.
   *
   * @return $this
   */
  public function addConditional(ConditionalTableRowStyle $value): static {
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

}
