<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Project;
use App\Models\Message;

class AdminController extends Controller
{
    /* =====================
        DASHBOARD
    ===================== */
    public function dashboard()
    {
        $projects = Project::latest()->get();
        $messages = Message::latest()->get();

        return view('admin.dashboard', compact('projects', 'messages'));
    }

    /* =====================
        PROJECTS
    ===================== */
    public function index()
    {
        $projects = Project::latest()->get();

        return view('admin.projects.index', compact('projects'));
    }

    public function create()
    {
        return view('admin.projects.create');
    }

    public function store(Request $request)
    {
        Project::create($request->all());

        return redirect()->route('admin.projects');
    }

    public function edit($id)
    {
        $project = Project::findOrFail($id);

        return view('admin.projects.edit', compact('project'));
    }

    public function update(Request $request, $id)
    {
        $project = Project::findOrFail($id);
        $project->update($request->all());

        return redirect()->route('admin.projects');
    }

    public function destroy($id)
    {
        Project::findOrFail($id)->delete();

        return redirect()->route('admin.projects');
    }

    /* =====================
        MESSAGES
    ===================== */
    public function messages()
    {
        $messages = Message::latest()->get();

        return view('admin.messages', compact('messages'));
    }
}