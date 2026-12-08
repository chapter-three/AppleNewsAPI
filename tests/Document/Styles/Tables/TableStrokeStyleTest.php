<?php

/**
 * @file
 * Tests for ChapterThree\AppleNewsAPI\Document\Styles\Tables\TableStrokeStyle.
 */

/**
 * Tests for the TableStrokeStyle class.
 */
class TableStrokeStyleTest extends \PHPUnit\Framework\TestCase {

  /**
   * Setting properties and outputting json.
   */
  public function testSetters() {

    $obj = new \ChapterThree\AppleNewsAPI\Document\Styles\Tables\TableStrokeStyle();

    // Required properties.
    $expected = '{}';
    $this->assertJsonStringEqualsJsonString($expected, $obj->json());

    // Optional properties.
    $this->assertSame($obj, $obj->setColor('#FF0000'));
    $this->assertSame($obj, $obj->setStyle('solid'));
    $this->assertSame($obj, $obj->setWidth('10vw'));
    $expected = '{"color":"#FF0000","style":"solid","width":"10vw"}';
    $this->assertJsonStringEqualsJsonString($expected, $obj->json());

    // Test validation.
    @$obj->setStyle('invalid value');
    $this->assertSame('solid', $obj->getStyle());

  }

}
