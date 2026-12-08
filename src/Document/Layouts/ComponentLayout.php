<?php

declare(strict_types=1);

/**
 * @file
 * An Apple News Document ComponentLayout.
 */

namespace ChapterThree\AppleNewsAPI\Document\Layouts;

use ChapterThree\AppleNewsAPI\Document\Base;
use ChapterThree\AppleNewsAPI\Document\Margin;
use ChapterThree\AppleNewsAPI\Document\ContentInset;
use ChapterThree\AppleNewsAPI\Document\Conditionals\Conditional;

/**
 * An Apple News Document ComponentLayout.
 */
class ComponentLayout extends Base {

  /** @var int|null */
  protected $columnStart;
  /** @var int|null */
  protected $columnSpan;
  /** @var \ChapterThree\AppleNewsAPI\Document\Margin|int|null */
  protected $margin;
  /** @var \ChapterThree\AppleNewsAPI\Document\ContentInset|bool|null */
  protected $contentInset;
  /** @var bool|string|null */
  protected $ignoreDocumentMargin;
  /** @var bool|string|null */
  protected $ignoreDocumentGutter;
  /** @var string|int|float|null */
  protected $minimumHeight;
  /** @var string|int|float|null */
  protected $maximumContentWidth;
  /** @var string|null */
  protected $horizontalContentAlignment;
  /** @var \ChapterThree\AppleNewsAPI\Document\Conditionals\Conditional[]|null */
  protected $conditional;
  /** @var bool|string|null */
  protected $ignoreViewportPadding;
  /** @var string|int|float|null */
  protected $minimumWidth;
  /** @var string|int|float|null */
  protected $maximumWidth;
  /** @var string|\ChapterThree\AppleNewsAPI\Document\Layouts\Padding|int|float|null */
  protected $padding;

  /**
   * Define optional properties.
   *
   * @return string[]
   *   Names of optional properties.
   */
  protected function optional(): array {
    return array_merge(parent::optional(), array(
      'columnStart',
      'columnSpan',
      'margin',
      'contentInset',
      'ignoreDocumentMargin',
      'ignoreDocumentGutter',
      'minimumHeight',
      'maximumContentWidth',
      'horizontalContentAlignment',
      'conditional',
      'ignoreViewportPadding',
      'minimumWidth',
      'maximumWidth',
      'padding',
    ));
  }

  /**
   * Getter for columnStart.
   *
   * @return int|null
   */
  public function getColumnStart(): ?int {
    return $this->columnStart;
  }

  /**
   * Setter for columnStart.
   *
   * @param int $value
   *   ColumnStart.
   *
   * @return $this
   */
  public function setColumnStart(int $value): static {
    $this->columnStart = $value;
    return $this;
  }

  /**
   * Getter for columnSpan.
   *
   * @return int|null
   */
  public function getColumnSpan(): ?int {
    return $this->columnSpan;
  }

  /**
   * Setter for columnSpan.
   *
   * @param int $value
   *   ColumnSpan.
   *
   * @return $this
   */
  public function setColumnSpan(int $value): static {
    $this->columnSpan = $value;
    return $this;
  }

  /**
   * Getter for margin.
   *
   * @return \ChapterThree\AppleNewsAPI\Document\Margin|int|null
   */
  public function getMargin(): Margin|int|null {
    return $this->margin;
  }

  /**
   * Setter for margin.
   *
   * @param int|\ChapterThree\AppleNewsAPI\Document\Margin $value
   *   Margin.
   *
   * @return $this
   */
  public function setMargin(int|Margin $value): static {
    $this->margin = $value;
    return $this;
  }

  /**
   * Getter for contentInset.
   *
   * @return \ChapterThree\AppleNewsAPI\Document\ContentInset|bool|null
   */
  public function getContentInset(): ContentInset|bool|null {
    return $this->contentInset;
  }

  /**
   * Setter for contentInset.
   *
   * @param bool|\ChapterThree\AppleNewsAPI\Document\ContentInset $value
   *   ContentInset.
   *
   * @return $this
   *
   * @deprecated No longer part of Apple News Format; use setPadding().
   */
  public function setContentInset(bool|ContentInset $value): static {
    $this->contentInset = $value;
    return $this;
  }

  /**
   * Getter for ignoreDocumentMargin.
   *
   * @return bool|string|null
   */
  public function getIgnoreDocumentMargin(): string|bool|null {
    return $this->ignoreDocumentMargin;
  }

  /**
   * Setter for ignoreDocumentMargin.
   *
   * @param bool|string $value
   *   IgnoreDocumentMargin.
   *
   * @return $this
   */
  public function setIgnoreDocumentMargin(bool|string $value = TRUE): static {
    if ($this->validateIgnoreDocumentMargin($value)) {
      $this->ignoreDocumentMargin = $value;
    }
    return $this;
  }

  /**
   * Getter for ignoreDocumentGutter.
   *
   * @return bool|string|null
   */
  public function getIgnoreDocumentGutter(): string|bool|null {
    return $this->ignoreDocumentGutter;
  }

  /**
   * Setter for ignoreDocumentGutter.
   *
   * @param bool|string $value
   *   IgnoreDocumentGutter.
   *
   * @return $this
   */
  public function setIgnoreDocumentGutter(bool|string $value = TRUE): static {
    if ($this->validateIgnoreDocumentGutter($value)) {
      $this->ignoreDocumentGutter = $value;
    }
    return $this;
  }

  /**
   * Getter for minimumHeight.
   *
   * @return string|int|float|null
   */
  public function getMinimumHeight(): string|int|float|null {
    return $this->minimumHeight;
  }

  /**
   * Setter for minimumHeight.
   *
   * @param int|float|string $value
   *   MinimumHeight.
   *
   * @return $this
   */
  public function setMinimumHeight(int|float|string $value): static {
    if ($this->validateMinimumHeight($value)) {
      $this->minimumHeight = $value;
    }
    return $this;
  }

  /**
   * Getter for maximumContentWidth.
   *
   * @return string|int|float|null
   */
  public function getMaximumContentWidth(): string|int|float|null {
    return $this->maximumContentWidth;
  }

  /**
   * Setter for maximumContentWidth.
   *
   * @param int|float|string $value
   *   maximumContentWidth.
   *
   * @return $this
   */
  public function setMaximumContentWidth(int|float|string $value): static {
    if ($this->validateMaximumContentWidth($value)) {
      $this->maximumContentWidth = $value;
    }
    return $this;
  }

  /**
   * Getter for horizontalContentAlignment.
   *
   * @return string|null
   */
  public function getHorizontalContentAlignment(): ?string {
    return $this->horizontalContentAlignment;
  }

  /**
   * Setter for horizontalContentAlignment.
   *
   * @param string $value
   *   horizontalContentAlignment.
   *
   * @return $this
   */
  public function setHorizontalContentAlignment(string $value = 'center'): static {
    if ($this->validateHorizontalContentAlignment($value)) {
      $this->horizontalContentAlignment = $value;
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
   * Getter for ignoreViewportPadding.
   *
   * @return bool|string|null
   */
  public function getIgnoreViewportPadding(): string|bool|null {
    return $this->ignoreViewportPadding;
  }

  /**
   * Setter for ignoreViewportPadding.
   *
   * @param bool|string $value
   *   IgnoreViewportPadding.
   *
   * @return $this
   */
  public function setIgnoreViewportPadding(bool|string $value): static {
    if (!is_bool($value) && !in_array($value, array('none', 'left', 'right', 'both'), TRUE)) {
      $this->triggerError('ignoreViewportPadding is not valid');
    }
    else {
      $this->ignoreViewportPadding = $value;
    }
    return $this;
  }

  /**
   * Getter for minimumWidth.
   *
   * @return string|int|float|null
   */
  public function getMinimumWidth(): string|int|float|null {
    return $this->minimumWidth;
  }

  /**
   * Setter for minimumWidth.
   *
   * @param int|float|string $value
   *   MinimumWidth.
   *
   * @return $this
   */
  public function setMinimumWidth(int|float|string $value): static {
    $this->minimumWidth = $value;
    return $this;
  }

  /**
   * Getter for maximumWidth.
   *
   * @return string|int|float|null
   */
  public function getMaximumWidth(): string|int|float|null {
    return $this->maximumWidth;
  }

  /**
   * Setter for maximumWidth.
   *
   * @param int|float|string $value
   *   MaximumWidth.
   *
   * @return $this
   */
  public function setMaximumWidth(int|float|string $value): static {
    $this->maximumWidth = $value;
    return $this;
  }

  /**
   * Getter for padding.
   *
   * @return string|\ChapterThree\AppleNewsAPI\Document\Layouts\Padding|int|float|null
   */
  public function getPadding(): Padding|string|int|float|null {
    return $this->padding;
  }

  /**
   * Setter for padding.
   *
   * @param \ChapterThree\AppleNewsAPI\Document\Layouts\Padding|string|float $value
   *   Padding.
   *
   * @return $this
   */
  public function setPadding(Padding|string|float|\Stringable $value): static {
    if (is_object($value) && !$value instanceof Padding) {
      $value = static::stringFromObject($value, __METHOD__);
    }
    $this->padding = $value;
    return $this;
  }

  /**
   * Implements JsonSerializable::jsonSerialize().
   */
  public function jsonSerialize(): mixed {
    $valid = (!isset($this->ignoreDocumentMargin) ||
        $this->validateIgnoreDocumentMargin($this->ignoreDocumentMargin)) &&
      (!isset($this->ignoreDocumentGutter) ||
        $this->validateIgnoreDocumentGutter($this->ignoreDocumentGutter)) &&
      (!isset($this->minimumHeight) ||
        $this->validateMinimumHeight($this->minimumHeight));
    if (!$valid) {
      return NULL;
    }
    return parent::jsonSerialize();
  }

  /**
   * Validates the ignoreDocumentMargin attribute.
   */
  protected function validateIgnoreDocumentMargin(mixed $value): bool {
    if (!is_bool($value) &&
        !in_array($value, ['none', 'left', 'right', 'both'])
    ) {
      $this->triggerError('ignoreDocumentMargin is not valid');
      return FALSE;
    }
    return TRUE;
  }

  /**
   * Validates the ignoreDocumentGutter attribute.
   */
  protected function validateIgnoreDocumentGutter(mixed $value): bool {
    if (!is_bool($value) &&
        !in_array($value, ['none', 'left', 'right', 'both'])
    ) {
      $this->triggerError('ignoreDocumentGutter is not valid');
      return FALSE;
    }
    return TRUE;
  }

  /**
   * Validates the minimumHeight attribute.
   */
  protected function validateMinimumHeight(mixed $value): bool {
    if (!is_int($value) &&
        !$this->isSupportedUnit($value)
    ) {
      $this->triggerError('minimumHeight is not valid');
      return FALSE;
    }
    return TRUE;
  }

  /**
   * Validates the maximumContentWidth attribute.
   */
  protected function validateMaximumContentWidth(mixed $value): bool {
    if (!is_int($value) &&
        !$this->isSupportedUnit($value)
    ) {
      $this->triggerError('maximumContentWidth is not valid');
      return FALSE;
    }
    return TRUE;
  }

  /**
   * Validates the horizontalContentAlignment attribute.
   */
  protected function validateHorizontalContentAlignment(mixed $value): bool {
    if (!in_array($value, ['center', 'left', 'right'])) {
      $this->triggerError('horizontalContentAlignment is not valid');
      return FALSE;
    }
    return TRUE;
  }

}
