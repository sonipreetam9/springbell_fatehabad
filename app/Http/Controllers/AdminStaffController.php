<?php

namespace App\Http\Controllers;
use App\Models\StaffModel;

use Illuminate\Http\Request;

class AdminStaffController extends Controller
{
    public function AdminStaff()
    {
        $staff = StaffModel::all();
        return view('admin.add_staff', compact('staff'));
    }

    public function AdminStaffEdit($id)
    {
        $staff = StaffModel::findOrFail($id);
        return view('admin.edit_staff', compact('staff'));
    }


    public function AdminStaffCreate(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'file' => 'required|file',
            'education' => 'required|string',
        ]);

        // Handle the uploaded file
        $file = $request->file('file');
        $file_name = rand() . '.' . $file->getClientOriginalExtension();
        $file->move(public_path('Upload'), $file_name);

        // Save to database
        $staff = new StaffModel();
        $staff->title = $request->title;
        $staff->education = $request->education;
        $staff->file = $file_name;
        $staff->save();

        // Redirect with success message
        return redirect()->back()->with('success', 'Staff created successfully!');

    }

    public function AdminStaffUpdate(Request $request, $id)
    {
        // Handle the uploaded file
        $staff = StaffModel::findOrFail($id);
        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $file_name = rand() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('Upload'), $file_name);
            $staff->file = $file_name;
        }

        // Update other fields
        $staff->title = $request->title;
        $staff->education = $request->education;
        $staff->save();

        // Redirect with success message
        return redirect()->route('admin.staff.index')->with('success', 'Staff updated successfully!');
    }

    public function AdminStaffDelete($id)
    {
        $staff = StaffModel::findOrFail($id);
        $staff->delete();
        return redirect()->route('admin.staff.index')->with('success', 'Staff deleted successfully!');
    }

}
