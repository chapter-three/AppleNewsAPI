<?php

declare(strict_types=1);

/**
 * @file
 * An Apple News Document TableStrokeStyle.
 */

namespace ChapterThree\AppleNewsAPI\Document\Styles\Tables;

use ChapterThree\AppleNewsAPI\Document\Base;

/**
 * An Apple News Document TableStrokeStyle.
 *
 * The object for defining the color, width, and style of a stroke in a table.
 *
 * Requires Apple News Format 1.8 or later.
 *
 * @see https://developer.apple.com/documentation/applenewsformat/tablestrokestyle
 */
class TableStrokeStyle extends Base {

  /** @var string|null */
  protected $color;
  /** @var string|null */
  protected $style;
  /** @var string|int|float|null */
  protected $width;

  /**
   * Define optional properties.
   *
   * @return string[]
   *   Names of optional properties.
   */
  protected function optional(): array {
    return array_merge(parent::optional(), array(
      'color',
      'style',
      'width',
    ));
  }

  /**
   * Getter for color.
   *
   * @return string|null
   */
  public function getColor(): ?string {
    return $this->color;
  }

  /**
   * Setter for color.
   *
   * @param string $value
   *   Color.
   *
   * @return $this
   */
  public function setColor(string $value): static {
    $this->color = $value;
    return $this;
  }

  /**
   * Getter for style.
   *
   * @return string|null
   */
  public function getStyle(): ?string {
    return $this->style;
  }

  /**
   * Setter for style.
   *
   * @param string $value
   *   Style.
   *
   * @return $this
   */
  public function setStyle(string $value): static {
    if (!in_array($value, array('solid'), TRUE)) {
      $this->triggerError('style is not valid');
    }
    else {
      $this->style = $value;
    }
    return $this;
  }

  /**
   * Getter for width.
   *
   * @return string|int|float|null
   */
  public function getWidth(): string|int|float|null {
    return $this->width;
  }

  /**
   * Setter for width.
   *
   * @param int|float|string $value
   *   Width.
   *
   * @return $this
   */
  public function setWidth(int|float|string $value): static {
    $this->width = $value;
    return $this;
  }

}
