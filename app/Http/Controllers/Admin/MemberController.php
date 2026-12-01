<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Membership;
use App\Models\User;
use Illuminate\Http\Request;

class MemberController extends Controller
{
    public function index(Request $request)
    {
        $query = User::with('membership')
            ->where('role', 'customer')
            ->withCount('orders')
            ->latest();

        if ($search = trim((string) $request->input('q'))) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%")
                    ->orWhereHas('membership', fn ($mq) => $mq->where('member_code', 'like', "%{$search}%"));
            });
        }

        if ($filter = $request->input('member_status')) {
            if ($filter === 'none') {
                $query->doesntHave('membership');
            } else {
                $query->whereHas('membership', fn ($mq) => $mq->where('status', $filter));
            }
        }

        $customers = $query->paginate(15)->withQueryString();

        return view('admin.members.index', compact('customers'));
    }

    public function toggle(Request $request, User $user)
    {
        $membership = $user->membership;

        if (! $membership) {
            $created = Membership::create([
                'user_id' => $user->id,
                'member_code' => Membership::generateCode(),
                'status' => 'active',
                'discount_rate' => config('payment.member_discount_rate', 10),
                'joined_at' => now(),
                'notes' => 'Diterbitkan oleh Admin Zahra Bursa Kerudung.',
            ]);

            return back()->with('success', "Kartu Member Digital {$created->member_code} berhasil diterbitkan untuk {$user->name}.");
        }

        $nextStatus = $membership->status === 'active' ? 'inactive' : 'active';
        $membership->update([
            'status' => $nextStatus,
            'joined_at' => $membership->joined_at ?? now(),
        ]);

        $label = $nextStatus === 'active' ? 'diaktifkan' : 'dinonaktifkan';

        return back()->with('success', "Keanggotaan {$membership->member_code} ({$user->name}) berhasil {$label}.");
    }
}

