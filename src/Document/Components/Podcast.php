<?php

declare(strict_types=1);

/**
 * @file
 * An Apple News Document Podcast.
 */

namespace ChapterThree\AppleNewsAPI\Document\Components;

/**
 * An Apple News Document Podcast.
 *
 * The component for adding a Podcast show or episode.
 *
 * Requires Apple News Format 1.14 or later.
 *
 * @see https://developer.apple.com/documentation/applenewsformat/podcast
 */
class Podcast extends Component {

  /** @var string|null */
  protected $URL;
  /** @var string|null */
  protected $orientation;
  /** @var string|null */
  protected $theme;

  /**
   * Implements __construct().
   *
   * @param string $url
   *   Url.
   * @param string|int|null $identifier
   *   Identifier.
   */
  public function __construct(string $url, string|int|null $identifier = NULL) {
    parent::__construct('podcast', $identifier);
    $this->setUrl($url);
  }

  /**
   * Define optional properties.
   *
   * @return string[]
   *   Names of optional properties.
   */
  protected function optional(): array {
    return array_merge(parent::optional(), array(
      'orientation',
      'theme',
    ));
  }

  /**
   * Getter for URL.
   *
   * @return string|null
   */
  public function getUrl(): ?string {
    return $this->URL;
  }

  /**
   * Setter for URL.
   *
   * @param string $value
   *   Url.
   *
   * @return $this
   */
  public function setUrl(string $value): static {
    $this->URL = $value;
    return $this;
  }

  /**
   * Getter for orientation.
   *
   * @return string|null
   */
  public function getOrientation(): ?string {
    return $this->orientation;
  }

  /**
   * Setter for orientation.
   *
   * @param string $value
   *   Orientation.
   *
   * @return $this
   */
  public function setOrientation(string $value): static {
    if (!in_array($value, array('horizontal', 'automatic'), TRUE)) {
      $this->triggerError('orientation is not valid');
    }
    else {
      $this->orientation = $value;
    }
    return $this;
  }

  /**
   * Getter for theme.
   *
   * @return string|null
   */
  public function getTheme(): ?string {
    return $this->theme;
  }

  /**
   * Setter for theme.
   *
   * @param string $value
   *   Theme.
   *
   * @return $this
   */
  public function setTheme(string $value): static {
    if (!in_array($value, array('light', 'dark', 'automatic'), TRUE)) {
      $this->triggerError('theme is not valid');
    }
    else {
      $this->theme = $value;
    }
    return $this;
  }

}
