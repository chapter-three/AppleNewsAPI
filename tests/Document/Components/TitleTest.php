<?php

/**
 * @file
 * Tests for ChapterThree\AppleNewsAPI\Document\Components\Title.
 */

use ChapterThree\AppleNewsAPI\Document\Components\Title;

/**
 * Tests for the Title class.
 */
class TitleTest extends \PHPUnit\Framework\TestCase {

  /**
   * Setting properties and outputting json.
   */
  public function testSetters() {

    $obj = new Title('some title text.');

    $expected = '{"role":"title","text":"some title text."}';
    $this->assertJsonStringEqualsJsonString($expected, $obj->json());

    // Optional properties.
    $obj->setIdentifier('title-1')->setFormat('html');
    $expected = '{"role":"title","text":"some title text.","identifier":"title-1","format":"html"}';
    $this->assertJsonStringEqualsJsonString($expected, $obj->json());

    // Text is required.
    $obj = new Title('');
    $this->assertFalse(@$obj->json());

  }

}
