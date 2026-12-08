<?php

declare(strict_types=1);

/**
 * @file
 * An Apple News Document Component with child components.
 */

namespace ChapterThree\AppleNewsAPI\Document\Components;

use ChapterThree\AppleNewsAPI\Document\Additions\ComponentAddition;
use ChapterThree\AppleNewsAPI\Document\Layouts\CollectionDisplay;
use ChapterThree\AppleNewsAPI\Document\Layouts\HorizontalStackDisplay;

/**
 * An Apple News Document Component with child components.
 */
abstract class ComponentNested extends Component {

  /** @var \ChapterThree\AppleNewsAPI\Document\Components\Component[]|null */
  protected $components;
  /** @var \ChapterThree\AppleNewsAPI\Document\Additions\ComponentAddition[]|null */
  protected $additions;
  /** @var bool|null */
  protected $allowAutoplacedAds;
  /** @var \ChapterThree\AppleNewsAPI\Document\Layouts\CollectionDisplay|\ChapterThree\AppleNewsAPI\Document\Layouts\HorizontalStackDisplay|string|null */
  protected $contentDisplay;

  /**
   * Implements __construct().
   *
   * @param string $role
   *   Role.
   * @param string|int|null $identifier
   *   Identifier.
   */
  public function __construct(string $role, string|int|null $identifier = NULL) {
    parent::__construct($role, $identifier);
  }

  /**
   * Define optional properties.
   *
   * @return string[]
   *   Names of optional properties.
   */
  protected function optional(): array {
    return array_merge(parent::optional(), array(
      'components',
      'additions',
      'allowAutoplacedAds',
      'contentDisplay',
    ));
  }

  /**
   * Getter for components.
   *
   * @return \ChapterThree\AppleNewsAPI\Document\Components\Component[]|null
   */
  public function getComponents(): ?array {
    return $this->components;
  }

  /**
   * Gets nested components as a flattened list.
   *
   * @return \ChapterThree\AppleNewsAPI\Document\Components\Component[]
   *   List of components.
   */
  public function getComponentsFlattened(): array {
    $components = [];
    foreach ($this->getComponents() ?: [] as $component) {
      $components[] = $component;
      /** @var \ChapterThree\AppleNewsAPI\Document\Components\ComponentNested $component */
      if ($component instanceof ComponentNested) {
        $descendants = $component->getComponentsFlattened();
        $components = array_merge($components, $descendants);
      }
    }
    return $components;
  }

  /**
   * Component has a child of a certain type.
   *
   * @param string $class_name
   *   Fully qualified class name.
   *
   * @return bool
   *   Result.
   */
  public function hasComponentType($class_name): bool {
    /** @var \ChapterThree\AppleNewsAPI\Document\Components\Component $comp */
    foreach ($this->components ?: [] as $comp) {
      if ($comp instanceof $class_name) {
        return TRUE;
      }
      if ($comp instanceof ComponentNested) {
        /** @var \ChapterThree\AppleNewsAPI\Document\Components\ComponentNested $comp */
        if ($comp->hasComponentType($class_name)) {
          return TRUE;
        }
      }
    }
    return FALSE;
  }

  /**
   * Setter for components.
   *
   * @param Component $component
   *   Component.
   *
   * @return $this
   */
  public function addComponent(Component $component): static {
    $this->components[] = $component;
    return $this;
  }

  /**
   * Getter for additions.
   *
   * @return \ChapterThree\AppleNewsAPI\Document\Additions\ComponentAddition[]|null
   */
  public function getAdditions(): ?array {
    return $this->additions;
  }

  /**
   * Setter for additions.
   *
   * @param \ChapterThree\AppleNewsAPI\Document\Additions\ComponentAddition[] $value
   *   Additions.
   *
   * @return $this
   */
  public function setAdditions(array $value): static {
    $this->additions = array();
    foreach ($value as $item) {
      $this->addAddition($item);
    }
    return $this;
  }

  /**
   * Adds an item to additions.
   *
   * @param \ChapterThree\AppleNewsAPI\Document\Additions\ComponentAddition $value
   *   Addition.
   *
   * @return $this
   */
  public function addAddition(ComponentAddition $value): static {
    $this->additions[] = $value;
    return $this;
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

}
