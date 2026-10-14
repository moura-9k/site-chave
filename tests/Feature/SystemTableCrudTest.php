<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class SystemTableCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_administrator_can_crud_every_remaining_table(): void
    {
        Sanctum::actingAs(User::factory()->create(['role' => 'Administrador']));

        $this->getJson('/api/tabelas')->assertOk()->assertJsonFragment(['cache'])->assertJsonFragment(['users'])->assertJsonFragment(['usuario']);

        $records = [
            'cache' => [['key' => 'crud-cache', 'value' => 'private-cache-value', 'expiration' => 2000000000], 'key' => 'crud-cache', 'update' => ['value' => 'updated-cache-value']],
            'cache_locks' => [['key' => 'crud-lock', 'owner' => 'worker-1', 'expiration' => 2000000000], 'key' => 'crud-lock', 'update' => ['owner' => 'worker-2']],
            'failed_jobs' => [['uuid' => 'crud-failed-job', 'connection' => 'database', 'queue' => 'default', 'payload' => '{}', 'exception' => 'private-exception'], 'key' => '1', 'update' => ['queue' => 'retry']],
            'job_batches' => [['id' => 'crud-batch', 'name' => 'batch', 'total_jobs' => 1, 'pending_jobs' => 1, 'failed_jobs' => 0, 'failed_job_ids' => '[]', 'created_at' => 2000000000], 'key' => 'crud-batch', 'update' => ['name' => 'updated batch']],
            'jobs' => [['queue' => 'default', 'payload' => '{}', 'attempts' => 0, 'available_at' => 2000000000, 'created_at' => 2000000000], 'key' => '1', 'update' => ['queue' => 'retry']],
            'migrations' => [['migration' => 'crud_migration', 'batch' => 99], 'key' => '1', 'update' => ['batch' => 100]],
            'password_reset_tokens' => [['email' => 'reset@example.test', 'token' => 'private-reset-token'], 'key' => 'reset@example.test', 'update' => ['token' => 'updated-private-token']],
            'personal_access_tokens' => [['tokenable_type' => User::class, 'tokenable_id' => 1, 'name' => 'crud-token', 'token' => str_repeat('a', 64)], 'key' => '1', 'update' => ['name' => 'updated token']],
            'sessions' => [['id' => 'crud-session', 'ip_address' => '127.0.0.1', 'payload' => 'private-session-payload', 'last_activity' => 2000000000], 'key' => 'crud-session', 'update' => ['ip_address' => '127.0.0.2']],
            'usuario' => [[], 'key' => '1', 'update' => []],
        ];
        $primaryKeys = [
            'cache' => 'key', 'cache_locks' => 'key', 'failed_jobs' => 'id', 'job_batches' => 'id',
            'jobs' => 'id', 'migrations' => 'id', 'password_reset_tokens' => 'email',
            'personal_access_tokens' => 'id', 'sessions' => 'id', 'usuario' => 'id',
        ];

        foreach ($records as $table => $record) {
            $data = $record[0];
            $update = $record['update'];
            $created = $this->postJson("/api/tabelas/{$table}", $data)->assertCreated();
            $key = (string) $created->json($primaryKeys[$table]);

            $show = $this->getJson("/api/tabelas/{$table}/{$key}")->assertOk();
            $this->getJson("/api/tabelas/{$table}")->assertOk();
            if ($table === 'cache') {
                $show->assertJsonMissingPath('value');
            }
            if ($table === 'password_reset_tokens' || $table === 'personal_access_tokens') {
                $show->assertJsonMissingPath('token');
            }
            $this->patchJson("/api/tabelas/{$table}/{$key}", $update)->assertOk();
            $this->deleteJson("/api/tabelas/{$table}/{$key}")->assertNoContent();
        }
    }

    public function test_internal_table_crud_is_admin_only(): void
    {
        Sanctum::actingAs(User::factory()->create(['role' => 'Operador']));
        $this->getJson('/api/tabelas')->assertForbidden();
        $this->postJson('/api/tabelas/cache', ['key' => 'blocked', 'value' => 'blocked', 'expiration' => 1])->assertForbidden();
    }
}
