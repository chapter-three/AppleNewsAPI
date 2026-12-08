<?php

/**
 * @file
 * Tests for ChapterThree\AppleNewsAPI\Document\ComponentLayout.
 */

use ChapterThree\AppleNewsAPI\Document\Layouts\ComponentLayout;
use ChapterThree\AppleNewsAPI\Document\ContentInset;
use ChapterThree\AppleNewsAPI\Document\Margin;

/**
 * Tests for the ComponentLayout class.
 */
class ComponentLayoutTest extends \PHPUnit\Framework\TestCase {

  /**
   * Setting properties and outputting json.
   */
  public function testSetters() {

    $obj = new ComponentLayout();

    $expected = '{}';
    $this->assertEquals($expected, $obj->json());

    // Test validation.
    try {
      $obj->setMargin(new \stdClass());
      $this->fail('Expected a TypeError.');
    }
    catch (\TypeError $e) {
    }
    $this->assertEquals($expected, $obj->json());
    try {
      $obj->setContentInset(new \stdClass());
      $this->fail('Expected a TypeError.');
    }
    catch (\TypeError $e) {
    }
    $this->assertEquals($expected, $obj->json());
    @$obj->setIgnoreDocumentMargin('asdf');
    $this->assertEquals($expected, $obj->json());
    @$obj->setIgnoreDocumentGutter('asdf');
    $this->assertEquals($expected, $obj->json());
    @$obj->setMinimumHeight('1asdf');
    $this->assertEquals($expected, $obj->json());

  }

}
