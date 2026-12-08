<?php

declare(strict_types=1);

/**
 * @file
 * An Apple News Document ColorScheme.
 */

namespace ChapterThree\AppleNewsAPI\Document;

/**
 * An Apple News Document ColorScheme.
 *
 * The object that contains information about the color scheme of the
 * document, including Dark Mode behavior.
 *
 * Requires Apple News Format 1.14.1 or later.
 *
 * @see https://developer.apple.com/documentation/applenewsformat/articledocument/colorscheme
 */
class ColorScheme extends Base {

  /** @var bool|null */
  protected $automaticDarkModeEnabled;

  /**
   * Define optional properties.
   *
   * @return string[]
   *   Names of optional properties.
   */
  protected function optional(): array {
    return array_merge(parent::optional(), array(
      'automaticDarkModeEnabled',
    ));
  }

  /**
   * Getter for automaticDarkModeEnabled.
   *
   * @return bool|null
   */
  public function getAutomaticDarkModeEnabled(): ?bool {
    return $this->automaticDarkModeEnabled;
  }

  /**
   * Setter for automaticDarkModeEnabled.
   *
   * @param bool $value
   *   AutomaticDarkModeEnabled.
   *
   * @return $this
   */
  public function setAutomaticDarkModeEnabled(bool $value): static {
    $this->automaticDarkModeEnabled = (bool) $value;
    return $this;
  }

}
