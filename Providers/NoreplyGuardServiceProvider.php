<?php

namespace Modules\NoreplyGuard\Providers;

use Illuminate\Support\ServiceProvider;

class NoreplyGuardServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->commands([
            \Modules\NoreplyGuard\Console\HealthCommand::class,
        ]);
    }

    public function boot(): void
    {
        // Mailbox Auto Reply only. Workflow mail is a separate action and is
        // gated by the customer-email condition on the workflow itself.
        \Eventy::addFilter('autoreply.should_send', function ($send, $conversation) {
            if (!$send) {
                return false;
            }
            foreach (self::addresses($conversation) as $email) {
                if (self::isNoreply($email)) {
                    return false;
                }
            }

            return $send;
        }, 20, 2);
    }

    /**
     * @return list<string>
     */
    private static function addresses($conversation): array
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

    public static function isNoreply(string $email): bool
    {
        return (bool) preg_match('/no[-_]?reply|do[-_]?not[-_]?reply/i', $email);
    }
}
