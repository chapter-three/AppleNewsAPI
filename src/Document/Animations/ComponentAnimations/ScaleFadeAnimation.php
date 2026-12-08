<?php

declare(strict_types=1);

/**
 * @file
 * An Apple News Document ScaleFadeAnimation.
 */

namespace ChapterThree\AppleNewsAPI\Document\Animations\ComponentAnimations;

/**
 * An Apple News Document ScaleFadeAnimation.
 */
class ScaleFadeAnimation extends ComponentAnimation {

  /** @var int|float|null */
  protected $initialAlpha;
  /** @var int|float|null */
  protected $initialScale;

  /**
   * Implements __construct().
   */
  public function __construct() {
    parent::__construct('scale_fade');
  }

  /**
   * Define optional properties.
   *
   * @return string[]
   *   Names of optional properties.
   */
  protected function optional(): array {
    return array_merge(parent::optional(), array(
      'initialAlpha',
      'initialScale',
    ));
  }

  /**
   * Getter for initialAlpha.
   *
   * @return int|float|null
   */
  public function getInitialAlpha(): int|float|null {
    return $this->initialAlpha;
  }

  /**
   * Setter for initialAlpha.
   *
   * @param float|int $value
   *   initialAlpha.
   *
   * @return $this
   */
  public function setInitialAlpha(int|float $value): static {
    if ($this->validateInitialAlpha($value)) {
      $this->initialAlpha = $value;
    }
    return $this;
  }

  /**
   * Getter for initialScale.
   *
   * @return int|float|null
   */
  public function getInitialScale(): int|float|null {
    return $this->initialScale;
  }

  /**
   * Setter for initialScale.
   *
   * @param float $value
   *   initialScale.
   *
   * @return $this
   */
  public function setInitialScale(float $value): static {
    if ($this->validateInitialScale($value)) {
      $this->initialScale = $value;
    }
    return $this;
  }

  /**
   * Implements JsonSerializable::jsonSerialize().
   */
  public function jsonSerialize(): mixed {
    $valid =
      (!isset($this->initialAlpha) ||
        $this->validateInitialAlpha($this->initialAlpha)) &&
      (!isset($this->initialScale) ||
        $this->validateInitialScale($this->initialScale));
    if (!$valid) {
      return NULL;
    }
    return parent::jsonSerialize();
  }

  /**
   * Validates the initialAlpha attribute.
   */
  protected function validateInitialAlpha(mixed $value): bool {
    if (!$this->isUnitInterval($value)) {
      $this->triggerError('initialAlpha is not a Unit Interval');
      return FALSE;
    }
    return TRUE;
  }

  /**
   * Validates the initialScale attribute.
   */
  protected function validateInitialScale(mixed $value): bool {
    if (!$this->isUnitInterval($value)) {
      $this->triggerError('initialScale is not a Unit Interval');
      return FALSE;
    }
    return TRUE;
  }

}
