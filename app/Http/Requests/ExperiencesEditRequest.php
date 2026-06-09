<?php
namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ExperiencesEditRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
		
        return [
            
				"user_id" => "filled",
				"company_name" => "filled|string",
				"position" => "filled|string",
				"start_date" => "nullable|date",
				"end_date" => "nullable|date",
				"is_current" => "nullable|numeric",
				"description" => "nullable",
            
        ];
    }

	public function messages()
    {
        return [
			
            //using laravel default validation messages
        ];
    }

    /**
     *  Filters to be applied to the input.
     *
     * @return array
     */
    public function filters()
    {
        return [
            //eg = 'name' => 'trim|capitalize|escape'
        ];
    }
}
