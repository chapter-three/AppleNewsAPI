<?php

declare(strict_types=1);

/**
 * @file
 * An Apple News Document ArticleThumbnail.
 */

namespace ChapterThree\AppleNewsAPI\Document\Components;

use ChapterThree\AppleNewsAPI\Document\Additions\ComponentAddition;
use ChapterThree\AppleNewsAPI\Document\CaptionDescriptor;

/**
 * An Apple News Document ArticleThumbnail.
 *
 * The component for displaying a thumbnail image with an article link.
 *
 * Requires Apple News Format 1.9 or later.
 *
 * @see https://developer.apple.com/documentation/applenewsformat/articlethumbnail
 */
class ArticleThumbnail extends Component {

  /** @var string|null */
  protected $accessibilityCaption;
  /** @var \ChapterThree\AppleNewsAPI\Document\Additions\ComponentAddition[]|null */
  protected $additions;
  /** @var string|null */
  protected $articleIdentifier;
  /** @var \ChapterThree\AppleNewsAPI\Document\CaptionDescriptor|string|null */
  protected $caption;
  /** @var bool|null */
  protected $explicitContent;

  /**
   * Implements __construct().
   *
   * @param string|int|null $identifier
   *   Identifier.
   */
  public function __construct(string|int|null $identifier = NULL) {
    parent::__construct('article_thumbnail', $identifier);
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
      'additions',
      'articleIdentifier',
      'caption',
      'explicitContent',
    ));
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

  /**
   * Getter for articleIdentifier.
   *
   * @return string|null
   */
  public function getArticleIdentifier(): ?string {
    return $this->articleIdentifier;
  }

  /**
   * Setter for articleIdentifier.
   *
   * @param string $value
   *   ArticleIdentifier.
   *
   * @return $this
   */
  public function setArticleIdentifier(string $value): static {
    $this->articleIdentifier = $value;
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
   * @param \ChapterThree\AppleNewsAPI\Document\CaptionDescriptor|string $value
   *   Caption.
   *
   * @return $this
   */
  public function setCaption(CaptionDescriptor|string|\Stringable $value): static {
    if (is_object($value) && !$value instanceof CaptionDescriptor) {
      $value = static::stringFromObject($value, __METHOD__);
    }
    $this->caption = $value;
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
