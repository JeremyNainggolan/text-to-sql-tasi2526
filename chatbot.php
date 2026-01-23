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

<body class="chatbot">

    <?php include 'header.php'; ?>
    <!-- header area -->

    <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <!-- rts pricing plane area start -->
                    <div class="pricing-plane-area pb--50">
                        <div class="container">
                            <div class="row">
                                <div class="col-lgl-12">
                                    <div class="title-conter-area">
                                        <h2 class="title">
                                            Manage Subscription
                                        </h2>
                                        <span class="pre-title-bg">Want to get more out of Imagine AI? Subscribe to one of our professional plans.</span>
                                    </div>
                                </div>
                            </div>

                            <!-- tabs area start -->
                            <div class="tab-area-pricing-two mt--30">
                                <ul class="nav nav-tabs pricing-button-one two" id="myTab" role="tablist">
                                    <li class="nav-item" role="presentation">
                                        <button class=" active" id="home-tab" data-bs-toggle="tab" data-bs-target="#home" type="button" role="tab" aria-controls="home" aria-selected="true">Monthly Pricing</button>
                                    </li>
                                    <li class="nav-item" role="presentation">
                                        <button class="" id="profile-tab" data-bs-toggle="tab" data-bs-target="#profile" type="button" role="tab" aria-controls="profile" aria-selected="false">Annual Pricing</button>
                                    </li>
                                    <li class="save-badge">
                                        <span>SAVE 25%</span>
                                    </li>
                                </ul>
                                <div class="tab-content mt--20" id="myTabContent">
                                    <div class="tab-pane fade show active" id="home" role="tabpanel" aria-labelledby="home-tab">
                                        <div class="row g-5 mt--10">
                                            <div class="col-lg-4 col-md-6 col-sm-12 col-12">
                                                <!-- single pricing-area -->
                                                <div class="single-pricing-single-two">
                                                    <div class="head">
                                                        <span class="top">Basic</span>
                                                        <div class="date-use">
                                                            <h4 class="title">$Free</h4>
                                                            <span>/month</span>
                                                        </div>
                                                    </div>
                                                    <div class="body">
                                                        <p class="para">A premium pricing plan is a pricing <br> structure that is designed.</p>

                                                        <div class="check-wrapper">
                                                            <!-- single check -->
                                                            <div class="check-area">
                                                                <i class="fa-solid fa-check"></i>
                                                                <p>10,000 Monthly Word Limit</p>
                                                            </div>
                                                            <!-- single check end-->
                                                            <!-- single check -->
                                                            <div class="check-area">
                                                                <i class="fa-solid fa-check"></i>
                                                                <p>10+ Templates</p>
                                                            </div>
                                                            <!-- single check end-->
                                                            <!-- single check -->
                                                            <div class="check-area">
                                                                <i class="fa-solid fa-check"></i>
                                                                <p>All types of content</p>
                                                            </div>
                                                            <!-- single check end-->
                                                            <!-- single check -->
                                                            <div class="check-area">
                                                                <i class="fa-solid fa-check"></i>
                                                                <p>10+ Languages</p>
                                                            </div>
                                                            <!-- single check end-->
                                                        </div>
                                                        <a href="#" class="pricing-btn">Get Started</a>
                                                    </div>
                                                </div>
                                                <!-- single pricing-area end -->
                                            </div>
                                            <div class="col-lg-4 col-md-6 col-sm-12 col-12">
                                                <!-- single pricing-area -->
                                                <div class="single-pricing-single-two active">
                                                    <div class="head">
                                                        <span class="top">Diamond</span>
                                                        <div class="date-use">
                                                            <h4 class="title">$399</h4>
                                                            <span>/Month</span>
                                                        </div>
                                                    </div>
                                                    <div class="body">
                                                        <p class="para">A premium pricing plan is a pricing <br> structure that is designed.</p>

                                                        <div class="check-wrapper">
                                                            <!-- single check -->
                                                            <div class="check-area">
                                                                <i class="fa-solid fa-check"></i>
                                                                <p>60,000 Monthly Word Limit</p>
                                                            </div>
                                                            <!-- single check end-->
                                                            <!-- single check -->
                                                            <div class="check-area">
                                                                <i class="fa-solid fa-check"></i>
                                                                <p>60+ Templates</p>
                                                            </div>
                                                            <!-- single check end-->
                                                            <!-- single check -->
                                                            <div class="check-area">
                                                                <i class="fa-solid fa-check"></i>
                                                                <p>All types of content</p>
                                                            </div>
                                                            <!-- single check end-->
                                                            <!-- single check -->
                                                            <div class="check-area">
                                                                <i class="fa-solid fa-check"></i>
                                                                <p>60+ Languages</p>
                                                            </div>
                                                            <!-- single check end-->
                                                        </div>
                                                        <a href="#" class="pricing-btn">Get Started</a>
                                                    </div>
                                                </div>
                                                <!-- single pricing-area end -->
                                            </div>
                                            <div class="col-lg-4 col-md-6 col-sm-12 col-12">
                                                <!-- single pricing-area -->
                                                <div class="single-pricing-single-two">
                                                    <div class="head">
                                                        <span class="top">Premium</span>
                                                        <div class="date-use">
                                                            <h4 class="title">$199</h4>
                                                            <span>/Month</span>
                                                        </div>
                                                    </div>
                                                    <div class="body">
                                                        <p class="para">A premium pricing plan is a pricing <br> structure that is designed.</p>

                                                        <div class="check-wrapper">
                                                            <!-- single check -->
                                                            <div class="check-area">
                                                                <i class="fa-solid fa-check"></i>
                                                                <p>30,000 Monthly Word Limit</p>
                                                            </div>
                                                            <!-- single check end-->
                                                            <!-- single check -->
                                                            <div class="check-area">
                                                                <i class="fa-solid fa-check"></i>
                                                                <p>30+ Templates</p>
                                                            </div>
                                                            <!-- single check end-->
                                                            <!-- single check -->
                                                            <div class="check-area">
                                                                <i class="fa-solid fa-check"></i>
                                                                <p>All types of content</p>
                                                            </div>
                                                            <!-- single check end-->
                                                            <!-- single check -->
                                                            <div class="check-area">
                                                                <i class="fa-solid fa-check"></i>
                                                                <p>40+ Languages</p>
                                                            </div>
                                                            <!-- single check end-->
                                                        </div>
                                                        <a href="#" class="pricing-btn">Get Started</a>
                                                    </div>
                                                </div>
                                                <!-- single pricing-area end -->
                                            </div>
                                        </div>
                                    </div>
                                    <div class="tab-pane fade" id="profile" role="tabpanel" aria-labelledby="profile-tab">
                                        <div class="row g-5 mt--10">
                                            <div class="col-lg-4 col-md-6 col-sm-12 col-12">
                                                <!-- single pricing-area -->
                                                <div class="single-pricing-single-two">
                                                    <div class="head">
                                                        <span class="top">Basic</span>
                                                        <div class="date-use">
                                                            <h4 class="title">$Free</h4>
                                                            <span>/Year</span>
                                                        </div>
                                                    </div>
                                                    <div class="body">
                                                        <p class="para">A premium pricing plan is a pricing <br> structure that is designed.</p>

                                                        <div class="check-wrapper">
                                                            <!-- single check -->
                                                            <div class="check-area">
                                                                <i class="fa-solid fa-check"></i>
                                                                <p>10,000 Yearly Word Limit</p>
                                                            </div>
                                                            <!-- single check end-->
                                                            <!-- single check -->
                                                            <div class="check-area">
                                                                <i class="fa-solid fa-check"></i>
                                                                <p>10+ Templates</p>
                                                            </div>
                                                            <!-- single check end-->
                                                            <!-- single check -->
                                                            <div class="check-area">
                                                                <i class="fa-solid fa-check"></i>
                                                                <p>All types of content</p>
                                                            </div>
                                                            <!-- single check end-->
                                                            <!-- single check -->
                                                            <div class="check-area">
                                                                <i class="fa-solid fa-check"></i>
                                                                <p>10+ Languages</p>
                                                            </div>
                                                            <!-- single check end-->
                                                        </div>
                                                        <a href="#" class="pricing-btn">Get Started</a>
                                                    </div>
                                                </div>
                                                <!-- single pricing-area end -->
                                            </div>
                                            <div class="col-lg-4 col-md-6 col-sm-12 col-12">
                                                <!-- single pricing-area -->
                                                <div class="single-pricing-single-two active">
                                                    <div class="head">
                                                        <span class="top">Diamond</span>
                                                        <div class="date-use">
                                                            <h4 class="title">$399</h4>
                                                            <span>/Year</span>
                                                        </div>
                                                    </div>
                                                    <div class="body">
                                                        <p class="para">A premium pricing plan is a pricing <br> structure that is designed.</p>

                                                        <div class="check-wrapper">
                                                            <!-- single check -->
                                                            <div class="check-area">
                                                                <i class="fa-solid fa-check"></i>
                                                                <p>60,000 Yearly Word Limit</p>
                                                            </div>
                                                            <!-- single check end-->
                                                            <!-- single check -->
                                                            <div class="check-area">
                                                                <i class="fa-solid fa-check"></i>
                                                                <p>60+ Templates</p>
                                                            </div>
                                                            <!-- single check end-->
                                                            <!-- single check -->
                                                            <div class="check-area">
                                                                <i class="fa-solid fa-check"></i>
                                                                <p>All types of content</p>
                                                            </div>
                                                            <!-- single check end-->
                                                            <!-- single check -->
                                                            <div class="check-area">
                                                                <i class="fa-solid fa-check"></i>
                                                                <p>60+ Languages</p>
                                                            </div>
                                                            <!-- single check end-->
                                                        </div>
                                                        <a href="#" class="pricing-btn">Get Started</a>
                                                    </div>
                                                </div>
                                                <!-- single pricing-area end -->
                                            </div>
                                            <div class="col-lg-4 col-md-6 col-sm-12 col-12">
                                                <!-- single pricing-area -->
                                                <div class="single-pricing-single-two">
                                                    <div class="head">
                                                        <span class="top">Silver</span>
                                                        <div class="date-use">
                                                            <h4 class="title">$199</h4>
                                                            <span>/Year</span>
                                                        </div>
                                                    </div>
                                                    <div class="body">
                                                        <p class="para">A premium pricing plan is a pricing <br> structure that is designed.</p>

                                                        <div class="check-wrapper">
                                                            <!-- single check -->
                                                            <div class="check-area">
                                                                <i class="fa-solid fa-check"></i>
                                                                <p>30,000 Yearly Word Limit</p>
                                                            </div>
                                                            <!-- single check end-->
                                                            <!-- single check -->
                                                            <div class="check-area">
                                                                <i class="fa-solid fa-check"></i>
                                                                <p>30+ Templates</p>
                                                            </div>
                                                            <!-- single check end-->
                                                            <!-- single check -->
                                                            <div class="check-area">
                                                                <i class="fa-solid fa-check"></i>
                                                                <p>All types of content</p>
                                                            </div>
                                                            <!-- single check end-->
                                                            <!-- single check -->
                                                            <div class="check-area">
                                                                <i class="fa-solid fa-check"></i>
                                                                <p>40+ Languages</p>
                                                            </div>
                                                            <!-- single check end-->
                                                        </div>
                                                        <a href="#" class="pricing-btn">Get Started</a>
                                                    </div>
                                                </div>
                                                <!-- single pricing-area end -->
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- tabs area end -->
                        </div>
                    </div>
                    <!-- rts pricing plane area end -->
                </div>
            </div>
        </div>
    </div>
    <!-- header area End -->

    <div class="dash-board-main-wrapper">
        <?php include 'sidebar.php' ?>
        <div class="main-center-content-m-left center-content search-sticky">
            <div class="question_answer__wrapper__chatbot">
                <div class="single__question__answer">
                    <div class="question_user">
                        <div class="left_user_info">
                            <img src="assets/images/avatar/03.png" alt="avatar">
                            <div class="question__user">what is intellectai?</div>
                        </div>
                        <div class="edit__icon openuptip" tooltip="Edit It">
                            <i class="fa-regular fa-pen-to-square"></i>
                        </div>
                    </div>
                    <div class="answer__area">
                        <div class="thumbnail">
                            <img src="assets/images/avatar/04.png" alt="avatar">
                        </div>
                        <div class="answer_main__wrapper">
                            <h4 class="common__title">intellectai</h4>
                            <p class="disc">
                                The Open Unified Process, is a simplified version of the Rational Unified Process (RUP) used for agile and iterative software development. It was developed within the Eclipse Foundation and is based on the donation of process content by IBM. OpenUP targets small and colocated teams interested in agile and iterative development and is a lean Unified Process that applies iterative and incremental approaches within a structured lifecycle. It embraces a pragmatic approach and is positioned as an easy and flexible version of RUP [1][2][3]
                            </p>
                        </div>
                    </div>
                </div>
            </div>
            <form action="#" class="search-form">
                <input type="text" placeholder="Message openup...">
                <button><i class="fa-regular fa-arrow-up"></i></button>
            </form>
        </div>
        <?php include 'rightbar.php'; ?>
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