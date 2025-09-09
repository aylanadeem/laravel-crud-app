<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Form;
use Symfony\Component\HttpKernel\Event\RequestEvent;

class formController extends Controller
{
    function insert(Request $request){
        $data = new Form();
        $data->name = $request->name;
        $data->email = $request->email;
        $data->phone = $request->phone;
        $data->save();
         return redirect('/displaydata');

    }
    function display(){
        $data = Form::paginate(5);
        return view('displayform' , ['data' => $data]);
    }

    function delete($id){
        $deleted = Form::destroy($id);
        if($deleted){
            return redirect('/displaydata');
     }
    }
    function edit($id){
         $user = Form::find($id);
         return view('edit' ,['user' => $user]);
    }
    function update(Request $request , $id){
        $student = Form::find($id);
        $student->name = $request->name;
        $student->email = $request->email;
        $student->phone = $request->phone;
        $student->save();
        return redirect('/displaydata');

    }

function search(Request $request) {
    $searchedData = Form::where('name', 'like', "%{$request->search}%")
        ->paginate(5); 
    return view('displayform', [
        'data' => $searchedData,
        'search' => $request->search
    ]);
}

function deleteMultiple(Request $request){
  $result = Form::destroy($request->ids);
  if($result){
    return redirect('/displaydata');
  }
  else{
    echo "Operation failed";
  }
  
}


}
