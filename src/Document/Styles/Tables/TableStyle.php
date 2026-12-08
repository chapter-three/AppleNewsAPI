<?php

declare(strict_types=1);

/**
 * @file
 * An Apple News Document TableStyle.
 */

namespace ChapterThree\AppleNewsAPI\Document\Styles\Tables;

use ChapterThree\AppleNewsAPI\Document\Base;

/**
 * An Apple News Document TableStyle.
 *
 * The object for defining a style for rows, columns, cells, and headers in a
 * table.
 *
 * Requires Apple News Format 1.7 or later.
 *
 * @see https://developer.apple.com/documentation/applenewsformat/tablestyle
 */
class TableStyle extends Base {

  /** @var \ChapterThree\AppleNewsAPI\Document\Styles\Tables\TableCellStyle|null */
  protected $cells;
  /** @var \ChapterThree\AppleNewsAPI\Document\Styles\Tables\TableColumnStyle|null */
  protected $columns;
  /** @var \ChapterThree\AppleNewsAPI\Document\Styles\Tables\TableCellStyle|null */
  protected $headerCells;
  /** @var \ChapterThree\AppleNewsAPI\Document\Styles\Tables\TableColumnStyle|null */
  protected $headerColumns;
  /** @var \ChapterThree\AppleNewsAPI\Document\Styles\Tables\TableRowStyle|null */
  protected $headerRows;
  /** @var \ChapterThree\AppleNewsAPI\Document\Styles\Tables\TableRowStyle|null */
  protected $rows;

  /**
   * Define optional properties.
   *
   * @return string[]
   *   Names of optional properties.
   */
  protected function optional(): array {
    return array_merge(parent::optional(), array(
      'cells',
      'columns',
      'headerCells',
      'headerColumns',
      'headerRows',
      'rows',
    ));
  }

  /**
   * Getter for cells.
   *
   * @return \ChapterThree\AppleNewsAPI\Document\Styles\Tables\TableCellStyle|null
   */
  public function getCells(): ?TableCellStyle {
    return $this->cells;
  }

  /**
   * Setter for cells.
   *
   * @param \ChapterThree\AppleNewsAPI\Document\Styles\Tables\TableCellStyle $value
   *   Cells.
   *
   * @return $this
   */
  public function setCells(TableCellStyle $value): static {
    $this->cells = $value;
    return $this;
  }

  /**
   * Getter for columns.
   *
   * @return \ChapterThree\AppleNewsAPI\Document\Styles\Tables\TableColumnStyle|null
   */
  public function getColumns(): ?TableColumnStyle {
    return $this->columns;
  }

  /**
   * Setter for columns.
   *
   * @param \ChapterThree\AppleNewsAPI\Document\Styles\Tables\TableColumnStyle $value
   *   Columns.
   *
   * @return $this
   */
  public function setColumns(TableColumnStyle $value): static {
    $this->columns = $value;
    return $this;
  }

  /**
   * Getter for headerCells.
   *
   * @return \ChapterThree\AppleNewsAPI\Document\Styles\Tables\TableCellStyle|null
   */
  public function getHeaderCells(): ?TableCellStyle {
    return $this->headerCells;
  }

  /**
   * Setter for headerCells.
   *
   * @param \ChapterThree\AppleNewsAPI\Document\Styles\Tables\TableCellStyle $value
   *   HeaderCells.
   *
   * @return $this
   */
  public function setHeaderCells(TableCellStyle $value): static {
    $this->headerCells = $value;
    return $this;
  }

  /**
   * Getter for headerColumns.
   *
   * @return \ChapterThree\AppleNewsAPI\Document\Styles\Tables\TableColumnStyle|null
   */
  public function getHeaderColumns(): ?TableColumnStyle {
    return $this->headerColumns;
  }

  /**
   * Setter for headerColumns.
   *
   * @param \ChapterThree\AppleNewsAPI\Document\Styles\Tables\TableColumnStyle $value
   *   HeaderColumns.
   *
   * @return $this
   */
  public function setHeaderColumns(TableColumnStyle $value): static {
    $this->headerColumns = $value;
    return $this;
  }

  /**
   * Getter for headerRows.
   *
   * @return \ChapterThree\AppleNewsAPI\Document\Styles\Tables\TableRowStyle|null
   */
  public function getHeaderRows(): ?TableRowStyle {
    return $this->headerRows;
  }

  /**
   * Setter for headerRows.
   *
   * @param \ChapterThree\AppleNewsAPI\Document\Styles\Tables\TableRowStyle $value
   *   HeaderRows.
   *
   * @return $this
   */
  public function setHeaderRows(TableRowStyle $value): static {
    $this->headerRows = $value;
    return $this;
  }

  /**
   * Getter for rows.
   *
   * @return \ChapterThree\AppleNewsAPI\Document\Styles\Tables\TableRowStyle|null
   */
  public function getRows(): ?TableRowStyle {
    return $this->rows;
  }

  /**
   * Setter for rows.
   *
   * @param \ChapterThree\AppleNewsAPI\Document\Styles\Tables\TableRowStyle $value
   *   Rows.
   *
   * @return $this
   */
  public function setRows(TableRowStyle $value): static {
    $this->rows = $value;
    return $this;
  }

}
