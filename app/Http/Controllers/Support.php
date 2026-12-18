<?php
namespace App\Http\Controllers;

use App\Models\SupportMessage;
use App\Models\SupportTicket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class Support extends Controller
{
    // Support page (list page)
    public function support()
    {
        $user = Auth::user();

        // If admin → show ALL tickets
        if ($user->role === 'admin') {
            $tickets = SupportTicket::latest()->get();
        } else {
            // Normal user → only see their own tickets
            $tickets = SupportTicket::where('user_id', $user->id)->latest()->get();
        }
        return view('web_pages/support', compact('tickets', 'user'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'subject' => 'required|string|max:255',
            'type'    => 'required|string|max:50',
            'message' => 'required|string',
        ]);

        $user = Auth::user();

        // generate ticket number like SUP-0001
        $latestId = SupportTicket::max('id') + 1;
        $ticketNo = 'SUP-' . str_pad($latestId, 4, '0', STR_PAD_LEFT);

        // create ticket
        $ticket = SupportTicket::create([
            'user_id'   => $user->id,
            'ticket_no' => $ticketNo,
            'subject'   => $request->subject,
            'type'      => $request->type,
            'status'    => 'Pending',
        ]);

        // first message (this is what you mean by "also add message")
        SupportMessage::create([
            'support_ticket_id' => $ticket->id,
            'user_id'           => $user->id,
            'message'           => $request->message,
            'is_admin'          => false,
        ]);

        return back()->with('success', 'Ticket submitted successfully!');

    }


    public function show($id)
    {
        $ticket = SupportTicket::with(['messages.user'])->findOrFail($id);

        return view('web_pages.showSupport', compact('ticket'));
    }

    public function reply(Request $request, SupportTicket $ticket)
    {
        $request->validate([
            'message' => 'nullable|string',
            'file'    => 'nullable|file|max:5120',
        ]);

        $user = auth()->user();

        $filePath = null;

        if ($request->hasFile('file')) {
            $filePath = $request->file('file')->store('support_files', 'public');
        }

        SupportMessage::create([
            'support_ticket_id' => $ticket->id,
            'user_id'           => auth()->id(),
            'message'           => $request->message,
            'file'              => $filePath, // <-- MUST BE SAVED
            'is_admin'          => $user->role === 'admin', // IMPORTANT
        ]);

        // OPTIONAL: Update status when admin responds
    if ($user->role === 'admin') {
        $ticket->update(['status' => 'Open']);
    }

        return back()->with('success', 'Reply sent successfully!');
    }

     public function compliance()
    {
        return view('web_pages/compliance');
    }


    public function notification()
    {
        // Dummy values (later replace with DB)
        $settings = [
            'email_alerts' => true,
            'sms_alerts' => false,
            'delivery_complete' => true,
            'delay_alert' => true,
            'temperature_breach' => false,
            'invoice_reminder' => true,
        ];

        return view('web_pages/notification', compact('settings'));
    }

    public function update(Request $request)
    {
        // Later save in DB
        return back()->with('success', 'Notification settings updated successfully!');
    }


   
}


