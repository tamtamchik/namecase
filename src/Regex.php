<?php namespace Tamtamchik\NameCase;

/**
 * Class Regex.
 *
 * Unicode-aware regular expressions on top of PCRE.
 *
 * @internal
 */
class Regex
{
    // PCRE's own `\w` and `\b` leave out combining marks in PHP versions bundling PCRE2 before 10.43,
    // which would split a decomposed "zoë" in two words.
    private const WORD = '[\p{L}\p{M}\p{N}\p{Pc}]';
    private const BOUNDARY = '(?:(?<=' . self::WORD . ')(?!' . self::WORD . ')|(?<!' . self::WORD . ')(?=' . self::WORD . '))';

    /**
     * Check if the pattern matches anywhere in the subject.
     *
     * @param string $pattern
     * @param string $subject
     *
     * @return bool
     */
    public static function matches(string $pattern, string $subject): bool
    {
        return preg_match(self::compile($pattern), $subject) === 1;
    }

    /**
     * Replace all matches of the pattern.
     *
     * @param string $pattern
     * @param string $replacement
     * @param string $subject
     * @param string $modifiers
     *
     * @return string An empty string if the subject is not valid UTF-8.
     */
    public static function replace(string $pattern, string $replacement, string $subject, string $modifiers = ''): string
    {
        return (string) preg_replace(self::compile($pattern, $modifiers), $replacement, $subject);
    }

    /**
     * Replace all matches of the pattern using a callback.
     *
     * @param string $pattern
     * @param callable $callback
     * @param string $subject
     *
     * @return string An empty string if the subject is not valid UTF-8.
     */
    public static function replaceCallback(string $pattern, callable $callback, string $subject): string
    {
        return (string) preg_replace_callback(self::compile($pattern), $callback, $subject);
    }

    /**
     * Build a PCRE pattern.
     *
     * @param string $pattern
     * @param string $modifiers
     *
     * @return string
     */
    private static function compile(string $pattern, string $modifiers = ''): string
    {
        return '/' . strtr($pattern, ['\b' => self::BOUNDARY, '\w' => self::WORD]) . '/u' . $modifiers;
    }
}
