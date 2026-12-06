<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Models\{Country,Category,Film,User,Review,Rating,CategoryFilm};
class ReviewFilmController extends Controller {
 public function index(Request $request) { $items=Review::with(['film'=>fn($q)=>$q->withTrashed(),'user'=>fn($q)=>$q->withTrashed()])->when($request->filled('film_id'),fn($q)=>$q->where('film_id',$request->film_id))->latest()->paginate(15)->withQueryString(); return view('admin.feedback',['items'=>$items,'type'=>'reviews','films'=>Film::withTrashed()->orderBy('name')->get()]); }
 public function destroy(Review $review) { $review->delete(); return back()->with('status','Запись удалена'); }
 public function approved(Review $review) { $review->update(['is_approved'=>1]); return back()->with('status','Отзыв одобрен'); }}