<?php

declare(strict_types=1);

/**
 * @file
 * An Apple News Document Text.
 */

namespace ChapterThree\AppleNewsAPI\Document\Components;

use ChapterThree\AppleNewsAPI\Document;
use ChapterThree\AppleNewsAPI\Document\Styles\InlineTextStyle;
use ChapterThree\AppleNewsAPI\Document\Additions\Addition;

/**
 * An Apple News Document Text.
 */
abstract class Text extends Component {

  /** @var string|null */
  protected $text;

  /** @var string|null */
  protected $format;
  /** @var \ChapterThree\AppleNewsAPI\Document\Styles\ComponentTextStyle|string|null */
  protected $textStyle;
  /** @var \ChapterThree\AppleNewsAPI\Document\Styles\InlineTextStyle[]|string|null */
  protected $inlineTextStyles;
  /** @var \ChapterThree\AppleNewsAPI\Document\Additions\Addition[]|null */
  protected $additions;

  /**
   * Implements __construct().
   *
   * @param string $role
   *   Role.
   * @param string $text
   *   Text.
   * @param string|int|null $identifier
   *   Identifier.
   */
  public function __construct(string $role, string $text, string|int|null $identifier = NULL) {
    parent::__construct($role, $identifier);
    $this->setText($text);
  }

  /**
   * {@inheritdoc}
   *
   * @return string[]
   *   Names of optional properties.
   */
  protected function optional(): array {
    return array_merge(parent::optional(), array(
      'format',
      'textStyle',
      'inlineTextStyles',
      'additions',
    ));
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
    $this->text = (string) $value;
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
  public function setFormat(string $value = 'none'): static {
    // Inline text styles are ignored when format is set to markdown.
    $this->format = (string) $value;
    return $this;
  }

  /**
   * Getter for textStyle.
   *
   * @return \ChapterThree\AppleNewsAPI\Document\Styles\ComponentTextStyle|string|null
   */
  public function getTextStyle(): \ChapterThree\AppleNewsAPI\Document\Styles\ComponentTextStyle|string|null {
    return $this->textStyle;
  }

  /**
   * Setter for textStyle.
   *
   * @param \ChapterThree\AppleNewsAPI\Document\Styles\ComponentTextStyle|string $text_style
   *   Either a ComponentTextStyle object, or a string reference to one defined
   *   in $document.
   * @param \ChapterThree\AppleNewsAPI\Document|NULL $document
   *   If required by first parameter.
   *
   * @return $this
   */
  public function setTextStyle(\ChapterThree\AppleNewsAPI\Document\Styles\ComponentTextStyle|string|\Stringable $text_style, ?Document $document = NULL): static {
    if (is_object($text_style) && !$text_style instanceof \ChapterThree\AppleNewsAPI\Document\Styles\ComponentTextStyle) {
      $text_style = static::stringFromObject($text_style, __METHOD__);
    }
    if (is_string($text_style)) {
      // Check that text_style exists.
      if ($document &&
          empty($document->getComponentTextStyles()[$text_style])
      ) {
        $this->triggerError("No ComponentTextStyle \"{$text_style}\" found.");
        return $this;
      }
    }
    $this->textStyle = $text_style;
    return $this;
  }

  /**
   * Getter for inlineTextStyles.
   *
   * @return \ChapterThree\AppleNewsAPI\Document\Styles\InlineTextStyle[]|string|null
   */
  public function getInlineTextStyles(): string|array|null {
    return $this->inlineTextStyles;
  }

  /**
   * Setter for inlineTextStyles.
   *
   * @param \ChapterThree\AppleNewsAPI\Document\Styles\InlineTextStyle $inline_text_style
   *   InlineTextStyle.
   *
   * @return $this
   */
  public function addInlineTextStyles(InlineTextStyle $inline_text_style): static {
    if (!is_array($this->inlineTextStyles)) {
      $this->inlineTextStyles = array();
    }
    $this->inlineTextStyles[] = $inline_text_style;
    return $this;
  }

  /**
   * Validates the format attribute.
   */
  protected function validateFormat(mixed $value): bool {
    if (!in_array($value, ['none', 'markdown'])) {
      $this->triggerError('format not one of "none" or "markdown"');
      return FALSE;
    }
    return TRUE;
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

}
