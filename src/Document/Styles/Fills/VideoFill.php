<?php

declare(strict_types=1);

/**
 * @file
 * An Apple News Document VideoFill.
 */

namespace ChapterThree\AppleNewsAPI\Document\Styles\Fills;

/**
 * An Apple News Document VideoFill.
 */
class VideoFill extends Fill {

  /** @var string|null */
  protected $URL;
  /** @var string|null */
  protected $stillURL;
  /** @var string|null */
  protected $fillMode;
  /** @var string|null */
  protected $verticalAlignment;
  /** @var string|null */
  protected $horizontalAlignment;
  /** @var bool|null */
  protected $loop;

  /**
   * Implements __construct().
   *
   * @param string $url
   *   URL.
   * @param string $stillURL
   *   URL.
   */
  public function __construct(string $url, string $stillURL) {
    parent::__construct('video');
    $this->setUrl($url);
    $this->setStillURL($stillURL);
  }

  /**
   * Define optional properties.
   *
   * @return string[]
   *   Names of optional properties.
   */
  protected function optional(): array {
    return array_merge(parent::optional(), array(
      'fillMode',
      'verticalAlignment',
      'horizontalAlignment',
      'loop',
    ));
  }

  /**
   * Getter for url.
   *
   * @return string|null
   */
  public function getUrl(): ?string {
    return $this->URL;
  }

  /**
   * Setter for url.
   *
   * @param string $value
   *   Url.
   *
   * @return $this
   */
  public function setUrl(string $value): static {
    $this->URL = $value;
    return $this;
  }

  /**
   * Getter for stillURL.
   *
   * @return string|null
   */
  public function getStillURL(): ?string {
    return $this->stillURL;
  }

  /**
   * Setter for stillURL.
   *
   * @param string $value
   *   Url.
   *
   * @return $this
   */
  public function setStillURL(string $value): static {
    $this->stillURL = $value;
    return $this;
  }

  /**
   * Getter for fillMode.
   *
   * @return string|null
   */
  public function getFillMode(): ?string {
    return $this->fillMode;
  }

  /**
   * Setter for fillMode.
   *
   * @param string $value
   *   FillMode.
   *
   * @return $this
   */
  public function setFillMode(string $value = 'cover'): static {
    if ($this->validateFillMode($value)) {
      $this->fillMode = $value;
    }
    return $this;
  }

  /**
   * Getter for verticalAlignment.
   *
   * @return string|null
   */
  public function getVerticalAlignment(): ?string {
    return $this->verticalAlignment;
  }

  /**
   * Setter for verticalAlignment.
   *
   * @param string $value
   *   VerticalAlignment.
   *
   * @return $this
   */
  public function setVerticalAlignment(string $value = 'center'): static {
    if ($this->validateVerticalAlignment($value)) {
      $this->verticalAlignment = $value;
    }
    return $this;
  }

  /**
   * Getter for horizontalAlignment.
   *
   * @return string|null
   */
  public function getHorizontalAlignment(): ?string {
    return $this->horizontalAlignment;
  }

  /**
   * Setter for horizontalAlignment.
   *
   * @param string $value
   *   HorizontalAlignment.
   *
   * @return $this
   */
  public function setHorizontalAlignment(string $value = 'center'): static {
    if ($this->validateHorizontalAlignment($value)) {
      $this->horizontalAlignment = $value;
    }
    return $this;
  }

  /**
   * Getter for loop.
   *
   * @return bool|null
   */
  public function getLoop(): ?bool {
    return $this->loop;
  }

  /**
   * Setter for loop.
   *
   * @param bool $value
   *   Loop.
   *
   * @return $this
   */
  public function setLoop(bool $value): static {
    $this->loop = (bool) $value;
    return $this;
  }

  /**
   * Implements JsonSerializable::jsonSerialize().
   */
  public function jsonSerialize(): mixed {
    $valid = (!isset($this->fillMode) ||
        $this->validateFillMode($this->fillMode)) &&
      (!isset($this->verticalAlignment) ||
        $this->validateVerticalAlignment($this->verticalAlignment)) &&
      (!isset($this->horizontalAlignment) ||
        $this->validateHorizontalAlignment($this->horizontalAlignment));
    if (!$valid) {
      return NULL;
    }
    return parent::jsonSerialize();
  }

  /**
   * Validates the fillMode attribute.
   */
  protected function validateFillMode(mixed $value): bool {
    if (!in_array($value, array(
        'fit',
        'cover',
      ))
    ) {
      $this->triggerError('fillMode is not valid');
      return FALSE;
    }
    return TRUE;
  }

  /**
   * Validates the verticalAlignment attribute.
   */
  protected function validateVerticalAlignment(mixed $value): bool {
    if (!in_array($value, array(
        'top',
        'center',
        'bottom',
      ))
    ) {
      $this->triggerError('verticalAlignment is not valid');
      return FALSE;
    }
    return TRUE;
  }

  /**
   * Validates the horizontalAlignment attribute.
   */
  protected function validateHorizontalAlignment(mixed $value): bool {
    if (!in_array($value, array(
        'left',
        'center',
        'right',
      ))
    ) {
      $this->triggerError('horizontalAlignment is not valid');
      return FALSE;
    }
    return TRUE;
  }

}
