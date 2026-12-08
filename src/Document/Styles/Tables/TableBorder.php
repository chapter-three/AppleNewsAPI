<?php

declare(strict_types=1);

/**
 * @file
 * An Apple News Document TableBorder.
 */

namespace ChapterThree\AppleNewsAPI\Document\Styles\Tables;

use ChapterThree\AppleNewsAPI\Document\Base;

/**
 * An Apple News Document TableBorder.
 *
 * The object for setting borders for tables.
 *
 * Requires Apple News Format 1.8 or later.
 *
 * @see https://developer.apple.com/documentation/applenewsformat/tableborder
 */
class TableBorder extends Base {

  /** @var \ChapterThree\AppleNewsAPI\Document\Styles\Tables\TableStrokeStyle|null */
  protected $all;
  /** @var bool|null */
  protected $bottom;
  /** @var bool|null */
  protected $left;
  /** @var bool|null */
  protected $right;
  /** @var bool|null */
  protected $top;

  /**
   * Define optional properties.
   *
   * @return string[]
   *   Names of optional properties.
   */
  protected function optional(): array {
    return array_merge(parent::optional(), array(
      'all',
      'bottom',
      'left',
      'right',
      'top',
    ));
  }

  /**
   * Getter for all.
   *
   * @return \ChapterThree\AppleNewsAPI\Document\Styles\Tables\TableStrokeStyle|null
   */
  public function getAll(): ?TableStrokeStyle {
    return $this->all;
  }

  /**
   * Setter for all.
   *
   * @param \ChapterThree\AppleNewsAPI\Document\Styles\Tables\TableStrokeStyle $value
   *   All.
   *
   * @return $this
   */
  public function setAll(TableStrokeStyle $value): static {
    $this->all = $value;
    return $this;
  }

  /**
   * Getter for bottom.
   *
   * @return bool|null
   */
  public function getBottom(): ?bool {
    return $this->bottom;
  }

  /**
   * Setter for bottom.
   *
   * @param bool $value
   *   Bottom.
   *
   * @return $this
   */
  public function setBottom(bool $value): static {
    $this->bottom = (bool) $value;
    return $this;
  }

  /**
   * Getter for left.
   *
   * @return bool|null
   */
  public function getLeft(): ?bool {
    return $this->left;
  }

  /**
   * Setter for left.
   *
   * @param bool $value
   *   Left.
   *
   * @return $this
   */
  public function setLeft(bool $value): static {
    $this->left = (bool) $value;
    return $this;
  }

  /**
   * Getter for right.
   *
   * @return bool|null
   */
  public function getRight(): ?bool {
    return $this->right;
  }

  /**
   * Setter for right.
   *
   * @param bool $value
   *   Right.
   *
   * @return $this
   */
  public function setRight(bool $value): static {
    $this->right = (bool) $value;
    return $this;
  }

  /**
   * Getter for top.
   *
   * @return bool|null
   */
  public function getTop(): ?bool {
    return $this->top;
  }

  /**
   * Setter for top.
   *
   * @param bool $value
   *   Top.
   *
   * @return $this
   */
  public function setTop(bool $value): static {
    $this->top = (bool) $value;
    return $this;
  }

}
