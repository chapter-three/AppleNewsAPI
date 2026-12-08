<?php

declare(strict_types=1);

/**
 * @file
 * An Apple News Document DataTable.
 */

namespace ChapterThree\AppleNewsAPI\Document\Components;

use ChapterThree\AppleNewsAPI\Document\Tables\DataTableSorting;
use ChapterThree\AppleNewsAPI\Document\Tables\RecordStore;

/**
 * An Apple News Document DataTable.
 *
 * The component for adding a JSON data table.
 *
 * Requires Apple News Format 1.7 or later.
 *
 * @see https://developer.apple.com/documentation/applenewsformat/datatable
 */
class DataTable extends Component {

  /** @var \ChapterThree\AppleNewsAPI\Document\Tables\RecordStore|null */
  protected $data;
  /** @var string|null */
  protected $dataOrientation;
  /** @var bool|null */
  protected $showDescriptorLabels;
  /** @var \ChapterThree\AppleNewsAPI\Document\Tables\DataTableSorting[]|null */
  protected $sortBy;

  /**
   * Implements __construct().
   *
   * @param \ChapterThree\AppleNewsAPI\Document\Tables\RecordStore $data
   *   Data.
   * @param string|int|null $identifier
   *   Identifier.
   */
  public function __construct(RecordStore $data, string|int|null $identifier = NULL) {
    parent::__construct('datatable', $identifier);
    $this->setData($data);
  }

  /**
   * Define optional properties.
   *
   * @return string[]
   *   Names of optional properties.
   */
  protected function optional(): array {
    return array_merge(parent::optional(), array(
      'dataOrientation',
      'showDescriptorLabels',
      'sortBy',
    ));
  }

  /**
   * Getter for data.
   *
   * @return \ChapterThree\AppleNewsAPI\Document\Tables\RecordStore|null
   */
  public function getData(): ?RecordStore {
    return $this->data;
  }

  /**
   * Setter for data.
   *
   * @param \ChapterThree\AppleNewsAPI\Document\Tables\RecordStore $value
   *   Data.
   *
   * @return $this
   */
  public function setData(RecordStore $value): static {
    $this->data = $value;
    return $this;
  }

  /**
   * Getter for dataOrientation.
   *
   * @return string|null
   */
  public function getDataOrientation(): ?string {
    return $this->dataOrientation;
  }

  /**
   * Setter for dataOrientation.
   *
   * @param string $value
   *   DataOrientation.
   *
   * @return $this
   */
  public function setDataOrientation(string $value): static {
    if (!in_array($value, array('horizontal', 'vertical'), TRUE)) {
      $this->triggerError('dataOrientation is not valid');
    }
    else {
      $this->dataOrientation = $value;
    }
    return $this;
  }

  /**
   * Getter for showDescriptorLabels.
   *
   * @return bool|null
   */
  public function getShowDescriptorLabels(): ?bool {
    return $this->showDescriptorLabels;
  }

  /**
   * Setter for showDescriptorLabels.
   *
   * @param bool $value
   *   ShowDescriptorLabels.
   *
   * @return $this
   */
  public function setShowDescriptorLabels(bool $value): static {
    $this->showDescriptorLabels = (bool) $value;
    return $this;
  }

  /**
   * Getter for sortBy.
   *
   * @return \ChapterThree\AppleNewsAPI\Document\Tables\DataTableSorting[]|null
   */
  public function getSortBy(): ?array {
    return $this->sortBy;
  }

  /**
   * Setter for sortBy.
   *
   * @param \ChapterThree\AppleNewsAPI\Document\Tables\DataTableSorting[] $value
   *   SortBy.
   *
   * @return $this
   */
  public function setSortBy(array $value): static {
    $this->sortBy = array();
    foreach ($value as $item) {
      $this->addSortBy($item);
    }
    return $this;
  }

  /**
   * Adds an item to sortBy.
   *
   * @param \ChapterThree\AppleNewsAPI\Document\Tables\DataTableSorting $value
   *   SortBy.
   *
   * @return $this
   */
  public function addSortBy(DataTableSorting $value): static {
    $this->sortBy[] = $value;
    return $this;
  }

}
