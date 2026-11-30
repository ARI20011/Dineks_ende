<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminAuthenticationTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        config(['database.connections.dinkes_ende' => config('database.connections.sqlite')]);
        DB::purge('dinkes_ende');

        Schema::connection('dinkes_ende')->create('users', function (Blueprint $table): void {
            $table->increments('id');
            $table->string('username')->unique();
            $table->string('nama');
            $table->string('email')->unique();
            $table->string('no_telepon')->nullable();
            $table->string('password_hash');
            $table->string('role');
            $table->unsignedInteger('faskes_id')->nullable();
            $table->boolean('aktif')->default(true);
            $table->dateTime('login_terakhir')->nullable();
            $table->dateTime('created_at')->nullable();
        });

        Schema::connection('dinkes_ende')->create('audit_log', function (Blueprint $table): void {
            $table->increments('id');
            $table->unsignedInteger('user_id');
            $table->string('aksi');
            $table->string('entitas');
            $table->unsignedInteger('entitas_id')->nullable();
            $table->dateTime('waktu')->nullable();
            $table->dateTime('created_at')->nullable();
        });

        foreach (['faskes', 'program', 'berita', 'dokumen', 'pengaduan', 'permohonan_sip'] as $tableName) {
            Schema::connection('dinkes_ende')->create($tableName, function (Blueprint $table): void {
                $table->increments('id');
            });
        }

        Schema::connection('dinkes_ende')->table('dokumen', function (Blueprint $table): void {
            $table->unsignedInteger('diunggah_oleh')->nullable();
            $table->string('judul')->nullable();
            $table->string('kategori')->nullable();
            $table->string('format')->nullable();
            $table->unsignedInteger('ukuran_kb')->nullable();
            $table->string('file_url')->nullable();
            $table->unsignedInteger('jumlah_unduh')->default(0);
            $table->dateTime('deleted_at')->nullable();
            $table->dateTime('created_at')->nullable();
        });

        Schema::connection('dinkes_ende')->table('faskes', function (Blueprint $table): void {
            $table->string('nama')->nullable();
        });
    }

    public function test_guest_is_redirected_to_the_admin_login(): void
    {
        $this->get(route('admin.dashboard'))
            ->assertRedirect(route('admin.login'));
    }

    public function test_active_super_admin_can_sign_in_with_username_and_password(): void
    {
        $user = $this->createUser();

        $this->post(route('admin.login.store'), [
            'username' => 'superadmin',
            'password' => 'correct horse battery',
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($user);
    }

    public function test_inactive_account_cannot_sign_in(): void
    {
        $this->createUser(['aktif' => false]);

        $this->from(route('admin.login'))
            ->post(route('admin.login.store'), [
                'username' => 'superadmin',
                'password' => 'correct horse battery',
            ])
            ->assertRedirect(route('admin.login'))
            ->assertSessionHasErrors('username');

        $this->assertGuest();
    }

    public function test_staff_can_sign_in_but_cannot_open_super_admin_modules(): void
    {
        $staff = $this->createUser(['role' => 'editor_konten']);

        $this->post(route('admin.login.store'), [
            'username' => 'superadmin',
            'password' => 'correct horse battery',
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($staff);
        $this->get(route('admin.resources.index', ['resource' => 'users']))->assertForbidden();
    }

    public function test_super_admin_can_open_dashboard_and_manage_navigation(): void
    {
        $this->actingAs($this->createUser())
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Dashboard Admin')
            ->assertSee('Pengguna')
            ->assertSee('Fasilitas Kesehatan');
    }

    public function test_super_admin_can_create_a_staff_account_with_a_hashed_password(): void
    {
        $this->actingAs($this->createUser())
            ->post(route('admin.resources.store', ['resource' => 'users']), [
                'username' => 'staff1',
                'nama' => 'Petugas Uji',
                'email' => 'staff@example.test',
                'password' => 'secure staff password',
                'role' => 'editor_konten',
                'faskes_id' => '',
                'aktif' => '1',
            ])
            ->assertRedirect(route('admin.resources.index', ['resource' => 'users']));

        $storedPassword = DB::connection('dinkes_ende')
            ->table('users')
            ->where('username', 'staff1')
            ->value('password_hash');

        $this->assertIsString($storedPassword);
        $this->assertTrue(Hash::check('secure staff password', $storedPassword));
        $this->assertDatabaseCount('audit_log', 1, 'dinkes_ende');
    }

    public function test_admin_faskes_account_requires_a_valid_facility(): void
    {
        $this->actingAs($this->createUser())
            ->from(route('admin.resources.create', ['resource' => 'users']))
            ->post(route('admin.resources.store', ['resource' => 'users']), [
                'username' => 'facility-admin',
                'nama' => 'Admin Fasilitas',
                'email' => 'facility-admin@example.test',
                'password' => 'secure facility password',
                'role' => 'admin_faskes',
                'faskes_id' => '',
                'aktif' => '1',
            ])
            ->assertRedirect(route('admin.resources.create', ['resource' => 'users']))
            ->assertSessionHasErrors('faskes_id');

        $this->assertDatabaseMissing('users', ['username' => 'facility-admin'], 'dinkes_ende');
        $this->assertDatabaseCount('audit_log', 0, 'dinkes_ende');
    }

    public function test_admin_faskes_account_can_be_assigned_to_an_existing_facility(): void
    {
        $user = $this->createUser();
        $facilityId = DB::connection('dinkes_ende')->table('faskes')->insertGetId([
            'nama' => 'Puskesmas Ende',
        ]);

        $this->actingAs($user)
            ->post(route('admin.resources.store', ['resource' => 'users']), [
                'username' => 'facility-admin',
                'nama' => 'Admin Fasilitas',
                'email' => 'facility-admin@example.test',
                'password' => 'secure facility password',
                'role' => 'admin_faskes',
                'faskes_id' => $facilityId,
                'aktif' => '1',
            ])
            ->assertRedirect(route('admin.resources.index', ['resource' => 'users']));

        $this->assertDatabaseHas('users', [
            'username' => 'facility-admin',
            'role' => 'admin_faskes',
            'faskes_id' => $facilityId,
        ], 'dinkes_ende');
        $this->assertDatabaseCount('audit_log', 1, 'dinkes_ende');
    }

    public function test_replacing_a_document_deletes_the_previous_private_file(): void
    {
        Storage::fake('local');
        $user = $this->createUser();
        Storage::disk('local')->put('admin/documents/old.pdf', 'old document');
        $documentId = DB::connection('dinkes_ende')->table('dokumen')->insertGetId([
            'diunggah_oleh' => $user->id,
            'judul' => 'Panduan lama',
            'format' => 'pdf',
            'file_url' => 'admin/documents/old.pdf',
            'created_at' => now(),
        ]);

        $this->actingAs($user)
            ->put(route('admin.resources.update', ['resource' => 'dokumen', 'id' => $documentId]), [
                'judul' => 'Panduan terbaru',
                'format' => 'pdf',
                'file_url' => UploadedFile::fake()->create('new.pdf', 10, 'application/pdf'),
            ])
            ->assertRedirect(route('admin.resources.index', ['resource' => 'dokumen']));

        $newFilePath = DB::connection('dinkes_ende')
            ->table('dokumen')
            ->where('id', $documentId)
            ->value('file_url');

        Storage::disk('local')->assertMissing('admin/documents/old.pdf');
        Storage::disk('local')->assertExists($newFilePath);
        $this->assertDatabaseHas('dokumen', [
            'id' => $documentId,
            'judul' => 'Panduan terbaru',
        ], 'dinkes_ende');
        $this->assertDatabaseCount('audit_log', 1, 'dinkes_ende');
    }

    public function test_deleting_a_document_deletes_its_private_file(): void
    {
        Storage::fake('local');
        $user = $this->createUser();
        Storage::disk('local')->put('admin/documents/to-delete.pdf', 'document');
        $documentId = DB::connection('dinkes_ende')->table('dokumen')->insertGetId([
            'diunggah_oleh' => $user->id,
            'judul' => 'Dokumen uji',
            'format' => 'pdf',
            'file_url' => 'admin/documents/to-delete.pdf',
            'created_at' => now(),
        ]);

        $this->actingAs($user)
            ->delete(route('admin.resources.destroy', ['resource' => 'dokumen', 'id' => $documentId]))
            ->assertRedirect(route('admin.resources.index', ['resource' => 'dokumen']));

        Storage::disk('local')->assertMissing('admin/documents/to-delete.pdf');
        $this->assertDatabaseMissing('dokumen', ['id' => $documentId], 'dinkes_ende');
        $this->assertDatabaseCount('audit_log', 1, 'dinkes_ende');
    }

    /**
     * @param  array<string, mixed>  $attributes
     */
    private function createUser(array $attributes = []): User
    {
        return User::query()->create(array_merge([
            'username' => 'superadmin',
            'nama' => 'Super Admin',
            'email' => 'superadmin@example.test',
            'password_hash' => 'correct horse battery',
            'role' => 'super_admin',
            'aktif' => true,
        ], $attributes));
    }
}
