<?php

declare(strict_types=1);

/**
 * @file
 * An Apple News Document Parallax.
 */

namespace ChapterThree\AppleNewsAPI\Document\Behaviors;

/**
 * An Apple News Document Parallax.
 *
 */
class Parallax extends Behavior {

  /** @var int|float|null */
  protected $factor;

  /**
   * Implements __construct().
   */
  public function __construct() {
    parent::__construct('parallax');
  }

  /**
   * {@inheritdoc}
   *
   * @return string[]
   *   Names of optional properties.
   */
  protected function optional(): array {
    return array_merge(parent::optional(), array(
      'factor',
    ));
  }

  /**
   * Getter for factor.
   *
   * @return int|float|null
   */
  public function getFactor(): int|float|null {
    return $this->factor;
  }

  /**
   * Setter for factor.
   *
   * @param float $value
   *   Factor.
   *
   * @return $this
   */
  public function setFactor(float $value): static {
    $this->factor = $value;
    return $this;
  }

}
