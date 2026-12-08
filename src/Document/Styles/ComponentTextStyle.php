<?php

declare(strict_types=1);

/**
 * @file
 * An Apple News Document ComponentTextStyle.
 */

namespace ChapterThree\AppleNewsAPI\Document\Styles;

/**
 * An Apple News Document ComponentTextStyle.
 */
class ComponentTextStyle extends TextStyle {

  /** @var string|null */
  protected $textAlignment;
  /** @var int|null */
  protected $lineHeight;
  /** @var \ChapterThree\AppleNewsAPI\Document\Styles\DropCapStyle|string|null */
  protected $dropCapStyle;
  /** @var bool|null */
  protected $hyphenation;
  /** @var \ChapterThree\AppleNewsAPI\Document\Styles\TextStyle|string|null */
  protected $linkStyle;
  /** @var int|null */
  protected $firstLineIndent;
  /** @var bool|null */
  protected $fontScaling;
  /** @var bool|null */
  protected $hangingPunctuation;
  /** @var int|null */
  protected $paragraphSpacingAfter;
  /** @var int|null */
  protected $paragraphSpacingBefore;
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

  /**
   * Define optional properties.
   *
   * @return string[]
   *   Names of optional properties.
   */
  protected function optional(): array {
    return array_merge(parent::optional(), array(
      'textAlignment',
      'lineHeight',
      'dropCapStyle',
      'hyphenation',
      'linkStyle',
      'firstLineIndent',
      'fontScaling',
      'hangingPunctuation',
      'paragraphSpacingAfter',
      'paragraphSpacingBefore',
      'hyphenationMinimumCharactersAfter',
      'hyphenationMinimumCharactersBefore',
      'hyphenationMinimumWordLength',
      'hyphenationZone',
      'lineBalancing',
    ));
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
    if ($this->validateTextAlignment($value)) {
      $this->textAlignment = $value;
    }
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
   * @param DropCapStyle|string $value
   *   DropCapStyle.
   *
   * @return $this
   */
  public function setDropCapStyle(DropCapStyle|string|\Stringable $value): static {
    if (is_object($value) && !$value instanceof DropCapStyle) {
      $value = static::stringFromObject($value, __METHOD__);
    }
    if (is_string($value) && $value !== 'none') {
      $this->triggerError('dropCapStyle only accepts the string "none".');
      return $this;
    }
    $this->dropCapStyle = $value;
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
   * @param \ChapterThree\AppleNewsAPI\Document\Styles\TextStyle|array<string, mixed>|string $value
   *   LinkStyle: a TextStyle, an array of TextStyle properties, or "none".
   *
   * @return $this
   */
  public function setLinkStyle(TextStyle|array|string|\Stringable $value): static {
    if (is_object($value) && !$value instanceof TextStyle) {
      $value = static::stringFromObject($value, __METHOD__);
    }
    if ($value instanceof TextStyle) {
      $this->linkStyle = $value;
    }
    elseif (is_array($value)) {
      $object = new TextStyle();
      foreach ($value as $field => $v) {
        $method = 'set' . ucfirst($field);
        $callback = [$object, $method];
        if ($v && is_callable($callback)) {
          // Values often come from configuration as strings. Calling through
          // call_user_func() applies PHP's normal type coercion, which a direct
          // call from this strict_types file would not.
          call_user_func($callback, $v);
        }
      }
      $this->linkStyle = $object;
    }
    elseif ($value === 'none') {
      $this->linkStyle = $value;
    }
    else {
      $this->triggerError('linkStyle only accepts the string "none".');
    }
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
    $this->hyphenation = $value;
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
   *   firstLineIndent.
   *
   * @return $this
   */
  public function setFirstLineIndent(int $value): static {
    $this->firstLineIndent = $value;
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
   *   fontScaling.
   *
   * @return $this
   */
  public function setFontScaling(bool $value): static {
    $this->fontScaling = $value;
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
   *   hangingPunctuation.
   *
   * @return $this
   */
  public function setHangingPunctuation(bool $value): static {
    $this->hangingPunctuation = $value;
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
   *   paragraphSpacingAfter.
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
   *   paragraphSpacingBefore.
   *
   * @return $this
   */
  public function setParagraphSpacingBefore(int $value): static {
    $this->paragraphSpacingBefore = $value;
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
   * Implements JsonSerializable::jsonSerialize().
   */
  public function jsonSerialize(): mixed {
    $valid = (!isset($this->textAlignment) ||
        $this->validateTextAlignment($this->textAlignment));
    if (!$valid) {
      return NULL;
    }
    return parent::jsonSerialize();
  }

  /**
   * Validates the textAlignment attribute.
   */
  protected function validateTextAlignment(mixed $value): bool {
    if (!in_array($value, array(
        'left',
        'center',
        'right',
        'justified',
        'none',
      ))
    ) {
      $this->triggerError('textAlignment is not valid');
      return FALSE;
    }
    return TRUE;
  }

}
