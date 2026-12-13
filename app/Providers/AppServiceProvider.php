<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Mail\Events\MessageSent;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;

class AppServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        VerifyEmail::toMailUsing(fn (User $user, string $url): MailMessage => (new MailMessage)
            ->subject(__('Подтвердите почту').' · '.config('brand.name'))
            ->view('emails.access', [
                'title' => __('Подтвердите почту'),
                'description' => __('Подтвердите адрес, чтобы открыть личный кабинет.'),
                'action' => __('Подтвердить адрес'),
                'url' => $url,
                'minutes' => config('auth.verification.expire', 60),
                'email' => $user->email,
            ]));

        ResetPassword::toMailUsing(fn (User $user, string $token): MailMessage => (new MailMessage)
            ->subject(__('Смена пароля').' · '.config('brand.name'))
            ->view('emails.access', [
                'title' => __('Смена пароля'),
                'description' => __('Вы запросили ссылку для восстановления доступа к аккаунту. Задайте новый пароль по кнопке ниже.'),
                'action' => __('Задать новый пароль'),
                'url' => route('password.reset', ['token' => $token, 'email' => $user->email]),
                'minutes' => config('auth.passwords.users.expire'),
                'email' => $user->email,
            ]));

        if ($this->app->isLocal() && config('mail.default') === 'array') {
            Event::listen(MessageSent::class, function (MessageSent $event): void {
                $filename = now()->format('Ymd-His').'-'.Str::random(8).'.html';
                Storage::disk('local')->put('mailbox/'.$filename, $event->message->getHtmlBody());
            });
        }
    }
}
