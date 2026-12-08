<?php

declare(strict_types=1);

/**
 * @file
 * An Apple News Document Behavior.
 */

namespace ChapterThree\AppleNewsAPI\Document\Behaviors;

use ChapterThree\AppleNewsAPI\Document\Base;

/**
 * An Apple News Document Behavior.
 *
 */
abstract class Behavior extends Base {

  /** @var string|null */
  protected $type;

  /**
   * Implements __construct().
   *
   * @param string $type
   *   Type.
   */
  public function __construct(string $type) {
    $this->setType($type);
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
   * Setter for type.
   *
   * Concrete classes are expected to set this explicitly.
   *
   * @param string $value
   *   Type.
   *
   * @return $this
   */
  protected function setType($value): static {
    $this->type = $value;
    return $this;
  }

}
