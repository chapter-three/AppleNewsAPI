<?php

declare(strict_types=1);

/**
 * @file
 * An Apple News Document Divider.
 */

namespace ChapterThree\AppleNewsAPI\Document\Components;

use ChapterThree\AppleNewsAPI\Document\Base;
use ChapterThree\AppleNewsAPI\Document\Styles\StrokeStyle;

/**
 * An Apple News Document Divider.
 */
class Divider extends Component {

  /** @var \ChapterThree\AppleNewsAPI\Document\Styles\StrokeStyle|string|null */
  protected $stroke;

  /**
   * Implements __construct().
   *
   * @param string|int|null $identifier
   *   Identifier.
   */
  public function __construct(string|int|null $identifier = NULL) {
    parent::__construct('divider', $identifier);
  }

  /**
   * {@inheritdoc}
   *
   * @return string[]
   *   Names of optional properties.
   */
  protected function optional(): array {
    return array_merge(parent::optional(), array(
      'stroke',
    ));
  }

  /**
   * Getter for Stroke.
   *
   * @return \ChapterThree\AppleNewsAPI\Document\Styles\StrokeStyle|string|null
   */
  public function getStroke(): StrokeStyle|string|null {
    return $this->stroke;
  }

  /**
   * Setter for Stroke.
   *
   * @param StrokeStyle|string $stroke
   *   StrokeStyle.
   *
   * @return $this
   */
  public function setStroke(StrokeStyle|string|\Stringable $stroke): static {
    if (is_object($stroke) && !$stroke instanceof StrokeStyle) {
      $stroke = static::stringFromObject($stroke, __METHOD__);
    }
    if (is_string($stroke) && $stroke !== 'none') {
      $this->triggerError('stroke only accepts the string "none".');
      return $this;
    }
    $this->stroke = $stroke;
    return $this;
  }

}
