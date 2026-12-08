<?php

/**
 * @file
 * Tests for ChapterThree\AppleNewsAPI\Document\Styles\Tables\TableRowStyle.
 */

/**
 * Tests for the TableRowStyle class.
 */
class TableRowStyleTest extends \PHPUnit\Framework\TestCase {

  /**
   * Setting properties and outputting json.
   */
  public function testSetters() {

    $obj = new \ChapterThree\AppleNewsAPI\Document\Styles\Tables\TableRowStyle();

    // Required properties.
    $expected = '{}';
    $this->assertJsonStringEqualsJsonString($expected, $obj->json());

    // Optional properties.
    $this->assertSame($obj, $obj->setBackgroundColor('#FF0000'));
    $this->assertSame($obj, $obj->setConditional(array(new \ChapterThree\AppleNewsAPI\Document\Styles\Tables\ConditionalTableRowStyle(array(new \ChapterThree\AppleNewsAPI\Document\Styles\Tables\TableRowSelector())))));
    $this->assertSame($obj, $obj->setDivider(new \ChapterThree\AppleNewsAPI\Document\Styles\Tables\TableStrokeStyle()));
    $this->assertSame($obj, $obj->setHeight('10vw'));
    $expected = '{"backgroundColor":"#FF0000","conditional":[{"selectors":[{}]}],"divider":{},"height":"10vw"}';
    $this->assertJsonStringEqualsJsonString($expected, $obj->json());

  }

}
