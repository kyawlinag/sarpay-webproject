<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\News;
use App\Models\PhotoNews;
use App\Models\NewBook;
use App\Models\SwaesonPost;
use App\Models\PyiThuBook;

class FrontendController extends Controller
{
    //
    public function index(){

        // $latestNews = News::with('category')->latest()->first();
        $latestNews = News::with('category')->latest()->take(6)->get();
        $photoNews = PhotoNews::latest()->first();
    
        return view('index', compact('latestNews','photoNews'));
    }

    public function news(){

        // $latestNews = News::with('category')->latest()->first();
        $latestNews = News::with('category')->latest()->paginate(12);;
    
        return view('news', compact('latestNews'));
    }

    public function show($id)
    {
        $news = News::with('category')->findOrFail($id);
        return view('news-detail', compact('news'));
    }
    //==============
    // for photonews
    //================
    public function galleries(){
        
        $photoNews = PhotoNews::latest()->paginate(10);

        return view('galleries', compact('photoNews'));
    }
    //==============
    // for swaeson book
    //================
    public function swaesone_info(){
        $swaesons = SwaesonPost::latest()->paginate(10);

        return view('book.swaeson-info', compact('swaesons'));
    }
    public function swaesone_info_show($id){

        $Swaeson = SwaesonPost::latest()->findOrFail($id);
        $relatedPosts = SwaesonPost::where('id', '!=', $id)
                        ->latest('created_date')
                        ->take(4)
                        ->get();

        return view('book.swaeson_info_detail', compact('Swaeson','relatedPosts'));
    }
//==============
// for pyithu book
//================
    public function pyithu_info(){
        $pyithuBook = PyiThuBook::latest()->paginate(10);

        return view('book.pyithu-info', compact('pyithuBook'));
    }

    public function pyithu_info_show($id){
        $pyithuBook = PyiThuBook::latest()->findOrFail($id);

        $relatedPyithu = PyiThuBook::where('id', '!=', $id)
                        ->latest('created_date')
                        ->take(4)
                        ->get();

        return view('book.pyithu_book_detail', compact('pyithuBook','relatedPyithu'));
    }

    //==============
    // for news book
    //================
    public function new_book(){
        $newBook = NewBook::latest()->paginate(5);
        return view('new_book.new_book', compact('newBook'));
    }
    public function new_book_show($id)
    {
        $NewBook = NewBook::latest()->findOrFail($id);
        return view('new_book.new_book_detail', compact('NewBook'));
    }
    
}
