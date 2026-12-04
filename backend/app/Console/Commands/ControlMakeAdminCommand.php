<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;

#[Description('Cria (ou reaproveita) um usuario e imprime um token Sanctum pra testar a API')]
#[Signature('control:make-admin {email} {password}')]
final class ControlMakeAdminCommand extends Command
{
    public function handle(): int
    {
        $user = User::query()->firstOrCreate(
            ['email' => $this->argument('email')],
            ['name' => 'Admin', 'password' => Hash::make($this->argument('password'))],
        );

        $token = $user->createToken('control-cli')->plainTextToken;

        $this->info("Token: {$token}");

        return self::SUCCESS;
    }
}
