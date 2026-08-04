<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\UserLog;
use Illuminate\Support\Facades\Auth;
use App\Models\News;
use App\Models\PhotoNews;
use App\Models\SwaesonPost;
use App\Models\PyithuBook;
use App\Models\NewBook;
use App\Models\ShwethwayJournal;
use App\Models\ThutaPadaythar;
use App\Models\SarpayYaychansin;
use App\Models\Pyantan;


class AdminController extends Controller
{
    //
    public function index()
    {
        $newsCount = News::count();
        $PhotoNews = PhotoNews::count();
        $SwaesonPost = SwaesonPost::count();
        $PyithuBook = PyithuBook::count();
        $NewBook = NewBook::count();
        $shweThway = ShwethwayJournal::count();
        $ThutaPadaythar = ThutaPadaythar::count();
        $SarpayYaychansin = SarpayYaychansin::count();
        $Pyantan = Pyantan::count();
        
        if(Auth::id()){
            $usertype = Auth::user()->usertype;
            if($usertype=='user'){
                return view('dashboard');
            }
            elseif($usertype=='admin'){
                return view('admin.index',compact(
                    'newsCount',
                    'PhotoNews',
                    'SwaesonPost',
                    'PyithuBook',
                    'NewBook',
                    'shweThway',
                    'ThutaPadaythar',
                    'SarpayYaychansin',
                    'Pyantan',
                    ));
            }else{
                return redirect()->back();
            }
        }
    }

    
}
