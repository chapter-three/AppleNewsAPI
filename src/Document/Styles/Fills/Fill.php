<?php

declare(strict_types=1);

/**
 * @file
 * An Apple News Document Fill.
 */

namespace ChapterThree\AppleNewsAPI\Document\Styles\Fills;

use ChapterThree\AppleNewsAPI\Document\Base;

/**
 * An Apple News Document Fill.
 */
abstract class Fill extends Base {

  /** @var string|null */
  protected $type;
  /** @var string|null */
  protected $attachment;

  /**
   * Implements __construct().
   *
   * @param string $type
   *   Text.
   */
  public function __construct(string $type) {
    $this->setType($type);
  }

  /**
   * Define optional properties.
   *
   * @return string[]
   *   Names of optional properties.
   */
  protected function optional(): array {
    return array_merge(parent::optional(), array(
      'attachment',
    ));
  }

  /**
   * Getter for type.
   */
  public function getType(): string {
    return (string) $this->type;
  }

  /**
   * Setter for type.
   *
   * @param string $value
   *   Type.
   *
   * @return $this
   */
  public function setType(string $value): static {
    $this->type = $value;
    return $this;
  }

  /**
   * Getter for attachment.
   *
   * @return string|null
   */
  public function getAttachment(): ?string {
    return $this->attachment;
  }

  /**
   * Setter for attachment.
   *
   * @param string $value
   *   Attachment.
   *
   * @return $this
   */
  public function setAttachment(string $value): static {
    $this->attachment = $value;
    return $this;
  }

}
