<?php

/**
 * @file
 * Tests for ChapterThree\AppleNewsAPI\Document\Conditionals\Condition.
 */

/**
 * Tests for the Condition class.
 */
class ConditionTest extends \PHPUnit\Framework\TestCase {

  /**
   * Setting properties and outputting json.
   */
  public function testSetters() {

    $obj = new \ChapterThree\AppleNewsAPI\Document\Conditionals\Condition();
    $this->assertEquals('{}', $obj->json());

    // Optional properties.
    $this->assertSame($obj, $obj->setApp('any'));
    $this->assertSame($obj, $obj->setFollowing('following value'));
    $this->assertSame($obj, $obj->setHorizontalSizeClass('any'));
    $this->assertSame($obj, $obj->setMaxColumns(2));
    $this->assertSame($obj, $obj->setMaxContentSizeCategory('XS'));
    $this->assertSame($obj, $obj->setMaxSpecVersion('maxSpecVersion value'));
    $this->assertSame($obj, $obj->setMaxViewportAspectRatio(1.5));
    $this->assertSame($obj, $obj->setMaxViewportWidth(2));
    $this->assertSame($obj, $obj->setMinColumns(2));
    $this->assertSame($obj, $obj->setMinContentSizeCategory('XS'));
    $this->assertSame($obj, $obj->setMinSpecVersion('minSpecVersion value'));
    $this->assertSame($obj, $obj->setMinViewportAspectRatio(1.5));
    $this->assertSame($obj, $obj->setMinViewportWidth(2));
    $this->assertSame($obj, $obj->setPlatform('any'));
    $this->assertSame($obj, $obj->setPreferredColorScheme('any'));
    $this->assertSame($obj, $obj->setSubscriptionStatus('bundle'));
    $this->assertSame($obj, $obj->setVerticalSizeClass('any'));
    $this->assertSame($obj, $obj->setTerritory('US'));
    $this->assertSame($obj, $obj->setViewLocation('any'));
    $expected = '{"app":"any","following":"following value","horizontalSizeClass":"any","maxColumns":2,"maxContentSizeCategory":"XS","maxSpecVersion":"maxSpecVersion value","maxViewportAspectRatio":1.5,"maxViewportWidth":2,"minColumns":2,"minContentSizeCategory":"XS","minSpecVersion":"minSpecVersion value","minViewportAspectRatio":1.5,"minViewportWidth":2,"platform":"any","preferredColorScheme":"any","subscriptionStatus":"bundle","verticalSizeClass":"any","territory":"US","viewLocation":"any"}';
    $this->assertJsonStringEqualsJsonString($expected, $obj->json());

    // Test validation.
    @$obj->setApp('invalid value');
    $this->assertSame('any', $obj->getApp());

  }

}
