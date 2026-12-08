<?php

declare(strict_types=1);

/**
 * @file
 * Base class for Apple News Document conditional objects.
 */

namespace ChapterThree\AppleNewsAPI\Document\Conditionals;

use ChapterThree\AppleNewsAPI\Document\Base;

/**
 * Base class for Apple News Document conditional objects.
 *
 * A conditional object holds the properties to apply when any one of its
 * conditions is met.
 *
 * @see https://developer.apple.com/documentation/applenewsformat/condition
 */
abstract class Conditional extends Base {

  /** @var \ChapterThree\AppleNewsAPI\Document\Conditionals\Condition[]|null */
  protected $conditions;

  /**
   * Implements __construct().
   *
   * @param \ChapterThree\AppleNewsAPI\Document\Conditionals\Condition|\ChapterThree\AppleNewsAPI\Document\Conditionals\Condition[] $conditions
   *   One or more conditions.
   */
  public function __construct(Condition|array $conditions) {
    $this->setConditions(is_array($conditions) ? $conditions : array($conditions));
  }

  /**
   * Getter for conditions.
   *
   * @return \ChapterThree\AppleNewsAPI\Document\Conditionals\Condition[]|null
   */
  public function getConditions(): ?array {
    return $this->conditions;
  }

  /**
   * Setter for conditions.
   *
   * @param \ChapterThree\AppleNewsAPI\Document\Conditionals\Condition[] $value
   *   Conditions.
   *
   * @return $this
   */
  public function setConditions(array $value): static {
    $this->conditions = array();
    foreach ($value as $item) {
      $this->addCondition($item);
    }
    return $this;
  }

  /**
   * Adds an item to conditions.
   *
   * @param \ChapterThree\AppleNewsAPI\Document\Conditionals\Condition $value
   *   Condition.
   *
   * @return $this
   */
  public function addCondition(Condition $value): static {
    $this->conditions[] = $value;
    return $this;
  }

}
