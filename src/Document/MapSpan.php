<?php

declare(strict_types=1);

/**
 * @file
 * An Apple News Document MapSpan.
 */

namespace ChapterThree\AppleNewsAPI\Document;

/**
 * An Apple News Document MapSpan.
 *
 * An object used in a map or place component for defining the visible area
 * of the map.
 *
 * Requires Apple News Format 1.7 or later.
 *
 * @see https://developer.apple.com/documentation/applenewsformat/mapspan
 */
class MapSpan extends Base {

  /** @var int|float|null */
  protected $latitudeDelta;
  /** @var int|float|null */
  protected $longitudeDelta;

  /**
   * Implements __construct().
   *
   * @param int|float $latitude_delta
   *   LatitudeDelta.
   * @param int|float $longitude_delta
   *   LongitudeDelta.
   */
  public function __construct(int|float $latitude_delta, int|float $longitude_delta) {
    $this->setLatitudeDelta($latitude_delta);
    $this->setLongitudeDelta($longitude_delta);
  }

  /**
   * Getter for latitudeDelta.
   *
   * @return int|float|null
   */
  public function getLatitudeDelta(): int|float|null {
    return $this->latitudeDelta;
  }

  /**
   * Setter for latitudeDelta.
   *
   * @param int|float $value
   *   LatitudeDelta.
   *
   * @return $this
   */
  public function setLatitudeDelta(int|float $value): static {
    $this->latitudeDelta = $value;
    return $this;
  }

  /**
   * Getter for longitudeDelta.
   *
   * @return int|float|null
   */
  public function getLongitudeDelta(): int|float|null {
    return $this->longitudeDelta;
  }

  /**
   * Setter for longitudeDelta.
   *
   * @param int|float $value
   *   LongitudeDelta.
   *
   * @return $this
   */
  public function setLongitudeDelta(int|float $value): static {
    $this->longitudeDelta = $value;
    return $this;
  }

}
