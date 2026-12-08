<?php

declare(strict_types=1);

/**
 * @file
 * An Apple News Document BannerAdvertisement.
 */

namespace ChapterThree\AppleNewsAPI\Document\Components\Advertisements;

use ChapterThree\AppleNewsAPI\Document\Components\Component;

/**
 * An Apple News Document BannerAdvertisement.
 *
 * @deprecated Deprecated by Apple: Apple News no longer supports manual ads.
 */
class BannerAdvertisement extends Component {

  /** @var string|null */
  protected $bannerType;

  /**
   * Implements __construct().
   *
   * @param string|int|null $identifier
   *   Identifier.
   */
  public function __construct(string|int|null $identifier = NULL) {
    parent::__construct('banner_advertisement', $identifier);
  }

  /**
   * {@inheritdoc}
   *
   * @return string[]
   *   Names of optional properties.
   */
  protected function optional(): array {
    return array_merge(parent::optional(), array(
      'bannerType',
    ));
  }

  /**
   * Getter for bannerType.
   *
   * @return string|null
   */
  public function getBannerType(): ?string {
    return $this->bannerType;
  }

  /**
   * Setter for bannerType.
   *
   * @param string $value
   *   bannerType.
   *
   * @return $this
   */
  public function setBannerType(string $value = 'any'): static {
    if ($this->validateBannerType($value)) {
      $this->bannerType = $value;
    }
    return $this;
  }

  /**
   * Validates the bannerType attribute.
   */
  protected function validateBannerType(mixed $value): bool {
    if (!in_array($value, ['any', 'standard', 'double_height', 'large'])) {
      $this->triggerError('bannerType not one of "any", "standard", "double_height" or "large".');
      return FALSE;
    }
    return TRUE;
  }

}
