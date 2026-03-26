@extends('theme')

@section('contenu')
 <!-- start page title -->
                    <div class="row">
                        <div class="col-12">
                            <div class="page-title-box d-sm-flex align-items-center justify-content-between bg-galaxy-transparent">
                                <h4 class="mb-sm-0">Liste contact</h4>

                                <div class="page-title-right">
                                    <ol class="breadcrumb m-0">
                                        <li class="breadcrumb-item"><a href="javascript: void(0);">Contact</a></li>
                                        <li class="breadcrumb-item active">Liste contact</li>
                                    </ol>
                                </div>

                            </div>
                        </div>
                    </div>
                    <!-- end page title -->

                    <div class="row">
                        <div class="col-xl-12">
                            <div class="card">
                                <div class="card-header align-items-center d-flex">
                                    <h4 class="card-title mb-0 flex-grow-1">Liste contact</h4>
                                    
                                </div><!-- end card header -->

                                <div class="card-body">
                                
                                    <div class="live-preview">
                                        <div class="table-responsive">
                                             @if(session('message'))
                                               <div class="alert alert-success" role="alert">
                                                      {{session('message')}}
                                                </div>
                                            @endif
                                            <table class="table align-middle table-nowrap mb-0">
                                                <thead>
                                                    <tr>
                                                        <th scope="col">ID</th>
                                                        <th scope="col">Nom</th>
                                                        <th scope="col">Email</th>
                                                        <th scope="col">Sujet</th>
                                                        <th scope="col">Action</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach($data as $item)
                                                    <tr>
                                                        <th scope="row"><a href="#" class="fw-medium">{{$item->id}}</a></th>
                                                        <td>{{$item->name}}</td>
                                                        <td>{{$item->email}}</td>
                                                        <td>{{$item->sujet}}</td>
                                                        
                                                        <td>
                                                            
                                                        @if($item->lire == 0)
                                                        <a href="afficher-contact/{{$item->id}}" class="btn btn-primary"><i class="ri-eye-close-fill"></i>Afficher</a>

                                                        @else

                                                        <a href="afficher-contact/{{$item->id}}" class="btn btn-dark"><i class="las la-eye"></i>Afficher</a>
                                                        @endif

                                                        <a href="/suppContact/{{$item->id}}" class="btn btn-danger"><i class="bx bx-trash"></i>Supprimer</a></td>
                                                    </tr>
                                                 @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>

                                    <div class="d-none code-view">

                                    </div>
                                </div><!-- end card-body -->
                            </div><!-- end card -->
                        </div>
                        <!-- end col -->

                     
                    </div>
                    <!-- end row -->
@endsection                     