<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;

// php artisan user:admin somebody@example.com
// يجعل صاحب هذا العنوان مديرًا، ومع الخيار الثاني يعيده طالبًا
class MakeAdmin extends Command
{
    protected $signature = 'user:admin {email : The address of the account} {--remove : Take the right away again}';

    protected $description = 'Make an account an administrator';

    public function handle(): int
    {
        $user = User::firstWhere('email', mb_strtolower($this->argument('email')));

        if (! $user) {
            $this->error('There is no account with this address. Register it on the site first.');

            return self::FAILURE;
        }

        $user->forceFill(['is_admin' => ! $this->option('remove')])->save();
        $this->info($user->email.($user->is_admin ? ' is an administrator now.' : ' is no administrator any more.'));

        return self::SUCCESS;
    }
}
