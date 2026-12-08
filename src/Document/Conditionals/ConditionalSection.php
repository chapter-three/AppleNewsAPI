<?php

declare(strict_types=1);

/**
 * @file
 * An Apple News Document ConditionalSection.
 */

namespace ChapterThree\AppleNewsAPI\Document\Conditionals;

use ChapterThree\AppleNewsAPI\Document\Anchor;
use ChapterThree\AppleNewsAPI\Document\Animations\ComponentAnimations\ComponentAnimation;
use ChapterThree\AppleNewsAPI\Document\Animations\Scenes\Scene;
use ChapterThree\AppleNewsAPI\Document\Behaviors\Behavior;
use ChapterThree\AppleNewsAPI\Document\Layouts\CollectionDisplay;
use ChapterThree\AppleNewsAPI\Document\Layouts\ComponentLayout;
use ChapterThree\AppleNewsAPI\Document\Layouts\HorizontalStackDisplay;
use ChapterThree\AppleNewsAPI\Document\Styles\ComponentStyle;

/**
 * An Apple News Document ConditionalSection.
 *
 * The object for defining conditional properties for a section component,
 * and when the conditional properties are in effect.
 *
 * Requires Apple News Format 1.9 or later.
 *
 * @see https://developer.apple.com/documentation/applenewsformat/conditionalsection
 */
class ConditionalSection extends Conditional {

  /** @var bool|null */
  protected $allowAutoplacedAds;
  /** @var \ChapterThree\AppleNewsAPI\Document\Anchor|null */
  protected $anchor;
  /** @var \ChapterThree\AppleNewsAPI\Document\Animations\ComponentAnimations\ComponentAnimation|string|null */
  protected $animation;
  /** @var \ChapterThree\AppleNewsAPI\Document\Behaviors\Behavior|string|null */
  protected $behavior;
  /** @var \ChapterThree\AppleNewsAPI\Document\Layouts\CollectionDisplay|\ChapterThree\AppleNewsAPI\Document\Layouts\HorizontalStackDisplay|string|null */
  protected $contentDisplay;
  /** @var bool|null */
  protected $hidden;
  /** @var \ChapterThree\AppleNewsAPI\Document\Layouts\ComponentLayout|string|null */
  protected $layout;
  /** @var \ChapterThree\AppleNewsAPI\Document\Animations\Scenes\Scene|string|null */
  protected $scene;
  /** @var \ChapterThree\AppleNewsAPI\Document\Styles\ComponentStyle|string|null */
  protected $style;

  /**
   * Implements __construct().
   *
   * @param \ChapterThree\AppleNewsAPI\Document\Conditionals\Condition|\ChapterThree\AppleNewsAPI\Document\Conditionals\Condition[] $conditions
   *   Conditions.
   */
  public function __construct(Condition|array $conditions) {
    parent::__construct($conditions);
  }

  /**
   * Define optional properties.
   *
   * @return string[]
   *   Names of optional properties.
   */
  protected function optional(): array {
    return array_merge(parent::optional(), array(
      'allowAutoplacedAds',
      'anchor',
      'animation',
      'behavior',
      'contentDisplay',
      'hidden',
      'layout',
      'scene',
      'style',
    ));
  }

  /**
   * Getter for allowAutoplacedAds.
   *
   * @return bool|null
   */
  public function getAllowAutoplacedAds(): ?bool {
    return $this->allowAutoplacedAds;
  }

  /**
   * Setter for allowAutoplacedAds.
   *
   * @param bool $value
   *   AllowAutoplacedAds.
   *
   * @return $this
   */
  public function setAllowAutoplacedAds(bool $value): static {
    $this->allowAutoplacedAds = (bool) $value;
    return $this;
  }

  /**
   * Getter for anchor.
   *
   * @return \ChapterThree\AppleNewsAPI\Document\Anchor|null
   */
  public function getAnchor(): ?Anchor {
    return $this->anchor;
  }

  /**
   * Setter for anchor.
   *
   * @param \ChapterThree\AppleNewsAPI\Document\Anchor $value
   *   Anchor.
   *
   * @return $this
   */
  public function setAnchor(Anchor $value): static {
    $this->anchor = $value;
    return $this;
  }

  /**
   * Getter for animation.
   *
   * @return \ChapterThree\AppleNewsAPI\Document\Animations\ComponentAnimations\ComponentAnimation|string|null
   */
  public function getAnimation(): ComponentAnimation|string|null {
    return $this->animation;
  }

  /**
   * Setter for animation.
   *
   * @param \ChapterThree\AppleNewsAPI\Document\Animations\ComponentAnimations\ComponentAnimation|string $value
   *   Animation.
   *
   * @return $this
   */
  public function setAnimation(ComponentAnimation|string|\Stringable $value): static {
    if (is_object($value) && !$value instanceof ComponentAnimation) {
      $value = static::stringFromObject($value, __METHOD__);
    }
    $this->animation = $value;
    return $this;
  }

  /**
   * Getter for behavior.
   *
   * @return \ChapterThree\AppleNewsAPI\Document\Behaviors\Behavior|string|null
   */
  public function getBehavior(): Behavior|string|null {
    return $this->behavior;
  }

  /**
   * Setter for behavior.
   *
   * @param \ChapterThree\AppleNewsAPI\Document\Behaviors\Behavior|string $value
   *   Behavior.
   *
   * @return $this
   */
  public function setBehavior(Behavior|string|\Stringable $value): static {
    if (is_object($value) && !$value instanceof Behavior) {
      $value = static::stringFromObject($value, __METHOD__);
    }
    $this->behavior = $value;
    return $this;
  }

  /**
   * Getter for contentDisplay.
   *
   * @return \ChapterThree\AppleNewsAPI\Document\Layouts\CollectionDisplay|\ChapterThree\AppleNewsAPI\Document\Layouts\HorizontalStackDisplay|string|null
   */
  public function getContentDisplay(): CollectionDisplay|HorizontalStackDisplay|string|null {
    return $this->contentDisplay;
  }

  /**
   * Setter for contentDisplay.
   *
   * @param \ChapterThree\AppleNewsAPI\Document\Layouts\CollectionDisplay|\ChapterThree\AppleNewsAPI\Document\Layouts\HorizontalStackDisplay|string $value
   *   ContentDisplay.
   *
   * @return $this
   */
  public function setContentDisplay(CollectionDisplay|HorizontalStackDisplay|string|\Stringable $value): static {
    if (is_object($value) && !$value instanceof CollectionDisplay && !$value instanceof HorizontalStackDisplay) {
      $value = static::stringFromObject($value, __METHOD__);
    }
    $this->contentDisplay = $value;
    return $this;
  }

  /**
   * Getter for hidden.
   *
   * @return bool|null
   */
  public function getHidden(): ?bool {
    return $this->hidden;
  }

  /**
   * Setter for hidden.
   *
   * @param bool $value
   *   Hidden.
   *
   * @return $this
   */
  public function setHidden(bool $value): static {
    $this->hidden = (bool) $value;
    return $this;
  }

  /**
   * Getter for layout.
   *
   * @return \ChapterThree\AppleNewsAPI\Document\Layouts\ComponentLayout|string|null
   */
  public function getLayout(): ComponentLayout|string|null {
    return $this->layout;
  }

  /**
   * Setter for layout.
   *
   * @param \ChapterThree\AppleNewsAPI\Document\Layouts\ComponentLayout|string $value
   *   Layout.
   *
   * @return $this
   */
  public function setLayout(ComponentLayout|string|\Stringable $value): static {
    if (is_object($value) && !$value instanceof ComponentLayout) {
      $value = static::stringFromObject($value, __METHOD__);
    }
    $this->layout = $value;
    return $this;
  }

  /**
   * Getter for scene.
   *
   * @return \ChapterThree\AppleNewsAPI\Document\Animations\Scenes\Scene|string|null
   */
  public function getScene(): Scene|string|null {
    return $this->scene;
  }

  /**
   * Setter for scene.
   *
   * @param \ChapterThree\AppleNewsAPI\Document\Animations\Scenes\Scene|string $value
   *   Scene.
   *
   * @return $this
   */
  public function setScene(Scene|string|\Stringable $value): static {
    if (is_object($value) && !$value instanceof Scene) {
      $value = static::stringFromObject($value, __METHOD__);
    }
    $this->scene = $value;
    return $this;
  }

  /**
   * Getter for style.
   *
   * @return \ChapterThree\AppleNewsAPI\Document\Styles\ComponentStyle|string|null
   */
  public function getStyle(): ComponentStyle|string|null {
    return $this->style;
  }

  /**
   * Setter for style.
   *
   * @param \ChapterThree\AppleNewsAPI\Document\Styles\ComponentStyle|string $value
   *   Style.
   *
   * @return $this
   */
  public function setStyle(ComponentStyle|string|\Stringable $value): static {
    if (is_object($value) && !$value instanceof ComponentStyle) {
      $value = static::stringFromObject($value, __METHOD__);
    }
    $this->style = $value;
    return $this;
  }

}
