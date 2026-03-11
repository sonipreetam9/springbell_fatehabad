<?php

namespace App\Http\Controllers;
use App\Models\BlogModel;

use Illuminate\Http\Request;

class EventController extends Controller
{
    public function EventPage()
    {
        $events = BlogModel::where('type', 'event')->orderBy('id', 'DESC')->get();
        return view('event', compact('events'));
    }

    public function EventDetailPage($id)
    {
        $event = BlogModel::where('type', 'event')->where('id', $id)->first();
        return view('event-details', compact('event'));
    }

}
