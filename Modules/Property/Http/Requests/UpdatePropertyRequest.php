<?php

namespace Modules\Property\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;
use Modules\Property\Enums\FinishingType;
use Modules\Property\Enums\InstallmentFrequency;
use Modules\Property\Enums\ListingPurpose;
use Modules\Property\Enums\PropertyStatus;
use Modules\Property\Models\Property;

class UpdatePropertyRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string'],
            'description' => ['required', 'string'],
            'price' => ['required', 'numeric'],
            'address' => ['required', 'string'],
            'bedrooms' => ['nullable', 'numeric'],
            'bathrooms' => ['nullable', 'numeric'],
            'floor' => ['nullable', 'string'],
            'garages' => ['nullable', 'numeric'],
            'year_built' => ['nullable', 'numeric'],
            'size_sqm' => ['required', 'integer', 'min:1', 'max:100000'],
            'google_map' => ['nullable', 'string'],
            'is_published' => ['nullable', 'boolean'],
            'country_id' => ['required', 'exists:countries,id'],
            'city_id' => ['required', Rule::exists('cities', 'id')->where('country_id', $this->input('country_id'))],
            'area_id' => ['required', Rule::exists('areas', 'id')->where('city_id', $this->input('city_id'))],
            'compound_id' => ['nullable', 'integer', Rule::exists('compounds', 'id')->where('area_id', $this->input('area_id'))],
            'requested_compound_name' => ['nullable', 'string', 'max:150'],
            'property_type_id' => ['required', 'exists:property_types,id'],
            'property_classification_id' => ['required', 'exists:property_classifications,id'],
            'purpose' => ['required', Rule::enum(ListingPurpose::class)],
            'maintenance_deposit_percent' => ['exclude_unless:purpose,sale', 'nullable', 'integer', 'between:0,30'],
            'finishing' => ['required', Rule::enum(FinishingType::class)],
            'delivery_year' => ['exclude_unless:purpose,sale', 'nullable', 'integer'],
            'payment_plans' => ['exclude_unless:purpose,sale', 'nullable', 'array', 'max:3'],
            'payment_plans.*.down_payment_percent' => ['exclude_unless:purpose,sale', 'required', 'integer', 'between:0,90'],
            'payment_plans.*.installment_years' => ['exclude_unless:purpose,sale', 'required', 'integer', 'between:1,15'],
            'payment_plans.*.installment_frequency' => ['exclude_unless:purpose,sale', 'required', Rule::enum(InstallmentFrequency::class)],
            'status' => ['required', Rule::enum(PropertyStatus::class)->only(
                PropertyStatus::allowedFor(ListingPurpose::tryFrom((string) $this->input('purpose')))
            )],
            'feature_ids' => ['required', 'exists:features,id'],
            'image' => ['nullable', 'image', 'mimes:jpg,png,jpeg,gif,svg,webp', 'max:2048'],
            'gallery_images' => ['nullable', 'array'],
            'gallery_images.*' => ['image', 'mimes:jpg,png,jpeg,gif,svg,webp', 'max:4096'],
            'removed_image_ids' => ['nullable', 'array'],
            'removed_image_ids.*' => ['integer'],
        ];
    }

    public function messages(): array
    {
        return [
            'city_id.exists' => __('The selected city is not in the selected country.'),
            'area_id.exists' => __('The selected area is not in the selected city.'),
            'compound_id.exists' => __('The selected compound is not in the selected area.'),
            'payment_plans.max' => __('A property can have up to 3 payment plans.'),
            'status.Illuminate\Validation\Rules\Enum' => __('This status does not match the listing purpose (Sold is for sale listings, Rented is for rent listings).'),
        ];
    }

    public function after(): array
    {
        return [function (Validator $validator): void {
            $kept = $this->route('property')->propertyImages()
                ->whereNotIn('id', (array) $this->input('removed_image_ids', []))
                ->count();

            if ($kept + count((array) $this->file('gallery_images', [])) < Property::MIN_GALLERY_IMAGES) {
                $validator->errors()->add('gallery_images',
                    __('Add at least :count gallery photos.', ['count' => Property::MIN_GALLERY_IMAGES]));
            }
        }];
    }
}
