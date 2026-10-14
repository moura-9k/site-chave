<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\chaves;
use App\Models\funcionario;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class ApiCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_client_can_run_crud_for_each_business_resource(): void
    {
        Sanctum::actingAs(User::factory()->create());

        $this->postJson('/api/usuarios', [
            'name' => 'Usuária API',
            'email' => 'api@example.test',
            'password' => 'senha-segura-123',
            'role' => 'Operador',
            'status' => 'Ativo',
        ])->assertCreated()->assertJsonPath('email', 'api@example.test');
        $this->getJson('/api/usuarios')->assertOk()->assertJsonFragment(['email' => 'api@example.test']);
        $apiUser = User::where('email', 'api@example.test')->firstOrFail();
        $this->getJson("/api/usuarios/{$apiUser->id}")->assertOk();
        $this->patchJson("/api/usuarios/{$apiUser->id}", ['name' => 'Usuária Editada'])->assertOk()->assertJsonPath('name', 'Usuária Editada');
        $this->deleteJson("/api/usuarios/{$apiUser->id}")->assertNoContent();

        $funcionarioResponse = $this->postJson('/api/funcionarios', ['nome' => 'Pessoa Funcionária', 'cargo' => 'Instrutor']);
        $funcionarioResponse->assertCreated();
        $this->getJson('/api/funcionarios')->assertOk()->assertJsonPath('data.0.nome', 'Pessoa Funcionária');
        $funcionario = funcionario::where('nome', 'Pessoa Funcionária')->firstOrFail();
        $this->getJson("/api/funcionarios/{$funcionario->id_funcionario}")->assertOk();
        $this->patchJson("/api/funcionarios/{$funcionario->id_funcionario}", ['cargo' => 'Coordenador'])->assertOk()->assertJsonPath('cargo', 'Coordenador');

        $chaveResponse = $this->postJson('/api/chaves', [
            'identificacao' => 'Chave API', 'local' => 'Bloco A', 'numero' => 123, 'status' => 'Disponível',
        ]);
        $chaveResponse->assertCreated();
        $this->getJson('/api/chaves')->assertOk()->assertJsonPath('data.0.numero', 123);
        $chave = chaves::where('numero', 123)->firstOrFail();
        $this->getJson("/api/chaves/{$chave->id_chave}")->assertOk();
        $this->patchJson("/api/chaves/{$chave->id_chave}", ['local' => 'Bloco B'])->assertOk()->assertJsonPath('local', 'Bloco B');

        $emprestimoResponse = $this->postJson('/api/emprestimos', [
            'id_chave' => $chave->id_chave,
            'id_funcionario' => $funcionario->id_funcionario,
            'data_retirada' => now()->toDateString(),
            'hora_retirada' => '09:30',
        ]);
        $emprestimoResponse->assertCreated()->assertJsonPath('status', 'Em uso');
        $this->getJson('/api/emprestimos')->assertOk()->assertJsonPath('data.0.status', 'Em uso');
        $emprestimoId = $emprestimoResponse->json('id_emprestimo');
        $this->getJson("/api/emprestimos/{$emprestimoId}")->assertOk();
        $this->patchJson("/api/emprestimos/{$emprestimoId}", ['hora_retirada' => '10:00'])->assertOk()->assertJsonPath('hora_retirada', '10:00');
        $this->deleteJson("/api/emprestimos/{$emprestimoId}")->assertNoContent();
        $this->assertDatabaseHas('chaves', ['id_chave' => $chave->id_chave, 'status' => 'Disponível']);

        $this->deleteJson("/api/chaves/{$chave->id_chave}")->assertNoContent();
        $this->deleteJson("/api/funcionarios/{$funcionario->id_funcionario}")->assertNoContent();
    }

    public function test_api_crud_requires_authentication(): void
    {
        $this->getJson('/api/chaves')->assertUnauthorized();
        $this->postJson('/api/funcionarios', ['nome' => 'Sem acesso'])->assertUnauthorized();
    }
}
