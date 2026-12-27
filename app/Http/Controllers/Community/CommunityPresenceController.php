<?php

namespace App\Http\Controllers\Community;

use App\Http\Controllers\Controller;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redis;

class CommunityPresenceController extends Controller
{
    private const KEY = 'beintern:community:presence:v1';

    private const TIMEOUT = 120;

    /**
     * Actualizar a presença de um utilizador autenticado.
     */
    public function heartbeat(Request $request): JsonResponse
    {
        $user = $request->user();

        abort_unless($user, 401);

        abort_if(
            $user->getAttribute('is_active') !== null
            && ! $user->getAttribute('is_active'),
            403
        );

        try {
            $timestamp = now()->timestamp;

            $redis = Redis::connection();

            $redis->zadd(
                self::KEY,
                $timestamp,
                (string) $user->getAuthIdentifier()
            );

            $redis->zremrangebyscore(
                self::KEY,
                '-inf',
                $timestamp - self::TIMEOUT
            );

            $redis->expire(self::KEY, 300);

            return response()->json([
                'online' => true,
            ])->header('Cache-Control', 'no-store');
        } catch (\Exception $exception) {
            report($exception);

            return response()->json([
                'online' => null,
            ], 503);
        }
    }

    /**
     * Apresentar exclusivamente a quantidade de utilizadores online.
     */
    public function count(): JsonResponse
    {
        try {
            $redis = Redis::connection();

            $count = $redis->zcount(
                self::KEY,
                now()->timestamp - self::TIMEOUT,
                '+inf'
            );

            return response()->json([
                'count' => (int) $count,
            ])->header('Cache-Control', 'no-store');
        } catch (\Exception $exception) {
            report($exception);

            return response()->json([
                'count' => null,
            ], 503);
        }
    }
}
