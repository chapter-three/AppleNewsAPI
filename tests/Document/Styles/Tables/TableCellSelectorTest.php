<?php

/**
 * @file
 * Tests for ChapterThree\AppleNewsAPI\Document\Styles\Tables\TableCellSelector.
 */

/**
 * Tests for the TableCellSelector class.
 */
class TableCellSelectorTest extends \PHPUnit\Framework\TestCase {

  /**
   * Setting properties and outputting json.
   */
  public function testSetters() {

    $obj = new \ChapterThree\AppleNewsAPI\Document\Styles\Tables\TableCellSelector();

    // Required properties.
    $expected = '{}';
    $this->assertJsonStringEqualsJsonString($expected, $obj->json());

    // Optional properties.
    $this->assertSame($obj, $obj->setColumnIndex(2));
    $this->assertSame($obj, $obj->setDescriptor('descriptor value'));
    $this->assertSame($obj, $obj->setEvenColumns(TRUE));
    $this->assertSame($obj, $obj->setEvenRows(TRUE));
    $this->assertSame($obj, $obj->setOddColumns(TRUE));
    $this->assertSame($obj, $obj->setOddRows(TRUE));
    $this->assertSame($obj, $obj->setRowIndex(2));
    $expected = '{"columnIndex":2,"descriptor":"descriptor value","evenColumns":true,"evenRows":true,"oddColumns":true,"oddRows":true,"rowIndex":2}';
    $this->assertJsonStringEqualsJsonString($expected, $obj->json());

  }

}
