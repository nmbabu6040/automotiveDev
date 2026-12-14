@extends('layouts.frontend')

@section('title', $inventory->title)

@section('content')
    <!-- page banner part  -->
    <section class="pagebanner">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="bannerhead d-flex justify-content-between">
                        <div>
                            <h4>Inventory Listing Page</h4>
                            <p>Powerful Inventory Marketing, Fully Integrated</p>
                        </div>

                        <ul class="d-flex justify-content-end align-items-end gap-1">
                            <li><a href="{{ route('home') }}">Home</a> <span>/</span></li>
                            <li><a href="{{ route('inventory') }}">Inventory</a> <span>/</span></li>
                            <li>Inventory Listing Page</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- indibidual product details page  -->
    <section class="single-product">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="singleProduct">
                        <div class="singleProductHead d-flex justify-content-between mb-4">
                            <div>
                                <h2>2014 Porsche Boxster Type S Convertible</h2>
                                <p>
                                    Our template platform will maximize the exposure of your
                                    inventory online
                                </p>
                            </div>
                            <div class="text-end">
                                <h2>$69,995</h2>
                                <p>Plus Taxes & Licensing</p>
                            </div>
                        </div>

                        <div class="productBtnGroup d-flex gap-2">
                            <a href=""><i class="fas fa-chevron-circle-left"></i>Prev Vehicles</a>
                            <a href=""><i class="fas fa-info-circle"></i>Request more info</a>
                            <a href=""><i class="far fa-calendar-alt"></i>Schedule Test Drive</a>
                            <a href=""><i class="fas fa-dollar-sign"></i>Make an offer</a>
                            <a href=""><i class="far fa-eye"></i>Trade in Apprisel</a>
                            <a href=""><i class="fas fa-file-pdf"></i>Pdf Brochure</a>
                            <a href=""><i class="fas fa-print"></i>Print this vehicles</a>
                            <a href=""><i class="fas fa-share"></i>Email to friend</a>
                            <a href="">Next Vehicles<i class="fas fa-chevron-circle-right ms-2"></i></a>
                        </div>

                        <div class="row my-4">
                            <div class="col-lg-8">
                                <div class="productGallery">
                                    <!-- Main Image Slider -->
                                    <div class="productMainSlider">
                                        <div>
                                            <img src="{{ asset('frontend/images/boxster1_slide.jpg') }}" alt="Product" />
                                        </div>
                                        <div>
                                            <img src="{{ asset('frontend/images/boxster2_slide.jpg') }}" alt="Product" />
                                        </div>
                                        <div>
                                            <img src="{{ asset('frontend/images/boxster3_slide.jpg') }}" alt="Product" />
                                        </div>
                                        <div>
                                            <img src="{{ asset('frontend/images/boxster4_slide.jpg') }}" alt="Product" />
                                        </div>
                                        <div>
                                            <img src="{{ asset('frontend/images/boxster5_slide.jpg') }}" alt="Product" />
                                        </div>

                                        <div>
                                            <img src="{{ asset('frontend/images/boxster6_slide.jpg') }}" alt="Product" />
                                        </div>
                                        <div>
                                            <img src="{{ asset('frontend/images/boxster7_slide.jpg') }}" alt="Product" />
                                        </div>
                                        <div>
                                            <img src="{{ asset('frontend/images/boxster8_slide (1).jpg') }}"
                                                alt="Product" />
                                        </div>
                                        <div>
                                            <img src="{{ asset('frontend/images/boxster9_slide.jpg') }}" alt="Product" />
                                        </div>
                                        <div>
                                            <img src="{{ asset('frontend/images/boxster11_slide.jpg') }}" alt="Product" />
                                        </div>
                                        <div>
                                            <img src="{{ asset('frontend/images/boxster12_slide.jpg') }}" alt="Product" />
                                        </div>
                                        <div>
                                            <img src="{{ asset('frontend/images/boxster13_slide.jpg') }}" alt="Product" />
                                        </div>
                                    </div>

                                    <!-- Thumbnail Slider -->
                                    <div class="productThumbSlider">
                                        <div>
                                            <img src="{{ asset('frontend/images/boxster1_slide.jpg') }}" alt="Product" />
                                        </div>
                                        <div>
                                            <img src="{{ asset('frontend/images/boxster2_slide.jpg') }}" alt="Product" />
                                        </div>
                                        <div>
                                            <img src="{{ asset('frontend/images/boxster3_slide.jpg') }}" alt="Product" />
                                        </div>
                                        <div>
                                            <img src="{{ asset('frontend/images/boxster4_slide.jpg') }}" alt="Product" />
                                        </div>
                                        <div>
                                            <img src="{{ asset('frontend/images/boxster5_slide.jpg') }}" alt="Product" />
                                        </div>

                                        <div>
                                            <img src="{{ asset('frontend/images/boxster6_slide.jpg') }}" alt="Product" />
                                        </div>
                                        <div>
                                            <img src="{{ asset('frontend/images/boxster7_slide.jpg') }}" alt="Product" />
                                        </div>
                                        <div>
                                            <img src="{{ asset('frontend/images/boxster8_slide.jpg') }}" alt="Product" />
                                        </div>
                                        <div>
                                            <img src="{{ asset('frontend/images/boxster9_slide.jpg') }}" alt="Product" />
                                        </div>
                                        <div>
                                            <img src="{{ asset('frontend/images/boxster11_slide.jpg') }}" alt="Product" />
                                        </div>
                                        <div>
                                            <img src="{{ asset('frontend/images/boxster12_slide.jpg') }}" alt="Product" />
                                        </div>
                                        <div>
                                            <img src="{{ asset('frontend/images/boxster13_slide.jpg') }}" alt="Product" />
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="productSpecification">
                                    <div class="table-responsive">
                                        <table class="w-100">
                                            <tbody>
                                                <tr class="">
                                                    <td class="text-start text-uppercase w-50 fw-bold">
                                                        Body Style:
                                                    </td>
                                                    <td class="text-end w-50">Convertable</td>
                                                </tr>
                                                <tr class="">
                                                    <td class="text-start text-uppercase w-50 fw-bold">
                                                        ENGINE:
                                                    </td>
                                                    <td class="text-end w-50">3.4L Mid-Engine V6</td>
                                                </tr>
                                                <tr class="">
                                                    <td class="text-start text-uppercase w-50 fw-bold">
                                                        TRANSMISSION:
                                                    </td>
                                                    <td class="text-end w-50">6-speed Manual</td>
                                                </tr>
                                                <tr class="">
                                                    <td class="text-start text-uppercase w-50 fw-bold">
                                                        DRIVETRAIN:
                                                    </td>
                                                    <td class="text-end w-50">Rear Wheel Drive</td>
                                                </tr>
                                                <tr class="">
                                                    <td class="text-start text-uppercase w-50 fw-bold">
                                                        EXTERIOR:
                                                    </td>
                                                    <td class="text-end w-50">Lime Gold Metallic</td>
                                                </tr>
                                                <tr class="">
                                                    <td class="text-start text-uppercase w-50 fw-bold">
                                                        INTERIOR:
                                                    </td>
                                                    <td class="text-end w-50">Agate Grey</td>
                                                </tr>
                                                <tr class="">
                                                    <td class="text-start text-uppercase w-50 fw-bold">
                                                        MILES:
                                                    </td>
                                                    <td class="text-end w-50">12</td>
                                                </tr>
                                                <tr class="">
                                                    <td class="text-start text-uppercase w-50 fw-bold">
                                                        DOORS:
                                                    </td>
                                                    <td class="text-end w-50">2</td>
                                                </tr>
                                                <tr class="">
                                                    <td class="text-start text-uppercase w-50 fw-bold">
                                                        Passengers:
                                                    </td>
                                                    <td class="text-end w-50">2</td>
                                                </tr>
                                                <tr class="">
                                                    <td class="text-start text-uppercase w-50 fw-bold">
                                                        STOCK #:
                                                    </td>
                                                    <td class="text-end w-50">16115</td>
                                                </tr>
                                                <tr class="">
                                                    <td class="text-start text-uppercase w-50 fw-bold">
                                                        VIN #:
                                                    </td>
                                                    <td class="text-end w-50">2002-102934</td>
                                                </tr>
                                                <tr class="">
                                                    <td class="text-start text-uppercase w-50 fw-bold">
                                                        Fuel mileage:
                                                    </td>
                                                    <td class="text-end w-50">12</td>
                                                </tr>
                                                <tr class="">
                                                    <td class="text-start text-uppercase w-50 fw-bold">
                                                        Fuel type:
                                                    </td>
                                                    <td class="text-end w-50">Octain</td>
                                                </tr>
                                                <tr class="">
                                                    <td class="text-start text-uppercase w-50 fw-bold">
                                                        Condition:
                                                    </td>
                                                    <td class="text-end w-50">New Condition</td>
                                                </tr>
                                                <tr class="">
                                                    <td class="text-start text-uppercase w-50 fw-bold">
                                                        Owners:
                                                    </td>
                                                    <td class="text-end w-50">N/A</td>
                                                </tr>
                                                <tr class="">
                                                    <td class="text-start text-uppercase w-50 fw-bold">
                                                        Warrenty:
                                                    </td>
                                                    <td class="text-end w-50">3 Years Limited</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>

                                    <div class="vehicle_badge shadow mt-3 text-center">
                                        <h5>Fuel Efficiency Rating</h5>
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div class="mileage">
                                                <p>City MPG:</p>
                                                <span>23</span>
                                            </div>
                                            <div class="mileage">
                                                <span><i class="fas fa-fill-drip"></i></span>
                                            </div>
                                            <div class="mileage">
                                                <p>City MPG:</p>
                                                <span>23</span>
                                            </div>
                                        </div>
                                        <p>
                                            Actual rating will vary with options, driving
                                            conditions, driving habits and vehicle condition
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-lg-8">
                                <div class="productDetailsTab">
                                    <ul class="nav nav-tabs border-0" id="myTab" role="tablist">
                                        <li class="nav-item" role="presentation">
                                            <button class="nav-link active" id="home-tab" data-bs-toggle="tab"
                                                data-bs-target="#home-tab-pane" type="button" role="tab"
                                                aria-controls="home-tab-pane" aria-selected="true">
                                                Vehicle Overview
                                            </button>
                                        </li>
                                        <li class="nav-item" role="presentation">
                                            <button class="nav-link" id="profile-tab" data-bs-toggle="tab"
                                                data-bs-target="#profile-tab-pane" type="button" role="tab"
                                                aria-controls="profile-tab-pane" aria-selected="false">
                                                Featured & Option
                                            </button>
                                        </li>
                                        <li class="nav-item" role="presentation">
                                            <button class="nav-link" id="contact-tab" data-bs-toggle="tab"
                                                data-bs-target="#contact-tab-pane" type="button" role="tab"
                                                aria-controls="contact-tab-pane" aria-selected="false">
                                                Technical Specification
                                            </button>
                                        </li>

                                        <li class="nav-item" role="presentation">
                                            <button class="nav-link" id="location-tab" data-bs-toggle="tab"
                                                data-bs-target="#location-tab-pane" type="button" role="tab"
                                                aria-controls="location-tab-pane" aria-selected="false">
                                                Vehicle Location
                                            </button>
                                        </li>

                                        <li class="nav-item" role="presentation">
                                            <button class="nav-link" id="comments-tab" data-bs-toggle="tab"
                                                data-bs-target="#comments-tab-pane" type="button" role="tab"
                                                aria-controls="comments-tab-pane" aria-selected="false">
                                                Other Comments
                                            </button>
                                        </li>
                                    </ul>
                                    <div class="tab-content" id="myTabContent">
                                        <div class="tab-pane fade show active py-5" id="home-tab-pane" role="tabpanel"
                                            aria-labelledby="home-tab" tabindex="0">
                                            <p>
                                                Lorem ipsum dolor sit amet, consectetur adipiscing
                                                elit. Donec luctus tincidunt aliquam. Aliquam
                                                gravida massa at sem vulputate interdum et vel eros.
                                                Maecenas eros enim, tincidunt vel turpis vel,
                                                dapibus tempus nulla. Donec vel nulla dui.
                                                Pellentesque sed ante sed ligula hendrerit
                                                condimentum. Suspendisse rhoncus fringilla ipsum
                                                quis porta. Morbi tincidunt viverra pharetra.
                                            </p>

                                            <p>
                                                Vestibulum vel mauris et odio lobortis laoreet eget
                                                eu magna. Proin mauris erat, luctus at nulla ut,
                                                lobortis mattis magna. Morbi a arcu lacus. Maecenas
                                                tristique velit vitae nisi consectetur, in mattis
                                                diam sodales. Mauris sagittis sem mattis justo
                                                bibendum, a eleifend dolor facilisis. Mauris nec
                                                pharetra tortor, ac aliquam felis. Nunc pretium erat
                                                sed quam consectetur fringilla.
                                            </p>

                                            <p>
                                                Aliquam ultricies nunc porta metus interdum mollis.
                                                Donec porttitor libero augue, vehicula tincidunt
                                                lectus placerat a. Sed tincidunt dolor non sem
                                                dictum dignissim. Nulla vulputate orci felis, ac
                                                ornare purus ultricies a. Fusce euismod magna orci,
                                                sit amet aliquam turpis dignissim ac. In at tortor
                                                at ligula pharetra sollicitudin. Sed tincidunt,
                                                purus eget laoreet elementum, felis est pharetra
                                                ante, tincidunt feugiat libero enim sed risus.
                                            </p>

                                            <p>
                                                Sed at leo sit amet mi bibendum aliquam. Interdum et
                                                malesuada fames ac ante ipsum primis in faucibus.
                                                Praesent cursus varius odio, non faucibus dui. Nunc
                                                vehicula lectus sed velit suscipit aliquam vitae eu
                                                ipsum. Curabitur hendrerit magna a quam semper, at
                                                tristique mauris gravida. Donec consequat elementum
                                                lorem, ac luctus ligula. Quisque viverra fringilla
                                                mi vel aliquam. Class aptent taciti sociosqu ad
                                                litora torquent per conubia nostra, per inceptos
                                                himenaeos. Lorem ipsum dolor sit amet, consectetur
                                                adipiscing elit.
                                            </p>
                                        </div>

                                        <div class="tab-pane fade py-5" id="profile-tab-pane" role="tabpanel"
                                            aria-labelledby="profile-tab" tabindex="0">
                                            <div class="d-flex justify-content-between">
                                                <ul>
                                                    <li>
                                                        <i class="fas fa-check text-danger me-1"></i>
                                                        Adaptive Cruise Control
                                                    </li>
                                                    <li>
                                                        <i class="fas fa-check text-danger me-1"></i>
                                                        Adaptive Cruise Control
                                                    </li>
                                                    <li>
                                                        <i class="fas fa-check text-danger me-1"></i>
                                                        Adaptive Cruise Control
                                                    </li>
                                                    <li>
                                                        <i class="fas fa-check text-danger me-1"></i>
                                                        Adaptive Cruise Control
                                                    </li>
                                                    <li>
                                                        <i class="fas fa-check text-danger me-1"></i>
                                                        Adaptive Cruise Control
                                                    </li>
                                                    <li>
                                                        <i class="fas fa-check text-danger me-1"></i>
                                                        Adaptive Cruise Control
                                                    </li>
                                                    <li>
                                                        <i class="fas fa-check text-danger me-1"></i>
                                                        Adaptive Cruise Control
                                                    </li>
                                                    <li>
                                                        <i class="fas fa-check text-danger me-1"></i>
                                                        Adaptive Cruise Control
                                                    </li>
                                                    <li>
                                                        <i class="fas fa-check text-danger me-1"></i>
                                                        Adaptive Cruise Control
                                                    </li>
                                                    <li>
                                                        <i class="fas fa-check text-danger me-1"></i>
                                                        Adaptive Cruise Control
                                                    </li>
                                                </ul>

                                                <ul>
                                                    <li>
                                                        <i class="fas fa-check text-danger me-1"></i>
                                                        Adaptive Cruise Control
                                                    </li>
                                                    <li>
                                                        <i class="fas fa-check text-danger me-1"></i>
                                                        Adaptive Cruise Control
                                                    </li>
                                                    <li>
                                                        <i class="fas fa-check text-danger me-1"></i>
                                                        Adaptive Cruise Control
                                                    </li>
                                                    <li>
                                                        <i class="fas fa-check text-danger me-1"></i>
                                                        Adaptive Cruise Control
                                                    </li>
                                                    <li>
                                                        <i class="fas fa-check text-danger me-1"></i>
                                                        Adaptive Cruise Control
                                                    </li>
                                                    <li>
                                                        <i class="fas fa-check text-danger me-1"></i>
                                                        Adaptive Cruise Control
                                                    </li>
                                                    <li>
                                                        <i class="fas fa-check text-danger me-1"></i>
                                                        Adaptive Cruise Control
                                                    </li>
                                                    <li>
                                                        <i class="fas fa-check text-danger me-1"></i>
                                                        Adaptive Cruise Control
                                                    </li>
                                                    <li>
                                                        <i class="fas fa-check text-danger me-1"></i>
                                                        Adaptive Cruise Control
                                                    </li>
                                                    <li>
                                                        <i class="fas fa-check text-danger me-1"></i>
                                                        Adaptive Cruise Control
                                                    </li>
                                                </ul>

                                                <ul>
                                                    <li>
                                                        <i class="fas fa-check text-danger me-1"></i>
                                                        Adaptive Cruise Control
                                                    </li>
                                                    <li>
                                                        <i class="fas fa-check text-danger me-1"></i>
                                                        Adaptive Cruise Control
                                                    </li>
                                                    <li>
                                                        <i class="fas fa-check text-danger me-1"></i>
                                                        Adaptive Cruise Control
                                                    </li>
                                                    <li>
                                                        <i class="fas fa-check text-danger me-1"></i>
                                                        Adaptive Cruise Control
                                                    </li>
                                                    <li>
                                                        <i class="fas fa-check text-danger me-1"></i>
                                                        Adaptive Cruise Control
                                                    </li>
                                                    <li>
                                                        <i class="fas fa-check text-danger me-1"></i>
                                                        Adaptive Cruise Control
                                                    </li>
                                                    <li>
                                                        <i class="fas fa-check text-danger me-1"></i>
                                                        Adaptive Cruise Control
                                                    </li>
                                                    <li>
                                                        <i class="fas fa-check text-danger me-1"></i>
                                                        Adaptive Cruise Control
                                                    </li>
                                                    <li>
                                                        <i class="fas fa-check text-danger me-1"></i>
                                                        Adaptive Cruise Control
                                                    </li>
                                                    <li>
                                                        <i class="fas fa-check text-danger me-1"></i>
                                                        Adaptive Cruise Control
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>

                                        <div class="tab-pane fade py-5" id="contact-tab-pane" role="tabpanel"
                                            aria-labelledby="contact-tab" tabindex="0">
                                            <div class="spechBox">
                                                <div class="mb-5">
                                                    <h4>Engine</h4>
                                                    <ul>
                                                        <li class="d-flex justify-content-between">
                                                            <strong>Layout / number of cylinders</strong>
                                                            <span>6</span>
                                                        </li>
                                                        <li class="d-flex justify-content-between">
                                                            <strong>Displacement</strong>
                                                            <span>3.4 l</span>
                                                        </li>
                                                        <li class="d-flex justify-content-between">
                                                            <strong>Engine Layout</strong>
                                                            <span>Mid-engine</span>
                                                        </li>
                                                        <li class="d-flex justify-content-between">
                                                            <strong>Horespower</strong>
                                                            <span>315 hp</span>
                                                        </li>
                                                        <li class="d-flex justify-content-between">
                                                            <strong>@ rpm</strong>
                                                            <span>6,700 rpm</span>
                                                        </li>
                                                        <li class="d-flex justify-content-between">
                                                            <strong>Torque</strong>
                                                            <span>266 lb.-ft.</span>
                                                        </li>
                                                        <li class="d-flex justify-content-between">
                                                            <strong>Compression ratio</strong>
                                                            <span>12.5 : 1</span>
                                                        </li>
                                                    </ul>
                                                </div>

                                                <div class="mb-5">
                                                    <h4>Performance</h4>
                                                    <ul>
                                                        <li class="d-flex justify-content-between">
                                                            <strong>Top Track Speed</strong>
                                                            <span>173 mph</span>
                                                        </li>
                                                        <li class="d-flex justify-content-between">
                                                            <strong>0 - 60 mph</strong>
                                                            <span>4.8 s</span>
                                                        </li>
                                                    </ul>
                                                </div>

                                                <div class="mb-5">
                                                    <h4>Transmission</h4>
                                                    <ul>
                                                        <li class="d-flex justify-content-between align-items-center">
                                                            <strong>Manual Gearbox</strong>
                                                            <span>6-speed with dual-mass flywheel and
                                                                self-adjusting clutch</span>
                                                        </li>
                                                    </ul>
                                                </div>

                                                <div class="mb-5">
                                                    <h4>Fuel Consumtion</h4>
                                                    <ul>
                                                        <li class="d-flex justify-content-between align-items-center">
                                                            <strong>City (estimate)</strong>
                                                            <span>20</span>
                                                        </li>
                                                        <li class="d-flex justify-content-between align-items-center">
                                                            <strong>Highway (estimate)</strong>
                                                            <span>28</span>
                                                        </li>
                                                    </ul>
                                                </div>

                                                <div class="mb-5">
                                                    <h4>Body</h4>
                                                    <ul>
                                                        <li class="d-flex justify-content-between">
                                                            <strong>Langth</strong>
                                                            <span>172 in.</span>
                                                        </li>
                                                        <li class="d-flex justify-content-between">
                                                            <strong>width</strong>
                                                            <span>70.9 in</span>
                                                        </li>
                                                        <li class="d-flex justify-content-between">
                                                            <strong>hight</strong>
                                                            <span>60.9 in.</span>
                                                        </li>
                                                        <li class="d-flex justify-content-between">
                                                            <strong>Wheelbase</strong>
                                                            <span>87.4 in</span>
                                                        </li>
                                                        <li class="d-flex justify-content-between">
                                                            <strong>Maximum Playload</strong>
                                                            <span>739 lbs</span>
                                                        </li>
                                                        <li class="d-flex justify-content-between">
                                                            <strong>Curb weight</strong>
                                                            <span>2910 lbs</span>
                                                        </li>
                                                    </ul>
                                                </div>

                                                <div class="mb-5">
                                                    <h4>Capacities</h4>
                                                    <ul>
                                                        <li class="d-flex justify-content-between align-items-center">
                                                            <strong>Luggage compartment volume</strong>
                                                            <span>5.3 cu. ft. (front) / 4.6 cu. ft.
                                                                (rear)</span>
                                                        </li>
                                                        <li class="d-flex justify-content-between align-items-center">
                                                            <strong>Fuel Tank Capacity</strong>
                                                            <span>16.9 gal.</span>
                                                        </li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="tab-pane fade py-5" id="location-tab-pane" role="tabpanel"
                                            aria-labelledby="location-tab" tabindex="0">
                                            <div>
                                                <iframe
                                                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d5772.120808241165!2d-79.39735202488863!3d43.667713551493726!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x882b34baf3dae513%3A0xc98434e11ec5f592!2sRoyal%20Ontario%20Museum!5e0!3m2!1sen!2sus!4v1795549049571!5m2!1sen!2sus"
                                                    width="100%" height="350" style="border: 0" allowfullscreen=""
                                                    loading="lazy"
                                                    referrerpolicy="strict-origin-when-cross-origin"></iframe>
                                            </div>
                                        </div>

                                        <div class="tab-pane fade py-4" id="comments-tab-pane" role="tabpanel"
                                            aria-labelledby="comments-tab" tabindex="0">
                                            <div>
                                                <p class="mb-4">
                                                    Vestibulum sit amet ligula eget nibh cursus
                                                    bibendum et id eros. Nam congue, dui quis
                                                    consectetur blandit, neque neque mattis diam,
                                                    vitae egestas urna lectus eu turpis. In vitae
                                                    commodo sem. Etiam vehicula sed ligula malesuada
                                                    cursus. Cras augue elit, tempus at dignissim sed,
                                                    egestas eget leo. Vestibulum ante ipsum primis in
                                                    faucibus orci luctus et ultrices posuere cubilia
                                                    Curae; Nam mollis luctus nibh et bibendum. Morbi
                                                    congue lectus nec congue congue. Nulla molestie
                                                    feugiat quam ac sollicitudin. Nulla sed congue
                                                    lectus. Donec blandit elit sit amet aliquet
                                                    laoreet.
                                                </p>
                                                <img src="{{ asset('frontend/images/engine.png') }}" alt=""
                                                    class="img-fluid w-100" />
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="calculatorPart">
                                    <div class="socailSharePart mb-4">
                                        <ul class="d-flex gap-2">
                                            <li>
                                                <a href=""><i class="fab fa-facebook-f"></i> Like</a>
                                                <span class="so-count">0</span>
                                            </li>
                                            <li>
                                                <a href=""><i class="fab fa-pinterest-p"></i> Like</a>
                                                <span class="so-count">0</span>
                                            </li>
                                            <li>
                                                <a href=""><i class="fab fab fa-twitter"></i> Like</a>
                                                <span class="so-count">0</span>
                                            </li>
                                        </ul>
                                    </div>

                                    <div class="caluculatorBox">
                                        <h4>Financing Calculator</h4>

                                        <form action="" method="get">
                                            <div class="d-flex justify-content-between align-items-center mb-4">
                                                <label for="vehicleCost" class="w-75">
                                                    Cost of Vehicle ($):
                                                </label>
                                                <input type="number" id="vehicleCost" name="vehicle_cost"
                                                    placeholder="10000" class="w-25" />
                                            </div>

                                            <div class="d-flex justify-content-between align-items-center mb-4">
                                                <label for="downPayment" class="w-75">
                                                    Down Payment ($):
                                                </label>
                                                <input type="number" id="downPayment" name="down_payment"
                                                    placeholder="10000" class="w-25" />
                                            </div>

                                            <div class="d-flex justify-content-between align-items-center mb-4">
                                                <label for="interestRate" class="w-75">
                                                    Annual Interest Rate (%):
                                                </label>
                                                <input type="number" id="interestRate" name="interest_rate"
                                                    placeholder="10" class="w-25" />
                                            </div>

                                            <div class="d-flex justify-content-between align-items-center mb-4">
                                                <label for="loanTerm" class="w-75">
                                                    Term of Loan in Years:
                                                </label>
                                                <input type="number" id="loanTerm" name="loan_term" placeholder="6"
                                                    class="w-25" />
                                            </div>

                                            <div class="d-flex justify-content-between align-items-center mb-4">
                                                <label for="paymentFrequency" class="w-75">
                                                    Frequency of Payments:
                                                </label>

                                                <select name="payment_frequency" id="paymentFrequency">
                                                    <option value="bi-weekly" selected>
                                                        Bi-weekly
                                                    </option>
                                                    <option value="weekly">Weekly</option>
                                                    <option value="monthly">Monthly</option>
                                                    <option value="semi-monthly">Semi-monthly</option>
                                                </select>
                                            </div>

                                            <button type="submit" class="btn btn-danger">
                                                Calculate my payment
                                            </button>

                                            <div>
                                                <ul>
                                                    <li class="d-flex justify-content-between">
                                                        <strong>Number of Payments:</strong>
                                                        <span>20</span>
                                                    </li>

                                                    <li class="d-flex justify-content-between">
                                                        <strong>Payment Amount:</strong>
                                                        <span>$4657</span>
                                                    </li>
                                                </ul>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- slider part  -->
    <section class="sliderVehicle">
        <div class="container">
            <div class="row">
                <div class="col-lg-3">
                    <div class="sliderHead" data-aos="fade-right" data-aos-duration="1500">
                        <h3><strong>Recent Vehicles</strong></h3>
                        <p>
                            Browse through the vast selection of vehicles that have
                            recently been added to our inventory.
                        </p>
                        <div class="sliderBtnGroup d-flex gap-2">
                            <span class="sliderBtn" id="productPrev">
                                <i class="fas fa-caret-left"></i>
                            </span>

                            <span class="sliderBtn" id="productNext">
                                <i class="fas fa-caret-right"></i>
                            </span>
                        </div>
                    </div>
                </div>
                <div class="col-lg-9">
                    <div class="sliderBox" data-aos="fade-left" data-aos-duration="1500">
                        <div class="productSlider">
                            <div class="sliderItemBox">
                                <div class="sliderImage">
                                    <img src="{{ asset('frontend/images/c-car1.jpg') }}" alt=""
                                        class="img-fluid" />
                                    <div class="slideOverlay">
                                        <a href="">
                                            <i class="far fa-plus-square"></i>
                                        </a>
                                    </div>
                                </div>
                                <div class="sliderCont text-center">
                                    <h5>2012 Porsche Cayenne GTS</h5>
                                    <h6>1 Owner, 26,273 miles</h6>
                                    <p><span>$</span> 102,995</p>
                                </div>

                                <div class="badgeSlider">
                                    <span>Just Arraived</span>
                                </div>
                            </div>

                            <div class="sliderItemBox">
                                <div class="sliderImage">
                                    <img src="{{ asset('frontend/images/c-car2.jpg') }}" alt=""
                                        class="img-fluid" />
                                    <div class="slideOverlay">
                                        <a href="">
                                            <i class="far fa-plus-square"></i>
                                        </a>
                                    </div>
                                </div>
                                <div class="sliderCont text-center">
                                    <h5>2012 Porsche Cayenne GTS</h5>
                                    <h6>1 Owner, 26,273 miles</h6>
                                    <p><span>$</span> 102,995</p>
                                </div>

                                <div class="badgeSlider">
                                    <span>Just Arraived</span>
                                </div>
                            </div>

                            <div class="sliderItemBox">
                                <div class="sliderImage">
                                    <img src="{{ asset('frontend/images/c-car3.jpg') }}" alt=""
                                        class="img-fluid" />
                                    <div class="slideOverlay">
                                        <a href="">
                                            <i class="far fa-plus-square"></i>
                                        </a>
                                    </div>
                                </div>
                                <div class="sliderCont text-center">
                                    <h5>2012 Porsche Cayenne GTS</h5>
                                    <h6>1 Owner, 26,273 miles</h6>
                                    <p><span>$</span> 102,995</p>
                                </div>

                                <div class="badgeSlider">
                                    <span>Just Arraived</span>
                                </div>
                            </div>

                            <div class="sliderItemBox">
                                <div class="sliderImage">
                                    <img src="{{ asset('frontend/images/c-car4.jpg') }}" alt=""
                                        class="img-fluid" />
                                    <div class="slideOverlay">
                                        <a href="">
                                            <i class="far fa-plus-square"></i>
                                        </a>
                                    </div>
                                </div>
                                <div class="sliderCont text-center">
                                    <h5>2012 Porsche Cayenne GTS</h5>
                                    <h6>1 Owner, 26,273 miles</h6>
                                    <p><span>$</span> 102,995</p>
                                </div>

                                <div class="badgeSlider">
                                    <span>Just Arraived</span>
                                </div>
                            </div>

                            <div class="sliderItemBox">
                                <div class="sliderImage">
                                    <img src="{{ asset('frontend/images/c-car5.jpg') }}" alt=""
                                        class="img-fluid" />
                                    <div class="slideOverlay">
                                        <a href="">
                                            <i class="far fa-plus-square"></i>
                                        </a>
                                    </div>
                                </div>
                                <div class="sliderCont text-center">
                                    <h5>2012 Porsche Cayenne GTS</h5>
                                    <h6>1 Owner, 26,273 miles</h6>
                                    <p><span>$</span> 102,995</p>
                                </div>

                                <div class="badgeSlider">
                                    <span>Just Arraived</span>
                                </div>
                            </div>

                            <div class="sliderItemBox">
                                <div class="sliderImage">
                                    <img src="{{ asset('frontend/images/c-car6.jpg') }}" alt=""
                                        class="img-fluid" />
                                    <div class="slideOverlay">
                                        <a href="">
                                            <i class="far fa-plus-square"></i>
                                        </a>
                                    </div>
                                </div>
                                <div class="sliderCont text-center">
                                    <h5>2012 Porsche Cayenne GTS</h5>
                                    <h6>1 Owner, 26,273 miles</h6>
                                    <p><span>$</span> 102,995</p>
                                </div>

                                <div class="badgeSlider">
                                    <span>Just Arraived</span>
                                </div>
                            </div>

                            <div class="sliderItemBox">
                                <div class="sliderImage">
                                    <img src="{{ asset('frontend/images/c-car7.jpg') }}" alt=""
                                        class="img-fluid" />
                                    <div class="slideOverlay">
                                        <a href="">
                                            <i class="far fa-plus-square"></i>
                                        </a>
                                    </div>
                                </div>
                                <div class="sliderCont text-center">
                                    <h5>2012 Porsche Cayenne GTS</h5>
                                    <h6>1 Owner, 26,273 miles</h6>
                                    <p><span>$</span> 102,995</p>
                                </div>

                                <div class="badgeSlider">
                                    <span>Just Arraived</span>
                                </div>
                            </div>

                            <div class="sliderItemBox">
                                <div class="sliderImage">
                                    <img src="{{ asset('frontend/images/c-car8.jpg') }}" alt=""
                                        class="img-fluid" />
                                    <div class="slideOverlay">
                                        <a href="">
                                            <i class="far fa-plus-square"></i>
                                        </a>
                                    </div>
                                </div>
                                <div class="sliderCont text-center">
                                    <h5>2012 Porsche Cayenne GTS</h5>
                                    <h6>1 Owner, 26,273 miles</h6>
                                    <p><span>$</span> 102,995</p>
                                </div>

                                <div class="badgeSlider">
                                    <span>Just Arraived</span>
                                </div>
                            </div>

                            <div class="sliderItemBox">
                                <div class="sliderImage">
                                    <img src="{{ asset('frontend/images/c-car9.jpg') }}" alt=""
                                        class="img-fluid" />
                                    <div class="slideOverlay">
                                        <a href="">
                                            <i class="far fa-plus-square"></i>
                                        </a>
                                    </div>
                                </div>
                                <div class="sliderCont text-center">
                                    <h5>2012 Porsche Cayenne GTS</h5>
                                    <h6>1 Owner, 26,273 miles</h6>
                                    <p><span>$</span> 102,995</p>
                                </div>

                                <div class="badgeSlider">
                                    <span>Just Arraived</span>
                                </div>
                            </div>

                            <div class="sliderItemBox">
                                <div class="sliderImage">
                                    <img src="{{ asset('frontend/images/c-car6.jpg') }}" alt=""
                                        class="img-fluid" />
                                    <div class="slideOverlay">
                                        <a href="">
                                            <i class="far fa-plus-square"></i>
                                        </a>
                                    </div>
                                </div>
                                <div class="sliderCont text-center">
                                    <h5>2012 Porsche Cayenne GTS</h5>
                                    <h6>1 Owner, 26,273 miles</h6>
                                    <p><span>$</span> 102,995</p>
                                </div>

                                <div class="badgeSlider">
                                    <span>Just Arraived</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection
