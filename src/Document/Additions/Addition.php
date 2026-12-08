<?php

declare(strict_types=1);

/**
 * @file
 * An Apple News Document Addition.
 */

namespace ChapterThree\AppleNewsAPI\Document\Additions;

use ChapterThree\AppleNewsAPI\Document\Base;

/**
 * An Apple News Document Addition.
 *
 * Properties that all addition types for text ranges share.
 *
 * @see https://developer.apple.com/documentation/applenewsformat/addition
 */
abstract class Addition extends Base {

  /** @var string|null */
  protected $type;
  /** @var int|null */
  protected $rangeStart;
  /** @var int|null */
  protected $rangeLength;

  /**
   * Implements __construct().
   *
   * @param string $type
   *   Type.
   */
  public function __construct(string $type) {
    $this->type = (string) $type;
  }

  /**
   * Define optional properties.
   *
   * @return string[]
   *   Names of optional properties.
   */
  protected function optional(): array {
    return array_merge(parent::optional(), array(
      'rangeStart',
      'rangeLength',
    ));
  }

  /**
   * Getter for type.
   *
   * @return string|null
   */
  public function getType(): ?string {
    return $this->type;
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
      $this->triggerError('If rangeStart is specified, rangeLength is required.');
      return NULL;
    }
    return parent::jsonSerialize();
  }

}
