<?php

declare(strict_types=1);

/**
 * @file
 * An Apple News Document TableColumnSelector.
 */

namespace ChapterThree\AppleNewsAPI\Document\Styles\Tables;

use ChapterThree\AppleNewsAPI\Document\Base;

/**
 * An Apple News Document TableColumnSelector.
 *
 * The object for defining conditions that apply a conditional style to a
 * column.
 *
 * Requires Apple News Format 1.7 or later.
 *
 * @see https://developer.apple.com/documentation/applenewsformat/tablecolumnselector
 */
class TableColumnSelector extends Base {

  /** @var int|null */
  protected $columnIndex;
  /** @var string|null */
  protected $descriptor;
  /** @var bool|null */
  protected $even;
  /** @var bool|null */
  protected $odd;

  /**
   * Define optional properties.
   *
   * @return string[]
   *   Names of optional properties.
   */
  protected function optional(): array {
    return array_merge(parent::optional(), array(
      'columnIndex',
      'descriptor',
      'even',
      'odd',
    ));
  }

  /**
   * Getter for columnIndex.
   *
   * @return int|null
   */
  public function getColumnIndex(): ?int {
    return $this->columnIndex;
  }

  /**
   * Setter for columnIndex.
   *
   * @param int $value
   *   ColumnIndex.
   *
   * @return $this
   */
  public function setColumnIndex(int $value): static {
    $this->columnIndex = $value;
    return $this;
  }

  /**
   * Getter for descriptor.
   *
   * @return string|null
   */
  public function getDescriptor(): ?string {
    return $this->descriptor;
  }

  /**
   * Setter for descriptor.
   *
   * @param string $value
   *   Descriptor.
   *
   * @return $this
   */
  public function setDescriptor(string $value): static {
    $this->descriptor = $value;
    return $this;
  }

  /**
   * Getter for even.
   *
   * @return bool|null
   */
  public function getEven(): ?bool {
    return $this->even;
  }

  /**
   * Setter for even.
   *
   * @param bool $value
   *   Even.
   *
   * @return $this
   */
  public function setEven(bool $value): static {
    $this->even = (bool) $value;
    return $this;
  }

  /**
   * Getter for odd.
   *
   * @return bool|null
   */
  public function getOdd(): ?bool {
    return $this->odd;
  }

  /**
   * Setter for odd.
   *
   * @param bool $value
   *   Odd.
   *
   * @return $this
   */
  public function setOdd(bool $value): static {
    $this->odd = (bool) $value;
    return $this;
  }

}
