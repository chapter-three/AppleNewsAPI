<?php

declare(strict_types=1);

/**
 * @file
 * An Apple News Document Border.
 */

namespace ChapterThree\AppleNewsAPI\Document\Styles;

use ChapterThree\AppleNewsAPI\Document\Base;

/**
 * An Apple News Document Border.
 *
 */
class Border extends Base {

  /** @var \ChapterThree\AppleNewsAPI\Document\Styles\StrokeStyle|null */
  protected $all;
  /** @var bool|null */
  protected $top;
  /** @var bool|null */
  protected $bottom;
  /** @var bool|null */
  protected $left;
  /** @var bool|null */
  protected $right;

  /**
   * Define optional properties.
   *
   * @return string[]
   *   Names of optional properties.
   */
  protected function optional(): array {
    return array_merge(parent::optional(), array(
      'all',
      'top',
      'bottom',
      'left',
      'right',
    ));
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
  public function setTop(bool $value = true): static {
    $this->top = $value;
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
  public function setBottom(bool $value = true): static {
    $this->bottom = $value;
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
  public function setLeft(bool $value = true): static {
    $this->left = $value;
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
  public function setRight(bool $value = true): static {
    $this->right = $value;
    return $this;
  }

  /**
   * Getter for all.
   *
   * @return \ChapterThree\AppleNewsAPI\Document\Styles\StrokeStyle|null
   */
  public function getAll(): ?StrokeStyle {
    return $this->all;
  }

  /**
   * Setter for all.
   *
   * @param \ChapterThree\AppleNewsAPI\Document\Styles\StrokeStyle $value
   *   All.
   *
   * @return $this
   */
  public function setAll(StrokeStyle $value): static {
    $this->all = $value;
    return $this;
  }

}
