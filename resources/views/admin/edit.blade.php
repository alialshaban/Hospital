<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    <link rel="stylesheet" href={{ asset('asset\bootstrap5/css/bootstrap.css') }}>
    <link rel="stylesheet" href={{ asset('assets\css\bootstrap.css') }}>
     
    @include('admin.css')
</head>
<body>


<div class="container" style="width: 3000px;margin:-100px auto ">
    <div class="row"  style="" >
      <div class="col-sm-9 col-md-7 col-lg-5 mx-auto">
        <div class="card border-0 shadow rounded-3 my-5" style="width: 560px;">
          <div class="card-body p-4 p-sm-5">
            <h5 class="card-title text-center mb-5 fw-light fs-5">  EDIT  Doctpr </h5>
            <form action="{{ route('doctor.update',$doctor->id) }}" method="POST" enctype="multipart/form-data">
              @method('PUT ')
              @csrf

                <div style="padding: 15px">
                    <label for="">Doctor Name</label>
                    <input type="text" name="name" style="color: black;width:400px" placeholder="write the name" required=""class="@error('name') is-invalid @enderror"  value="{{$doctor->name}}">
                    @error('name')
                    <div class="alert alert-danger">{{ $message }}</div>
                @enderror
                </div>

                <div style="padding: 15px">
                    <label for="">Phone</label>
                    <input type="text" name="phone" style="color: black;width:400px" placeholder="write the phone number"required="" class="@error('phone') is-invalid @enderror"  value="{{$doctor->phone}}">
                    @error('phone')
                    <div class="alert alert-danger">{{ $message }}</div>
                @enderror
                </div>
                <div style="padding: 15px">
                    <label for="">Speciality</label>
                    <select name="speciality" id="" style="color: black;width:400px"required=""  value="{{$doctor->specialty}}">
                        <option value="">--select--</option>
                        <option @selected($doctor->specialty=='skin') value="skin">Skin</option>
                        <option @selected($doctor->specialty=='heart') value="heart">Heart</option>
                        <option @selected($doctor->specialty=='eye') value="eye">Eye</option>
                        <option @selected($doctor->specialty=='nose') value="nose">Nose</option>
                    </select>
                   
                </div>

                <div style="padding: 15px">
                    <label for="">Room Nombur</label>
                    <input type="text" name="room" style="color: black;width:400px" placeholder="write the room numbur"required="" class="@error('room') is-invalid @enderror" value="{{$doctor->room}}">
                    @error('room')
                    <div class="alert alert-danger">{{ $message }}</div>
                @enderror
                  </div>
                <div style="padding: 15px">
                  <label for="">Preview time </label>
                  <input type="time" name="Preview_time" style="color: rgb(255, 255, 255);width:400px" required="" value="{{$doctor->Preview_time}}" >
              </div>

                <div style="padding: 15px">
                    <label for="">Doctor Image</label>
                    <input type="file" name="file" id="image" style="color: rgb(255, 255, 255);width:400px"   value="{{$doctor->image}}">
                </div>

                <div style="padding: 15px">
                    <input type="submit" class="btn btn-success" >
                </div>

            </form>
           
          </div>
        </div>
      </div>
    </div>
  </div>
  @include('admin.script')
</body>
</html>

