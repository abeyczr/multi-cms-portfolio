<?php 
namespace App\Http\Controllers;
use App\Http\Controllers\Controller;
use App\Http\Requests\BlogPostsAddRequest;
use App\Http\Requests\BlogPostsEditRequest;
use App\Models\BlogPosts;
use Illuminate\Http\Request;
use Exception;
class BlogPostsController extends Controller
{
	

	/**
     * List table records
	 * @param  \Illuminate\Http\Request
     * @param string $fieldname //filter records by a table field
     * @param string $fieldvalue //filter value
     * @return \Illuminate\View\View
     */
	function index(Request $request, $fieldname = null , $fieldvalue = null){
		$view = "pages.blogposts.list";
		$query = BlogPosts::query();
		$limit = $request->limit ?? 20;
		if($request->search){
			$search = trim($request->search);
			BlogPosts::search($query, $search); // search table records
		}
		$orderby = $request->orderby ?? "blog_posts.id";
		$ordertype = $request->ordertype ?? "desc";
		$query->orderBy($orderby, $ordertype);
		if($fieldname){
			$query->where($fieldname , $fieldvalue); //filter by a table field
		}
		$records = $query->paginate($limit, BlogPosts::listFields());
		return $this->renderView($view, compact("records"));
	}
	

	/**
     * Select table record by ID
	 * @param string $rec_id
     * @return \Illuminate\View\View
     */
	function view($rec_id = null){
		$query = BlogPosts::query();
		$record = $query->findOrFail($rec_id, BlogPosts::viewFields());
		return $this->renderView("pages.blogposts.view", ["data" => $record]);
	}
	

	/**
     * Display form page
     * @return \Illuminate\View\View
     */
	function add(){
		return $this->renderView("pages.blogposts.add");
	}
	

	/**
     * Save form record to the table
     * @return \Illuminate\Http\Response
     */
	function store(BlogPostsAddRequest $request){
		$modeldata = $this->normalizeFormData($request->validated());
		
		if( array_key_exists("featured_image", $modeldata) ){
			//move uploaded file from temp directory to destination directory
			$fileInfo = $this->moveUploadedFiles($modeldata['featured_image'], "featured_image");
			$modeldata['featured_image'] = $fileInfo['filepath'];
		}
		
		//save BlogPosts record
		$record = BlogPosts::create($modeldata);
		$rec_id = $record->id;
		return $this->redirect("blogposts", "Data berhasil ditambahkan");
	}
	

	/**
     * Update table record with form data
	 * @param string $rec_id //select record by table primary key
     * @return \Illuminate\View\View;
     */
	function edit(BlogPostsEditRequest $request, $rec_id = null){
		$query = BlogPosts::query();
		$record = $query->findOrFail($rec_id, BlogPosts::editFields());
		if ($request->isMethod('post')) {
			$modeldata = $this->normalizeFormData($request->validated());
		
		if( array_key_exists("featured_image", $modeldata) ){
			//move uploaded file from temp directory to destination directory
			$fileInfo = $this->moveUploadedFiles($modeldata['featured_image'], "featured_image");
			$modeldata['featured_image'] = $fileInfo['filepath'];
		}
			$record->update($modeldata);
			return $this->redirect("blogposts", "Data berhasil diperbaharui");
		}
		return $this->renderView("pages.blogposts.edit", ["data" => $record, "rec_id" => $rec_id]);
	}
	

	/**
     * Delete record from the database
	 * Support multi delete by separating record id by comma.
	 * @param  \Illuminate\Http\Request
	 * @param string $rec_id //can be separated by comma 
     * @return \Illuminate\Http\Response
     */
	function delete(Request $request, $rec_id = null){
		$arr_id = explode(",", $rec_id);
		$query = BlogPosts::query();
		$query->whereIn("id", $arr_id);
		$query->delete();
		$redirectUrl = $request->redirect ?? url()->previous();
		return $this->redirect($redirectUrl, "Data berhasil dihapus");
	}
	private function getNextRecordId($rec_id){
		$query = BlogPosts::query();
		$query->where('id', '>', $rec_id);
		$query->orderBy('id', 'asc');
		$record = $query->first(['id']);
		if($record){
			return $record['id'];
		}
		return null;
	}
	private function getPreviousRecordId($rec_id){
		$query = BlogPosts::query();
		$query->where('id', '<', $rec_id);
		$query->orderBy('id', 'desc');
		$record = $query->first(['id']);
		if($record){
			return $record['id'];
		}
		return null;
	}
}
