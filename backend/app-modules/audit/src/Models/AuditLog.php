<?php

declare(strict_types=1);

namespace Modules\Audit\Models;

use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Attributes\Unguarded;
use Illuminate\Database\Eloquent\Attributes\WithoutTimestamps;
use Illuminate\Database\Eloquent\Model;
use RuntimeException;

/**
 * Trilha append-only: nasce com create() e nunca muda.
 *
 * @property int $id
 * @property int|null $user_id
 * @property string $action
 * @property string|null $subject_type
 * @property string|null $subject_id
 * @property array<string, mixed>|null $before
 * @property array<string, mixed>|null $after
 * @property string|null $ip
 */
#[Unguarded]
#[Table(name: 'audit_logs')]
#[WithoutTimestamps]
final class AuditLog extends Model
{
    public function update(array $attributes = [], array $options = []): bool
    {
        throw new RuntimeException('audit_logs e append-only: update nao e permitido.');
    }

    public function delete(): ?bool
    {
        throw new RuntimeException('audit_logs e append-only: delete nao e permitido.');
    }

    protected function casts(): array
    {
        return [
            'before' => 'array',
            'after' => 'array',
        ];
    }
}
