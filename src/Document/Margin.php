<?php

declare(strict_types=1);

/**
 * @file
 * An Apple News Document Margin.
 */

namespace ChapterThree\AppleNewsAPI\Document;

/**
 * An Apple News Document Margin.
 */
class Margin extends Base {

  /** @var string|int|float|null */
  protected $top;
  /** @var string|int|float|null */
  protected $bottom;

  /**
   * Implements __construct().
   *
   * @param string|int|float|null $top
   *   Top margin.
   * @param string|int|float|null $bottom
   *   Bottom margin.
   */
  public function __construct(string|int|float|null $top = NULL, string|int|float|null $bottom = NULL) {
    if ($top !== NULL) {
      $this->setTop($top);
    }
    if ($bottom !== NULL) {
      $this->setBottom($bottom);
    }
  }

  /**
   * Define optional properties.
   *
   * @return string[]
   *   Names of optional properties.
   */
  protected function optional(): array {
    return array_merge(parent::optional(), array(
      'top',
      'bottom',
    ));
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
   * @param int|float|string $top
   *   Top.
   *
   * @return $this
   */
  public function setTop(int|float|string $top): static {
    if (!$this->isSupportedUnit($top)) {
      $this->triggerError("Value \"{$top}\" does not use a supported unit.");
    }
    else {
      $this->top = $top;
    }
    return $this;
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
   * @param int|float|string $bottom
   *   Bottom.
   *
   * @return $this
   */
  public function setBottom(int|float|string $bottom): static {
    if (!$this->isSupportedUnit($bottom)) {
      $this->triggerError("Value \"{$bottom}\" does not use a supported unit.");
    }
    else {
      $this->bottom = $bottom;
    }
    return $this;
  }

}
