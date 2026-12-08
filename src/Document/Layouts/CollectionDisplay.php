<?php

declare(strict_types=1);

/**
 * @file
 * An Apple News Document CollectionDisplay.
 */

namespace ChapterThree\AppleNewsAPI\Document\Layouts;

use ChapterThree\AppleNewsAPI\Document\Base;

/**
 * An Apple News Document CollectionDisplay.
 *
 * An object used in any container component type to define how the
 * collection of child components is presented.
 *
 * Requires Apple News Format 1.7 or later.
 *
 * @see https://developer.apple.com/documentation/applenewsformat/collectiondisplay
 */
class CollectionDisplay extends Base {

  /** @var string|null */
  protected $type;
  /** @var string|null */
  protected $alignment;
  /** @var string|null */
  protected $distribution;
  /** @var string|int|float|null */
  protected $gutter;
  /** @var string|int|float|null */
  protected $maximumWidth;
  /** @var string|int|float|null */
  protected $minimumWidth;
  /** @var string|int|float|null */
  protected $rowSpacing;
  /** @var bool|null */
  protected $variableSizing;
  /** @var string|null */
  protected $widows;

  /**
   * Implements __construct().
   */
  public function __construct() {
    $this->type = 'collection';
  }

  /**
   * Define optional properties.
   *
   * @return string[]
   *   Names of optional properties.
   */
  protected function optional(): array {
    return array_merge(parent::optional(), array(
      'alignment',
      'distribution',
      'gutter',
      'maximumWidth',
      'minimumWidth',
      'rowSpacing',
      'variableSizing',
      'widows',
    ));
  }

  /**
   * Getter for type.
   *
   * @return string|null
   */
  public function getType(): ?string {
    return $this->type;
  }

  /**
   * Getter for alignment.
   *
   * @return string|null
   */
  public function getAlignment(): ?string {
    return $this->alignment;
  }

  /**
   * Setter for alignment.
   *
   * @param string $value
   *   Alignment.
   *
   * @return $this
   */
  public function setAlignment(string $value): static {
    if (!in_array($value, array('left', 'center', 'right'), TRUE)) {
      $this->triggerError('alignment is not valid');
    }
    else {
      $this->alignment = $value;
    }
    return $this;
  }

  /**
   * Getter for distribution.
   *
   * @return string|null
   */
  public function getDistribution(): ?string {
    return $this->distribution;
  }

  /**
   * Setter for distribution.
   *
   * @param string $value
   *   Distribution.
   *
   * @return $this
   */
  public function setDistribution(string $value): static {
    if (!in_array($value, array('wide', 'narrow'), TRUE)) {
      $this->triggerError('distribution is not valid');
    }
    else {
      $this->distribution = $value;
    }
    return $this;
  }

  /**
   * Getter for gutter.
   *
   * @return string|int|float|null
   */
  public function getGutter(): string|int|float|null {
    return $this->gutter;
  }

  /**
   * Setter for gutter.
   *
   * @param int|float|string $value
   *   Gutter.
   *
   * @return $this
   */
  public function setGutter(int|float|string $value): static {
    $this->gutter = $value;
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
   * Getter for rowSpacing.
   *
   * @return string|int|float|null
   */
  public function getRowSpacing(): string|int|float|null {
    return $this->rowSpacing;
  }

  /**
   * Setter for rowSpacing.
   *
   * @param int|float|string $value
   *   RowSpacing.
   *
   * @return $this
   */
  public function setRowSpacing(int|float|string $value): static {
    $this->rowSpacing = $value;
    return $this;
  }

  /**
   * Getter for variableSizing.
   *
   * @return bool|null
   */
  public function getVariableSizing(): ?bool {
    return $this->variableSizing;
  }

  /**
   * Setter for variableSizing.
   *
   * @param bool $value
   *   VariableSizing.
   *
   * @return $this
   */
  public function setVariableSizing(bool $value): static {
    $this->variableSizing = (bool) $value;
    return $this;
  }

  /**
   * Getter for widows.
   *
   * @return string|null
   */
  public function getWidows(): ?string {
    return $this->widows;
  }

  /**
   * Setter for widows.
   *
   * @param string $value
   *   Widows.
   *
   * @return $this
   */
  public function setWidows(string $value): static {
    if (!in_array($value, array('equalize', 'optimize', 'allow'), TRUE)) {
      $this->triggerError('widows is not valid');
    }
    else {
      $this->widows = $value;
    }
    return $this;
  }

}
