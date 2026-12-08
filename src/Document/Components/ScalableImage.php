<?php

declare(strict_types=1);

/**
 * @file
 * An Apple News Document ScalableImage.
 */

namespace ChapterThree\AppleNewsAPI\Document\Components;

use ChapterThree\AppleNewsAPI\Document\CaptionDescriptor;
use ChapterThree\AppleNewsAPI\Document\Additions\ComponentAddition;

/**
 * An Apple News Document ScalableImage.
 */
abstract class ScalableImage extends Component {

  /** @var string|null */
  protected $URL;

  /** @var \ChapterThree\AppleNewsAPI\Document\CaptionDescriptor|string|null */
  protected $caption;
  /** @var string|null */
  protected $accessibilityCaption;
  /** @var bool|null */
  protected $explicitContent;
  /** @var \ChapterThree\AppleNewsAPI\Document\Additions\ComponentAddition[]|null */
  protected $additions;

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
      'accessibilityCaption',
      'explicitContent',
      'additions',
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
  public function setExplicitContent(bool $value = false): static {
    $this->explicitContent = $value;
    return $this;
  }

  /**
   * Getter for additions.
   *
   * @return \ChapterThree\AppleNewsAPI\Document\Additions\ComponentAddition[]|null
   */
  public function getAdditions(): ?array {
    return $this->additions;
  }

  /**
   * Setter for additions.
   *
   * @param \ChapterThree\AppleNewsAPI\Document\Additions\ComponentAddition[] $value
   *   Additions.
   *
   * @return $this
   */
  public function setAdditions(array $value): static {
    $this->additions = array();
    foreach ($value as $item) {
      $this->addAddition($item);
    }
    return $this;
  }

  /**
   * Adds an item to additions.
   *
   * @param \ChapterThree\AppleNewsAPI\Document\Additions\ComponentAddition $value
   *   Addition.
   *
   * @return $this
   */
  public function addAddition(ComponentAddition $value): static {
    $this->additions[] = $value;
    return $this;
  }

}
