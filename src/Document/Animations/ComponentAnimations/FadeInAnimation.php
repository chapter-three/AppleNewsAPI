<?php

declare(strict_types=1);

/**
 * @file
 * An Apple News Document FadeInAnimation.
 */

namespace ChapterThree\AppleNewsAPI\Document\Animations\ComponentAnimations;

/**
 * An Apple News Document FadeInAnimation.
 */
class FadeInAnimation extends ComponentAnimation {

  /** @var int|float|null */
  protected $initialAlpha;

  /** @var bool|null */
  protected $userControllable;

  /**
   * Implements __construct().
   */
  public function __construct() {
    parent::__construct('fade_in');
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
      'userControllable',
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
   * Getter for userControllable.
   *
   * @return bool|null
   */
  public function getUserControllable(): ?bool {
    return $this->userControllable;
  }

  /**
   * Setter for userControllable.
   *
   * @param boolean $value
   *   userControllable.
   *
   * @return $this
   */
  public function setUserControllable(bool $value): static {
    $this->userControllable = $value;
    return $this;
  }

  /**
   * Implements JsonSerializable::jsonSerialize().
   */
  public function jsonSerialize(): mixed {
    $valid = !isset($this->initialAlpha) ||
      $this->validateInitialAlpha($this->initialAlpha);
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

}
