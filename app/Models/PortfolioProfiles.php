<?php 
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
class PortfolioProfiles extends Model 
{
	

	/**
     * The table associated with the model.
     *
     * @var string
     */
	protected $table = 'portfolio_profiles';
	

	/**
     * The table primary key field
     *
     * @var string
     */
	protected $primaryKey = 'id';
	

	/**
     * Table fillable fields
     *
     * @var array
     */
	protected $fillable = [
		'user_id','full_name','profession','photo','about_me','address','phone','website','slug'
	];
	public $timestamps = false;

	protected static function booted()
	{
		static::creating(function($model){
			if(empty($model->slug) && !empty($model->full_name)){
				$base = Str::slug($model->full_name);
				$slug = $base;
				$counter = 1;
				while(DB::table('portfolio_profiles')->where('slug', $slug)->exists()){
					$slug = $base . '-' . $counter++;
				}
				$model->slug = $slug;
			}
		});

		static::updating(function($model){
			if(empty($model->slug) && !empty($model->full_name)){
				$base = Str::slug($model->full_name);
				$slug = $base;
				$counter = 1;
				while(DB::table('portfolio_profiles')->where('slug', $slug)->where('id', '!=', $model->id)->exists()){
					$slug = $base . '-' . $counter++;
				}
				$model->slug = $slug;
			}
		});
	}

	/**
	 * Use slug for route model binding if desired
	 */
	public function getRouteKeyName()
	{
		return 'slug';
	}
	

	/**
     * Set search query for the model
	 * @param \Illuminate\Database\Eloquent\Builder $query
	 * @param string $text
     */
	public static function search($query, $text){
		//search table record 
		$search_condition = '(
				full_name LIKE ?  OR 
				profession LIKE ?  OR 
				phone LIKE ?  OR 
				website LIKE ? 
		)';
		$search_params = [
			"%$text%","%$text%","%$text%","%$text%"
		];
		//setting search conditions
		$query->whereRaw($search_condition, $search_params);
	}
	

	/**
     * return list page fields of the model.
     * 
     * @return array
     */
	public static function listFields(){
		return [ 
			"full_name",
			"profession",
			"phone",
			"website",
			"id" 
		];
	}
	

	/**
     * return exportList page fields of the model.
     * 
     * @return array
     */
	public static function exportListFields(){
		return [ 
			"full_name",
			"profession",
			"phone",
			"website",
			"id" 
		];
	}
	

	/**
     * return view page fields of the model.
     * 
     * @return array
     */
	public static function viewFields(){
		return [ 
			"id",
			"user_id",
			"full_name",
			"profession",
			"photo",
			"about_me",
			"address",
			"phone",
			"website",
			"created_at",
			"updated_at" 
		];
	}
	

	/**
     * return exportView page fields of the model.
     * 
     * @return array
     */
	public static function exportViewFields(){
		return [ 
			"id",
			"user_id",
			"full_name",
			"profession",
			"photo",
			"about_me",
			"address",
			"phone",
			"website",
			"created_at",
			"updated_at" 
		];
	}
	

	/**
     * return edit page fields of the model.
     * 
     * @return array
     */
	public static function editFields(){
		return [ 
			"id",
			"user_id",
			"full_name",
			"profession",
			"photo",
			"about_me",
			"address",
			"phone",
			"website" 
		];
	}
}
