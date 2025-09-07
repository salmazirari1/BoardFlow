<?php

namespace App\Http\Controllers;

use App\Models\Meeting;
use App\Models\MeetingParticipant;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class MeetingParticipantController extends Controller
{
    public function index(Meeting $meeting): JsonResponse
    {
        $participants = $meeting->participants()->with('user')->get();
        
        return response()->json([
            'success' => true,
            'participants' => $participants
        ]);
    }

    public function store(Request $request, Meeting $meeting): JsonResponse
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'role' => 'required|string|max:255',
            'status' => 'nullable|in:pending,confirmed,declined',
            'is_required' => 'nullable|boolean',
            'user_id' => 'nullable|exists:users,id'
        ]);

        $participant = $meeting->participants()->create([
            'name' => $request->name,
            'email' => $request->email,
            'role' => $request->role,
            'status' => $request->status ?? 'pending',
            'is_required' => $request->is_required ?? false,
            'user_id' => $request->user_id
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Participant ajouté avec succès',
            'participant' => $participant->load('user')
        ]);
    }

    public function update(Request $request, Meeting $meeting, MeetingParticipant $participant): JsonResponse
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'role' => 'required|string|max:255',
            'status' => 'required|in:pending,confirmed,declined',
            'is_required' => 'required|boolean',
            'user_id' => 'nullable|exists:users,id'
        ]);

        $participant->update($request->all());

        return response()->json([
            'success' => true,
            'message' => 'Participant mis à jour avec succès',
            'participant' => $participant->load('user')
        ]);
    }

    public function destroy(Meeting $meeting, MeetingParticipant $participant): JsonResponse
    {
        $participant->delete();

        return response()->json([
            'success' => true,
            'message' => 'Participant supprimé avec succès'
        ]);
    }

    public function updateStatus(Request $request, Meeting $meeting, MeetingParticipant $participant): JsonResponse
    {
        $request->validate([
            'status' => 'required|in:pending,confirmed,declined,attended,absent'
        ]);

        $participant->update(['status' => $request->status]);

        return response()->json([
            'success' => true,
            'message' => 'Statut mis à jour avec succès',
            'participant' => $participant->load('user')
        ]);
    }
}
