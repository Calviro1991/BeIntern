<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use PhpOffice\PhpSpreadsheet\IOFactory;
use RuntimeException;
use Spatie\Permission\Models\Role;

class UserImportService
{
    private const MAX_ROWS = 1000;

    /*
    |--------------------------------------------------------------------------
    | 01. Pré-visualização do ficheiro Excel
    |--------------------------------------------------------------------------
    */

    /**
     * Ler e validar o ficheiro Excel.
     *
     * Este método não altera a base de dados.
     */
    public function preview(string $path): array
    {
        if (!is_file($path)) {
            throw new RuntimeException(
                'O ficheiro Excel não foi encontrado.'
            );
        }

        $reader = IOFactory::createReaderForFile($path);

        $reader->setReadDataOnly(true);

        $spreadsheet = $reader->load($path);

        try {

            $sheet = $spreadsheet->getActiveSheet();

            if ($sheet->getHighestRow() > self::MAX_ROWS + 1) {
                throw new RuntimeException(
                    'O Excel excede o limite de 1000 colaboradores.'
                );
            }

            $rows = $sheet->toArray(
                null,
                false,
                false,
                false
            );
        } finally {

            $spreadsheet->disconnectWorksheets();
        }

        /*
        |--------------------------------------------------------------------------
        | Validar os cabeçalhos
        |--------------------------------------------------------------------------
        */

        $headers = array_map(
            fn($value) => mb_strtoupper(
                trim((string) $value)
            ),
            array_shift($rows) ?? []
        );

        $required = [
            'NOME',
            'FUNÇÃO',
            'EMAIL INSTITUCIONAL',
        ];

        $indexes = [];

        foreach ($required as $header) {

            $index = array_search(
                $header,
                $headers,
                true
            );

            if ($index === false) {
                throw new RuntimeException(
                    "Coluna obrigatória ausente: {$header}"
                );
            }

            $indexes[$header] = $index;
        }

        /*
        |--------------------------------------------------------------------------
        | Validar os registos
        |--------------------------------------------------------------------------
        */

        $records = [];
        $seen = [];

        foreach ($rows as $index => $row) {

            $line = $index + 2;

            $name = trim(
                (string) ($row[$indexes['NOME']] ?? '')
            );

            $email = mb_strtolower(trim(
                (string) (
                    $row[$indexes['EMAIL INSTITUCIONAL']] ?? ''
                )
            ));

            $jobTitle = trim(
                (string) ($row[$indexes['FUNÇÃO']] ?? '')
            );

            if (
                $name === ''
                && $email === ''
                && $jobTitle === ''
            ) {
                continue;
            }

            if (
                $name === ''
                || mb_strlen($name) > 255
                || !filter_var($email, FILTER_VALIDATE_EMAIL)
                || mb_strlen($email) > 255
                || mb_strlen($jobTitle) > 255
            ) {
                throw new RuntimeException(
                    "Dados inválidos na linha {$line}."
                );
            }

            if (isset($seen[$email])) {

                throw new RuntimeException(
                    "E-mail repetido no Excel: {$email} "
                        . "(linhas {$seen[$email]} e {$line})."
                );
            }

            $seen[$email] = $line;

            $records[] = [
                'line' => $line,
                'name' => $name,
                'email' => $email,
                'job_title' => $jobTitle ?: null,
            ];
        }

        if ($records === []) {
            throw new RuntimeException(
                'O ficheiro não contém colaboradores válidos.'
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Identificar utilizadores existentes
        |--------------------------------------------------------------------------
        */

        $emails = array_column($records, 'email');

        $existingEmails = User::withTrashed()
            ->whereIn('email', $emails)
            ->pluck('email')
            ->map(fn($email) => mb_strtolower($email))
            ->all();

        $existingLookup = array_fill_keys(
            $existingEmails,
            true
        );

        $new = 0;
        $existing = 0;

        foreach ($records as &$record) {

            $record['status'] = isset(
                $existingLookup[$record['email']]
            ) ? 'existing' : 'new';

            if ($record['status'] === 'existing') {
                $existing++;
            } else {
                $new++;
            }
        }

        unset($record);

        return [
            'records' => $records,
            'total' => count($records),
            'new' => $new,
            'existing' => $existing,
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | 02. Importação dos colaboradores
    |--------------------------------------------------------------------------
    */

    /**
     * Importar apenas os colaboradores inexistentes.
     *
     * Os novos utilizadores ficam inactivos e
     * pendentes de preparação das credenciais iniciais.
     *
     * As contas existentes não são modificadas.
     */
    public function import(string $path): array
    {
        $preview = $this->preview($path);

        $role = Role::query()
            ->where('name', 'collaborator')
            ->where('guard_name', 'web')
            ->firstOrFail();

        return DB::transaction(function () use (
            $preview,
            $role
        ) {

            $created = 0;
            $existing = 0;

            foreach ($preview['records'] as $record) {

                /*
                |----------------------------------------------------------
                | Preservar utilizadores existentes
                |----------------------------------------------------------
                */

                $alreadyExists = User::withTrashed()
                    ->where('email', $record['email'])
                    ->exists();

                if ($alreadyExists) {
                    $existing++;
                    continue;
                }

                /*
                |----------------------------------------------------------
                | Preparar a nova conta
                |----------------------------------------------------------
                */

                $user = new User();

                $user->forceFill([
                    'name' => $record['name'],
                    'email' => $record['email'],
                    'job_title' => $record['job_title'],
                    'employee_number' => null,
                    'department_id' => null,
                    'email_verified_at' => null,

                    /*
                    |------------------------------------------------------
                    | Estado inicial da conta
                    |------------------------------------------------------
                    */

                    'is_active' => false,

                    'requires_initial_activation' => true,

                    'must_change_password' => false,

                    'password_changed_at' => null,

                    /*
                    |------------------------------------------------------
                    | Credenciais provisórias
                    |------------------------------------------------------
                    |
                    | O cast "hashed" do modelo User protege
                    | automaticamente a palavra-passe.
                    |
                    | A credencial de primeiro acesso será
                    | preparada durante a primeira activação.
                    |
                    */

                    'password' => Str::random(64),

                    'remember_token' => null,
                ]);

                $user->saveOrFail();

                /*
                |----------------------------------------------------------
                | Atribuir o perfil inicial
                |----------------------------------------------------------
                */

                $user->assignRole($role);

                $created++;
            }

            return [
                'total' => $preview['total'],
                'created' => $created,
                'existing' => $existing,
            ];
        }, 3);
    }
}
