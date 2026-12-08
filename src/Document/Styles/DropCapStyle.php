<?php

declare(strict_types=1);

/**
 * @file
 * An Apple News Document DropCapStyle.
 */

namespace ChapterThree\AppleNewsAPI\Document\Styles;

use ChapterThree\AppleNewsAPI\Document\Base;

/**
 * An Apple News Document DropCapStyle.
 */
class DropCapStyle extends Base {

  /** @var int|null */
  protected $numberOfLines;
  /** @var int|null */
  protected $numberOfCharacters;
  /** @var string|null */
  protected $fontName;
  /** @var string|null */
  protected $textColor;
  /** @var string|null */
  protected $backgroundColor;
  /** @var int|null */
  protected $padding;
  /** @var int|null */
  protected $numberOfRaisedLines;

  /**
   * Implements __construct().
   *
   * @param int $number_of_lines
   *   Text.
   */
  public function __construct(int $number_of_lines) {
    $this->setNumberOfLines($number_of_lines);
  }

  /**
   * Define optional properties.
   *
   * @return string[]
   *   Names of optional properties.
   */
  protected function optional(): array {
    return array_merge(parent::optional(), array(
      'numberOfCharacters',
      'fontName',
      'textColor',
      'backgroundColor',
      'padding',
      'numberOfRaisedLines',
    ));
  }

  /**
   * Getter for numberOfLines.
   *
   * @return int|null
   */
  public function getNumberOfLines(): ?int {
    return $this->numberOfLines;
  }

  /**
   * Setter for numberOfLines.
   *
   * @param int $value
   *   NumberOfLines.
   *
   * @return $this
   */
  public function setNumberOfLines(int $value): static {
    $this->numberOfLines = $value;
    return $this;
  }

  /**
   * Getter for numberOfCharacters.
   *
   * @return int|null
   */
  public function getNumberOfCharacters(): ?int {
    return $this->numberOfCharacters;
  }

  /**
   * Setter for numberOfCharacters.
   *
   * @param int $value
   *   NumberOfCharacters.
   *
   * @return $this
   */
  public function setNumberOfCharacters(int $value): static {
    $this->numberOfCharacters = $value;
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
    if ($this->validateTextColor($value)) {
      $this->textColor = $value;
    }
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
   * Getter for padding.
   *
   * @return int|null
   */
  public function getPadding(): ?int {
    return $this->padding;
  }

  /**
   * Setter for padding.
   *
   * @param int $value
   *   Padding.
   *
   * @return $this
   */
  public function setPadding(int $value): static {
    $this->padding = $value;
    return $this;
  }

  /**
   * Getter for numberOfRaisedLines.
   *
   * @return int|null
   */
  public function getNumberOfRaisedLines(): ?int {
    return $this->numberOfRaisedLines;
  }

  /**
   * Setter for numberOfRaisedLines.
   *
   * @param int $value
   *   NumberOfRaisedLines.
   *
   * @return $this
   */
  public function setNumberOfRaisedLines(int $value): static {
    $this->numberOfRaisedLines = $value;
    return $this;
  }

  /**
   * Implements JsonSerializable::jsonSerialize().
   */
  public function jsonSerialize(): mixed {
    $valid = (!isset($this->textColor) ||
        $this->validateTextColor($this->textColor)) &&
      (!isset($this->backgroundColor) ||
        $this->validateBackgroundColor($this->backgroundColor));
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
   * Validates the backgroundColor attribute.
   */
  protected function validateBackgroundColor(mixed $value): bool {
    if (!$this->isHexColor($value)) {
      $this->triggerError('backgroundColor is not valid');
      return FALSE;
    }
    return TRUE;
  }

}
