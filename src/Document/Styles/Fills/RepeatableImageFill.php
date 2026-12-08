<?php

declare(strict_types=1);

/**
 * @file
 * An Apple News Document RepeatableImageFill.
 */

namespace ChapterThree\AppleNewsAPI\Document\Styles\Fills;

/**
 * An Apple News Document RepeatableImageFill.
 *
 * The object for adding a background image that Apple News can repeat.
 *
 * Requires Apple News Format 1.9 or later.
 *
 * @see https://developer.apple.com/documentation/applenewsformat/repeatableimagefill
 */
class RepeatableImageFill extends Fill {

  /** @var string|null */
  protected $URL;
  /** @var string|int|float|null */
  protected $height;
  /** @var string|null */
  protected $horizontalAlignment;
  /** @var string|null */
  protected $repeat;
  /** @var string|null */
  protected $verticalAlignment;
  /** @var string|int|float|null */
  protected $width;

  /**
   * Implements __construct().
   *
   * @param string $url
   *   Url.
   */
  public function __construct(string $url) {
    parent::__construct('repeatable_image');
    $this->setUrl($url);
  }

  /**
   * Define optional properties.
   *
   * @return string[]
   *   Names of optional properties.
   */
  protected function optional(): array {
    return array_merge(parent::optional(), array(
      'height',
      'horizontalAlignment',
      'repeat',
      'verticalAlignment',
      'width',
    ));
  }

  /**
   * Getter for URL.
   *
   * @return string|null
   */
  public function getUrl(): ?string {
    return $this->URL;
  }

  /**
   * Setter for URL.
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
   * Getter for height.
   *
   * @return string|int|float|null
   */
  public function getHeight(): string|int|float|null {
    return $this->height;
  }

  /**
   * Setter for height.
   *
   * @param int|float|string $value
   *   Height.
   *
   * @return $this
   */
  public function setHeight(int|float|string $value): static {
    $this->height = $value;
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
  public function setHorizontalAlignment(string $value): static {
    if (!in_array($value, array('left', 'center', 'right'), TRUE)) {
      $this->triggerError('horizontalAlignment is not valid');
    }
    else {
      $this->horizontalAlignment = $value;
    }
    return $this;
  }

  /**
   * Getter for repeat.
   *
   * @return string|null
   */
  public function getRepeat(): ?string {
    return $this->repeat;
  }

  /**
   * Setter for repeat.
   *
   * @param string $value
   *   Repeat.
   *
   * @return $this
   */
  public function setRepeat(string $value): static {
    if (!in_array($value, array('none', 'x', 'y', 'both'), TRUE)) {
      $this->triggerError('repeat is not valid');
    }
    else {
      $this->repeat = $value;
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
  public function setVerticalAlignment(string $value): static {
    if (!in_array($value, array('top', 'center', 'bottom'), TRUE)) {
      $this->triggerError('verticalAlignment is not valid');
    }
    else {
      $this->verticalAlignment = $value;
    }
    return $this;
  }

  /**
   * Getter for width.
   *
   * @return string|int|float|null
   */
  public function getWidth(): string|int|float|null {
    return $this->width;
  }

  /**
   * Setter for width.
   *
   * @param int|float|string $value
   *   Width.
   *
   * @return $this
   */
  public function setWidth(int|float|string $value): static {
    $this->width = $value;
    return $this;
  }

}
