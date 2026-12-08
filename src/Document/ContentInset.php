<?php

declare(strict_types=1);

/**
 * @file
 * An Apple News Document ContentInset.
 */

namespace ChapterThree\AppleNewsAPI\Document;

/**
 * An Apple News Document ContentInset.
 */
class ContentInset extends Base {

  /** @var mixed */
  protected $top;
  /** @var mixed */
  protected $right;
  /** @var mixed */
  protected $bottom;
  /** @var mixed */
  protected $left;

  /**
   * Define optional properties.
   *
   * @return string[]
   *   Names of optional properties.
   */
  protected function optional(): array {
    return array_merge(parent::optional(), array(
      'top',
      'right',
      'bottom',
      'left',
    ));
  }

  /**
   * Getter for top.
   *
   * @return mixed
   */
  public function getTop(): mixed {
    return $this->top;
  }

  /**
   * Setter for top.
   *
   * @param bool $top
   *   Top.
   *
   * @return $this
   */
  public function setTop(bool $top): static {
    $this->top = $top;
    return $this;
  }

  /**
   * Getter for right.
   *
   * @return mixed
   */
  public function getRight(): mixed {
    return $this->right;
  }

  /**
   * Setter for right.
   *
   * @param bool $right
   *   Right.
   *
   * @return $this
   */
  public function setRight(bool $right): static {
    $this->right = $right;
    return $this;
  }

  /**
   * Getter for bottom.
   *
   * @return mixed
   */
  public function getBottom(): mixed {
    return $this->bottom;
  }

  /**
   * Setter for bottom.
   *
   * @param bool $bottom
   *   Bottom.
   *
   * @return $this
   */
  public function setBottom(bool $bottom): static {
    $this->bottom = $bottom;
    return $this;
  }

  /**
   * Getter for left.
   *
   * @return mixed
   */
  public function getLeft(): mixed {
    return $this->left;
  }

  /**
   * Setter for left.
   *
   * @param bool $left
   *   Left.
   *
   * @return $this
   */
  public function setLeft(bool $left): static {
    $this->left = $left;
    return $this;
  }

}
