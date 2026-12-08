<?php

/**
 * @file
 * Tests for ChapterThree\AppleNewsAPI\Document\Issue.
 */

/**
 * Tests for the Issue class.
 */
class IssueTest extends \PHPUnit\Framework\TestCase {

  /**
   * Setting properties and outputting json.
   */
  public function testSetters() {

    $obj = new \ChapterThree\AppleNewsAPI\Document\Issue('identifier value');

    // Required properties.
    $expected = '{"identifier":"identifier value"}';
    $this->assertJsonStringEqualsJsonString($expected, $obj->json());

    // Optional properties.
    $this->assertSame($obj, $obj->setOrder(1.5));
    $this->assertSame($obj, $obj->setTocByline('tocByline value'));
    $expected = '{"identifier":"identifier value","order":1.5,"tocByline":"tocByline value"}';
    $this->assertJsonStringEqualsJsonString($expected, $obj->json());

  }

}
