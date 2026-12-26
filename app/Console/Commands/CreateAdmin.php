<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;

use function Laravel\Prompts\password;
use function Laravel\Prompts\text;

#[Signature('admin:create {--show : Show the password while you type it, for your own computer}')]
#[Description('Create the admin login, or set a new password for it')]
class CreateAdmin extends Command
{
    public function handle(): int
    {
        $ask = $this->option('show') ? text(...) : password(...);

        $data = [
            'email' => text('Email', default: (string) config('portfolio.email')),
            'password' => $ask('Password, 12 characters or more'),
            'password_confirmation' => $ask('The same password again'),
        ];

        $check = Validator::make($data, ['email' => 'required|email', 'password' => 'required|string|min:12|confirmed|different:email'], [
            'password.confirmed' => 'The two passwords are not the same. Nothing was saved.',
            'password.different' => 'Do not use your email as the password. Nothing was saved.',
        ]);

        if ($check->fails()) {
            $this->error($check->errors()->first());

            return self::FAILURE;
        }

        User::updateOrCreate(['email' => $data['email']], ['name' => config('portfolio.name'), 'password' => $data['password']]);
        $this->info('Saved. Sign in at '.route('login'));

        return self::SUCCESS;
    }
}
