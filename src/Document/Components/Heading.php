<?php

declare(strict_types=1);

/**
 * @file
 * An Apple News Document Heading.
 */

namespace ChapterThree\AppleNewsAPI\Document\Components;

/**
 * An Apple News Document Heading Component.
 */
class Heading extends Text {

  /**
   * Implements __construct().
   *
   * @param string $text
   *   Text.
   * @param string|int|null $identifier
   *   Identifier.
   */
  public function __construct(string $text, string|int|null $identifier = NULL) {
    parent::__construct('heading', $text, $identifier);
  }

  /**
   * Setter for role.
   *
   * @param string $value
   *   One of "heading" or "heading1" through "heading6", defaults to "heading".
   *
   * @return $this
   */
  public function setRole(string $value): static {
    $this->validateRole($value);
    return parent::setRole($value);
  }

  /**
   * Implements JsonSerializable::jsonSerialize().
   */
  public function jsonSerialize(): mixed {
    if (!$this->validateRole($this->role)) {
      return NULL;
    }
    return parent::jsonSerialize();
  }

  /**
   * Validates the role attribute.
   */
  protected function validateRole(mixed $value): bool {
    if (!is_string($value) || !preg_match('/^heading[1-6]?$/', $value)) {
      $this->triggerError('Heading not one of "heading" or "heading1" through "heading6"');
      return FALSE;
    }
    return TRUE;
  }

}
