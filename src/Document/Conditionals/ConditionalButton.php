<?php

declare(strict_types=1);

/**
 * @file
 * An Apple News Document ConditionalButton.
 */

namespace ChapterThree\AppleNewsAPI\Document\Conditionals;

use ChapterThree\AppleNewsAPI\Document\Anchor;
use ChapterThree\AppleNewsAPI\Document\Animations\ComponentAnimations\ComponentAnimation;
use ChapterThree\AppleNewsAPI\Document\Behaviors\Behavior;
use ChapterThree\AppleNewsAPI\Document\Layouts\ComponentLayout;
use ChapterThree\AppleNewsAPI\Document\Styles\ComponentStyle;
use ChapterThree\AppleNewsAPI\Document\Styles\ComponentTextStyle;

/**
 * An Apple News Document ConditionalButton.
 *
 * The object for defining a button component’s conditional properties, and
 * when the conditional properties are in effect.
 *
 * Requires Apple News Format 1.11 or later.
 *
 * @see https://developer.apple.com/documentation/applenewsformat/conditionalbutton
 */
class ConditionalButton extends Conditional {

  /** @var \ChapterThree\AppleNewsAPI\Document\Anchor|null */
  protected $anchor;
  /** @var \ChapterThree\AppleNewsAPI\Document\Animations\ComponentAnimations\ComponentAnimation|string|null */
  protected $animation;
  /** @var \ChapterThree\AppleNewsAPI\Document\Behaviors\Behavior|string|null */
  protected $behavior;
  /** @var bool|null */
  protected $hidden;
  /** @var \ChapterThree\AppleNewsAPI\Document\Layouts\ComponentLayout|string|null */
  protected $layout;
  /** @var \ChapterThree\AppleNewsAPI\Document\Styles\ComponentStyle|string|null */
  protected $style;
  /** @var \ChapterThree\AppleNewsAPI\Document\Styles\ComponentTextStyle|string|null */
  protected $textStyle;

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
      'anchor',
      'animation',
      'behavior',
      'hidden',
      'layout',
      'style',
      'textStyle',
    ));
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

  /**
   * Getter for textStyle.
   *
   * @return \ChapterThree\AppleNewsAPI\Document\Styles\ComponentTextStyle|string|null
   */
  public function getTextStyle(): ComponentTextStyle|string|null {
    return $this->textStyle;
  }

  /**
   * Setter for textStyle.
   *
   * @param \ChapterThree\AppleNewsAPI\Document\Styles\ComponentTextStyle|string $value
   *   TextStyle.
   *
   * @return $this
   */
  public function setTextStyle(ComponentTextStyle|string|\Stringable $value): static {
    if (is_object($value) && !$value instanceof ComponentTextStyle) {
      $value = static::stringFromObject($value, __METHOD__);
    }
    $this->textStyle = $value;
    return $this;
  }

}
