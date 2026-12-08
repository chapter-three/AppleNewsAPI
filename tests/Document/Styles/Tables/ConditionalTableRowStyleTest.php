<?php

/**
 * @file
 * Tests for ChapterThree\AppleNewsAPI\Document\Styles\Tables\ConditionalTableRowStyle.
 */

/**
 * Tests for the ConditionalTableRowStyle class.
 */
class ConditionalTableRowStyleTest extends \PHPUnit\Framework\TestCase {

  /**
   * Setting properties and outputting json.
   */
  public function testSetters() {

    $obj = new \ChapterThree\AppleNewsAPI\Document\Styles\Tables\ConditionalTableRowStyle(array(new \ChapterThree\AppleNewsAPI\Document\Styles\Tables\TableRowSelector()));

    // Required properties.
    $expected = '{"selectors":[{}]}';
    $this->assertJsonStringEqualsJsonString($expected, $obj->json());

    // Optional properties.
    $this->assertSame($obj, $obj->setBackgroundColor('#FF0000'));
    $this->assertSame($obj, $obj->setDivider(new \ChapterThree\AppleNewsAPI\Document\Styles\Tables\TableStrokeStyle()));
    $this->assertSame($obj, $obj->setHeight('10vw'));
    $expected = '{"selectors":[{}],"backgroundColor":"#FF0000","divider":{},"height":"10vw"}';
    $this->assertJsonStringEqualsJsonString($expected, $obj->json());

  }

}
