
<!DOCTYPE html>
<html lang="en">
  <head>
    <style type="text/css">
    label{
      display: inline-block;
      width: 200px
    }
    </style>
    <!-- Required meta tags -->
    @include('admin.css')
  </head>
  <body>
    <div class="container-scroller">
      <div class="row p-0 m-0 proBanner" id="proBanner">
        <div class="col-md-12 p-0 m-0">
          <div class="card-body card-body-padding d-flex align-items-center justify-content-between">
            <div class="ps-lg-1">
              <div class="d-flex align-items-center justify-content-between">
                <p class="mb-0 font-weight-medium me-3 buy-now-text">Free 24/7 customer support, updates, and more with this template!</p>
                <a href="https://www.bootstrapdash.com/product/corona-free/?utm_source=organic&utm_medium=banner&utm_campaign=buynow_demo" target="_blank" class="btn me-2 buy-now-btn border-0">Get Pro</a>
              </div>
            </div>
            <div class="d-flex align-items-center justify-content-between">
              <a href="https://www.bootstrapdash.com/product/corona-free/"><i class="mdi mdi-home me-3 text-white"></i></a>
              <button id="bannerClose" class="btn border-0 p-0">
                <i class="mdi mdi-close text-white me-0"></i>
              </button>
            </div>
          </div>
        </div>
      </div>
      <!-- partial:partials/_sidebar.html -->
    @include('admin.sidebar')
      <!-- partial -->
    @include('admin.navbar')
    
    <div class="container-fluid page-body-wrapper">
      
        <div class="container" style="padding-top: 100px" align="center">

          @if (session()->has('message'))

            <div class="alert alert-success">
              <button type="button" class="close" data-dismiss="alert">x</button>
              {{ session()->get('message') }}
            </div>

          @endif
          


            <form action="{{ url('upload_doctor') }}" method="POST" enctype="multipart/form-data">
              @csrf
                <div style="padding: 15px">
                    <label for="">Doctor Name</label>
                    <input type="text" name="name" style="color: black;width:400px" placeholder="write the name" required="" class="@error('name') is-invalid @enderror" value="{{old('name')}}">
                    @error('name')
                    <div class="alert alert-danger" style="width: 300px;margin-left: 200px" >{{ $message }}</div>
                @enderror
                </div>

                <div style="padding: 15px">
                    <label for="">Phone</label>
                    <input type="text" name="phone" style="color: black;width:400px" placeholder="write the phone number"required=""class="@error('phone') is-invalid @enderror" value="{{old('phone')}}">
                    @error('phone')
                    <div class="alert alert-danger" style="width: 300px;margin-left: 200px">{{ $message }}</div>
                @enderror
                </div>

                <div style="padding: 15px">
                    <label for="">Speciality</label>
                    <select name="speciality" id="" style="color: black;width:400px"required="" value="{{old('speciality')}}">
                        <option value="">--select--</option>
                        <option value="skin">Skin</option>
                        <option value="heart">Heart</option>
                        <option value="eye">Eye</option>
                        <option value="nose">Nose</option>
                    </select>
                </div>

                <div style="padding: 15px">
                    <label for="">Room Nombur</label>
                    <input type="text" name="room" max="15" style="color: black;width:400px" placeholder="write the room numbur"required=""class="@error('room') is-invalid @enderror" value="{{old('room')}}">
                    @error('room')
                    <div class="alert alert-danger" style="width: 300px;margin-left: 200px">{{ $message }}</div>
                @enderror
                </div>
                <div style="padding: 15px">
                  <label for="">Preview time </label>
                  <input type="time" name="Preview_time" max="" style="color: rgb(255, 255, 255);width:400px" required="" value="{{old('Preview_time')}}">
              </div>

                <div style="padding: 15px">
                    <label for="">Doctor Image</label>
                    <input type="file" name="image" class="" style="color: rgb(255, 255, 255);width:400px" required="" value="{{old('image')}}" >
                </div>

                <div style="padding: 15px">
                    <input type="submit" class="btn btn-success" >
                </div>
                
            </form>
{{--             <a class="btn btn-success" href="{{url('show_doctors')}}" style="width: 300px">show doctors</a>
 --}}
        </div>

    </div>

    @include('admin.script')
    <!-- End custom js for this page -->
  </body>
</html>