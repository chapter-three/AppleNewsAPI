<?php

declare(strict_types=1);

/**
 * @file
 * An Apple News Document Section.
 */

namespace ChapterThree\AppleNewsAPI\Document\Components;

use ChapterThree\AppleNewsAPI\Document\Base;
use ChapterThree\AppleNewsAPI\Document\Animations\Scenes\Scene;

/**
 * An Apple News Document Section.
 */
class Section extends ComponentNested {

  /** @var \ChapterThree\AppleNewsAPI\Document\Animations\Scenes\Scene|null */
  protected $scene;

  /**
   * Implements __construct().
   *
   * @param string|int|null $identifier
   *   Identifier.
   */
  public function __construct(string|int|null $identifier = NULL) {
    parent::__construct('section', $identifier);
  }

  /**
   * {@inheritdoc}
   *
   * @return string[]
   *   Names of optional properties.
   */
  protected function optional(): array {
    return array_merge(parent::optional(), array(
      'scene',
    ));
  }

  /**
   * Getter for scene.
   *
   * @return \ChapterThree\AppleNewsAPI\Document\Animations\Scenes\Scene|null
   */
  public function getScene(): ?Scene {
    return $this->scene;
  }

  /**
   * Setter for scene.
   *
   * @param \ChapterThree\AppleNewsAPI\Document\Animations\Scenes\Scene $scene
   *   Scene.
   *
   * @return $this
   */
  public function setScene(Scene $scene): static {
    $this->scene = $scene;
    return $this;
  }

}
