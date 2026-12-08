<?php

declare(strict_types=1);

/**
 * @file
 * An Apple News Document FormattedText.
 */

namespace ChapterThree\AppleNewsAPI\Document;

use ChapterThree\AppleNewsAPI\Document\Additions\Addition;
use ChapterThree\AppleNewsAPI\Document\Styles\ComponentTextStyle;
use ChapterThree\AppleNewsAPI\Document\Styles\InlineTextStyle;

/**
 * An Apple News Document FormattedText.
 *
 * The object for specifying formatted text content and styling for captions
 * in table cells.
 *
 * Requires Apple News Format 1.7 or later.
 *
 * @see https://developer.apple.com/documentation/applenewsformat/formattedtext
 */
class FormattedText extends Base {

  /** @var string|null */
  protected $type;
  /** @var \ChapterThree\AppleNewsAPI\Document\Additions\Addition[]|null */
  protected $additions;
  /** @var string|null */
  protected $format;
  /** @var \ChapterThree\AppleNewsAPI\Document\Styles\InlineTextStyle[]|null */
  protected $inlineTextStyles;
  /** @var string|null */
  protected $text;
  /** @var \ChapterThree\AppleNewsAPI\Document\Styles\ComponentTextStyle|string|null */
  protected $textStyle;

  /**
   * Implements __construct().
   *
   * @param string $text
   *   Text.
   */
  public function __construct(string $text) {
    $this->type = 'formatted_text';
    $this->setText($text);
  }

  /**
   * Define optional properties.
   *
   * @return string[]
   *   Names of optional properties.
   */
  protected function optional(): array {
    return array_merge(parent::optional(), array(
      'additions',
      'format',
      'inlineTextStyles',
      'textStyle',
    ));
  }

  /**
   * Getter for type.
   *
   * @return string|null
   */
  public function getType(): ?string {
    return $this->type;
  }

  /**
   * Getter for additions.
   *
   * @return \ChapterThree\AppleNewsAPI\Document\Additions\Addition[]|null
   */
  public function getAdditions(): ?array {
    return $this->additions;
  }

  /**
   * Setter for additions.
   *
   * @param \ChapterThree\AppleNewsAPI\Document\Additions\Addition[] $value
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
   * @param \ChapterThree\AppleNewsAPI\Document\Additions\Addition $value
   *   Addition.
   *
   * @return $this
   */
  public function addAddition(Addition $value): static {
    $this->additions[] = $value;
    return $this;
  }

  /**
   * Getter for format.
   *
   * @return string|null
   */
  public function getFormat(): ?string {
    return $this->format;
  }

  /**
   * Setter for format.
   *
   * @param string $value
   *   Format.
   *
   * @return $this
   */
  public function setFormat(string $value): static {
    if (!in_array($value, array('html', 'none'), TRUE)) {
      $this->triggerError('format is not valid');
    }
    else {
      $this->format = $value;
    }
    return $this;
  }

  /**
   * Getter for inlineTextStyles.
   *
   * @return \ChapterThree\AppleNewsAPI\Document\Styles\InlineTextStyle[]|null
   */
  public function getInlineTextStyles(): ?array {
    return $this->inlineTextStyles;
  }

  /**
   * Setter for inlineTextStyles.
   *
   * @param \ChapterThree\AppleNewsAPI\Document\Styles\InlineTextStyle[] $value
   *   InlineTextStyles.
   *
   * @return $this
   */
  public function setInlineTextStyles(array $value): static {
    $this->inlineTextStyles = array();
    foreach ($value as $item) {
      $this->addInlineTextStyle($item);
    }
    return $this;
  }

  /**
   * Adds an item to inlineTextStyles.
   *
   * @param \ChapterThree\AppleNewsAPI\Document\Styles\InlineTextStyle $value
   *   InlineTextStyle.
   *
   * @return $this
   */
  public function addInlineTextStyle(InlineTextStyle $value): static {
    $this->inlineTextStyles[] = $value;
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
