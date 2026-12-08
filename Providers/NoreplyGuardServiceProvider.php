<?php

namespace Modules\NoreplyGuard\Providers;

use App\Thread;
use Illuminate\Support\ServiceProvider;
use Modules\NoreplyGuard\Blocked;
use Modules\NoreplyGuard\Subjects;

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
        $this->loadViewsFrom(__DIR__.'/../Resources/views', 'noreplyguard');
        $this->loadTranslationsFrom(__DIR__.'/../Resources/lang', 'noreplyguard');
        $this->registerHooks();
    }

    protected function registerHooks(): void
    {
        \Eventy::addFilter('autoreply.should_send', function ($send, $conversation) {
            if (!$send) {
                return false;
            }
            if (Subjects::matches((string) ($conversation->subject ?? ''))) {
                return false;
            }
            foreach (Blocked::addresses($conversation) as $email) {
                if (Blocked::isNoreply($email) || Blocked::has($email)) {
                    return false;
                }
            }

            return $send;
        }, 20, 2);

        // Workflow mail is created as a normal customer reply. Skip only that
        // outgoing message, so a later manual reply still sends.
        \Eventy::addFilter('conversation.skip_send_reply_to_customer', function ($skip, $conversation, $replies) {
            $blocked = Blocked::appliesTo($conversation)
                || Subjects::matches((string) ($conversation->subject ?? ''));
            if ($skip || !$replies || !count($replies) || !$blocked) {
                return $skip;
            }

            $outgoing = null;
            foreach ($replies as $reply) {
                $outgoing = $reply;
                break;
            }
            if (!$outgoing || (int) $outgoing->type !== Thread::TYPE_MESSAGE || !$outgoing->getMeta('workflow_id')) {
                return $skip;
            }

            try {
                $outgoing->delete();
            } catch (\Throwable $e) {
                \Helper::logException($e);
            }

            return true;
        }, 20, 3);

        \Eventy::addFilter('settings.sections', function ($sections) {
            $sections['noreplyguard'] = [
                'title' => __('noreplyguard::messages.settings_title'),
                'icon' => 'envelope',
                'order' => 360,
            ];

            return $sections;
        }, 18);

        \Eventy::addFilter('settings.section_settings', function ($settings, $section) {
            if ($section !== 'noreplyguard') {
                return $settings;
            }

            $settings['noreplyguard.ready'] = 1;

            return $settings;
        }, 20, 2);

        \Eventy::addFilter('settings.view', function ($view, $section) {
            if ($section !== 'noreplyguard') {
                return $view;
            }

            return 'noreplyguard::settings';
        }, 20, 2);

        \Eventy::addAction('javascript', function () {
            if (!\Route::is('conversations.view')) {
                return;
            }
            echo <<<'JS'
$(document).on('click', 'a.noreplyguard-toggle', function (e) {
    e.preventDefault();
    var form = $('<form>', {method: 'POST', action: $(this).attr('data-url')});
    form.append($('<input>', {type: 'hidden', name: '_token', value: $('meta[name="csrf-token"]').attr('content')}));
    form.appendTo('body').trigger('submit');
});
JS;
        });

        \Eventy::addAction('conversation.prepend_action_buttons', function ($conversation, $mailbox) {
            $email = Blocked::primary($conversation);
            if ($email === null) {
                return;
            }
            $blocked = Blocked::has($email);
            $label = $blocked
                ? __('noreplyguard::messages.menu_on')
                : __('noreplyguard::messages.menu_off');
            $icon = $blocked ? 'glyphicon-ok' : 'glyphicon-envelope';
            $url = route('noreplyguard.toggle', ['id' => $conversation->id]);
            ?>
            <li>
                <a href="#" class="noreplyguard-toggle" data-url="<?php echo e($url); ?>" role="button">
                    <i class="glyphicon <?php echo $icon; ?>"></i> <?php echo e($label); ?>
                </a>
            </li>
            <?php
        }, 20, 2);
    }
}
