<?php

/**
 * @file
 * Tests for ChapterThree\AppleNewsAPI\Document\Components\Pullquote.
 */

use ChapterThree\AppleNewsAPI\Document\Components\Pullquote;

/**
 * Tests for the Pullquote class.
 */
class PullquoteTest extends \PHPUnit\Framework\TestCase {

  /**
   * Setting properties and outputting json.
   */
  public function testSetters() {

    $obj = new Pullquote('some pullquote text.');

    $expected = '{"role":"pullquote","text":"some pullquote text."}';
    $this->assertJsonStringEqualsJsonString($expected, $obj->json());

    // Optional properties.
    $obj->setIdentifier('pullquote-1')->setFormat('html');
    $expected = '{"role":"pullquote","text":"some pullquote text.","identifier":"pullquote-1","format":"html"}';
    $this->assertJsonStringEqualsJsonString($expected, $obj->json());

    // Text is required.
    $obj = new Pullquote('');
    $this->assertFalse(@$obj->json());

  }

}
