@extends('layouts.backendlayout')


@section('content')
    <div class="text-end">
        <a href="{{route('products.create')}}" class="btn btn-primary mt-3 mb-3" >Add products
            +</a>
    </div>





    <table class="table table-responsive table-bordered table-striped" id="dataTable">

        <thead>
            <tr>
                <th>S.L</th>
                <th> Products </th>
                <th> catagory</th>
                <th> price</th>
                <th> SKU </th>
                <th> stock</th>
                <th>Status</th>
                <th>action</th>
            </tr>
        </thead>

        <tbody>




        </tbody>


    </table>



    @push('js')

    <script>
         new DataTable('#dataTable', {
          responsive: true
       });
    </script>

    @endpush


@endsection
