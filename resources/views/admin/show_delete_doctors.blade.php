<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    <link rel="stylesheet" href={{ asset('asset\bootstrap5/css/bootstrap.css') }}>
    <head>
      <style type="text/css">
      .row{
        width: 100%;
      }
      label{
        display: inline-block;
        width: 500px;
      }
      
      tr:hover{
        background-color: rgb(225, 228, 236);
        transition: all 0.5s;



      }
      </style>
    @include('admin.css')
    
</head>
<body>

    <div class="main-panel">
        <div class="content-wrapper">
          <div class="row">
            <h1 class="card-title" style="text-align: center">show DELETE Doctors</h1>
              <div class="card" >
                <div class="card-body" >
                 
                 
                
                  <div class="table-responsive" >
                    <table class="table" >
                      <thead>
                        <tr>
                            <th>id</th>
                            <th>Name</th>
                            <th>Phone</th>
                            <th>Speciality</th>
                            <th>Room Nombur</th>
                            <th>Preview_time</th>
                            <th>Doctor Image</th>
                            <th></th>
                         
                        </tr>
          @foreach ($doctors as $doctor)
          <tr>
         
              <td>{{$doctor->id}}</td>
              <td>{{$doctor->name}}</td>
              <td>{{$doctor->phone}}</td>
              <td>{{$doctor->specialty}}</td>
              <td>{{$doctor->room}}</td>
              <td>{{$doctor->Preview_time}}</td>
              <td ><img src="{{asset('/storage/' . $doctor->image)}}" alt="" style="width: 70px;height: 100px;"></td>
              <td>

                <form action="{{route('doctor.delete',$doctor->id)}}" method="POST">
                    @csrf
                    @method('DELETE')
                    <a class="btn btn-primary btn-login text-uppercase fw-bold" href="{{route('doctor.restore',$doctor->id)}}" > restore</a>

                  
                <button class="btn btn-danger"   type="submit" role="button">Deletion is final               </button>
            </form>
            

            </td>
            
             
          </tr>
      @endforeach
    </thead>
    </table>
</div>
</div>
    
</body>
</html>
{{-- mmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmmm --}}