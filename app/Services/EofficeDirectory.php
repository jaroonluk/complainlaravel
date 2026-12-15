<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Throwable;

class EofficeDirectory
{
    public static function ranks(): array
    {
        return [
            2 => 'คณบดี',
            6 => 'รองคณบดี',
            7 => 'ผู้ช่วยคณบดี',
            8 => 'ตำแหน่งอื่น',
        ];
    }

    public function executiveForEmail(string $email): ?object
    {
        $email = strtolower(trim($email));
        $local = strstr($email, '@', true) ?: '';
        if ($email === '' || ! str_ends_with($email, '@kku.ac.th') || $local === '') {
            return null;
        }

        try {
            $rows = DB::connection('eoffice')
                ->table('tbluser_ex as x')
                ->join('tbluser as u', 'x.username', '=', 'u.username')
                ->leftJoin('tbltitle as t', 'u.title', '=', 't.title_id')
                ->where(function ($query) use ($email, $local) {
                    $query->whereRaw('LOWER(TRIM(u.email)) = ?', [$email])
                        ->orWhere('u.username', $local);
                })
                ->get([
                    'x.username',
                    'u.email',
                    'u.fname',
                    'u.lname',
                    't.title_name',
                ]);
        } catch (Throwable $exception) {
            report($exception);

            return null;
        }

        $exact = $rows->first(fn ($row) => strtolower(trim((string) $row->email)) === $email);

        return $exact ?? $rows->first(fn ($row) => (string) $row->username === $local);
    }

    public function executiveUsernamesForEmail(string $email): array
    {
        $email = strtolower(trim($email));
        if ($email === '' || ! str_ends_with($email, '@kku.ac.th')) {
            return [];
        }

        try {
            return DB::connection('eoffice')
                ->table('tbluser_ex as x')
                ->join('tbluser as u', 'x.username', '=', 'u.username')
                ->whereRaw('LOWER(TRIM(u.email)) = ?', [$email])
                ->pluck('x.username')
                ->map(fn ($username) => trim((string) $username))
                ->filter()
                ->unique()
                ->values()
                ->all();
        } catch (Throwable $exception) {
            report($exception);

            return [];
        }
    }

    public function userByUsername(string $username): ?object
    {
        try {
            return DB::connection('eoffice')
                ->table('tbluser as u')
                ->leftJoin('tbltitle as t', 'u.title', '=', 't.title_id')
                ->leftJoin('tbluser_ex as x', 'u.username', '=', 'x.username')
                ->where('u.username', trim($username))
                ->first([
                    'u.username',
                    'u.fname',
                    'u.lname',
                    'u.email',
                    'u.position2',
                    't.title_name',
                    'x.position',
                    'x.extID',
                ]);
        } catch (Throwable $exception) {
            report($exception);

            return null;
        }
    }

    public function executives(): array
    {
        try {
            return DB::connection('eoffice')
                ->table('tbluser_ex as x')
                ->join('tbluser as u', 'x.username', '=', 'u.username')
                ->leftJoin('tbltitle as t', 'u.title', '=', 't.title_id')
                ->orderBy('x.extID')
                ->get([
                    'x.username',
                    'x.position',
                    'x.extID',
                    'u.fname',
                    'u.lname',
                    'u.email',
                    't.title_name',
                ])
                ->all();
        } catch (Throwable $exception) {
            report($exception);

            return [];
        }
    }

    public function namesForUsernames(array $usernames): array
    {
        $usernames = array_values(array_unique(array_filter(array_map(
            fn ($username) => trim((string) $username),
            $usernames
        ))));

        if ($usernames === []) {
            return [];
        }

        try {
            $rows = DB::connection('eoffice')
                ->table('tbluser as u')
                ->leftJoin('tbltitle as t', 'u.title', '=', 't.title_id')
                ->whereIn('u.username', $usernames)
                ->get(['u.username', 'u.fname', 'u.lname', 't.title_name']);
        } catch (Throwable $exception) {
            report($exception);

            return [];
        }

        $names = [];
        foreach ($rows as $row) {
            $names[(string) $row->username] = $this->displayName($row);
        }

        return $names;
    }

    public function displayName(?object $user): string
    {
        if ($user === null) {
            return '';
        }

        return trim(($user->title_name ?? '').($user->fname ?? '').' '.($user->lname ?? ''));
    }

    public function personnelLabel(object $person): string
    {
        $department = trim((string) ($person->department_name ?? ''));
        $name = $this->displayName($person);

        return $department === '' ? $name : $name.' · '.$department;
    }

    public function executivePosts(): array
    {
        return DB::connection('eoffice')
            ->table('tbluser_ex as x')
            ->leftJoin('tbluser as u', 'x.username', '=', 'u.username')
            ->leftJoin('tbltitle as t', 'u.title', '=', 't.title_id')
            ->orderBy('x.extID')
            ->orderBy('x.id')
            ->get([
                'x.id',
                'x.extID',
                'x.username',
                'x.position',
                'u.fname',
                'u.lname',
                't.title_name',
            ])
            ->all();
    }

    public function executivePost(int $id): ?object
    {
        return DB::connection('eoffice')->table('tbluser_ex')->where('id', $id)->first();
    }

    public function personnelChoices(): array
    {
        return DB::connection('eoffice')
            ->table('tbluser as u')
            ->leftJoin('tbltitle as t', 'u.title', '=', 't.title_id')
            ->leftJoin('tbldepartment as d', 'u.department_id', '=', 'd.department_id')
            ->where('u.fname', '<>', '')
            ->orderBy('u.fname')
            ->orderBy('u.lname')
            ->get([
                'u.username',
                'u.fname',
                'u.lname',
                't.title_name',
                'd.department_name',
            ])
            ->all();
    }

    public function personnelExists(string $username): bool
    {
        return DB::connection('eoffice')
            ->table('tbluser')
            ->where('username', $username)
            ->exists();
    }

    public function executiveUsingUsername(string $username, ?int $exceptId = null): ?object
    {
        return DB::connection('eoffice')
            ->table('tbluser_ex')
            ->where('username', $username)
            ->when($exceptId !== null, fn ($query) => $query->where('id', '!=', $exceptId))
            ->first(['id', 'position']);
    }

    public function executiveUsingPosition(string $position, ?int $exceptId = null): ?object
    {
        return DB::connection('eoffice')
            ->table('tbluser_ex')
            ->where('position', $position)
            ->when($exceptId !== null, fn ($query) => $query->where('id', '!=', $exceptId))
            ->first(['id', 'position']);
    }

    public function saveExecutive(?int $id, int $extId, string $position, string $username): void
    {
        $payload = [
            'extID' => $extId,
            'position' => $position,
            'username' => $username,
        ];
        $db = DB::connection('eoffice');

        if ($id === null) {
            $db->table('tbluser_ex')->insert($payload);

            return;
        }

        if (! $db->table('tbluser_ex')->where('id', $id)->exists()) {
            abort(404);
        }

        $db->table('tbluser_ex')->where('id', $id)->update($payload);
    }

    public function deleteExecutive(int $id): void
    {
        $deleted = DB::connection('eoffice')->table('tbluser_ex')->where('id', $id)->delete();

        if ($deleted === 0) {
            abort(404);
        }
    }
}
