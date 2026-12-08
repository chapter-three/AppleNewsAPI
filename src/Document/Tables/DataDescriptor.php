<?php

declare(strict_types=1);

/**
 * @file
 * An Apple News Document DataDescriptor.
 */

namespace ChapterThree\AppleNewsAPI\Document\Tables;

use ChapterThree\AppleNewsAPI\Document\Base;
use ChapterThree\AppleNewsAPI\Document\FormattedText;

/**
 * An Apple News Document DataDescriptor.
 *
 * The object for providing the data type, data formatting, and label for a
 * field in a table.
 *
 * Requires Apple News Format 1.7 or later.
 *
 * @see https://developer.apple.com/documentation/applenewsformat/datadescriptor
 */
class DataDescriptor extends Base {

  /** @var string|null */
  protected $dataType;
  /** @var string|null */
  protected $key;
  /** @var \ChapterThree\AppleNewsAPI\Document\FormattedText|string|null */
  protected $label;
  /** @var \ChapterThree\AppleNewsAPI\Document\Tables\DataFormat|null */
  protected $format;
  /** @var string|null */
  protected $identifier;

  /**
   * Implements __construct().
   *
   * @param string $data_type
   *   DataType.
   * @param string $key
   *   Key.
   * @param FormattedText|string $label
   *   Label.
   */
  public function __construct(string $data_type, string $key, FormattedText|string|\Stringable $label) {
    $this->setDataType($data_type);
    $this->setKey($key);
    $this->setLabel($label);
  }

  /**
   * Define optional properties.
   *
   * @return string[]
   *   Names of optional properties.
   */
  protected function optional(): array {
    return array_merge(parent::optional(), array(
      'format',
      'identifier',
    ));
  }

  /**
   * Getter for dataType.
   *
   * @return string|null
   */
  public function getDataType(): ?string {
    return $this->dataType;
  }

  /**
   * Setter for dataType.
   *
   * @param string $value
   *   DataType.
   *
   * @return $this
   */
  public function setDataType(string $value): static {
    if (!in_array($value, array('string', 'text', 'image', 'number', 'integer', 'float'), TRUE)) {
      $this->triggerError('dataType is not valid');
    }
    else {
      $this->dataType = $value;
    }
    return $this;
  }

  /**
   * Getter for key.
   *
   * @return string|null
   */
  public function getKey(): ?string {
    return $this->key;
  }

  /**
   * Setter for key.
   *
   * @param string $value
   *   Key.
   *
   * @return $this
   */
  public function setKey(string $value): static {
    $this->key = $value;
    return $this;
  }

  /**
   * Getter for label.
   *
   * @return \ChapterThree\AppleNewsAPI\Document\FormattedText|string|null
   */
  public function getLabel(): FormattedText|string|null {
    return $this->label;
  }

  /**
   * Setter for label.
   *
   * @param \ChapterThree\AppleNewsAPI\Document\FormattedText|string $value
   *   Label.
   *
   * @return $this
   */
  public function setLabel(FormattedText|string|\Stringable $value): static {
    if (is_object($value) && !$value instanceof FormattedText) {
      $value = static::stringFromObject($value, __METHOD__);
    }
    $this->label = $value;
    return $this;
  }

  /**
   * Getter for format.
   *
   * @return \ChapterThree\AppleNewsAPI\Document\Tables\DataFormat|null
   */
  public function getFormat(): ?DataFormat {
    return $this->format;
  }

  /**
   * Setter for format.
   *
   * @param \ChapterThree\AppleNewsAPI\Document\Tables\DataFormat $value
   *   Format.
   *
   * @return $this
   */
  public function setFormat(DataFormat $value): static {
    $this->format = $value;
    return $this;
  }

  /**
   * Getter for identifier.
   *
   * @return string|null
   */
  public function getIdentifier(): ?string {
    return $this->identifier;
  }

  /**
   * Setter for identifier.
   *
   * @param string $value
   *   Identifier.
   *
   * @return $this
   */
  public function setIdentifier(string $value): static {
    $this->identifier = $value;
    return $this;
  }

}
