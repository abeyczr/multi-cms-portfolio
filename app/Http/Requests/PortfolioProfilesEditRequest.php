<?php
namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PortfolioProfilesEditRequest extends FormRequest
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
				"full_name" => "filled|string",
				"profession" => "nullable|string",
				"photo" => "nullable",
				"about_me" => "nullable",
				"address" => "nullable|string",
				"phone" => "nullable|string",
				"website" => "nullable|string",
            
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
