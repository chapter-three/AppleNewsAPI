<?php

declare(strict_types=1);

/**
 * @file
 * An Apple News Document LinkButton.
 */

namespace ChapterThree\AppleNewsAPI\Document\Components;

use ChapterThree\AppleNewsAPI\Document\Styles\ComponentTextStyle;

/**
 * An Apple News Document LinkButton.
 *
 * The component for opening a link in a button.
 *
 * Requires Apple News Format 1.11 or later.
 *
 * @see https://developer.apple.com/documentation/applenewsformat/linkbutton
 */
class LinkButton extends Component {

  /** @var string|null */
  protected $URL;
  /** @var string|null */
  protected $accessibilityLabel;
  /** @var string|null */
  protected $text;
  /** @var \ChapterThree\AppleNewsAPI\Document\Styles\ComponentTextStyle|string|null */
  protected $textStyle;

  /**
   * Implements __construct().
   *
   * @param string $url
   *   Url.
   * @param string|int|null $identifier
   *   Identifier.
   */
  public function __construct(string $url, string|int|null $identifier = NULL) {
    parent::__construct('link_button', $identifier);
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
      'accessibilityLabel',
      'text',
      'textStyle',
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
   * Getter for accessibilityLabel.
   *
   * @return string|null
   */
  public function getAccessibilityLabel(): ?string {
    return $this->accessibilityLabel;
  }

  /**
   * Setter for accessibilityLabel.
   *
   * @param string $value
   *   AccessibilityLabel.
   *
   * @return $this
   */
  public function setAccessibilityLabel(string $value): static {
    $this->accessibilityLabel = $value;
    return $this;
  }

  /**
   * Getter for text.
   *
   * @return string|null
   */
  public function getText(): ?string {
    return $this->text;
  }

  /**
   * Setter for text.
   *
   * @param string $value
   *   Text.
   *
   * @return $this
   */
  public function setText(string $value): static {
    $this->text = $value;
    return $this;
  }

  /**
   * Getter for textStyle.
   *
   * @return \ChapterThree\AppleNewsAPI\Document\Styles\ComponentTextStyle|string|null
   */
  public function getTextStyle(): ComponentTextStyle|string|null {
    return $this->textStyle;
  }

  /**
   * Setter for textStyle.
   *
   * @param \ChapterThree\AppleNewsAPI\Document\Styles\ComponentTextStyle|string $value
   *   TextStyle.
   *
   * @return $this
   */
  public function setTextStyle(ComponentTextStyle|string|\Stringable $value): static {
    if (is_object($value) && !$value instanceof ComponentTextStyle) {
      $value = static::stringFromObject($value, __METHOD__);
    }
    $this->textStyle = $value;
    return $this;
  }

}
