<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" type="image/x-icon" href="assets/images/fav.png">
    <title>INTELLECTAI Dashboard</title>
    <!-- bootstrap Css -->
    <link rel="stylesheet preload" href="assets/css/plugins/fontawesome-6.css" as="style">
    <link rel="stylesheet preload" href="assets/css/plugins/swiper.css" as="style">
    <link rel="stylesheet preload" href="assets/css/vendor/bootstrap.min.css" as="style">
    <link rel="stylesheet preload" href="assets/css/style.css" as="style">

</head>

<body>

    <!-- header area -->
    <?php include 'header.php'; ?>
    
    <div class="dash-board-main-wrapper">
        <?php include 'sidebar.php' ?>
        <div class="main-center-content-m-left main-center-content-m-left">
            <div class="banner-badge bg_image">
                <div class="inner">
                    <h3 class="title">Generate New Ideas for Your Content</h3>
                    <p class="dsic">
                        IntellectAi is the place to create, publish and monetize content using the power of AI. Use the
                        IntellectAi AI Studio to create amazing generative images, music, and audio.
                    </p>
                    <a href="#" class="rts-btn btn-blur">Try Now</a>
                    <div class="inner-right-iamge">
                        <img src="assets/images/banner/01.png" alt="banner">
                    </div>
                </div>
            </div>
            <div class="search__generator mt--50">

                <h4 class="title color-white-title-home">👋 Welcome, Mack Gok</h4>



                <div class="tab-content mt--50" id="pills-tabContent">
                    <!-- single tab content area start -->
                    <div class="row g-5">
                        <div class="col-xl-4 col-lg-6 col-md-6 col-sm-12 col-12">
                            <!-- single image generator area start -->
                            <div class="single-image-generator">
                                <a href="image-generator.html" class="thumbnail">
                                    <img src="assets/images/generator/01.jpg" alt="images">
                                </a>
                                <div class="inner-content">
                                    <div class="left-content-area">
                                        <h5 class="title">Create Image</h5>
                                        <p class="disc">
                                            Our text-to-image feature turns your words into beautiful AI visuals.
                                        </p>
                                    </div>
                                    <a href="image-generator.html" class="rts-btn btn-primary">Generate</a>
                                </div>
                            </div>
                            <!-- single image generator area end -->
                        </div>
                        <div class="col-xl-4 col-lg-6 col-md-6 col-sm-12 col-12">
                            <!-- single image generator area start -->
                            <div class="single-image-generator">
                                <a href="chatbot.html" class="thumbnail">
                                    <img src="assets/images/generator/02.jpg" alt="images">
                                </a>
                                <div class="inner-content">
                                    <div class="left-content-area">
                                        <h5 class="title">Create Content</h5>
                                        <p class="disc">
                                            Our text-to-image feature turns your words into beautiful AI visuals.
                                        </p>
                                    </div>
                                    <a href="chatbot.html" class="rts-btn btn-primary">Generate</a>
                                </div>
                            </div>
                            <!-- single image generator area end -->
                        </div>
                        <div class="col-xl-4 col-lg-6 col-md-6 col-sm-12 col-12">
                            <!-- single image generator area start -->
                            <div class="single-image-generator">
                                <a href="voicegenerator.html" class="thumbnail">
                                    <img src="assets/images/generator/03.jpg" alt="images">
                                </a>
                                <div class="inner-content">
                                    <div class="left-content-area">
                                        <h5 class="title">Voice Generator</h5>
                                        <p class="disc">
                                            Our text-to-image feature turns your words into beautiful AI visuals.
                                        </p>
                                    </div>
                                    <a href="voicegenerator.html" class="rts-btn btn-primary">Generate</a>
                                </div>
                            </div>
                            <!-- single image generator area end -->
                        </div>
                    </div>
                    <!-- single tab content area end -->
                </div>
            </div>
            <?php include 'footer.php'; ?>
        </div>
    </div>


    <!-- jquery Js -->
    <script src="assets/js/plugins/jquery.min.js" defer></script>
    <script src="assets/js/plugins/swiper.js" defer></script>
    <script src="assets/js/plugins/bootstrap.min.js" defer></script>
    <!-- custom js -->
    <script src="assets/js/main.js" defer></script>

    <script>
        // Check if user has already set a theme preference
        var storedTheme = localStorage.getItem('intellactai');

        // If no preference is found, default to dark mode
        if (!storedTheme) {
            storedTheme = "dark";
            localStorage.setItem('intellactai', storedTheme);
        }

        // Set the theme based on the stored value
        document.documentElement.setAttribute('data-theme', storedTheme);
    </script>
</body>

</html>