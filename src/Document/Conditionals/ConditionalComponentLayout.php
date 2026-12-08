<?php

declare(strict_types=1);

/**
 * @file
 * An Apple News Document ConditionalComponentLayout.
 */

namespace ChapterThree\AppleNewsAPI\Document\Conditionals;

use ChapterThree\AppleNewsAPI\Document\Layouts\Padding;
use ChapterThree\AppleNewsAPI\Document\Margin;

/**
 * An Apple News Document ConditionalComponentLayout.
 *
 * The object for defining conditional properties for a component layout, and
 * when the conditional properties are in effect.
 *
 * Requires Apple News Format 1.9 or later.
 *
 * @see https://developer.apple.com/documentation/applenewsformat/conditionalcomponentlayout
 */
class ConditionalComponentLayout extends Conditional {

  /** @var int|null */
  protected $columnSpan;
  /** @var int|null */
  protected $columnStart;
  /** @var string|null */
  protected $horizontalContentAlignment;
  /** @var bool|string|null */
  protected $ignoreDocumentGutter;
  /** @var bool|string|null */
  protected $ignoreDocumentMargin;
  /** @var \ChapterThree\AppleNewsAPI\Document\Margin|int|null */
  protected $margin;
  /** @var string|int|float|null */
  protected $maximumContentWidth;
  /** @var string|int|float|null */
  protected $maximumWidth;
  /** @var string|int|float|null */
  protected $minimumHeight;
  /** @var string|int|float|null */
  protected $minimumWidth;
  /** @var string|\ChapterThree\AppleNewsAPI\Document\Layouts\Padding|int|float|null */
  protected $padding;
  /** @var bool|string|null */
  protected $ignoreViewportPadding;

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
      'columnSpan',
      'columnStart',
      'horizontalContentAlignment',
      'ignoreDocumentGutter',
      'ignoreDocumentMargin',
      'margin',
      'maximumContentWidth',
      'maximumWidth',
      'minimumHeight',
      'minimumWidth',
      'padding',
      'ignoreViewportPadding',
    ));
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
   *   HorizontalContentAlignment.
   *
   * @return $this
   */
  public function setHorizontalContentAlignment(string $value): static {
    if (!in_array($value, array('left', 'center', 'right'), TRUE)) {
      $this->triggerError('horizontalContentAlignment is not valid');
    }
    else {
      $this->horizontalContentAlignment = $value;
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
  public function setIgnoreDocumentGutter(bool|string $value): static {
    if (!is_bool($value) && !in_array($value, array('none', 'left', 'right', 'both'), TRUE)) {
      $this->triggerError('ignoreDocumentGutter is not valid');
    }
    else {
      $this->ignoreDocumentGutter = $value;
    }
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
  public function setIgnoreDocumentMargin(bool|string $value): static {
    if (!is_bool($value) && !in_array($value, array('none', 'left', 'right', 'both'), TRUE)) {
      $this->triggerError('ignoreDocumentMargin is not valid');
    }
    else {
      $this->ignoreDocumentMargin = $value;
    }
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
   * @param \ChapterThree\AppleNewsAPI\Document\Margin|int $value
   *   Margin.
   *
   * @return $this
   */
  public function setMargin(Margin|int $value): static {
    $this->margin = $value;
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
   *   MaximumContentWidth.
   *
   * @return $this
   */
  public function setMaximumContentWidth(int|float|string $value): static {
    $this->maximumContentWidth = $value;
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
    $this->minimumHeight = $value;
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

}
