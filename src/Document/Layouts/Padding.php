<?php

declare(strict_types=1);

/**
 * @file
 * An Apple News Document Padding.
 */

namespace ChapterThree\AppleNewsAPI\Document\Layouts;

use ChapterThree\AppleNewsAPI\Document\Base;

/**
 * An Apple News Document Padding.
 *
 * The object for defining space around the content in a table cell.
 *
 * Requires Apple News Format 1.7 or later.
 *
 * @see https://developer.apple.com/documentation/applenewsformat/padding
 */
class Padding extends Base {

  /** @var string|int|float|null */
  protected $bottom;
  /** @var string|int|float|null */
  protected $left;
  /** @var string|int|float|null */
  protected $right;
  /** @var string|int|float|null */
  protected $top;

  /**
   * Define optional properties.
   *
   * @return string[]
   *   Names of optional properties.
   */
  protected function optional(): array {
    return array_merge(parent::optional(), array(
      'bottom',
      'left',
      'right',
      'top',
    ));
  }

  /**
   * Getter for bottom.
   *
   * @return string|int|float|null
   */
  public function getBottom(): string|int|float|null {
    return $this->bottom;
  }

  /**
   * Setter for bottom.
   *
   * @param int|float|string $value
   *   Bottom.
   *
   * @return $this
   */
  public function setBottom(int|float|string $value): static {
    $this->bottom = $value;
    return $this;
  }

  /**
   * Getter for left.
   *
   * @return string|int|float|null
   */
  public function getLeft(): string|int|float|null {
    return $this->left;
  }

  /**
   * Setter for left.
   *
   * @param int|float|string $value
   *   Left.
   *
   * @return $this
   */
  public function setLeft(int|float|string $value): static {
    $this->left = $value;
    return $this;
  }

  /**
   * Getter for right.
   *
   * @return string|int|float|null
   */
  public function getRight(): string|int|float|null {
    return $this->right;
  }

  /**
   * Setter for right.
   *
   * @param int|float|string $value
   *   Right.
   *
   * @return $this
   */
  public function setRight(int|float|string $value): static {
    $this->right = $value;
    return $this;
  }

  /**
   * Getter for top.
   *
   * @return string|int|float|null
   */
  public function getTop(): string|int|float|null {
    return $this->top;
  }

  /**
   * Setter for top.
   *
   * @param int|float|string $value
   *   Top.
   *
   * @return $this
   */
  public function setTop(int|float|string $value): static {
    $this->top = $value;
    return $this;
  }

}
