<?php

namespace App\Http\Controllers;

use App\Http\Resources\StudentResource;
use App\Models\Student;
use App\Services\CloudinaryService;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;
use Illuminate\Validation\Rule;

class StudentController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'faculty' => ['nullable', Rule::in(Student::FACULTIES)],
            'sort' => ['nullable', Rule::in(['featured', 'name'])],
            'per_page' => ['nullable', 'integer', 'min:1', 'max:50'],
        ]);

        $query = Student::query()->filter($filters);
        $query = ($filters['sort'] ?? 'featured') === 'name'
            ? $query->orderBy('name')->orderBy('id')
            : $query->orderByDesc('featured')->orderBy('id');

        return StudentResource::collection(
            $query->paginate($filters['per_page'] ?? 6)->withQueryString()
        );
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate($this->rules('required'));
        $student = Student::create($this->toColumns($data));

        return (new StudentResource($student))->response()->setStatusCode(201);
    }

    public function show(Student $student): StudentResource
    {
        return new StudentResource($student);
    }

    public function update(Request $request, Student $student): StudentResource
    {
        $presence = $request->isMethod('put') ? 'required' : 'sometimes';
        $data = $request->validate($this->rules($presence));
        $student->update($this->toColumns($data));

        return new StudentResource($student);
    }

    public function destroy(Student $student, CloudinaryService $cloudinary): Response
    {
        if ($student->photo_public_id) {
            $cloudinary->delete($student->photo_public_id);
        }

        $student->delete();
        return response()->noContent();
    }

    public function uploadPhoto(Request $request, Student $student, CloudinaryService $cloudinary): JsonResponse|StudentResource
    {
        $request->validate([
            'photo' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        try {
            $result = $cloudinary->upload($request->file('photo'));
        } catch (RequestException|ConnectionException $e) {
            report($e);
            return response()->json(['message' => 'The image service failed. Check your CLOUDINARY_* configuration.'], 502);
        }

        $oldPublicId = $student->photo_public_id;
        $student->update([
            'photo' => $result['secure_url'],
            'photo_public_id' => $result['public_id'],
        ]);

        if ($oldPublicId) {
            $cloudinary->delete($oldPublicId);
        }

        return new StudentResource($student);
    }

    private function rules(string $presence): array
    {
        return [
            'name' => [$presence, 'string', 'max:100'],
            'faculty' => [$presence, Rule::in(Student::FACULTIES)],
            'classYear' => [$presence, 'integer', 'between:2020,2040'],
            'quote' => [$presence, 'string', 'max:160'],
            'featured' => ['sometimes', 'boolean'],
        ];
    }

    private function toColumns(array $data): array
    {
        if (array_key_exists('classYear', $data)) {
            $data['class_year'] = $data['classYear'];
            unset($data['classYear']);
        }

        return $data;
    }
}
