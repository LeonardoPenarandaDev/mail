<?php

namespace Tests\Feature;

use App\Models\Disposition;
use App\Models\Incomingmail;
use App\Models\Outgoingmail;
use App\Models\Type;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Tests\TestCase;

/** Quién puede ver y modificar cada carta. Los datos se deshacen al terminar cada prueba. */
class PermisosTest extends TestCase
{
    use DatabaseTransactions;

    private User $secretaria;
    private User $direccion;
    private User $docente;
    private User $otro;
    private Incomingmail $entrante;
    private Outgoingmail $saliente;
    private Disposition $disposicion;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('local');

        [$this->secretaria, $this->direccion, $this->docente, $this->otro] = array_map(
            fn ($nivel) => User::create(['name' => $nivel, 'username' => 'test-' . Str::random(12), 'password' => 'x', 'level' => $nivel]),
            ['tatausaha', 'kepsek', 'guru', 'humas']
        );
        $tipo = Type::create(['type' => 'prueba'])->id;
        $archivo = 'test-' . Str::random(12) . '.pdf';
        Storage::disk('local')->put('cartas/' . $archivo, "%PDF-1.4\n%%EOF\n");

        $this->entrante = Incomingmail::create(['no_sm' => '1', 'judul_sm' => 'p', 'id_type' => $tipo, 'asal_surat' => 'p',
            'tgl_masuk' => '2026-12-28', 'perihal_sm' => 'p', 'file_sm' => $archivo, 'isi_sm' => 'p',
            'pengirim_sm' => $this->secretaria->id, 'mark' => 'unread']);
        $this->saliente = Outgoingmail::create(['no_sk' => '1', 'judul_sk' => 'p', 'id_type' => $tipo, 'tujuan_surat' => 'p',
            'tgl_keluar' => '2026-12-28', 'perihal_sk' => 'p', 'file_sk' => $archivo, 'isi_sk' => 'p',
            'pengirim_sk' => $this->secretaria->id, 'kepada' => $this->docente->id, 'status' => 'disetujui']);
        $this->disposicion = Disposition::create(['id_sm' => $this->entrante->id, 'kepada' => $this->docente->id,
            'isi_disposisi' => 'p', 'mark' => 'unread']);
    }

    public function test_solo_secretaria_crea_edita_y_borra_cartas(): void
    {
        foreach ([$this->direccion, $this->docente] as $usuario) {
            $this->actingAs($usuario);
            $this->get('/tambah-surat-masuk')->assertForbidden();
            $this->post('/tambah-surat-masuk')->assertForbidden();
            $this->put('/edit-masuk/' . $this->entrante->id)->assertForbidden();
            $this->get('/surat-masuk-hapus/' . $this->entrante->id)->assertForbidden();
            foreach (['/tambah-surat-keluar', '/tambah-surat-keluar-external'] as $ruta) {
                $this->get($ruta)->assertForbidden();
                $this->post($ruta)->assertForbidden();
            }
            $this->put('/edit-keluar/' . $this->saliente->id)->assertForbidden();
            $this->get('/surat-keluar-hapus/' . $this->saliente->id)->assertForbidden();
        }

        $this->actingAs($this->secretaria);
        $this->get('/tambah-surat-masuk')->assertOk();
        $this->get('/tambah-surat-keluar')->assertOk();
        $this->put('/edit-keluar/' . $this->saliente->id, ['no_sk' => '2', 'judul_sk' => 'p', 'id_type' => $this->saliente->id_type,
            'tujuan_surat' => 'p', 'tgl_keluar' => '2026-12-28', 'perihal_sk' => 'p', 'isi_sk' => 'p'])->assertRedirect();
        $this->assertSame('2', $this->saliente->fresh()->no_sk);
        $this->get('/surat-keluar-hapus/' . $this->saliente->id)->assertRedirect();
        $this->get('/surat-masuk-hapus/' . $this->entrante->id)->assertRedirect();
        $this->assertNull($this->saliente->fresh());
        $this->assertNull($this->entrante->fresh());
    }

    public function test_solo_direccion_aprueba_rechaza_y_gestiona_disposiciones(): void
    {
        $id = $this->saliente->id;
        $disposicion = $this->disposicion->id;
        foreach ([$this->secretaria, $this->docente] as $usuario) {
            $this->actingAs($usuario);
            $this->get("/konfirmasi-setuju/$id")->assertForbidden();
            $this->get("/konfirmasi-tolak?id=$id")->assertForbidden();
            $this->post('/konfirmasi-tolak', ['id' => $id])->assertForbidden();
            $this->post('/kirim')->assertForbidden();
            $this->put("/edit-disposisi$disposicion")->assertForbidden();
            $this->get("/disposisi-hapus$disposicion")->assertForbidden();
        }

        $this->actingAs($this->direccion);
        $this->post('/konfirmasi-tolak', ['id' => $id, 'keterangan' => 'no'])->assertRedirect();
        $this->assertSame('ditolak', $this->saliente->fresh()->status);
        $this->get("/konfirmasi-setuju/$id")->assertRedirect();
        $this->assertSame('disetujui', $this->saliente->fresh()->status);
        $this->post('/kirim', ['id_sm' => $this->entrante->id, 'user' => $this->otro->id, 'pesan' => 'p'])->assertRedirect();
        $this->put("/edit-disposisi$disposicion", ['kepada' => $this->docente->id, 'isi_disposisi' => 'q'])->assertRedirect();
        $this->get("/disposisi-hapus$disposicion")->assertRedirect();
        $this->assertNull($this->disposicion->fresh());
    }

    public function test_cada_cuenta_solo_ve_lo_dirigido_a_ella(): void
    {
        $rutas = ['/detail-surat-keluar' . $this->saliente->id, '/open_surat-keluar/' . $this->saliente->file_sk,
            '/open_surat-masuk/' . $this->entrante->file_sm, '/detail-disposisi' . $this->disposicion->id];

        foreach ($rutas as $ruta) {
            foreach ([$this->secretaria, $this->direccion, $this->docente] as $usuario) {
                $this->actingAs($usuario)->get($ruta)->assertOk();
            }
            $this->actingAs($this->otro)->get($ruta)->assertNotFound();
        }

        // Una carta sin aprobar todavía no la ve su destinatario.
        $this->saliente->update(['status' => 'belum']);
        $this->actingAs($this->docente)->get($rutas[0])->assertNotFound();
        $this->get($rutas[1])->assertNotFound();
        $this->get('/detail-surat-masuk' . $this->entrante->id)->assertForbidden();
    }

    public function test_los_informes_solo_incluyen_lo_visible(): void
    {
        foreach ([Incomingmail::class => $this->entrante, Outgoingmail::class => $this->saliente, Disposition::class => $this->disposicion] as $modelo => $fila) {
            $this->assertTrue($modelo::visiblesPara($this->direccion)->whereKey($fila->id)->exists());
            $this->assertSame([$fila->id], $modelo::visiblesPara($this->docente)->pluck('id')->all());
            $this->assertSame([], $modelo::visiblesPara($this->otro)->pluck('id')->all());
        }
        foreach ([$this->secretaria, $this->direccion, $this->otro] as $usuario) {
            foreach (['masuk', 'keluar', 'disposisi'] as $informe) {
                $this->actingAs($usuario)->get("/laporan-$informe-pertanggal/2026-12-01/2026-12-31")->assertOk();
            }
        }
    }

    public function test_paginas_de_cada_nivel(): void
    {
        foreach ([$this->secretaria, $this->direccion, $this->docente] as $usuario) {
            $this->actingAs($usuario);
            foreach (['/dashboard', '/surat-keluar', '/disposisi', '/laporan-masuk'] as $ruta) {
                $this->get($ruta)->assertOk();
            }
            $this->get('/surat-masuk')->assertStatus($usuario->veTodo() ? 200 : 403);
            $this->get('/users-baca')->assertStatus($usuario->level === 'tatausaha' ? 200 : 403);
        }
    }

    public function test_una_carta_incompleta_muestra_errores_y_no_se_guarda(): void
    {
        $this->actingAs($this->secretaria);
        foreach (['/tambah-surat-masuk', '/tambah-surat-keluar', '/tambah-surat-keluar-external'] as $ruta) {
            $this->from($ruta)->post($ruta, [])->assertRedirect($ruta)->assertSessionHasErrors('tipe');
            $this->get($ruta)->assertOk()->assertSee('El campo tipo de carta es obligatorio.');
        }

        $datos = ['no_surat' => '7', 'judul_suratkeluar' => 'p', 'tipe' => $this->saliente->id_type, 'tujuan_suratkeluar' => 'p',
            'tgl_keluar' => '2026-12-28', 'perihal_suratkeluar' => 'externa', 'isi_keluar' => 'p',
            'kepada_keluar_external' => 'a@example.com',
            'file_sk' => \Illuminate\Http\UploadedFile::fake()->createWithContent('p.pdf', "%PDF-1.4\n%%EOF\n")];
        $this->post('/tambah-surat-keluar-external', $datos)->assertSessionHasNoErrors()->assertRedirect('/surat-keluar');
        $this->assertTrue(Outgoingmail::where('perihal_sk', 'externa')->where('kepada_external', 'a@example.com')->exists());
    }

    public function test_sin_tipos_de_carta_se_avisa(): void
    {
        Type::query()->delete();
        $this->actingAs($this->secretaria)->get('/tambah-surat-keluar-external')->assertOk()->assertSee('Todavía no hay tipos de carta');
    }
}
