<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Market Place</title>
    <link rel="stylesheet" href="{{ asset("css/admin/style.css") }}">
    <link rel="stylesheet" href="{{url("css/admin/market_place.css")}}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
        crossorigin="anonymous"></script>

    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet" />
</head>

<body>

    <!-- navbaar -->
    <header>
        <div>
            <h3 style="font-family: algerian, courier; color: #0a5eb0;" class="text-center">Gondwana University
                Gadchiroli</h3>
            <div class="container header-img">
                <img src="{{ url(asset('images/gug logo.jpg')) }}" alt="" />
                <img src="{{ url(asset('images/tricef name.jpg')) }}" alt="" />
                <img src="{{ url(asset('images/tricef logo.jpg')) }}" alt="" />
            </div>
            <h1>
                TribeTech Community Entrepreneurship Foundation - Incubation Center
            </h1>
        </div>
        <nav class="navbar navbar-expand-lg">
            <div class="container">
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                    data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent"
                    aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <ul class="navbar-nav me-auto ml-4 mb-2 d-flex justify-content-between mb-lg-0">
                        <li class="nav-item dropdown">
                            <a class="nav-link mx-2 py-3 px-4 text-white" id="about" href="./index.html">About Us</a>
                            <ul class="dropdown-content">
                                <li><a href="#about">About GuG Incubation Center (TRICEF)</a></li>
                                <li><a href="#vision-mission">Mission</a></li>
                                <li><a href="#vision-mission">Vission</a></li>
                            </ul>
                        </li>
                        <li class="nav-item dropdown">
                            <a class="nav-link mx-2 py-3 px-4 text-white" href="./Leadership.html">Leadership</a>
                            <ul class="dropdown-content">
                                <li>
                                    <a href="./Leadership.html#directors">Board of Directors of the Section 8
                                        Company</a>
                                </li>
                                <li><a href="./Leadership.html#team">The Team</a></li>
                            </ul>
                        </li>

                        <li class="nav-item dropdown">
                            <a class="nav-link mx-2 py-3 px-4 text-white" href="./infrastructer.html">Infrastructure</a>
                            <ul class="dropdown-content">
                                <li><a href="./infrastructer.html">Physical (Area in sq. ft.)</a></li>
                                <!-- <li><a href="#">Virtual</a></li>
                  <li><a href="#">Permanent Infrastructure</a></li> -->
                            </ul>
                        </li>
                        <li class="nav-item dropdown">
                            <a class="nav-link mx-2 py-3 px-4 text-white" href="./market_place.html">Market Place</a>
                            <ul class="dropdown-content">
                                <li><a href="./market_place.html">About GuG Incubation Center (TRICEF)</a></li>

                            </ul>
                        </li>
                        <li class="nav-item dropdown">
                            <a class="nav-link mx-2 py-3 px-4 text-white" href="./offerings.html">Offerings</a>
                            <ul class="dropdown-content">
                                <li><a href="./offerings.html">Accelerator Program</a></li>
                                <li><a href="./offerings.html">Early-Stage Program</a></li>
                                <li><a href="./offerings.html"> Stakeholder Engagement Program</a></li>
                                <li><a href="./offerings.html#workshop"> Workshop/Training</a></li>
                                <li><a href="./offerings.html#workshop"> Rural Digital Entrepreneur</a></li>
                                <li><a href="./offerings.html#workshop">TRICEF Fellow/Intern</a></li>
                            </ul>
                        </li>
                        <li class="nav-item dropdown">
                            <a class="nav-link mx-2 py-3 px-4 text-white" href="./activities.html">Activities</a>
                            <ul class="dropdown-content">
                                <li>
                                    <a href="./activities.html">Produt Standardization Consultant Visit</a>
                                </li>
                                <li><a href="./activities.html#Packaging">Packaging Workshop</a></li>
                                <li>
                                    <a href="./activities.html#WorldBank">World Bank Visit</a>
                                </li>
                                <li>
                                    <a href="./activities.html#Ideation">Ideation Workshop (FABLAB)</a>
                                </li>
                                <li>
                                    <a href="./activities.html#MSFDA">MSFDA</a>
                                </li>
                                <li><a href="./activities.html#agro">Participation at Agro - Exhibit</a>
                                </li>
                                <li><a href="./activities.html#startup">National Stratup Day , Jio World Centre,
                                        Mumbai</a>
                                </li>
                            </ul>
                        </li>
                        <li class="nav-item dropdown">
                            <a class="nav-link mx-2 py-3 px-4 text-white" href="./upcoming_events.html">Upcoming
                                Events</a>
                            <ul class="dropdown-content">
                                <li><a href="./upcoming_events.html">Enquiry Form</a></li>
                                <li><a href="#">TRICEF Brochure</a></li>
                            </ul>
                        </li>
                        <li class="nav-item dropdown">
                            <a class="nav-link mx-2 py-3 px-4 text-white" href="#contact">Contact Us</a>
                            <ul class="dropdown-content">
                                <li><a href="#contact">Contact Details</a></li>
                            </ul>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>
    </header>

    <!-- product navbar section  -->
    <nav class="navbar bg-body-tertiary">
        <div class="container">
            <a class="navbar-brand login-btn"> <button class="login">Login</button> </a>
            <form class="d-flex" role="search">
                <input class="me-2" type="search" placeholder="Search">
                <button class="btn btn-outline-success" type="submit">Search</button>
            </form>
        </div>
    </nav>

    <!-- Category Section -->
    <section class="container mt-5">
        <div class="category">


            <div class="category-img">
                <a href="#tourism">
                    <img src="{{ url(asset('images/tourism.png')) }}" alt="">
                    <p>Tourism</p>
                </a>
            </div>

            <div class="category-img">
                <a href="#panchgavya">
                    <img src="{{ url(asset('images/milk.png')) }}" alt="">
                    <p>Panchgavya</p>
                </a>
            </div>

            <div class="category-img">
                <a href="#forest-produce">
                    <img src="{{ url(asset('images/forest.png')) }}" alt="">
                    <p>Minor Forest Produce</p>
                </a>
            </div>

            <div class="category-img">
                <a href="#drone">
                    <img src="{{ url(asset('images/drone.png')) }}" alt="">
                    <p>Drone</p>
                </a>
            </div>

            <div class="category-img">
                <a href="#rock-dhokra">
                    <img src="{{ url(asset('images/ceramics.png')) }}" alt="">
                    <p>Rock Dhokra Artefacts</p>
                </a>

            </div>

            <div class="category-img">
                <a href="#banboo">
                    <img src="{{ url(asset('images/china.png')) }}" alt="">
                    <p>Bamboo</p>
                </a>
            </div>

            <div class="category-img">
                <a href="#medicines">
                    <img src="{{ url(asset('images/herb.png')) }}" alt="">
                    <p>Ethno-Medicines</p>
                </a>
            </div>

            <div class="category-img">
                <a href="#aquaculture">
                    <img src="{{ url(asset('images/fish.png')) }}" alt="">
                    <p>Aquaculture</p>
                </a>
            </div>

            <div class="category-img">
                <a href="#agriculture">
                    <img src="{{ url(asset('images/harvest.png')) }}" alt="">
                    <p>Agriculture</p>
                </a>
            </div>



        </div>
    </section>


    <!-- Tourism Section -->
    <section id="tourism">
        <h2> <img src="./assets/market place/nav-category-items/tourism.png" alt=""> Tourism</h2>
        <section class="products-items">
            <div class="product-container tourism">
                @foreach ($products as $product)
                    <div class="product">
                        <img src="{{ url(asset("storage/" . $product->img_url)) }}" alt="{{ $product->name }}">
                        <div class="product-details">
                            <div class="product-name">{{ $product->name }}</div>
                            <div class="product-price">{{ $product->price }}</div>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>
    </section>

    <!-- Panchgavya section  -->
    <section id="panchgavya">
        <h2> <img src="./assets/market place/nav-category-items/milk.png" alt="">Panchgavya</h2>
        <section class="products-items">
            <div class="product-container panchgavya ">
                @foreach ($products as $product)
                    <div class="product">
                        <img src="{{ url(asset("storage/" . $product->img_url)) }}" alt="{{ $product->name }}">
                        <div class="product-details">
                            <div class="product-name">{{ $product->name }}</div>
                            <div class="product-price">{{ $product->price }}</div>
                        </div>
                    </div>
                @endforeach
                <!-- Products will be dynamically added here by JavaScript -->
            </div>
        </section>
    </section>

    <!-- Minor Forest Produce Section -->
    <section id="forest-produce">
        <h2> <img src="./assets/market place/nav-category-items/forest.png" alt=""> Minor Forest Produce</h2>
        <section class="products-items">
            <div class="product-container forest-produce">
                @foreach ($products as $product)
                    <div class="product">
                        <img src="{{ url(asset("storage/" . $product->img_url)) }}" alt="{{ $product->name }}">
                        <div class="product-details">
                            <div class="product-name">{{ $product->name }}</div>
                            <div class="product-price">{{ $product->price }}</div>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>
    </section>

    <!-- Drone Section -->
    <section id="drone">
        <h2> <img src="./assets/market place/nav-category-items/drone.png" alt=""> Drone</h2>
        <section class="products-items">
            <div class="product-container drone">
                @foreach ($products as $product)
                    <div class="product">
                        <img src="{{ url(asset("storage/" . $product->img_url)) }}" alt="{{ $product->name }}">
                        <div class="product-details">
                            <div class="product-name">{{ $product->name }}</div>
                            <div class="product-price">{{ $product->price }}</div>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>
    </section>

    <!-- Rock Dhokra Artefacts Section -->
    <section id="rock-dhokra">
        <h2> <img src="./assets/market place/nav-category-items/ceramics.png" alt=""> Rock Dhokra Artefacts</h2>
        <section class="products-items">
            <div class="product-container rock-dhokra">
                @foreach ($products as $product)
                    <div class="product">
                        <img src="{{ url(asset("storage/" . $product->img_url)) }}" alt="{{ $product->name }}">
                        <div class="product-details">
                            <div class="product-name">{{ $product->name }}</div>
                            <div class="product-price">{{ $product->price }}</div>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>
    </section>


    <!-- Bamboo Section -->
    <section id="banboo" class="">
        <h2> <img src="./assets/market place/nav-category-items/china.png" alt=""> Bamboo</h2>
        <section class="products-items">
            <div class="product-container bamboo">
                @foreach ($products as $product)
                    <div class="product">
                        <img src="{{ url(asset("storage/" . $product->img_url)) }}" alt="{{ $product->name }}">
                        <div class="product-details">
                            <div class="product-name">{{ $product->name }}</div>
                            <div class="product-price">{{ $product->price }}</div>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>
    </section>


    <!-- Ethno-Medicines Section -->
    <section id="medicines">
        <h2> <img src="./assets/market place/nav-category-items/herb.png" alt=""> Ethno-Medicines</h2>
        <section class="products-items">
            <div class="product-container medicines ">
                @foreach ($products as $product)
                    <div class="product">
                        <img src="{{ url(asset("storage/" . $product->img_url)) }}" alt="{{ $product->name }}">
                        <div class="product-details">
                            <div class="product-name">{{ $product->name }}</div>
                            <div class="product-price">{{ $product->price }}</div>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>
    </section>


    <!-- aquaculture secion -->
    <section id="aquaculture">
        <h2> <img src="./assets/market place/nav-category-items/fish.png" alt=""> Aquaculture</h2>
        <section class="products-items">
            <div class="product-container aquaculture">
                @foreach ($products as $product)
                    <div class="product">
                        <img src="{{ url(asset("storage/" . $product->img_url)) }}" alt="{{ $product->name }}">
                        <div class="product-details">
                            <div class="product-name">{{ $product->name }}</div>
                            <div class="product-price">{{ $product->price }}</div>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>
    </section>

    <!-- Agriculture Section -->
    <section id="agriculture">
        <h2> <img src="./assets/market place/nav-category-items/harvest.png" alt=""> Agriculture</h2>
        <section class="products-items">
            <div class="product-container agriculture">
                @foreach ($products as $product)
                    <div class="product">
                        <img src="{{ url(asset("storage/" . $product->img_url)) }}" alt="{{ $product->name }}">
                        <div class="product-details">
                            <div class="product-name">{{ $product->name }}</div>
                            <div class="product-price">{{ $product->price }}</div>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>
    </section>



    <!--Footer Section-->
    <footer id="contact" class="text-white py-5 mt-5">
        <div class="container">
            <div class="row mb-5">

                <!-- Contact Info Section -->
                <div class="col-md-6 contact-info">
                    <h5>Contact Information</h5>
                    <p>
                        Prof. Manish D. Uttarwar<br />Director, TRICEF<br />Phone:
                        07132-223120, 9822469609<br />Email:
                        <a href="mailto:diilgug@gmail.com" class="text-white">diilgug@gmail.com</a>
                    </p>
                    <p>
                        Dr. Aniruddha S. Gachake<br />Team Executive, TRICEF<br />Phone:
                        8180830907<br />Email:
                        <a href="mailto:asgachake@gmail.com" class="text-white">asgachake@gmail.com</a>
                    </p>
                </div>

                <!-- Social Media Section -->
                <div class="col-md-6">
                    <div class="social">
                        <h5>Follow Us</h5>
                        <div class="social-media d-flex justify-content-start">
                            <a href=""><img src="../assets/social media icons/whatsapp.png"
                                    alt=""><span>WhatsApp</span></a>
                            <a href=""><img src="../assets/social media icons/instagram.png"
                                    alt=""><span>Instagram</span></a>
                            <a href=""><img src="../assets/social media icons/facebook.png"
                                    alt=""><span>Facebook</span></a>
                            <a href=""><img src="../assets/social media icons/linkedin.png"
                                    alt=""><span>LinkedIn</span></a>
                            <a href=""><img src="../assets/social media icons/youtube.png"
                                    alt=""><span>YouTube</span></a>
                            <a href=""><img src="../assets/social media icons/twitter.png"
                                    alt=""><span>Twitter</span></a>
                        </div>
                    </div>
                </div>
            </div>



        </div>
    </footer>
    <div style="background-color: #4A3CE7; width: 100%; height: 50px; text-align: center; padding-top: 10px;">
        <p style="color: white;">© 2025 TRICEF. All Rights Reserved.</p>
    </div>
    <!-- Footer Section End  -->




</body>

</html>


<!-- https://youtu.be/5F97sauseHs?si=ozuPvUDZlik7fELH -->