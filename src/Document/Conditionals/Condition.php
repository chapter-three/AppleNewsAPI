<?php

declare(strict_types=1);

/**
 * @file
 * An Apple News Document Condition.
 */

namespace ChapterThree\AppleNewsAPI\Document\Conditionals;

use ChapterThree\AppleNewsAPI\Document\Base;

/**
 * An Apple News Document Condition.
 *
 * The object for defining a condition that, when met, causes conditional
 * properties to go into effect.
 *
 * Requires Apple News Format 1.9 or later.
 *
 * @see https://developer.apple.com/documentation/applenewsformat/condition
 */
class Condition extends Base {

  /** @var string|null */
  protected $app;
  /** @var bool|string|null */
  protected $following;
  /** @var string|null */
  protected $horizontalSizeClass;
  /** @var int|null */
  protected $maxColumns;
  /** @var string|null */
  protected $maxContentSizeCategory;
  /** @var string|null */
  protected $maxSpecVersion;
  /** @var float|null */
  protected $maxViewportAspectRatio;
  /** @var int|null */
  protected $maxViewportWidth;
  /** @var int|null */
  protected $minColumns;
  /** @var string|null */
  protected $minContentSizeCategory;
  /** @var string|null */
  protected $minSpecVersion;
  /** @var float|null */
  protected $minViewportAspectRatio;
  /** @var int|null */
  protected $minViewportWidth;
  /** @var string|null */
  protected $platform;
  /** @var string|null */
  protected $preferredColorScheme;
  /** @var string|null */
  protected $subscriptionStatus;
  /** @var string|null */
  protected $verticalSizeClass;
  /** @var string|null */
  protected $territory;
  /** @var string|null */
  protected $viewLocation;

  /**
   * Define optional properties.
   *
   * @return string[]
   *   Names of optional properties.
   */
  protected function optional(): array {
    return array_merge(parent::optional(), array(
      'app',
      'following',
      'horizontalSizeClass',
      'maxColumns',
      'maxContentSizeCategory',
      'maxSpecVersion',
      'maxViewportAspectRatio',
      'maxViewportWidth',
      'minColumns',
      'minContentSizeCategory',
      'minSpecVersion',
      'minViewportAspectRatio',
      'minViewportWidth',
      'platform',
      'preferredColorScheme',
      'subscriptionStatus',
      'verticalSizeClass',
      'territory',
      'viewLocation',
    ));
  }

  /**
   * Getter for app.
   *
   * @return string|null
   */
  public function getApp(): ?string {
    return $this->app;
  }

  /**
   * Setter for app.
   *
   * @param string $value
   *   App.
   *
   * @return $this
   */
  public function setApp(string $value): static {
    if (!in_array($value, array('any', 'news', 'stocks'), TRUE)) {
      $this->triggerError('app is not valid');
    }
    else {
      $this->app = $value;
    }
    return $this;
  }

  /**
   * Getter for following.
   *
   * @return bool|string|null
   */
  public function getFollowing(): string|bool|null {
    return $this->following;
  }

  /**
   * Setter for following.
   *
   * @param bool|string $value
   *   Following.
   *
   * @return $this
   */
  public function setFollowing(bool|string $value): static {
    $this->following = $value;
    return $this;
  }

  /**
   * Getter for horizontalSizeClass.
   *
   * @return string|null
   */
  public function getHorizontalSizeClass(): ?string {
    return $this->horizontalSizeClass;
  }

  /**
   * Setter for horizontalSizeClass.
   *
   * @param string $value
   *   HorizontalSizeClass.
   *
   * @return $this
   */
  public function setHorizontalSizeClass(string $value): static {
    if (!in_array($value, array('any', 'regular', 'compact'), TRUE)) {
      $this->triggerError('horizontalSizeClass is not valid');
    }
    else {
      $this->horizontalSizeClass = $value;
    }
    return $this;
  }

  /**
   * Getter for maxColumns.
   *
   * @return int|null
   */
  public function getMaxColumns(): ?int {
    return $this->maxColumns;
  }

  /**
   * Setter for maxColumns.
   *
   * @param int $value
   *   MaxColumns.
   *
   * @return $this
   */
  public function setMaxColumns(int $value): static {
    $this->maxColumns = $value;
    return $this;
  }

  /**
   * Getter for maxContentSizeCategory.
   *
   * @return string|null
   */
  public function getMaxContentSizeCategory(): ?string {
    return $this->maxContentSizeCategory;
  }

  /**
   * Setter for maxContentSizeCategory.
   *
   * @param string $value
   *   MaxContentSizeCategory.
   *
   * @return $this
   */
  public function setMaxContentSizeCategory(string $value): static {
    if (!in_array($value, array('XS', 'S', 'M', 'L', 'XL', 'XXL', 'XXXL', 'AX-M', 'AX-L', 'AX-XL', 'AX-XXL', 'AX-XXXL'), TRUE)) {
      $this->triggerError('maxContentSizeCategory is not valid');
    }
    else {
      $this->maxContentSizeCategory = $value;
    }
    return $this;
  }

  /**
   * Getter for maxSpecVersion.
   *
   * @return string|null
   */
  public function getMaxSpecVersion(): ?string {
    return $this->maxSpecVersion;
  }

  /**
   * Setter for maxSpecVersion.
   *
   * @param string $value
   *   MaxSpecVersion.
   *
   * @return $this
   */
  public function setMaxSpecVersion(string $value): static {
    $this->maxSpecVersion = $value;
    return $this;
  }

  /**
   * Getter for maxViewportAspectRatio.
   *
   * @return float|null
   */
  public function getMaxViewportAspectRatio(): ?float {
    return $this->maxViewportAspectRatio;
  }

  /**
   * Setter for maxViewportAspectRatio.
   *
   * @param float $value
   *   MaxViewportAspectRatio.
   *
   * @return $this
   */
  public function setMaxViewportAspectRatio(float $value): static {
    $this->maxViewportAspectRatio = $value;
    return $this;
  }

  /**
   * Getter for maxViewportWidth.
   *
   * @return int|null
   */
  public function getMaxViewportWidth(): ?int {
    return $this->maxViewportWidth;
  }

  /**
   * Setter for maxViewportWidth.
   *
   * @param int $value
   *   MaxViewportWidth.
   *
   * @return $this
   */
  public function setMaxViewportWidth(int $value): static {
    $this->maxViewportWidth = $value;
    return $this;
  }

  /**
   * Getter for minColumns.
   *
   * @return int|null
   */
  public function getMinColumns(): ?int {
    return $this->minColumns;
  }

  /**
   * Setter for minColumns.
   *
   * @param int $value
   *   MinColumns.
   *
   * @return $this
   */
  public function setMinColumns(int $value): static {
    $this->minColumns = $value;
    return $this;
  }

  /**
   * Getter for minContentSizeCategory.
   *
   * @return string|null
   */
  public function getMinContentSizeCategory(): ?string {
    return $this->minContentSizeCategory;
  }

  /**
   * Setter for minContentSizeCategory.
   *
   * @param string $value
   *   MinContentSizeCategory.
   *
   * @return $this
   */
  public function setMinContentSizeCategory(string $value): static {
    if (!in_array($value, array('XS', 'S', 'M', 'L', 'XL', 'XXL', 'XXXL', 'AX-M', 'AX-L', 'AX-XL', 'AX-XXL', 'AX-XXXL'), TRUE)) {
      $this->triggerError('minContentSizeCategory is not valid');
    }
    else {
      $this->minContentSizeCategory = $value;
    }
    return $this;
  }

  /**
   * Getter for minSpecVersion.
   *
   * @return string|null
   */
  public function getMinSpecVersion(): ?string {
    return $this->minSpecVersion;
  }

  /**
   * Setter for minSpecVersion.
   *
   * @param string $value
   *   MinSpecVersion.
   *
   * @return $this
   */
  public function setMinSpecVersion(string $value): static {
    $this->minSpecVersion = $value;
    return $this;
  }

  /**
   * Getter for minViewportAspectRatio.
   *
   * @return float|null
   */
  public function getMinViewportAspectRatio(): ?float {
    return $this->minViewportAspectRatio;
  }

  /**
   * Setter for minViewportAspectRatio.
   *
   * @param float $value
   *   MinViewportAspectRatio.
   *
   * @return $this
   */
  public function setMinViewportAspectRatio(float $value): static {
    $this->minViewportAspectRatio = $value;
    return $this;
  }

  /**
   * Getter for minViewportWidth.
   *
   * @return int|null
   */
  public function getMinViewportWidth(): ?int {
    return $this->minViewportWidth;
  }

  /**
   * Setter for minViewportWidth.
   *
   * @param int $value
   *   MinViewportWidth.
   *
   * @return $this
   */
  public function setMinViewportWidth(int $value): static {
    $this->minViewportWidth = $value;
    return $this;
  }

  /**
   * Getter for platform.
   *
   * @return string|null
   */
  public function getPlatform(): ?string {
    return $this->platform;
  }

  /**
   * Setter for platform.
   *
   * @param string $value
   *   Platform.
   *
   * @return $this
   */
  public function setPlatform(string $value): static {
    if (!in_array($value, array('any', 'ios', 'macos', 'web'), TRUE)) {
      $this->triggerError('platform is not valid');
    }
    else {
      $this->platform = $value;
    }
    return $this;
  }

  /**
   * Getter for preferredColorScheme.
   *
   * @return string|null
   */
  public function getPreferredColorScheme(): ?string {
    return $this->preferredColorScheme;
  }

  /**
   * Setter for preferredColorScheme.
   *
   * @param string $value
   *   PreferredColorScheme.
   *
   * @return $this
   */
  public function setPreferredColorScheme(string $value): static {
    if (!in_array($value, array('any', 'light', 'dark'), TRUE)) {
      $this->triggerError('preferredColorScheme is not valid');
    }
    else {
      $this->preferredColorScheme = $value;
    }
    return $this;
  }

  /**
   * Getter for subscriptionStatus.
   *
   * @return string|null
   */
  public function getSubscriptionStatus(): ?string {
    return $this->subscriptionStatus;
  }

  /**
   * Setter for subscriptionStatus.
   *
   * @param string $value
   *   SubscriptionStatus.
   *
   * @return $this
   */
  public function setSubscriptionStatus(string $value): static {
    if (!in_array($value, array('bundle', 'subscribed'), TRUE)) {
      $this->triggerError('subscriptionStatus is not valid');
    }
    else {
      $this->subscriptionStatus = $value;
    }
    return $this;
  }

  /**
   * Getter for verticalSizeClass.
   *
   * @return string|null
   */
  public function getVerticalSizeClass(): ?string {
    return $this->verticalSizeClass;
  }

  /**
   * Setter for verticalSizeClass.
   *
   * @param string $value
   *   VerticalSizeClass.
   *
   * @return $this
   */
  public function setVerticalSizeClass(string $value): static {
    if (!in_array($value, array('any', 'regular', 'compact'), TRUE)) {
      $this->triggerError('verticalSizeClass is not valid');
    }
    else {
      $this->verticalSizeClass = $value;
    }
    return $this;
  }

  /**
   * Getter for territory.
   *
   * @return string|null
   */
  public function getTerritory(): ?string {
    return $this->territory;
  }

  /**
   * Setter for territory.
   *
   * @param string $value
   *   Territory.
   *
   * @return $this
   */
  public function setTerritory(string $value): static {
    if (!in_array($value, array('US', 'AU', 'GB', 'CA'), TRUE)) {
      $this->triggerError('territory is not valid');
    }
    else {
      $this->territory = $value;
    }
    return $this;
  }

  /**
   * Getter for viewLocation.
   *
   * @return string|null
   */
  public function getViewLocation(): ?string {
    return $this->viewLocation;
  }

  /**
   * Setter for viewLocation.
   *
   * @param string $value
   *   ViewLocation.
   *
   * @return $this
   */
  public function setViewLocation(string $value): static {
    if (!in_array($value, array('any', 'article', 'issue_table_of_contents', 'issue'), TRUE)) {
      $this->triggerError('viewLocation is not valid');
    }
    else {
      $this->viewLocation = $value;
    }
    return $this;
  }

}
