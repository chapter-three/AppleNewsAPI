<?php

/**
 * @file
 * Tests for ChapterThree\AppleNewsAPI\Document\Layouts\Padding.
 */

/**
 * Tests for the Padding class.
 */
class PaddingTest extends \PHPUnit\Framework\TestCase {

  /**
   * Setting properties and outputting json.
   */
  public function testSetters() {

    $obj = new \ChapterThree\AppleNewsAPI\Document\Layouts\Padding();

    // Required properties.
    $expected = '{}';
    $this->assertJsonStringEqualsJsonString($expected, $obj->json());

    // Optional properties.
    $this->assertSame($obj, $obj->setBottom('10vw'));
    $this->assertSame($obj, $obj->setLeft('10vw'));
    $this->assertSame($obj, $obj->setRight('10vw'));
    $this->assertSame($obj, $obj->setTop('10vw'));
    $expected = '{"bottom":"10vw","left":"10vw","right":"10vw","top":"10vw"}';
    $this->assertJsonStringEqualsJsonString($expected, $obj->json());

  }

}
