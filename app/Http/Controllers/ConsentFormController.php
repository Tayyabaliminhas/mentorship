<?php

namespace App\Http\Controllers;

use App\Models\consentForm;
use App\Http\Requests\StoreconsentFormRequest;
use App\Http\Requests\UpdateconsentFormRequest;
use Illuminate\Http\Request;
use App\Helpers\Settings;
use Carbon\Carbon;


class ConsentFormController extends Controller
{
    /**
     * Display a listing of the resource.
     */
public function index(Request $request)
{
    $query = consentForm::with('mentorshipProgram');

    if ($request->filled('search')) {
        $search = $request->input('search');
        $query->where('title', 'like', "%{$search}%");
    }

    if ($request->filled('sortField')) {
        $direction = $request->input('sortOrder') == 1 ? 'asc' : 'desc';
        $query->orderBy($request->input('sortField'), $direction);
    } else {
        $query->orderByDesc('created_at');
    }

    $perPage = $request->input('per_page', 10);
    $paginated = $query->paginate($perPage);

    $formatted = $paginated->getCollection()->map(function ($consent) {
        return [
            'id' => $consent->id,
            'title' => $consent->title,
            'mentorship_program_id' => $consent->mentorship_program_id,
            'mentorship_program' => $consent->mentorshipProgram
                ? [
                    'id' => $consent->mentorshipProgram->id,
                    'name' => $consent->mentorshipProgram->name,
                ]
                : null,
            'from_date' => $consent->from_date,
            'to_date' => $consent->to_date,
            'selected_classes' => $consent->selected_classes ?? [],
            'selected_students' => $consent->selected_students ?? [],
        ];
    });

    $paginated->setCollection($formatted);

    return response()->json($paginated);
}

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreconsentFormRequest $request)
    {
        $consentForm = consentForm::create($request->validated());

        return response()->json([
            'message' => 'Consent Form created successfully',
            'data' => $consentForm->load('mentorshipProgram'),
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(consentForm $consentForm)
    {
        return response()->json($consentForm->load('mentorshipProgram'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateconsentFormRequest $request, consentForm $consentForm)
    {
        $consentForm->update($request->validated());

        return response()->json([
            'message' => 'Consent Form updated successfully',
            'data' => $consentForm->load('mentorshipProgram'),
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(consentForm $consentForm)
    {
        $consentForm->delete();

        return response()->json([
            'message' => 'Consent Form deleted successfully',
        ], 204);
    }
}
