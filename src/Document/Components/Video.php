<?php

declare(strict_types=1);

/**
 * @file
 * An Apple News Document Video.
 */

namespace ChapterThree\AppleNewsAPI\Document\Components;

/**
 * An Apple News Document Video.
 */
class Video extends Component {

  /** @var string|null */
  protected $URL;

  /** @var string|null */
  protected $stillURL;
  /** @var int|float|null */
  protected $aspectRatio;
  /** @var string|null */
  protected $caption;
  /** @var string|null */
  protected $accessibilityCaption;
  /** @var bool|null */
  protected $explicitContent;
  /** @var bool|null */
  protected $allowsPrerollAds;

  /**
   * Implements __construct().
   *
   * @param string $url
   *   Role.
   * @param string|int|null $identifier
   *   Identifier.
   */
  public function __construct(string $url, string|int|null $identifier = NULL) {
    parent::__construct('video', $identifier);
    $this->setUrl($url);
  }

  /**
   * {@inheritdoc}
   *
   * @return string[]
   *   Names of optional properties.
   */
  protected function optional(): array {
    return array_merge(parent::optional(), array(
      'caption',
      'stillURL',
      'aspectRatio',
      'accessibilityCaption',
      'explicitContent',
      'allowsPrerollAds',
    ));
  }

  /**
   * Getter for url.
   *
   * @return string|null
   */
  public function getUrl(): ?string {
    return $this->URL;
  }

  /**
   * Setter for url.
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
   * Getter for stillURL.
   *
   * @return string|null
   */
  public function getStillURL(): ?string {
    return $this->stillURL;
  }

  /**
   * Setter for stillURL.
   *
   * @param string $value
   *   StillURL.
   *
   * @return $this
   */
  public function setStillURL(string $value): static {
    $this->stillURL = $value;
    return $this;
  }

  /**
   * Getter for aspectRatio.
   *
   * @return int|float|null
   */
  public function getAspectRatio(): int|float|null {
    return $this->aspectRatio;
  }

  /**
   * Setter for aspectRatio.
   *
   * @param int|float $value
   *   AspectRatio.
   *
   * @return $this
   */
  public function setAspectRatio(int|float $value): static {
    $this->aspectRatio = $value;
    return $this;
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
    $this->caption = (string) $value;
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
    $this->accessibilityCaption = (string) $value;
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
    $this->explicitContent = $value;
    return $this;
  }

  /**
   * Getter for allowsPrerollAds.
   *
   * @return bool|null
   */
  public function getAllowsPrerollAds(): ?bool {
    return $this->allowsPrerollAds;
  }

  /**
   * Setter for allowsPrerollAds.
   *
   * @param bool $value
   *   AllowsPrerollAds.
   *
   * @return $this
   */
  public function setAllowsPrerollAds(bool $value): static {
    $this->allowsPrerollAds = (bool) $value;
    return $this;
  }

}
