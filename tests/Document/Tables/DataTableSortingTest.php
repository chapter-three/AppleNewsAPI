<?php

/**
 * @file
 * Tests for ChapterThree\AppleNewsAPI\Document\Tables\DataTableSorting.
 */

/**
 * Tests for the DataTableSorting class.
 */
class DataTableSortingTest extends \PHPUnit\Framework\TestCase {

  /**
   * Setting properties and outputting json.
   */
  public function testSetters() {

    $obj = new \ChapterThree\AppleNewsAPI\Document\Tables\DataTableSorting('descriptor value', 'ascending');

    // Required properties.
    $expected = '{"descriptor":"descriptor value","direction":"ascending"}';
    $this->assertJsonStringEqualsJsonString($expected, $obj->json());

    // Test validation.
    @$obj->setDirection('invalid value');
    $this->assertSame('ascending', $obj->getDirection());

  }

}
