<?php

declare(strict_types=1);

/**
 * @file
 * An Apple News Document ListItemStyle.
 */

namespace ChapterThree\AppleNewsAPI\Document\Styles;

use ChapterThree\AppleNewsAPI\Document\Base;

/**
 * An Apple News Document ListItemStyle.
 *
 * The object for defining the style for bulleted or numbered lists in an
 * article.
 *
 * Requires Apple News Format 1.7 or later.
 *
 * @see https://developer.apple.com/documentation/applenewsformat/listitemstyle
 */
class ListItemStyle extends Base {

  /** @var string|null */
  protected $type;
  /** @var string|null */
  protected $character;

  /**
   * Implements __construct().
   *
   * @param string $type
   *   Type.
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
      'character',
    ));
  }

  /**
   * Getter for type.
   *
   * @return string|null
   */
  public function getType(): ?string {
    return $this->type;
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
    if (!in_array($value, array('bullet', 'decimal', 'lower_roman', 'upper_roman', 'lower_alphabetical', 'upper_alphabetical', 'character', 'none'), TRUE)) {
      $this->triggerError('type is not valid');
    }
    else {
      $this->type = $value;
    }
    return $this;
  }

  /**
   * Getter for character.
   *
   * @return string|null
   */
  public function getCharacter(): ?string {
    return $this->character;
  }

  /**
   * Setter for character.
   *
   * @param string $value
   *   Character.
   *
   * @return $this
   */
  public function setCharacter(string $value): static {
    $this->character = $value;
    return $this;
  }

}
