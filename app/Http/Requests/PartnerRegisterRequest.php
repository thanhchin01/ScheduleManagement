<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PartnerRegisterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        return [
            // Thong tin doanh nghiep
            'business_name'        => ['required', 'string', 'max:255'],
            'tax_code'             => ['nullable', 'string', 'max:50'],
            'business_license_url' => ['nullable', 'string', 'max:500'],

            // Thong tin co so chinh
            'location_name'    => ['required', 'string', 'max:255'],
            'address'          => ['required', 'string', 'max:500'],
            'ward'             => ['nullable', 'string', 'max:100'],
            'district'         => ['nullable', 'string', 'max:100'],
            'city'             => ['required', 'string', 'max:100'],
            'contact_phone'    => ['nullable', 'string', 'max:20'],
        ];
    }

    public function messages(): array
    {
        return [
            'business_name.required' => 'Vui long nhap ten doanh nghiep.',
            'location_name.required' => 'Vui long nhap ten co so chinh.',
            'address.required'       => 'Vui long nhap dia chi co so.',
            'city.required'          => 'Vui long chon thanh pho.',
        ];
    }

    /**
     * Tach du lieu thanh 2 nhom de truyen vao Service
     */
    public function businessData(): array
    {
        return $this->only(['business_name', 'tax_code', 'business_license_url']);
    }

    public function locationData(): array
    {
        return [
            'name'          => $this->input('location_name'),
            'address'       => $this->input('address'),
            'ward'          => $this->input('ward'),
            'district'      => $this->input('district'),
            'city'          => $this->input('city'),
            'contact_phone' => $this->input('contact_phone'),
        ];
    }
}
