<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class studentController extends Controller
{
    public function index(){
        $students = Student::all();

        /*if ($students -> isEmpty()){
            $data = [
                'message' => 'no se encontraron estudiantes',
                'status' => 200
            ];
            return response()->json($data, 200);
        }*/

        $data = [
            'students' => $students,
            'status' => 200
        ];

        return response()->json($data,200);
    }

    public function store(Request $request){
         
        $validator = Validator::make($request->all(),[
            'name' => 'required|max:255',
            'email' => 'required|email|unique:students',
            'phone' => 'required|digits:10',
            'lenguage' => 'required|in:English,Spanish,French'
        ]);
        
        if($validator->fails()){
            $data = [
                'message' => 'error en la validacion de los datos',
                'errors' => $validator->errors(),
                'status' => 400 
            ];

        return response()->json($data,400);
        }

        $student = Student::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'lenguage' => $request->lenguage
        ]);

        if(!$student){
            $data = [
                'message' => 'error al crear el estudiante',
                'status' => 500
            ];
        }

        $data = [
            'student' => $student,
            'status'=>201
        ];

        return response()->json($data,201);
    }

    public function show($id){

        $student = Student::find($id);

        if(!$student){
            $data = [
                'message' => 'Estudiante no encontrado',
                'status' => 404
            ];
            return response()->json($data,404);
        }

        $data = [
            'student' => $student,
            'status' => 200
        ];

        return response()->json($data,200);

    }

    public function destroy($id){

        $student = Student::find($id);

        if(!$student){
            $data = [
                'message' => 'estudiante no encontrado',
                'status' => 404
            ];
            return response()->json($data,404);
        }

        $student->delete();
        
        $data = [
            'message' => 'estudiante eliminado',
            'status' => 200
        ];

        return response()->json($data, 200);
    }

    public function update(Request $request, $id){

        $student = Student::find($id);

        if(!$student){
            $data = [
                'message' => 'estudiante no encontrado',
                'status' => '404'
            ];
            return response()->json($data,404);
        }

        $validator = Validator::make($request->all(),[
            'name' => 'required|max:255',
            'email' => 'required|email|unique:students',
            'phone' => 'required|digits:10',
            'lenguage' => 'required|in:English,Spanish,French'
        ]);

        if($validator->fails()){
            $data = [
                'message' => 'error en la validacion de los datos',
                'errors' => $validator->errors(),
                'status' => 400
            ];
            return response()->json($data,400);
        }

        $student->name = $request->name;
        $student->email = $request->email;
        $student->phone = $request->phone;
        $student->lenguage = $request->lenguage;

        $student->save();

        $data = [
            'message' => 'el estudiante ha sido actualizado con exito',
            'student' => $student,
            'status' => '200'
        ];
 
        return response()->json($data,200);
    }

    public  function updatePartial(Request $request, $id){

        $student = Student::find($id);

        if(!$student){
            $data = [
                'message' => 'estudiante no encontrado',
                'status' => '404'
            ];
            return response()->json($data,404);
        }

        $validator = Validator::make($request->all(),[
            'name' => 'max:255',
            'email' => 'email|unique:students',
            'phone' => 'digits:10',
            'lenguage' => 'in:English,Spanish,French'
        ]);
    
        if($validator->fails()){
            $data = [
                'message' => 'error en la validacion de los datos',
                'errors' => $validator->errors(),
                'status' => 400
            ];
            return response()->json($data,400);
        }

        if($request->has('name')){
            $student->name = $request->name;
        }
        if($request->has('email')){
            $student->email = $request->email;
        }
        if($request->has('phone')){
            $student->phone = $request->phone;
        }
        if($request->has('lenguage')){
            $student->lenguage = $request->lenguage;
        }
        $student->save();
        
        $data = [
            'message' => 'el estudiante ha sido actualizado con exito',
            'student' => $student,
            'status' => '200'
        ];

        return response()->json($data,200);
    }
}
