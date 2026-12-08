<?php

/**
 * @file
 * Tests for ChapterThree\AppleNewsAPI\Document\Styles\Tables\TableStyle.
 */

/**
 * Tests for the TableStyle class.
 */
class TableStyleTest extends \PHPUnit\Framework\TestCase {

  /**
   * Setting properties and outputting json.
   */
  public function testSetters() {

    $obj = new \ChapterThree\AppleNewsAPI\Document\Styles\Tables\TableStyle();

    // Required properties.
    $expected = '{}';
    $this->assertJsonStringEqualsJsonString($expected, $obj->json());

    // Optional properties.
    $this->assertSame($obj, $obj->setCells(new \ChapterThree\AppleNewsAPI\Document\Styles\Tables\TableCellStyle()));
    $this->assertSame($obj, $obj->setColumns(new \ChapterThree\AppleNewsAPI\Document\Styles\Tables\TableColumnStyle()));
    $this->assertSame($obj, $obj->setHeaderCells(new \ChapterThree\AppleNewsAPI\Document\Styles\Tables\TableCellStyle()));
    $this->assertSame($obj, $obj->setHeaderColumns(new \ChapterThree\AppleNewsAPI\Document\Styles\Tables\TableColumnStyle()));
    $this->assertSame($obj, $obj->setHeaderRows(new \ChapterThree\AppleNewsAPI\Document\Styles\Tables\TableRowStyle()));
    $this->assertSame($obj, $obj->setRows(new \ChapterThree\AppleNewsAPI\Document\Styles\Tables\TableRowStyle()));
    $expected = '{"cells":{},"columns":{},"headerCells":{},"headerColumns":{},"headerRows":{},"rows":{}}';
    $this->assertJsonStringEqualsJsonString($expected, $obj->json());

  }

}
