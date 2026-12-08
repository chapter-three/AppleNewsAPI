<?php

declare(strict_types=1);

/**
 * @file
 * An Apple News Document Border.
 */

namespace ChapterThree\AppleNewsAPI\Document\Styles;

use ChapterThree\AppleNewsAPI\Document\Base;
use ChapterThree\AppleNewsAPI\Document\Conditionals\Conditional;

/**
 * An Apple News Document Style.
 */
class DocumentStyle extends Base {

  /** @var string|null */
  protected $backgroundColor;
  /** @var \ChapterThree\AppleNewsAPI\Document\Conditionals\Conditional[]|null */
  protected $conditional;

  /**
   * Implements __construct().
   *
   * @param string $background_color
   *   Background color.
   */
  public function __construct(string $background_color) {
    $this->setBackgroundColor($background_color);
  }

  /**
   * Define optional properties.
   *
   * @return string[]
   *   Names of optional properties.
   */
  protected function optional(): array {
    return array_merge(parent::optional(), array(
      'conditional',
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
    if ($this->validateBackgroundColor($value)) {
      $this->backgroundColor = $value;
    }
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
   * Implements JsonSerializable::jsonSerialize().
   */
  public function jsonSerialize(): mixed {
    $valid = (!isset($this->backgroundColor) ||
        $this->validateBackgroundColor($this->backgroundColor));
    if (!$valid) {
      return NULL;
    }
    return parent::jsonSerialize();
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
