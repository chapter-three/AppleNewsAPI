<?php

declare(strict_types=1);

/**
 * @file
 * An Apple News Document Audio.
 */

namespace ChapterThree\AppleNewsAPI\Document\Components;

/**
 * An Apple News Document Audio.
 */
abstract class Audio extends Component {

  /** @var string|null */
  protected $URL;

  /** @var string|null */
  protected $caption;
  /** @var string|null */
  protected $imageURL;
  /** @var string|null */
  protected $accessibilityCaption;
  /** @var bool|null */
  protected $explicitContent;

  /**
   * Implements __construct().
   *
   * @param string $role
   *   Role.
   * @param string $url
   *   Text.
   * @param string|int|null $identifier
   *   Identifier.
   */
  public function __construct(string $role, string $url, string|int|null $identifier = NULL) {
    parent::__construct($role, $identifier);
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
      'imageURL',
      'accessibilityCaption',
      'explicitContent',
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
   * @param string $url
   *   Url.
   *
   * @return $this
   */
  public function setUrl(string $url): static {
    $this->URL = $url;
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
   * Getter for imageURL.
   *
   * @return string|null
   */
  public function getImageURL(): ?string {
    return $this->imageURL;
  }

  /**
   * Setter for imageURL.
   *
   * @param string $value
   *   ImageURL.
   *
   * @return $this
   */
  public function setImageURL(string $value): static {
    $this->imageURL = (string) $value;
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
  public function setExplicitContent(bool $value = false): static {
    $this->explicitContent = $value;
    return $this;
  }

}
