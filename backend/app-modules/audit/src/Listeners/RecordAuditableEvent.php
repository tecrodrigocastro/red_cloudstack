<?php

declare(strict_types=1);

namespace Modules\Audit\Listeners;

use Illuminate\Http\Request;
use Modules\Audit\Contracts\Auditable;
use Modules\Audit\Models\AuditLog;

/**
 * Listener generico: registrado automaticamente (event discovery) contra
 * a interface Auditable, nao contra um evento concreto. Qualquer evento
 * que implemente Auditable vira uma linha em audit_logs sem precisar
 * cadastrar listener novo.
 */
final readonly class RecordAuditableEvent
{
    public function __construct(
        private Request $request,
    ) {}

    public function handle(Auditable $event): void
    {
        $record = $event->toAuditRecord();

        AuditLog::create([
            'user_id' => $this->request->user()?->getAuthIdentifier(),
            'action' => $record->action,
            'subject_type' => $record->subjectType,
            'subject_id' => $record->subjectId,
            'before' => $record->before,
            'after' => $record->after,
            'ip' => $this->request->ip(),
        ]);
    }
}
