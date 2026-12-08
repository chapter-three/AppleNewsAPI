<?php

declare(strict_types=1);

/**
 * @file
 * An Apple News Document HTMLTable.
 */

namespace ChapterThree\AppleNewsAPI\Document\Components;

/**
 * An Apple News Document HTMLTable.
 *
 * The component for adding tables with HTML data.
 *
 * Requires Apple News Format 1.7 or later.
 *
 * @see https://developer.apple.com/documentation/applenewsformat/htmltable
 */
class HTMLTable extends Component {

  /** @var string|null */
  protected $html;

  /**
   * Implements __construct().
   *
   * @param string $html
   *   Html.
   * @param string|int|null $identifier
   *   Identifier.
   */
  public function __construct(string $html, string|int|null $identifier = NULL) {
    parent::__construct('htmltable', $identifier);
    $this->setHtml($html);
  }

  /**
   * Getter for html.
   *
   * @return string|null
   */
  public function getHtml(): ?string {
    return $this->html;
  }

  /**
   * Setter for html.
   *
   * @param string $value
   *   Html.
   *
   * @return $this
   */
  public function setHtml(string $value): static {
    $this->html = $value;
    return $this;
  }

}
