<?php

declare(strict_types=1);

/**
 * @file
 * An Apple News Document Component.
 */

namespace ChapterThree\AppleNewsAPI\Document\Components;

use ChapterThree\AppleNewsAPI\Document\Base;
use ChapterThree\AppleNewsAPI\Document;
use ChapterThree\AppleNewsAPI\Document\Anchor;
use ChapterThree\AppleNewsAPI\Document\Animations\ComponentAnimations\ComponentAnimation;
use ChapterThree\AppleNewsAPI\Document\Behaviors\Behavior;
use ChapterThree\AppleNewsAPI\Document\Conditionals\Conditional;

/**
 * An Apple News Document Component.
 */
abstract class Component extends Base {

  /** @var string|null */
  protected $role;

  /** @var string|null */
  protected $identifier;
  /** @var \ChapterThree\AppleNewsAPI\Document\Layouts\ComponentLayout|string|null */
  protected $layout;
  /** @var \ChapterThree\AppleNewsAPI\Document\Styles\ComponentStyle|string|null */
  protected $style;
  /** @var \ChapterThree\AppleNewsAPI\Document\Anchor|null */
  protected $anchor;
  /** @var \ChapterThree\AppleNewsAPI\Document\Animations\ComponentAnimations\ComponentAnimation|string|null */
  protected $animation;
  /** @var \ChapterThree\AppleNewsAPI\Document\Behaviors\Behavior|string|null */
  protected $behavior;
  /** @var \ChapterThree\AppleNewsAPI\Document\Conditionals\Conditional[]|null */
  protected $conditional;
  /** @var bool|null */
  protected $hidden;

  /**
   * Implements __construct().
   *
   * @param string $role
   *   Role.
   * @param string|int|null $identifier
   *   Identifier.
   */
  public function __construct(string $role, string|int|null $identifier = NULL) {
    $this->setRole($role);
    $this->setIdentifier($identifier);
  }

  /**
   * {@inheritdoc}
   *
   * @return string[]
   *   Names of optional properties.
   */
  protected function optional(): array {
    return array_merge(parent::optional(), array(
      'identifier',
      'layout',
      'style',
      'anchor',
      'animation',
      'behavior',
      'conditional',
      'hidden',
    ));
  }

  /**
   * Getter for role.
   *
   * @return string|null
   */
  public function getRole(): ?string {
    return $this->role;
  }

  /**
   * Setter for role.
   *
   * Concrete classes are expected to set this explicitly.
   *
   * @param string $role
   *   Role.
   *
   * @return $this
   */
  protected function setRole(string $role): static {
    $this->role = (string) $role;
    return $this;
  }

  /**
   * Getter for identifier.
   *
   * @return string|null
   */
  public function getIdentifier(): string|int|null {
    return $this->identifier;
  }

  /**
   * Setter for identifier.
   *
   * @param string|int|null $identifier
   *   Identifier.
   *
   * @return $this
   */
  public function setIdentifier(string|int|null $identifier): static {
    $this->identifier = (string) $identifier;
    return $this;
  }

  /**
   * Getter for layout.
   *
   * @return \ChapterThree\AppleNewsAPI\Document\Layouts\ComponentLayout|string|null
   *   Layout object or string reference
   */
  public function getLayout(): \ChapterThree\AppleNewsAPI\Document\Layouts\ComponentLayout|string|null {
    return $this->layout;
  }

  /**
   * Setter for layout.
   *
   * @param \ChapterThree\AppleNewsAPI\Document\Layouts\ComponentLayout|string $layout
   *   Either a ComponentLayout object, or a string reference to one defined in
   *   $document.
   * @param \ChapterThree\AppleNewsAPI\Document|NULL $document
   *   If required by first parameter.
   *
   * @return $this
   */
  public function setLayout(\ChapterThree\AppleNewsAPI\Document\Layouts\ComponentLayout|string|\Stringable $layout, ?Document $document = NULL): static {
    if (is_object($layout) && !$layout instanceof \ChapterThree\AppleNewsAPI\Document\Layouts\ComponentLayout) {
      $layout = static::stringFromObject($layout, __METHOD__);
    }
    if (is_string($layout)) {
      // Check that layout exists.
      if ($document &&
          empty($document->getComponentLayouts()[$layout])
      ) {
        $this->triggerError("No component layout \"{$layout}\" found.");
        return $this;
      }
    }
    $this->layout = $layout;
    return $this;
  }

  /**
   * Getter for style.
   *
   * @return \ChapterThree\AppleNewsAPI\Document\Styles\ComponentStyle|string|null
   */
  public function getStyle(): \ChapterThree\AppleNewsAPI\Document\Styles\ComponentStyle|string|null {
    return $this->style;
  }

  /**
   * Setter for style.
   *
   * @param \ChapterThree\AppleNewsAPI\Document\Styles\ComponentStyle|string $style
   *   Either a ComponentStyle object, or a string reference to one defined in
   *   $document.
   * @param \ChapterThree\AppleNewsAPI\Document|NULL $document
   *   If required by first parameter.
   *
   * @return $this
   */
  public function setStyle(\ChapterThree\AppleNewsAPI\Document\Styles\ComponentStyle|string|\Stringable $style, ?Document $document = NULL): static {
    if (is_object($style) && !$style instanceof \ChapterThree\AppleNewsAPI\Document\Styles\ComponentStyle) {
      $style = static::stringFromObject($style, __METHOD__);
    }
    if (is_string($style)) {
      // Check that style exists.
      if ($document &&
          empty($document->getComponentStyles()[$style])
      ) {
        $this->triggerError("No component style \"{$style}\" found.");
        return $this;
      }
    }
    $this->style = $style;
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
   * @param \ChapterThree\AppleNewsAPI\Document\Anchor $anchor
   *   Anchor.
   *
   * @return $this
   */
  public function setAnchor(Anchor $anchor): static {
    $this->anchor = $anchor;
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
   * @param ComponentAnimation|string $animation
   *   Animation.
   *
   * @return $this
   */
  public function setAnimation(ComponentAnimation|string|\Stringable $animation): static {
    if (is_object($animation) && !$animation instanceof ComponentAnimation) {
      $animation = static::stringFromObject($animation, __METHOD__);
    }
    if (is_string($animation) && $animation !== 'none') {
      $this->triggerError('animation only accepts the string "none".');
      return $this;
    }
    $this->animation = $animation;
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
   * @param Behavior|string $behavior
   *   Behavior.
   *
   * @return $this
   */
  public function setBehavior(Behavior|string|\Stringable $behavior): static {
    if (is_object($behavior) && !$behavior instanceof Behavior) {
      $behavior = static::stringFromObject($behavior, __METHOD__);
    }
    if (is_string($behavior) && $behavior !== 'none') {
      $this->triggerError('behavior only accepts the string "none".');
      return $this;
    }
    $this->behavior = $behavior;
    return $this;
  }

  /**
   * Getter for conditional.
   *
   * @return \ChapterThree\AppleNewsAPI\Document\Conditionals\Conditional[]|null
   */
  public function getConditional(): ?array {
    return $this->conditional;
  }

  /**
   * Setter for conditional.
   *
   * @param \ChapterThree\AppleNewsAPI\Document\Conditionals\Conditional|\ChapterThree\AppleNewsAPI\Document\Conditionals\Conditional[] $value
   *   One conditional object or an array of them.
   *
   * @return $this
   */
  public function setConditional(Conditional|array $value): static {
    $this->conditional = array();
    foreach (is_array($value) ? $value : [$value] as $item) {
      $this->addConditional($item);
    }
    return $this;
  }

  /**
   * Adds an item to conditional.
   *
   * @param \ChapterThree\AppleNewsAPI\Document\Conditionals\Conditional $value
   *   Conditional.
   *
   * @return $this
   */
  public function addConditional(Conditional $value): static {
    $this->conditional[] = $value;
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

}
