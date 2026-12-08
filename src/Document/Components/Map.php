<?php

declare(strict_types=1);

/**
 * @file
 * An Apple News Document Map.
 */

namespace ChapterThree\AppleNewsAPI\Document\Components;

use ChapterThree\AppleNewsAPI\Document\MapItem;
use ChapterThree\AppleNewsAPI\Document\MapSpan;

/**
 * An Apple News Document Map.
 *
 * The component for adding a map.
 *
 * Requires Apple News Format 1.7 or later.
 *
 * @see https://developer.apple.com/documentation/applenewsformat/map
 */
class Map extends Component {

  /** @var int|float|null */
  protected $latitude;
  /** @var int|float|null */
  protected $longitude;
  /** @var string|null */
  protected $accessibilityCaption;
  /** @var string|null */
  protected $caption;
  /** @var \ChapterThree\AppleNewsAPI\Document\MapItem[]|null */
  protected $items;
  /** @var string|null */
  protected $mapType;
  /** @var \ChapterThree\AppleNewsAPI\Document\MapSpan|null */
  protected $span;

  /**
   * Implements __construct().
   *
   * @param int|float $latitude
   *   Latitude.
   * @param int|float $longitude
   *   Longitude.
   * @param string|int|null $identifier
   *   Identifier.
   */
  public function __construct(int|float $latitude, int|float $longitude, string|int|null $identifier = NULL) {
    parent::__construct('map', $identifier);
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
      'accessibilityCaption',
      'caption',
      'items',
      'mapType',
      'span',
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
   * Getter for accessibilityCaption.
   *
   * @return string|null
   */
  public function getAccessibilityCaption(): ?string {
    return $this->accessibilityCaption;
  }

  /**
   * Setter for accessibilityCaption.
   *
   * @param string $value
   *   AccessibilityCaption.
   *
   * @return $this
   */
  public function setAccessibilityCaption(string $value): static {
    $this->accessibilityCaption = $value;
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

  /**
   * Getter for items.
   *
   * @return \ChapterThree\AppleNewsAPI\Document\MapItem[]|null
   */
  public function getItems(): ?array {
    return $this->items;
  }

  /**
   * Setter for items.
   *
   * @param \ChapterThree\AppleNewsAPI\Document\MapItem[] $value
   *   Items.
   *
   * @return $this
   */
  public function setItems(array $value): static {
    $this->items = array();
    foreach ($value as $item) {
      $this->addItem($item);
    }
    return $this;
  }

  /**
   * Adds an item to items.
   *
   * @param \ChapterThree\AppleNewsAPI\Document\MapItem $value
   *   Item.
   *
   * @return $this
   */
  public function addItem(MapItem $value): static {
    $this->items[] = $value;
    return $this;
  }

  /**
   * Getter for mapType.
   *
   * @return string|null
   */
  public function getMapType(): ?string {
    return $this->mapType;
  }

  /**
   * Setter for mapType.
   *
   * @param string $value
   *   MapType.
   *
   * @return $this
   */
  public function setMapType(string $value): static {
    if (!in_array($value, array('standard', 'hybrid', 'satellite'), TRUE)) {
      $this->triggerError('mapType is not valid');
    }
    else {
      $this->mapType = $value;
    }
    return $this;
  }

  /**
   * Getter for span.
   *
   * @return \ChapterThree\AppleNewsAPI\Document\MapSpan|null
   */
  public function getSpan(): ?MapSpan {
    return $this->span;
  }

  /**
   * Setter for span.
   *
   * @param \ChapterThree\AppleNewsAPI\Document\MapSpan $value
   *   Span.
   *
   * @return $this
   */
  public function setSpan(MapSpan $value): static {
    $this->span = $value;
    return $this;
  }

}
