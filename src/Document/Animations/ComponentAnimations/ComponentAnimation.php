<?php

declare(strict_types=1);

/**
 * @file
 * An Apple News Document ComponentAnimation.
 */

namespace ChapterThree\AppleNewsAPI\Document\Animations\ComponentAnimations;

use ChapterThree\AppleNewsAPI\Document\Base;

/**
 * An Apple News Document ComponentAnimation.
 *
 */
abstract class ComponentAnimation extends Base {

  /** @var string|null */
  protected $type;

  /** @var bool|null */
  protected $userControllable;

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
   * Define optional properties.
   *
   * @return string[]
   *   Names of optional properties.
   */
  protected function optional(): array {
    return array_merge(parent::optional(), array(
      'userControllable',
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
