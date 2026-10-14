<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Database\Query\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class SystemTableController extends Controller
{
    /** Tables from the database inventory that do not have dedicated resources. */
    private const TABLES = [
        'cache',
        'cache_locks',
        'failed_jobs',
        'job_batches',
        'jobs',
        'migrations',
        'password_reset_tokens',
        'personal_access_tokens',
        'sessions',
        'usuario',
    ];

    private const PRIMARY_KEYS = [
        'cache' => 'key',
        'cache_locks' => 'key',
        'failed_jobs' => 'id',
        'job_batches' => 'id',
        'jobs' => 'id',
        'migrations' => 'id',
        'password_reset_tokens' => 'email',
        'personal_access_tokens' => 'id',
        'sessions' => 'id',
        'usuario' => 'id',
    ];

    private const SENSITIVE_COLUMNS = [
        'password', 'remember_token', 'token', 'payload', 'value', 'exception',
    ];

    public function tables(Request $request): JsonResponse
    {
        $this->authorizeAdministrator($request);

        return response()->json([
            'tables' => [
                'cache', 'cache_locks', 'chaves', 'emprestimos', 'failed_jobs',
                'funcionarios', 'job_batches', 'jobs', 'migrations',
                'password_reset_tokens', 'personal_access_tokens', 'sessions',
                'users', 'usuario',
            ],
        ]);
    }

    public function index(Request $request, string $table): JsonResponse
    {
        $this->prepare($request, $table);
        $primaryKey = self::PRIMARY_KEYS[$table];

        $page = DB::table($table)->orderBy($primaryKey)->paginate(15);
        $page->setCollection($page->getCollection()->map(fn ($row) => $this->sanitize((array) $row)));

        return response()->json($page);
    }

    public function store(Request $request, string $table): JsonResponse
    {
        $this->prepare($request, $table);
        $columns = Schema::getColumns($table);
        $data = $this->validatedData($request, $table, $columns, true);

        $columnNames = array_column($columns, 'name');
        if (in_array('created_at', $columnNames, true) && ! array_key_exists('created_at', $data)) {
            $data['created_at'] = now();
        }
        if (in_array('updated_at', $columnNames, true) && ! array_key_exists('updated_at', $data)) {
            $data['updated_at'] = now();
        }

        $primaryKey = self::PRIMARY_KEYS[$table];
        if (! array_key_exists($primaryKey, $data) && $this->isAutoIncrement($columns, $primaryKey)) {
            $key = DB::table($table)->insertGetId($data, $primaryKey);
        } else {
            DB::table($table)->insert($data);
            $key = $data[$primaryKey];
        }

        return response()->json($this->sanitize((array) $this->query($table)->where($primaryKey, $key)->first()), 201);
    }

    public function show(Request $request, string $table, string $key): JsonResponse
    {
        $this->prepare($request, $table);
        $row = $this->query($table)->where(self::PRIMARY_KEYS[$table], $key)->firstOrFail();

        return response()->json($this->sanitize((array) $row));
    }

    public function update(Request $request, string $table, string $key): JsonResponse
    {
        $this->prepare($request, $table);
        $columns = Schema::getColumns($table);
        $data = $this->validatedData($request, $table, $columns, false);
        $primaryKey = self::PRIMARY_KEYS[$table];
        unset($data[$primaryKey]);

        if (in_array('updated_at', array_column($columns, 'name'), true)) {
            $data['updated_at'] = now();
        }

        $this->query($table)->where($primaryKey, $key)->firstOrFail();
        if ($data !== []) {
            DB::table($table)->where($primaryKey, $key)->update($data);
        }

        return response()->json($this->sanitize((array) $this->query($table)->where($primaryKey, $key)->first()));
    }

    public function destroy(Request $request, string $table, string $key): JsonResponse
    {
        $this->prepare($request, $table);
        $primaryKey = self::PRIMARY_KEYS[$table];
        $this->query($table)->where($primaryKey, $key)->firstOrFail();
        DB::table($table)->where($primaryKey, $key)->delete();

        return response()->json(null, 204);
    }

    private function prepare(Request $request, string $table): void
    {
        $this->authorizeAdministrator($request);
        abort_unless(in_array($table, self::TABLES, true), 404);
        abort_unless(Schema::hasTable($table), 404, 'Tabela não encontrada no banco atual.');
    }

    private function authorizeAdministrator(Request $request): void
    {
        abort_unless($request->user()?->role === 'Administrador', 403, 'Apenas administradores podem gerenciar tabelas internas.');
    }

    private function query(string $table): Builder
    {
        return DB::table($table);
    }

    private function validatedData(Request $request, string $table, array $columns, bool $creating): array
    {
        $columnNames = array_column($columns, 'name');
        $unknown = array_diff(array_keys($request->all()), $columnNames);
        if ($unknown !== []) {
            throw ValidationException::withMessages(['fields' => 'Campos desconhecidos: '.implode(', ', $unknown)]);
        }

        $primaryKey = self::PRIMARY_KEYS[$table];
        $rules = [];
        foreach ($columns as $column) {
            $name = $column['name'];
            if (! array_key_exists($name, $request->all())) {
                if ($creating && $name !== $primaryKey && ! $column['nullable'] && $column['default'] === null && ! $column['auto_increment']) {
                    $rules[$name] = ['required'];
                }
                continue;
            }

            $type = strtolower((string) $column['type']);
            $valueRules = match (true) {
                str_contains($type, 'int'), str_contains($type, 'year') => ['integer'],
                str_contains($type, 'decimal'), str_contains($type, 'numeric'), str_contains($type, 'float'), str_contains($type, 'double') => ['numeric'],
                str_contains($type, 'bool') => ['boolean'],
                default => ['string'],
            };
            $rules[$name] = array_merge($column['nullable'] ? ['nullable'] : ['required'], $valueRules);
        }

        return Validator::make($request->all(), $rules)->validate();
    }

    private function isAutoIncrement(array $columns, string $primaryKey): bool
    {
        foreach ($columns as $column) {
            if ($column['name'] === $primaryKey) {
                return (bool) $column['auto_increment'];
            }
        }

        return false;
    }

    private function sanitize(array $row): array
    {
        foreach (self::SENSITIVE_COLUMNS as $column) {
            unset($row[$column]);
        }

        return $row;
    }
}
