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
      </style>
    @include('admin.css')
    
</head>
<body>
  


    <div class="main-panel">
        <div class="content-wrapper">
          <div class="row">
            <h1 class="card-title" style="text-align: center">show all Doctors</h1>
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
                             
                              <form action="{{route('doctor.destroy',$doctor->id)}}" method="POST">
                                  @csrf
                                  @method('DELETE')
                                  <a class="btn btn-primary btn-login text-uppercase fw-bold" href="{{route('doctor.edit',$doctor->id)}}" > edit</a>

                                
                              <button class="btn btn-danger"   type="submit" role="button">Delete</button>
                          </form>
                          </td>
                          
                           
                        </tr>
                    @endforeach
                       
                       
                        
                          
                            
                         
                           
                        
                      </thead>
                      <tbody>
                      
                      </tbody>
                    </table>
                 
                </div>
              </div>
              {{-- <a class="btn btn-primary btn-login text-uppercase fw-bold" type="submit" href="{{route('posts.create')}}" > Create type</a>
              <a class="btn btn-danger"   href="" role="button">DeleteAll</a><br><br> --}}
              <a class="nav-link" href="{{ url('add_doctor_view') }}" >
                <span class="menu-icon">
                  <i class="mdi mdi-file-document-box"></i>
                </span>
                <span class="menu-title" class="btn btn-success">Add NEW Doctors</span>
              </a>

            </div>
            
</body>
</html>