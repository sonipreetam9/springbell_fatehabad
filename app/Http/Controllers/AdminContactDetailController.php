<?php

namespace App\Http\Controllers;

use App\Models\ContactModel;
use Illuminate\Http\Request;

class AdminContactDetailController extends Controller
{
    public function AdminContactPage()
    {
        $contact = ContactModel::orderBy('id', 'DESC')->get();
        return view('admin.contact_details', compact('contact'));
    }

    public function AdminDeleteContact($id)
    {
        // Assuming you have a Contact model
        $contact = ContactModel::findOrFail($id);
        $contact->delete();

        return redirect()->back()->with('success', 'Contact deleted successfully!');
    }

}
