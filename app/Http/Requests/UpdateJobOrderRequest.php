<?php

namespace App\Http\Requests;

use App\Models\Project;
use App\Models\JobOrderDocument;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateJobOrderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('job-orders.edit') ?? false;
    }

    public function rules(): array
    {
        return [

            // Informasi Job Order

            'job_order_number' => ['prohibited'],

            'job_order_date' => ['prohibited'],

            'status' => ['prohibited'],

            'project_type' => [
                'sometimes',
                'required',
                Rule::in(array_keys(Project::PROJECT_TYPES)),
            ],

            'customer_id' => [
                'sometimes',
                'nullable',
                'integer',
                'exists:customers,id',
            ],

            'order_number' => [
                'sometimes',
                'nullable',
                'string',
                'max:100',
            ],

            'sales_name' => [
                'sometimes',
                'nullable',
                'string',
                'max:150',
            ],

            'request_date' => [
                'sometimes',
                'nullable',
                'date_format:Y-m-d',
            ],

            // Informasi Kendaraan

            'vehicle_brand' => [
                'sometimes',
                'required',
                'string',
                'max:100',
            ],

            'vehicle_type' => [
                'sometimes',
                'nullable',
                'string',
                'max:100',
            ],

            'vehicle_year' => [
                'sometimes',
                'nullable',
                'integer',
                'min:1900',
                'max:' . (now()->year + 1),
            ],

            'plate_number' => [
                'sometimes',
                'nullable',
                'string',
                'max:20',
            ],

            'chassis_number' => [
                'sometimes',
                'nullable',
                'string',
                'max:100',
            ],

            'engine_number' => [
                'sometimes',
                'nullable',
                'string',
                'max:100',
            ],

            'unit_arrival_date' => [
                'sometimes',
                'nullable',
                'date_format:Y-m-d',
            ],

            'target_completion_date' => [
                'sometimes',
                'nullable',
                'date_format:Y-m-d',
            ],

            // Informasi Pengerjaan

            'project_id' => [
                'sometimes',
                'required',
                'integer',
                'exists:projects,id',
            ],

            'pic_id' => [
                'sometimes',
                'required',
                'integer',
                'exists:pics,id',
            ],

            'project_price' => [
                'sometimes',
                'required',
                'numeric',
                'min:0',
                'decimal:0,2',
                'regex:/^\d{1,16}(\.\d{1,2})?$/',
            ],

            'specification' => [
                'sometimes',
                'nullable',
                'string',
                'max:10000',
            ],

            // Lampiran Dokumen Baru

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
                Rule::in(array_keys(
                    JobOrderDocument::DOCUMENT_TYPES
                )),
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

    public function messages(): array
    {
        return [

            'job_order_number.prohibited' =>
                'Nomor Job Order tidak dapat diubah.',

            'job_order_date.prohibited' =>
                'Tanggal Job Order tidak dapat diubah.',

            'status.prohibited' =>
                'Status Job Order tidak dapat diubah melalui form Edit.',

            'project_type.required' =>
                'Jenis Project wajib dipilih.',

            'project_type.in' =>
                'Jenis Project tidak valid.',

            'customer_id.exists' =>
                'Customer tidak ditemukan.',

            'vehicle_brand.required' =>
                'Merk kendaraan wajib diisi.',

            'project_id.required' =>
                'Project wajib dipilih.',

            'project_id.exists' =>
                'Project tidak ditemukan.',

            'pic_id.required' =>
                'Pelaksana Project wajib dipilih.',

            'pic_id.exists' =>
                'PIC tidak ditemukan.',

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
