<?php

namespace App\Http\Controllers;

use App\Models\LeadNote;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class LeadNoteController extends Controller
{
    public function addNote(Request $request, $leadId)
    {
        $request->validate([
            'note' => 'required|string',
        ]);

        $note = new LeadNote();
        $note->lead_id = $leadId;
        $note->user_id = Auth::user()->id;
        $note->note = $request->note;
        $note->save();

        return response()->json(['message' => 'Note added successfully'], Response::HTTP_CREATED);
    }
}
