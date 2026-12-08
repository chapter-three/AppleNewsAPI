<?php

/**
 * @file
 * Tests for ChapterThree\AppleNewsAPI\Document.
 */

use ChapterThree\AppleNewsAPI\Document;
use ChapterThree\AppleNewsAPI\Document\Components\Body;
use ChapterThree\AppleNewsAPI\Document\Layouts\Layout;
use ChapterThree\AppleNewsAPI\Document\Styles\ComponentTextStyle;

/**
 * Tests using Document class.
 */
class DocumentTest extends \PHPUnit\Framework\TestCase {

  /**
   * Setting properties and outputting json.
   *
   * @todo When for instance a ComponentTextStyle adds a new DropCapStyle()
   * without the required numberOfLines property, no error is thrown in
   * Base::__toString().
   */
  public function testSetters() {

    $obj = new Document(1, 'title', 'en', new Layout(7, 1024));
    $obj->addComponent(new Body('body text'))
      ->addComponentTextStyle('default', new ComponentTextStyle());

    $expected = '{"version":"' . $obj->getVersion() . '","identifier":"1","title":"title","language":"en","layout":{"columns":7,"width":1024},"components":[{"text":"body text","role": "body"}],"componentTextStyles":{"default":{}}}';

    $this->assertJsonStringEqualsJsonString($expected, $obj->json());

    // Optional properties.
    $expected = '{"version":"' . $obj->getVersion() . '","identifier":"1","title":"title","subtitle":"subtitle","language":"en","layout":{"columns":7,"width":1024},"components":[{"text":"body text","role": "body"}],"componentTextStyles":{"default":{}}}';

    $obj->setSubtitle('subtitle');
    $this->assertJsonStringEqualsJsonString($expected, $obj->json());

    // Version can be overridden.
    $obj->setVersion(1.7);
    $this->assertSame('1.7', $obj->getVersion());
    $this->assertStringContainsString('"version":"1.7"', $obj->json());

    // Test validation.
    $obj = new Document(1, 'title', 'en', new Layout(7, 1024));
    $this->assertEquals(FALSE, @$obj->json());

  }

}
