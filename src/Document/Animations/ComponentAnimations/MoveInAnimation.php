<?php

declare(strict_types=1);

/**
 * @file
 * An Apple News Document MoveInAnimation.
 */

namespace ChapterThree\AppleNewsAPI\Document\Animations\ComponentAnimations;

/**
 * An Apple News Document MoveInAnimation.
 */
class MoveInAnimation extends ComponentAnimation {

  /** @var string|null */
  protected $preferredStartingPosition;

  /**
   * Implements __construct().
   */
  public function __construct() {
    parent::__construct('move_in');
  }

  /**
   * Define optional properties.
   *
   * @return string[]
   *   Names of optional properties.
   */
  protected function optional(): array {
    return array_merge(parent::optional(), array(
      'preferredStartingPosition',
    ));
  }

  /**
   * Getter for preferredStartingPosition.
   *
   * @return string|null
   */
  public function getPreferredStartingPosition(): ?string {
    return $this->preferredStartingPosition;
  }

  /**
   * Setter for preferredStartingPosition.
   *
   * @param string $value
   *   preferredStartingPosition.
   *
   * @return $this
   */
  public function setPreferredStartingPosition(string $value): static {
    if ($this->validatePreferredStartingPosition($value)) {
      $this->preferredStartingPosition = $value;
    }
    return $this;
  }

  /**
   * Implements JsonSerializable::jsonSerialize().
   */
  public function jsonSerialize(): mixed {
    $valid = !isset($this->preferredStartingPosition) ||
      $this->validatePreferredStartingPosition($this->preferredStartingPosition);
    if (!$valid) {
      return NULL;
    }
    return parent::jsonSerialize();
  }

  /**
   * Validates the preferredStartingPosition attribute.
   */
  protected function validatePreferredStartingPosition(mixed $value): bool {
    if (!in_array($value, array('left', 'right'))) {
      $this->triggerError('preferredStartingPosition not one of "left" or "right"');
      return FALSE;
    }
    return TRUE;
  }

}
