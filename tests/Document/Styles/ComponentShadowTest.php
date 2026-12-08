<?php

/**
 * @file
 * Tests for ChapterThree\AppleNewsAPI\Document\Styles\ComponentShadow.
 */

/**
 * Tests for the ComponentShadow class.
 */
class ComponentShadowTest extends \PHPUnit\Framework\TestCase {

  /**
   * Setting properties and outputting json.
   */
  public function testSetters() {

    $obj = new \ChapterThree\AppleNewsAPI\Document\Styles\ComponentShadow('#FF0000', '10vw');

    // Required properties.
    $expected = '{"color":"#FF0000","radius":"10vw"}';
    $this->assertJsonStringEqualsJsonString($expected, $obj->json());

    // Optional properties.
    $this->assertSame($obj, $obj->setOffset(new \ChapterThree\AppleNewsAPI\Document\Styles\ComponentShadowOffset()));
    $this->assertSame($obj, $obj->setOpacity(1.5));
    $expected = '{"color":"#FF0000","radius":"10vw","offset":{},"opacity":1.5}';
    $this->assertJsonStringEqualsJsonString($expected, $obj->json());

  }

}
