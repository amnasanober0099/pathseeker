    </div> <!-- page-content END -->

    <!-- ================= FOOTER ================= -->
    <footer class="footer bg-dark text-light pt-5">
        <div class="container">
            <div class="row">
                <!-- About -->

                <div class="col-md-4 mb-4 animate__animated animate__fadeInUp">
                    <h5 class="footer-title"><i class="fa fa-graduation-cap"></i> PathSeeker</h5>
                    <p>Your trusted career guidance portal 🚀<br>
                        Helping you discover the right path.</p>
                    <!-- Social Icons -->
                    <div class="social-icons mt-3">
                        <a href="#"><i class="fab fa-facebook-f"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-linkedin-in"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-youtube"></i></a>
                    </div>
                </div>

                <!-- Quick Links -->
                <div class="col-md-4 mb-4 animate__animated animate__fadeInUp" data-wow-delay="0.2s">
                    <h5 class="footer-title"><i class="fa fa-link"></i> Quick Links</h5>
                    <ul class="list-unstyled footer-links">
                        <li><a href="index.php"><i class="fa fa-home"></i> Home</a></li>
                        <li><a href="careers.php"><i class="fa fa-briefcase"></i> Careers</a></li>
                        <li><a href="quiz.php"><i class="fa fa-question-circle"></i> Quiz</a></li>
                        <li><a href="resources.php"><i class="fa fa-book"></i> Resources</a></li>
                        <li><a href="success_stories.php"><i class="fa fa-star"></i> Stories</a></li>
                    </ul>
                </div>

                <!-- Contact -->
                <div class="col-md-4 mb-4">
                    <h5 class="text-warning fw-bold">Contact Us</h5>
                    <p><i class="fa fa-envelope"></i> support@pathseeker.com</p>
                    <p><i class="fa fa-map-marker"></i> Karachi, Pakistan</p>
                </div>
            </div>
            <hr class="bg-light">
            <div class="text-center pb-3">
                <p class="mb-0">© <?php echo date("Y"); ?> PathSeeker. All rights reserved.</p>
            </div>
        </div>
    </footer>
    <!-- =============== FOOTER END =============== -->

    </div> <!-- page-wraper END -->

    <!-- JS -->
    <script src="../assets/js/jquery.min.js"></script>
    <script src="../assets/js/bootstrap.min.js"></script>
    <script src="../assets/js/functions.js"></script>
    </body>

    </html>
    <style>
        .footer {
            background: linear-gradient(135deg, #1a1a1a, #2c2c2c);
            font-size: 0.95rem;
            position: relative;
            z-index: 10;
        }

        .footer-title {
            color: #ffc107;
            font-weight: bold;
            margin-bottom: 15px;
            position: relative;
        }

        .footer-title i {
            margin-right: 8px;
            color: #ffc107;
        }

        .footer-title::after {
            content: "";
            width: 50px;
            height: 3px;
            background: #ffc107;
            display: block;
            margin-top: 6px;
            border-radius: 2px;
        }

        .footer-links li {
            margin: 10px 0;
        }

        .footer-links a {
            color: #bbb;
            text-decoration: none;
            transition: all 0.3s ease;
            position: relative;
        }

        .footer-links a i {
            margin-right: 6px;
            color: #ffc107;
        }

        .footer-links a:hover {
            color: #ffc107;
            padding-left: 6px;
        }

        .footer-links a::before {
            content: "";
            position: absolute;
            width: 0%;
            height: 2px;
            bottom: -3px;
            left: 0;
            background: #ffc107;
            transition: width 0.3s;
        }

        .footer-links a:hover::before {
            width: 100%;
        }

        /* Contact Info */
        .contact-info li {
            margin: 12px 0;
            color: #ccc;
            font-size: 0.95rem;
            display: flex;
            align-items: center;
            transition: all 0.3s ease;
        }

        .contact-info li i {
            color: #ffc107;
            margin-right: 10px;
            font-size: 1.1rem;
            min-width: 22px;
        }

        .contact-info li a {
            color: #bbb;
            text-decoration: none;
            transition: 0.3s;
        }

        .contact-info li a:hover {
            color: #ffc107;
            text-decoration: underline;
        }

        .contact-info li:hover {
            transform: translateX(5px);
            color: #fff;
        }

        /* Social Icons */
        .social-icons a {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.1);
            margin-right: 10px;
            color: #fff;
            font-size: 1.2rem;
            transition: all 0.3s ease;
        }

        .social-icons a:hover {
            background: #ffc107;
            color: #222;
            transform: translateY(-3px) scale(1.1);
            box-shadow: 0 0 12px rgba(255, 193, 7, 0.7);
        }

        /* Divider */
        .footer-divider {
            border: 0;
            height: 2px;
            background: linear-gradient(to right, transparent, #ffc107, transparent);
            margin: 25px 0;
        }
    </style>