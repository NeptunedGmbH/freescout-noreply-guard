<?php

namespace Modules\NoreplyGuard;

class Blocked
{
    const OPTION = 'noreplyguard.blocked';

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

        $value = \Option::get(self::OPTION, []);
        if (!is_array($value)) {
            self::$memory = [];

            return self::$memory;
        }

        $emails = [];
        foreach ($value as $email) {
            $email = self::normalize((string) $email);
            if ($email !== null) {
                $emails[$email] = $email;
            }
        }
        $emails = array_values($emails);
        sort($emails);
        self::$memory = $emails;

        return self::$memory;
    }

    public static function has(string $email): bool
    {
        $email = self::normalize($email);
        if ($email === null) {
            return false;
        }

        return in_array($email, self::all(), true);
    }

    public static function add(string $email): ?string
    {
        $email = self::normalize($email);
        if ($email === null) {
            return null;
        }

        $all = self::all();
        if (!in_array($email, $all, true)) {
            $all[] = $email;
            sort($all);
            self::$memory = $all;
            \Option::set(self::OPTION, $all);
        }

        return $email;
    }

    public static function remove(string $email): void
    {
        $email = self::normalize($email);
        if ($email === null) {
            return;
        }

        $all = array_values(array_filter(self::all(), function ($item) use ($email) {
            return $item !== $email;
        }));
        self::$memory = $all;
        \Option::set(self::OPTION, $all);
    }

    public static function normalize(string $email): ?string
    {
        $email = strtolower(trim($email));
        if ($email === '' || filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
            return null;
        }

        return $email;
    }

    public static function isNoreply(string $email): bool
    {
        return (bool) preg_match('/no[-_]?reply|do[-_]?not[-_]?reply/i', $email);
    }

    public static function appliesTo($conversation): bool
    {
        foreach (self::addresses($conversation) as $email) {
            if (self::has($email)) {
                return true;
            }
        }

        return false;
    }

    public static function primary($conversation): ?string
    {
        $primary = $conversation->customer_email ?? '';
        if (is_string($primary)) {
            $primary = self::normalize($primary);
            if ($primary !== null) {
                return $primary;
            }
        }

        $customer = $conversation->customer ?? null;
        if ($customer && !empty($customer->emails)) {
            foreach ($customer->emails as $email) {
                $normalized = self::normalize((string) ($email->email ?? ''));
                if ($normalized !== null) {
                    return $normalized;
                }
            }
        }

        return null;
    }

    /**
     * @return list<string>
     */
    public static function addresses($conversation): array
    {
        $emails = [];
        $primary = $conversation->customer_email ?? '';
        if (is_string($primary) && $primary !== '') {
            $emails[] = $primary;
        }
        $customer = $conversation->customer ?? null;
        if ($customer && !empty($customer->emails)) {
            foreach ($customer->emails as $email) {
                if (!empty($email->email)) {
                    $emails[] = $email->email;
                }
            }
        }

        return $emails;
    }
}
