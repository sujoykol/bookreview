<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Book;
use App\Models\Review;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;


class HomeController extends Controller
{
    public function index(Request $request){


        $book = Book::orderBy('created_at', "DESC")->where('status',1);
        if(!empty($request->search)){
            $book->where('name','like','%'.$request->search.'%');
        }
        $book = $book->paginate(8);
        return view("fontend.home",['books'=>$book]);

    }

    public function detail($id){
        $book = Book::findOrfail($id);
        $relatedbooks = Book::where("status",1)->take(3)->inRandomOrder()->get();
        $review = Review::find($id);
        $review = Review::select("reviews.id","reviews.review","reviews.rating", "reviews.created_at as date","reviews.status","users.name as author")
        ->leftJoin("users", "users.id", "=", "reviews.user_id")
        ->where('book_id','=',$id)
        ->where('status','=',1)
        ->paginate(3);
        //dd($review);
        return view('fontend.detail', [
            'book'=>$book,
            "relatedbooks"=>$relatedbooks,
            "reviews"=>$review
        ]);
    }

    public function reviewSave(Request $request){

        $validator = Validator::make($request->all(),[
            'review' =>"required|min:10",
            'rating' =>"required"
        ]);
        if($validator->fails()){
            return response()->json([
                'status'=> 'false',
                'errors' => $validator->errors()
            ]);
        }
        $review = new Review();
        $review->review =$request->review;
        $review->rating =$request->rating;
        $review->user_id= Auth::user()->id;
        $review->book_id =$request->book_id;
        $review->save();
        session()->flash("success","Review is added successfully");
    }
}
