<?php

declare(strict_types=1);

/**
 * @file
 * An Apple News Document Gallery.
 */

namespace ChapterThree\AppleNewsAPI\Document\Components;

use ChapterThree\AppleNewsAPI\Document\Base;
use ChapterThree\AppleNewsAPI\Document\GalleryItem;

/**
 * An Apple News Document Gallery.
 */
class Gallery extends Component {

  /** @var \ChapterThree\AppleNewsAPI\Document\GalleryItem[]|null */
  protected $items;

  /**
   * Implements __construct().
   *
   * @param \ChapterThree\AppleNewsAPI\Document\GalleryItem[] $items
   *   GalleryItem items.
   * @param string|int|null $identifier
   *   Identifier.
   */
  public function __construct(array $items, string|int|null $identifier = NULL) {
    parent::__construct('gallery', $identifier);
    $this->setItems($items);
  }

  /**
   * Getter for items.
   *
   * @return \ChapterThree\AppleNewsAPI\Document\GalleryItem[]|null
   */
  public function getItems(): ?array {
    return $this->items;
  }

  /**
   * Setter for items.
   *
   * @param \ChapterThree\AppleNewsAPI\Document\GalleryItem[] $value
   *   Items.
   *
   * @return $this
   */
  public function setItems(array $value): static {
    if (isset($value[0]) &&
        is_object($value[0]) &&
        !$value[0] instanceof GalleryItem
    ) {
      $this->triggerError('Object not of type GalleryItem');
    }
    else {
      $this->items = $value;
    }
    return $this;
  }

}
