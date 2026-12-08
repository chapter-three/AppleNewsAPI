<?php

declare(strict_types=1);

/**
 * @file
 * An Apple News Document Layout.
 */

namespace ChapterThree\AppleNewsAPI\Document\Layouts;

use ChapterThree\AppleNewsAPI\Document\Base;

/**
 * An Apple News Document Layout.
 */
class Layout extends Base {

  /** @var int|null */
  protected $columns;
  /** @var int|null */
  protected $width;

  /** @var int|null */
  protected $margin;
  /** @var int|null */
  protected $gutter;

  /**
   * Implements __construct().
   *
   * @param int $columns
   *   Columns.
   * @param int $width
   *   Width.
   */
  public function __construct(int $columns, int $width) {
    $this->setColumns($columns);
    $this->setWidth($width);
  }

  /**
   * Define optional properties.
   *
   * @return string[]
   *   Names of optional properties.
   */
  protected function optional(): array {
    return array_merge(parent::optional(), array(
      'margin',
      'gutter',
    ));
  }

  /**
   * Getter for columns.
   *
   * @return int|null
   */
  public function getColumns(): ?int {
    return $this->columns;
  }

  /**
   * Setter for columns.
   *
   * @param int $value
   *   Columns.
   *
   * @return $this
   */
  public function setColumns(int $value): static {
    $this->columns = $value;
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
   * Setter for columns.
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

  /**
   * Getter for margin.
   *
   * @return int|null
   */
  public function getMargin(): ?int {
    return $this->margin;
  }

  /**
   * Setter for margin.
   *
   * @param int $value
   *   Margin.
   *
   * @return $this
   */
  public function setMargin(int $value): static {
    $this->margin = $value;
    return $this;
  }

  /**
   * Getter for gutter.
   *
   * @return int|null
   */
  public function getGutter(): ?int {
    return $this->gutter;
  }

  /**
   * Setter for gutter.
   *
   * @param int $value
   *   Gutter.
   *
   * @return $this
   */
  public function setGutter(int $value): static {
    $this->gutter = $value;
    return $this;
  }

}
