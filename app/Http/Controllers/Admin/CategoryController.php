<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Complaint;
use App\Models\ComplaintCategory;
use App\Services\EofficeDirectory;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index(EofficeDirectory $directory)
    {
        $categories = ComplaintCategory::query()->orderBy('id')->get();
        $usernames = $categories
            ->flatMap(fn (ComplaintCategory $category) => $this->usernames($category))
            ->all();

        return view('admin.categories.index', [
            'categories' => $categories,
            'executiveNames' => $directory->namesForUsernames($usernames),
        ]);
    }

    public function create(EofficeDirectory $directory)
    {
        return view('admin.categories.form', [
            'category' => new ComplaintCategory,
            'executives' => $directory->executives(),
            'selected' => [],
        ]);
    }

    public function store(Request $request, EofficeDirectory $directory)
    {
        $data = $this->validated($request);
        ComplaintCategory::query()->create([
            'title_name' => $data['title_name'],
            'user_ex' => $this->responsible($request, $directory),
        ]);

        return redirect()->route('admin.categories.index')->with('status', 'เพิ่มประเภทข้อร้องเรียนแล้ว');
    }

    public function edit(ComplaintCategory $category, EofficeDirectory $directory)
    {
        return view('admin.categories.form', [
            'category' => $category,
            'executives' => $directory->executives(),
            'selected' => $this->usernames($category),
        ]);
    }

    public function update(Request $request, ComplaintCategory $category, EofficeDirectory $directory)
    {
        $data = $this->validated($request);
        $category->fill([
            'title_name' => $data['title_name'],
            'user_ex' => $this->responsible($request, $directory),
        ])->save();

        return redirect()->route('admin.categories.index')->with('status', 'แก้ไขประเภทข้อร้องเรียนแล้ว');
    }

    public function destroy(ComplaintCategory $category)
    {
        if (Complaint::query()->where('cat_id', $category->id)->exists()) {
            return back()->withErrors(['category' => 'หมวดนี้มีข้อร้องเรียนอยู่แล้ว จึงลบไม่ได้']);
        }

        $category->delete();

        return redirect()->route('admin.categories.index')->with('status', 'ลบประเภทข้อร้องเรียนแล้ว');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'title_name' => ['required', 'string', 'max:255'],
            'user_ex' => ['nullable', 'string', 'max:255'],
            'executives' => ['nullable', 'array'],
            'executives.*' => ['string', 'max:50'],
        ], [
            'title_name.required' => 'กรุณากรอกชื่อประเภทข้อร้องเรียน',
        ]);
    }

    private function usernames(ComplaintCategory $category): array
    {
        return array_values(array_filter(array_map(
            'trim',
            explode(',', (string) $category->user_ex)
        )));
    }

    private function responsible(Request $request, EofficeDirectory $directory): string
    {
        if ($directory->executives() !== []) {
            return implode(',', array_filter($request->input('executives', [])));
        }

        return trim((string) $request->input('user_ex', ''));
    }
}
