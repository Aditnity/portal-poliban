<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\HandlesMedia;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StudyProgramRequest;
use App\Models\StudyProgram;
use App\Support\Media;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StudyProgramController extends Controller
{
    use HandlesMedia;

    public function index(Request $request): View
    {
        $search = is_string($request->query('q')) ? trim($request->query('q')) : '';
        $query = StudyProgram::query()->orderBy('sort_order')->orderBy('id');

        if ($search !== '') {
            $like = '%'.$search.'%';
            $query->where(function ($builder) use ($like) {
                $builder->whereLike('name', $like)
                    ->orWhereLike('slug', $like)
                    ->orWhereLike('degree', $like)
                    ->orWhereLike('accreditation', $like)
                    ->orWhereLike('description', $like);
            });
        }

        return view('admin.study-programs.index', [
            'programs' => $query->paginate(10)->withQueryString(),
            'search' => $search,
        ]);
    }

    public function create(): View
    {
        $program = new StudyProgram(['is_active' => true, 'sort_order' => 0]);

        return view('admin.study-programs.form', compact('program'));
    }

    public function store(StudyProgramRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $this->applyImageUpload($request, $data, 'image', 'study-programs', null, 'remove_image');
        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);

        StudyProgram::query()->create($data);

        return redirect()->route('admin.study-programs.index')->with('success', 'Program studi berhasil ditambahkan.');
    }

    public function edit(StudyProgram $studyProgram): View
    {
        return view('admin.study-programs.form', ['program' => $studyProgram]);
    }

    public function update(StudyProgramRequest $request, StudyProgram $studyProgram): RedirectResponse
    {
        $data = $request->validated();
        $this->applyImageUpload($request, $data, 'image', 'study-programs', $studyProgram->image, 'remove_image');
        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);

        $studyProgram->update($data);

        return redirect()->route('admin.study-programs.index')->with('success', 'Program studi berhasil diperbarui.');
    }

    public function destroy(StudyProgram $studyProgram): RedirectResponse
    {
        Media::delete($studyProgram->image);
        $studyProgram->delete();

        return redirect()->route('admin.study-programs.index')->with('success', 'Program studi berhasil dihapus.');
    }
}
