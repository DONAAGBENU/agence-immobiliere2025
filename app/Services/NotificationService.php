<?php

namespace App\Services;

use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class NotificationService
{
    private $adminEmail = 'herve0391@gmail.com';
    private $adminWhatsApp = '+22893873463';

    public function sendPropertyRequestNotification($propertyRequest, $property)
    {
        $data = [
            'property' => $property,
            'request' => $propertyRequest,
            'adminEmail' => $this->adminEmail,
            'adminWhatsApp' => $this->adminWhatsApp
        ];

        // Envoi par email si demandé
        if ($propertyRequest->mode_contact === 'email') {
            $this->sendEmailNotification($data);
        }

        // Envoi par WhatsApp si demandé
        if ($propertyRequest->mode_contact === 'whatsapp') {
            $this->sendWhatsAppNotification($data);
        }

        // Toujours envoyer une notification à l'admin
        $this->sendAdminNotification($data);
    }

    private function sendEmailNotification($data)
    {
        try {
            Mail::send('emails.property-request', $data, function ($message) use ($data) {
                $message->to($data['request']->email_client)
                        ->subject('Demande de ' . $data['request']->type_demande . ' - ' . $data['property']->titre);
            });

            // Marquer comme envoyé
            $data['request']->update(['email_envoye' => true]);
            
            Log::info('Email envoyé pour la demande de propriété', [
                'request_id' => $data['request']->id,
                'email' => $data['request']->email_client
            ]);
        } catch (\Exception $e) {
            Log::error('Erreur envoi email', ['error' => $e->getMessage()]);
        }
    }

    private function sendWhatsAppNotification($data)
    {
        try {
            $message = $this->formatWhatsAppMessage($data);
            
            // Simulation d'envoi WhatsApp (à remplacer par l'API WhatsApp Business)
            $this->simulateWhatsAppSend($data['request']->telephone_client, $message);
            
            // Marquer comme envoyé
            $data['request']->update(['whatsapp_envoye' => true]);
            
            Log::info('WhatsApp envoyé pour la demande de propriété', [
                'request_id' => $data['request']->id,
                'telephone' => $data['request']->telephone_client
            ]);
        } catch (\Exception $e) {
            Log::error('Erreur envoi WhatsApp', ['error' => $e->getMessage()]);
        }
    }

    private function sendAdminNotification($data)
    {
        try {
            $adminMessage = $this->formatAdminMessage($data);
            
            Mail::send('emails.admin-notification', $data, function ($message) use ($data) {
                $message->to($this->adminEmail)
                        ->subject('Nouvelle demande de propriété - ' . $data['property']->titre);
            });

            Log::info('Notification admin envoyée', [
                'request_id' => $data['request']->id,
                'admin_email' => $this->adminEmail
            ]);
        } catch (\Exception $e) {
            Log::error('Erreur notification admin', ['error' => $e->getMessage()]);
        }
    }

    private function formatWhatsAppMessage($data)
    {
        $property = $data['property'];
        $request = $data['request'];
        
        return "🏠 *Demande de {$request->type_demande}*\n\n" .
               "📍 *Propriété:* {$property->titre}\n" .
               "💰 *Prix:* {$property->formatted_price}\n" .
               "🏘️ *Type:* {$property->type}\n" .
               "📏 *Surface:* {$property->surface}m²\n" .
               "🛏️ *Chambres:* {$property->rooms}\n" .
               "📍 *Localisation:* {$property->location}\n\n" .
               "👤 *Client:* {$request->nom_client}\n" .
               "📱 *Téléphone:* {$request->telephone_client}\n" .
               "📧 *Email:* {$request->email_client}\n" .
               "💳 *Mode de paiement préféré:* {$request->mode_paiement_prefere}\n\n" .
               "💬 *Message:* {$request->message}\n\n" .
               "🕐 *Date de demande:* {$request->formatted_date_demande}";
    }

    private function formatAdminMessage($data)
    {
        $property = $data['property'];
        $request = $data['request'];
        
        return "Nouvelle demande de propriété reçue:\n\n" .
               "Propriété: {$property->titre}\n" .
               "Type de demande: {$request->type_demande}\n" .
               "Client: {$request->nom_client}\n" .
               "Téléphone: {$request->telephone_client}\n" .
               "Email: {$request->email_client}\n" .
               "Mode de contact: {$request->mode_contact}\n" .
               "Mode de paiement: {$request->mode_paiement_prefere}\n" .
               "Urgence: {$request->urgence}\n" .
               "Message: {$request->message}";
    }

    private function simulateWhatsAppSend($phone, $message)
    {
        // Simulation - à remplacer par l'API WhatsApp Business
        Log::info('Simulation WhatsApp', [
            'phone' => $phone,
            'message_length' => strlen($message)
        ]);
    }

    public function sendContractNotification($contract)
    {
        $data = [
            'contract' => $contract,
            'adminEmail' => $this->adminEmail
        ];

        try {
            Mail::send('emails.contract-notification', $data, function ($message) use ($contract) {
                $message->to($this->adminEmail)
                        ->subject('Nouveau contrat - ' . $contract->numero_contrat);
            });

            Log::info('Notification contrat envoyée', [
                'contract_id' => $contract->id,
                'admin_email' => $this->adminEmail
            ]);
        } catch (\Exception $e) {
            Log::error('Erreur notification contrat', ['error' => $e->getMessage()]);
        }
    }
} 