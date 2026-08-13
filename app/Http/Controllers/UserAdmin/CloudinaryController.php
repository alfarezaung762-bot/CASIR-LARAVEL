<?php

namespace App\Http\Controllers\UserAdmin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Auth;

class CloudinaryController extends Controller
{
    /**
     * Upload foto ke Cloudinary via signed upload (server-side).
     * Menerima base64 image dari frontend (sudah di-crop 1:1).
     * Mengembalikan secure_url untuk disimpan ke database.
     */
    public function upload(Request $request)
    {
        // Hanya admin yang bisa upload
        if (!Auth::guard('web')->check()) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }

        $request->validate([
            'image' => 'required|string', // base64 encoded image
        ]);

        $cloudName = config('cloudinary.cloud_name');
        $apiKey    = config('cloudinary.api_key');
        $apiSecret = config('cloudinary.api_secret');

        if (!$cloudName || !$apiKey || !$apiSecret) {
            return response()->json([
                'success' => false,
                'message' => 'Cloudinary belum dikonfigurasi. Cek file .env.'
            ], 500);
        }

        $timestamp = time();
        $folder = 'casir/menu';

        // Generate signature untuk signed upload
        $paramsToSign = [
            'folder'    => $folder,
            'timestamp' => $timestamp,
        ];

        // Sort params alphabetically & create signature string
        ksort($paramsToSign);
        $signatureString = '';
        foreach ($paramsToSign as $key => $value) {
            $signatureString .= $key . '=' . $value . '&';
        }
        $signatureString = rtrim($signatureString, '&') . $apiSecret;
        $signature = sha1($signatureString);

        try {
            $response = Http::timeout(30)->asMultipart()->post(
                "https://api.cloudinary.com/v1_1/{$cloudName}/image/upload",
                [
                    ['name' => 'file',      'contents' => $request->image],
                    ['name' => 'api_key',   'contents' => $apiKey],
                    ['name' => 'timestamp', 'contents' => (string) $timestamp],
                    ['name' => 'signature', 'contents' => $signature],
                    ['name' => 'folder',    'contents' => $folder],
                ]
            );

            if ($response->successful()) {
                $data = $response->json();
                return response()->json([
                    'success'    => true,
                    'url'        => $data['secure_url'],
                    'public_id'  => $data['public_id'],
                    'message'    => 'Foto berhasil diupload ke Cloudinary!',
                ]);
            }

            return response()->json([
                'success' => false,
                'message' => 'Gagal upload ke Cloudinary: ' . ($response->json()['error']['message'] ?? 'Unknown error'),
            ], 422);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error koneksi ke Cloudinary: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Hapus foto dari Cloudinary berdasarkan public_id (opsional).
     */
    public function destroy(Request $request)
    {
        if (!Auth::guard('web')->check()) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }

        $request->validate([
            'public_id' => 'required|string',
        ]);

        $cloudName = config('cloudinary.cloud_name');
        $apiKey    = config('cloudinary.api_key');
        $apiSecret = config('cloudinary.api_secret');

        $timestamp = time();
        $publicId  = $request->public_id;

        $signatureString = 'public_id=' . $publicId . '&timestamp=' . $timestamp . $apiSecret;
        $signature = sha1($signatureString);

        try {
            $response = Http::post(
                "https://api.cloudinary.com/v1_1/{$cloudName}/image/destroy",
                [
                    'public_id' => $publicId,
                    'api_key'   => $apiKey,
                    'timestamp' => $timestamp,
                    'signature' => $signature,
                ]
            );

            return response()->json([
                'success' => $response->successful(),
                'message' => $response->successful() ? 'Foto dihapus.' : 'Gagal menghapus foto.',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage(),
            ], 500);
        }
    }
}
