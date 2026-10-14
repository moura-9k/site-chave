<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\chaves;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class ControlPanelTest extends TestCase
{
    use RefreshDatabase;

    public function test_first_access_creates_the_initial_administrator(): void
    {
        $response = $this->post(route('setup.store'), [
            'name' => 'Administrador SENAI',
            'email' => 'admin@senai.test',
            'password' => 'senha-segura-123',
            'password_confirmation' => 'senha-segura-123',
        ]);

        $response->assertRedirect(route('dashboard'));
        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', [
            'email' => 'admin@senai.test',
            'role' => 'Administrador',
            'status' => 'Ativo',
        ]);
        $this->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Sistema de')
            ->assertSee('Controle de Chaves')
            ->assertSee('Usuários')
            ->assertSee('Empréstimos');
    }

    public function test_authenticated_user_can_create_a_key(): void
    {
        $this->actingAs(User::factory()->create());

        $response = $this->post(route('chaves.store'), [
            'identificacao' => 'Laboratório de informática',
            'local' => 'Bloco A, sala 12',
            'numero' => 1,
            'descricao' => 'Acesso ao laboratório',
            'status' => 'Disponível',
        ]);

        $response->assertRedirect(route('chaves.index'));
        $this->assertDatabaseHas('chaves', [
            'identificacao' => 'Laboratório de informática',
            'numero' => 1,
            'status' => 'Disponível',
        ]);
        $this->get(route('chaves.index'))->assertOk()->assertSee('Laboratório de informática');
    }

    public function test_key_status_filter_returns_only_matching_keys(): void
    {
        $this->actingAs(User::factory()->create());
        chaves::create([
            'identificacao' => 'Sala disponível',
            'local' => 'Bloco A',
            'numero' => 2,
            'status' => 'Disponível',
        ]);
        chaves::create([
            'identificacao' => 'Sala em manutenção',
            'local' => 'Bloco B',
            'numero' => 3,
            'status' => 'Manutenção',
        ]);

        $this->get(route('chaves.index', ['status' => 'Manutenção']))
            ->assertOk()
            ->assertSee('Sala em manutenção')
            ->assertDontSee('Sala disponível');
    }

    public function test_key_can_be_updated_and_deleted(): void
    {
        $this->actingAs(User::factory()->create());
        $chave = chaves::create([
            'identificacao' => 'Sala antiga',
            'local' => 'Bloco A',
            'numero' => 5,
            'status' => 'Disponível',
        ]);

        $this->put(route('chaves.update', $chave), [
            'identificacao' => 'Sala atualizada',
            'local' => 'Bloco B',
            'numero' => 5,
            'descricao' => 'Acesso controlado',
            'status' => 'Manutenção',
        ])->assertRedirect(route('chaves.index'));

        $this->assertDatabaseHas('chaves', [
            'id_chave' => $chave->id_chave,
            'identificacao' => 'Sala atualizada',
            'status' => 'Manutenção',
        ]);

        $this->delete(route('chaves.destroy', $chave))->assertRedirect(route('chaves.index'));
        $this->assertDatabaseMissing('chaves', ['id_chave' => $chave->id_chave]);
    }

    public function test_user_can_be_created_and_updated(): void
    {
        $this->actingAs(User::factory()->create());
        $password = 'senha-segura-123';

        $this->post(route('usuarios.store'), [
            'name' => 'Operadora SENAI',
            'email' => 'operadora@senai.test',
            'password' => $password,
            'password_confirmation' => $password,
            'role' => 'Operador',
            'status' => 'Ativo',
        ])->assertRedirect(route('usuarios.index'));

        $usuario = User::query()->where('email', 'operadora@senai.test')->firstOrFail();

        $this->put(route('usuarios.update', $usuario), [
            'name' => 'Operadora Atualizada',
            'email' => 'operadora@senai.test',
            'password' => '',
            'password_confirmation' => '',
            'role' => 'Administrador',
            'status' => 'Inativo',
        ])->assertRedirect(route('usuarios.index'));

        $this->assertDatabaseHas('users', [
            'id' => $usuario->id,
            'name' => 'Operadora Atualizada',
            'role' => 'Administrador',
            'status' => 'Inativo',
        ]);
    }

    public function test_loan_list_displays_related_key_and_employee(): void
    {
        $this->actingAs(User::factory()->create());
        $funcionario = \App\Models\funcionario::create([
            'nome' => 'Instrutor SENAI',
            'cargo' => 'Instrutor',
        ]);
        $chave = chaves::create([
            'identificacao' => 'Laboratório emprestado',
            'local' => 'Bloco D',
            'numero' => 6,
            'status' => 'Emprestada',
        ]);
        DB::table('emprestimos')->insert([
            'id_funcionario' => $funcionario->id_funcionario,
            'id_chave' => $chave->id_chave,
            'data_retirada' => '2026-10-05',
            'hora_retirada' => '09:30:00',
            'status' => 'Em uso',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->get(route('emprestimos.index'))
            ->assertOk()
            ->assertSee('Laboratório emprestado')
            ->assertSee('Instrutor SENAI')
            ->assertSee('Em uso');
    }

    public function test_management_screens_render_for_authenticated_users(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);
        $chave = chaves::create([
            'identificacao' => 'Sala de reuniões',
            'local' => 'Bloco C',
            'numero' => 4,
            'status' => 'Disponível',
        ]);

        $this->get(route('chaves.create'))->assertOk()->assertSee('Cadastrar nova chave');
        $this->get(route('chaves.show', $chave))->assertOk()->assertSee('Sala de reuniões');
        $this->get(route('chaves.edit', $chave))->assertOk()->assertSee('Salvar alterações');
        $this->get(route('usuarios.index'))->assertOk()->assertSee($user->email);
        $this->get(route('usuarios.create'))->assertOk()->assertSee('Cadastrar usuário');
        $this->get(route('usuarios.edit', $user))->assertOk()->assertSee('Salvar alterações');
        $this->get(route('emprestimos.index'))->assertOk()->assertSee('Empréstimos');
    }
}
