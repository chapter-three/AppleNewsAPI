<?php

declare(strict_types=1);

/**
 * @file
 * An Apple News Document ConditionalText.
 */

namespace ChapterThree\AppleNewsAPI\Document\Conditionals;

use ChapterThree\AppleNewsAPI\Document\Anchor;
use ChapterThree\AppleNewsAPI\Document\Animations\ComponentAnimations\ComponentAnimation;
use ChapterThree\AppleNewsAPI\Document\Behaviors\Behavior;
use ChapterThree\AppleNewsAPI\Document\Layouts\ComponentLayout;
use ChapterThree\AppleNewsAPI\Document\Styles\ComponentStyle;
use ChapterThree\AppleNewsAPI\Document\Styles\ComponentTextStyle;
use ChapterThree\AppleNewsAPI\Document\Styles\InlineTextStyle;

/**
 * An Apple News Document ConditionalText.
 *
 * The object for defining conditional properties for a text component, and
 * when the conditional properties are in effect.
 *
 * Requires Apple News Format 1.9 or later.
 *
 * @see https://developer.apple.com/documentation/applenewsformat/conditionaltext
 */
class ConditionalText extends Conditional {

  /** @var \ChapterThree\AppleNewsAPI\Document\Anchor|null */
  protected $anchor;
  /** @var \ChapterThree\AppleNewsAPI\Document\Animations\ComponentAnimations\ComponentAnimation|string|null */
  protected $animation;
  /** @var \ChapterThree\AppleNewsAPI\Document\Behaviors\Behavior|string|null */
  protected $behavior;
  /** @var bool|null */
  protected $hidden;
  /** @var \ChapterThree\AppleNewsAPI\Document\Styles\InlineTextStyle[]|string|null */
  protected $inlineTextStyles;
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
      'inlineTextStyles',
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
   * Getter for inlineTextStyles.
   *
   * @return \ChapterThree\AppleNewsAPI\Document\Styles\InlineTextStyle[]|string|null
   */
  public function getInlineTextStyles(): string|array|null {
    return $this->inlineTextStyles;
  }

  /**
   * Setter for inlineTextStyles.
   *
   * @param \ChapterThree\AppleNewsAPI\Document\Styles\InlineTextStyle[]|string $value
   *   InlineTextStyles, or "none" to remove the component's inline styles.
   *
   * @return $this
   */
  public function setInlineTextStyles(array|string $value): static {
    if (is_string($value)) {
      if ($value === 'none') {
        $this->inlineTextStyles = $value;
      }
      else {
        $this->triggerError('inlineTextStyles only accepts the string "none".');
      }
      return $this;
    }
    $this->inlineTextStyles = array();
    foreach ($value as $item) {
      $this->addInlineTextStyle($item);
    }
    return $this;
  }

  /**
   * Adds an item to inlineTextStyles.
   *
   * @param \ChapterThree\AppleNewsAPI\Document\Styles\InlineTextStyle $value
   *   InlineTextStyle.
   *
   * @return $this
   */
  public function addInlineTextStyle(InlineTextStyle $value): static {
    if (!is_array($this->inlineTextStyles)) {
      $this->inlineTextStyles = array();
    }
    $this->inlineTextStyles[] = $value;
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
