<?php

declare(strict_types=1);

/**
 * @file
 * An Apple News Document Anchor.
 */

namespace ChapterThree\AppleNewsAPI\Document;

/**
 * An Apple News Document Anchor.
 */
class Anchor extends Base {

  /** @var string|null */
  protected $targetAnchorPosition;
  /** @var string|null */
  protected $originAnchorPosition;
  /** @var string|null */
  protected $targetComponentIdentifier;
  /** @var string|null */
  protected $target;
  /** @var int|null */
  protected $rangeStart;
  /** @var int|null */
  protected $rangeLength;

  /**
   * Implements __construct().
   *
   * @param string $target_anchor_position
   *   TargetAnchorPosition.
   */
  public function __construct(string $target_anchor_position) {
    $this->setTargetAnchorPosition($target_anchor_position);
  }

  /**
   * Define optional properties.
   *
   * @return string[]
   *   Names of optional properties.
   */
  protected function optional(): array {
    return array_merge(parent::optional(), array(
      'originAnchorPosition',
      'targetComponentIdentifier',
      'rangeStart',
      'rangeLength',
      'target'
    ));
  }

  /**
   * Getter for targetAnchorPosition.
   *
   * @return string|null
   */
  public function getTargetAnchorPosition(): ?string {
    return $this->targetAnchorPosition;
  }

  /**
   * Setter for targetAnchorPosition.
   *
   * @param string $value
   *   TargetAnchorPosition.
   *
   * @return $this
   */
  public function setTargetAnchorPosition(string $value): static {
    if ($this->validateTargetAnchorPosition($value)) {
      $this->targetAnchorPosition = (string) $value;
    }
    return $this;
  }

  /**
   * Getter for originAnchorPosition.
   *
   * @return string|null
   */
  public function getOriginAnchorPosition(): ?string {
    return $this->originAnchorPosition;
  }

  /**
   * Setter for originAnchorPosition.
   *
   * @param string $value
   *   OriginAnchorPosition.
   *
   * @return $this
   */
  public function setOriginAnchorPosition(string $value): static {
    $this->originAnchorPosition = (string) $value;
    return $this;
  }

  /**
   * Getter for targetComponentIdentifier.
   *
   * @return string|null
   */
  public function getTargetComponentIdentifier(): string|int|null {
    return $this->targetComponentIdentifier;
  }

  /**
   * Setter for targetComponentIdentifier.
   *
   * @param string|int $value
   *   TargetComponentIdentifier.
   *
   * @return $this
   */
  public function setTargetComponentIdentifier(string|int $value): static {
    $this->targetComponentIdentifier = (string) $value;
    return $this;
  }

  /**
   * Setter for target.
   *
   * @param string $value
   *   A target ID.
   *
   * @return $this
   */
  public function setTarget(string $value): static {
    $this->target = (string) $value;
    return $this;
  }

  /**
   * Getter for the target.
   *
   * @return string|null
   *   The Target identifier.
   */
  public function getTarget(): ?string {
    return $this->target;
  }

  /**
   * Getter for rangeStart.
   *
   * @return int|null
   */
  public function getRangeStart(): ?int {
    return $this->rangeStart;
  }

  /**
   * Setter for rangeStart.
   *
   * @param int $value
   *   RangeStart.
   *
   * @return $this
   */
  public function setRangeStart(int $value): static {
    $this->rangeStart = $value;
    return $this;
  }

  /**
   * Getter for rangeLength.
   *
   * @return int|null
   */
  public function getRangeLength(): ?int {
    return $this->rangeLength;
  }

  /**
   * Setter for rangeLength.
   *
   * @param int $value
   *   RangeLength.
   *
   * @return $this
   */
  public function setRangeLength(int $value): static {
    $this->rangeLength = $value;
    return $this;
  }

  /**
   * Implements JsonSerializable::jsonSerialize().
   */
  public function jsonSerialize(): mixed {
    if (isset($this->rangeStart) && !isset($this->rangeLength)) {
      $msg = "If rangeStart is specified, rangeLength is required.";
      $this->triggerError($msg);
      return NULL;
    }
    $valid = (!isset($this->targetAnchorPosition) ||
        $this->validateTargetAnchorPosition($this->targetAnchorPosition));
    if (!$valid) {
      return NULL;
    }
    return parent::jsonSerialize();
  }

  /**
   * Validates the targetAnchorPosition attribute.
   */
  protected function validateTargetAnchorPosition(mixed $value): bool {
    if (!in_array($value, array(
        'top',
        'center',
        'bottom',
      ))
    ) {
      $this->triggerError('targetAnchorPosition is not valid');
      return FALSE;
    }
    return TRUE;
  }

}
