<?php

declare(strict_types=1);

/**
 * @file
 * An Apple News Document ConditionalTableColumnStyle.
 */

namespace ChapterThree\AppleNewsAPI\Document\Styles\Tables;

use ChapterThree\AppleNewsAPI\Document\Base;

/**
 * An Apple News Document ConditionalTableColumnStyle.
 *
 * The object for applying styles to table columns that meet certain
 * conditions.
 *
 * Requires Apple News Format 1.7 or later.
 *
 * @see https://developer.apple.com/documentation/applenewsformat/conditionaltablecolumnstyle
 */
class ConditionalTableColumnStyle extends Base {

  /** @var string|null */
  protected $backgroundColor;
  /** @var \ChapterThree\AppleNewsAPI\Document\Styles\Tables\TableStrokeStyle|null */
  protected $divider;
  /** @var string|int|float|null */
  protected $minimumWidth;
  /** @var \ChapterThree\AppleNewsAPI\Document\Styles\Tables\TableColumnSelector[]|null */
  protected $selectors;
  /** @var int|null */
  protected $width;

  /**
   * Implements __construct().
   *
   * @param \ChapterThree\AppleNewsAPI\Document\Styles\Tables\TableColumnSelector[] $selectors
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
   * Getter for selectors.
   *
   * @return \ChapterThree\AppleNewsAPI\Document\Styles\Tables\TableColumnSelector[]|null
   */
  public function getSelectors(): ?array {
    return $this->selectors;
  }

  /**
   * Setter for selectors.
   *
   * @param \ChapterThree\AppleNewsAPI\Document\Styles\Tables\TableColumnSelector[] $value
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
   * @param \ChapterThree\AppleNewsAPI\Document\Styles\Tables\TableColumnSelector $value
   *   Selector.
   *
   * @return $this
   */
  public function addSelector(TableColumnSelector $value): static {
    $this->selectors[] = $value;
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
