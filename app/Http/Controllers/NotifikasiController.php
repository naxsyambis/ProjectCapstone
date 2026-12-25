<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class NotifikasiController extends Controller
{
    public function pengaturan(Request $request): JsonResponse
    {
        return response()->json($request->user()->notifPrefs());
    }

    public function simpanPengaturan(Request $request): JsonResponse
    {
        $data = $request->validate([
            'channels'            => ['required', 'array'],
            'channels.email'      => ['required', 'boolean'],
            'channels.app'        => ['required', 'boolean'],
            'channels.push'       => ['required', 'boolean'],
            'topics'              => ['required', 'array'],
            'topics.misi'         => ['required', 'boolean'],
            'topics.belajar'      => ['required', 'boolean'],
            'topics.screening'    => ['required', 'boolean'],
            'topics.laporan'      => ['required', 'boolean'],
            'topics.pengumuman'   => ['required', 'boolean'],
        ]);

        $user = $request->user();
        $user->update(['pengaturan_notifikasi' => $data]);

        return response()->json($user->fresh()->notifPrefs());
    }

    public function index(Request $request): JsonResponse
    {
        $user = $request->user();

        $items = $user->notifications()->latest()->limit(20)->get()->map(fn ($n) => [
            'id'         => $n->id,
            'judul'      => $n->data['judul'] ?? '',
            'pesan'      => $n->data['pesan'] ?? '',
            'path'       => $n->data['path'] ?? '/dashboard',
            'read'       => $n->read_at !== null,
            'created_at' => $n->created_at,
        ]);

        return response()->json([
            'unread' => $user->unreadNotifications()->count(),
            'items'  => $items,
        ]);
    }

    public function baca(Request $request, string $id): JsonResponse
    {
        $request->user()->notifications()->where('id', $id)->first()?->markAsRead();

        return response()->json(['ok' => true]);
    }

    public function bacaSemua(Request $request): JsonResponse
    {
        $request->user()->unreadNotifications->markAsRead();

        return response()->json(['ok' => true]);
    }

    public function subscribePush(Request $request): JsonResponse
    {
        $data = $request->validate([
            'endpoint'         => ['required', 'url', 'max:500'],
            'keys'             => ['required', 'array'],
            'keys.p256dh'      => ['required', 'string'],
            'keys.auth'        => ['required', 'string'],
            'content_encoding' => ['nullable', 'string', 'max:50'],
        ]);

        $request->user()->updatePushSubscription(
            $data['endpoint'],
            $data['keys']['p256dh'],
            $data['keys']['auth'],
            $data['content_encoding'] ?? null,
        );

        return response()->json(['ok' => true]);
    }

    public function unsubscribePush(Request $request): JsonResponse
    {
        $data = $request->validate([
            'endpoint' => ['required', 'url', 'max:500'],
        ]);

        $request->user()->deletePushSubscription($data['endpoint']);

        return response()->json(['ok' => true]);
    }
}