@extends('theme')
@section('contenu')
 <!-- start page title -->
                    <div class="row">
                        <div class="col-12">
                            <div class="page-title-box d-sm-flex align-items-center justify-content-between bg-galaxy-transparent">
                                <h4 class="mb-sm-0">Modifier chapitre</h4>

                                <div class="page-title-right">
                                    <ol class="breadcrumb m-0">
                                        <li class="breadcrumb-item"><a href="javascript: void(0);">chapitre</a></li>
                                        <li class="breadcrumb-item active">Modifier chapitre</li>
                                    </ol>
                                </div>

                            </div>
                        </div>
                    </div>
                    <!-- end page title -->

                    <div class="row">
                        <div class="col-xl-2"></div>
                        <div class="col-xxl-8">
                            <div class="card">
                                <div class="card-header align-items-center d-flex">
                                    <h4 class="card-title mb-0 flex-grow-1">Modifier chapitre</h4>
                                    
                                </div><!-- end card header -->

                                <div class="card-body">
                                    
                                    <div class="live-preview">
                                        <form action="/modifChapitre" method="POST" >
                                            <input type="hidden" name="id" value="{{$data->id}}">
                                            @csrf 
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <div class="mb-3">
                                                        <label for="firstNameinput" class="form-label">Titre</label>
                                                        <input type="text" class="form-control" placeholder="Titre" id="firstNameinput" name="titre" value="{{$data->titre}}">
                                                    </div>
                                                </div>
                                                <!--end col-->
                                                <div class="col-md-6">
                                                    <div class="mb-3">
                                                        <label for="lastNameinput" class="form-label">description</label>
                                                        <input type="text" class="form-control" placeholder="description" id="lastNameinput" name="description" value="{{$data->description}}">
                                                    </div>
                                                </div>
                                                <!--end col-->
                                                <div class="col-md-12">
                                                    <div class="mb-3">
                                                        <label for="compnayNameinput" class="form-label">video</label>
                                                        <input type="file" class="form-control" placeholder="video" id="compnayNameinput" name="video" value="{{$data->video}}">
                                                    </div>
                                                </div>
                                               <div class="col-md-12">
                                                    <div class="mb-3">
                                                        <label for="compnayNameinput" class="form-label">cours</label>
                                                        <input type="text" class="form-control" placeholder="cours" id="compnayNameinput" name="cour" value="{{$data->cour}}">
                                                    </div>
                                                </div>
                                                <div class="col-md-12">
                                                    <div class="mb-3">
                                                        <label for="compnayNameinput" class="form-label">duree</label>
                                                        <input type="text" class="form-control" placeholder="duree" id="compnayNameinput" name="duree" value="{{$data->duree}}">
                                                    </div>
                                                </div>
                                                
                                                <div class="col-lg-12">
                                                    <div class="text-end">
                                                        <button type="submit" class="btn btn-primary">Modifier</button>
                                                    </div>
                                                </div>
                                                <!--end col-->
                                            </div>
                                            <!--end row-->
                                        </form>
                                    </div>
                                    <div class="d-none code-view">
                                        <pre class="language-markup" style="height: 375px;">

                                    </div>
                                </div>
                            </div>
                        </div> <!-- end col -->
                        <div class="col-xl-2"></div>
                     
                    </div>
                    <!--end row-->
@endsection