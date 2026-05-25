@extends('layouts.master')
@section('content')
    <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0">Kitchen Panel</h1>
          </div><!-- /.col -->

        </div><!-- /.row -->
      </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->

    <!-- Main content -->
    <div class="content">
      <div class="container-fluid">
        <div class="row">
          <div class="col-lg-12">
            <div class="card">
              <div class="card-header">
                <h3 class="card-title">View dish</h3>
                <a href="/dish" class="btn btn-primary" style="float:right">Back</a>
              </div>
              <!-- /.card-header -->
                    <div class="card-body">
                       <p class="card-text">Image:<br><img src="{{ url('images/'.$dish->image) }}" width="300" alt=""></p>
                        <h5 class="card-title">{{ $dish->name }}</h5>
                        <p class="card-text"><b>{{ $dish->category->name }} </b></p>
                    </div>
                </div>
          </div>
          <!-- /.col-md-12 -->
        </div>
        <!-- /.row -->
      </div><!-- /.container-fluid -->
    </div>
    <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->

@endsection
