<?php

declare(strict_types=1);

/**
 * @file
 * An Apple News Document ImageDataFormat.
 */

namespace ChapterThree\AppleNewsAPI\Document\Tables;

/**
 * An Apple News Document ImageDataFormat.
 *
 * Specifies the minimum and maximum dimensions for images in a data table.
 *
 * @see https://developer.apple.com/documentation/applenewsformat/imagedataformat
 */
class ImageDataFormat extends DataFormat {

  /** @var string|int|float|null */
  protected $maximumHeight;
  /** @var string|int|float|null */
  protected $maximumWidth;
  /** @var string|int|float|null */
  protected $minimumHeight;
  /** @var string|int|float|null */
  protected $minimumWidth;

  /**
   * Implements __construct().
   */
  public function __construct() {
    parent::__construct('image');
  }

  /**
   * Define optional properties.
   *
   * @return string[]
   *   Names of optional properties.
   */
  protected function optional(): array {
    return array_merge(parent::optional(), array(
      'maximumHeight',
      'maximumWidth',
      'minimumHeight',
      'minimumWidth',
    ));
  }

  /**
   * Getter for maximumHeight.
   *
   * @return string|int|float|null
   */
  public function getMaximumHeight(): string|int|float|null {
    return $this->maximumHeight;
  }

  /**
   * Setter for maximumHeight.
   *
   * @param int|float|string $value
   *   MaximumHeight.
   *
   * @return $this
   */
  public function setMaximumHeight(string|int|float $value): static {
    $this->maximumHeight = $value;
    return $this;
  }

  /**
   * Getter for maximumWidth.
   *
   * @return string|int|float|null
   */
  public function getMaximumWidth(): string|int|float|null {
    return $this->maximumWidth;
  }

  /**
   * Setter for maximumWidth.
   *
   * @param int|float|string $value
   *   MaximumWidth.
   *
   * @return $this
   */
  public function setMaximumWidth(string|int|float $value): static {
    $this->maximumWidth = $value;
    return $this;
  }

  /**
   * Getter for minimumHeight.
   *
   * @return string|int|float|null
   */
  public function getMinimumHeight(): string|int|float|null {
    return $this->minimumHeight;
  }

  /**
   * Setter for minimumHeight.
   *
   * @param int|float|string $value
   *   MinimumHeight.
   *
   * @return $this
   */
  public function setMinimumHeight(string|int|float $value): static {
    $this->minimumHeight = $value;
    return $this;
  }

  /**
   * Getter for minimumWidth.
   *
   * @return string|int|float|null
   */
  public function getMinimumWidth(): string|int|float|null {
    return $this->minimumWidth;
  }

  /**
   * Setter for minimumWidth.
   *
   * @param int|float|string $value
   *   MinimumWidth.
   *
   * @return $this
   */
  public function setMinimumWidth(string|int|float $value): static {
    $this->minimumWidth = $value;
    return $this;
  }

}
