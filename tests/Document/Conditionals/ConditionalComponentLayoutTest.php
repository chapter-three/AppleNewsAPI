<?php

/**
 * @file
 * Tests for ChapterThree\AppleNewsAPI\Document\Conditionals\ConditionalComponentLayout.
 */

/**
 * Tests for the ConditionalComponentLayout class.
 */
class ConditionalComponentLayoutTest extends \PHPUnit\Framework\TestCase {

  /**
   * Setting properties and outputting json.
   */
  public function testSetters() {

    $obj = new \ChapterThree\AppleNewsAPI\Document\Conditionals\ConditionalComponentLayout((new \ChapterThree\AppleNewsAPI\Document\Conditionals\Condition())->setPlatform('ios'));

    // Required properties.
    $expected = '{"conditions":[{"platform":"ios"}]}';
    $this->assertJsonStringEqualsJsonString($expected, $obj->json());

    // Optional properties.
    $this->assertSame($obj, $obj->setColumnSpan(2));
    $this->assertSame($obj, $obj->setColumnStart(2));
    $this->assertSame($obj, $obj->setHorizontalContentAlignment('left'));
    $this->assertSame($obj, $obj->setIgnoreDocumentGutter('both'));
    $this->assertSame($obj, $obj->setIgnoreDocumentMargin('both'));
    $this->assertSame($obj, $obj->setMargin(new \ChapterThree\AppleNewsAPI\Document\Margin(10, 20)));
    $this->assertSame($obj, $obj->setMaximumContentWidth('10vw'));
    $this->assertSame($obj, $obj->setMaximumWidth('10vw'));
    $this->assertSame($obj, $obj->setMinimumHeight('10vw'));
    $this->assertSame($obj, $obj->setMinimumWidth('10vw'));
    $this->assertSame($obj, $obj->setPadding(new \ChapterThree\AppleNewsAPI\Document\Layouts\Padding()));
    $this->assertSame($obj, $obj->setIgnoreViewportPadding('both'));
    $expected = '{"conditions":[{"platform":"ios"}],"columnSpan":2,"columnStart":2,"horizontalContentAlignment":"left","ignoreDocumentGutter":"both","ignoreDocumentMargin":"both","margin":{"top":10,"bottom":20},"maximumContentWidth":"10vw","maximumWidth":"10vw","minimumHeight":"10vw","minimumWidth":"10vw","padding":{},"ignoreViewportPadding":"both"}';
    $this->assertJsonStringEqualsJsonString($expected, $obj->json());

    // Test validation.
    @$obj->setHorizontalContentAlignment('invalid value');
    $this->assertSame('left', $obj->getHorizontalContentAlignment());

  }

}
