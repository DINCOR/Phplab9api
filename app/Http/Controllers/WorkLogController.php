<?php

namespace App\Http\Controllers;


use App\Models\WorkLog;
use App\Http\Requests\WorkLog\StoreWorkLogRequest;
use Illuminate\Http\Request;

class WorkLogController extends Controller
{
    public function index(Request $request)
    {
        return WorkLog::query()
            ->select('id', 'employee_name', 'project_name',
                'task_name', 'started_at', 'finished_at', 'is_office','comment')
            ->when($request->query('employee_name'), function ($query, $employeeName) {
                $query->where('employee_name', $employeeName);
            })->get();
    }




    public function show(WorkLog $workLog)
    {
        return $workLog;
    }

    public function store(StoreWorkLogRequest $request)
    {
        $workLog = WorkLog::create($request->validated());
        return response()->json(['id' => $workLog->id], 201);
    }

    public function update(StoreWorkLogRequest $request, WorkLog $workLog)
    {
        $workLog->update($request->validated());
        return response()->json(['message' => 'Запись обновлена']);
    }

    public function destroy(WorkLog $workLog)
    {
        $workLog->delete();
        return response()->json(['message' => 'Запись удаленна']);
    }

    public function tasks(Request $request)
    {
        $search = $request->query('search');
        $employeeName = $request->query('employee_name');

        return WorkLog::query()
            ->select('project_name', 'task_name')
            ->when($employeeName, function ($query, $employeeName) {
                $query->where('employee_name', $employeeName);
            })
            ->when($search, function ($query, $search) {
                $query->where('task_name', 'like', "%{$search}%");
            })
            ->distinct()
            ->limit(20)
            ->get();
    }
}
