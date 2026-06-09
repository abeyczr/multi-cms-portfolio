<?php
namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProjectsAddRequest extends FormRequest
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
            
				"user_id" => "required",
				"title" => "required|string",
				"slug" => "nullable|string",
				"project_type" => "nullable|string",
				"thumbnail" => "nullable|string",
				"short_description" => "nullable",
				"description" => "nullable",
				"technologies" => "nullable|string",
				"project_url" => "nullable|string",
				"github_url" => "nullable|string",
				"start_date" => "nullable|date",
				"end_date" => "nullable|date",
				"status" => "nullable",
            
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
