<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\chaves;
use App\Models\emprestimo;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class EmprestimoController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json(emprestimo::with(['funcionario', 'chave'])->latest('data_retirada')->paginate(15));
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'id_chave' => ['required', 'integer', 'exists:chaves,id_chave'],
            'id_funcionario' => ['required', 'integer', 'exists:funcionarios,id_funcionario'],
            'data_retirada' => ['required', 'date'],
            'hora_retirada' => ['required', 'date_format:H:i'],
        ]);

        $registro = DB::transaction(function () use ($data): emprestimo {
            $chave = chaves::whereKey($data['id_chave'])->lockForUpdate()->firstOrFail();
            if ($chave->status !== 'Disponível' || $chave->emprestimos()->where('status', 'Em uso')->exists()) {
                throw ValidationException::withMessages(['id_chave' => 'Esta chave não está disponível para empréstimo.']);
            }

            $emprestimo = new emprestimo($data);
            $emprestimo->status = 'Em uso';
            $emprestimo->save();
            $chave->update(['status' => 'Emprestada']);
            return $emprestimo;
        });

        return response()->json($registro->load(['funcionario', 'chave']), 201);
    }

    public function show(emprestimo $emprestimo): JsonResponse
    {
        return response()->json($emprestimo->load(['funcionario', 'chave']));
    }

    public function update(Request $request, emprestimo $emprestimo): JsonResponse
    {
        $data = $request->validate([
            'id_chave' => ['sometimes', 'required', 'integer', 'exists:chaves,id_chave'],
            'id_funcionario' => ['sometimes', 'required', 'integer', 'exists:funcionarios,id_funcionario'],
            'data_retirada' => ['sometimes', 'required', 'date'],
            'hora_retirada' => ['sometimes', 'required', 'date_format:H:i'],
        ]);

        if ($emprestimo->status !== 'Em uso') {
            return response()->json(['message' => 'Somente empréstimos em aberto podem ser editados.'], 409);
        }

        $updated = DB::transaction(function () use ($data, $emprestimo): emprestimo {
            $registro = emprestimo::whereKey($emprestimo->getKey())->lockForUpdate()->firstOrFail();
            if (isset($data['id_chave']) && (int) $data['id_chave'] !== (int) $registro->id_chave) {
                $novaChave = chaves::whereKey($data['id_chave'])->lockForUpdate()->firstOrFail();
                if ($novaChave->status !== 'Disponível' || $novaChave->emprestimos()->where('status', 'Em uso')->exists()) {
                    throw ValidationException::withMessages(['id_chave' => 'Esta chave não está disponível para empréstimo.']);
                }

                $chaveAntiga = chaves::whereKey($registro->id_chave)->lockForUpdate()->first();
                if ($chaveAntiga) {
                    $chaveAntiga->update(['status' => 'Disponível']);
                }
                $novaChave->update(['status' => 'Emprestada']);
            }

            $registro->update($data);
            return $registro;
        });

        return response()->json($updated->load(['funcionario', 'chave']));
    }

    public function destroy(emprestimo $emprestimo): JsonResponse
    {
        DB::transaction(function () use ($emprestimo): void {
            $registro = emprestimo::whereKey($emprestimo->getKey())->lockForUpdate()->firstOrFail();
            if ($registro->status === 'Em uso') {
                $chave = chaves::whereKey($registro->id_chave)->lockForUpdate()->first();
                if ($chave) {
                    $chave->update(['status' => 'Disponível']);
                }
            }
            $registro->delete();
        });

        return response()->json(null, 204);
    }
}
