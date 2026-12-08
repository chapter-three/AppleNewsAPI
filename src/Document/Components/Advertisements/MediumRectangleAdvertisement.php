<?php

declare(strict_types=1);

/**
 * @file
 * An Apple News Document MediumRectangleAdvertisement.
 */

namespace ChapterThree\AppleNewsAPI\Document\Components\Advertisements;

use ChapterThree\AppleNewsAPI\Document\Components\Component;

/**
 * An Apple News Document MediumRectangleAdvertisement.
 *
 * @deprecated Deprecated by Apple: Apple News no longer supports manual ads.
 */
class MediumRectangleAdvertisement extends Component {

  /**
   * Implements __construct().
   *
   * @param string|int|null $identifier
   *   Identifier.
   */
  public function __construct(string|int|null $identifier = NULL) {
    parent::__construct('medium_rectangle_advertisement', $identifier);
  }

}
