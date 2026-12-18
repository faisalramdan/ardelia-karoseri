<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Observers\ActivityLogObserver;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class ProjectController extends Controller
{
    /**
     * Menampilkan daftar Project.
     */
    public function index(Request $request)
    {
        $projectTypes = Project::PROJECT_TYPES;

        $projects = Project::with(['creator', 'updater'])

            // Pencarian
            ->when($request->filled('search'), function ($query) use ($request) {

                $search = $request->search;

                $query->where(function ($q) use ($search) {
                    $q->where('project_code', 'like', "%{$search}%")
                        ->orWhere('project_name', 'like', "%{$search}%");
                });

            })

            // Filter Jenis Project
            ->when(
                is_string($request->project_type) &&
                array_key_exists($request->project_type, $projectTypes),
                function ($query) use ($request) {
                    $query->byType($request->project_type);
                }
            )

            // Filter Status
            ->when(
                in_array($request->status, ['0', '1'], true),
                function ($query) use ($request) {
                    $query->where('status', $request->status === '1');
                }
            )

            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        return view('projects.index', compact(
            'projects',
            'projectTypes'
        ));
    }

    /**
     * Menampilkan form tambah Project.
     */
    public function create()
    {
        $projectTypes = Project::PROJECT_TYPES;

        return view('projects.create', compact('projectTypes'));
    }

    /**
     * Menyimpan Project baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([

            'project_type' => [
                'required',
                'string',
                Rule::in(array_keys(Project::PROJECT_TYPES)),
            ],

            'project_name' => [
                'required',
                'string',
                'max:150',
                'unique:projects,project_name',
            ],

            'description' => [
                'nullable',
                'string',
            ],

        ], [
            'project_type.required' => 'Jenis Project wajib dipilih.',
            'project_type.in' => 'Jenis Project tidak valid.',
            'project_name.required' => 'Nama Project wajib diisi.',
            'project_name.unique' => 'Nama Project sudah digunakan.',
            'project_name.max' => 'Nama Project maksimal 150 karakter.',
        ]);

        DB::transaction(function () use ($validated) {

            // Simpan Project dengan kode sementara
            $project = Project::withoutEvents(function () use ($validated) {

                return Project::create([
                    'project_code' => 'TMP-' . bin2hex(random_bytes(12)),
                    'project_type' => $validated['project_type'],
                    'project_name' => $validated['project_name'],
                    'description' => $validated['description'] ?? null,
                    'status' => true,
                    'created_by' => auth()->id(),
                    'updated_by' => auth()->id(),
                ]);

            });

            // Generate kode Project final
            $project->updateQuietly([
                'project_code' => 'PRJ-' . str_pad(
                    $project->id,
                    4,
                    '0',
                    STR_PAD_LEFT
                ),
            ]);

            // Activity Log setelah kode final terbentuk
            app(ActivityLogObserver::class)->created($project);

        });

        return redirect()
            ->route('projects.index')
            ->with('success', 'Project berhasil ditambahkan.');
    }

    /**
     * Menampilkan detail Project.
     */
    public function show(Project $project)
    {
        $project->load(['creator', 'updater']);

        return view('projects.show', compact('project'));
    }

    /**
     * Menampilkan form edit Project.
     */
    public function edit(Project $project)
    {
        $projectTypes = Project::PROJECT_TYPES;

        return view('projects.edit', compact(
            'project',
            'projectTypes'
        ));
    }

    /**
     * Memperbarui data Project.
     */
    public function update(Request $request, Project $project)
    {
        $validated = $request->validate([

            'project_type' => [
                'required',
                'string',
                Rule::in(array_keys(Project::PROJECT_TYPES)),
            ],

            'project_name' => [
                'required',
                'string',
                'max:150',
                Rule::unique('projects', 'project_name')
                    ->ignore($project->id),
            ],

            'description' => [
                'nullable',
                'string',
            ],

        ], [
            'project_type.required' => 'Jenis Project wajib dipilih.',
            'project_type.in' => 'Jenis Project tidak valid.',
            'project_name.required' => 'Nama Project wajib diisi.',
            'project_name.unique' => 'Nama Project sudah digunakan.',
            'project_name.max' => 'Nama Project maksimal 150 karakter.',
        ]);

        DB::transaction(function () use ($project, $validated) {

            $project->fill($validated);

            // Simpan hanya jika terdapat perubahan
            if ($project->isDirty()) {
                $project->save();
            }

        });

        return redirect()
            ->route('projects.index')
            ->with('success', 'Project berhasil diperbarui.');
    }

    /**
     * Menonaktifkan Project.
     */
    public function destroy(Project $project)
    {
        if (!$project->status) {
            return redirect()
                ->route('projects.index')
                ->with('error', 'Project sudah dalam status tidak aktif.');
        }

        DB::transaction(function () use ($project) {

            $project->update([
                'status' => false,
            ]);

        });

        return redirect()
            ->route('projects.index')
            ->with('success', 'Project berhasil dinonaktifkan.');
    }

    /**
     * Mengaktifkan kembali Project.
     */
    public function activate(Project $project)
    {
        if ($project->status) {
            return redirect()
                ->route('projects.index')
                ->with('error', 'Project sudah dalam status aktif.');
        }

        DB::transaction(function () use ($project) {

            $project->update([
                'status' => true,
            ]);

        });

        return redirect()
            ->route('projects.index')
            ->with('success', 'Project berhasil diaktifkan kembali.');
    }
}