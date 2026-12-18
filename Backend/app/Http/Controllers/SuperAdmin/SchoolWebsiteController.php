<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\School;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SchoolWebsiteController extends Controller
{
    public function templates(): View
    {
        $schools = School::query()
            ->select(['id', 'name', 'website_config'])
            ->orderBy('name')
            ->get()
            ->map(fn (School $school) => [
                'id' => $school->id,
                'name' => $school->name,
                'has_config' => ! empty($school->website_config),
                'template' => data_get($school->website_config, 'template'),
            ])
            ->values();

        return view('super-admin.landing-page.templates', [
            'schools' => $schools,
        ]);
    }

    public function builder(Request $request): View
    {
        $school = $this->resolveSchool($request);

        return view('super-admin.landing-page.builder', [
            'school' => $school,
            'schools' => School::query()->select(['id', 'name'])->orderBy('name')->get(),
            'initialConfig' => $school?->website_config,
            'template' => $request->string('template')->toString(),
            'palette' => $request->string('palette')->toString(),
        ]);
    }

    public function save(Request $request, School $school): JsonResponse
    {
        $validated = $request->validate([
            'config' => ['required', 'array'],
            'config.v' => ['nullable', 'integer'],
            'config.template' => ['required', 'string', 'max:100'],
            'config.palette' => ['required', 'string', 'max:50'],
            'config.published' => ['nullable', 'boolean'],
        ]);

        $config = $request->input('config');
        $school->update(['website_config' => $config]);

        return response()->json([
            'ok' => true,
            'config' => $school->fresh()->website_config,
        ]);
    }

    public function config(School $school): JsonResponse
    {
        return response()->json([
            'school' => [
                'id' => $school->id,
                'name' => $school->name,
                'admin_phone' => $school->admin_phone,
                'admin_email' => $school->admin_email,
            ],
            'config' => $school->website_config,
        ]);
    }

    public function preview(Request $request): View
    {
        $school = $this->resolveSchool($request);

        return view('super-admin.landing-page.preview', [
            'school' => $school,
            'config' => $school?->website_config,
            'template' => $request->string('template', 'modern_campus')->toString(),
            'palette' => $request->string('palette', 'ocean')->toString(),
            'builder' => $request->boolean('builder'),
            'preview' => $request->boolean('preview', ! $school),
        ]);
    }

    private function resolveSchool(Request $request): ?School
    {
        $schoolId = $request->query('school');

        if (! $schoolId) {
            return null;
        }

        return School::query()->find($schoolId);
    }
}
