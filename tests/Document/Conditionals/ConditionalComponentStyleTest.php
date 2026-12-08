<?php

/**
 * @file
 * Tests for ChapterThree\AppleNewsAPI\Document\Conditionals\ConditionalComponentStyle.
 */

/**
 * Tests for the ConditionalComponentStyle class.
 */
class ConditionalComponentStyleTest extends \PHPUnit\Framework\TestCase {

  /**
   * Setting properties and outputting json.
   */
  public function testSetters() {

    $obj = new \ChapterThree\AppleNewsAPI\Document\Conditionals\ConditionalComponentStyle((new \ChapterThree\AppleNewsAPI\Document\Conditionals\Condition())->setPlatform('ios'));

    // Required properties.
    $expected = '{"conditions":[{"platform":"ios"}]}';
    $this->assertJsonStringEqualsJsonString($expected, $obj->json());

    // Optional properties.
    $this->assertSame($obj, $obj->setBackgroundColor('#FF0000'));
    $this->assertSame($obj, $obj->setBorder(new \ChapterThree\AppleNewsAPI\Document\Styles\Border()));
    $this->assertSame($obj, $obj->setFill(new \ChapterThree\AppleNewsAPI\Document\Styles\Fills\ImageFill('bundle://image.jpg')));
    $this->assertSame($obj, $obj->setMask(new \ChapterThree\AppleNewsAPI\Document\Styles\CornerMask()));
    $this->assertSame($obj, $obj->setOpacity(1.5));
    $this->assertSame($obj, $obj->setTableStyle(new \ChapterThree\AppleNewsAPI\Document\Styles\Tables\TableStyle()));
    $this->assertSame($obj, $obj->setShadow(new \ChapterThree\AppleNewsAPI\Document\Styles\ComponentShadow('#FF0000', '10vw')));
    $expected = '{"conditions":[{"platform":"ios"}],"backgroundColor":"#FF0000","border":{},"fill":{"type":"image","URL":"bundle://image.jpg"},"mask":{},"opacity":1.5,"tableStyle":{},"shadow":{"color":"#FF0000","radius":"10vw"}}';
    $this->assertJsonStringEqualsJsonString($expected, $obj->json());

  }

}
