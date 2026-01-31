<?php

namespace App\Http\Requests\Appointment;

use Illuminate\Foundation\Http\FormRequest;

class AppointmentRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title'              => 'required|string',
            'meeting_link'       => 'nullable|url|max:255',
            'scheduled_date'     => 'required|date',
            'scheduled_time'     => 'required|date_format:H:i',
            'location_id'        => 'required_without:meeting_link|exists:addresses,id',
            'additional_notes'   => 'nullable|string',
            'metadata'           => 'nullable|array',
            'media'              => 'nullable|array',
            'media.*.file'       => 'nullable|file|mimes:pdf,doc,txt,docx,jpg,jpeg,png|max:5120',
        ];
    }
}
