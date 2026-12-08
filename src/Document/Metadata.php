<?php

declare(strict_types=1);

/**
 * @file
 * An Apple News Document.
 */

namespace ChapterThree\AppleNewsAPI\Document;

/**
 * An Apple News Document.
 */
class Metadata extends Base {

  /** @var mixed */
  protected $datePublished;
  /** @var mixed */
  protected $dateCreated;
  /** @var mixed */
  protected $dateModified;
  /** @var string[]|null */
  protected $authors;
  /** @var string|null */
  protected $generatorName;
  /** @var string|null */
  protected $generatorVersion;
  /** @var string|null */
  protected $generatorIdentifier;
  /** @var string|null */
  protected $canonicalURL;
  /** @var string|null */
  protected $thumbnailURL;
  /** @var string[]|null */
  protected $keywords;
  /** @var string|null */
  protected $excerpt;
  /** @var \stdClass|null */
  protected $campaignData;
  /** @var bool|null */
  protected $transparentToolbar;
  /** @var string|null */
  protected $videoURL;
  /** @var string|null */
  protected $contentGenerationType;
  /** @var \ChapterThree\AppleNewsAPI\Document\Issue|null */
  protected $issue;
  /** @var \ChapterThree\AppleNewsAPI\Document\LinkedArticle[]|null */
  protected $links;

  /**
   * Define optional properties.
   *
   * @return string[]
   *   Names of optional properties.
   */
  protected function optional(): array {
    return array_merge(parent::optional(), array(
      'datePublished',
      'dateCreated',
      'dateModified',
      'authors',
      'generatorName',
      'generatorVersion',
      'generatorIdentifier',
      'canonicalURL',
      'thumbnailURL',
      'keywords',
      'excerpt',
      'campaignData',
      'transparentToolbar',
      'videoURL',
      'contentGenerationType',
      'issue',
      'links',
    ));
  }

  /**
   * Getter for datePublished.
   *
   * @return mixed
   */
  public function getDatePublished(): mixed {
    return $this->datePublished;
  }

  /**
   * Setter for datePublished.
   *
   * @param string $value
   *   DatePublished.
   *
   * @return $this
   */
  public function setDatePublished(string $value): static {
    $this->datePublished = $value;
    return $this;
  }

  /**
   * Getter for dateCreated.
   *
   * @return mixed
   */
  public function getDateCreated(): mixed {
    return $this->dateCreated;
  }

  /**
   * Setter for dateCreated.
   *
   * @param string $value
   *   DateCreated.
   *
   * @return $this
   */
  public function setDateCreated(string $value): static {
    $this->dateCreated = $value;
    return $this;
  }

  /**
   * Getter for dateModified.
   *
   * @return mixed
   */
  public function getDateModified(): mixed {
    return $this->dateModified;
  }

  /**
   * Setter for dateModified.
   *
   * @param string $value
   *   DateModified.
   *
   * @return $this
   */
  public function setDateModified(string $value): static {
    $this->dateModified = $value;
    return $this;
  }

  /**
   * Getter for authors.
   *
   * @return string[]|null
   */
  public function getAuthors(): ?array {
    return $this->authors;
  }

  /**
   * Setter for authors.
   *
   * @param string $value
   *   Author.
   *
   * @return $this
   */
  public function addAuthor(string $value): static {
    $this->authors[] = $value;
    return $this;
  }

  /**
   * Getter for generatorName.
   *
   * @return string|null
   */
  public function getGeneratorName(): ?string {
    return $this->generatorName;
  }

  /**
   * Setter for generatorName.
   *
   * @param string $value
   *   GeneratorName.
   *
   * @return $this
   */
  public function setGeneratorName(string $value): static {
    $this->generatorName = $value;
    return $this;
  }

  /**
   * Getter for generatorVersion.
   *
   * @return string|null
   */
  public function getGeneratorVersion(): ?string {
    return $this->generatorVersion;
  }

  /**
   * Setter for generatorVersion.
   *
   * @param string $value
   *   GeneratorVersion.
   *
   * @return $this
   */
  public function setGeneratorVersion(string $value): static {
    $this->generatorVersion = $value;
    return $this;
  }

  /**
   * Getter for generatorIdentifier.
   *
   * @return string|null
   */
  public function getGeneratorIdentifier(): ?string {
    return $this->generatorIdentifier;
  }

  /**
   * Setter for generatorIdentifier.
   *
   * @param string $value
   *   GeneratorIdentifier.
   *
   * @return $this
   */
  public function setGeneratorIdentifier(string $value): static {
    $this->generatorIdentifier = $value;
    return $this;
  }

  /**
   * Getter for canonicalURL.
   *
   * @return string|null
   */
  public function getCanonicalURL(): ?string {
    return $this->canonicalURL;
  }

  /**
   * Setter for canonicalURL.
   *
   * @param string $value
   *   CanonicalURL.
   *
   * @return $this
   */
  public function setCanonicalURL(string $value): static {
    $this->canonicalURL = $value;
    return $this;
  }

  /**
   * Getter for thumbnailURL.
   *
   * @return string|null
   */
  public function getThumbnailURL(): ?string {
    return $this->thumbnailURL;
  }

  /**
   * Setter for thumbnailURL.
   *
   * @param string $value
   *   ThumbnailURL.
   *
   * @return $this
   */
  public function setThumbnailURL(string $value): static {
    $this->thumbnailURL = $value;
    return $this;
  }

  /**
   * Getter for keywords.
   *
   * @return string[]|null
   */
  public function getKeywords(): ?array {
    return $this->keywords;
  }

  /**
   * Setter for keywords.
   *
   * @param string $value
   *   Keyword.
   *
   * @return $this
   */
  public function addKeyword(string $value): static {
    if ($this->validateKeywords($value)) {
      $this->keywords[] = $value;
    }
    return $this;
  }

  /**
   * Getter for excerpt.
   *
   * @return string|null
   */
  public function getExcerpt(): ?string {
    return $this->excerpt;
  }

  /**
   * Setter for excerpt.
   *
   * @param string $value
   *   Excerpt.
   *
   * @return $this
   */
  public function setExcerpt(string $value): static {
    $this->excerpt = $value;
    return $this;
  }

  /**
   * Getter for campaignData.
   *
   * @return \stdClass|null
   */
  public function getCampaignData(): ?\stdClass {
    return $this->campaignData;
  }

  /**
   * Setter for campaignData.
   *
   * @param array<string, mixed> $value
   *   CampaignData.
   *
   * @return $this
   */
  public function setCampaignData(array $value): static {
    $this->campaignData = (object) $value;
    return $this;
  }

  /**
   * Getter for transparentToolbar.
   *
   * @return bool|null
   */
  public function getTransparentToolbar(): ?bool {
    return $this->transparentToolbar;
  }

  /**
   * Setter for transparentToolbar.
   *
   * @param bool $value
   *   TransparentToolbar.
   *
   * @return $this
   *
   * @deprecated The transparentToolbar property is deprecated in Apple News Format.
   */
  public function setTransparentToolbar(bool $value): static {
    $this->transparentToolbar = (bool) $value;
    return $this;
  }

  /**
   * Getter for videoURL.
   *
   * @return string|null
   */
  public function getVideoURL(): ?string {
    return $this->videoURL;
  }

  /**
   * Setter for videoURL.
   *
   * @param string $videoURL
   *   Video URL.
   *
   * @return $this
   */
  public function setVideoURL(string $videoURL): static {
    $this->videoURL = $videoURL;
    return $this;
  }

  /**
   * Validates the keywords attribute.
   */
  protected function validateKeywords(mixed $value): bool {
    if ($this->keywords !== NULL && count($this->keywords) > 49) {
      $this->triggerError('number of keywords limited to 50.');
      return FALSE;
    }
    return TRUE;
  }

  /**
   * Getter for contentGenerationType.
   *
   * @return string|null
   */
  public function getContentGenerationType(): ?string {
    return $this->contentGenerationType;
  }

  /**
   * Setter for contentGenerationType.
   *
   * @param string $value
   *   ContentGenerationType.
   *
   * @return $this
   */
  public function setContentGenerationType(string $value): static {
    if (!in_array($value, array('AI', 'syndicated'), TRUE)) {
      $this->triggerError('contentGenerationType is not valid');
    }
    else {
      $this->contentGenerationType = $value;
    }
    return $this;
  }

  /**
   * Getter for issue.
   *
   * @return \ChapterThree\AppleNewsAPI\Document\Issue|null
   */
  public function getIssue(): ?Issue {
    return $this->issue;
  }

  /**
   * Setter for issue.
   *
   * @param \ChapterThree\AppleNewsAPI\Document\Issue $value
   *   Issue.
   *
   * @return $this
   */
  public function setIssue(Issue $value): static {
    $this->issue = $value;
    return $this;
  }

  /**
   * Getter for links.
   *
   * @return \ChapterThree\AppleNewsAPI\Document\LinkedArticle[]|null
   */
  public function getLinks(): ?array {
    return $this->links;
  }

  /**
   * Setter for links.
   *
   * @param \ChapterThree\AppleNewsAPI\Document\LinkedArticle[] $value
   *   Links.
   *
   * @return $this
   */
  public function setLinks(array $value): static {
    $this->links = array();
    foreach ($value as $item) {
      $this->addLink($item);
    }
    return $this;
  }

  /**
   * Adds an item to links.
   *
   * @param \ChapterThree\AppleNewsAPI\Document\LinkedArticle $value
   *   Link.
   *
   * @return $this
   */
  public function addLink(LinkedArticle $value): static {
    $this->links[] = $value;
    return $this;
  }

}
