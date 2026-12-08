<?php

declare(strict_types=1);

/**
 * @file
 * An Apple News Document GalleryItem.
 */

namespace ChapterThree\AppleNewsAPI\Document;

/**
 * An Apple News Document GalleryItem.
 */
class GalleryItem extends Base {

  /** @var string|null */
  protected $URL;

  /** @var \ChapterThree\AppleNewsAPI\Document\CaptionDescriptor|string|null */
  protected $caption;
  /** @var string|null */
  protected $accessibilityCaption;
  /** @var bool|null */
  protected $explicitContent;

  /**
   * Implements __construct().
   *
   * @param string $url
   *   URL (bundle:// format).
   */
  public function __construct(string $url) {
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
      'caption',
      'accessibilityCaption',
      'explicitContent',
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
   * @param string $url
   *   URL.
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
   * @return \ChapterThree\AppleNewsAPI\Document\CaptionDescriptor|string|null
   */
  public function getCaption(): CaptionDescriptor|string|null {
    return $this->caption;
  }

  /**
   * Setter for caption.
   *
   * @param string|CaptionDescriptor $value
   *   Caption.
   *
   * @return $this
   */
  public function setCaption(string|CaptionDescriptor|\Stringable $value): static {
    if (is_object($value) && !$value instanceof CaptionDescriptor) {
      $value = static::stringFromObject($value, __METHOD__);
    }
    $this->caption = $value;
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

}
