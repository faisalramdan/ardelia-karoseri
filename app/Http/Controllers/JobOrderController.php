<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreJobOrderRequest;
use App\Models\JobOrder;
use App\Models\JobOrderDocument;
use App\Models\Customer;
use App\Models\Project;
use App\Models\Pic;
use App\Services\JobOrderNumberService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Throwable;
use App\Http\Requests\UpdateJobOrderRequest;
use Illuminate\Support\Carbon;
use Illuminate\Http\Exceptions\HttpResponseException;
use App\Models\ActivityLog;

class JobOrderController extends Controller
{
    // ==========================================
    // INDEX JOB ORDER
    // ==========================================

    public function index(Request $request)
    {
        abort_unless($request->user()?->can('job-orders.view'), 403);

        // ==========================================
        // MASTER FILTER
        // ==========================================

        $projectTypes = Project::PROJECT_TYPES;

        $statuses = JobOrder::STATUSES;

        // ==========================================
        // VALIDASI FILTER
        // ==========================================

        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:150'],

            'project_type' => [
                'nullable',
                Rule::in(array_keys($projectTypes)),
            ],

            'status' => [
                'nullable',
                Rule::in(array_keys($statuses)),
            ],

            'pic_id' => [
                'nullable',
                'integer',
                'exists:pics,id',
            ],

            'date_from' => [
                'nullable',
                'date_format:Y-m-d',
            ],

            'date_to' => [
                'nullable',
                'date_format:Y-m-d',
                ...($request->filled('date_from')
                    ? ['after_or_equal:date_from']
                    : []),
            ],
        ]);

        // Semua PIC termasuk yang sudah tidak aktif.
        // Digunakan untuk filter histori transaksi.

        $pics = Pic::query()
            ->select('id', 'pic_name', 'status')
            ->orderBy('pic_name')
            ->get();

        // ==========================================
        // BASE QUERY
        // ==========================================

        $query = JobOrder::query();

        // ==========================================
        // FILTER TANGGAL
        // ==========================================

        if (!empty($validated['date_from'])) {
            $query->where(
                'job_order_date',
                '>=',
                $validated['date_from']
            );
        }

        if (!empty($validated['date_to'])) {
            $query->where(
                'job_order_date',
                '<=',
                $validated['date_to']
            );
        }

        // ==========================================
        // FILTER JENIS PROJECT
        // ==========================================

        if (!empty($validated['project_type'])) {
            $query->byType($validated['project_type']);
        }

        // ==========================================
        // FILTER PIC
        // ==========================================

        if (!empty($validated['pic_id'])) {
            $query->where(
                'pic_id',
                $validated['pic_id']
            );
        }

        // ==========================================
        // PENCARIAN
        // ==========================================

        $search = trim($validated['search'] ?? '');

        if ($search !== '') {

            $query->where(function ($q) use ($search) {

                $q->where(
                    'job_order_number',
                    'like',
                    "%{$search}%"
                )

                    ->orWhere(
                        'order_number',
                        'like',
                        "%{$search}%"
                    )

                    ->orWhere(
                        'vehicle_brand',
                        'like',
                        "%{$search}%"
                    )

                    ->orWhere(
                        'vehicle_type',
                        'like',
                        "%{$search}%"
                    )

                    ->orWhere(
                        'chassis_number',
                        'like',
                        "%{$search}%"
                    )

                    ->orWhere(
                        'engine_number',
                        'like',
                        "%{$search}%"
                    )

                    ->orWhere(
                        'plate_number',
                        'like',
                        "%{$search}%"
                    )

                    // Customer
                    ->orWhereHas('customer', function ($customer) use ($search) {

                        $customer->where(
                            'customer_name',
                            'like',
                            "%{$search}%"
                        );

                    })

                    // Project
                    ->orWhereHas('project', function ($project) use ($search) {

                        $project->where(
                            'project_name',
                            'like',
                            "%{$search}%"
                        );

                    })

                    // PIC
                    ->orWhereHas('pic', function ($pic) use ($search) {

                        $pic->where(
                            'pic_name',
                            'like',
                            "%{$search}%"
                        );

                    });

            });

        }

        // ==========================================
        // SUMMARY CARD
        // ==========================================

        $summary = (clone $query)
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $totalJobOrders = (int) $summary->sum();

        $totalActive = (int) $summary->get(
            JobOrder::STATUS_ACTIVE,
            0
        );

        $totalCompleted = (int) $summary->get(
            JobOrder::STATUS_COMPLETED,
            0
        );

        $totalCancelled = (int) $summary->get(
            JobOrder::STATUS_CANCELLED,
            0
        );

        // ==========================================
        // FILTER STATUS
        // ==========================================

        if (!empty($validated['status'])) {

            $query->where(
                'status',
                $validated['status']
            );

        }

        // ==========================================
        // DATA JOB ORDER
        // ==========================================

        $jobOrders = $query

            ->select([
                'id',
                'job_order_number',
                'job_order_date',
                'project_type',
                'customer_id',
                'project_id',
                'pic_id',
                'vehicle_brand',
                'vehicle_type',
                'chassis_number',
                'engine_number',
                'plate_number',
                'status',
                'created_by',
                'updated_by',
                'created_at',
                'updated_at',
            ])

            ->with([
                'customer:id,customer_name,customer_type',
                'project:id,project_name',
                'pic:id,pic_name',
                'creator:id,name',
                'updater:id,name',
            ])

            ->latest('job_order_date')
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        // ==========================================
        // RETURN VIEW
        // ==========================================

        return view('job-orders.index', compact(
            'jobOrders',
            'projectTypes',
            'statuses',
            'pics',
            'totalJobOrders',
            'totalActive',
            'totalCompleted',
            'totalCancelled'
        ));
    }

    // ==========================================
    // CREATE JOB ORDER
    // ==========================================

    public function create()
    {
        // ==========================================
        // PROTEKSI HAK AKSES HARGA
        // ==========================================

        abort_unless(

            auth()->user()?->can('job-orders.create') &&
            auth()->user()->can('job-orders.view-price') &&
            auth()->user()->can('job-orders.edit-price'),

            403,

            'Anda tidak memiliki akses untuk membuat Job Order dan mengisi Harga Project.'

        );

        // ==========================================
        // JENIS PROJECT
        // ==========================================

        $projectTypes = Project::PROJECT_TYPES;

        // ==========================================
        // MASTER CUSTOMER
        // ==========================================

        $customers = Customer::query()
            ->where('status', 'aktif')
            ->select([
                'id',
                'customer_code',
                'customer_name',
                'ppn_status',
            ])
            ->orderBy('customer_name')
            ->get();

        // ==========================================
        // MASTER PROJECT
        // ==========================================

        $projects = Project::active()
            ->whereIn(
                'project_type',
                array_keys($projectTypes)
            )
            ->select([
                'id',
                'project_code',
                'project_name',
                'project_type',
            ])
            ->orderBy('project_name')
            ->get();

        // ==========================================
        // MASTER PIC
        // ==========================================

        $pics = Pic::active()
            ->select([
                'id',
                'pic_code',
                'pic_name',
            ])
            ->orderBy('pic_name')
            ->get();

        // ==========================================
        // KATEGORI DOKUMEN
        // ==========================================

        $documentTypes = JobOrderDocument::DOCUMENT_TYPES;

        // ==========================================
        // DEFAULT VALUE
        // ==========================================

        $defaultDate = now()->toDateString();

        $defaultStatus = JobOrder::STATUS_ACTIVE;

        // ==========================================
        // RETURN VIEW
        // ==========================================

        return view('job-orders.create', compact(
            'projectTypes',
            'customers',
            'projects',
            'pics',
            'documentTypes',
            'defaultDate',
            'defaultStatus'
        ));
    }


    // ==========================================
    // STORE JOB ORDER
    // ==========================================

    public function store(
        StoreJobOrderRequest $request,
        JobOrderNumberService $numberService
    ) {
        abort_unless(
            $request->user()?->can('job-orders.create')
            && $request->user()->can('job-orders.view-price')
            && $request->user()->can('job-orders.edit-price'),
            403
        );

        $validated = $request->validated();

        // Pisahkan dokumen dari data utama Job Order.
        $documents = $validated['documents'] ?? [];

        unset($validated['documents']);

        // Daftar file untuk cleanup jika transaksi gagal.
        $uploadedFiles = [];

        try {

            $jobOrder = DB::transaction(function () use ($request, $validated, $documents, $numberService, &$uploadedFiles) {

                // ==================================
                // VALIDASI ULANG MASTER DATA
                // ==================================

                $this->validateActiveMasterData($validated);
                $this->validateDocumentAccess($documents, $request->user());

                // ==================================
                // GENERATE NOMOR JOB ORDER
                // ==================================

                $jobOrderNumber = $numberService->generate(
                    $validated['job_order_date']
                );

                // ==================================
                // SIMPAN JOB ORDER
                // ==================================
                $validated['ppn_status'] = Customer::find($validated['customer_id'] ?? null)?->ppn_status;
                $jobOrder = JobOrder::create([

                    ...$validated,

                    'job_order_number' => $jobOrderNumber,

                    'status' => JobOrder::STATUS_ACTIVE,

                ]);

                // ==================================
                // UPLOAD DOKUMEN
                // ==================================

                $this->saveJobOrderDocuments($jobOrder, $documents, $uploadedFiles);

                return $jobOrder;

            });

        } catch (Throwable $e) {

            // ======================================
            // CLEANUP FILE JIKA TRANSAKSI GAGAL
            // ======================================

            $this->cleanupUploadedFiles($uploadedFiles);

            if (
                $e instanceof ValidationException ||
                $e instanceof \Symfony\Component\HttpKernel\Exception\HttpExceptionInterface ||
                $e instanceof HttpResponseException
            ) {
                throw $e;
            }

            report($e);

            return back()
                ->withInput($request->except('documents'))
                ->with(
                    'error',
                    'Job Order gagal disimpan. Silakan coba kembali.'
                );
        }

        // ==========================================
        // REDIRECT BERHASIL
        // ==========================================

        return redirect()
            ->route('job-orders.index')
            ->with(
                'success',
                'Job Order ' . $jobOrder->job_order_number
                . ' berhasil ditambahkan.'
            );
    }


    // ==========================================
    // DETAIL JOB ORDER
    // ==========================================

    public function show(JobOrder $jobOrder)
    {
        // ==========================================
        // PROTEKSI AKSES DETAIL
        // ==========================================

        abort_unless(
            auth()->user()?->can('job-orders.detail'),
            403,
            'Anda tidak memiliki akses untuk melihat Detail Job Order.'
        );

        // ==========================================
        // PERMISSION HARGA PROJECT
        // ==========================================

        $canViewPrice = auth()->user()->can(
            'job-orders.view-price'
        );

        // ==========================================
        // KOLOM JOB ORDER
        // ==========================================

        $columns = [
            'id',
            'job_order_number',
            'job_order_date',
            'project_type',

            'customer_id',
            'order_number',
            'sales_name',
            'request_date',

            'vehicle_brand',
            'vehicle_type',
            'vehicle_year',
            'plate_number',
            'chassis_number',
            'engine_number',
            'unit_arrival_date',
            'target_completion_date',

            'project_id',
            'pic_id',
            'specification',

            'status',

            'completion_date',
            'completion_notes',
            'completed_by',
            'completed_at',

            'cancellation_reason',
            'cancelled_by',
            'cancelled_at',

            'created_by',
            'updated_by',
            'created_at',
            'updated_at',

            'consumer_name',
            'ppn_status',
            'job_description',
        ];

        // Harga hanya diambil jika user memiliki permission.

        if ($canViewPrice) {
            $columns[] = 'project_price';
            $columns[] = 'karoseri_price';
            $columns[] = 'price_difference';
        }

        // ==========================================
        // AMBIL DETAIL DAN RELATIONSHIP
        // ==========================================

        $jobOrder = JobOrder::query()
            ->select($columns)
            ->with([

                'customer:id,customer_code,customer_name,customer_type,phone,address',

                'project:id,project_code,project_name,project_type',

                'pic:id,pic_code,pic_name,phone,email',

                'creator:id,name',

                'updater:id,name',

                'completedBy:id,name',

                'cancelledBy:id,name',

                'documents' => function ($query) use ($canViewPrice) {

                    $query->select([
                        'id',
                        'job_order_id',
                        'document_name',
                        'document_type',
                        'original_name',
                        'mime_type',
                        'file_size',
                        'description',
                        'created_by',
                        'created_at',
                    ]);

                    if (!$canViewPrice) {

                        $query->whereIn(
                            'document_type',
                            JobOrderDocument::TECHNICAL_TYPES
                        );

                    }

                    $query->with('creator:id,name')
                        ->latest('id');

                },

            ])
            ->findOrFail($jobOrder->id);

        // ==========================================
        // PERMISSION ACTION
        // ==========================================

        $transactionLocks = $this->getTransactionLocks($jobOrder);

        $canEdit = $jobOrder->isActive()
            && auth()->user()->can('job-orders.edit');

        $canEditPrice = $canEdit
            && $canViewPrice
            && auth()->user()->can('job-orders.edit-price')
            && !$transactionLocks['lock_price'];

        $canComplete = $jobOrder->isActive()
            && auth()->user()->can('job-orders.complete');

        $canCancel = $jobOrder->isActive()
            && auth()->user()->can('job-orders.cancel')
            && !$transactionLocks['has_transactions'];

        $canPrint = auth()->user()->can(
            'job-orders.print'
        );

        // ==========================================
        // RETURN VIEW
        // ==========================================

        return view('job-orders.show', compact(
            'jobOrder',
            'canViewPrice',
            'canEdit',
            'canEditPrice',
            'canComplete',
            'canCancel',
            'canPrint',
            'transactionLocks',
        ));
    }


    // ==========================================
    // CEK TRANSAKSI TERKAIT JOB ORDER
    // ==========================================

    private function getTransactionLocks(JobOrder $jobOrder): array
    {
        // Akan diintegrasikan setelah modul
        // Barang Keluar dan Faktur Penjualan tersedia.

        $hasStockOut = false;

        $hasInvoice = false;

        $hasTransactions = $hasStockOut || $hasInvoice;

        return [

            'has_stock_out' => $hasStockOut,

            'has_invoice' => $hasInvoice,

            'has_transactions' => $hasTransactions,

            'lock_project' => $hasTransactions,

            'lock_vehicle' => $hasTransactions,

            'lock_customer' => $hasInvoice,

            'lock_price' => $hasInvoice,

            'lock_document_delete' => $hasTransactions,

        ];
    }


    // ==========================================
    // EDIT JOB ORDER
    // ==========================================

    public function edit(JobOrder $jobOrder)
    {
        // ==========================================
        // PROTEKSI PERMISSION
        // ==========================================

        $user = auth()->user();

        abort_unless(
            $user?->can('job-orders.edit'),
            403,
            'Anda tidak memiliki akses untuk mengubah Job Order.'
        );

        // ==========================================
        // PROTEKSI STATUS JOB ORDER
        // ==========================================

        if (!$jobOrder->isActive()) {

            return redirect()
                ->route('job-orders.index')
                ->with(
                    'error',
                    'Job Order yang sudah Completed atau Cancelled tidak dapat diubah.'
                );

        }

        // ==========================================
        // PROTEKSI TRANSAKSI
        // ==========================================

        $transactionLocks = $this->getTransactionLocks(
            $jobOrder
        );

        // ==========================================
        // PERMISSION HARGA PROJECT
        // ==========================================

        $canViewPrice = $user->can('job-orders.view-price');

        $canEditPrice = $canViewPrice
            && $user->can('job-orders.edit-price')
            && !$transactionLocks['lock_price'];

        // ==========================================
        // KOLOM JOB ORDER
        // ==========================================

        $columns = [

            'id',
            'job_order_number',
            'job_order_date',
            'project_type',

            'customer_id',
            'order_number',
            'sales_name',
            'request_date',

            'vehicle_brand',
            'vehicle_type',
            'vehicle_year',
            'plate_number',
            'chassis_number',
            'engine_number',
            'unit_arrival_date',
            'target_completion_date',

            'project_id',
            'pic_id',
            'specification',
            'status',

            'created_by',
            'updated_by',
            'created_at',
            'updated_at',
            'consumer_name',
            'ppn_status',
            'job_description',

        ];

        if ($canViewPrice) {

            $columns[] = 'project_price';
            $columns[] = 'karoseri_price';
            $columns[] = 'price_difference';

        }

        // ==========================================
        // AMBIL DATA JOB ORDER
        // ==========================================

        $jobOrder = JobOrder::query()
            ->select($columns)
            ->with([

                'customer:id,customer_code,customer_name,status',

                'project:id,project_code,project_name,project_type,status',

                'pic:id,pic_code,pic_name,status',

                'creator:id,name',

                'updater:id,name',

                'documents' => function ($query) use ($canViewPrice) {

                    $query->select([

                        'id',
                        'job_order_id',
                        'document_name',
                        'document_type',
                        'original_name',
                        'mime_type',
                        'file_size',
                        'description',
                        'created_by',
                        'created_at',

                    ]);

                    if (!$canViewPrice) {

                        $query->whereIn(
                            'document_type',
                            JobOrderDocument::TECHNICAL_TYPES
                        );

                    }

                    $query->with('creator:id,name')
                        ->latest('id');

                },

            ])
            ->findOrFail($jobOrder->id);

        // ==========================================
        // MASTER JENIS PROJECT
        // ==========================================

        $projectTypes = Project::PROJECT_TYPES;

        // ==========================================
        // MASTER CUSTOMER
        // ==========================================

        $selectedCustomerIds = collect([

            $jobOrder->customer_id,

        ])->filter()
            ->unique()
            ->values()
            ->all();

        $customers = Customer::query()
            ->select([

                'id',
                'customer_code',
                'customer_name',
                'status',
                'ppn_status',

            ])
            ->where(function ($query) use ($selectedCustomerIds) {

                $query->where('status', 'aktif')
                    ->orWhereIn('id', $selectedCustomerIds);

            })
            ->orderBy('customer_name')
            ->get();

        // ==========================================
        // MASTER PROJECT
        // ==========================================

        $projects = Project::query()
            ->select([

                'id',
                'project_code',
                'project_name',
                'project_type',
                'status',

            ])
            ->where(function ($query) use ($jobOrder, $projectTypes) {

                $query->where(function ($activeQuery) use ($projectTypes) {

                    $activeQuery->where('status', true)
                        ->whereIn(
                            'project_type',
                            array_keys($projectTypes)
                        );

                })->orWhere('id', $jobOrder->project_id);

            })
            ->orderBy('project_name')
            ->get();

        // ==========================================
        // MASTER PIC
        // ==========================================

        $pics = Pic::query()
            ->select([

                'id',
                'pic_code',
                'pic_name',
                'status',

            ])
            ->where(function ($query) use ($jobOrder) {

                $query->where('status', true)
                    ->orWhere('id', $jobOrder->pic_id);

            })
            ->orderBy('pic_name')
            ->get();

        // ==========================================
        // JENIS DOKUMEN
        // ==========================================

        $documentTypes = JobOrderDocument::DOCUMENT_TYPES;

        if (!$canViewPrice) {

            $documentTypes = array_intersect_key(

                $documentTypes,

                array_flip(
                    JobOrderDocument::TECHNICAL_TYPES
                )

            );

        }

        // ==========================================
        // PERMISSION DOKUMEN
        // ==========================================

        $canAddDocuments = true;

        $canDeleteDocuments =
            !$transactionLocks['lock_document_delete'];

        // ==========================================
        // RETURN VIEW
        // ==========================================

        return view('job-orders.edit', compact(

            'jobOrder',

            'projectTypes',

            'customers',

            'projects',

            'pics',

            'documentTypes',

            'transactionLocks',

            'canViewPrice',

            'canEditPrice',

            'canAddDocuments',

            'canDeleteDocuments',

        ));
    }

    // ==========================================
    // VALIDASI MASTER DATA AKTIF
    // ==========================================

    private function validateActiveMasterData(array $data): void
    {
        // ==========================================
        // VALIDASI CUSTOMER
        // ==========================================

        $customerIds = collect([
            $data['customer_id'] ?? null,
        ])
            ->filter()
            ->unique()
            ->sort()
            ->values();

        $customers = Customer::query()
            ->whereIn('id', $customerIds->all())
            ->orderBy('id')
            ->lockForUpdate()
            ->get()
            ->keyBy('id');

        // Validasi Customer.
        if (!empty($data['customer_id'])) {

            $customer = $customers->get(
                $data['customer_id']
            );

            if (!$customer || $customer->status !== 'aktif') {

                throw ValidationException::withMessages([
                    'customer_id' =>
                        'Customer sudah tidak aktif atau tidak ditemukan.',
                ]);

            }
        }

        // ==========================================
        // VALIDASI PROJECT
        // ==========================================

        $project = Project::query()
            ->where('id', $data['project_id'])
            ->lockForUpdate()
            ->first();

        if (
            !$project ||
            !$project->status ||
            $project->project_type !== $data['project_type']
        ) {

            throw ValidationException::withMessages([
                'project_id' =>
                    'Project sudah tidak aktif atau tidak sesuai dengan Jenis Project.',
            ]);

        }

        // ==========================================
        // VALIDASI PIC
        // ==========================================

        $pic = Pic::query()
            ->where('id', $data['pic_id'])
            ->lockForUpdate()
            ->first();

        if (!$pic || !$pic->status) {

            throw ValidationException::withMessages([
                'pic_id' =>
                    'PIC sudah tidak aktif atau tidak ditemukan.',
            ]);

        }
    }


    // ==========================================
    // UPDATE JOB ORDER
    // ==========================================

    public function update(
        UpdateJobOrderRequest $request,
        JobOrder $jobOrder
    ) {
        $validated = $request->validated();

        $documents = $validated['documents'] ?? [];

        unset($validated['documents']);

        $uploadedFiles = [];

        try {

            DB::transaction(function () use ($request, $jobOrder, $validated, $documents, &$uploadedFiles) {

                // Lock Job Order

                $jobOrder = JobOrder::query()
                    ->lockForUpdate()
                    ->findOrFail($jobOrder->id);

                // Proteksi Status

                $this->ensureJobOrderActive($jobOrder);

                // Proteksi Transaksi dan Permission

                $transactionLocks = $this->getTransactionLocks(
                    $jobOrder
                );

                $this->validateUpdateProtection(
                    $jobOrder,
                    $validated,
                    $transactionLocks,
                    $request->user()
                );

                // Validasi Master Data

                $this->validateUpdateMasterData(
                    $jobOrder,
                    $validated
                );

                // Validasi Tanggal

                $this->validateUpdateDates(
                    $jobOrder,
                    $validated
                );

                // Validasi Permission Dokumen

                $this->validateDocumentAccess(
                    $documents,
                    $request->user()
                );

                // Update Job Order

                $jobOrder->fill($validated);
                if ($jobOrder->isDirty('customer_id') || blank($jobOrder->ppn_status)) {
                    $jobOrder->ppn_status = Customer::find($jobOrder->customer_id)?->ppn_status;
                }
                if ($jobOrder->isDirty()) {

                    $jobOrder->save();

                }

                // Simpan Dokumen Baru

                $this->saveJobOrderDocuments(
                    $jobOrder,
                    $documents,
                    $uploadedFiles
                );

            });

        } catch (Throwable $e) {

            // Hapus file jika database transaction gagal

            $this->cleanupUploadedFiles($uploadedFiles);

            if (
                $e instanceof ValidationException ||
                $e instanceof \Symfony\Component\HttpKernel\Exception\HttpExceptionInterface ||
                $e instanceof HttpResponseException
            ) {

                throw $e;

            }

            report($e);

            return back()
                ->withInput($request->except([
                    'documents',
                    'project_price',
                ]))
                ->with(
                    'error',
                    'Job Order gagal diperbarui. Silakan coba kembali.'
                );

        }

        return redirect()
            ->route('job-orders.index')
            ->with(
                'success',
                'Job Order ' . $jobOrder->job_order_number .
                ' berhasil diperbarui.'
            );
    }

    // ==========================================
    // COMPLETE JOB ORDER
    // ==========================================

    public function complete(
        Request $request,
        JobOrder $jobOrder
    ) {
        abort_unless(
            $request->user()?->can('job-orders.complete'),
            403,
            'Anda tidak memiliki akses untuk menyelesaikan Job Order.'
        );

        $validated = $request->validate([

            'completion_date' => [
                'required',
                'date_format:Y-m-d',
                'before_or_equal:today',
            ],

            'completion_notes' => [
                'nullable',
                'string',
                'max:5000',
            ],

        ], [

            'completion_date.required' =>
                'Tanggal selesai wajib diisi.',

            'completion_date.date_format' =>
                'Format tanggal selesai tidak valid.',

            'completion_date.before_or_equal' =>
                'Tanggal selesai tidak boleh melebihi hari ini.',

        ]);

        DB::transaction(function () use ($jobOrder, $validated, $request) {

            $jobOrder = JobOrder::query()
                ->lockForUpdate()
                ->findOrFail($jobOrder->id);

            $this->ensureJobOrderActive($jobOrder);

            $completionDate = Carbon::parse(
                $validated['completion_date']
            )->startOfDay();

            // Tanggal selesai tidak boleh sebelum tanggal JO

            if (
                $completionDate->lt(
                    $jobOrder->job_order_date->copy()->startOfDay()
                )
            ) {

                throw ValidationException::withMessages([

                    'completion_date' =>
                        'Tanggal selesai tidak boleh sebelum tanggal Job Order.',

                ]);

            }

            // Tanggal selesai tidak boleh sebelum unit masuk

            if (
                $jobOrder->unit_arrival_date &&
                $completionDate->lt(
                    $jobOrder->unit_arrival_date->copy()->startOfDay()
                )
            ) {

                throw ValidationException::withMessages([

                    'completion_date' =>
                        'Tanggal selesai tidak boleh sebelum tanggal unit masuk.',

                ]);

            }

            // Update Status Job Order

            $jobOrder->update([

                'status' => JobOrder::STATUS_COMPLETED,

                'completion_date' =>
                    $validated['completion_date'],

                'completion_notes' =>
                    $validated['completion_notes'] ?? null,

                'completed_by' => $request->user()->id,

                'completed_at' => now(),

            ]);

        });

        return redirect()
            ->route('job-orders.index')
            ->with(
                'success',
                'Job Order ' . $jobOrder->job_order_number .
                ' berhasil diselesaikan.'
            );
    }

    // ==========================================
    // CANCEL JOB ORDER
    // ==========================================

    public function cancel(
        Request $request,
        JobOrder $jobOrder
    ) {
        abort_unless(
            $request->user()?->can('job-orders.cancel'),
            403,
            'Anda tidak memiliki akses untuk membatalkan Job Order.'
        );

        $validated = $request->validate([

            'cancellation_reason' => [
                'required',
                'string',
                'min:5',
                'max:5000',
            ],

        ], [

            'cancellation_reason.required' =>
                'Alasan pembatalan wajib diisi.',

            'cancellation_reason.min' =>
                'Alasan pembatalan minimal 5 karakter.',

            'cancellation_reason.max' =>
                'Alasan pembatalan maksimal 5000 karakter.',

        ]);

        DB::transaction(function () use ($jobOrder, $validated, $request) {

            $jobOrder = JobOrder::query()
                ->lockForUpdate()
                ->findOrFail($jobOrder->id);

            $this->ensureJobOrderActive($jobOrder);

            $transactionLocks = $this->getTransactionLocks(
                $jobOrder
            );

            // Proteksi Barang Keluar dan Faktur Penjualan

            if ($transactionLocks['has_transactions']) {

                throw ValidationException::withMessages([

                    'cancellation_reason' =>
                        'Job Order tidak dapat dibatalkan karena sudah memiliki transaksi terkait. Selesaikan transaksi tersebut terlebih dahulu.',

                ]);

            }

            // Update Status Job Order

            $jobOrder->update([

                'status' => JobOrder::STATUS_CANCELLED,

                'cancellation_reason' =>
                    $validated['cancellation_reason'],

                'cancelled_by' => $request->user()->id,

                'cancelled_at' => now(),

            ]);

        });

        return redirect()
            ->route('job-orders.index')
            ->with(
                'success',
                'Job Order ' . $jobOrder->job_order_number .
                ' berhasil dibatalkan.'
            );
    }

    // ==========================================
    // UPLOAD DOKUMEN JOB ORDER
    // ==========================================

    public function uploadDocuments(
        Request $request,
        JobOrder $jobOrder
    ) {
        abort_unless(
            $request->user()?->can('job-orders.edit'),
            403,
            'Anda tidak memiliki akses untuk menambahkan dokumen.'
        );

        $validated = $request->validate([

            'documents' => [
                'required',
                'array',
                'min:1',
                'max:10',
            ],

            'documents.*' => [
                'required',
                'array:file,document_name,document_type,description',
            ],

            'documents.*.file' => [
                'required',
                'file',
                'mimes:pdf,jpg,jpeg,png,webp',
                'max:5120',
            ],

            'documents.*.document_name' => [
                'nullable',
                'string',
                'max:255',
            ],

            'documents.*.document_type' => [
                'required',
                Rule::in(array_keys(
                    JobOrderDocument::DOCUMENT_TYPES
                )),
            ],

            'documents.*.description' => [
                'nullable',
                'string',
                'max:2000',
            ],

        ]);

        $documents = $validated['documents'];

        $uploadedFiles = [];

        try {

            DB::transaction(function () use ($jobOrder, $documents, $request, &$uploadedFiles) {

                $jobOrder = JobOrder::query()
                    ->lockForUpdate()
                    ->findOrFail($jobOrder->id);

                $this->ensureJobOrderActive($jobOrder);

                $this->validateDocumentAccess(
                    $documents,
                    $request->user()
                );

                $this->saveJobOrderDocuments(
                    $jobOrder,
                    $documents,
                    $uploadedFiles
                );

            });

        } catch (Throwable $e) {

            $this->cleanupUploadedFiles($uploadedFiles);

            if (
                $e instanceof ValidationException ||
                $e instanceof \Symfony\Component\HttpKernel\Exception\HttpExceptionInterface ||
                $e instanceof HttpResponseException
            ) {

                throw $e;

            }

            report($e);

            return back()->with(
                'error',
                'Dokumen gagal diunggah. Silakan coba kembali.'
            );

        }

        return back()->with(
            'success',
            'Dokumen Job Order berhasil ditambahkan.'
        );
    }

    // ==========================================
    // DOWNLOAD DOKUMEN JOB ORDER
    // ==========================================

    public function downloadDocument(
        Request $request,
        JobOrder $jobOrder,
        JobOrderDocument $document
    ) {
        abort_unless(
            $request->user()?->can('job-orders.detail'),
            403,
            'Anda tidak memiliki akses untuk melihat dokumen.'
        );

        // Pastikan dokumen milik Job Order terkait

        abort_unless(
            (int) $document->job_order_id === (int) $jobOrder->id,
            404
        );

        // Proteksi Dokumen Komersial

        if ($document->isRestricted()) {

            abort_unless(
                $request->user()->can('job-orders.view-price'),
                403,
                'Anda tidak memiliki akses untuk mengunduh dokumen ini.'
            );

        }

        $disk = Storage::disk('job_orders');

        abort_unless(
            $disk->exists($document->file_path),
            404,
            'File dokumen tidak ditemukan.'
        );

        // Nama file yang aman untuk response download

        $downloadName = basename(
            str_replace('\\', '/', $document->original_name)
        );

        $downloadName = preg_replace(
            '/[\x00-\x1F\x7F]/',
            '_',
            $downloadName
        );

        if (!$downloadName) {

            $downloadName = 'document-' . $document->id;

        }


        // ==========================================
        // PREPARE DOWNLOAD RESPONSE
        // ==========================================

        $response = $disk->download(
            $document->file_path,
            $downloadName,
            [
                'Cache-Control' => 'private, no-store',
                'X-Content-Type-Options' => 'nosniff',
            ]
        );

        // ==========================================
        // ACTIVITY LOG DOWNLOAD DOCUMENT
        // ==========================================

        $this->writeJobOrderActivityLog(
            $jobOrder,
            'Document Downloaded',
            $document
        );

        return $response;

    }

    // ==========================================
    // DELETE DOKUMEN JOB ORDER
    // ==========================================

    public function deleteDocument(
        Request $request,
        JobOrder $jobOrder,
        JobOrderDocument $document
    ) {
        abort_unless(
            $request->user()?->can('job-orders.edit'),
            403,
            'Anda tidak memiliki akses untuk menghapus dokumen.'
        );

        abort_unless(
            (int) $document->job_order_id === (int) $jobOrder->id,
            404
        );

        DB::transaction(function () use ($request, $jobOrder, $document) {

            $jobOrder = JobOrder::query()
                ->lockForUpdate()
                ->findOrFail($jobOrder->id);

            $this->ensureJobOrderActive($jobOrder);

            $transactionLocks = $this->getTransactionLocks(
                $jobOrder
            );

            if ($transactionLocks['lock_document_delete']) {

                throw ValidationException::withMessages([

                    'document' =>
                        'Dokumen tidak dapat dihapus karena Job Order sudah memiliki transaksi terkait.',

                ]);

            }

            $document = $jobOrder->documents()
                ->lockForUpdate()
                ->findOrFail($document->id);

            // Proteksi Dokumen Terbatas

            if ($document->isRestricted()) {

                abort_unless(
                    $request->user()->can('job-orders.view-price'),
                    403,
                    'Anda tidak memiliki akses untuk menghapus dokumen ini.'
                );

            }

            $filePath = $document->file_path;

            // Hapus record database

            $document->delete();

            // Hapus file setelah database berhasil commit

            DB::afterCommit(function () use ($filePath) {

                try {

                    $disk = Storage::disk('job_orders');

                    if (
                        $disk->exists($filePath) &&
                        !$disk->delete($filePath)
                    ) {

                        throw new \RuntimeException(
                            'Gagal menghapus file dokumen Job Order.'
                        );

                    }

                } catch (Throwable $e) {

                    report($e);

                }

            });

        });

        return back()->with(
            'success',
            'Record dokumen Job Order berhasil dihapus.'
        );
    }

    // ==========================================
    // PRINT JOB ORDER
    // ==========================================


    // ==========================================
    // PRINT JOB ORDER
    // ==========================================

    public function print(
        Request $request,
        JobOrder $jobOrder
    ) {
        // ==========================================
        // PROTEKSI PERMISSION
        // ==========================================

        abort_unless(
            $request->user()?->can('job-orders.print'),
            403,
            'Anda tidak memiliki akses untuk mencetak Job Order.'
        );

        // ==========================================
        // PERMISSION HARGA PROJECT
        // ==========================================

        $canViewPrice = $request->user()->can(
            'job-orders.view-price'
        );

        // ==========================================
        // KOLOM JOB ORDER
        // ==========================================

        $columns = [

            'id',
            'job_order_number',
            'job_order_date',
            'project_type',

            'customer_id',
            'order_number',
            'sales_name',
            'request_date',

            'vehicle_brand',
            'vehicle_type',
            'vehicle_year',
            'plate_number',
            'chassis_number',
            'engine_number',
            'unit_arrival_date',
            'target_completion_date',

            'project_id',
            'pic_id',
            'specification',

            'status',

            'completion_date',
            'completion_notes',
            'completed_by',
            'completed_at',

            'cancellation_reason',
            'cancelled_by',
            'cancelled_at',

            'created_by',
            'updated_by',
            'created_at',
            'updated_at',

            'consumer_name',
            'ppn_status',
            'job_description',

        ];

        // Harga hanya diambil jika memiliki permission.

        if ($canViewPrice) {

            $columns[] = 'project_price';
            $columns[] = 'karoseri_price';
            $columns[] = 'price_difference';

        }

        // ==========================================
        // AMBIL DATA JOB ORDER
        // ==========================================

        $jobOrder = JobOrder::query()
            ->select($columns)
            ->with([

                'customer:id,customer_code,customer_name,customer_type,phone,address',

                'project:id,project_code,project_name,project_type',

                'pic:id,pic_code,pic_name,phone',

                'creator:id,name',

                'updater:id,name',

                'completedBy:id,name',

                'cancelledBy:id,name',

            ])
            ->findOrFail($jobOrder->id);

        // ==========================================
        // WEBSITE SETTING
        // ==========================================

        $websiteSetting = \App\Models\WebsiteSetting::query()
            ->first();

        // ==========================================
        // INFORMASI PENCETAKAN
        // ==========================================

        $printedBy = $request->user()->name;

        $printedAt = now();

        // ==========================================
        // RETURN PRINT VIEW
        // ==========================================


        // ==========================================
        // PREPARE PRINT RESPONSE
        // ==========================================

        $response = response()
            ->view('job-orders.print', compact(

                'jobOrder',

                'canViewPrice',

                'websiteSetting',

                'printedBy',

                'printedAt',

            ))
            ->header(
                'Cache-Control',
                'private, no-store'
            );

        // ==========================================
        // ACTIVITY LOG PRINT PREVIEW
        // ==========================================

        $this->writeJobOrderActivityLog(
            $jobOrder,
            'Print Preview'
        );

        return $response;

    }


    // ==========================================
    // VALIDASI STATUS AKTIF JOB ORDER
    // ==========================================

    private function ensureJobOrderActive(
        JobOrder $jobOrder
    ): void {

        if (!$jobOrder->isActive()) {

            throw ValidationException::withMessages([

                'job_order' =>
                    'Job Order yang sudah Completed atau Cancelled tidak dapat diubah.',

            ]);

        }
    }


    // ==========================================
    // VALIDASI PROTEKSI UPDATE JOB ORDER
    // ==========================================

    private function validateUpdateProtection(
        JobOrder $jobOrder,
        array $data,
        array $locks,
        \App\Models\User $user
    ): void {

        $candidate = clone $jobOrder;

        $candidate->fill($data);

        // ==========================================
        // PROTEKSI HARGA PROJECT
        // ==========================================

        $canEditPrice =
            $user->can('job-orders.view-price') &&
            $user->can('job-orders.edit-price');

        if (
            array_intersect_key($data, array_flip(['project_price', 'karoseri_price', 'price_difference']))
            && !$canEditPrice
        ) {
            abort(403, 'Anda tidak memiliki akses untuk mengubah harga.');
        }

        // ==========================================
        // FIELD YANG TERKUNCI
        // ==========================================

        $lockedFields = [];

        if ($locks['lock_project']) {

            $lockedFields = array_merge(
                $lockedFields,
                [
                    'project_type',
                    'project_id',
                ]
            );

        }

        if ($locks['lock_vehicle']) {

            $lockedFields = array_merge(
                $lockedFields,
                [
                    'vehicle_brand',
                    'vehicle_type',
                    'vehicle_year',
                    'chassis_number',
                    'engine_number',
                ]
            );

        }

        if ($locks['lock_customer']) {

            $lockedFields = array_merge(
                $lockedFields,
                [
                    'customer_id',
                    'order_number',
                    'request_date',
                ]
            );

        }

        if ($locks['lock_price']) {

            array_push($lockedFields, 'project_price', 'karoseri_price', 'price_difference');

        }

        // ==========================================
        // LABEL FIELD
        // ==========================================

        $fieldLabels = [

            'project_type' => 'Jenis Project',

            'project_id' => 'Project',

            'vehicle_brand' => 'Merk Kendaraan',

            'vehicle_type' => 'Tipe Kendaraan',

            'vehicle_year' => 'Tahun Kendaraan',

            'chassis_number' => 'Nomor Rangka',

            'engine_number' => 'Nomor Mesin',

            'customer_id' => 'Customer',

            'order_number' => 'Nomor Pemesanan',

            'request_date' => 'Tanggal Surat',

            'project_price' => 'Harga Project',
            'karoseri_price' => 'Harga Karoseri',
            'price_difference' => 'Selisih Harga',

        ];

        // ==========================================
        // VALIDASI PERUBAHAN FIELD TERKUNCI
        // ==========================================

        $errors = [];

        foreach (array_unique($lockedFields) as $field) {

            if ($candidate->isDirty($field)) {

                $label = $fieldLabels[$field] ?? $field;

                $errors[$field] =
                    $label .
                    ' tidak dapat diubah karena Job Order sudah memiliki transaksi terkait.';

            }

        }

        if (!empty($errors)) {

            throw ValidationException::withMessages(
                $errors
            );

        }
    }

    // ==========================================
    // VALIDASI MASTER DATA UPDATE JOB ORDER
    // ==========================================

    private function validateUpdateMasterData(
        JobOrder $jobOrder,
        array $data
    ): void {

        // Gabungkan data lama dan data baru

        $effectiveData = array_replace(

            $jobOrder->only([

                'project_type',

                'customer_id',

                'project_id',

                'pic_id',

            ]),

            $data

        );

        // ==========================================
        // VALIDASI CUSTOMER WAJIB
        // ==========================================

        if (
            $effectiveData['project_type'] !== 'internal_service' &&
            empty($effectiveData['customer_id'])
        ) {

            throw ValidationException::withMessages([

                'customer_id' =>
                    'Customer wajib dipilih untuk Produksi dan Service.',

            ]);

        }

        // ==========================================
        // LOCK CUSTOMER
        // ==========================================

        $customerIds = collect([

            $effectiveData['customer_id'],

        ])->filter()
            ->unique()
            ->sort()
            ->values();

        $customers = Customer::query()
            ->whereIn('id', $customerIds->all())
            ->orderBy('id')
            ->lockForUpdate()
            ->get()
            ->keyBy('id');

        // ==========================================
        // VALIDASI CUSTOMER
        // ==========================================

        if (!empty($effectiveData['customer_id'])) {

            $customer = $customers->get(
                $effectiveData['customer_id']
            );

            $customerChanged =
                (int) $effectiveData['customer_id'] !==
                (int) $jobOrder->customer_id;

            if (
                !$customer ||
                (
                    $customerChanged &&
                    $customer->status !== 'aktif'
                )
            ) {

                throw ValidationException::withMessages([

                    'customer_id' =>
                        'Customer pengganti harus berstatus aktif.',

                ]);

            }

        }

        // ==========================================
        // VALIDASI PROJECT
        // ==========================================

        $project = Project::query()
            ->where('id', $effectiveData['project_id'])
            ->lockForUpdate()
            ->first();

        $projectChanged =
            (int) $effectiveData['project_id'] !==
            (int) $jobOrder->project_id;

        $projectTypeChanged =
            $effectiveData['project_type'] !==
            $jobOrder->project_type;

        if (!$project) {

            throw ValidationException::withMessages([

                'project_id' =>
                    'Project tidak ditemukan.',

            ]);

        }

        if (
            ($projectChanged || $projectTypeChanged) &&
            !$project->status
        ) {

            throw ValidationException::withMessages([

                'project_id' =>
                    'Project pengganti harus berstatus aktif.',

            ]);

        }

        if (
            ($projectChanged || $projectTypeChanged) &&
            $project->project_type !== $effectiveData['project_type']
        ) {

            throw ValidationException::withMessages([

                'project_id' =>
                    'Project tidak sesuai dengan Jenis Project yang dipilih.',

            ]);

        }

        // ==========================================
        // VALIDASI PIC
        // ==========================================

        $pic = Pic::query()
            ->where('id', $effectiveData['pic_id'])
            ->lockForUpdate()
            ->first();

        $picChanged =
            (int) $effectiveData['pic_id'] !==
            (int) $jobOrder->pic_id;

        if (
            !$pic ||
            ($picChanged && !$pic->status)
        ) {

            throw ValidationException::withMessages([

                'pic_id' =>
                    'Pelaksana Project pengganti harus berstatus aktif.',

            ]);

        }
    }


    // ==========================================
    // VALIDASI TANGGAL UPDATE JOB ORDER
    // ==========================================

    private function validateUpdateDates(
        JobOrder $jobOrder,
        array $data
    ): void {

        $candidate = clone $jobOrder;

        $candidate->fill($data);

        $targetDate = $candidate->target_completion_date;

        $arrivalDate = $candidate->unit_arrival_date;

        if (!$targetDate) {

            return;

        }

        if ($targetDate->lt($candidate->job_order_date)) {

            throw ValidationException::withMessages([

                'target_completion_date' =>
                    'Target selesai tidak boleh sebelum tanggal Job Order.',

            ]);

        }

        if (
            $arrivalDate &&
            $targetDate->lt($arrivalDate)
        ) {

            throw ValidationException::withMessages([

                'target_completion_date' =>
                    'Target selesai tidak boleh sebelum tanggal unit masuk.',

            ]);

        }
    }


    // ==========================================
    // VALIDASI AKSES KATEGORI DOKUMEN
    // ==========================================

    private function validateDocumentAccess(
        array $documents,
        \App\Models\User $user
    ): void {

        if ($user->can('job-orders.view-price')) {

            return;

        }

        foreach ($documents as $index => $document) {

            if (
                !in_array(

                    $document['document_type'],

                    JobOrderDocument::TECHNICAL_TYPES,

                    true

                )
            ) {

                throw ValidationException::withMessages([

                    "documents.{$index}.document_type" =>
                        'Anda tidak memiliki akses untuk menambahkan kategori dokumen ini.',

                ]);

            }

        }
    }


    // ==========================================
    // SIMPAN DOKUMEN JOB ORDER
    // ==========================================

    private function saveJobOrderDocuments(
        JobOrder $jobOrder,
        array $documents,
        array &$uploadedFiles
    ): void {

        foreach ($documents as $document) {

            $file = $document['file'];

            // Simpan file ke private storage

            $path = $file->store(

                (string) $jobOrder->id,

                'job_orders'

            );

            if (!$path) {

                throw new \RuntimeException(
                    'Gagal menyimpan file dokumen.'
                );

            }

            // Catat file untuk kebutuhan rollback

            $uploadedFiles[] = $path;

            // Simpan metadata dokumen

            $jobOrder->documents()->create([

                'document_name' =>
                    $document['document_name'] ??
                    $file->getClientOriginalName(),

                'document_type' =>
                    $document['document_type'],

                'original_name' =>
                    $file->getClientOriginalName(),

                'file_path' => $path,

                'mime_type' => $file->getMimeType(),

                'file_size' => $file->getSize(),

                'description' =>
                    $document['description'] ?? null,

            ]);

        }
    }

    // ==========================================
    // CLEANUP FILE DOKUMEN
    // ==========================================

    private function cleanupUploadedFiles(
        array $uploadedFiles
    ): void {

        foreach ($uploadedFiles as $path) {

            try {

                $disk = Storage::disk('job_orders');

                if (
                    $disk->exists($path) &&
                    !$disk->delete($path)
                ) {

                    throw new \RuntimeException(
                        'Gagal membersihkan file dokumen Job Order.'
                    );

                }

            } catch (Throwable $e) {

                report($e);

            }

        }
    }

    // ==========================================
    // WRITE JOB ORDER ACTIVITY LOG
    // ==========================================

    private function writeJobOrderActivityLog(
        JobOrder $jobOrder,
        string $description,
        ?JobOrderDocument $document = null
    ): void {

        $properties = [
            'job_order_id' => $jobOrder->id,
            'job_order_number' => $jobOrder->job_order_number,
        ];

        if ($document) {
            $properties['document_id'] = $document->id;
        }

        ActivityLog::create([
            'user_id' => auth()->id(),
            'log_name' => 'JobOrder',
            'description' => $description,
            'subject_type' => $document
                ? JobOrderDocument::class
                : JobOrder::class,
            'subject_id' => $document
                ? $document->id
                : $jobOrder->id,
            'properties' => $properties,
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);
    }

}
