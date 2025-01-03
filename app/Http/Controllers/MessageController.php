<?php

namespace App\Http\Controllers;

use App\Models\Messages;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MessageController extends Controller
{
    // -------------- Mange Messages Admin ------------------

    // Display all messages
    public function manageMessages(Request $request)
    {
        $search_status = $request->query('status', '');

        $messages = Messages::when($search_status, function ($query, $status) {
            return $query->where('is_read', $status === 'read' ? 1 : 0);
        })
            ->get();

        return view('admin.manage-messages', compact('messages', 'search_status'));
    }

    // Update status for the messages
    public function messagesStatus(Request $request, $id)
    {
        $message = Messages::findOrFail($id);
        $message->is_read = $request->is_read;
        $message->save();

        return response()->json(['success' => true]);
    }

    // Replay for the messages
    public function replyMessage(Request $request)
    {
        $validatedData = $request->validate([
            'message_id' => 'required|exists:messages,id',
            'reply_content' => 'required|string|max:255',
        ]);

        $message = Messages::findOrFail($validatedData['message_id']);

        $message->reply_content = $validatedData['reply_content'];
        $message->save();

        return redirect()->back()->with('success', 'Reply sent successfully.');
    }

    // -------------- Mange Messages User ------------------

    // Handle the contact form submission
    public function contact(Request $request)
    {
        if ($request->isMethod('post')) {
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|email:rfc,dns|max:255',
                'message' => 'required|string',
            ]);

            Messages::create([
                'sender_id' => Auth::check() ? Auth::id() : null,
                'receiver_id' => 1,
                'content' => $validated['message'],
            ]);

            return redirect()->route('user.contact')->with('success', 'Thank you for contacting us!');
        }

        return view('user.contact');
    }

}
