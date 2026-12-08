<?php

declare(strict_types=1);

/**
 * @file
 * An Apple News Document ConditionalDocumentStyle.
 */

namespace ChapterThree\AppleNewsAPI\Document\Conditionals;

/**
 * An Apple News Document ConditionalDocumentStyle.
 *
 * The object for defining conditional properties for a document style, and
 * when the conditional properties are in effect.
 *
 * Requires Apple News Format 1.10.1 or later.
 *
 * @see https://developer.apple.com/documentation/applenewsformat/conditionaldocumentstyle
 */
class ConditionalDocumentStyle extends Conditional {

  /** @var string|null */
  protected $backgroundColor;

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

}
