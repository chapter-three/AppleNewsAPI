<?php

declare(strict_types=1);

/**
 * @file
 * An Apple News Document DataFormat.
 */

namespace ChapterThree\AppleNewsAPI\Document\Tables;

use ChapterThree\AppleNewsAPI\Document\Base;

/**
 * An Apple News Document DataFormat.
 *
 * Properties shared by all data format object types.
 *
 * @see https://developer.apple.com/documentation/applenewsformat/dataformat
 */
abstract class DataFormat extends Base {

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
