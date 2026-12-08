<?php

declare(strict_types=1);

/**
 * @file
 * An Apple News Document ComponentAddition.
 */

namespace ChapterThree\AppleNewsAPI\Document\Additions;

use ChapterThree\AppleNewsAPI\Document\Base;

/**
 * An Apple News Document ComponentAddition.
 *
 * Properties that all types of component additions share.
 *
 * @see https://developer.apple.com/documentation/applenewsformat/componentaddition
 */
abstract class ComponentAddition extends Base {

  /** @var string|null */
  protected $type;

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
   * Getter for type.
   *
   * @return string|null
   */
  public function getType(): ?string {
    return $this->type;
  }

}
