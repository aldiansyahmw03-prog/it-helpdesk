<?php
namespace App\Http\Controllers;
use App\Models\Ticket; use Illuminate\Support\Facades\Storage;
class AttachmentController extends Controller
{
    public function show(string $token)
    {
        $ticket = Ticket::where('tracking_token', $token)->firstOrFail();
        abort_unless($ticket->attachment && Storage::disk('local')->exists($ticket->attachment), 404);
        return Storage::disk('local')->response($ticket->attachment);
    }
}
