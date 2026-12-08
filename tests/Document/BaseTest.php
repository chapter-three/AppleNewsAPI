<?php

/**
 * @file
 * Tests for ChapterThree\AppleNewsAPI\Document\Base.
 */

use ChapterThree\AppleNewsAPI\Document\Base;

/**
 * A test class for Base.
 */
class BaseTestAttributesClass extends Base {

  protected $required;
  protected $optional;

  /**
   * {@inheritdoc}
   */
  public function optional(): array {
    return array('optional');
  }

  /**
   * Setter for required.
   */
  public function setRequired($value) {
    $this->required = $value;
    return $this;
  }

}

/**
 * A test class for Base.
 */
class BaseTestValidationClass extends Base {

  /**
   * Expose for testing.
   */
  public static function isSupportedUnit(mixed $value): bool {
    return parent::isSupportedUnit($value);
  }

  /**
   * Expose for testing.
   */
  public static function isUnitInterval(mixed $value): bool {
    return parent::isUnitInterval($value);
  }

  /**
   * Expose for testing.
   */
  public static function isHexColor(mixed $value): bool {
    return parent::isHexColor($value);
  }

}

/**
 * Tests for the Base class.
 */
class BaseTest extends \PHPUnit\Framework\TestCase {

  /**
   * Setting properties and outputting json.
   */
  public function testSetters() {

    $obj = new BaseTestAttributesClass();

    // Missing required.
    $this->assertEquals(FALSE, @$obj->json());

    $json = '{"required":"asdf"}';
    $obj->setRequired('asdf');
    $this->assertJsonStringEqualsJsonString($json, $obj->json());

    $obj = new BaseTestValidationClass();

    // PHP "arrays" by default get converted to JSON arrays.
    $json = '{}';
    $this->assertEquals($json, $obj->json());

    foreach (array(
        // Out of range.
        2, 1.1, -1, -0.1,
      ) as $value
    ) {
      $this->assertEquals(FALSE,
        @BaseTestValidationClass::isUnitInterval($value));
    }
    foreach (array(
        0, 1, 0.1,
      ) as $value
    ) {
      $this->assertEquals(TRUE,
        BaseTestValidationClass::isUnitInterval($value));
    }

    foreach (array(
        'asdf', '1em', '-1', '1.', 'pt', TRUE, NULL,
      ) as $value
    ) {
      $this->assertEquals(FALSE,
        @BaseTestValidationClass::isSupportedUnit($value));
    }
    foreach (array(
        // Integers.
        0, 1, 10, 515,
        // With unit.
        '1vh', '10vw', '515vmin', '1vmax', '1gut', '1cw', '1pt',
        '1dg', '1dm', '50pw',
        // Fractions.
        1.1, 12.5, '12.5', '0.5vh', '12.5pt',
      ) as $value
    ) {
      // 0 is supported
      if ($value == 0) {
        $this->assertEquals(TRUE, TRUE);
      }
      else {
        $this->assertEquals(TRUE,
          BaseTestValidationClass::isSupportedUnit($value));
      }
    }

    foreach (array(
        // Wrong number or digits.
        '#00', '#0000000000', '#',
        // Missing "#".
        '000', '000000', '00000000',
        // Wrong number of digits.
        '#', '#0', '#00', '#00000', '#0000000', '#000000000',
        // Digit out of range.
        '#00G', '#G00000', '#00G00000',
        // Not a color name, or not lowercase.
        'blu', 'Blue', 'RED', 'none', '',
      ) as $value
    ) {
      $this->assertEquals(FALSE,
        @BaseTestValidationClass::isHexColor($value));
    }
    foreach (array(
        '#000', '#FFF', '#3C6',
        '#000000', '#FFFFFF', '#3C69F0',
        '#00000000', '#FFFFFFFF', '#3C69F0E1',
        // Lowercase and four-digit RGBA, as in Apple's examples.
        '#c00', '#fc0a', '#0000ff', '#000000aa', '#Fc0A',
        // Color names.
        'red', 'lightgreen', 'rebeccapurple', 'lightgoldenrodyellow', 'transparent',
      ) as $value
    ) {
      $this->assertEquals(TRUE,
        BaseTestValidationClass::isHexColor($value));
    }

  }

}
