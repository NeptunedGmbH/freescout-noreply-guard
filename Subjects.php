<?php

namespace Modules\NoreplyGuard;

class Subjects
{
    const OPTION = 'noreplyguard.subjects';

    const DEFAULT_PATTERN = '/out[\\s-]*of[\\s-]*office/i';

    /** @var list<string>|null */
    private static $memory = null;

    /**
     * @return list<string>
     */
    public static function all(): array
    {
        if (self::$memory !== null) {
            return self::$memory;
        }

        $value = \Option::get(self::OPTION, null);
        if ($value === null || $value === false) {
            self::$memory = [self::DEFAULT_PATTERN];

            return self::$memory;
        }
        if (!is_array($value)) {
            self::$memory = [];

            return self::$memory;
        }

        $patterns = [];
        foreach ($value as $pattern) {
            $pattern = trim((string) $pattern);
            if ($pattern !== '' && self::compile($pattern) !== null) {
                $patterns[$pattern] = $pattern;
            }
        }
        self::$memory = array_values($patterns);

        return self::$memory;
    }

    public static function add(string $pattern): ?string
    {
        $pattern = trim($pattern);
        if ($pattern === '' || self::compile($pattern) === null) {
            return null;
        }

        $all = self::all();
        if (!in_array($pattern, $all, true)) {
            $all[] = $pattern;
            self::store($all);
        }

        return $pattern;
    }

    public static function remove(string $pattern): void
    {
        $pattern = trim($pattern);
        $all = array_values(array_filter(self::all(), function ($item) use ($pattern) {
            return $item !== $pattern;
        }));
        self::store($all);
    }

    public static function matches(?string $subject): bool
    {
        $subject = (string) $subject;
        if ($subject === '') {
            return false;
        }

        foreach (self::all() as $pattern) {
            $regex = self::compile($pattern);
            if ($regex === null) {
                continue;
            }
            try {
                if (@preg_match($regex, $subject) === 1) {
                    return true;
                }
            } catch (\Throwable $e) {
                continue;
            }
        }

        return false;
    }

    /**
     * A pattern with slashes is used as written. Anything else is a
     * case-insensitive expression, so "out of office" works without flags.
     */
    public static function compile(string $pattern): ?string
    {
        $pattern = trim($pattern);
        if ($pattern === '' || strlen($pattern) > 300) {
            return null;
        }

        if (preg_match('#\A/(.*)/([imsux]*)\z#s', $pattern)) {
            $regex = $pattern;
        } else {
            $regex = '~'.$pattern.'~iu';
        }

        try {
            $result = @preg_match($regex, '');
        } catch (\Throwable $e) {
            return null;
        }
        if ($result === false || preg_last_error() !== PREG_NO_ERROR) {
            return null;
        }

        return $regex;
    }

    /**
     * @param list<string> $patterns
     */
    private static function store(array $patterns): void
    {
        self::$memory = array_values($patterns);
        \Option::set(self::OPTION, self::$memory);
    }
}
