<?php

declare(strict_types=1);

/**
 * @file
 * An Apple News Document MapItem.
 */

namespace ChapterThree\AppleNewsAPI\Document;

/**
 * An Apple News Document MapItem.
 *
 * An object used in a map component for specifying the location of a map pin.
 *
 * Requires Apple News Format 1.7 or later.
 *
 * @see https://developer.apple.com/documentation/applenewsformat/mapitem
 */
class MapItem extends Base {

  /** @var int|float|null */
  protected $latitude;
  /** @var int|float|null */
  protected $longitude;
  /** @var string|null */
  protected $caption;

  /**
   * Implements __construct().
   *
   * @param int|float $latitude
   *   Latitude.
   * @param int|float $longitude
   *   Longitude.
   */
  public function __construct(int|float $latitude, int|float $longitude) {
    $this->setLatitude($latitude);
    $this->setLongitude($longitude);
  }

  /**
   * Define optional properties.
   *
   * @return string[]
   *   Names of optional properties.
   */
  protected function optional(): array {
    return array_merge(parent::optional(), array(
      'caption',
    ));
  }

  /**
   * Getter for latitude.
   *
   * @return int|float|null
   */
  public function getLatitude(): int|float|null {
    return $this->latitude;
  }

  /**
   * Setter for latitude.
   *
   * @param int|float $value
   *   Latitude.
   *
   * @return $this
   */
  public function setLatitude(int|float $value): static {
    $this->latitude = $value;
    return $this;
  }

  /**
   * Getter for longitude.
   *
   * @return int|float|null
   */
  public function getLongitude(): int|float|null {
    return $this->longitude;
  }

  /**
   * Setter for longitude.
   *
   * @param int|float $value
   *   Longitude.
   *
   * @return $this
   */
  public function setLongitude(int|float $value): static {
    $this->longitude = $value;
    return $this;
  }

  /**
   * Getter for caption.
   *
   * @return string|null
   */
  public function getCaption(): ?string {
    return $this->caption;
  }

  /**
   * Setter for caption.
   *
   * @param string $value
   *   Caption.
   *
   * @return $this
   */
  public function setCaption(string $value): static {
    $this->caption = $value;
    return $this;
  }

}
