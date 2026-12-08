<?php

/**
 * @file
 * Tests for ChapterThree\AppleNewsAPI\Document\Styles\Fills\RepeatableImageFill.
 */

/**
 * Tests for the RepeatableImageFill class.
 */
class RepeatableImageFillTest extends \PHPUnit\Framework\TestCase {

  /**
   * Setting properties and outputting json.
   */
  public function testSetters() {

    $obj = new \ChapterThree\AppleNewsAPI\Document\Styles\Fills\RepeatableImageFill('https://example.com/a');

    // Required properties.
    $expected = '{"type":"repeatable_image","URL":"https://example.com/a"}';
    $this->assertJsonStringEqualsJsonString($expected, $obj->json());

    // Optional properties.
    $this->assertSame($obj, $obj->setHeight('10vw'));
    $this->assertSame($obj, $obj->setHorizontalAlignment('left'));
    $this->assertSame($obj, $obj->setRepeat('none'));
    $this->assertSame($obj, $obj->setVerticalAlignment('top'));
    $this->assertSame($obj, $obj->setWidth('10vw'));
    $expected = '{"type":"repeatable_image","URL":"https://example.com/a","height":"10vw","horizontalAlignment":"left","repeat":"none","verticalAlignment":"top","width":"10vw"}';
    $this->assertJsonStringEqualsJsonString($expected, $obj->json());

    // Test validation.
    @$obj->setHorizontalAlignment('invalid value');
    $this->assertSame('left', $obj->getHorizontalAlignment());

  }

}
