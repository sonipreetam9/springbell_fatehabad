<?php

namespace App\Http\Controllers;

use App\Models\RankStudentModel;
use Illuminate\Http\Request;

class AdminRankStudentController extends Controller
{

    public function AdminIndex()
    {
        $data = RankStudentModel::orderBy('id', 'DESC')->get();
        return view('admin.add_rank_student', compact('data'));
    }

    public function AdminAddRankStudent(request $request)
    {

        $request->validate([
            'type' => 'required',
            'title' => 'required',
            'percentage' => 'nullable',
            'class' => 'required',
            'image' => 'required',
            'description' => 'nullable'
        ]);

        $file = $request->file('image');
        $filename = rand() . '-' . ($file->getClientOriginalName());
        $file->move(public_path('Upload'), $filename);

        $data = new RankStudentModel();
        $data->type = $request->type;
        $data->title = $request->title;
        $data->percentage = $request->percentage;
        $data->class = $request->class;
        $data->image = $filename;
        $data->description = $request->description;
        $data->save();

        return redirect()->back()->with('success', 'Rank Student Added Successfully');

    }

    public function AdminEditRankStudentView($id)
    {

        $data = RankStudentModel::findOrFail($id);
        return view('admin.edit-rank-student', compact('data'));

    }

    public function AdminUpdateRankStudent(Request $request, $id)
    {
        $student = RankStudentModel::findOrFail($id);

        // Handle image upload
        if ($request->hasFile('image')) {
            $file_name = time() . '.' . $request->file('image')->getClientOriginalExtension();
            $request->file('image')->move(public_path('Upload'), $file_name);
            $student->image = $file_name;
        }

        // Update basic fields
        $student->title = $request->title;
        $student->class = $request->class;
        $student->type = $request->type;

        // Conditionally handle type-specific fields
        if ($request->type === 'rank-student') {
            $student->percentage = $request->percentage;
            $student->description = null;
        } elseif ($request->type === 'alumni-student') {
            $student->description = $request->description;
            $student->percentage = null;
        }

        // Save the updated model
        $student->save();

        return redirect()->route('admin.rank.student.index')->with('success', 'Student details updated successfully.');
    }



    public function AdminDeleteRankStudent($id)
    {
        $data = RankStudentModel::findOrFail($id);
        $data->delete();
        return redirect()->back()->with('success', 'Rank Student Deleted Successfully');
    }

}
