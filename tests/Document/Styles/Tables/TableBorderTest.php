<?php

/**
 * @file
 * Tests for ChapterThree\AppleNewsAPI\Document\Styles\Tables\TableBorder.
 */

/**
 * Tests for the TableBorder class.
 */
class TableBorderTest extends \PHPUnit\Framework\TestCase {

  /**
   * Setting properties and outputting json.
   */
  public function testSetters() {

    $obj = new \ChapterThree\AppleNewsAPI\Document\Styles\Tables\TableBorder();

    // Required properties.
    $expected = '{}';
    $this->assertJsonStringEqualsJsonString($expected, $obj->json());

    // Optional properties.
    $this->assertSame($obj, $obj->setAll(new \ChapterThree\AppleNewsAPI\Document\Styles\Tables\TableStrokeStyle()));
    $this->assertSame($obj, $obj->setBottom(TRUE));
    $this->assertSame($obj, $obj->setLeft(TRUE));
    $this->assertSame($obj, $obj->setRight(TRUE));
    $this->assertSame($obj, $obj->setTop(TRUE));
    $expected = '{"all":{},"bottom":true,"left":true,"right":true,"top":true}';
    $this->assertJsonStringEqualsJsonString($expected, $obj->json());

  }

}
