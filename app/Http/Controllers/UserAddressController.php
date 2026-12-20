<?php

namespace App\Http\Controllers;

use App\Models\UserAddress;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class UserAddressController extends Controller
{
    public function index()
    {
        $addresses = Auth::user()->addresses()->orderByDesc('is_default')->orderByDesc('id')->get();
        return view('addresses.index', compact('addresses'));
    }

    public function create(Request $request)
    {
        $redirectTo = $this->safeRedirect($request->query('redirect_to')) ?? route('addresses.index');
        $backUrl = $redirectTo;
        $address = new UserAddress();
        $isEdit = false;
        $formAction = route('addresses.store');
        $defaultShouldBeChecked = ! Auth::user()->addresses()->exists();
        return view('addresses.form', compact('address', 'isEdit', 'formAction', 'redirectTo', 'backUrl', 'defaultShouldBeChecked'));
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $user = Auth::user();

        $address = DB::transaction(function () use ($user, $data) {
            $willDefault = (bool) ($data['is_default'] ?? false) || ! $user->addresses()->exists();
            if ($willDefault) {
                $user->addresses()->update(['is_default' => false]);
            }
            $data['is_default'] = $willDefault;
            return $user->addresses()->create($data);
        });

        return $this->backOrIndex($request, 'Alamat berhasil disimpan.', $address);
    }

    public function edit(Request $request, UserAddress $address)
    {
        $this->authorizeAddress($address);
        $redirectTo = $this->safeRedirect($request->query('redirect_to')) ?? route('addresses.index');
        $backUrl = $redirectTo;
        $isEdit = true;
        $formAction = route('addresses.update', $address);
        $defaultShouldBeChecked = $address->is_default;
        return view('addresses.form', compact('address', 'isEdit', 'formAction', 'redirectTo', 'backUrl', 'defaultShouldBeChecked'));
    }

    public function update(Request $request, UserAddress $address)
    {
        $this->authorizeAddress($address);
        $data = $this->validated($request);
        $user = Auth::user();

        DB::transaction(function () use ($user, $address, $data) {
            $willDefault = (bool) ($data['is_default'] ?? false) || $address->is_default;
            if ($willDefault) {
                $user->addresses()->where('id', '!=', $address->id)->update(['is_default' => false]);
            }
            $data['is_default'] = $willDefault;
            $address->update($data);
        });

        return $this->backOrIndex($request, 'Alamat berhasil diperbarui.', $address);
    }

    public function destroy(Request $request, UserAddress $address)
    {
        $this->authorizeAddress($address);
        $user = Auth::user();
        $wasDefault = $address->is_default;
        $address->delete();

        if ($wasDefault) {
            $next = $user->addresses()->orderByDesc('id')->first();
            if ($next) {
                $next->update(['is_default' => true]);
            }
        }

        return $this->backOrIndex($request, 'Alamat berhasil dihapus.');
    }

    public function makeDefault(Request $request, UserAddress $address)
    {
        $this->authorizeAddress($address);
        $user = Auth::user();
        DB::transaction(function () use ($user, $address) {
            $user->addresses()->update(['is_default' => false]);
            $address->update(['is_default' => true]);
        });
        return $this->backOrIndex($request, 'Alamat utama berhasil diperbarui.');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'label' => ['required', 'string', 'max:30'],
            'recipient_name' => ['required', 'string', 'max:150'],
            'phone' => ['required', 'string', 'max:30'],
            'province' => ['required', 'string', 'max:100'],
            'city' => ['required', 'string', 'max:100'],
            'district' => ['required', 'string', 'max:100'],
            'village' => ['required', 'string', 'max:100'],
            'postal_code' => ['required', 'string', 'max:15'],
            'street_name' => ['required', 'string', 'max:255'],
            'house_number' => ['required', 'string', 'max:50'],
            'rt_rw' => ['required', 'string', 'max:30'],
            'block_detail' => ['required', 'string', 'max:100'],
            'courier_note' => ['nullable', 'string', 'max:500'],
            'is_default' => ['nullable', 'boolean'],
        ]);
        $data['is_default'] = $request->boolean('is_default');
        return $data;
    }

    private function authorizeAddress(UserAddress $address): void
    {
        if ($address->user_id !== Auth::id()) {
            abort(403, 'Alamat tidak valid.');
        }
    }

    private function safeRedirect($redirect): ?string
    {
        if (is_string($redirect) && str_starts_with($redirect, url('/'))) {
            return $redirect;
        }
        return null;
    }

    private function backOrIndex(Request $request, string $message, ?UserAddress $address = null)
    {
        $redirect = $this->safeRedirect($request->input('redirect_to'));
        if ($redirect) {
            $redirect = $this->withSelectedAddress($redirect, $address);
            return redirect($redirect)->with('success', $message);
        }
        return redirect()->route('addresses.index')->with('success', $message);
    }

    private function withSelectedAddress(string $url, ?UserAddress $address): string
    {
        if (! $address) {
            return $url;
        }
        $parts = parse_url($url);
        $query = [];
        if (! empty($parts['query'])) {
            parse_str($parts['query'], $query);
        }
        $path = $parts['path'] ?? '';
        $isCheckout = str_ends_with(rtrim($path, '/'), '/checkout');
        if ($isCheckout) {
            $query['selected_address'] = $address->id;
        }
        $rebuilt = ($parts['scheme'] ?? 'http') . '://' . ($parts['host'] ?? parse_url(url('/'), PHP_URL_HOST));
        if (isset($parts['port'])) $rebuilt .= ':' . $parts['port'];
        $rebuilt .= $path ?: '/';
        $queryString = http_build_query($query);
        if ($queryString) $rebuilt .= '?' . $queryString;
        if (! empty($parts['fragment'])) $rebuilt .= '#' . $parts['fragment'];
        return $rebuilt;
    }
}
