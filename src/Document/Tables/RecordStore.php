<?php

declare(strict_types=1);

/**
 * @file
 * An Apple News Document RecordStore.
 */

namespace ChapterThree\AppleNewsAPI\Document\Tables;

use ChapterThree\AppleNewsAPI\Document\Base;

/**
 * An Apple News Document RecordStore.
 *
 * The object that contains JSON data for a data table.
 *
 * Requires Apple News Format 1.7 or later.
 *
 * @see https://developer.apple.com/documentation/applenewsformat/recordstore
 */
class RecordStore extends Base {

  /** @var \ChapterThree\AppleNewsAPI\Document\Tables\DataDescriptor[]|null */
  protected $descriptors;
  /** @var array<int, array<string, mixed>>|null */
  protected $records;

  /**
   * Implements __construct().
   *
   * @param \ChapterThree\AppleNewsAPI\Document\Tables\DataDescriptor[] $descriptors
   *   Descriptors.
   * @param array<int, array<string, mixed>> $records
   *   Records.
   */
  public function __construct(array $descriptors, array $records) {
    $this->setDescriptors($descriptors);
    $this->setRecords($records);
  }

  /**
   * Getter for descriptors.
   *
   * @return \ChapterThree\AppleNewsAPI\Document\Tables\DataDescriptor[]|null
   */
  public function getDescriptors(): ?array {
    return $this->descriptors;
  }

  /**
   * Setter for descriptors.
   *
   * @param \ChapterThree\AppleNewsAPI\Document\Tables\DataDescriptor[] $value
   *   Descriptors.
   *
   * @return $this
   */
  public function setDescriptors(array $value): static {
    $this->descriptors = array();
    foreach ($value as $item) {
      $this->addDescriptor($item);
    }
    return $this;
  }

  /**
   * Adds an item to descriptors.
   *
   * @param \ChapterThree\AppleNewsAPI\Document\Tables\DataDescriptor $value
   *   Descriptor.
   *
   * @return $this
   */
  public function addDescriptor(DataDescriptor $value): static {
    $this->descriptors[] = $value;
    return $this;
  }

  /**
   * Getter for records.
   *
   * @return array<int, array<string, mixed>>|null
   */
  public function getRecords(): ?array {
    return $this->records;
  }

  /**
   * Setter for records.
   *
   * @param array<int, array<string, mixed>> $value
   *   Records.
   *
   * @return $this
   */
  public function setRecords(array $value): static {
    $this->records = array_values($value);
    return $this;
  }

  /**
   * Adds an item to records.
   *
   * @param array<string, mixed> $value
   *   Record.
   *
   * @return $this
   */
  public function addRecord(array $value): static {
    $this->records[] = $value;
    return $this;
  }

}
