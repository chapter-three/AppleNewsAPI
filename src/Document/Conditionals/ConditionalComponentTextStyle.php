<?php

declare(strict_types=1);

/**
 * @file
 * An Apple News Document ConditionalComponentTextStyle.
 */

namespace ChapterThree\AppleNewsAPI\Document\Conditionals;

use ChapterThree\AppleNewsAPI\Document\Styles\DropCapStyle;
use ChapterThree\AppleNewsAPI\Document\Styles\ListItemStyle;
use ChapterThree\AppleNewsAPI\Document\Styles\ShadowStyle;
use ChapterThree\AppleNewsAPI\Document\Styles\TextStrokeStyle;
use ChapterThree\AppleNewsAPI\Document\Styles\TextStyle;

/**
 * An Apple News Document ConditionalComponentTextStyle.
 *
 * The object for defining conditional properties for a component text style,
 * and when the conditional properties are in effect.
 *
 * Requires Apple News Format 1.9 or later.
 *
 * @see https://developer.apple.com/documentation/applenewsformat/conditionalcomponenttextstyle
 */
class ConditionalComponentTextStyle extends Conditional {

  /** @var string|null */
  protected $backgroundColor;
  /** @var \ChapterThree\AppleNewsAPI\Document\Styles\DropCapStyle|string|null */
  protected $dropCapStyle;
  /** @var int|null */
  protected $firstLineIndent;
  /** @var string|null */
  protected $fontFamily;
  /** @var string|null */
  protected $fontName;
  /** @var bool|null */
  protected $fontScaling;
  /** @var int|null */
  protected $fontSize;
  /** @var string|null */
  protected $fontStyle;
  /** @var int|string|null */
  protected $fontWeight;
  /** @var string|null */
  protected $fontWidth;
  /** @var bool|null */
  protected $hangingPunctuation;
  /** @var bool|null */
  protected $hyphenation;
  /** @var int|null */
  protected $hyphenationMinimumCharactersAfter;
  /** @var int|null */
  protected $hyphenationMinimumCharactersBefore;
  /** @var int|null */
  protected $hyphenationMinimumWordLength;
  /** @var int|null */
  protected $hyphenationZone;
  /** @var bool|null */
  protected $lineBalancing;
  /** @var int|null */
  protected $lineHeight;
  /** @var \ChapterThree\AppleNewsAPI\Document\Styles\TextStyle|string|null */
  protected $linkStyle;
  /** @var \ChapterThree\AppleNewsAPI\Document\Styles\ListItemStyle|string|null */
  protected $orderedListItems;
  /** @var int|null */
  protected $paragraphSpacingAfter;
  /** @var int|null */
  protected $paragraphSpacingBefore;
  /** @var \ChapterThree\AppleNewsAPI\Document\Styles\TextStrokeStyle|bool|null */
  protected $strikethrough;
  /** @var \ChapterThree\AppleNewsAPI\Document\Styles\TextStrokeStyle|string|null */
  protected $stroke;
  /** @var string|null */
  protected $textAlignment;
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
      'dropCapStyle',
      'firstLineIndent',
      'fontFamily',
      'fontName',
      'fontScaling',
      'fontSize',
      'fontStyle',
      'fontWeight',
      'fontWidth',
      'hangingPunctuation',
      'hyphenation',
      'hyphenationMinimumCharactersAfter',
      'hyphenationMinimumCharactersBefore',
      'hyphenationMinimumWordLength',
      'hyphenationZone',
      'lineBalancing',
      'lineHeight',
      'linkStyle',
      'orderedListItems',
      'paragraphSpacingAfter',
      'paragraphSpacingBefore',
      'strikethrough',
      'stroke',
      'textAlignment',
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
   * Getter for dropCapStyle.
   *
   * @return \ChapterThree\AppleNewsAPI\Document\Styles\DropCapStyle|string|null
   */
  public function getDropCapStyle(): DropCapStyle|string|null {
    return $this->dropCapStyle;
  }

  /**
   * Setter for dropCapStyle.
   *
   * @param \ChapterThree\AppleNewsAPI\Document\Styles\DropCapStyle|string $value
   *   DropCapStyle.
   *
   * @return $this
   */
  public function setDropCapStyle(DropCapStyle|string|\Stringable $value): static {
    if (is_object($value) && !$value instanceof DropCapStyle) {
      $value = static::stringFromObject($value, __METHOD__);
    }
    $this->dropCapStyle = $value;
    return $this;
  }

  /**
   * Getter for firstLineIndent.
   *
   * @return int|null
   */
  public function getFirstLineIndent(): ?int {
    return $this->firstLineIndent;
  }

  /**
   * Setter for firstLineIndent.
   *
   * @param int $value
   *   FirstLineIndent.
   *
   * @return $this
   */
  public function setFirstLineIndent(int $value): static {
    $this->firstLineIndent = $value;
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
   * Getter for fontScaling.
   *
   * @return bool|null
   */
  public function getFontScaling(): ?bool {
    return $this->fontScaling;
  }

  /**
   * Setter for fontScaling.
   *
   * @param bool $value
   *   FontScaling.
   *
   * @return $this
   */
  public function setFontScaling(bool $value): static {
    $this->fontScaling = (bool) $value;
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
   * Getter for hangingPunctuation.
   *
   * @return bool|null
   */
  public function getHangingPunctuation(): ?bool {
    return $this->hangingPunctuation;
  }

  /**
   * Setter for hangingPunctuation.
   *
   * @param bool $value
   *   HangingPunctuation.
   *
   * @return $this
   */
  public function setHangingPunctuation(bool $value): static {
    $this->hangingPunctuation = (bool) $value;
    return $this;
  }

  /**
   * Getter for hyphenation.
   *
   * @return bool|null
   */
  public function getHyphenation(): ?bool {
    return $this->hyphenation;
  }

  /**
   * Setter for hyphenation.
   *
   * @param bool $value
   *   Hyphenation.
   *
   * @return $this
   */
  public function setHyphenation(bool $value): static {
    $this->hyphenation = (bool) $value;
    return $this;
  }

  /**
   * Getter for hyphenationMinimumCharactersAfter.
   *
   * @return int|null
   */
  public function getHyphenationMinimumCharactersAfter(): ?int {
    return $this->hyphenationMinimumCharactersAfter;
  }

  /**
   * Setter for hyphenationMinimumCharactersAfter.
   *
   * @param int $value
   *   HyphenationMinimumCharactersAfter.
   *
   * @return $this
   */
  public function setHyphenationMinimumCharactersAfter(int $value): static {
    $this->hyphenationMinimumCharactersAfter = $value;
    return $this;
  }

  /**
   * Getter for hyphenationMinimumCharactersBefore.
   *
   * @return int|null
   */
  public function getHyphenationMinimumCharactersBefore(): ?int {
    return $this->hyphenationMinimumCharactersBefore;
  }

  /**
   * Setter for hyphenationMinimumCharactersBefore.
   *
   * @param int $value
   *   HyphenationMinimumCharactersBefore.
   *
   * @return $this
   */
  public function setHyphenationMinimumCharactersBefore(int $value): static {
    $this->hyphenationMinimumCharactersBefore = $value;
    return $this;
  }

  /**
   * Getter for hyphenationMinimumWordLength.
   *
   * @return int|null
   */
  public function getHyphenationMinimumWordLength(): ?int {
    return $this->hyphenationMinimumWordLength;
  }

  /**
   * Setter for hyphenationMinimumWordLength.
   *
   * @param int $value
   *   HyphenationMinimumWordLength.
   *
   * @return $this
   */
  public function setHyphenationMinimumWordLength(int $value): static {
    $this->hyphenationMinimumWordLength = $value;
    return $this;
  }

  /**
   * Getter for hyphenationZone.
   *
   * @return int|null
   */
  public function getHyphenationZone(): ?int {
    return $this->hyphenationZone;
  }

  /**
   * Setter for hyphenationZone.
   *
   * @param int $value
   *   HyphenationZone.
   *
   * @return $this
   */
  public function setHyphenationZone(int $value): static {
    $this->hyphenationZone = $value;
    return $this;
  }

  /**
   * Getter for lineBalancing.
   *
   * @return bool|null
   */
  public function getLineBalancing(): ?bool {
    return $this->lineBalancing;
  }

  /**
   * Setter for lineBalancing.
   *
   * @param bool $value
   *   LineBalancing.
   *
   * @return $this
   */
  public function setLineBalancing(bool $value): static {
    $this->lineBalancing = (bool) $value;
    return $this;
  }

  /**
   * Getter for lineHeight.
   *
   * @return int|null
   */
  public function getLineHeight(): ?int {
    return $this->lineHeight;
  }

  /**
   * Setter for lineHeight.
   *
   * @param int $value
   *   LineHeight.
   *
   * @return $this
   */
  public function setLineHeight(int $value): static {
    $this->lineHeight = $value;
    return $this;
  }

  /**
   * Getter for linkStyle.
   *
   * @return \ChapterThree\AppleNewsAPI\Document\Styles\TextStyle|string|null
   */
  public function getLinkStyle(): TextStyle|string|null {
    return $this->linkStyle;
  }

  /**
   * Setter for linkStyle.
   *
   * @param \ChapterThree\AppleNewsAPI\Document\Styles\TextStyle|string $value
   *   LinkStyle.
   *
   * @return $this
   */
  public function setLinkStyle(TextStyle|string|\Stringable $value): static {
    if (is_object($value) && !$value instanceof TextStyle) {
      $value = static::stringFromObject($value, __METHOD__);
    }
    $this->linkStyle = $value;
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
   * Getter for paragraphSpacingAfter.
   *
   * @return int|null
   */
  public function getParagraphSpacingAfter(): ?int {
    return $this->paragraphSpacingAfter;
  }

  /**
   * Setter for paragraphSpacingAfter.
   *
   * @param int $value
   *   ParagraphSpacingAfter.
   *
   * @return $this
   */
  public function setParagraphSpacingAfter(int $value): static {
    $this->paragraphSpacingAfter = $value;
    return $this;
  }

  /**
   * Getter for paragraphSpacingBefore.
   *
   * @return int|null
   */
  public function getParagraphSpacingBefore(): ?int {
    return $this->paragraphSpacingBefore;
  }

  /**
   * Setter for paragraphSpacingBefore.
   *
   * @param int $value
   *   ParagraphSpacingBefore.
   *
   * @return $this
   */
  public function setParagraphSpacingBefore(int $value): static {
    $this->paragraphSpacingBefore = $value;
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
   * Getter for textAlignment.
   *
   * @return string|null
   */
  public function getTextAlignment(): ?string {
    return $this->textAlignment;
  }

  /**
   * Setter for textAlignment.
   *
   * @param string $value
   *   TextAlignment.
   *
   * @return $this
   */
  public function setTextAlignment(string $value): static {
    if (!in_array($value, array('left', 'center', 'right', 'justified', 'none'), TRUE)) {
      $this->triggerError('textAlignment is not valid');
    }
    else {
      $this->textAlignment = $value;
    }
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
