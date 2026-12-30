<?php

namespace App\Support;

class SearchExcerptGenerator
{
    public const DEFAULT_MAX_LENGTH = 160;

    /**
     * Generate a contextual plain-text excerpt for a search query.
     *
     * Priority:
     * 1. Contextual snippet from the article excerpt if it contains the keyword.
     * 2. Contextual snippet from the sanitized article content if it contains the keyword.
     * 3. Existing sanitized article excerpt.
     * 4. Sanitized preview from the beginning of the article content.
     */
    public static function generate(
        ?string $excerpt,
        ?string $content,
        ?string $search,
        int $maxLength = self::DEFAULT_MAX_LENGTH
    ): ?string {
        $keyword = self::normalizeWhitespace((string) $search);

        if ($keyword === '') {
            return $excerpt;
        }

        $cleanExcerpt = self::sanitizeToPlainText($excerpt);
        $cleanContent = self::sanitizeToPlainText($content);

        if ($cleanExcerpt !== '' && mb_stripos($cleanExcerpt, $keyword) !== false) {
            return self::extractSnippet($cleanExcerpt, $keyword, $maxLength);
        }

        if ($cleanContent !== '' && mb_stripos($cleanContent, $keyword) !== false) {
            return self::extractSnippet($cleanContent, $keyword, $maxLength);
        }

        if ($cleanExcerpt !== '') {
            return self::truncate($cleanExcerpt, $maxLength);
        }

        if ($cleanContent !== '') {
            return self::truncate($cleanContent, $maxLength);
        }

        return null;
    }

    /**
     * Strip HTML tags safely, decode entities, and normalize excessive whitespace.
     */
    public static function sanitizeToPlainText(?string $html): string
    {
        if ($html === null || $html === '') {
            return '';
        }

        // Insert spaces around block-level tags and line breaks so adjacent words do not merge.
        $spaced = preg_replace('/<\/?(?:p|div|br|li|ul|ol|h[1-6]|blockquote|pre|tr|td|th)\b[^>]*>/i', ' ', $html);
        $stripped = strip_tags($spaced ?? $html);
        $decoded = html_entity_decode($stripped, ENT_QUOTES | ENT_HTML5, 'UTF-8');

        return self::normalizeWhitespace($decoded);
    }

    /**
     * Collapse consecutive whitespace characters into single spaces and trim edges.
     */
    private static function normalizeWhitespace(string $text): string
    {
        $normalized = preg_replace('/\s+/u', ' ', $text);

        return trim($normalized ?? $text);
    }

    /**
     * Extract a contextual snippet centered around the first keyword match.
     */
    private static function extractSnippet(string $text, string $keyword, int $maxLength): string
    {
        $textLength = mb_strlen($text);

        if ($textLength <= $maxLength) {
            return $text;
        }

        $matchPos = mb_stripos($text, $keyword);

        if ($matchPos === false) {
            return self::truncate($text, $maxLength);
        }

        $keywordLength = mb_strlen($keyword);

        if ($keywordLength >= $maxLength) {
            $slice = mb_substr($text, $matchPos, $maxLength);
            $prefix = $matchPos > 0 ? '...' : '';
            $suffix = ($matchPos + $maxLength) < $textLength ? '...' : '';

            return $prefix.$slice.$suffix;
        }

        $contextBefore = intdiv($maxLength - $keywordLength, 2);
        $start = max(0, $matchPos - $contextBefore);

        if (($start + $maxLength) > $textLength) {
            $start = max(0, $textLength - $maxLength);
        }

        // Snap start forward to a word boundary when slicing mid-text, without passing the keyword.
        if ($start > 0 && self::isMidWord($text, $start)) {
            $nextSpace = mb_strpos($text, ' ', $start);

            if ($nextSpace !== false && $nextSpace < $matchPos) {
                $start = $nextSpace + 1;
            }
        }

        $snippet = mb_substr($text, $start, $maxLength);
        $end = $start + mb_strlen($snippet);

        // Snap end backward to a word boundary when more text follows, without cutting the keyword.
        if ($end < $textLength && self::isMidWord($text, $end)) {
            $lastSpace = mb_strrpos($snippet, ' ');
            $relativeKeywordEnd = ($matchPos - $start) + $keywordLength;

            if ($lastSpace !== false && $lastSpace >= $relativeKeywordEnd) {
                $snippet = mb_substr($snippet, 0, $lastSpace);
                $end = $start + mb_strlen($snippet);
            }
        }

        $snippet = trim($snippet);
        $prefix = $start > 0 ? '...' : '';
        $suffix = $end < $textLength ? '...' : '';

        return $prefix.$snippet.$suffix;
    }

    /**
     * Truncate plain text to maxLength at a word boundary when possible.
     */
    private static function truncate(string $text, int $maxLength): string
    {
        if (mb_strlen($text) <= $maxLength) {
            return $text;
        }

        $slice = mb_substr($text, 0, $maxLength);

        if (self::isMidWord($text, $maxLength)) {
            $lastSpace = mb_strrpos($slice, ' ');

            if ($lastSpace !== false && $lastSpace > 0) {
                $slice = mb_substr($slice, 0, $lastSpace);
            }
        }

        return rtrim($slice).'...';
    }

    /**
     * Check whether a character index splits a word between two non-whitespace characters.
     */
    private static function isMidWord(string $text, int $index): bool
    {
        if ($index <= 0 || $index >= mb_strlen($text)) {
            return false;
        }

        $before = mb_substr($text, $index - 1, 1);
        $at = mb_substr($text, $index, 1);

        return trim($before) !== '' && trim($at) !== '';
    }
}
