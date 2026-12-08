<?php

declare(strict_types=1);

/**
 * @file
 * An Apple News Document FloatDataFormat.
 */

namespace ChapterThree\AppleNewsAPI\Document\Tables;

/**
 * An Apple News Document FloatDataFormat.
 *
 * Specifies the number of digits after the decimal point for float data.
 *
 * @see https://developer.apple.com/documentation/applenewsformat/floatdataformat
 */
class FloatDataFormat extends DataFormat {

  /** @var int|null */
  protected $decimals;

  /**
   * Implements __construct().
   */
  public function __construct() {
    parent::__construct('float');
  }

  /**
   * Define optional properties.
   *
   * @return string[]
   *   Names of optional properties.
   */
  protected function optional(): array {
    return array_merge(parent::optional(), array(
      'decimals',
    ));
  }

  /**
   * Getter for decimals.
   *
   * @return int|null
   */
  public function getDecimals(): ?int {
    return $this->decimals;
  }

  /**
   * Setter for decimals.
   *
   * @param int $value
   *   Decimals.
   *
   * @return $this
   */
  public function setDecimals(int $value): static {
    $this->decimals = $value;
    return $this;
  }

}
