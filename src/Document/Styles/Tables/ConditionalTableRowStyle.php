<?php

declare(strict_types=1);

/**
 * @file
 * An Apple News Document ConditionalTableRowStyle.
 */

namespace ChapterThree\AppleNewsAPI\Document\Styles\Tables;

use ChapterThree\AppleNewsAPI\Document\Base;

/**
 * An Apple News Document ConditionalTableRowStyle.
 *
 * The object for applying styles to table rows that meet certain conditions.
 *
 * Requires Apple News Format 1.7 or later.
 *
 * @see https://developer.apple.com/documentation/applenewsformat/conditionaltablerowstyle
 */
class ConditionalTableRowStyle extends Base {

  /** @var string|null */
  protected $backgroundColor;
  /** @var \ChapterThree\AppleNewsAPI\Document\Styles\Tables\TableStrokeStyle|null */
  protected $divider;
  /** @var string|int|float|null */
  protected $height;
  /** @var \ChapterThree\AppleNewsAPI\Document\Styles\Tables\TableRowSelector[]|null */
  protected $selectors;

  /**
   * Implements __construct().
   *
   * @param \ChapterThree\AppleNewsAPI\Document\Styles\Tables\TableRowSelector[] $selectors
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

  /**
   * Getter for selectors.
   *
   * @return \ChapterThree\AppleNewsAPI\Document\Styles\Tables\TableRowSelector[]|null
   */
  public function getSelectors(): ?array {
    return $this->selectors;
  }

  /**
   * Setter for selectors.
   *
   * @param \ChapterThree\AppleNewsAPI\Document\Styles\Tables\TableRowSelector[] $value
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
   * @param \ChapterThree\AppleNewsAPI\Document\Styles\Tables\TableRowSelector $value
   *   Selector.
   *
   * @return $this
   */
  public function addSelector(TableRowSelector $value): static {
    $this->selectors[] = $value;
    return $this;
  }

}
