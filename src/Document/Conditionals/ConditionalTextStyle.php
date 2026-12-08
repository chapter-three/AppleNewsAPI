<?php

declare(strict_types=1);

/**
 * @file
 * An Apple News Document ConditionalTextStyle.
 */

namespace ChapterThree\AppleNewsAPI\Document\Conditionals;

use ChapterThree\AppleNewsAPI\Document\Styles\ListItemStyle;
use ChapterThree\AppleNewsAPI\Document\Styles\ShadowStyle;
use ChapterThree\AppleNewsAPI\Document\Styles\TextStrokeStyle;

/**
 * An Apple News Document ConditionalTextStyle.
 *
 * The object for defining conditional properties for a text style, and when
 * the conditional properties are in effect.
 *
 * Requires Apple News Format 1.9 or later.
 *
 * @see https://developer.apple.com/documentation/applenewsformat/conditionaltextstyle
 */
class ConditionalTextStyle extends Conditional {

  /** @var string|null */
  protected $backgroundColor;
  /** @var string|null */
  protected $fontFamily;
  /** @var string|null */
  protected $fontName;
  /** @var int|null */
  protected $fontSize;
  /** @var string|null */
  protected $fontStyle;
  /** @var int|string|null */
  protected $fontWeight;
  /** @var string|null */
  protected $fontWidth;
  /** @var \ChapterThree\AppleNewsAPI\Document\Styles\ListItemStyle|string|null */
  protected $orderedListItems;
  /** @var \ChapterThree\AppleNewsAPI\Document\Styles\TextStrokeStyle|bool|null */
  protected $strikethrough;
  /** @var \ChapterThree\AppleNewsAPI\Document\Styles\TextStrokeStyle|string|null */
  protected $stroke;
  /** @var string|null */
  protected $textColor;
  /** @var \ChapterThree\AppleNewsAPI\Document\Styles\ShadowStyle|string|null */
  protected $textShadow;
  /** @var string|null */
  protected $textTransform;
  /** @var int|float|null */
  protected $tracking;
  /** @var \ChapterThree\AppleNewsAPI\Document\Styles\TextStrokeStyle|bool|null */
  protected $underline;
  /** @var \ChapterThree\AppleNewsAPI\Document\Styles\ListItemStyle|string|null */
  protected $unorderedListItems;
  /** @var string|null */
  protected $verticalAlignment;

  /**
   * Implements __construct().
   *
   * @param \ChapterThree\AppleNewsAPI\Document\Conditionals\Condition|\ChapterThree\AppleNewsAPI\Document\Conditionals\Condition[] $conditions
   *   Conditions.
   */
  public function __construct(Condition|array $conditions) {
    parent::__construct($conditions);
  }

  /**
   * Define optional properties.
   *
   * @return string[]
   *   Names of optional properties.
   */
  protected function optional(): array {
    return array_merge(parent::optional(), array(
      'backgroundColor',
      'fontFamily',
      'fontName',
      'fontSize',
      'fontStyle',
      'fontWeight',
      'fontWidth',
      'orderedListItems',
      'strikethrough',
      'stroke',
      'textColor',
      'textShadow',
      'textTransform',
      'tracking',
      'underline',
      'unorderedListItems',
      'verticalAlignment',
    ));
  }

  /**
   * Getter for backgroundColor.
   *
   * @return string|null
   */
  public function getBackgroundColor(): ?string {
    return $this->backgroundColor;
  }

  /**
   * Setter for backgroundColor.
   *
   * @param string $value
   *   BackgroundColor.
   *
   * @return $this
   */
  public function setBackgroundColor(string $value): static {
    $this->backgroundColor = $value;
    return $this;
  }

  /**
   * Getter for fontFamily.
   *
   * @return string|null
   */
  public function getFontFamily(): ?string {
    return $this->fontFamily;
  }

  /**
   * Setter for fontFamily.
   *
   * @param string $value
   *   FontFamily.
   *
   * @return $this
   */
  public function setFontFamily(string $value): static {
    $this->fontFamily = $value;
    return $this;
  }

  /**
   * Getter for fontName.
   *
   * @return string|null
   */
  public function getFontName(): ?string {
    return $this->fontName;
  }

  /**
   * Setter for fontName.
   *
   * @param string $value
   *   FontName.
   *
   * @return $this
   */
  public function setFontName(string $value): static {
    $this->fontName = $value;
    return $this;
  }

  /**
   * Getter for fontSize.
   *
   * @return int|null
   */
  public function getFontSize(): ?int {
    return $this->fontSize;
  }

  /**
   * Setter for fontSize.
   *
   * @param int $value
   *   FontSize.
   *
   * @return $this
   */
  public function setFontSize(int $value): static {
    $this->fontSize = $value;
    return $this;
  }

  /**
   * Getter for fontStyle.
   *
   * @return string|null
   */
  public function getFontStyle(): ?string {
    return $this->fontStyle;
  }

  /**
   * Setter for fontStyle.
   *
   * @param string $value
   *   FontStyle.
   *
   * @return $this
   */
  public function setFontStyle(string $value): static {
    if (!in_array($value, array('normal', 'italic', 'oblique'), TRUE)) {
      $this->triggerError('fontStyle is not valid');
    }
    else {
      $this->fontStyle = $value;
    }
    return $this;
  }

  /**
   * Getter for fontWeight.
   *
   * @return int|string|null
   */
  public function getFontWeight(): string|int|null {
    return $this->fontWeight;
  }

  /**
   * Setter for fontWeight.
   *
   * @param int|string $value
   *   FontWeight.
   *
   * @return $this
   */
  public function setFontWeight(int|string $value): static {
    $weight = static::normalizeFontWeight($value);
    if ($weight === NULL) {
      $this->triggerError('fontWeight "' . $value . '" is not valid.');
      return $this;
    }
    $this->fontWeight = $weight;
    return $this;
  }

  /**
   * Getter for fontWidth.
   *
   * @return string|null
   */
  public function getFontWidth(): ?string {
    return $this->fontWidth;
  }

  /**
   * Setter for fontWidth.
   *
   * @param string $value
   *   FontWidth.
   *
   * @return $this
   */
  public function setFontWidth(string $value): static {
    if (!in_array($value, array('ultra-compressed', 'extra-compressed', 'compressed', 'ultra-condensed', 'extra-condensed', 'condensed', 'semi-condensed', 'normal', 'semi-expanded', 'expanded', 'extra-expanded', 'ultra-expanded'), TRUE)) {
      $this->triggerError('fontWidth is not valid');
    }
    else {
      $this->fontWidth = $value;
    }
    return $this;
  }

  /**
   * Getter for orderedListItems.
   *
   * @return \ChapterThree\AppleNewsAPI\Document\Styles\ListItemStyle|string|null
   */
  public function getOrderedListItems(): ListItemStyle|string|null {
    return $this->orderedListItems;
  }

  /**
   * Setter for orderedListItems.
   *
   * @param \ChapterThree\AppleNewsAPI\Document\Styles\ListItemStyle|string $value
   *   OrderedListItems.
   *
   * @return $this
   */
  public function setOrderedListItems(ListItemStyle|string|\Stringable $value): static {
    if (is_object($value) && !$value instanceof ListItemStyle) {
      $value = static::stringFromObject($value, __METHOD__);
    }
    $this->orderedListItems = $value;
    return $this;
  }

  /**
   * Getter for strikethrough.
   *
   * @return \ChapterThree\AppleNewsAPI\Document\Styles\TextStrokeStyle|bool|null
   */
  public function getStrikethrough(): TextStrokeStyle|bool|null {
    return $this->strikethrough;
  }

  /**
   * Setter for strikethrough.
   *
   * @param \ChapterThree\AppleNewsAPI\Document\Styles\TextStrokeStyle|bool $value
   *   Strikethrough.
   *
   * @return $this
   */
  public function setStrikethrough(TextStrokeStyle|bool $value): static {
    $this->strikethrough = $value;
    return $this;
  }

  /**
   * Getter for stroke.
   *
   * @return \ChapterThree\AppleNewsAPI\Document\Styles\TextStrokeStyle|string|null
   */
  public function getStroke(): TextStrokeStyle|string|null {
    return $this->stroke;
  }

  /**
   * Setter for stroke.
   *
   * @param \ChapterThree\AppleNewsAPI\Document\Styles\TextStrokeStyle|string $value
   *   Stroke.
   *
   * @return $this
   */
  public function setStroke(TextStrokeStyle|string|\Stringable $value): static {
    if (is_object($value) && !$value instanceof TextStrokeStyle) {
      $value = static::stringFromObject($value, __METHOD__);
    }
    $this->stroke = $value;
    return $this;
  }

  /**
   * Getter for textColor.
   *
   * @return string|null
   */
  public function getTextColor(): ?string {
    return $this->textColor;
  }

  /**
   * Setter for textColor.
   *
   * @param string $value
   *   TextColor.
   *
   * @return $this
   */
  public function setTextColor(string $value): static {
    $this->textColor = $value;
    return $this;
  }

  /**
   * Getter for textShadow.
   *
   * @return \ChapterThree\AppleNewsAPI\Document\Styles\ShadowStyle|string|null
   */
  public function getTextShadow(): ShadowStyle|string|null {
    return $this->textShadow;
  }

  /**
   * Setter for textShadow.
   *
   * @param \ChapterThree\AppleNewsAPI\Document\Styles\ShadowStyle|string $value
   *   TextShadow.
   *
   * @return $this
   */
  public function setTextShadow(ShadowStyle|string|\Stringable $value): static {
    if (is_object($value) && !$value instanceof ShadowStyle) {
      $value = static::stringFromObject($value, __METHOD__);
    }
    $this->textShadow = $value;
    return $this;
  }

  /**
   * Getter for textTransform.
   *
   * @return string|null
   */
  public function getTextTransform(): ?string {
    return $this->textTransform;
  }

  /**
   * Setter for textTransform.
   *
   * @param string $value
   *   TextTransform.
   *
   * @return $this
   */
  public function setTextTransform(string $value): static {
    if (!in_array($value, array('uppercase', 'lowercase', 'capitalize', 'smallcaps', 'none'), TRUE)) {
      $this->triggerError('textTransform is not valid');
    }
    else {
      $this->textTransform = $value;
    }
    return $this;
  }

  /**
   * Getter for tracking.
   *
   * @return int|float|null
   */
  public function getTracking(): int|float|null {
    return $this->tracking;
  }

  /**
   * Setter for tracking.
   *
   * @param int|float $value
   *   Tracking.
   *
   * @return $this
   */
  public function setTracking(int|float $value): static {
    $this->tracking = $value;
    return $this;
  }

  /**
   * Getter for underline.
   *
   * @return \ChapterThree\AppleNewsAPI\Document\Styles\TextStrokeStyle|bool|null
   */
  public function getUnderline(): TextStrokeStyle|bool|null {
    return $this->underline;
  }

  /**
   * Setter for underline.
   *
   * @param \ChapterThree\AppleNewsAPI\Document\Styles\TextStrokeStyle|bool $value
   *   Underline.
   *
   * @return $this
   */
  public function setUnderline(TextStrokeStyle|bool $value): static {
    $this->underline = $value;
    return $this;
  }

  /**
   * Getter for unorderedListItems.
   *
   * @return \ChapterThree\AppleNewsAPI\Document\Styles\ListItemStyle|string|null
   */
  public function getUnorderedListItems(): ListItemStyle|string|null {
    return $this->unorderedListItems;
  }

  /**
   * Setter for unorderedListItems.
   *
   * @param \ChapterThree\AppleNewsAPI\Document\Styles\ListItemStyle|string $value
   *   UnorderedListItems.
   *
   * @return $this
   */
  public function setUnorderedListItems(ListItemStyle|string|\Stringable $value): static {
    if (is_object($value) && !$value instanceof ListItemStyle) {
      $value = static::stringFromObject($value, __METHOD__);
    }
    $this->unorderedListItems = $value;
    return $this;
  }

  /**
   * Getter for verticalAlignment.
   *
   * @return string|null
   */
  public function getVerticalAlignment(): ?string {
    return $this->verticalAlignment;
  }

  /**
   * Setter for verticalAlignment.
   *
   * @param string $value
   *   VerticalAlignment.
   *
   * @return $this
   */
  public function setVerticalAlignment(string $value): static {
    if (!in_array($value, array('superscript', 'subscript', 'baseline'), TRUE)) {
      $this->triggerError('verticalAlignment is not valid');
    }
    else {
      $this->verticalAlignment = $value;
    }
    return $this;
  }

}
