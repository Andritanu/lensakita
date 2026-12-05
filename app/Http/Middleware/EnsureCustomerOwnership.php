<?php

namespace App\Http\Middleware;

use App\Models\Customer;
use App\Models\Rental;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureCustomerOwnership
{
    /**
     * Handle an incoming request.
     * Ensure Pelanggan can only access their own customer data and rentals.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = Auth::user();

        // Admin and Owner have permission to view across customers
        if (! $user || $user->role !== 'Pelanggan') {
            return $next($request);
        }

        $customer = $user->customer;
        if (! $customer) {
            abort(403, 'Akses Ditolak: Akun pelanggan Anda tidak terhubung dengan profil penyewa yang valid.');
        }

        // Check rental route parameter if present
        $rental = $request->route('rental');
        if ($rental) {
            $rentalModel = $rental instanceof Rental ? $rental : Rental::find($rental);
            if ($rentalModel && (int) $rentalModel->customer_id !== (int) $customer->idCustomer) {
                abort(403, 'Akses Ditolak: Anda hanya diperbolehkan melihat data penyewaan milik Anda sendiri.');
            }
        }

        // Check customer route parameter if present
        $targetCustomer = $request->route('customer');
        if ($targetCustomer) {
            $targetCustomerId = $targetCustomer instanceof Customer ? $targetCustomer->idCustomer : $targetCustomer;
            if ((int) $targetCustomerId !== (int) $customer->idCustomer) {
                abort(403, 'Akses Ditolak: Anda tidak dapat melihat profil data pelanggan lain.');
            }
        }

        return $next($request);
    }
}

