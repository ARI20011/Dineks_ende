<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ResourceController extends Controller
{
    public function index(Request $request, string $resource): View
    {
        $definition = $this->definition($resource);
        $query = DB::connection('dinkes_ende')->table($definition['table']);
        $search = trim($request->string('search')->toString());

        if ($search !== '') {
            $query->where(function ($builder) use ($definition, $search): void {
                foreach ($definition['search'] as $column) {
                    $builder->orWhere($column, 'like', '%'.$search.'%');
                }
            });
        }

        return view('admin.resources.index', [
            'resource' => $resource,
            'definition' => $definition,
            'records' => $query->orderByDesc('id')->paginate(15)->withQueryString(),
            'search' => $search,
        ]);
    }

    public function create(string $resource): View
    {
        $definition = $this->definition($resource);

        return view('admin.resources.form', [
            'resource' => $resource,
            'definition' => $definition,
            'record' => [],
            'options' => $this->options($definition),
        ]);
    }

    public function store(Request $request, string $resource): RedirectResponse
    {
        $definition = $this->definition($resource);
        $validated = $this->validateRecord($request, $resource, $definition);
        $attributes = $this->attributes($request, $definition, $validated);
        $attributes = array_merge($attributes, $this->generatedAttributes($definition));
        $connection = DB::connection('dinkes_ende');

        $id = $connection->transaction(function () use ($connection, $attributes, $resource): int {
            $id = $connection->table($this->definition($resource)['table'])->insertGetId($attributes);
            $this->writeAuditLog('create', $resource, $id);

            return (int) $id;
        });

        return redirect()
            ->route('admin.resources.index', ['resource' => $resource])
            ->with('status', $definition['title'].' berhasil ditambahkan.');
    }

    public function edit(string $resource, int $id): View
    {
        $definition = $this->definition($resource);
        $record = (array) DB::connection('dinkes_ende')
            ->table($definition['table'])
            ->where('id', $id)
            ->firstOrFail();

        return view('admin.resources.form', [
            'resource' => $resource,
            'definition' => $definition,
            'record' => $record,
            'options' => $this->options($definition),
        ]);
    }

    public function update(Request $request, string $resource, int $id): RedirectResponse
    {
        $definition = $this->definition($resource);
        $connection = DB::connection('dinkes_ende');
        $record = $connection->table($definition['table'])->where('id', $id)->firstOrFail();
        $validated = $this->validateRecord($request, $resource, $definition, $id);
        $attributes = $this->attributes($request, $definition, $validated);
        $attributes = array_merge($attributes, $this->generatedAttributes($definition, false));
        $previousFilePath = $this->storedFilePath($definition, $record);
        $fileColumn = $this->fileColumn($definition);
        $nextFilePath = $fileColumn === null
            ? null
            : ($attributes[$fileColumn] ?? $previousFilePath);

        $connection->transaction(function () use ($connection, $definition, $attributes, $resource, $id): void {
            $connection->table($definition['table'])->where('id', $id)->update($attributes);
            $this->writeAuditLog('update', $resource, $id);
        });

        if ($previousFilePath !== null && $previousFilePath !== $nextFilePath) {
            Storage::disk('local')->delete($previousFilePath);
        }

        return redirect()
            ->route('admin.resources.index', ['resource' => $resource])
            ->with('status', $definition['title'].' berhasil diperbarui.');
    }

    public function destroy(string $resource, int $id): RedirectResponse
    {
        $definition = $this->definition($resource);
        $connection = DB::connection('dinkes_ende');
        $record = $connection->table($definition['table'])->where('id', $id)->firstOrFail();
        $filePath = $this->storedFilePath($definition, $record);

        if ($resource === 'users') {
            abort_if((int) $record->id === (int) Auth::id(), 403, 'Akun yang sedang digunakan tidak dapat dihapus.');

            if ($record->role === 'super_admin'
                && $connection->table('users')->where('role', 'super_admin')->count() <= 1) {
                abort(403, 'Super admin terakhir tidak dapat dihapus.');
            }
        }

        $connection->transaction(function () use ($connection, $definition, $resource, $id): void {
            $connection->table($definition['table'])->where('id', $id)->delete();
            $this->writeAuditLog('delete', $resource, $id);
        });

        if ($filePath !== null) {
            Storage::disk('local')->delete($filePath);
        }

        return redirect()
            ->route('admin.resources.index', ['resource' => $resource])
            ->with('status', $definition['title'].' berhasil dihapus.');
    }

    public function download(string $resource, int $id)
    {
        abort_unless(in_array($resource, ['berita', 'dokumen'], true), 404);

        $definition = $this->definition($resource);
        $record = DB::connection('dinkes_ende')
            ->table($definition['table'])
            ->where('id', $id)
            ->firstOrFail();
        $column = $resource === 'dokumen' ? 'file_url' : 'gambar';
        $folder = $resource === 'dokumen' ? 'admin/documents' : 'admin/news';
        $path = $record->{$column};

        abort_unless(is_string($path) && Str::startsWith($path, $folder.'/'), 404);

        $safePath = $folder.'/'.basename($path);
        abort_unless(Storage::disk('local')->exists($safePath), 404);

        return Storage::disk('local')->download($safePath);
    }

    /**
     * @return array<string, mixed>
     */
    private function definition(string $resource): array
    {
        $definitions = config('admin.resources');

        abort_unless(is_array($definitions) && array_key_exists($resource, $definitions), 404);

        return $definitions[$resource];
    }

    /**
     * @return array<string, array<int, array{id: int, label: string}>>
     */
    private function options(array $definition): array
    {
        $options = [];

        foreach ($definition['fields'] as $name => $field) {
            if ($field['type'] !== 'relation') {
                continue;
            }

            $options[$name] = DB::connection('dinkes_ende')
                ->table($field['table'])
                ->orderBy($field['relation_label'])
                ->get(['id', $field['relation_label']])
                ->map(fn (object $row): array => [
                    'id' => (int) $row->id,
                    'label' => $row->{$field['relation_label']},
                ])
                ->all();
        }

        return $options;
    }

    /**
     * @return array<string, mixed>
     */
    private function validateRecord(Request $request, string $resource, array $definition, ?int $id = null): array
    {
        $rules = [];

        foreach ($definition['fields'] as $name => $field) {
            $fieldRules = $id !== null && isset($field['update_rules'])
                ? $field['update_rules']
                : $field['rules'];

            if ($id !== null && $field['type'] === 'password' && ! $request->filled($name)) {
                $fieldRules = ['nullable'];
            }

            if (! empty($field['unique'])) {
                $column = $field['column'] ?? $name;
                $fieldRules[] = Rule::unique('dinkes_ende.'.$definition['table'], $column)->ignore($id);
            }

            $rules[$name] = $fieldRules;
        }

        $validator = Validator::make($request->all(), $rules);
        $validator->after(function ($validator) use ($request, $resource, $id): void {
            if ($resource !== 'users') {
                return;
            }

            $role = $request->string('role')->toString();
            $faskesId = $request->input('faskes_id');

            if ($role === 'admin_faskes' && blank($faskesId)) {
                $validator->errors()->add('faskes_id', 'Pilih fasilitas untuk akun admin faskes.');
            }

            if ($role !== 'admin_faskes' && filled($faskesId)) {
                $validator->errors()->add('faskes_id', 'Hanya admin faskes yang boleh terikat ke fasilitas.');
            }

            if ($id === (int) Auth::id() && $role !== 'super_admin') {
                $validator->errors()->add('role', 'Anda tidak dapat mengubah role super admin yang sedang digunakan.');
            }

            if ($id !== null) {
                $existing = DB::connection('dinkes_ende')->table('users')->where('id', $id)->first();

                if ($existing?->role === 'super_admin' && $role !== 'super_admin'
                    && DB::connection('dinkes_ende')->table('users')->where('role', 'super_admin')->count() <= 1) {
                    $validator->errors()->add('role', 'Super admin terakhir tidak dapat diturunkan rolenya.');
                }
            }
        });

        return $validator->validate();
    }

    /**
     * @param  array<string, mixed>  $validated
     * @return array<string, mixed>
     */
    private function attributes(Request $request, array $definition, array $validated): array
    {
        $attributes = [];

        foreach ($definition['fields'] as $name => $field) {
            $column = $field['column'] ?? $name;

            if ($field['type'] === 'file') {
                if ($request->hasFile($name)) {
                    $folder = $column === 'file_url' ? 'admin/documents' : 'admin/news';
                    $attributes[$column] = $request->file($name)->store($folder, 'local');
                }

                continue;
            }

            if ($field['type'] === 'password') {
                if (filled($validated[$name] ?? null)) {
                    $attributes[$column] = Hash::make($validated[$name]);
                }

                continue;
            }

            if ($field['type'] === 'checkbox') {
                $attributes[$column] = (bool) ($validated[$name] ?? false);

                continue;
            }

            if (! array_key_exists($name, $validated)) {
                continue;
            }

            $value = $validated[$name];

            if ($field['type'] === 'datetime-local' && filled($value)) {
                $value = Carbon::parse($value)->format('Y-m-d H:i:s');
            }

            $attributes[$column] = $value === '' ? null : $value;
        }

        return $attributes;
    }

    /**
     * @return array<string, int|string>
     */
    private function generatedAttributes(array $definition, bool $isCreate = true): array
    {
        if (! $isCreate) {
            return [];
        }

        $attributes = [];

        foreach ($definition['generated'] ?? [] as $column => $type) {
            $attributes[$column] = match ($type) {
                'user_id' => (int) Auth::id(),
                'ticket' => 'ADU-'.now()->format('Ymd').'-'.Str::upper(Str::random(8)),
                default => throw new \LogicException('Unknown generated admin field.'),
            };
        }

        return $attributes;
    }

    private function writeAuditLog(string $action, string $resource, int $id): void
    {
        DB::connection('dinkes_ende')->table('audit_log')->insert([
            'user_id' => Auth::id(),
            'aksi' => $action,
            'entitas' => $resource,
            'entitas_id' => $id,
        ]);
    }

    private function fileColumn(array $definition): ?string
    {
        foreach ($definition['fields'] as $name => $field) {
            if ($field['type'] === 'file') {
                return $field['column'] ?? $name;
            }
        }

        return null;
    }

    private function storedFilePath(array $definition, object $record): ?string
    {
        $column = $this->fileColumn($definition);

        if ($column === null) {
            return null;
        }

        $folder = $column === 'file_url' ? 'admin/documents' : 'admin/news';
        $path = $record->{$column} ?? null;

        if (! is_string($path) || ! Str::startsWith($path, $folder.'/')) {
            return null;
        }

        return $folder.'/'.basename($path);
    }
}
