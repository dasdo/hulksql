<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Group;
use App\Models\User;
use App\Models\Challenge;
use Inertia\Inertia;
use Illuminate\Support\Str;

class TeacherController extends Controller
{
    public function index()
    {
        $groups = Group::withCount('users')->where('is_archived', false)->get();
        
        $students = User::where('role', 'student')
            ->whereHas('group', function ($query) {
                $query->where('is_archived', false);
            })
            ->orWhereNull('group_id')
            ->where('role', 'student') // Repetir 'role' porque orWhereNull puede traer teachers
            ->with(['group', 'progress.challenge'])
            ->get();
            
        $totalChallenges = Challenge::count();

        return Inertia::render('Teacher/Dashboard', [
            'groups' => $groups,
            'students' => $students,
            'totalChallenges' => $totalChallenges,
        ]);
    }

    public function storeGroup(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:groups,name',
        ]);

        Group::create([
            'name' => $request->name,
            'invite_code' => Str::random(8),
        ]);

        return back()->with('success', 'Grupo creado exitosamente.');
    }

    public function assignStudent(Request $request)
    {
        $request->validate([
            'student_id' => 'required|exists:users,id',
            'group_id' => 'nullable|exists:groups,id',
        ]);

        $student = User::where('id', $request->student_id)->where('role', 'student')->firstOrFail();
        $student->group_id = $request->group_id;
        $student->save();

        return back()->with('success', 'Estudiante asignado al grupo.');
    }

    public function archiveGroup(Group $group)
    {
        $group->is_archived = true;
        $group->save();

        return back()->with('success', 'Grupo archivado. Los estudiantes ya no tendrán acceso.');
    }
}
