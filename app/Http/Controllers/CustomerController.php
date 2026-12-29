<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\CustomerContact;
use App\Services\CustomerNumberService;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use App\Models\JobOrder;

class CustomerController extends Controller
{
    // ==========================================
    // INDEX CUSTOMER
    // ==========================================

    public function index(Request $request)
    {
        // ==========================================
        // MASTER FILTER
        // ==========================================

        $customerTypes = Customer::CUSTOMER_TYPES;

        $statuses = Customer::STATUSES;

        $search = trim(
            (string) $request->input('search', '')
        );

        $customerType = $request->input('customer_type');

        $status = $request->input('status');

        // ==========================================
        // SUMMARY CUSTOMER
        // ==========================================

        $summary = [

            'total' => Customer::count(),

            'regular' => Customer::byType(
                Customer::TYPE_REGULAR
            )->count(),

            'dealer' => Customer::byType(
                Customer::TYPE_DEALER
            )->count(),

            'leasing' => Customer::byType(
                Customer::TYPE_LEASING
            )->count(),

            'partner' => Customer::byType(
                Customer::TYPE_PARTNER
            )->count(),

            'unclassified' => Customer::whereNull(
                'customer_type'
            )->count(),

            'active' => Customer::active()->count(),

            'inactive' => Customer::inactive()->count(),

        ];

        // ==========================================
        // QUERY CUSTOMER
        // ==========================================

        $customers = Customer::query()

            ->with([
                'creator',
                'updater',
            ])

            ->withCount('contacts')

            // ======================================
            // SEARCH CUSTOMER
            // ======================================

            ->when(
                $search !== '',
                function ($query) use ($search) {

                    $query->where(function ($q) use ($search) {

                        $q->where(
                            'customer_code',
                            'like',
                            "%{$search}%"
                        )

                            ->orWhere(
                                'customer_name',
                                'like',
                                "%{$search}%"
                            )

                            ->orWhere(
                                'email',
                                'like',
                                "%{$search}%"
                            )

                            ->orWhere(
                                'phone',
                                'like',
                                "%{$search}%"
                            )

                            ->orWhereHas(
                                'contacts',
                                function ($contactQuery) use ($search) {

                                    $contactQuery
                                        ->where(
                                            'contact_name',
                                            'like',
                                            "%{$search}%"
                                        )

                                        ->orWhere(
                                            'phone',
                                            'like',
                                            "%{$search}%"
                                        );

                                }
                            );

                    });

                }
            )

            // ======================================
            // FILTER CUSTOMER TYPE
            // ======================================

            ->when(
                is_string($customerType)
                && array_key_exists(
                    $customerType,
                    $customerTypes
                ),

                function ($query) use ($customerType) {

                    $query->byType($customerType);

                }
            )

            // CUSTOMER LAMA BELUM MEMILIKI JENIS

            ->when(
                $customerType === 'unclassified',

                function ($query) {

                    $query->whereNull('customer_type');

                }
            )

            // ======================================
            // FILTER STATUS
            // ======================================

            ->when(
                is_string($status)
                && array_key_exists(
                    $status,
                    $statuses
                ),

                function ($query) use ($status) {

                    $query->where('status', $status);

                }
            )

            ->latest()

            ->orderByDesc('id')

            ->paginate(10)

            ->withQueryString();

        return view('customers.index', compact(

            'customers',

            'customerTypes',

            'statuses',

            'summary'

        ));
    }

    // ==========================================
    // CREATE CUSTOMER
    // ==========================================

    public function create(
        CustomerNumberService $numberService
    ) {

        $customerCode = $numberService->preview();

        $customerTypes = Customer::CUSTOMER_TYPES;

        return view('customers.create', compact(

            'customerCode',

            'customerTypes'

        ));
    }

    // ==========================================
    // STORE CUSTOMER
    // ==========================================

    public function store(
        Request $request,
        CustomerNumberService $numberService
    ) {

        // ==========================================
        // VALIDATION
        // ==========================================

        $validated = $this->validateCustomer($request);

        $customerData = $this->getCustomerData($validated);

        $contacts = $validated['contacts'] ?? [];

        // ==========================================
        // RETRY DUPLICATE CUSTOMER CODE
        // ==========================================

        $maxAttempts = 5;

        for (
            $attempt = 1;
            $attempt <= $maxAttempts;
            $attempt++
        ) {

            try {

                DB::transaction(function () use ($customerData, $contacts, $numberService) {

                    // ==================================
                    // CREATE CUSTOMER
                    // ==================================

                    $customer = Customer::create([

                        ...$customerData,

                        'customer_code' =>
                            $numberService->generate(),

                        'status' =>
                            Customer::STATUS_ACTIVE,

                        'created_by' => auth()->id(),

                        'updated_by' => auth()->id(),

                    ]);

                    // ==================================
                    // CREATE CUSTOMER CONTACTS
                    // ==================================

                    $this->syncContacts(
                        $customer,
                        $contacts
                    );

                });

                return redirect()
                    ->route('customers.index')
                    ->with(
                        'success',
                        'Customer berhasil ditambahkan.'
                    );

            } catch (QueryException $exception) {

                // Retry hanya untuk duplicate
                // customer_code.

                if (
                    !$this->isDuplicateCustomerCode(
                        $exception
                    )
                ) {

                    throw $exception;

                }

                if ($attempt === $maxAttempts) {

                    return back()

                        ->withInput()

                        ->withErrors([

                            'customer_code' =>
                                'Kode Customer gagal dibuat. Silakan coba simpan kembali.',

                        ]);

                }

                // Jeda singkat sebelum mencoba ulang.

                usleep(random_int(20000, 100000));

            }

        }
    }

    // ==========================================
    // DETAIL CUSTOMER
    // ==========================================


    public function show(Customer $customer)
    {
        // ==========================================
        // LOAD RELATIONSHIPS
        // ==========================================

        $customer->load([
            'creator',
            'updater',
            'contacts' => function ($query) {
                $query->orderBy('id', 'asc');
            },
        ]);

        $customer->loadCount('contacts');

        // ==========================================
        // RINGKASAN JOB ORDER
        // ==========================================

        $jobOrderSummary = [
            'total' => 0,
            'active' => 0,
            'completed' => 0,
            'cancelled' => 0,
        ];

        if (auth()->user()->can('job-orders.view')) {

            $customer->loadCount([

                'jobOrders',

                'jobOrders as active_job_orders_count' =>
                    fn($query) => $query->active(),

                'jobOrders as completed_job_orders_count' =>
                    fn($query) => $query->completed(),

                'jobOrders as cancelled_job_orders_count' =>
                    fn($query) => $query->cancelled(),

            ]);

            $jobOrderSummary = [
                'total' => $customer->job_orders_count,
                'active' => $customer->active_job_orders_count,
                'completed' => $customer->completed_job_orders_count,
                'cancelled' => $customer->cancelled_job_orders_count,
            ];

        }

        // ==========================================
        // RETURN VIEW
        // ==========================================

        return view('customers.show', compact(
            'customer',
            'jobOrderSummary'
        ));
    }


    // ==========================================
    // EDIT CUSTOMER
    // ==========================================

    public function edit(Customer $customer)
    {
        $customer->load([

            'contacts' => function ($query) {

                $query->orderBy('id');

            },

        ]);

        $customerTypes = Customer::CUSTOMER_TYPES;

        $statuses = Customer::STATUSES;

        return view('customers.edit', compact(

            'customer',

            'customerTypes',

            'statuses'

        ));
    }

    // ==========================================
    // UPDATE CUSTOMER
    // ==========================================

    public function update(
        Request $request,
        Customer $customer
    ) {

        // ==========================================
        // VALIDATION
        // ==========================================

        $validated = $this->validateCustomer(

            $request,

            $customer

        );

        $customerData = $this->getCustomerData(
            $validated
        );



        $contactsSubmitted = $request->boolean(
            'contacts_submitted'
        );

        $contacts = $validated['contacts'] ?? [];

        // ==========================================
        // UPDATE TRANSACTION
        // ==========================================

        DB::transaction(function () use ($customer, $customerData, $contactsSubmitted, $contacts) {

            // Lock Customer selama proses update.

            $customer = Customer::query()

                ->whereKey($customer->getKey())

                ->lockForUpdate()

                ->firstOrFail();

            // ======================================
            // UPDATE CUSTOMER INFORMATION
            // ======================================

            $customer->fill($customerData);

            if ($customer->isDirty()) {

                $customer->updated_by = auth()->id();

                $customer->save();

            }

            // ======================================
            // SYNCHRONIZE CUSTOMER CONTACTS
            // ======================================

            if ($contactsSubmitted) {

                $this->syncContacts(

                    $customer,

                    $contacts

                );

            }

        }, 3);

        return redirect()

            ->route('customers.index')

            ->with(
                'success',
                'Customer berhasil diperbarui.'
            );
    }

    // ==========================================
    // NONAKTIFKAN CUSTOMER
    // ==========================================

    public function destroy(Customer $customer)
    {
        DB::transaction(function () use ($customer) {

            $customer = Customer::query()

                ->whereKey($customer->getKey())

                ->lockForUpdate()

                ->firstOrFail();

            if ($customer->isActive()) {

                $customer->update([

                    'status' =>
                        Customer::STATUS_INACTIVE,

                    'updated_by' => auth()->id(),

                ]);

            }

        }, 3);

        return redirect()

            ->route('customers.index')

            ->with(
                'success',
                'Customer berhasil dinonaktifkan.'
            );
    }

    // ==========================================
    // AKTIFKAN CUSTOMER
    // ==========================================

    public function activate(Customer $customer)
    {
        DB::transaction(function () use ($customer) {

            $customer = Customer::query()

                ->whereKey($customer->getKey())

                ->lockForUpdate()

                ->firstOrFail();

            if ($customer->isInactive()) {

                $customer->update([

                    'status' =>
                        Customer::STATUS_ACTIVE,

                    'updated_by' => auth()->id(),

                ]);

            }

        }, 3);

        return redirect()

            ->route('customers.index')

            ->with(
                'success',
                'Customer berhasil diaktifkan kembali.'
            );
    }

    // ==========================================
    // VALIDATION CUSTOMER
    // ==========================================

    private function validateCustomer(
        Request $request,
        ?Customer $customer = null
    ): array {

        $isUpdate = $customer !== null;

        // Abaikan baris kontak baru yang kosong.

        $this->normalizeContacts($request);

        // ==========================================
        // VALIDATION RULES
        // ==========================================

        $rules = [

            // ======================================
            // CUSTOMER INFORMATION
            // ======================================

            'customer_code' => [
                'prohibited',
            ],

            'customer_type' => [

                'required',

                'string',

                Rule::in(
                    array_keys(Customer::CUSTOMER_TYPES)
                ),

            ],

            'customer_name' => [

                'required',

                'string',

                'max:255',

            ],

            'email' => [

                'nullable',

                'string',

                'email',

                'max:255',

            ],

            'phone' => [

                'nullable',

                'string',

                'max:30',

            ],

            'address' => [

                'nullable',

                'string',

            ],

            'notes' => [

                'nullable',

                'string',

            ],

            // ======================================
            // STATUS
            // ======================================

            'status' => [
                'prohibited',
            ],

            // ======================================
            // CUSTOMER CONTACTS
            // ======================================

            'contacts_submitted' => [

                'sometimes',

                'boolean',

            ],

            'contacts' => [

                'nullable',

                'array',

            ],

            'contacts.*' => [

                'required',

                $isUpdate

                ? 'array:id,contact_name,position,phone'

                : 'array:contact_name,position,phone',

            ],

            'contacts.*.contact_name' => [

                'required',

                'string',

                'max:255',

            ],

            'contacts.*.position' => [

                'nullable',

                'string',

                'max:100',

            ],

            'contacts.*.phone' => [

                'nullable',

                'string',

                'max:30',

            ],

            // ======================================
            // PROTECTED FIELDS
            // ======================================

            'created_by' => [
                'prohibited',
            ],

            'updated_by' => [
                'prohibited',
            ],

            'ppn_status' => [
                'required',
                'string',
                Rule::in(array_keys(Customer::PPN_STATUSES)),
            ],

        ];

        // ==========================================
        // VALIDATION CONTACT ID
        // ==========================================

        if ($isUpdate) {

            $rules['contacts.*.id'] = [

                'nullable',

                'integer',

                'min:1',

                'distinct',

                Rule::exists('customer_contacts', 'id')

                    ->where(function ($query) use ($customer) {

                        $query->where(

                            'customer_id',

                            $customer->getKey()

                        );

                    }),

            ];

        }

        // ==========================================
        // VALIDATION MESSAGES
        // ==========================================

        $messages = [

            'customer_code.prohibited' =>
                'Kode Customer ditentukan oleh sistem dan tidak dapat diubah.',

            'customer_type.required' =>
                'Jenis Customer wajib dipilih.',

            'customer_type.in' =>
                'Jenis Customer yang dipilih tidak valid.',

            'customer_name.required' =>
                'Nama Customer wajib diisi.',

            'customer_name.max' =>
                'Nama Customer maksimal 255 karakter.',

            'email.email' =>
                'Format email tidak valid.',

            'email.max' =>
                'Email maksimal 255 karakter.',

            'phone.max' =>
                'Nomor telepon maksimal 30 karakter.',

            'status.required' =>
                'Status Customer wajib dipilih.',

            'status.in' =>
                'Status Customer tidak valid.',

            'status.prohibited' =>
                'Perubahan status Customer hanya dapat dilakukan melalui aksi aktifkan atau nonaktifkan.',

            'contacts_submitted.boolean' =>
                'Format pengiriman kontak tidak valid.',

            'contacts.array' =>
                'Format data kontak tidak valid.',

            'contacts.*.array' =>
                'Format informasi kontak tidak valid.',

            'contacts.*.id.integer' =>
                'ID kontak tidak valid.',

            'contacts.*.id.exists' =>
                'Kontak tidak ditemukan atau bukan milik Customer ini.',

            'contacts.*.id.distinct' =>
                'Terdapat ID kontak yang sama.',

            'contacts.*.contact_name.required' =>
                'Nama kontak pada baris :position wajib diisi.',

            'contacts.*.contact_name.max' =>
                'Nama kontak maksimal 255 karakter.',

            'contacts.*.position.max' =>
                'Jabatan kontak maksimal 100 karakter.',

            'contacts.*.phone.max' =>
                'Nomor HP / WA kontak maksimal 30 karakter.',

            'created_by.prohibited' =>
                'User pembuat ditentukan oleh sistem.',

            'updated_by.prohibited' =>
                'User pengubah ditentukan oleh sistem.',
            // $messages
            'ppn_status.required' => 'Status Pajak wajib dipilih.',
            'ppn_status.in' => 'Status Pajak tidak valid.',

            // $attributes
            'ppn_status' => 'status pajak',

        ];

        // ==========================================
        // VALIDATION ATTRIBUTES
        // ==========================================

        $attributes = [

            'customer_type' => 'jenis Customer',

            'customer_name' => 'nama Customer',

            'email' => 'email',

            'phone' => 'nomor telepon',

            'address' => 'alamat',

            'notes' => 'catatan',

            'status' => 'status Customer',

            'contacts' => 'kontak Customer',

            'contacts.*.contact_name' => 'nama kontak',

            'contacts.*.position' => 'jabatan kontak',

            'contacts.*.phone' => 'nomor HP / WA kontak',

        ];

        $validated = $request->validate(

            $rules,

            $messages,

            $attributes

        );

        // Jika daftar kontak dikirim saat Edit,
        // pastikan form memang melakukan sinkronisasi.

        if (

            $isUpdate

            && $request->has('contacts')

            && !$request->boolean('contacts_submitted')

        ) {

            throw ValidationException::withMessages([

                'contacts' =>
                    'Pengiriman data kontak tidak lengkap.',

            ]);

        }

        return $validated;
    }

    // ==========================================
    // GET CUSTOMER DATA
    // ==========================================

    private function getCustomerData(
        array $validated
    ): array {

        return [

            'customer_type' =>
                $validated['customer_type'],

            'customer_name' =>
                $validated['customer_name'],

            'ppn_status' => $validated['ppn_status'],

            'email' =>
                $validated['email'] ?? null,

            'phone' =>
                $validated['phone'] ?? null,

            'address' =>
                $validated['address'] ?? null,

            'notes' =>
                $validated['notes'] ?? null,

        ];
    }

    // ==========================================
    // NORMALIZE CUSTOMER CONTACTS
    // ==========================================

    private function normalizeContacts(
        Request $request
    ): void {

        $contacts = $request->input('contacts');

        if (!is_array($contacts)) {

            return;

        }

        $contacts = array_filter(

            $contacts,

            function ($contact) {

                // Format yang salah tetap diteruskan
                // agar ditolak oleh validator.
    
                if (!is_array($contact)) {

                    return true;

                }

                $allowedKeys = [

                    'id',

                    'contact_name',

                    'position',

                    'phone',

                ];

                if (
                    array_diff(
                        array_keys($contact),
                        $allowedKeys
                    )
                ) {

                    return true;

                }

                // Kontak lama tidak boleh diabaikan.
    
                if (filled($contact['id'] ?? null)) {

                    return true;

                }

                // Abaikan kontak baru yang kosong.
    
                return filled(
                    $contact['contact_name'] ?? null
                )

                    || filled(
                        $contact['position'] ?? null
                    )

                    || filled(
                        $contact['phone'] ?? null
                    );

            }

        );

        $request->merge([

            'contacts' => array_values($contacts),

        ]);
    }

    // ==========================================
    // SYNCHRONIZE CUSTOMER CONTACTS
    // ==========================================

    private function syncContacts(
        Customer $customer,
        array $contacts
    ): void {

        // ==========================================
        // GET EXISTING CONTACTS
        // ==========================================

        $existingContacts = $customer

            ->contacts()

            ->lockForUpdate()

            ->get()

            ->keyBy('id');

        $retainedIds = [];

        // ==========================================
        // CREATE OR UPDATE CONTACTS
        // ==========================================

        foreach ($contacts as $index => $contact) {

            $contactData = [

                'contact_name' =>
                    $contact['contact_name'],

                'position' =>
                    $contact['position'] ?? null,

                'phone' =>
                    $contact['phone'] ?? null,

            ];

            $contactId = $contact['id'] ?? null;

            // ======================================
            // UPDATE EXISTING CONTACT
            // ======================================

            if ($contactId !== null) {

                $existingContact = $existingContacts

                    ->get((int) $contactId);

                // Proteksi tambahan kepemilikan kontak.

                if (!$existingContact) {

                    throw ValidationException::withMessages([

                        "contacts.{$index}.id" =>
                            'Kontak tidak ditemukan atau bukan milik Customer ini.',

                    ]);

                }

                $existingContact->fill($contactData);

                if ($existingContact->isDirty()) {

                    $existingContact->updated_by =
                        auth()->id();

                    $existingContact->save();

                }

                $retainedIds[] = $existingContact->id;

            } else {

                // ==================================
                // CREATE NEW CONTACT
                // ==================================

                $newContact = $customer

                    ->contacts()

                    ->create([

                        ...$contactData,

                        'created_by' => auth()->id(),

                        'updated_by' => auth()->id(),

                    ]);

                $retainedIds[] = $newContact->id;

            }

        }

        // ==========================================
        // DELETE REMOVED CONTACTS
        // ==========================================

        foreach ($existingContacts as $existingContact) {

            if (

                !in_array(

                    $existingContact->id,

                    $retainedIds,

                    true

                )

            ) {

                // Delete melalui Model agar event
                // Eloquent dan Observer tetap berjalan.

                $existingContact->delete();

            }

        }
    }

    // ==========================================
    // CHECK DUPLICATE CUSTOMER CODE
    // ==========================================

    private function isDuplicateCustomerCode(
        QueryException $exception
    ): bool {

        $errorCode = (int) (
            $exception->errorInfo[1] ?? 0
        );

        $message = strtolower(
            $exception->errorInfo[2]
            ?? $exception->getMessage()
        );

        return $errorCode === 1062

            && str_contains(

                $message,

                'customers_customer_code_unique'

            );
    }
}
