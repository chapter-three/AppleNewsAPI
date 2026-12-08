<?php

declare(strict_types=1);

/**
 * @file
 * An Apple News Document FadingStickyHeader.
 */

namespace ChapterThree\AppleNewsAPI\Document\Animations\Scenes;

use ChapterThree\AppleNewsAPI\Document\Base;

/**
 * An Apple News Document FadingStickyHeader.
 *
 */
class FadingStickyHeader extends Scene {

  /** @var string|null */
  protected $fadeColor;

  /**
   * Implements __construct().
   */
  public function __construct() {
    parent::__construct('fading_sticky_header');
  }

  /**
   * Define optional properties.
   *
   * @return string[]
   *   Names of optional properties.
   */
  protected function optional(): array {
    return array_merge(parent::optional(), array(
      'fadeColor',
    ));
  }

  /**
   * Getter for fadeColor.
   *
   * @return string|null
   */
  public function getFadeColor(): ?string {
    return $this->fadeColor;
  }

  /**
   * Setter for fadeColor.
   *
   * @param string $value
   *   FadeColor.
   *
   * @return $this
   */
  public function setFadeColor(string $value): static {
    $this->fadeColor = $value;
    return $this;
  }

}
