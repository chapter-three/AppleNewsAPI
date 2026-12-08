<?php

declare(strict_types=1);

/**
 * @file
 * An Apple News Document DataTableSorting.
 */

namespace ChapterThree\AppleNewsAPI\Document\Tables;

use ChapterThree\AppleNewsAPI\Document\Base;

/**
 * An Apple News Document DataTableSorting.
 *
 * A data category by which to sort the table in descending or ascending
 * order.
 *
 * Requires Apple News Format 1.7 or later.
 *
 * @see https://developer.apple.com/documentation/applenewsformat/datatablesorting
 */
class DataTableSorting extends Base {

  /** @var string|null */
  protected $descriptor;
  /** @var string|null */
  protected $direction;

  /**
   * Implements __construct().
   *
   * @param string $descriptor
   *   Descriptor.
   * @param string $direction
   *   Direction.
   */
  public function __construct(string $descriptor, string $direction) {
    $this->setDescriptor($descriptor);
    $this->setDirection($direction);
  }

  /**
   * Getter for descriptor.
   *
   * @return string|null
   */
  public function getDescriptor(): ?string {
    return $this->descriptor;
  }

  /**
   * Setter for descriptor.
   *
   * @param string $value
   *   Descriptor.
   *
   * @return $this
   */
  public function setDescriptor(string $value): static {
    $this->descriptor = $value;
    return $this;
  }

  /**
   * Getter for direction.
   *
   * @return string|null
   */
  public function getDirection(): ?string {
    return $this->direction;
  }

  /**
   * Setter for direction.
   *
   * @param string $value
   *   Direction.
   *
   * @return $this
   */
  public function setDirection(string $value): static {
    if (!in_array($value, array('ascending', 'descending'), TRUE)) {
      $this->triggerError('direction is not valid');
    }
    else {
      $this->direction = $value;
    }
    return $this;
  }

}
