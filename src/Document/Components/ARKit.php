<?php

declare(strict_types=1);

/**
 * @file
 * An Apple News Document ARKit.
 */

namespace ChapterThree\AppleNewsAPI\Document\Components;

/**
 * An Apple News Document ARKit.
 *
 * The component for adding an augmented reality (AR) experience to your
 * article.
 *
 * Requires Apple News Format 1.8 or later.
 *
 * @see https://developer.apple.com/documentation/applenewsformat/arkit
 */
class ARKit extends Component {

  /** @var string|null */
  protected $caption;
  /** @var string|null */
  protected $URL;
  /** @var string|null */
  protected $accessibilityCaption;
  /** @var bool|null */
  protected $explicitContent;

  /**
   * Implements __construct().
   *
   * @param string $caption
   *   Caption.
   * @param string $url
   *   Url.
   * @param string|int|null $identifier
   *   Identifier.
   */
  public function __construct(string $caption, string $url, string|int|null $identifier = NULL) {
    parent::__construct('arkit', $identifier);
    $this->setCaption($caption);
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
      'accessibilityCaption',
      'explicitContent',
    ));
  }

  /**
   * Getter for caption.
   *
   * @return string|null
   */
  public function getCaption(): ?string {
    return $this->caption;
  }

  /**
   * Setter for caption.
   *
   * @param string $value
   *   Caption.
   *
   * @return $this
   */
  public function setCaption(string $value): static {
    $this->caption = $value;
    return $this;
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
   * Getter for accessibilityCaption.
   *
   * @return string|null
   */
  public function getAccessibilityCaption(): ?string {
    return $this->accessibilityCaption;
  }

  /**
   * Setter for accessibilityCaption.
   *
   * @param string $value
   *   AccessibilityCaption.
   *
   * @return $this
   */
  public function setAccessibilityCaption(string $value): static {
    $this->accessibilityCaption = $value;
    return $this;
  }

  /**
   * Getter for explicitContent.
   *
   * @return bool|null
   */
  public function getExplicitContent(): ?bool {
    return $this->explicitContent;
  }

  /**
   * Setter for explicitContent.
   *
   * @param bool $value
   *   ExplicitContent.
   *
   * @return $this
   */
  public function setExplicitContent(bool $value): static {
    $this->explicitContent = (bool) $value;
    return $this;
  }

}
