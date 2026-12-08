<?php

/**
 * @file
 * Tests for ChapterThree\AppleNewsAPI\Document\Components\HTMLTable.
 */

/**
 * Tests for the HTMLTable class.
 */
class HTMLTableTest extends \PHPUnit\Framework\TestCase {

  /**
   * Setting properties and outputting json.
   */
  public function testSetters() {

    $obj = new \ChapterThree\AppleNewsAPI\Document\Components\HTMLTable('html value');

    // Required properties.
    $expected = '{"role":"htmltable","html":"html value"}';
    $this->assertJsonStringEqualsJsonString($expected, $obj->json());

  }

}
