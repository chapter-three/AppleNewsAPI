<?php

/**
 * @file
 * Tests for ChapterThree\AppleNewsAPI\Document\Anchor.
 */

use ChapterThree\AppleNewsAPI\Document\Anchor;

/**
 * Tests for the Anchor class.
 */
class AnchorTest extends \PHPUnit\Framework\TestCase {

  /**
   * Setting properties and outputting json.
   */
  public function testSetters() {

    // Required properties.
    $expected = '{"targetAnchorPosition":"bottom"}';

    $obj = new Anchor('bottom');
    $this->assertJsonStringEqualsJsonString($expected, $obj->json());

    // Test validation.
    @$obj->setTargetAnchorPosition('asdf');
    $this->assertJsonStringEqualsJsonString($expected, $obj->json());
    @$obj->setRangeStart(5);
    $this->assertEquals(FALSE, @$obj->json());

    // Optional properties.
    $expected = '{"targetAnchorPosition":"bottom","originAnchorPosition":"top","targetComponentIdentifier":"02767FCB-3901-4340-B403-96CDEAF76EE8","rangeStart":5,"rangeLength":20}';

    $obj->setOriginAnchorPosition('top')
      ->setTargetComponentIdentifier('02767FCB-3901-4340-B403-96CDEAF76EE8')
      ->setRangeLength(20);
    $this->assertJsonStringEqualsJsonString($expected, $obj->json());

    // Anchor to a target id instead of a component identifier.
    $obj = new Anchor('bottom');
    $obj->setTarget('paragraph-3');
    $this->assertSame('paragraph-3', $obj->getTarget());
    $expected = '{"targetAnchorPosition":"bottom","target":"paragraph-3"}';
    $this->assertJsonStringEqualsJsonString($expected, $obj->json());

  }

}
