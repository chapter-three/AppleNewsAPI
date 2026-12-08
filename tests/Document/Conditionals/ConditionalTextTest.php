<?php

/**
 * @file
 * Tests for ChapterThree\AppleNewsAPI\Document\Conditionals\ConditionalText.
 */

/**
 * Tests for the ConditionalText class.
 */
class ConditionalTextTest extends \PHPUnit\Framework\TestCase {

  /**
   * Setting properties and outputting json.
   */
  public function testSetters() {

    $obj = new \ChapterThree\AppleNewsAPI\Document\Conditionals\ConditionalText((new \ChapterThree\AppleNewsAPI\Document\Conditionals\Condition())->setPlatform('ios'));

    // Required properties.
    $expected = '{"conditions":[{"platform":"ios"}]}';
    $this->assertJsonStringEqualsJsonString($expected, $obj->json());

    // Optional properties.
    $this->assertSame($obj, $obj->setAnchor(new \ChapterThree\AppleNewsAPI\Document\Anchor('bottom')));
    $this->assertSame($obj, $obj->setAnimation(new \ChapterThree\AppleNewsAPI\Document\Animations\ComponentAnimations\AppearAnimation()));
    $this->assertSame($obj, $obj->setBehavior(new \ChapterThree\AppleNewsAPI\Document\Behaviors\Parallax()));
    $this->assertSame($obj, $obj->setHidden(TRUE));
    $this->assertSame($obj, $obj->setInlineTextStyles(array(new \ChapterThree\AppleNewsAPI\Document\Styles\InlineTextStyle(0, 5, 'style-name'))));
    $this->assertSame($obj, $obj->setLayout(new \ChapterThree\AppleNewsAPI\Document\Layouts\ComponentLayout()));
    $this->assertSame($obj, $obj->setStyle(new \ChapterThree\AppleNewsAPI\Document\Styles\ComponentStyle()));
    $this->assertSame($obj, $obj->setTextStyle(new \ChapterThree\AppleNewsAPI\Document\Styles\ComponentTextStyle()));
    $expected = '{"conditions":[{"platform":"ios"}],"anchor":{"targetAnchorPosition":"bottom"},"animation":{"type":"appear"},"behavior":{"type":"parallax"},"hidden":true,"inlineTextStyles":[{"rangeStart":0,"rangeLength":5,"textStyle":"style-name"}],"layout":{},"style":{},"textStyle":{}}';
    $this->assertJsonStringEqualsJsonString($expected, $obj->json());

  }

}
