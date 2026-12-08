<?php

/**
 * @file
 * Tests for ChapterThree\AppleNewsAPI\Document\Components\Quote.
 */

use ChapterThree\AppleNewsAPI\Document\Components\Quote;

/**
 * Tests for the Quote class.
 */
class QuoteTest extends \PHPUnit\Framework\TestCase {

  /**
   * Setting properties and outputting json.
   */
  public function testSetters() {

    $obj = new Quote('some quote text.');

    $expected = '{"role":"quote","text":"some quote text."}';
    $this->assertJsonStringEqualsJsonString($expected, $obj->json());

    // Optional properties.
    $obj->setIdentifier('quote-1')->setFormat('html');
    $expected = '{"role":"quote","text":"some quote text.","identifier":"quote-1","format":"html"}';
    $this->assertJsonStringEqualsJsonString($expected, $obj->json());

    // Text is required.
    $obj = new Quote('');
    $this->assertFalse(@$obj->json());

  }

}
