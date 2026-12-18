<?php

namespace App\Http\Controllers;

use App\Models\Country;
use App\Models\User;
use App\Models\RequestSettlement;
use Illuminate\Http\Request;
use App\Models\Driver;
use Illuminate\Support\Facades\DB;
use App\Mail\CompanyAccountCreated;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

class CompanyController extends Controller
{
    public function index()
    {
        // Company = user with role 'company'
        $companies = User::where('role', 'customer')
            ->latest()
            ->get();


        return view('web_pages.company-list', compact('companies'));
    }

    public function company_create()
    {
        $countries = Country::all();

        return view('web_pages.company-create', compact('countries'));
    }

    public function destroy(User $user)
    {
        // Safety check
        if ($user->role !== 'customer') {
            abort(403, 'Unauthorized action.');
        }

        $user->delete();

        return back()->with('success', 'Company deleted successfully');
    }

    public function show($id)
    {
        // ✅ Company = user with role customer
        $company = User::where('id', $id)
            ->where('role', 'customer')
            ->firstOrFail();

        return response()->json([
            'first_name'        => $company->first_name,
            'last_name'         => $company->last_name,
            'email'             => $company->email,
            'office_phone'      => $company->office_phone,
            'country_code'    => $company->country_code,
            'mobile_phone'      => $company->mobile_phone,
            'business_tax_id'   => $company->business_tax_id,
            'business_address'  => $company->business_address,
           'photo' => $company->photo
    ? asset('storage/' . $company->photo)
    : 'https://cdn-icons-png.flaticon.com/512/3135/3135715.png',
            'created_at'        => $company->created_at->format('d M Y'),
        ]);
    }

    public function edit($id)
    {
         $countries = Country::all();
        $company = User::where('id', $id)
            ->where('role', 'customer')
            ->firstOrFail();

        return view('web_pages.company-edit', compact(
            'company',
            'countries'

        ));
    }


    public function update(Request $request, $id)
    {
        // ✅ Find only customer user
        $company = User::where('id', $id)
            ->where('role', 'customer')
            ->firstOrFail();

        // ✅ Validation
        $data = $request->validate([
            'first_name'        => 'required|string|max:255',
            'last_name'         => 'nullable|string|max:255',
            'email'             => 'required|email|unique:users,email,' . $company->id,
            'mobile_phone'      => 'nullable|string|max:20',
            'business_tax_id'   => 'nullable|string|max:50',
            'photo'             => 'nullable|image|max:2048',
            'country_code'      => 'nullable|string|max:10',
            'business_address'  => 'nullable|string',
        ]);

        // ✅ Upload photo if exists
        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('companies', 'public');
        }

        // ✅ Update user (company)
        $company->update($data);

        return redirect()
            ->route('companies.index')
            ->with('success', 'Company updated successfully');
    }


    public function store(Request $request)
    {
        Log::info($request->all());

        $request->validate([
            'first_name'        => 'required|string|max:255',
            'last_name'         => 'nullable|string|max:255',
            'email'             => 'required|email|unique:users,email',
            // 'office_phone'      => 'nullable|digits:10',
            'mobile_phone'      => 'required',
            'country_code'      => 'nullable|string|max:10',
            'business_tax_id'   => 'nullable|string|max:15',
            'business_address'  => 'nullable|string',
            'photo'             => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'password'          => 'required|confirmed|min:8 |max:15',
        ], [

            // ✅ FIRST NAME
            'first_name.required' => 'First name is required.',
            'first_name.max'      => 'First name must not exceed 255 characters.',

            // ✅ EMAIL
            'email.required' => 'Email is required.',
            'email.email'    => 'Please enter a valid email address.',
            // 'email.unique'   => 'This email is already registered.',

            // ✅ PHONE
            'office_phone.digits' => 'Office phone must be exactly 10 digits.',
            'mobile_phone.digits' => 'Mobile number must be exactly 10 digits.',

            // ✅ TAX ID
            'business_tax_id.max' => 'Tax ID must not exceed 15 characters.',

            // ✅ IMAGE
            'photo.image' => 'Uploaded file must be an image.',
            'photo.mimes' => 'Only JPG, JPEG, and PNG files are allowed.',
            'photo.max'   => 'Image size must be less than 2MB.',

            // ✅ PASSWORD
            'password.required'  => 'Password is required.',
            'password.min'       => 'Password must be at least 8 characters.',
            'password.confirmed' => 'Password and confirm password do not match.',
        ]);

        // ✅ IMAGE UPLOAD
        $imagePath = null;
        $plainPassword = $request->password;

        if ($request->hasFile('photo')) {
            $imagePath = $request->file('photo')->store('companies', 'public');
        }

        // ✅ CREATE COMPANY
        $company = User::create([
            'first_name'       => $request->first_name,
            'last_name'        => $request->last_name,
            'email'            => $request->email,
            'office_phone'     => $request->office_phone,
            'country_code'     => $request->country_code,
            'mobile_phone'     => $request->mobile_phone,
            'business_tax_id'  => $request->business_tax_id,
            'business_address' => $request->business_address,
            'role'             => 'customer',
            'photo'            => $imagePath,
            'password'         => Hash::make($request->password),
        ]);

        $company->assignRole('customer');


        Mail::to($company->email)->send(
            new CompanyAccountCreated($company, $plainPassword)
        );


        // ✅ REDIRECT
        return redirect()->route('companies.index')
            ->with('success', 'Company created successfully!');
    }


      public function codRequestsPage()
    {
        $driverRequests = RequestSettlement::with([
            'transaction.order.pickupFacility',
            'transaction.order.dropoffFacility',
            'transaction.order.itemType',
            'transaction.order.temperature',
            'transaction.order.user',
            'transaction.driver.user'
        ])
            ->where('type', 'driver')
            ->whereHas('transaction')
            ->latest()
            ->get();

        $clientRequests = RequestSettlement::with([
            'transaction.order',
            'transaction.order.user'
        ])
            ->where('type', 'client')
            ->whereHas('transaction')
            ->latest()
            ->get();

        return view('web_pages.cod-request', compact('driverRequests', 'clientRequests'));
    }


    
    public function bulkApproveCod(Request $request)
    {
        $request->validate([
            'request_ids' => 'required|array'
        ]);

        DB::transaction(function () use ($request) {

            $requests = RequestSettlement::with('transaction')
                ->whereIn('id', $request->request_ids)
                ->where('status', 3)
                ->get();

            foreach ($requests as $req) {

                $transaction = $req->transaction;

                if (!$transaction) {
                    continue;
                }

                // ✅ Approve request
                $req->update([
                    'status'      => 1,
                    'approved_at' => now(),
                ]);

                // ✅ Approve transaction
                $transaction->update([
                    'status' => 1,
                ]);

                // ===============================
                // 🔵 DRIVER LOGIC
                // ===============================
                if ($req->type === 'driver') {

                    if ($transaction->driver_id) {
                        Driver::where('id', $transaction->driver_id)
                            ->decrement('cod_collected', $transaction->amount);
                    }
                }

                // ===============================
                // 🟢 CLIENT LOGIC
                // ===============================
                elseif ($req->type === 'client') {

                    // Example: reduce client COD payable
                    // if ($transaction->order && $transaction->order->user_id) {

                    //     User::where('id', $transaction->order->user_id)
                    //         ->decrement('cod_payable', $transaction->amount);
                    // }

                    // OR if you store client balance somewhere else
                    // Adjust according to your schema
                }
            }
        });

        return back()->with('success', __('Selected COD requests approved successfully.'));
    }


    public function bulkRejectCod(Request $request)
    {
        $request->validate([
            'request_ids' => 'required|array'
        ]);

        $requests = RequestSettlement::whereIn('id', $request->request_ids)
            ->where('status', 3)
            ->get();

        foreach ($requests as $req) {

            $req->update([
                'status' => 2
            ]);

            // If needed, you can also revert transaction here
            if ($req->transaction) {
                $req->transaction->update([
                    'status' => 2
                ]);
            }
        }

        return back()->with('success', __('Selected COD requests rejected successfully.'));
    }


}
