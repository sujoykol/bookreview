<?php
/* Author :: Sujoy Garai */

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\Book;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;
use Illuminate\Support\Facades\File;


class BookController extends Controller
{
    public function index(Request $request)
    {
        $book = Book::orderBy('created_at', "DESC");
        if(!empty($request->search)){
            $book->where('name','like','%'.$request->search.'%');
        }
        $book = $book->paginate(10);

        return view("book.list",['books'=>$book]);
    }
    public function create()
    {
        return view("book.create");
    }
    public function postbook(Request $request){

        $validator = Validator::make($request->all(),[
            'title'=>"required|min:6",
            'author' =>"required|min:6"
         ]);

         if($validator->fails()){
             return redirect()->route('book.create')->withInput()->withErrors($validator);
         }
         $book = new Book();
         $book->name= $request->title;
         $book->author =$request->author;
         $book->description =$request->description;
         $book->status =$request->status;
         if(!empty($request->file('image'))){
                $image = $request->file('image');
                $ext = $image->getClientOriginalExtension();
                $imagename= time().'.'.$ext;
                $image->move(public_path("uploads/book"),$imagename);
                $book->image=$imagename;
                $manager = new ImageManager(Driver::class);
                $img = $manager->read(public_path("uploads/book/".$imagename));
                $img->cover(216, 333);
                $img->save(public_path("uploads/book/thumb/".$imagename));
            }
         $book->save();
         return redirect()->route('book.list')->with("success","Book is Added");
    }

    public function editbook($id){
        $book=Book::find($id);
        return view('book.edit',['book'=>$book]);
    }
    public function updatebook(Request $request){

        $validator = Validator::make($request->all(),[
            'title'=>"required|min:6",
            'author' =>"required|min:6"
         ]);
         if($validator->fails()){
             return redirect()->route('book.edit')->withInput()->withErrors($validator);
         }
         $book=Book::find($request->id);
         $book->name= $request->title;
         $book->author =$request->author;
         $book->description =$request->description;
         $book->status =$request->status;
         if(!empty($request->file('image'))){
            File::delete(public_path("uploads/book/".$book->image));
            File::delete(public_path("uploads/book/thumb/".$book->image));
                $image = $request->file('image');
                $ext = $image->getClientOriginalExtension();
                $imagename= time().'.'.$ext;
                $image->move(public_path("uploads/book"),$imagename);
                $book->image=$imagename;
                $manager = new ImageManager(Driver::class);
                $img = $manager->read(public_path("uploads/book/".$imagename));
                $img->cover(216, 333);
                $img->save(public_path("uploads/book/thumb/".$imagename));
            }
         $book->save();
         return redirect()->route('book.list')->with("success","Book is Updated");
    }



    public function deletebook($id){
        $book=Book::find($id);
        File::delete(public_path("uploads/book/".$book->image));
        File::delete(public_path("uploads/book/thumb/".$book->image));
        $book->delete();
        return redirect()->route('book.list')->with("success","Book is Deleted");
    }

     public function checkstatus(Request $request){
        $book= Book::find($request->id);
        $book->status = $request->status;
        $book->save();
        return response()->json(['success'=>'Status change successfully.']);
    }




}
