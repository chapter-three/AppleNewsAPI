<?php

declare(strict_types=1);

/**
 * @file
 * An Apple News Document Issue.
 */

namespace ChapterThree\AppleNewsAPI\Document;

/**
 * An Apple News Document Issue.
 *
 * The object for defining information about an issue.
 *
 * Requires Apple News Format 1.11 or later.
 *
 * @see https://developer.apple.com/documentation/applenewsformat/issue
 */
class Issue extends Base {

  /** @var string|null */
  protected $identifier;
  /** @var int|float|null */
  protected $order;
  /** @var string|null */
  protected $tocByline;

  /**
   * Implements __construct().
   *
   * @param string $identifier
   *   Identifier.
   */
  public function __construct(string $identifier) {
    $this->setIdentifier($identifier);
  }

  /**
   * Define optional properties.
   *
   * @return string[]
   *   Names of optional properties.
   */
  protected function optional(): array {
    return array_merge(parent::optional(), array(
      'order',
      'tocByline',
    ));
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

  /**
   * Getter for order.
   *
   * @return int|float|null
   */
  public function getOrder(): int|float|null {
    return $this->order;
  }

  /**
   * Setter for order.
   *
   * @param int|float $value
   *   Order.
   *
   * @return $this
   */
  public function setOrder(int|float $value): static {
    $this->order = $value;
    return $this;
  }

  /**
   * Getter for tocByline.
   *
   * @return string|null
   */
  public function getTocByline(): ?string {
    return $this->tocByline;
  }

  /**
   * Setter for tocByline.
   *
   * @param string $value
   *   TocByline.
   *
   * @return $this
   */
  public function setTocByline(string $value): static {
    $this->tocByline = $value;
    return $this;
  }

}
