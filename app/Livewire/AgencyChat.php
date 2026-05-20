<?php

namespace App\Livewire;

use App\Events\NewMessageReceived;
use App\Models\Agency;
use App\Models\Message;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class AgencyChat extends Component
{
    // ── State ────────────────────────────────────────────────────────────
    public ?string $activeConversationAgencyId = null;
    public string  $newMessage = '';
    public array   $messages   = [];
    public array   $sidebar    = [];  // [{agency, unread, last_message, last_at}]

    // ── Mount ────────────────────────────────────────────────────────────
    public function mount(?string $withAgency = null): void
    {
        $this->loadSidebar();

        if ($withAgency) {
            $this->openConversation($withAgency);
        } elseif (count($this->sidebar) > 0) {
            $this->openConversation($this->sidebar[0]['agency_id']);
        }
    }

    // ── Load sidebar conversation list ───────────────────────────────────
    public function loadSidebar(): void
    {
        if (Auth::user()->hasRole('super_admin')) {
            $agencies = Agency::where('status', 'approved')->get();
            $sidebar = [];
            foreach ($agencies as $agency) {
                // Get the last message involving this agency (sent or received)
                $lastMsg = Message::where('receiver_agency_id', $agency->id)
                    ->orWhereHas('sender', fn ($u) => $u->where('agency_id', $agency->id))
                    ->orderBy('created_at', 'desc')
                    ->first();

                // Count unread messages sent by this agency to the admin
                $unread = Message::whereNull('receiver_agency_id')
                    ->whereHas('sender', fn ($u) => $u->where('agency_id', $agency->id))
                    ->where('is_read', false)
                    ->count();

                $sidebar[] = [
                    'agency_id'    => $agency->id,
                    'agency_name'  => $agency->name,
                    'agency_type'  => $agency->type,
                    'unread'       => $unread,
                    'last_preview' => $lastMsg ? mb_substr($lastMsg->body, 0, 55) : '',
                    'last_at'      => $lastMsg?->created_at?->diffForHumans() ?? '',
                    'last_at_raw'  => $lastMsg?->created_at?->timestamp ?? 0,
                ];
            }
            usort($sidebar, fn($a, $b) => $b['last_at_raw'] <=> $a['last_at_raw']);
            $this->sidebar = $sidebar;
            return;
        }

        $myAgencyId = Auth::user()->agency_id;
        if (! $myAgencyId) {
            $this->sidebar = [];
            return;
        }

        // Fetch unique receiver agencies we sent to (excluding Admin/null)
        $sentTo = Message::whereNotNull('receiver_agency_id')
            ->whereHas('sender', fn($u) => $u->where('agency_id', $myAgencyId))
            ->pluck('receiver_agency_id')
            ->unique()
            ->toArray();

        // Fetch unique sender IDs who sent to us
        $sentFromIds = Message::where('receiver_agency_id', $myAgencyId)
            ->pluck('sender_id')
            ->unique()
            ->toArray();

        // Map sender IDs to their agency IDs (excluding Admin/null)
        $sentFrom = User::whereIn('id', $sentFromIds)
            ->whereNotNull('agency_id')
            ->pluck('agency_id')
            ->unique()
            ->toArray();

        $allPartnerIds = array_unique(array_merge($sentTo, $sentFrom));
        
        $sidebar = [];
        foreach ($allPartnerIds as $partnerId) {
            if (!$partnerId || $partnerId === $myAgencyId) continue;
            
            $agency = Agency::find($partnerId);
            if (!$agency) continue;

            $unread = Message::where('receiver_agency_id', $myAgencyId)
                ->whereHas('sender', fn ($u) => $u->where('agency_id', $partnerId))
                ->where('is_read', false)
                ->count();

            $lastMsg = Message::where(function ($q) use ($myAgencyId, $partnerId) {
                    $q->where('receiver_agency_id', $myAgencyId)
                      ->whereHas('sender', fn ($u) => $u->where('agency_id', $partnerId));
                })
                ->orWhere(function ($q) use ($myAgencyId, $partnerId) {
                    $q->where('receiver_agency_id', $partnerId)
                      ->whereHas('sender', fn ($u) => $u->where('agency_id', $myAgencyId));
                })
                ->orderBy('created_at', 'desc')
                ->first();

            $sidebar[] = [
                'agency_id'    => $agency->id,
                'agency_name'  => $agency->name,
                'agency_type'  => $agency->type,
                'unread'       => $unread,
                'last_preview' => $lastMsg ? mb_substr($lastMsg->body, 0, 55) : '',
                'last_at'      => $lastMsg?->created_at?->diffForHumans() ?? '',
                'last_at_raw'  => $lastMsg?->created_at?->timestamp ?? 0,
            ];
        }

        // Sort other partner agencies by last message time
        usort($sidebar, fn($a, $b) => $b['last_at_raw'] <=> $a['last_at_raw']);

        // Load unread count and last message for Admin
        $unreadFromAdmin = Message::where('receiver_agency_id', $myAgencyId)
            ->whereHas('sender', fn ($u) => $u->whereNull('agency_id'))
            ->where('is_read', false)
            ->count();

        $lastAdminMsg = Message::where(function ($q) use ($myAgencyId) {
                $q->where('receiver_agency_id', $myAgencyId)
                  ->whereHas('sender', fn ($u) => $u->whereNull('agency_id'));
            })
            ->orWhere(function ($q) use ($myAgencyId) {
                $q->whereNull('receiver_agency_id')
                  ->whereHas('sender', fn ($u) => $u->where('agency_id', $myAgencyId));
            })
            ->orderBy('created_at', 'desc')
            ->first();

        // Always prepend the Admin to the top of the list
        array_unshift($sidebar, [
            'agency_id'    => 'admin',
            'agency_name'  => 'HQ / System Admin',
            'agency_type'  => 'admin',
            'unread'       => $unreadFromAdmin,
            'last_preview' => $lastAdminMsg ? mb_substr($lastAdminMsg->body, 0, 55) : '',
            'last_at'      => $lastAdminMsg?->created_at?->diffForHumans() ?? '',
            'last_at_raw'  => $lastAdminMsg?->created_at?->timestamp ?? 0,
        ]);

        $this->sidebar = $sidebar;
    }

    // ── Open a conversation thread ────────────────────────────────────────
    public function openConversation(string $agencyId): void
    {
        $this->activeConversationAgencyId = $agencyId;
        $this->loadMessages();
        $this->markRead($agencyId);
    }

    // ── Load messages for active thread ──────────────────────────────────
    public function loadMessages(): void
    {
        if (! $this->activeConversationAgencyId) {
            $this->messages = [];
            return;
        }

        if (Auth::user()->hasRole('super_admin')) {
            $partnerAgency = $this->activeConversationAgencyId;

            $rows = Message::with('sender.agency')
                ->where('receiver_agency_id', $partnerAgency)
                ->orWhereHas('sender', fn ($u) => $u->where('agency_id', $partnerAgency))
                ->orderBy('created_at')
                ->get();

            $this->messages = $rows->map(fn (Message $m) => [
                'id'           => $m->id,
                'body'         => $m->body,   // accessor decrypts automatically
                'sender_name'  => $m->sender->name . " (" . ($m->sender->agency?->name ?? 'System') . ")",
                'sender_agency'=> $m->sender->agency_id,
                'mine'         => $m->sender_id === Auth::id(),
                'sent_at'      => $m->created_at->format('H:i'),
                'sent_date'    => $m->created_at->format('d M'),
            ])->toArray();
            return;
        }

        $myAgencyId    = Auth::user()->agency_id;
        $partnerAgency = $this->activeConversationAgencyId;

        if ($partnerAgency === 'admin') {
            $rows = Message::with('sender')
                ->where(function ($q) use ($myAgencyId) {
                    // Messages WE sent to admin
                    $q->whereNull('receiver_agency_id')
                      ->whereHas('sender', fn ($u) => $u->where('agency_id', $myAgencyId));
                })
                ->orWhere(function ($q) use ($myAgencyId) {
                    // Messages ADMIN sent to us
                    $q->where('receiver_agency_id', $myAgencyId)
                      ->whereHas('sender', fn ($u) => $u->whereNull('agency_id'));
                })
                ->orderBy('created_at')
                ->get();

            $this->messages = $rows->map(fn (Message $m) => [
                'id'           => $m->id,
                'body'         => $m->body,
                'sender_name'  => $m->sender->name . (!$m->sender->agency_id ? ' (Admin)' : ''),
                'sender_agency'=> $m->sender->agency_id,
                'mine'         => $m->sender->agency_id === $myAgencyId,
                'sent_at'      => $m->created_at->format('H:i'),
                'sent_date'    => $m->created_at->format('d M'),
            ])->toArray();
            return;
        }

        $rows = Message::with('sender')
            ->where(function ($q) use ($myAgencyId, $partnerAgency) {
                // Messages WE sent to them
                $q->where('receiver_agency_id', $partnerAgency)
                  ->whereHas('sender', fn ($u) => $u->where('agency_id', $myAgencyId));
            })
            ->orWhere(function ($q) use ($myAgencyId, $partnerAgency) {
                // Messages THEY sent to us
                $q->where('receiver_agency_id', $myAgencyId)
                  ->whereHas('sender', fn ($u) => $u->where('agency_id', $partnerAgency));
            })
            ->orderBy('created_at')
            ->get();

        $this->messages = $rows->map(fn (Message $m) => [
            'id'           => $m->id,
            'body'         => $m->body,   // accessor decrypts automatically
            'sender_name'  => $m->sender->name,
            'sender_agency'=> $m->sender->agency_id,
            'mine'         => $m->sender->agency_id === $myAgencyId,
            'sent_at'      => $m->created_at->format('H:i'),
            'sent_date'    => $m->created_at->format('d M'),
        ])->toArray();
    }

    // ── Mark messages from this partner as read ───────────────────────────
    public function markRead(string $partnerAgencyId): void
    {
        if (Auth::user()->hasRole('super_admin')) {
            // Mark messages sent by the agency to the admin as read
            Message::whereNull('receiver_agency_id')
                ->whereHas('sender', fn ($u) => $u->where('agency_id', $partnerAgencyId))
                ->where('is_read', false)
                ->update(['is_read' => true]);

            $this->loadSidebar();
            return;
        }

        $myAgencyId = Auth::user()->agency_id;

        if ($partnerAgencyId === 'admin') {
            Message::where('receiver_agency_id', $myAgencyId)
                ->whereHas('sender', fn ($u) => $u->whereNull('agency_id'))
                ->where('is_read', false)
                ->update(['is_read' => true]);
        } else {
            Message::where('receiver_agency_id', $myAgencyId)
                ->whereHas('sender', fn ($u) => $u->where('agency_id', $partnerAgencyId))
                ->where('is_read', false)
                ->update(['is_read' => true]);
        }

        // Refresh unread count in sidebar
        $this->loadSidebar();
    }

    // ── Send a message ────────────────────────────────────────────────────
    public function send(): void
    {
        $this->validate([
            'newMessage' => 'required|string|max:2000',
        ]);

        if (! $this->activeConversationAgencyId) return;

        $receiverAgencyId = $this->activeConversationAgencyId;
        if ($receiverAgencyId === 'admin') {
            $receiverAgencyId = null;
        }

        $message = Message::create([
            'sender_id'          => Auth::id(),
            'receiver_agency_id' => $receiverAgencyId,
            'body'               => $this->newMessage,  // mutator encrypts
        ]);

        // Eager load sender + their agency for the event constructor
        $message->load('sender.agency');

        broadcast(new NewMessageReceived($message))->toOthers();

        $this->newMessage = '';
        $this->loadMessages();
        $this->loadSidebar();
    }

    // ── Real-time: called from the browser when a WS message arrives ──────
    // (Livewire 3+ supports $wire.call via Alpine listeners)
    public function refreshOnIncoming(?string $fromAgencyId): void
    {
        $activePartner = $this->activeConversationAgencyId;
        $isFromAdmin = ($fromAgencyId === null);
        
        if (Auth::user()->hasRole('super_admin')) {
            if ($activePartner === $fromAgencyId) {
                $this->loadMessages();
                $this->markRead($fromAgencyId);
            } else {
                $this->loadSidebar();
            }
        } else {
            if (($activePartner === 'admin' && $isFromAdmin) || ($activePartner === $fromAgencyId)) {
                $this->loadMessages();
                $this->markRead($activePartner);
            } else {
                $this->loadSidebar();
            }
        }
    }

    // ── Start a brand-new conversation (called from map popup "Send Message") 
    public function startConversation(string $agencyId): void
    {
        $this->openConversation($agencyId);
    }

    public function render()
    {
        return view('livewire.agency-chat');
    }
}
