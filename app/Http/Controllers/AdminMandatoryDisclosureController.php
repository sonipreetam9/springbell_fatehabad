<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\MandatoryDisclosureModel;
use App\Models\AdminMandatoryDisclosureContentModel;
use App\Models\MandatoryDisclosureContentModel;

class AdminMandatoryDisclosureController extends Controller
{
    public function AdminDisclosureIndex()
    {
        $data = MandatoryDisclosureModel::all();
        return view('admin.mandatory-disclosure', compact('data'));
    }

    public function AdminDisclosureCreate(Request $request)
    {
        // Validate inputs
        $request->validate([
            'title' => 'required|string',
        ]);

        // Save to database
        $data = new MandatoryDisclosureModel();
        $data->title = $request->title;
        $data->save();

        return redirect()->back()->with('success', 'Mandatory disclosure Heading Created successfully!');
    }

    public function AdminDisclosureDelete($id)
    {
        $data = MandatoryDisclosureModel::findOrFail($id);
        $data->delete();
        return redirect()->back()->with('success', 'Mandatory disclosure Heading Deleted successfully!');
    }

    //--------- Update Mandatory Disclosure Content Page ---------//

    public function AdminDisclosureContentIndex()
    {
        $data = MandatoryDisclosureModel::all();
        return view('admin.add_mandatory_disclosure_content', compact('data'));
    }

    public function AdminDisclosureContentCreate(Request $request)
    {
        // Validate inputs
        $request->validate([
            'mandatory_heading_id' => 'required',
            'title' => 'required|string',
            'details' => 'nullable|string',
            'pdf' => 'nullable',
            'pdf_link' => 'nullable|file|mimes:pdf',
        ]);

        // Save to database
        $data = new AdminMandatoryDisclosureContentModel();
        $data->mandatory_heading_id = $request->mandatory_heading_id;
        $data->title = $request->title;

        // Handle PDF or Details logic
        if ($request->has('pdf')) {
            if ($request->hasFile('pdf_link')) {
                $file = $request->file('pdf_link');
                // Create a unique filename
                $filename = time() . '_' . $file->getClientOriginalName();
                $file->move(public_path('Upload/'), $filename);
                $data->pdf_link = 'Upload/' . $filename;
                $data->pdf = 1;
            } else {
                $data->pdf_link = null;
                $data->pdf = 1;
            }

            $data->details = null;
        } else {
            $data->details = $request->details;
            $data->pdf_link = null;
            $data->pdf = 0;
        }
        $data->save();

        return redirect()->route('admin.mandatory_disclosure_content.view')->with('success', 'Mandatory Disclosure Content Created Successfully!');
    }

    public function AdminDisclosureContentView()
    {
        $data = AdminMandatoryDisclosureContentModel::with('heading')->get();
        return view('admin.mandatory-disclosure_content', compact('data'));
    }

    public function AdminDisclosureContentUpdateShow($id)
    {
        $data = AdminMandatoryDisclosureContentModel::findOrFail($id);
        $headings = MandatoryDisclosureModel::all();
        return view('admin.edit_mandatory_disclosure_content', compact('data', 'headings'));
    }


    public function AdminDisclosureContentUpdate(Request $request, $id)
    {
        // Validate inputs
        $request->validate([
            'title' => 'required|string',
            'details' => 'nullable|string',
            'pdf' => 'nullable',
            'pdf_link' => 'nullable|file|mimes:pdf',
        ]);

        // Find the record
        $data = AdminMandatoryDisclosureContentModel::findOrFail($id);

        if (!$data) {
            return redirect()->route('admin.mandatory_disclosure_content.view')->with('error', 'Record not found.');
        }

        $data->title = $request->title;

        if ($request->pdf == 1) {
            if ($request->hasFile('pdf_link')) {
                $file = $request->file('pdf_link');
                // Create unique filename
                $filename = time() . '_' . preg_replace('/\s+/', '_', $file->getClientOriginalName());
                $destinationPath = public_path('Upload/');
                if (!file_exists($destinationPath)) {
                    mkdir($destinationPath, 0755, true);
                }
                $file->move($destinationPath, $filename);
                $data->pdf_link = 'Upload/' . $filename;
            }

        } else {
            $data->details = $request->details;
        }
        // Save updated data
        $data->save();

        return redirect()->route('admin.mandatory_disclosure_content.view')->with('success', 'Mandatory Disclosure Content Updated Successfully!');
    }

    public function AdminDisclosureContentDelete($id)
    {
        $data = AdminMandatoryDisclosureContentModel::findOrFail($id);
        $data->delete();
        return redirect()->route('admin.mandatory_disclosure_content.view')->with('success', 'Mandatory Disclosure Content Deleted Successfully!');
    }

}
