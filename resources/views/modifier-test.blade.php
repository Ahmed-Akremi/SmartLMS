@extends('theme')
@section('contenu')
 <!-- start page title -->
                    <div class="row">
                        <div class="col-12">
                            <div class="page-title-box d-sm-flex align-items-center justify-content-between bg-galaxy-transparent">
                                <h4 class="mb-sm-0">Modifier test</h4>

                                <div class="page-title-right">
                                    <ol class="breadcrumb m-0">
                                        <li class="breadcrumb-item"><a href="javascript: void(0);">test</a></li>
                                        <li class="breadcrumb-item active">Modifier test</li>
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
                                    <h4 class="card-title mb-0 flex-grow-1">Modifier test</h4>
                                    
                                </div><!-- end card header -->

                                <div class="card-body">
                                    
                                    <div class="live-preview">
                                        <form action="/modifiertest" method="POST">
                                            <input type="hidden" name="id" value="{{$data->id}}">
                                            @csrf
                                            <div class="row">
                                                <div class="col-md-12">
                                                    <div class="mb-3">
                                                        <label for="firstNameinput" class="form-label">Question</label>
                                                        <input type="text" class="form-control" placeholder="Question" id="firstNameinput" name="question" value="{{$data->question}}">
                                                    </div>
                                                </div>
                                                <!--end col-->
                                                <div class="col-md-12">
                                                    <div class="mb-3">
                                                        <label for="lastNameinput" class="form-label">Reponse</label>
                                                        <input type="text" class="form-control" placeholder="Reponse" id="lastNameinput" name="reponse" value="{{$data->reponse}}">
                                                    </div>
                                                </div>
                                                <!--end col-->
                                                <div class="col-md-12">
                                                    <div class="mb-3">
                                                        <label for="compnayNameinput" class="form-label">chapitre</label>
                                                        <input type="text" class="form-control" placeholder="chapitre" id="compnayNameinput" name="chapitre" value="{{$data->chapitre}}">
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