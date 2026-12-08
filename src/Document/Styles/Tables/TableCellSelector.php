<?php

declare(strict_types=1);

/**
 * @file
 * An Apple News Document TableCellSelector.
 */

namespace ChapterThree\AppleNewsAPI\Document\Styles\Tables;

use ChapterThree\AppleNewsAPI\Document\Base;

/**
 * An Apple News Document TableCellSelector.
 *
 * The object for defining conditions that apply a conditional style to a
 * cell.
 *
 * Requires Apple News Format 1.7 or later.
 *
 * @see https://developer.apple.com/documentation/applenewsformat/tablecellselector
 */
class TableCellSelector extends Base {

  /** @var int|null */
  protected $columnIndex;
  /** @var string|null */
  protected $descriptor;
  /** @var bool|null */
  protected $evenColumns;
  /** @var bool|null */
  protected $evenRows;
  /** @var bool|null */
  protected $oddColumns;
  /** @var bool|null */
  protected $oddRows;
  /** @var int|null */
  protected $rowIndex;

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
      'evenColumns',
      'evenRows',
      'oddColumns',
      'oddRows',
      'rowIndex',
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
   * Getter for evenColumns.
   *
   * @return bool|null
   */
  public function getEvenColumns(): ?bool {
    return $this->evenColumns;
  }

  /**
   * Setter for evenColumns.
   *
   * @param bool $value
   *   EvenColumns.
   *
   * @return $this
   */
  public function setEvenColumns(bool $value): static {
    $this->evenColumns = (bool) $value;
    return $this;
  }

  /**
   * Getter for evenRows.
   *
   * @return bool|null
   */
  public function getEvenRows(): ?bool {
    return $this->evenRows;
  }

  /**
   * Setter for evenRows.
   *
   * @param bool $value
   *   EvenRows.
   *
   * @return $this
   */
  public function setEvenRows(bool $value): static {
    $this->evenRows = (bool) $value;
    return $this;
  }

  /**
   * Getter for oddColumns.
   *
   * @return bool|null
   */
  public function getOddColumns(): ?bool {
    return $this->oddColumns;
  }

  /**
   * Setter for oddColumns.
   *
   * @param bool $value
   *   OddColumns.
   *
   * @return $this
   */
  public function setOddColumns(bool $value): static {
    $this->oddColumns = (bool) $value;
    return $this;
  }

  /**
   * Getter for oddRows.
   *
   * @return bool|null
   */
  public function getOddRows(): ?bool {
    return $this->oddRows;
  }

  /**
   * Setter for oddRows.
   *
   * @param bool $value
   *   OddRows.
   *
   * @return $this
   */
  public function setOddRows(bool $value): static {
    $this->oddRows = (bool) $value;
    return $this;
  }

  /**
   * Getter for rowIndex.
   *
   * @return int|null
   */
  public function getRowIndex(): ?int {
    return $this->rowIndex;
  }

  /**
   * Setter for rowIndex.
   *
   * @param int $value
   *   RowIndex.
   *
   * @return $this
   */
  public function setRowIndex(int $value): static {
    $this->rowIndex = $value;
    return $this;
  }

}
