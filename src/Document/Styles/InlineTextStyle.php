<?php

declare(strict_types=1);

/**
 * @file
 * An Apple News Document InlineTextStyle.
 */

namespace ChapterThree\AppleNewsAPI\Document\Styles;

use ChapterThree\AppleNewsAPI\Document\Base;
use ChapterThree\AppleNewsAPI\Document;

/**
 * An Apple News Document InlineTextStyle.
 */
class InlineTextStyle extends Base {

  /** @var int|null */
  protected $rangeStart;
  /** @var int|null */
  protected $rangeLength;
  /** @var \ChapterThree\AppleNewsAPI\Document\Styles\TextStyle|string|null */
  protected $textStyle;

  /**
   * Implements __construct().
   *
   * @param int $range_start
   *   RangeStart.
   * @param int $range_length
   *   RangeLength.
   * @param TextStyle|string $text_style
   *   Either a TextStyle object, or a string reference to one defined
   *   in $document.
   */
  public function __construct(int $range_start, int $range_length, TextStyle|string|\Stringable $text_style) {
    $this->setRangeStart($range_start);
    $this->setRangeLength($range_length);
    $this->setTextStyle($text_style);
  }

  /**
   * Getter for rangeStart.
   *
   * @return int|null
   */
  public function getRangeStart(): ?int {
    return $this->rangeStart;
  }

  /**
   * Setter for rangeStart.
   *
   * @param int $value
   *   RangeStart.
   *
   * @return $this
   */
  public function setRangeStart(int $value): static {
    $this->rangeStart = $value;
    return $this;
  }

  /**
   * Getter for rangeLength.
   *
   * @return int|null
   */
  public function getRangeLength(): ?int {
    return $this->rangeLength;
  }

  /**
   * Setter for rangeLength.
   *
   * @param int $value
   *   RangeLength.
   *
   * @return $this
   */
  public function setRangeLength(int $value): static {
    $this->rangeLength = $value;
    return $this;
  }

  /**
   * Getter for textStyle.
   *
   * @return \ChapterThree\AppleNewsAPI\Document\Styles\TextStyle|string|null
   */
  public function getTextStyle(): TextStyle|string|null {
    return $this->textStyle;
  }

  /**
   * Setter for textStyle.
   *
   * @param string|\ChapterThree\AppleNewsAPI\Document\Styles\TextStyle $value
   *   Either a TextStyle object, or a string reference to one defined
   *   in $document.
   * @param \ChapterThree\AppleNewsAPI\Document|NULL $document
   *   If required by first parameter.
   *
   * @return $this
   */
  public function setTextStyle(string|TextStyle|\Stringable $value, ?Document $document = NULL): static {
    if (is_object($value) && !$value instanceof TextStyle) {
      $value = static::stringFromObject($value, __METHOD__);
    }
    if (is_string($value)) {
      // Check that value exists.
      if ($document &&
          empty($document->getTextStyles()[$value])
      ) {
        $this->triggerError("No TextStyle \"{$value}\" found.");
        return $this;
      }
    }
    $this->textStyle = $value;
    return $this;
  }

  /**
   * Implements JsonSerializable::jsonSerialize().
   */
  public function jsonSerialize(): mixed {

    if (isset($this->rangeStart) && !isset($this->rangeLength)) {
      $msg = "If rangeStart is specified, rangeLength is required.";
      $this->triggerError($msg);
      return NULL;
    }

    return parent::jsonSerialize();
  }

}
