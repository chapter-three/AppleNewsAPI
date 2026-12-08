<?php

/**
 * @file
 * Tests for ChapterThree\AppleNewsAPI\Document\Styles\Tables\ConditionalTableColumnStyle.
 */

/**
 * Tests for the ConditionalTableColumnStyle class.
 */
class ConditionalTableColumnStyleTest extends \PHPUnit\Framework\TestCase {

  /**
   * Setting properties and outputting json.
   */
  public function testSetters() {

    $obj = new \ChapterThree\AppleNewsAPI\Document\Styles\Tables\ConditionalTableColumnStyle(array(new \ChapterThree\AppleNewsAPI\Document\Styles\Tables\TableColumnSelector()));

    // Required properties.
    $expected = '{"selectors":[{}]}';
    $this->assertJsonStringEqualsJsonString($expected, $obj->json());

    // Optional properties.
    $this->assertSame($obj, $obj->setBackgroundColor('#FF0000'));
    $this->assertSame($obj, $obj->setDivider(new \ChapterThree\AppleNewsAPI\Document\Styles\Tables\TableStrokeStyle()));
    $this->assertSame($obj, $obj->setMinimumWidth('10vw'));
    $this->assertSame($obj, $obj->setWidth(2));
    $expected = '{"selectors":[{}],"backgroundColor":"#FF0000","divider":{},"minimumWidth":"10vw","width":2}';
    $this->assertJsonStringEqualsJsonString($expected, $obj->json());

  }

}
