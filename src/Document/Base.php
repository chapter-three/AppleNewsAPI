<?php

declare(strict_types=1);

/**
 * @file
 * Base class for AppleNewsAPI\Document classes.
 */

namespace ChapterThree\AppleNewsAPI\Document;

/**
 * Base class for AppleNewsAPI\Document classes.
 */
abstract class Base implements \JsonSerializable {

  /**
   * Color names Apple News Format accepts: the CSS named colors, and
   * "transparent".
   *
   * @see https://developer.apple.com/documentation/applenewsformat/color
   */
  const COLOR_NAMES = [
    'aliceblue', 'antiquewhite', 'aqua', 'aquamarine', 'azure', 'beige',
    'bisque', 'black', 'blanchedalmond', 'blue', 'blueviolet', 'brown',
    'burlywood', 'cadetblue', 'chartreuse', 'chocolate', 'coral',
    'cornflowerblue', 'cornsilk', 'crimson', 'cyan', 'darkblue', 'darkcyan',
    'darkgoldenrod', 'darkgray', 'darkgreen', 'darkgrey', 'darkkhaki',
    'darkmagenta', 'darkolivegreen', 'darkorange', 'darkorchid', 'darkred',
    'darksalmon', 'darkseagreen', 'darkslateblue', 'darkslategray',
    'darkslategrey', 'darkturquoise', 'darkviolet', 'deeppink', 'deepskyblue',
    'dimgray', 'dimgrey', 'dodgerblue', 'firebrick', 'floralwhite',
    'forestgreen', 'fuchsia', 'gainsboro', 'ghostwhite', 'gold', 'goldenrod',
    'gray', 'green', 'greenyellow', 'grey', 'honeydew', 'hotpink', 'indianred',
    'indigo', 'ivory', 'khaki', 'lavender', 'lavenderblush', 'lawngreen',
    'lemonchiffon', 'lightblue', 'lightcoral', 'lightcyan',
    'lightgoldenrodyellow', 'lightgray', 'lightgreen', 'lightgrey',
    'lightpink', 'lightsalmon', 'lightseagreen', 'lightskyblue',
    'lightslategray', 'lightslategrey', 'lightsteelblue', 'lightyellow',
    'lime', 'limegreen', 'linen', 'magenta', 'maroon', 'mediumaquamarine',
    'mediumblue', 'mediumorchid', 'mediumpurple', 'mediumseagreen',
    'mediumslateblue', 'mediumspringgreen', 'mediumturquoise',
    'mediumvioletred', 'midnightblue', 'mintcream', 'mistyrose', 'moccasin',
    'navajowhite', 'navy', 'oldlace', 'olive', 'olivedrab', 'orange',
    'orangered', 'orchid', 'palegoldenrod', 'palegreen', 'paleturquoise',
    'palevioletred', 'papayawhip', 'peachpuff', 'peru', 'pink', 'plum',
    'powderblue', 'purple', 'rebeccapurple', 'red', 'rosybrown', 'royalblue',
    'saddlebrown', 'salmon', 'sandybrown', 'seagreen', 'seashell', 'sienna',
    'silver', 'skyblue', 'slateblue', 'slategray', 'slategrey', 'snow',
    'springgreen', 'steelblue', 'tan', 'teal', 'thistle', 'tomato',
    'turquoise', 'violet', 'wheat', 'white', 'whitesmoke', 'yellow',
    'yellowgreen', 'transparent',
  ];


  /**
   * Implements JsonSerializable::jsonSerialize().
   */
  public function jsonSerialize(): mixed {
    // Define empty attribute values.
    // @see http://php.net/manual/en/language.types.boolean.php#language.types.boolean.casting
    $present = function($value) {
      if ($value === NULL) {
        return FALSE;
      }
      if (is_string($value)) {
        return $value !== '';
      }
      if (is_array($value)) {
        return (bool) $value;
      }
      return TRUE;
    };

    // Protected attributes are not outputted via parent::__toString().
    $out = get_object_vars($this);

    // Required attributes.
    $names = array_diff(array_keys($out), $this->optional());
    foreach ($names as $name) {
      if (!isset($out[$name]) || !$present($out[$name])) {
        $this->triggerError("Missing required attribute {$name}.");
        return NULL;
      }
    }

    // Unset optional attributes.
    $names = array_intersect(array_unique($this->optional()), array_keys($out));
    foreach ($names as $name) {
      if (!$present($out[$name])) {
        unset($out[$name]);
      }
    }

    // Return empty object, not array.
    if (empty($out)) {
      return new \stdClass();
    }

    return $out;
  }

  /**
   * Implements __toString().
   */
  public function __toString() {
    $json = json_encode($this, JSON_UNESCAPED_SLASHES);
    return $json === FALSE ? 'null' : $json;
  }

  /**
   * Generates json representation.
   *
   * @return bool|string
   *   JSON string, or FALSE on error.
   */
  public function json() {
    $out = (string) $this;
    return $out == 'null' ? FALSE : $out;
  }

  /**
   * Define optional properties.
   *
   * @return string[]
   *   Names of optional properties.
   */
  protected function optional(): array {
    return array();
  }

  /**
   * Converts an object given where a string is accepted.
   *
   * Setters that take either a specific class or a string also accept
   * \Stringable in their signature, so that PHP does not silently convert a
   * library object of the wrong class into its JSON string.
   *
   * @param object $value
   *   The object that was passed.
   * @param string $method
   *   The calling method, for the error message.
   *
   * @return string
   *   The string value of a non-library \Stringable object.
   *
   * @throws \TypeError
   *   If the object belongs to this library or cannot be converted.
   */
  protected static function stringFromObject(object $value, string $method): string {
    if ($value instanceof self || !$value instanceof \Stringable) {
      throw new \TypeError($method . '(): Argument of class ' . get_class($value) . ' is not accepted.');
    }
    return (string) $value;
  }

  /**
   * Helper function to determine if a value is a number, optionally suffixed
   * by a supported unit.
   *
   * @see https://developer.apple.com/documentation/applenewsformat/supportedunits
   *
   * @param mixed $value
   *   Value.
   *
   * @return bool
   *   Result.
   */
  protected static function isSupportedUnit(mixed $value): bool {
    $units = array(
      'vh',
      'vw',
      'vmin',
      'vmax',
      'dg',
      'dm',
      'cw',
      'pw',
      'pt',
      // Older name for the document gutter unit.
      'gut',
    );
    $re = '/^(0|[1-9][0-9]*)(\.[0-9]+)?(' . implode('|', $units) . ')?$/';
    return (is_int($value) || is_float($value) || is_string($value)) &&
      preg_match($re, (string) $value) === 1;
  }

  /**
   * Helper function to determine if a value is a unit interval.
   *
   * A unit interval is the closed interval [0,1], that is, the set of all real
   * numbers that are greater than or equal to 0 and less than or equal to 1.
   *
   * @param mixed $value
   *   Value.
   *
   * @return bool
   *   Result.
   */
  protected static function isUnitInterval(mixed $value): bool {
    if (!is_int($value) && !is_float($value)) {
      return FALSE;
    }
    return 0 <= $value && $value <= 1;
  }

  /**
   * Font weight names Apple News Format accepts.
   *
   * @see https://developer.apple.com/documentation/applenewsformat/textstyle
   */
  const FONT_WEIGHT_NAMES = [
    'thin', 'extra-light', 'extralight', 'ultra-light', 'light', 'regular',
    'normal', 'book', 'roman', 'medium', 'semi-bold', 'semibold', 'demi-bold',
    'demibold', 'bold', 'extra-bold', 'extrabold', 'ultra-bold', 'ultrabold',
    'black', 'heavy', 'lighter', 'bolder',
  ];

  /**
   * Normalizes a font weight.
   *
   * Numeric weights must be sent as numbers, so a numeric string such as
   * "500" is converted to the integer 500.
   *
   * @param int|string $value
   *   A weight from 100 to 900 in steps of 100, or a weight name.
   *
   * @return int|string|null
   *   The weight to store, or NULL if it is not valid.
   */
  protected static function normalizeFontWeight(int|string $value): int|string|null {
    if (is_string($value) && preg_match('/^[1-9]00$/', $value)) {
      $value = (int) $value;
    }
    if (is_int($value)) {
      return $value >= 100 && $value <= 900 && $value % 100 === 0 ? $value : NULL;
    }
    return in_array($value, self::FONT_WEIGHT_NAMES, TRUE) ? $value : NULL;
  }

  /**
   * Helper to validate a color.
   *
   * Accepts the formats Apple News Format documents: "#" followed by 3, 4, 6
   * or 8 hexadecimal digits (RGB or RGBA, in either case), or a CSS color
   * name such as "red" or "rebeccapurple".
   *
   * @see https://developer.apple.com/documentation/applenewsformat/color
   *
   * @param mixed $value
   *   Value.
   *
   * @return bool
   *   Result.
   */
  protected static function isHexColor(mixed $value): bool {
    if (!is_string($value)) {
      return FALSE;
    }
    return preg_match('/^#([0-9a-f]{3}|[0-9a-f]{4}|[0-9a-f]{6}|[0-9a-f]{8})$/i', $value) === 1 ||
      in_array($value, self::COLOR_NAMES, TRUE);
  }

  /**
   * Error handler.
   *
   * @param string $message
   *   Message.
   * @param int $message_type
   *   Matching E_USER_ERROR|E_USER_WARNING|E_USER_NOTICE|E_USER_DEPRECATED.
   */
  public function triggerError($message, $message_type = E_USER_NOTICE): void {
    $trace = debug_backtrace(DEBUG_BACKTRACE_IGNORE_ARGS, 1);
    $file = $trace[0]['file'] ?? 'unknown file';
    $line = $trace[0]['line'] ?? 0;
    trigger_error($message . ' in ' . $file . ' on line ' . $line, $message_type);
  }

}
