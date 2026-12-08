<?php

/**
 * @file
 * Tests for ChapterThree\AppleNewsAPI\Document\Conditionals\ConditionalSection.
 */

/**
 * Tests for the ConditionalSection class.
 */
class ConditionalSectionTest extends \PHPUnit\Framework\TestCase {

  /**
   * Setting properties and outputting json.
   */
  public function testSetters() {

    $obj = new \ChapterThree\AppleNewsAPI\Document\Conditionals\ConditionalSection((new \ChapterThree\AppleNewsAPI\Document\Conditionals\Condition())->setPlatform('ios'));

    // Required properties.
    $expected = '{"conditions":[{"platform":"ios"}]}';
    $this->assertJsonStringEqualsJsonString($expected, $obj->json());

    // Optional properties.
    $this->assertSame($obj, $obj->setAllowAutoplacedAds(TRUE));
    $this->assertSame($obj, $obj->setAnchor(new \ChapterThree\AppleNewsAPI\Document\Anchor('bottom')));
    $this->assertSame($obj, $obj->setAnimation(new \ChapterThree\AppleNewsAPI\Document\Animations\ComponentAnimations\AppearAnimation()));
    $this->assertSame($obj, $obj->setBehavior(new \ChapterThree\AppleNewsAPI\Document\Behaviors\Parallax()));
    $this->assertSame($obj, $obj->setContentDisplay(new \ChapterThree\AppleNewsAPI\Document\Layouts\CollectionDisplay()));
    $this->assertSame($obj, $obj->setHidden(TRUE));
    $this->assertSame($obj, $obj->setLayout(new \ChapterThree\AppleNewsAPI\Document\Layouts\ComponentLayout()));
    $this->assertSame($obj, $obj->setScene(new \ChapterThree\AppleNewsAPI\Document\Animations\Scenes\FadingStickyHeader()));
    $this->assertSame($obj, $obj->setStyle(new \ChapterThree\AppleNewsAPI\Document\Styles\ComponentStyle()));
    $expected = '{"conditions":[{"platform":"ios"}],"allowAutoplacedAds":true,"anchor":{"targetAnchorPosition":"bottom"},"animation":{"type":"appear"},"behavior":{"type":"parallax"},"contentDisplay":{"type":"collection"},"hidden":true,"layout":{},"scene":{"type":"fading_sticky_header"},"style":{}}';
    $this->assertJsonStringEqualsJsonString($expected, $obj->json());

  }

}
