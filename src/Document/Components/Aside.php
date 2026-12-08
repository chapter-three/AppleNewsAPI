<?php

declare(strict_types=1);

/**
 * @file
 * An Apple News Document Aside.
 */

namespace ChapterThree\AppleNewsAPI\Document\Components;

/**
 * An Apple News Document Aside.
 *
 * The component for setting apart content that is not directly related to
 * the article, such as promotional content.
 *
 * Requires Apple News Format 1.7 or later.
 *
 * @see https://developer.apple.com/documentation/applenewsformat/aside
 */
class Aside extends ComponentNested {

  /**
   * Implements __construct().
   *
   * @param string|int|null $identifier
   *   Identifier.
   */
  public function __construct(string|int|null $identifier = NULL) {
    parent::__construct('aside', $identifier);
  }

}
