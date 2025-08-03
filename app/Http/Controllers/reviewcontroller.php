<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Review;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class reviewcontroller extends Controller
{
    public function index(){
        $review = Review::select("reviews.id","reviews.review","reviews.rating","users.name as uname", "reviews.created_at as date", "books.name as name","reviews.status")
         ->leftJoin("users", "users.id", "=", "reviews.user_id")
         ->leftJoin("books", "books.id", "=", "reviews.book_id")
         ->paginate(10);
        return view("review.list",['reviews'=>$review]);
    }
    public function myreview()
    {
        $id=Auth::user()->id;
        $review = Review::select("reviews.id","reviews.review","reviews.rating", "reviews.created_at as date", "books.name as name","reviews.status")
        ->leftJoin("books", "books.id", "=", "reviews.book_id")
        ->where('user_id',$id)
        ->paginate(10);
       return view("review.myreview",['reviews'=>$review]);
    }

    public function checkstatus(Request $request){
        $review= Review::find($request->review_id);
        $review->status = $request->status;
        $review->save();
        return response()->json(['success'=>'Status change successfully.']);
    }

    public function review_delete(Request $request)
    {
        Review::find($request->id)->delete();
        return redirect()->route('review.myreview')->with("success" ,"Review is deleted");
    }
    public function review_edit(Request $request){
        $review=Review::find($request->id);
        return view("review.editreview",['review'=>$review]);
    }
    public function review_update(Request $request){
        $validator = Validator::make($request->all(),[
            'review'=>"required"
         ]);

         if($validator->fails()){
            return redirect()->route('review.edit',$request->id)->withInput()->withErrors($validator);
        }
            $review=Review::find($request->id);
            $review->review =$request->review;
            $review->rating =$request->rating;
            $review->update();
            return redirect()->route('review.myreview')->with("success" ,"Review is updated");

    }
}
