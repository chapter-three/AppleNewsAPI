<?php

/**
 * @file
 * Tests for properties and objects added to track current Apple News Format.
 */

use ChapterThree\AppleNewsAPI\Document;
use ChapterThree\AppleNewsAPI\Document\Additions\ComponentLink;
use ChapterThree\AppleNewsAPI\Document\Additions\LinkAddition;
use ChapterThree\AppleNewsAPI\Document\Animations\Scenes\FadingStickyHeader;
use ChapterThree\AppleNewsAPI\Document\CaptionDescriptor;
use ChapterThree\AppleNewsAPI\Document\ColorScheme;
use ChapterThree\AppleNewsAPI\Document\Components\ArticleLink;
use ChapterThree\AppleNewsAPI\Document\Components\ArticleTitle;
use ChapterThree\AppleNewsAPI\Document\Components\Body;
use ChapterThree\AppleNewsAPI\Document\Components\Container;
use ChapterThree\AppleNewsAPI\Document\Components\Photo;
use ChapterThree\AppleNewsAPI\Document\Components\Video;
use ChapterThree\AppleNewsAPI\Document\Conditionals\Condition;
use ChapterThree\AppleNewsAPI\Document\Conditionals\ConditionalComponent;
use ChapterThree\AppleNewsAPI\Document\Conditionals\ConditionalComponentLayout;
use ChapterThree\AppleNewsAPI\Document\Conditionals\ConditionalDocumentStyle;
use ChapterThree\AppleNewsAPI\Document\Conditionals\ConditionalText;
use ChapterThree\AppleNewsAPI\Document\Issue;
use ChapterThree\AppleNewsAPI\Document\Layouts\ComponentLayout;
use ChapterThree\AppleNewsAPI\Document\Layouts\HorizontalStackDisplay;
use ChapterThree\AppleNewsAPI\Document\Layouts\Layout;
use ChapterThree\AppleNewsAPI\Document\Layouts\Padding;
use ChapterThree\AppleNewsAPI\Document\LinkedArticle;
use ChapterThree\AppleNewsAPI\Document\Metadata;
use ChapterThree\AppleNewsAPI\Document\Styles\ComponentShadow;
use ChapterThree\AppleNewsAPI\Document\Styles\ComponentStyle;
use ChapterThree\AppleNewsAPI\Document\Styles\ComponentTextStyle;
use ChapterThree\AppleNewsAPI\Document\Styles\CornerMask;
use ChapterThree\AppleNewsAPI\Document\Styles\DocumentStyle;
use ChapterThree\AppleNewsAPI\Document\Styles\DropCapStyle;
use ChapterThree\AppleNewsAPI\Document\Styles\Fills\VideoFill;
use ChapterThree\AppleNewsAPI\Document\Styles\ListItemStyle;
use ChapterThree\AppleNewsAPI\Document\Styles\TextStrokeStyle;
use ChapterThree\AppleNewsAPI\Document\Styles\TextStyle;
use ChapterThree\AppleNewsAPI\Document\Tables\FloatDataFormat;
use ChapterThree\AppleNewsAPI\Document\Tables\ImageDataFormat;

/**
 * Tests for properties and objects added to track current Apple News Format.
 */
class FormatUpdateTest extends \PHPUnit\Framework\TestCase {

  /**
   * Conditional properties and hidden on components.
   */
  public function testComponentConditional() {
    $dark = (new Condition())->setPreferredColorScheme('dark');
    $narrow = (new Condition())->setMaxViewportWidth(400);

    $obj = new Body('body text');
    $obj->setHidden(FALSE)
      ->addConditional((new ConditionalText($dark))->setTextStyle('dark-body'))
      ->addConditional((new ConditionalComponent(array($dark, $narrow)))->setHidden(TRUE));

    $expected = '{"role":"body","text":"body text","hidden":false,"conditional":[' .
      '{"conditions":[{"preferredColorScheme":"dark"}],"textStyle":"dark-body"},' .
      '{"conditions":[{"preferredColorScheme":"dark"},{"maxViewportWidth":400}],"hidden":true}]}';
    $this->assertJsonStringEqualsJsonString($expected, $obj->json());

    // A conditional without conditions is invalid.
    $invalid = new ConditionalComponent(array());
    $this->assertFalse(@$invalid->json());

    // Validation.
    @$dark->setPlatform('android');
    $this->assertNull($dark->getPlatform());
  }

  /**
   * Additions on text and image components.
   */
  public function testAdditions() {
    $obj = new Body('Read more here');
    $obj->addAddition(new LinkAddition('https://example.com', 0, 9));
    $expected = '{"role":"body","text":"Read more here","additions":[{"type":"link","URL":"https://example.com","rangeStart":0,"rangeLength":9}]}';
    $this->assertJsonStringEqualsJsonString($expected, $obj->json());

    $obj = new Photo('bundle://photo.jpg');
    $obj->addAddition(new ComponentLink('https://example.com'));
    $expected = '{"role":"photo","URL":"bundle://photo.jpg","additions":[{"type":"link","URL":"https://example.com"}]}';
    $this->assertJsonStringEqualsJsonString($expected, $obj->json());

    // CaptionDescriptor inherits additions from Text.
    $obj = new CaptionDescriptor('caption');
    $obj->setAdditions(array(new LinkAddition('https://example.com', 0, 7)));
    $this->assertCount(1, $obj->getAdditions());
  }

  /**
   * Container display properties and ArticleLink / ArticleTitle.
   */
  public function testContainers() {
    $obj = new Container();
    $obj->addComponent(new Body('a'))
      ->setContentDisplay(new HorizontalStackDisplay())
      ->setAllowAutoplacedAds(FALSE)
      ->addAddition(new ComponentLink('https://example.com'));
    $expected = '{"role":"container","components":[{"role":"body","text":"a"}],"contentDisplay":{"type":"horizontal_stack"},' .
      '"allowAutoplacedAds":false,"additions":[{"type":"link","URL":"https://example.com"}]}';
    $this->assertJsonStringEqualsJsonString($expected, $obj->json());

    try {
      $obj->setContentDisplay(new \stdClass());
      $this->fail('Expected a TypeError.');
    }
    catch (\TypeError $e) {
    }
    $this->assertInstanceOf(HorizontalStackDisplay::class, $obj->getContentDisplay());

    $link = new ArticleLink();
    $link->setArticleIdentifier('https://apple.news/AT6kNQslCQy6EE4bF8hpOoQ')
      ->addComponent(new ArticleTitle());
    $expected = '{"role":"article_link","articleIdentifier":"https://apple.news/AT6kNQslCQy6EE4bF8hpOoQ","components":[{"role":"article_title"}]}';
    $this->assertJsonStringEqualsJsonString($expected, $link->json());

    // Nested components are flattened recursively.
    $inner = (new Container())->addComponent(new Body('b'))->addComponent(new Body('c'));
    $outer = (new Container())->addComponent($inner);
    $this->assertCount(3, $outer->getComponentsFlattened());
    $doc = new Document(1, 'title', 'en', new Layout(7, 1024));
    $doc->addComponent($outer);
    $this->assertCount(4, $doc->getComponentsFlattened());

    $title = new ArticleTitle('Custom title');
    $this->assertJsonStringEqualsJsonString('{"role":"article_title","text":"Custom title"}', $title->json());
  }

  /**
   * Document level properties.
   */
  public function testDocument() {
    $obj = new Document(1, 'title', 'en', new Layout(7, 1024));
    $obj->addComponent(new Body('body text'))
      ->setTextFormat('html')
      ->setColorScheme((new ColorScheme())->setAutomaticDarkModeEnabled(TRUE));
    $json = json_decode($obj->json(), TRUE);
    $this->assertSame('html', $json['textFormat']);
    $this->assertSame(array('automaticDarkModeEnabled' => TRUE), $json['colorScheme']);

    @$obj->setTextFormat('rtf');
    $this->assertSame('html', $obj->getTextFormat());

    $style = new DocumentStyle('#FFFFFF');
    $style->addConditional((new ConditionalDocumentStyle((new Condition())->setPreferredColorScheme('dark')))->setBackgroundColor('#000000'));
    $expected = '{"backgroundColor":"#FFFFFF","conditional":[{"conditions":[{"preferredColorScheme":"dark"}],"backgroundColor":"#000000"}]}';
    $this->assertJsonStringEqualsJsonString($expected, $style->json());
  }

  /**
   * Metadata properties.
   */
  public function testMetadata() {
    $obj = new Metadata();
    $obj->setContentGenerationType('AI')
      ->setIssue((new Issue('issue-1'))->setOrder(2))
      ->addLink(new LinkedArticle('related', 'https://apple.news/AT6kNQslCQy6EE4bF8hpOoQ'));
    $expected = '{"contentGenerationType":"AI","issue":{"identifier":"issue-1","order":2},' .
      '"links":[{"relationship":"related","URL":"https://apple.news/AT6kNQslCQy6EE4bF8hpOoQ"}]}';
    $this->assertJsonStringEqualsJsonString($expected, $obj->json());

    @$obj->setContentGenerationType('human');
    $this->assertSame('AI', $obj->getContentGenerationType());
  }

  /**
   * Layout and style properties.
   */
  public function testLayoutAndStyles() {
    $layout = new ComponentLayout();
    $layout->setMinimumWidth('20cw')
      ->setMaximumWidth(600)
      ->setIgnoreViewportPadding('both')
      ->setPadding((new Padding())->setTop(10)->setBottom('2vh'))
      ->addConditional((new ConditionalComponentLayout((new Condition())->setMaxColumns(4)))->setColumnSpan(4));
    $expected = '{"minimumWidth":"20cw","maximumWidth":600,"ignoreViewportPadding":"both","padding":{"top":10,"bottom":"2vh"},' .
      '"conditional":[{"conditions":[{"maxColumns":4}],"columnSpan":4}]}';
    $this->assertJsonStringEqualsJsonString($expected, $layout->json());

    @$layout->setIgnoreViewportPadding('top');
    $this->assertSame('both', $layout->getIgnoreViewportPadding());
    $layout->setIgnoreViewportPadding(TRUE);
    $this->assertTrue($layout->getIgnoreViewportPadding());

    $style = new ComponentStyle();
    $style->setMask((new CornerMask())->setRadius(10)->setTopLeft(FALSE))
      ->setShadow((new ComponentShadow('#00000055', 8))->setOpacity(0.5))
      ->setTableStyle('none');
    $expected = '{"mask":{"radius":10,"topLeft":false},"shadow":{"color":"#00000055","radius":8,"opacity":0.5},"tableStyle":"none"}';
    $this->assertJsonStringEqualsJsonString($expected, $style->json());

    $text = new ComponentTextStyle();
    $text->setHyphenation(TRUE)
      ->setHyphenationMinimumCharactersAfter(3)
      ->setHyphenationMinimumCharactersBefore(2)
      ->setHyphenationMinimumWordLength(6)
      ->setHyphenationZone(20)
      ->setLineBalancing(FALSE)
      ->setOrderedListItems(new ListItemStyle('decimal'))
      ->setUnorderedListItems((new ListItemStyle('character'))->setCharacter('*'));
    $expected = '{"hyphenation":true,"hyphenationMinimumCharactersAfter":3,"hyphenationMinimumCharactersBefore":2,' .
      '"hyphenationMinimumWordLength":6,"hyphenationZone":20,"lineBalancing":false,' .
      '"orderedListItems":{"type":"decimal"},"unorderedListItems":{"type":"character","character":"*"}}';
    $this->assertJsonStringEqualsJsonString($expected, $text->json());

    $this->assertInstanceOf(TextStyle::class, $text);
    $this->assertJsonStringEqualsJsonString('{"numberOfLines":3,"numberOfRaisedLines":1}', (new DropCapStyle(3))->setNumberOfRaisedLines(1)->json());
    $this->assertJsonStringEqualsJsonString('{"color":"#FF0000","width":2}', (new TextStrokeStyle())->setColor('#FF0000')->setWidth(2)->json());
  }

  /**
   * Media, scene and data format properties.
   */
  public function testMisc() {
    $video = new Video('https://example.com/video.m3u8');
    $video->setAllowsPrerollAds(FALSE);
    $this->assertJsonStringEqualsJsonString('{"role":"video","URL":"https://example.com/video.m3u8","allowsPrerollAds":false}', $video->json());

    $fill = new VideoFill('https://example.com/video.m3u8', 'bundle://still.jpg');
    $fill->setLoop(TRUE);
    $this->assertTrue(json_decode($fill->json(), TRUE)['loop']);

    $scene = new FadingStickyHeader();
    $scene->setFadeColor('#000000');
    $this->assertJsonStringEqualsJsonString('{"type":"fading_sticky_header","fadeColor":"#000000"}', $scene->json());

    $this->assertJsonStringEqualsJsonString('{"type":"float","decimals":2}', (new FloatDataFormat())->setDecimals(2)->json());
    $this->assertJsonStringEqualsJsonString('{"type":"image","maximumWidth":"10vw"}', (new ImageDataFormat())->setMaximumWidth('10vw')->json());
  }

  /**
   * Typed setters and getters.
   */
  public function testTypedAccessors() {
    $dark = (new \ChapterThree\AppleNewsAPI\Document\Conditionals\Condition())->setPreferredColorScheme('dark');

    // setConditional() accepts a single object as well as an array.
    $conditional = (new \ChapterThree\AppleNewsAPI\Document\Conditionals\ConditionalText($dark))->setHidden(TRUE);
    $body = new Body('text');
    $body->setConditional($conditional);
    $this->assertSame([$conditional], $body->getConditional());
    $body->setConditional([$conditional, $conditional]);
    $this->assertCount(2, $body->getConditional());

    // "none" removes inline text styles in a conditional.
    $conditional->setInlineTextStyles('none');
    $this->assertSame('none', $conditional->getInlineTextStyles());
    @$conditional->setInlineTextStyles('other');
    $this->assertSame('none', $conditional->getInlineTextStyles());
    $this->assertStringContainsString('"inlineTextStyles":"none"', $conditional->json());

    // Getters return NULL until a value is set, then the value given.
    $layout = new \ChapterThree\AppleNewsAPI\Document\Layouts\ComponentLayout();
    $this->assertNull($layout->getMinimumHeight());
    $this->assertSame('50vh', $layout->setMinimumHeight('50vh')->getMinimumHeight());
    $this->assertSame(12.5, $layout->setMinimumHeight(12.5)->getMinimumHeight());

    // An array of link style properties may hold strings from configuration.
    $style = new \ChapterThree\AppleNewsAPI\Document\Styles\ComponentTextStyle();
    $style->setLinkStyle(['fontSize' => '12', 'textColor' => '#FF0000']);
    $this->assertJsonStringEqualsJsonString('{"linkStyle":{"fontSize":12,"textColor":"#FF0000"}}', $style->json());

    // A library object of the wrong class is rejected, not converted to its
    // JSON string, where a setter accepts a class or a string.
    $container = new Container();
    foreach ([
      fn() => $container->setContentDisplay(new Padding()),
      fn() => $container->setLayout(new Padding()),
      fn() => (new Photo('bundle://a.jpg'))->setCaption($layout),
    ] as $call) {
      try {
        $call();
        $this->fail('Expected a TypeError.');
      }
      catch (\TypeError $e) {
      }
    }
    $this->assertNull($container->getContentDisplay());
    $this->assertNull($container->getLayout());

    // Other stringable objects are still accepted as strings.
    $stringable = new class {
      public function __toString(): string {
        return 'named-layout';
      }
    };
    $this->assertSame('named-layout', $container->setLayout($stringable)->getLayout());

    // Wrong types are rejected.
    $this->expectException(\TypeError::class);
    $layout->setColumnSpan(new \stdClass());
  }

  /**
   * Named layouts and styles must be defined on the document.
   */
  public function testUndefinedReferences() {
    $dark = (new \ChapterThree\AppleNewsAPI\Document\Conditionals\Condition())->setPreferredColorScheme('dark');
    $doc = new \ChapterThree\AppleNewsAPI\Document('1', 'title', 'en', new \ChapterThree\AppleNewsAPI\Document\Layouts\Layout(7, 1024));
    $doc->addComponentTextStyle('default', new \ChapterThree\AppleNewsAPI\Document\Styles\ComponentTextStyle())
      ->addComponentLayout('bodyLayout', new \ChapterThree\AppleNewsAPI\Document\Layouts\ComponentLayout())
      ->addComponentStyle('panel', new \ChapterThree\AppleNewsAPI\Document\Styles\ComponentStyle())
      ->addTextStyle('highlight', new \ChapterThree\AppleNewsAPI\Document\Styles\TextStyle());

    $body = (new Body('text'))
      ->setLayout('bodyLayout')
      ->setStyle('panel')
      ->setTextStyle('default')
      ->addInlineTextStyles(new \ChapterThree\AppleNewsAPI\Document\Styles\InlineTextStyle(0, 2, 'highlight'))
      ->addConditional((new \ChapterThree\AppleNewsAPI\Document\Conditionals\ConditionalText($dark))->setTextStyle('default'));
    $doc->addComponent((new Container())->addComponent($body));
    $this->assertSame([], $doc->getUndefinedReferences());
    $this->assertNotFalse($doc->json());

    // Objects and "none" are not names to look up.
    $body->setStyle(new \ChapterThree\AppleNewsAPI\Document\Styles\ComponentStyle());
    $this->assertSame([], $doc->getUndefinedReferences());

    // Typos are reported, including in nested components and conditionals.
    $body->setLayout('bodyLayuot')
      ->setTextStyle('missing')
      ->addInlineTextStyles(new \ChapterThree\AppleNewsAPI\Document\Styles\InlineTextStyle(0, 2, 'nope'))
      ->addConditional((new \ChapterThree\AppleNewsAPI\Document\Conditionals\ConditionalText($dark))->setStyle('dark-panel'));
    $this->assertSame([
      'Undefined component layout "bodyLayuot" used by a "body" component.',
      'Undefined component text style "missing" used by a "body" component.',
      'Undefined component style "dark-panel" used by a "body" component.',
      'Undefined text style "nope" used by a "body" component.',
    ], $doc->getUndefinedReferences());

    // References inside the document's own styles are checked too.
    $cell = (new \ChapterThree\AppleNewsAPI\Document\Styles\Tables\TableCellStyle())->setTextStyle('cell-text');
    $table = (new \ChapterThree\AppleNewsAPI\Document\Styles\Tables\TableStyle())->setCells($cell);
    $doc->addComponentStyle('table', (new \ChapterThree\AppleNewsAPI\Document\Styles\ComponentStyle())->setTableStyle($table));
    $this->assertContains('Undefined component text style "cell-text" used by document.', $doc->getUndefinedReferences());
    $doc->addComponentTextStyle('cell-text', new \ChapterThree\AppleNewsAPI\Document\Styles\ComponentTextStyle());
    $this->assertCount(4, $doc->getUndefinedReferences());

    // The document is still generated; each problem raises a notice.
    $this->assertNotFalse(@$doc->json());
  }

  /**
   * Font weights are sent as numbers or names.
   */
  public function testFontWeight() {
    $style = new \ChapterThree\AppleNewsAPI\Document\Styles\ComponentTextStyle();
    $this->assertSame('medium', $style->setFontWeight('medium')->getFontWeight());
    $this->assertSame(500, $style->setFontWeight(500)->getFontWeight());
    // Numeric strings are converted, since the format requires numbers.
    $this->assertSame(700, $style->setFontWeight('700')->getFontWeight());
    $this->assertStringContainsString('"fontWeight":700', $style->json());
    // Invalid weights are rejected and the previous value is kept.
    foreach (['heavyish', 'Bold', 550, 1000, '0', 0] as $invalid) {
      @$style->setFontWeight($invalid);
      $this->assertSame(700, $style->getFontWeight());
    }
    $conditional = new \ChapterThree\AppleNewsAPI\Document\Conditionals\ConditionalComponentTextStyle(
      (new \ChapterThree\AppleNewsAPI\Document\Conditionals\Condition())->setPreferredColorScheme('dark')
    );
    $this->assertSame(300, $conditional->setFontWeight('300')->getFontWeight());
  }

}
