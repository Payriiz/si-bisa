<?php

namespace App\Http\Controllers;

use App\Models\KamusIsyarat;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;

class KamusAdminController extends Controller
{
    /**
     * GET /api/kamus
     * Daftar seluruh aset isyarat (admin)
     */
    public function index(): JsonResponse
    {
        $rows = KamusIsyarat::with('kategori')
            ->orderBy('kata_dasar')
            ->get();

        return response()->json($rows);
    }

    /**
     * POST /api/kamus
     * Tambah aset isyarat
     */
    public function store(Request $r): JsonResponse
    {
        $r->validate([
            'kata_dasar' => 'required|string|max:100|unique:kamus_isyarat,kata_dasar',
            'kategori_id' => 'nullable|exists:kategori_isyarat,id',
            'media' => 'required|file|mimes:gif,png,jpg,jpeg,mp4,webm|max:4096', // maks 4 MB (batas Vercel) -> 422
            'durasi_ms' => 'nullable|integer|min:500|max:10000',
        ]);

        $file = $r->file('media');
        $path = $this->storeMediaFile($file);

        $kamus = KamusIsyarat::create([
            'kategori_id' => $r->kategori_id,
            'kata_dasar' => mb_strtolower($r->kata_dasar),
            'tipe_media' => $this->detectMediaType($file->extension()),
            'url_media' => $path,
            'durasi_ms' => $r->durasi_ms ?? 2000,
            'is_active' => true,
        ]);

        return response()->json([
            'message' => 'Berhasil disimpan',
            'id' => $kamus->id,
        ], 201);
    }

    /**
     * PUT /api/kamus/{id}
     * Ubah aset isyarat
     */
    public function update(Request $r, $id): JsonResponse
    {
        $kamus = KamusIsyarat::find($id);
        abort_unless($kamus, 404, 'Isyarat tidak ditemukan');

        $r->validate([
            'kata_dasar' => 'nullable|string|max:100|unique:kamus_isyarat,kata_dasar,' . $id,
            'kategori_id' => 'nullable|exists:kategori_isyarat,id',
            'durasi_ms' => 'nullable|integer|min:500|max:10000',
            'is_active' => 'nullable|boolean',
            'media' => 'nullable|file|mimes:gif,png,jpg,jpeg,mp4,webm|max:4096',
        ]);

        $data = $r->only(['kategori_id', 'durasi_ms', 'is_active']);

        if ($r->filled('kata_dasar')) {
            $data['kata_dasar'] = mb_strtolower($r->kata_dasar);
        }

        if ($file = $r->file('media')) {
            $this->deleteLocalMedia($kamus->url_media);
            $data['url_media'] = $this->storeMediaFile($file);
            $data['tipe_media'] = $this->detectMediaType($file->extension());
        }

        if (!empty($data)) {
            $kamus->update($data);
        }

        return response()->json([
            'message' => 'Berhasil diperbarui',
        ]);
    }

    /**
     * DELETE /api/kamus/{id}
     * Hapus aset isyarat
     */
    public function destroy($id): JsonResponse
    {
        $kamus = KamusIsyarat::find($id);
        abort_unless($kamus, 404, 'Isyarat tidak ditemukan');

        $this->deleteLocalMedia($kamus->url_media);

        $kamus->delete();

        return response()->json([
            'message' => 'Berhasil dihapus',
        ]);
    }

    /**
     * Simpan file media ke Cloudinary jika dikonfigurasi, atau ke disk public lokal.
     */
    private function storeMediaFile(UploadedFile $file): string
    {
        $cloudName = env('CLOUDINARY_CLOUD_NAME');
        $apiKey    = env('CLOUDINARY_API_KEY');
        $apiSecret = env('CLOUDINARY_API_SECRET');

        if ($cloudName && $apiKey && $apiSecret) {
            $timestamp = time();
            $folder    = 'sibisa/bisindo';
            $signature = sha1("folder={$folder}&timestamp={$timestamp}{$apiSecret}");

            $response = Http::timeout(60)
                ->attach('file', file_get_contents($file->getRealPath()), $file->getClientOriginalName())
                ->post("https://api.cloudinary.com/v1_1/{$cloudName}/auto/upload", [
                    'api_key'   => $apiKey,
                    'timestamp' => $timestamp,
                    'folder'    => $folder,
                    'signature' => $signature,
                ]);

            if ($response->successful() && $response->json('secure_url')) {
                return $response->json('secure_url');
            }

            abort(502, 'Gagal mengunggah media ke Cloudinary: ' . ($response->json('error.message') ?? $response->status()));
        }

        return $file->store('bisindo', 'public');
    }

    /**
     * Hapus file media lokal jika bukan URL eksternal.
     */
    private function deleteLocalMedia(?string $urlMedia): void
    {
        if (!$urlMedia || str_starts_with($urlMedia, 'http://') || str_starts_with($urlMedia, 'https://')) {
            return;
        }
        if (Storage::disk('public')->exists($urlMedia)) {
            Storage::disk('public')->delete($urlMedia);
        }
    }

    /**
     * Deteksi tipe media berdasarkan ekstensi
     */
    private function detectMediaType(string $ext): string
    {
        $ext = strtolower($ext);
        if ($ext === 'gif') {
            return 'gif';
        }
        if (in_array($ext, ['mp4', 'webm'])) {
            return 'video';
        }
        return 'gambar';
    }
}
