<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\Support\Facades\Validator;

use function Laravel\Prompts\confirm;
use function Laravel\Prompts\password;
use function Laravel\Prompts\text;

/**
 * Creates or recovers the single admin account.
 *
 * Registration is closed, so this is the only way to make the first account —
 * and the only way back in if the password is lost and password-reset mail is
 * not working. It needs shell access to the server, which is the point: that
 * is the thing nobody else has.
 */
class AdminAccount extends Command
{
    protected $signature = 'admin:account
                            {--email= : The account to create or recover}
                            {--name= : Display name, when creating}';

    protected $description = 'Create the admin account, or reset its password';

    public function handle(): int
    {
        $email = $this->option('email') ?: text(
            label: 'Email address',
            default: User::query()->value('email') ?? '',
            required: true,
        );

        $user = User::query()->firstWhere('email', $email);

        if (! $user && User::query()->exists()) {
            $this->warn('There is already an account: '.User::query()->value('email'));

            if (! confirm(label: 'Create a second account anyway?', default: false)) {
                $this->line('Nothing changed.');

                return self::SUCCESS;
            }
        }

        $name = $this->option('name')
            ?: $user?->name
            ?: text(label: 'Name', required: true);

        $secret = password(label: 'New password', required: true);

        $check = Validator::make(
            ['email' => $email, 'password' => $secret],
            [
                'email' => ['required', 'email'],
                'password' => ['required', Password::min(12)->letters()->numbers()->symbols()],
            ],
        );

        if ($check->fails()) {
            foreach ($check->errors()->all() as $message) {
                $this->error($message);
            }

            return self::FAILURE;
        }

        if ($secret !== password(label: 'Confirm password', required: true)) {
            $this->error('The passwords did not match.');

            return self::FAILURE;
        }

        $user ??= new User;

        $user->forceFill([
            'name' => $name,
            'email' => $email,
            'password' => Hash::make($secret),
            'email_verified_at' => $user->email_verified_at ?? now(),
        ])->save();

        // A recovered account should not be held shut by a stale second factor.
        if ($user->two_factor_secret !== null && confirm(label: 'Also turn off two-factor authentication?', default: false)) {
            $user->forceFill([
                'two_factor_secret' => null,
                'two_factor_recovery_codes' => null,
                'two_factor_confirmed_at' => null,
            ])->save();

            $this->line('Two-factor authentication disabled.');
        }

        $this->info(($user->wasRecentlyCreated ? 'Created ' : 'Updated ').$email);

        return self::SUCCESS;
    }
}
