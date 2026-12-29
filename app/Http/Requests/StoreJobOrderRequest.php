<?php

namespace App\Http\Requests;

use App\Models\Project;
use App\Models\JobOrderDocument;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreJobOrderRequest extends FormRequest
{
    // ==========================================
    // AUTHORIZATION
    // ==========================================

    public function authorize(): bool
    {
        $user = $this->user();

        return $user
            && $user->can('job-orders.create')
            && $user->can('job-orders.view-price')
            && $user->can('job-orders.edit-price');
    }

    // ==========================================
    // VALIDATION RULES
    // ==========================================

    public function rules(): array
    {
        return [

            // ==================================
            // INFORMASI JOB ORDER
            // ==================================

            'job_order_date' => [
                'required',
                'date_format:Y-m-d',
                'after_or_equal:1900-01-01',
            ],

            'project_type' => [
                'required',
                'string',
                Rule::in(array_keys(Project::PROJECT_TYPES)),
            ],

            'customer_id' => [
                'nullable',
                'required_unless:project_type,internal_service',
                'integer',
                Rule::exists('customers', 'id')
                    ->where('status', 'aktif'),
            ],

            'order_number' => [
                'nullable',
                'string',
                'max:100',
            ],

            'sales_name' => [
                'nullable',
                'string',
                'max:150',
            ],

            'request_date' => [
                'nullable',
                'date_format:Y-m-d',
            ],

            // ==================================
            // INFORMASI KENDARAAN
            // ==================================

            'vehicle_brand' => [
                'required',
                'string',
                'max:100',
            ],

            'vehicle_type' => [
                'nullable',
                'string',
                'max:100',
            ],

            'vehicle_year' => [
                'nullable',
                'integer',
                'min:1900',
                'max:' . (now()->year + 1),
            ],

            'plate_number' => [
                'nullable',
                'string',
                'max:20',
            ],

            'chassis_number' => [
                'nullable',
                'string',
                'max:100',
            ],

            'engine_number' => [
                'nullable',
                'string',
                'max:100',
            ],

            'unit_arrival_date' => [
                'nullable',
                'date_format:Y-m-d',
            ],

            'target_completion_date' => [
                'nullable',
                'date_format:Y-m-d',
                'after_or_equal:job_order_date',

                ...($this->filled('unit_arrival_date')
                    ? ['after_or_equal:unit_arrival_date']
                    : []),
            ],

            // ==================================
            // INFORMASI PENGERJAAN
            // ==================================

            'project_id' => [
                'required',
                'integer',

                Rule::exists('projects', 'id')
                    ->where('status', true)
                    ->where(
                        'project_type',
                        is_string($this->input('project_type'))
                        ? $this->input('project_type')
                        : ''
                    ),
            ],

            'pic_id' => [
                'required',
                'integer',
                Rule::exists('pics', 'id')
                    ->where('status', true),
            ],

            'project_price' => [
                'required',
                'numeric',
                'min:0',
                'decimal:0,2',
                'regex:/^\d{1,16}(\.\d{1,2})?$/',
            ],

            'specification' => [
                'nullable',
                'string',
                'max:10000',
            ],

            // ==================================
            // LAMPIRAN DOKUMEN
            // ==================================

            'documents' => [
                'nullable',
                'array',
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
                'string',
                Rule::in(
                    array_keys(JobOrderDocument::DOCUMENT_TYPES)
                ),
            ],

            'documents.*.description' => [
                'nullable',
                'string',
                'max:2000',
            ],

            'consumer_name' => ['nullable', 'string', 'max:150'],
            'job_description' => ['required', 'string', 'max:10000'],
            'karoseri_price' => ['nullable', 'regex:/^\d{1,16}(\.\d{1,2})?$/'],
            'price_difference' => ['nullable', 'regex:/^\d{1,16}(\.\d{1,2})?$/'],
        ];
    }

    // ==========================================
    // VALIDATION MESSAGES
    // ==========================================

    public function messages(): array
    {
        return [
            'job_order_date.required' =>
                'Tanggal Job Order wajib diisi.',

            'job_order_date.date_format' =>
                'Format tanggal Job Order tidak valid.',

            'project_type.required' =>
                'Jenis Project wajib dipilih.',

            'project_type.in' =>
                'Jenis Project tidak valid.',

            'customer_id.required_unless' =>
                'Customer wajib dipilih untuk Produksi dan Service.',

            'customer_id.exists' =>
                'Customer tidak ditemukan atau sudah tidak aktif.',

            'vehicle_brand.required' =>
                'Merk kendaraan wajib diisi.',

            'vehicle_year.integer' =>
                'Tahun kendaraan harus berupa angka.',

            'vehicle_year.min' =>
                'Tahun kendaraan tidak valid.',

            'vehicle_year.max' =>
                'Tahun kendaraan melebihi batas yang diperbolehkan.',

            'project_id.required' =>
                'Project wajib dipilih.',

            'project_id.exists' =>
                'Project tidak aktif atau tidak sesuai dengan Jenis Project.',

            'pic_id.required' =>
                'Pelaksana Project wajib dipilih.',

            'pic_id.exists' =>
                'PIC tidak ditemukan atau sudah tidak aktif.',

            'project_price.required' =>
                'Harga Project wajib diisi.',

            'project_price.numeric' =>
                'Harga Project harus berupa angka.',

            'project_price.min' =>
                'Harga Project tidak boleh kurang dari Rp 0.',

            'project_price.decimal' =>
                'Harga Project maksimal memiliki dua angka desimal.',

            'project_price.regex' =>
                'Format atau nominal Harga Project tidak valid.',

            'target_completion_date.after_or_equal' =>
                'Target selesai tidak boleh sebelum tanggal JO atau tanggal unit masuk.',

            'documents.max' =>
                'Maksimal 10 dokumen dalam satu kali penyimpanan.',

            'documents.*.file.required' =>
                'File dokumen wajib dipilih.',

            'documents.*.file.mimes' =>
                'Format dokumen harus PDF, JPG, JPEG, PNG, atau WebP.',

            'documents.*.file.max' =>
                'Ukuran setiap dokumen maksimal 5 MB.',

            'documents.*.document_type.required' =>
                'Kategori dokumen wajib dipilih.',

            'documents.*.document_type.in' =>
                'Kategori dokumen tidak valid.',
        ];
    }
}
