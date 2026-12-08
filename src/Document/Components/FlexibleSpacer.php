<?php

declare(strict_types=1);

/**
 * @file
 * An Apple News Document FlexibleSpacer.
 */

namespace ChapterThree\AppleNewsAPI\Document\Components;

/**
 * An Apple News Document FlexibleSpacer.
 *
 * The component for redistributing empty space inside a horizontal stack
 * collection.
 *
 * Requires Apple News Format 1.9 or later.
 *
 * @see https://developer.apple.com/documentation/applenewsformat/flexiblespacer
 */
class FlexibleSpacer extends Component {

  /**
   * Implements __construct().
   *
   * @param string|int|null $identifier
   *   Identifier.
   */
  public function __construct(string|int|null $identifier = NULL) {
    parent::__construct('spacer', $identifier);
  }

}
