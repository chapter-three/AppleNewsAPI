<?php

/**
 * @file
 * Tests for ChapterThree\AppleNewsAPI\Document\LinkedArticle.
 */

/**
 * Tests for the LinkedArticle class.
 */
class LinkedArticleTest extends \PHPUnit\Framework\TestCase {

  /**
   * Setting properties and outputting json.
   */
  public function testSetters() {

    $obj = new \ChapterThree\AppleNewsAPI\Document\LinkedArticle('related', 'https://example.com/a');

    // Required properties.
    $expected = '{"relationship":"related","URL":"https://example.com/a"}';
    $this->assertJsonStringEqualsJsonString($expected, $obj->json());

    // Test validation.
    @$obj->setRelationship('invalid value');
    $this->assertSame('related', $obj->getRelationship());

  }

}
