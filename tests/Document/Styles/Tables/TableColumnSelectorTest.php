<?php

/**
 * @file
 * Tests for ChapterThree\AppleNewsAPI\Document\Styles\Tables\TableColumnSelector.
 */

/**
 * Tests for the TableColumnSelector class.
 */
class TableColumnSelectorTest extends \PHPUnit\Framework\TestCase {

  /**
   * Setting properties and outputting json.
   */
  public function testSetters() {

    $obj = new \ChapterThree\AppleNewsAPI\Document\Styles\Tables\TableColumnSelector();

    // Required properties.
    $expected = '{}';
    $this->assertJsonStringEqualsJsonString($expected, $obj->json());

    // Optional properties.
    $this->assertSame($obj, $obj->setColumnIndex(2));
    $this->assertSame($obj, $obj->setDescriptor('descriptor value'));
    $this->assertSame($obj, $obj->setEven(TRUE));
    $this->assertSame($obj, $obj->setOdd(TRUE));
    $expected = '{"columnIndex":2,"descriptor":"descriptor value","even":true,"odd":true}';
    $this->assertJsonStringEqualsJsonString($expected, $obj->json());

  }

}
