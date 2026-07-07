<?php

namespace App\Http\Controllers;

use App\Models\mentorshipProgram;
use App\Http\Requests\StorementorshipProgramRequest;
use App\Http\Requests\UpdatementorshipProgramRequest;
use Illuminate\Http\Request;
use App\Helpers\Settings;
use Carbon\Carbon;

class MentorshipProgramController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = mentorshipProgram::query();
        $isDropdown = $request->input('dataFor') === 'dropdown';

        // 🔍 Search filter
        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        // 📌 Dropdown (non-paginated) - exclude soft-deleted grades
        if ($isDropdown) {

            $data = $query->get(['id', 'name', 'description']);

            return response()->json(['data' => $data], 200, [], JSON_NUMERIC_CHECK);
        }

        // Filter by soft delete status
        // if ($request->has('filter') && !empty($request->filter)) {
        //     $filter = $request->filter;
        //     if ($filter === 'all') {
        //         // Show all grades including soft-deleted
        //         $query->withTrashed();
        //     } elseif ($filter === 'deleted') {
        //         // Show only soft-deleted grades
        //         $query->onlyTrashed();
        //     } else {
        //         // Default: show all non-deleted grades
        //         $query->withoutTrashed();
        //     }
        // } else {
        //     // Default: show all non-deleted grades
        //     $query->withoutTrashed();
        // }

        // 📌 Sorting
        if ($request->filled('sortField') && $request->filled('sortOrder')) {
            $direction = $request->input('sortOrder') == 1 ? 'asc' : 'desc';
            $query->orderBy($request->input('sortField'), $direction);
        } else {
            $query->orderBy('created_at', 'desc');
        }

        // 📌 Pagination
        $perPage = Settings::perPage();
        $paginated = $query->paginate($perPage);

        // 📌 Transform data
        $formatted = $paginated->getCollection()->map(function ($grade) {
            return [
                'id' => $grade->id,
                'name' => $grade->name,
                'description' => $grade->description,
                'created_at' => Carbon::parse($grade->created_at)->format(Settings::dateTimeFormat()),
                'updated_at' => Carbon::parse($grade->updated_at)->format(Settings::dateTimeFormat()),
                ];
        });

        $paginated->setCollection($formatted);

        return response()->json($paginated, 200, [], JSON_NUMERIC_CHECK);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StorementorshipProgramRequest $request)
    {
        $mentorshipProgram = mentorshipProgram::create($request->validated());
        return response()->json($mentorshipProgram, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(mentorshipProgram $mentorshipProgram)
    {
        //return response()->json($mentorshipProgram);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdatementorshipProgramRequest $request, mentorshipProgram $mentorshipProgram)
    {
        $mentorshipProgram->update($request->validated());
        return response()->json($mentorshipProgram);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(mentorshipProgram $mentorshipProgram)
    {
        $mentorshipProgram->delete();
        return response()->json(null, 204);
    }
}
