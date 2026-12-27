<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\UserImportService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use RuntimeException;
use Throwable;

class UserImportController extends Controller
{
    /**
     * Apresentar a página de importação.
     */
    public function create(Request $request): View
    {
        Gate::authorize('create', User::class);

        return view('users.import');
    }

    /**
     * Validar e pré-visualizar o Excel.
     *
     * Nenhum utilizador é criado nesta etapa.
     */
    public function preview(
        Request $request,
        UserImportService $importService
    ): View|RedirectResponse {
        Gate::authorize('create', User::class);

        $request->validate([
            'file' => [
                'required',
                'file',
                'mimes:xlsx',
                'max:5120',
            ],
        ]);

        // Invalidar uma importação anterior da sessão.
        $previous = $request->session()->pull(
            'users.import'
        );

        if (
            is_array($previous) &&
            isset($previous['path']) &&
            is_string($previous['path']) &&
            Str::startsWith(
                $previous['path'],
                'user-imports/'
            )
        ) {
            Storage::disk('local')->delete(
                $previous['path']
            );
        }

        $file = $request->file('file');

        // Guardar fora do disco público.
        $path = $file->store(
            'user-imports',
            'local'
        );

        if (!$path) {
            throw ValidationException::withMessages([
                'file' => 'Não foi possível guardar o Excel.',
            ]);
        }

        try {
            $preview = $importService->preview(
                Storage::disk('local')->path($path)
            );
        } catch (Throwable $exception) {
            Storage::disk('local')->delete($path);

            report($exception);

            throw ValidationException::withMessages([
                'file' => 'Não foi possível validar o Excel: '
                    . ($exception instanceof RuntimeException
                        ? $exception->getMessage()
                        : 'ficheiro inválido ou incompatível.'),
            ]);
        }

        // Guardar somente a referência privada,
        // associada ao utilizador autenticado.
        $request->session()->put('users.import', [
            'path' => $path,
            'user_id' => $request->user()->getAuthIdentifier(),
            'token' => Str::random(64),
            'created_at' => now()->timestamp,
        ]);

        return view('users.import', [
            'preview' => $preview,
            'importToken' => $request->session()->get(
                'users.import.token'
            ),
        ]);
    }

    /**
     * Confirmação bloqueada até concluirmos
     * a auditoria e as validações de segurança.
     */
    public function confirm(Request $request): RedirectResponse
    {
        Gate::authorize('create', User::class);

        throw ValidationException::withMessages([
            'file' => 'A confirmação da importação ainda não está disponível.',
        ]);
    }
}
