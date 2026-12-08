<?php

/**
 * @file
 * Tests for ChapterThree\AppleNewsAPI\Document\Styles\Tables\TableColumnStyle.
 */

/**
 * Tests for the TableColumnStyle class.
 */
class TableColumnStyleTest extends \PHPUnit\Framework\TestCase {

  /**
   * Setting properties and outputting json.
   */
  public function testSetters() {

    $obj = new \ChapterThree\AppleNewsAPI\Document\Styles\Tables\TableColumnStyle();

    // Required properties.
    $expected = '{}';
    $this->assertJsonStringEqualsJsonString($expected, $obj->json());

    // Optional properties.
    $this->assertSame($obj, $obj->setBackgroundColor('#FF0000'));
    $this->assertSame($obj, $obj->setConditional(array(new \ChapterThree\AppleNewsAPI\Document\Styles\Tables\ConditionalTableColumnStyle(array(new \ChapterThree\AppleNewsAPI\Document\Styles\Tables\TableColumnSelector())))));
    $this->assertSame($obj, $obj->setDivider(new \ChapterThree\AppleNewsAPI\Document\Styles\Tables\TableStrokeStyle()));
    $this->assertSame($obj, $obj->setMinimumWidth('10vw'));
    $this->assertSame($obj, $obj->setWidth(2));
    $expected = '{"backgroundColor":"#FF0000","conditional":[{"selectors":[{}]}],"divider":{},"minimumWidth":"10vw","width":2}';
    $this->assertJsonStringEqualsJsonString($expected, $obj->json());

  }

}
