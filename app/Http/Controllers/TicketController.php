<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class TicketController extends Controller
{
    public function index()
    {
        $tickets = Ticket::latest()->take(20)->get();
        return view('tickets.index', compact('tickets'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title_mm' => 'required|string|max:255',
            'body_mm'  => 'required|string',
        ]);

        $data['ticket_id'] = 'T-' . strtoupper(Str::random(6));
        $ticket = Ticket::create($data);

        $webhook = env('N8N_WEBHOOK_URL', 'http://localhost:5678/webhook/za-ticket');
        try {
            $resp = Http::timeout(10)->post($webhook, [
                'ticket_id' => $ticket->ticket_id,
                'title_mm'  => $ticket->title_mm,
                'body_mm'   => $ticket->body_mm,
            ]);
            $ticket->update([
                'status' => $resp->successful() ? 'sent' : 'webhook_failed',
                'webhook_response' => substr($resp->body(), 0, 250),
            ]);
        } catch (\Throwable $e) {
            $ticket->update([
                'status' => 'webhook_failed',
                'webhook_response' => substr($e->getMessage(), 0, 250),
            ]);
        }

        return redirect()->route('tickets.index')
            ->with('success', "Ticket {$ticket->ticket_id} submitted ({$ticket->status})");
    }
}
