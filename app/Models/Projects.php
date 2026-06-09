<?php 
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
class Projects extends Model 
{
	

	/**
     * The table associated with the model.
     *
     * @var string
     */
	protected $table = 'projects';
	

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
		'user_id','title','slug','project_type','thumbnail','short_description','description','technologies','project_url','github_url','start_date','end_date','status'
	];
	public $timestamps = false;
	

	/**
     * Set search query for the model
	 * @param \Illuminate\Database\Eloquent\Builder $query
	 * @param string $text
     */
	public static function search($query, $text){
		//search table record 
		$search_condition = '(
				projects.title LIKE ?  OR 
				projects.slug LIKE ?  OR 
				projects.project_type LIKE ?  OR 
				projects.short_description LIKE ?  OR 
				projects.technologies LIKE ? 
		)';
		$search_params = [
			"%$text%","%$text%","%$text%","%$text%","%$text%"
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
			"projects.id AS id",
			"projects.user_id AS user_id",
			"users.name AS users_name",
			"projects.title AS title",
			"projects.slug AS slug",
			"projects.project_type AS project_type",
			"projects.short_description AS short_description",
			"projects.technologies AS technologies",
			"projects.status AS status" 
		];
	}
	

	/**
     * return exportList page fields of the model.
     * 
     * @return array
     */
	public static function exportListFields(){
		return [ 
			"projects.id AS id",
			"projects.user_id AS user_id",
			"users.name AS users_name",
			"projects.title AS title",
			"projects.slug AS slug",
			"projects.project_type AS project_type",
			"projects.short_description AS short_description",
			"projects.technologies AS technologies",
			"projects.status AS status" 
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
			"title",
			"slug",
			"project_type",
			"thumbnail",
			"short_description",
			"description",
			"technologies",
			"project_url",
			"github_url",
			"start_date",
			"end_date",
			"status",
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
			"title",
			"slug",
			"project_type",
			"thumbnail",
			"short_description",
			"description",
			"technologies",
			"project_url",
			"github_url",
			"start_date",
			"end_date",
			"status",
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
			"title",
			"slug",
			"project_type",
			"thumbnail",
			"short_description",
			"description",
			"technologies",
			"project_url",
			"github_url",
			"start_date",
			"end_date",
			"status" 
		];
	}
}
