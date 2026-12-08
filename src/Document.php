<?php

declare(strict_types=1);

/**
 * @file
 * An Apple News Document.
 */

namespace ChapterThree\AppleNewsAPI;

use ChapterThree\AppleNewsAPI\Document\AdvertisingSettings;
use ChapterThree\AppleNewsAPI\Document\Base;
use ChapterThree\AppleNewsAPI\Document\Components\Component;
use ChapterThree\AppleNewsAPI\Document\Components\ComponentNested;
use ChapterThree\AppleNewsAPI\Document\Metadata;
use ChapterThree\AppleNewsAPI\Document\Styles\ComponentTextStyle;
use ChapterThree\AppleNewsAPI\Document\Styles\InlineTextStyle;
use ChapterThree\AppleNewsAPI\Document\Styles\Tables\TableCellStyle;
use ChapterThree\AppleNewsAPI\Document\Styles\Tables\ConditionalTableCellStyle;
use ChapterThree\AppleNewsAPI\Document\Conditionals\Conditional;
use ChapterThree\AppleNewsAPI\Document\FormattedText;
use ChapterThree\AppleNewsAPI\Document\Styles\DocumentStyle;
use ChapterThree\AppleNewsAPI\Document\Styles\TextStyle;
use ChapterThree\AppleNewsAPI\Document\Styles\ComponentStyle;
use ChapterThree\AppleNewsAPI\Document\Layouts\Layout;
use ChapterThree\AppleNewsAPI\Document\Layouts\ComponentLayout;
use ChapterThree\AppleNewsAPI\Document\ColorScheme;

/**
 * An Apple News Document.
 *
 * The declared format version defaults to 1.14. Apple requires the version to
 * be at least that of the newest property used anywhere in the article, and
 * a higher version limits the OS releases that can display the article, so
 * raise it with setVersion() only as far as the features you use need.
 *
 * @see https://developer.apple.com/documentation/applenewsformat/articledocument
 * @see https://developer.apple.com/documentation/applenews/apple-news-format-version-history
 */
class Document extends Base {

  /** @var string|null */
  protected $version = '1.14';
  /** @var string|null */
  protected $identifier;
  /** @var string|null */
  protected $title;
  /** @var string|null */
  protected $language;
  /** @var \ChapterThree\AppleNewsAPI\Document\Layouts\Layout|null */
  protected $layout;
  /** @var \ChapterThree\AppleNewsAPI\Document\Components\Component[]|null */
  protected $components;
  /** @var array<string, \ChapterThree\AppleNewsAPI\Document\Styles\ComponentTextStyle>|null */
  protected $componentTextStyles;

  /** @var \ChapterThree\AppleNewsAPI\Document\AdvertisingSettings|null */
  protected $advertisingSettings;
  /** @var string|null */
  protected $subtitle;
  /** @var \ChapterThree\AppleNewsAPI\Document\Metadata|null */
  protected $metadata;
  /** @var \ChapterThree\AppleNewsAPI\Document\Styles\DocumentStyle|null */
  protected $documentStyle;
  /** @var array<string, \ChapterThree\AppleNewsAPI\Document\Styles\TextStyle>|null */
  protected $textStyles;
  /** @var array<string, \ChapterThree\AppleNewsAPI\Document\Styles\ComponentStyle>|null */
  protected $componentStyles;
  /** @var array<string, \ChapterThree\AppleNewsAPI\Document\Layouts\ComponentLayout>|null */
  protected $componentLayouts;
  /** @var \ChapterThree\AppleNewsAPI\Document\ColorScheme|null */
  protected $colorScheme;
  /** @var string|null */
  protected $textFormat;

  /** @var int */
  private $baseIdentifier = 1;

  /**
   * Implements __construct().
   *
   * @param string|int $identifier
   *   Identifier.
   * @param string $title
   *   Title.
   * @param string $language
   *   Language.
   * @param \ChapterThree\AppleNewsAPI\Document\Layouts\Layout $layout
   *   Layout.
   */
  public function __construct(string|int $identifier, string $title, string $language, Layout $layout) {
    $this->setIdentifier($identifier);
    $this->setTitle($title);
    $this->setLanguage($language);
    $this->setLayout($layout);
    $this->addComponentTextStyle('default', new ComponentTextStyle());
  }

  /**
   * Define optional properties.
   *
   * @return string[]
   *   Names of optional properties.
   */
  protected function optional(): array {
    return array_merge(parent::optional(), array(
      'advertisingSettings',
      'subtitle',
      'metadata',
      'documentStyle',
      'textStyles',
      'componentStyles',
      'componentLayouts',
      'colorScheme',
      'textFormat',
    ));
  }

  /**
   * Getter for version.
   *
   * @return string|null
   */
  public function getVersion(): string|int|float|null {
    return $this->version;
  }

  /**
   * Setter for version.
   *
   * @param string|int|float $version
   *   Apple News Format version, e.g. "1.14".
   *
   * @return $this
   */
  public function setVersion(string|int|float $version): static {
    $this->version = (string) $version;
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
   * @param string|int $identifier
   *   Identifier.
   *
   * @return $this
   */
  public function setIdentifier(string|int $identifier): static {
    $this->identifier = (string) $identifier;
    return $this;
  }

  /**
   * Getter for title.
   *
   * @return string|null
   */
  public function getTitle(): ?string {
    return $this->title;
  }

  /**
   * Setter for title.
   *
   * @param string $title
   *   Title.
   *
   * @return $this
   */
  public function setTitle(string $title): static {
    $this->title = (string) $title;
    return $this;
  }

  /**
   * Getter for language.
   *
   * @return string|null
   */
  public function getLanguage(): ?string {
    return $this->language;
  }

  /**
   * Setter for language.
   *
   * @param string $language
   *   Language.
   *
   * @return $this
   */
  public function setLanguage(string $language): static {
    $this->language = (string) $language;
    return $this;
  }

  /**
   * Getter for layout.
   *
   * @return \ChapterThree\AppleNewsAPI\Document\Layouts\Layout|null
   */
  public function getLayout(): ?Layout {
    return $this->layout;
  }

  /**
   * Setter for layout.
   *
   * @param \ChapterThree\AppleNewsAPI\Document\Layouts\Layout $layout
   *   Layout.
   *
   * @return $this
   */
  public function setLayout(Layout $layout): static {
    $this->layout = $layout;
    return $this;
  }

  /**
   * Getter for child components.
   *
   * @return \ChapterThree\AppleNewsAPI\Document\Components\Component[]|null
   *   List of components.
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
      if ($component instanceof ComponentNested) {
        /** @var \ChapterThree\AppleNewsAPI\Document\Components\ComponentNested $component */
        $descendants = $component->getComponentsFlattened();
        $components = array_merge($components, $descendants);
      }
    }
    return $components;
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
   * Getter for componentTextStyles.
   *
   * @return array<string, \ChapterThree\AppleNewsAPI\Document\Styles\ComponentTextStyle>|null
   */
  public function getComponentTextStyles(): ?array {
    return $this->componentTextStyles;
  }

  /**
   * Setter for componentTextStyles.
   *
   * @param string $name
   *   Name.
   * @param ComponentTextStyle $component_text_style
   *   ComponentTextStyle.
   *
   * @return $this
   */
  public function addComponentTextStyle(string $name, ComponentTextStyle $component_text_style): static {
    $this->componentTextStyles[(string) $name] = $component_text_style;
    return $this;
  }

  /**
   * Getter for advertisingSettings.
   *
   * @return \ChapterThree\AppleNewsAPI\Document\AdvertisingSettings|null
   */
  public function getAdvertisingSettings(): ?AdvertisingSettings {
    return $this->advertisingSettings;
  }

  /**
   * Setter for advertisingSettings.
   *
   * @param AdvertisingSettings $value
   *
   * @return $this
   *
   * @deprecated Deprecated by Apple: advertisement settings are now controlled in News Publisher.
   */
  public function setAdvertisingSettings(AdvertisingSettings $value): static {
    $this->advertisingSettings = $value;
    return $this;
  }

  /**
   * Getter for subtitle.
   *
   * @return string|null
   */
  public function getSubtitle(): ?string {
    return $this->subtitle;
  }

  /**
   * Setter for subtitle.
   *
   * @param string $subtitle
   *   Subtitle.
   *
   * @return $this
   *
   * @deprecated The subtitle property is deprecated in Apple News Format.
   */
  public function setSubtitle(string $subtitle): static {
    $this->subtitle = (string) $subtitle;
    return $this;
  }

  /**
   * Getter for metadata.
   *
   * @return \ChapterThree\AppleNewsAPI\Document\Metadata|null
   */
  public function getMetadata(): ?Metadata {
    return $this->metadata;
  }

  /**
   * Setter for metadata.
   *
   * @param Metadata $metadata
   *   Metadata.
   *
   * @return $this
   */
  public function setMetadata(Metadata $metadata): static {
    $this->metadata = $metadata;
    return $this;
  }

  /**
   * Getter for documentStyle.
   *
   * @return \ChapterThree\AppleNewsAPI\Document\Styles\DocumentStyle|null
   */
  public function getDocumentStyle(): ?DocumentStyle {
    return $this->documentStyle;
  }

  /**
   * Setter for documentStyle.
   *
   * @param DocumentStyle $document_style
   *   DocumentStyle.
   *
   * @return $this
   */
  public function setDocumentStyle(DocumentStyle $document_style): static {
    $this->documentStyle = $document_style;
    return $this;
  }

  /**
   * Getter for textStyles.
   *
   * @return array<string, \ChapterThree\AppleNewsAPI\Document\Styles\TextStyle>|null
   */
  public function getTextStyles(): ?array {
    return $this->textStyles;
  }

  /**
   * Setter for textStyles.
   *
   * @param string $name
   *   Name.
   * @param \ChapterThree\AppleNewsAPI\Document\Styles\TextStyle $text_style
   *   TextStyle.
   *
   * @return $this
   */
  public function addTextStyle(string $name, TextStyle $text_style): static {
    $this->textStyles[(string) $name] = $text_style;
    return $this;
  }

  /**
   * Getter for componentStyles.
   *
   * @return array<string, \ChapterThree\AppleNewsAPI\Document\Styles\ComponentStyle>|null
   */
  public function getComponentStyles(): ?array {
    return $this->componentStyles;
  }

  /**
   * Setter for componentStyles.
   *
   * @param string $name
   *   Name.
   * @param \ChapterThree\AppleNewsAPI\Document\Styles\ComponentStyle $component_style
   *   ComponentStyle.
   *
   * @return $this
   */
  public function addComponentStyle(string $name, ComponentStyle $component_style): static {
    $this->componentStyles[(string) $name] = $component_style;
    return $this;
  }

  /**
   * Getter for componentLayouts.
   *
   * @return array<string, \ChapterThree\AppleNewsAPI\Document\Layouts\ComponentLayout>|null
   */
  public function getComponentLayouts(): ?array {
    return $this->componentLayouts;
  }

  /**
   * Setter for componentLayouts.
   *
   * @param string $name
   *   Name.
   * @param \ChapterThree\AppleNewsAPI\Document\Layouts\ComponentLayout $component_layout
   *   ComponentLayout.
   *
   * @return $this
   */
  public function addComponentLayout(string $name, ComponentLayout $component_layout): static {
    $this->componentLayouts[(string) $name] = $component_layout;
    return $this;
  }

  /**
   * Getter for colorScheme.
   *
   * @return \ChapterThree\AppleNewsAPI\Document\ColorScheme|null
   */
  public function getColorScheme(): ?ColorScheme {
    return $this->colorScheme;
  }

  /**
   * Setter for colorScheme.
   *
   * @param \ChapterThree\AppleNewsAPI\Document\ColorScheme $value
   *   ColorScheme.
   *
   * @return $this
   */
  public function setColorScheme(ColorScheme $value): static {
    $this->colorScheme = $value;
    return $this;
  }

  /**
   * Getter for textFormat.
   *
   * @return string|null
   */
  public function getTextFormat(): ?string {
    return $this->textFormat;
  }

  /**
   * Setter for textFormat.
   *
   * @param string $value
   *   TextFormat.
   *
   * @return $this
   */
  public function setTextFormat(string $value): static {
    if (!in_array($value, array('markdown', 'html', 'none'), TRUE)) {
      $this->triggerError('textFormat is not valid');
    }
    else {
      $this->textFormat = $value;
    }
    return $this;
  }

  /**
   * Implements JsonSerializable::jsonSerialize().
   */
  public function jsonSerialize(): mixed {

    if (!isset($this->componentTextStyles['default'])) {
      $msg = "Document must have at least a \"default\" ComponentTextStyle.";
      $this->triggerError($msg);
      return NULL;
    }

    foreach ($this->getUndefinedReferences() as $msg) {
      $this->triggerError($msg);
    }

    return parent::jsonSerialize();
  }

  /**
   * Finds named layouts and styles that are used but not defined.
   *
   * Components and their conditional variants, table cell styles, formatted
   * text and inline text styles may refer to a component layout, component
   * style, component text style or text style by name. Each name must be
   * defined on the document. Everything reachable from the document is
   * checked, including nested components and the document's own styles.
   *
   * @return string[]
   *   One message per undefined name; empty if every reference resolves.
   */
  public function getUndefinedReferences(): array {
    $messages = [];
    $this->findUndefinedReferences($this, 'document', $messages);
    return array_values(array_unique($messages));
  }

  /**
   * Recursive helper for getUndefinedReferences().
   *
   * @param mixed $value
   *   The value to inspect: an object, an array of values, or a scalar.
   * @param string $context
   *   Describes where the value is, for messages.
   * @param string[] $messages
   *   Collected messages.
   * @param \SplObjectStorage<object, mixed>|null $seen
   *   Objects already visited.
   */
  private function findUndefinedReferences(mixed $value, string $context, array &$messages, ?\SplObjectStorage $seen = NULL): void {
    if (is_array($value)) {
      foreach ($value as $item) {
        $this->findUndefinedReferences($item, $context, $messages, $seen);
      }
      return;
    }
    if (!is_object($value)) {
      return;
    }
    $seen ??= new \SplObjectStorage();
    if ($seen->offsetExists($value)) {
      return;
    }
    $seen->offsetSet($value);

    if ($value instanceof Component) {
      $context = 'a "' . $value->getRole() . '" component';
    }

    // Property values, including protected ones.
    $properties = [];
    foreach ((array) $value as $key => $property) {
      $key = (string) $key;
      $pos = strrpos($key, "\0");
      $properties[$pos === FALSE ? $key : substr($key, $pos + 1)] = $property;
    }

    // Which definitions a property of this object refers to by name.
    $references = [];
    if ($value instanceof InlineTextStyle) {
      $references['textStyle'] = ['text style', $this->textStyles ?: []];
    }
    elseif ($value instanceof Component || $value instanceof Conditional ||
      $value instanceof FormattedText || $value instanceof TableCellStyle ||
      $value instanceof ConditionalTableCellStyle
    ) {
      $references['layout'] = ['component layout', $this->componentLayouts ?: []];
      $references['style'] = ['component style', $this->componentStyles ?: []];
      $references['textStyle'] = ['component text style', $this->componentTextStyles ?: []];
    }
    foreach ($references as $property => [$label, $defined]) {
      $name = $properties[$property] ?? NULL;
      if (is_string($name) && $name !== '' && $name !== 'none' && !isset($defined[$name])) {
        $messages[] = "Undefined {$label} \"{$name}\" used by {$context}.";
      }
    }

    foreach ($properties as $property) {
      $this->findUndefinedReferences($property, $context, $messages, $seen);
    }
  }

  /**
   * Generates a unique identifier in this document.
   *
   * @return string
   *   Identifier.
   */
  public function generateIdentifier(): string {
    return '_' . $this->baseIdentifier++;
  }

}
