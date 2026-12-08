<?php

declare(strict_types=1);

/**
 * @file
 * An Apple News Document TextStyle.
 */

namespace ChapterThree\AppleNewsAPI\Document\Styles;

use ChapterThree\AppleNewsAPI\Document\Base;
use ChapterThree\AppleNewsAPI\Document\Styles\TextStrokeStyle;
use ChapterThree\AppleNewsAPI\Document\Conditionals\Conditional;

/**
 * An Apple News Document TextStyle.
 */
class TextStyle extends Base {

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
  /** @var string|null */
  protected $textColor;
  /** @var \ChapterThree\AppleNewsAPI\Document\Styles\ShadowStyle|string|null */
  protected $textShadow;
  /** @var string|null */
  protected $textTransform;
  /** @var \ChapterThree\AppleNewsAPI\Document\Styles\TextStrokeStyle|bool|null */
  protected $underline;
  /** @var \ChapterThree\AppleNewsAPI\Document\Styles\TextStrokeStyle|bool|null */
  protected $strikethrough;
  /** @var string|null */
  protected $backgroundColor;
  /** @var string|null */
  protected $verticalAlignment;
  /** @var int|float|null */
  protected $tracking;
  /** @var \ChapterThree\AppleNewsAPI\Document\Styles\TextStrokeStyle|\ChapterThree\AppleNewsAPI\Document\Styles\StrokeStyle|string|null */
  protected $stroke;
  /** @var \ChapterThree\AppleNewsAPI\Document\Conditionals\Conditional[]|null */
  protected $conditional;
  /** @var \ChapterThree\AppleNewsAPI\Document\Styles\ListItemStyle|string|null */
  protected $orderedListItems;
  /** @var \ChapterThree\AppleNewsAPI\Document\Styles\ListItemStyle|string|null */
  protected $unorderedListItems;

  /**
   * Define optional properties.
   *
   * @return string[]
   *   Names of optional properties.
   */
  protected function optional(): array {
    return array_merge(parent::optional(), array(
      'fontFamily',
      'fontName',
      'fontSize',
      'fontStyle',
      'fontWeight',
      'fontWidth',
      'textColor',
      'textShadow',
      'textTransform',
      'underline',
      'strikethrough',
      'stroke',
      'backgroundColor',
      'verticalAlignment',
      'tracking',
      'conditional',
      'orderedListItems',
      'unorderedListItems',
    ));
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
    $this->fontFamily = (string) $value;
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
    $this->fontName = (string) $value;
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
   *   fontStyle.
   *
   * @return $this
   */
  public function setFontStyle(string $value): static {
    $this->fontStyle = (string) $value;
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
   *   fontWeight.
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
   *   fontWidth.
   *
   * @return $this
   */
  public function setFontWidth(string $value): static {
    $this->fontWidth = (string) $value;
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
    $value = strtoupper($value);
    if ($this->validateTextColor($value)) {
      $this->textColor = $value;
    }
    return $this;
  }

  /**
   * Getter for shadow style.
   *
   * @return \ChapterThree\AppleNewsAPI\Document\Styles\ShadowStyle|string|null
   */
  public function getTextShadow(): ShadowStyle|string|null {
    return $this->textShadow;
  }

  /**
   * Setter for shadow style.
   *
   * @param ShadowStyle|string $textShadow
   *   TextShadow.
   *
   * @return $this
   */
  public function setTextShadow(ShadowStyle|string|\Stringable $textShadow): static {
    if (is_object($textShadow) && !$textShadow instanceof ShadowStyle) {
      $textShadow = static::stringFromObject($textShadow, __METHOD__);
    }
    if (is_string($textShadow) && $textShadow !== 'none') {
      $this->triggerError('textShadow only accepts the string "none".');
      return $this;
    }
    $this->textShadow = $textShadow;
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
    if ($this->validateTextTransform($value)) {
      $this->textTransform = $value;
    }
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
   * @param bool|\ChapterThree\AppleNewsAPI\Document\Styles\TextStrokeStyle $value
   *   Underline.
   *
   * @return $this
   */
  public function setUnderline(bool|TextStrokeStyle $value): static {
    $this->underline = $value;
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
   * @param bool|\ChapterThree\AppleNewsAPI\Document\Styles\TextStrokeStyle $value
   *   Strikethrough.
   *
   * @return $this
   */
  public function setStrikethrough(bool|TextStrokeStyle $value): static {
    $this->strikethrough = $value;
    return $this;
  }

  /**
   * Getter for stroke style.
   *
   * @return \ChapterThree\AppleNewsAPI\Document\Styles\StrokeStyle|\ChapterThree\AppleNewsAPI\Document\Styles\TextStrokeStyle|string|null
   */
  public function getStroke(): StrokeStyle|TextStrokeStyle|string|null {
    return $this->stroke;
  }

  /**
   * Setter for stroke style.
   *
   * @param \ChapterThree\AppleNewsAPI\Document\Styles\TextStrokeStyle|\ChapterThree\AppleNewsAPI\Document\Styles\StrokeStyle|string $stroke
   *   A stroke style object, or "none".
   *
   * @return $this
   */
  public function setStroke(TextStrokeStyle|StrokeStyle|string|\Stringable $stroke): static {
    if (is_object($stroke) && !$stroke instanceof TextStrokeStyle && !$stroke instanceof StrokeStyle) {
      $stroke = static::stringFromObject($stroke, __METHOD__);
    }
    $this->stroke = $stroke;
    return $this;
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
    if ($this->validateBackgroundColor($value)) {
      $this->backgroundColor = $value;
    }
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
    if ($this->validateVerticalAlignment($value)) {
      $this->verticalAlignment = $value;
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
   * @param float $value
   *   Tracking.
   *
   * @return $this
   */
  public function setTracking(float $value): static {
    $this->tracking = $value;
    return $this;
  }

  /**
   * Getter for conditional.
   *
   * @return \ChapterThree\AppleNewsAPI\Document\Conditionals\Conditional[]|null
   */
  public function getConditional(): ?array {
    return $this->conditional;
  }

  /**
   * Setter for conditional.
   *
   * @param \ChapterThree\AppleNewsAPI\Document\Conditionals\Conditional|\ChapterThree\AppleNewsAPI\Document\Conditionals\Conditional[] $value
   *   One conditional object or an array of them.
   *
   * @return $this
   */
  public function setConditional(Conditional|array $value): static {
    $this->conditional = array();
    foreach (is_array($value) ? $value : [$value] as $item) {
      $this->addConditional($item);
    }
    return $this;
  }

  /**
   * Adds an item to conditional.
   *
   * @param \ChapterThree\AppleNewsAPI\Document\Conditionals\Conditional $value
   *   Conditional.
   *
   * @return $this
   */
  public function addConditional(Conditional $value): static {
    $this->conditional[] = $value;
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
   * Implements JsonSerializable::jsonSerialize().
   */
  public function jsonSerialize(): mixed {
    $valid = (!isset($this->textColor) ||
        $this->validateTextColor($this->textColor)) &&
      (!isset($this->textTransform) ||
        $this->validateTextTransform($this->textTransform)) &&
      (!isset($this->backgroundColor) ||
        $this->validateBackgroundColor($this->backgroundColor)) &&
      (!isset($this->verticalAlignment) ||
        $this->validateVerticalAlignment($this->verticalAlignment));
    if (!$valid) {
      return NULL;
    }
    return parent::jsonSerialize();
  }

  /**
   * Validates the textColor attribute.
   */
  protected function validateTextColor(mixed $value): bool {
    if (!$this->isHexColor($value)) {
      $this->triggerError('textColor is not valid');
      return FALSE;
    }
    return TRUE;
  }

  /**
   * Validates the textTransform attribute.
   */
  protected function validateTextTransform(mixed $value): bool {
    if (!in_array($value, array(
        'uppercase',
        'lowercase',
        'capitalize',
        'none',
      ))
    ) {
      $this->triggerError('textTransform is not valid');
      return FALSE;
    }
    return TRUE;
  }

  /**
   * Validates the backgroundColor attribute.
   */
  protected function validateBackgroundColor(mixed $value): bool {
    if (!$this->isHexColor($value)) {
      $this->triggerError('backgroundColor is not valid');
      return FALSE;
    }
    return TRUE;
  }

  /**
   * Validates the verticalAlignment attribute.
   */
  protected function validateVerticalAlignment(mixed $value): bool {
    if (!in_array($value, array(
        'superscript',
        'subscript',
        'baseline',
      ))
    ) {
      $this->triggerError('verticalAlignment is not valid');
      return FALSE;
    }
    return TRUE;
  }

}
