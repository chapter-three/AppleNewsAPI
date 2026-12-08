<?php

declare(strict_types=1);

/**
 * @file
 * An Apple News Document TableRowSelector.
 */

namespace ChapterThree\AppleNewsAPI\Document\Styles\Tables;

use ChapterThree\AppleNewsAPI\Document\Base;

/**
 * An Apple News Document TableRowSelector.
 *
 * The object for defining conditions that apply a conditional style to a row.
 *
 * Requires Apple News Format 1.7 or later.
 *
 * @see https://developer.apple.com/documentation/applenewsformat/tablerowselector
 */
class TableRowSelector extends Base {

  /** @var string|null */
  protected $descriptor;
  /** @var bool|null */
  protected $even;
  /** @var bool|null */
  protected $odd;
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
      'descriptor',
      'even',
      'odd',
      'rowIndex',
    ));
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
