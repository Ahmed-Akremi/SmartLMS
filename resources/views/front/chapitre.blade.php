@extends('front.theme')

@section('contenue')




        <!-- Dashboard Content Start -->
        <div class="dashboard-content">

            <div class="container">
                <h4 class="dashboard-title">Mes Chapitres</h4>

                <!-- Dashboard My Courses Start -->
                <div class="dashboard-courses">
                  @foreach($data as $item)
                    <!-- Dashboard Course Item Start -->
                    <div class="dashboard-courses__item">
                      
                        <div class="dashboard-courses__thumbnail">
                            <a href="course-single-layout-01.html"><img src="/assets2/images/courses/courses-32.jpg" alt="Courses" width="260" height="174"></a>
                        </div>
                        <div class="dashboard-courses__content">
                            <div class="dashboard-courses__rating">
                                <div class="rating-star">
                                    <div class="rating-label" style="width: 0%;"></div>
                                </div>
                                <span>(0)</span>
                            </div>
                            <h3 class="dashboard-courses__title"><a href="course-single-layout-01.html">{{$item->titre}}</a></h3>
                            <ul class="dashboard-courses__meta">
                                <li>
                                    <span class="meta-label">Status:</span>
                                    <span class="meta-value">Pending</span>
                                </li>
                                <li>
                                    <span class="meta-label">Duration:</span>
                                    <span class="meta-value">{{$item->duree}} h</span>
                                </li>
                                
                            </ul>
                            <div class="dashboard-courses__footer">
                                <div class="dashboard-courses__price">
                                    <span class="sale-price">$100.<small class="separator">00</small></span>
                                </div>
                                <div class="dashboard-courses__action">
                                    <a class="action" href="#"><i class="fas  fa-pencil-alt"></i> Edit</a>
                                    <a class="action delete" href="#"><i class="fas  fa-trash-alt"></i> Delete</a>
                                    <a class="action" href="#"><i class="fas  fa-clone"></i> Duplicate</a>
                                </div>
                            </div>
                        </div>
                     
                    </div>
                 @endforeach
                    <!-- Dashboard Course Item End -->

                    <!-- Dashboard Course Item Start -->
                   
                    <!-- Dashboard Course Item End -->

                    <!-- Dashboard Course Item Start -->
                    
                    <!-- Dashboard Course Item End -->
                </div>
                <!-- Dashboard My Courses End -->


            </div>


        </div>
        <!-- Dashboard Content End -->


@endsection