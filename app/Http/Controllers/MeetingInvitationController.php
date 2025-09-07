<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\MeetingInvitation;
use Illuminate\Support\Facades\Log;

class MeetingInvitationController extends Controller
{
    public function accept($token)
    {
        try {
            $invitation = MeetingInvitation::where('token', $token)->first();
            
            if (!$invitation) {
                return view('invitations.error', [
                    'message' => 'Invitation invalide ou expirée.'
                ]);
            }

            if ($invitation->status !== 'pending') {
                return view('invitations.error', [
                    'message' => 'Cette invitation a déjà été traitée.'
                ]);
            }

            // Mettre à jour l'invitation
            $invitation->update([
                'status' => 'accepted',
                'responded_at' => now()
            ]);

            // Mettre à jour le statut du participant
            $invitation->participant->update(['status' => 'confirmed']);

            return view('invitations.success', [
                'message' => 'Invitation acceptée avec succès !',
                'meeting' => $invitation->meeting,
                'participant' => $invitation->participant
            ]);

        } catch (\Exception $e) {
            Log::error('Erreur acceptation invitation: ' . $e->getMessage());
            return view('invitations.error', [
                'message' => 'Erreur lors du traitement de l\'invitation.'
            ]);
        }
    }

    public function decline($token)
    {
        try {
            $invitation = MeetingInvitation::where('token', $token)->first();
            
            if (!$invitation) {
                return view('invitations.error', [
                    'message' => 'Invitation invalide ou expirée.'
                ]);
            }

            if ($invitation->status !== 'pending') {
                return view('invitations.error', [
                    'message' => 'Cette invitation a déjà été traitée.'
                ]);
            }

            // Mettre à jour l'invitation
            $invitation->update([
                'status' => 'declined',
                'responded_at' => now()
            ]);

            // Mettre à jour le statut du participant
            $invitation->participant->update(['status' => 'declined']);

            return view('invitations.success', [
                'message' => 'Invitation déclinée.',
                'meeting' => $invitation->meeting,
                'participant' => $invitation->participant
            ]);

        } catch (\Exception $e) {
            Log::error('Erreur déclin invitation: ' . $e->getMessage());
            return view('invitations.error', [
                'message' => 'Erreur lors du traitement de l\'invitation.'
            ]);
        }
    }
}
