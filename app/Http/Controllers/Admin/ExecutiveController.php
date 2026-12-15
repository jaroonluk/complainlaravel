<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\EofficeDirectory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;
use Throwable;

class ExecutiveController extends Controller
{
    public function act(string $username, EofficeDirectory $directory)
    {
        $username = trim($username);
        $person = $directory->userByUsername($username);
        if ($person === null || $directory->executiveUsingUsername($username) === null) {
            abort(404);
        }

        session([
            'executive_userid' => (string) $person->username,
            'executive_impersonator' => Auth::guard('portal')->id(),
            'executive_impersonator_name' => $directory->displayName($person) ?: (string) $person->username,
            'executive_impersonator_email' => strtolower(trim((string) ($person->email ?? ''))),
        ]);

        return redirect()->route('staff.home');
    }

    public function stopActing()
    {
        session()->forget([
            'executive_userid',
            'executive_impersonator',
            'executive_impersonator_name',
            'executive_impersonator_email',
        ]);

        return redirect()->route('admin.executives.index');
    }

    public function index(EofficeDirectory $directory)
    {
        try {
            $posts = $directory->executivePosts();
            $unavailable = false;
        } catch (Throwable $exception) {
            report($exception);
            $posts = [];
            $unavailable = true;
        }

        foreach ($posts as $post) {
            $post->person_name = $directory->displayName($post) ?: 'ไม่พบบุคลากรคนนี้';
        }

        return view('admin.executives.index', [
            'groups' => $this->groups($posts),
            'unavailable' => $unavailable,
        ]);
    }

    public function create(EofficeDirectory $directory)
    {
        return view('admin.executives.form', [
            'post' => null,
            'ranks' => EofficeDirectory::ranks(),
            'people' => $this->people($directory),
        ]);
    }

    public function store(Request $request, EofficeDirectory $directory)
    {
        $data = $this->validated($request);
        $error = $this->assignmentError($directory, $data, null);
        if ($error !== null) {
            return back()->withInput()->withErrors($error);
        }

        try {
            $directory->saveExecutive(null, (int) $data['ext_id'], $data['position'], $data['username']);
        } catch (Throwable $exception) {
            report($exception);

            return back()->withInput()->withErrors([
                'position' => 'บันทึกไม่สำเร็จ กรุณาลองอีกครั้ง',
            ]);
        }

        return redirect()->route('admin.executives.index')->with('status', 'เพิ่มตำแหน่งผู้บริหารแล้ว');
    }

    public function edit(int $executive, EofficeDirectory $directory)
    {
        $post = $directory->executivePost($executive);
        if ($post === null) {
            abort(404);
        }

        return view('admin.executives.form', [
            'post' => $post,
            'ranks' => EofficeDirectory::ranks(),
            'people' => $this->people($directory),
        ]);
    }

    public function update(Request $request, int $executive, EofficeDirectory $directory)
    {
        if ($directory->executivePost($executive) === null) {
            abort(404);
        }

        $data = $this->validated($request);
        $error = $this->assignmentError($directory, $data, $executive);
        if ($error !== null) {
            return back()->withInput()->withErrors($error);
        }

        try {
            $directory->saveExecutive($executive, (int) $data['ext_id'], $data['position'], $data['username']);
        } catch (HttpExceptionInterface $exception) {
            throw $exception;
        } catch (Throwable $exception) {
            report($exception);

            return back()->withInput()->withErrors([
                'position' => 'บันทึกไม่สำเร็จ กรุณาลองอีกครั้ง',
            ]);
        }

        return redirect()->route('admin.executives.index')->with('status', 'แก้ไขตำแหน่งผู้บริหารแล้ว');
    }

    public function destroy(int $executive, EofficeDirectory $directory)
    {
        try {
            $directory->deleteExecutive($executive);
        } catch (HttpExceptionInterface $exception) {
            throw $exception;
        } catch (Throwable $exception) {
            report($exception);

            return back()->withErrors([
                'executive' => 'ลบตำแหน่งไม่สำเร็จ กรุณาลองอีกครั้ง',
            ]);
        }

        return redirect()->route('admin.executives.index')->with('status', 'ลบตำแหน่งผู้บริหารแล้ว');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'ext_id' => ['required', 'integer', Rule::in(array_keys(EofficeDirectory::ranks()))],
            'position' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'max:100'],
        ], [
            'ext_id.required' => 'กรุณาเลือกกลุ่มตำแหน่ง',
            'ext_id.in' => 'กรุณาเลือกกลุ่มตำแหน่ง',
            'position.required' => 'กรุณากรอกชื่อตำแหน่ง',
            'username.required' => 'กรุณาเลือกบุคลากร',
        ]);
        $data['position'] = trim($data['position']);
        $data['username'] = trim($data['username']);

        if ($data['position'] === '') {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'position' => 'กรุณากรอกชื่อตำแหน่ง',
            ]);
        }

        return $data;
    }

    private function assignmentError(EofficeDirectory $directory, array $data, ?int $exceptId): ?array
    {
        if (! $directory->personnelExists($data['username'])) {
            return ['username' => 'กรุณาเลือกบุคลากรจากรายชื่อ'];
        }

        $samePerson = $directory->executiveUsingUsername($data['username'], $exceptId);
        if ($samePerson !== null) {
            return ['username' => 'บุคลากรคนนี้ดำรงตำแหน่ง '.$samePerson->position.' อยู่แล้ว'];
        }

        if ($directory->executiveUsingPosition($data['position'], $exceptId) !== null) {
            return ['position' => 'มีชื่อตำแหน่งนี้อยู่แล้ว'];
        }

        return null;
    }

    private function people(EofficeDirectory $directory): array
    {
        $people = [];
        foreach ($directory->personnelChoices() as $person) {
            $label = $directory->personnelLabel($person);
            if ($label === '') {
                continue;
            }
            $people[] = [
                'username' => (string) $person->username,
                'label' => $label,
            ];
        }

        return $people;
    }

    private function groups(array $posts): array
    {
        $groups = [];
        foreach (EofficeDirectory::ranks() as $extId => $label) {
            $groups[$extId] = [
                'label' => $label,
                'posts' => [],
            ];
        }

        foreach ($posts as $post) {
            $extId = (int) $post->extID;
            if (! isset($groups[$extId])) {
                $groups[$extId] = [
                    'label' => 'กลุ่มอื่น',
                    'posts' => [],
                ];
            }
            $groups[$extId]['posts'][] = $post;
        }

        return $groups;
    }
}
