<?php
namespace App\Services;
use App\Models\{Ticket,TicketHistory,ActivityLog};
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
class TicketService {
 public function create(array $data, $file=null): Ticket { return DB::transaction(function() use($data,$file){ $ticket=Ticket::create([...$data,'ticket_number'=>'TKT-'.now()->format('Ymd').'-'.str_pad((string)(Ticket::whereDate('created_at',today())->count()+1),4,'0',STR_PAD_LEFT),'tracking_token'=>Str::random(32),'attachment'=>$file? $file->store('attachments','local'):null]); ActivityLog::create(['action'=>'ticket_created','description'=>$ticket->ticket_number,'ip_address'=>request()->ip()]); return $ticket; }); }
 public function transition(Ticket $ticket,string $status,?string $notes=null): void { DB::transaction(function()use($ticket,$status,$notes){ if(in_array($ticket->status,['completed','rejected'])) abort(422,'Tiket sudah final.'); if($status==='rejected' && blank($notes)) abort(422,'Alasan penolakan wajib diisi.'); $old=$ticket->status; $ticket->update(['status'=>$status,'rejection_reason'=>$status==='rejected'?$notes:$ticket->rejection_reason,'resolution_notes'=>$status==='completed'?$notes:$ticket->resolution_notes,'completed_at'=>$status==='completed'?now():null]); TicketHistory::create(['ticket_id'=>$ticket->id,'user_id'=>auth()->id(),'old_status'=>$old,'new_status'=>$status,'notes'=>$notes,'is_internal'=>false]); }); }
}
