<?php

/**
 * @file
 * Tests for ChapterThree\AppleNewsAPI\Document\Styles\Tables\TableRowSelector.
 */

/**
 * Tests for the TableRowSelector class.
 */
class TableRowSelectorTest extends \PHPUnit\Framework\TestCase {

  /**
   * Setting properties and outputting json.
   */
  public function testSetters() {

    $obj = new \ChapterThree\AppleNewsAPI\Document\Styles\Tables\TableRowSelector();

    // Required properties.
    $expected = '{}';
    $this->assertJsonStringEqualsJsonString($expected, $obj->json());

    // Optional properties.
    $this->assertSame($obj, $obj->setDescriptor('descriptor value'));
    $this->assertSame($obj, $obj->setEven(TRUE));
    $this->assertSame($obj, $obj->setOdd(TRUE));
    $this->assertSame($obj, $obj->setRowIndex(2));
    $expected = '{"descriptor":"descriptor value","even":true,"odd":true,"rowIndex":2}';
    $this->assertJsonStringEqualsJsonString($expected, $obj->json());

  }

}
