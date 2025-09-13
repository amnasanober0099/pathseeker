<?php
// Start session
if (session_status() === PHP_SESSION_NONE) {
  session_start();
}
$page_title = "PathSeeker - Home";

require_once './config/db.php';
require_once './includes/header.php';

// ---------------- DATA FETCH ----------------
$res_careers = $conn->query("SELECT * FROM tbl_careers ORDER BY ca_title ASC LIMIT 4");


// Fetch resolved feedback
$q_feedback = "SELECT * FROM tbl_feedback WHERE fe_status = 'resolved' ORDER BY fe_id DESC LIMIT 6";
$res_feedback = mysqli_query($conn, $q_feedback);

// Fetch approved success stories
$q_stories = "SELECT * FROM tbl_success_stories WHERE ss_status = 'approved' ORDER BY ss_id DESC LIMIT 6";
$res_stories = mysqli_query($conn, $q_stories);


// --- FETCH 3 TRENDING CAREERS (MOST VIEWED) ---

$trending_careers_sql = "SELECT 
                            c.ca_id, 
                            c.ca_title, 
                            c.ca_image_path,
                            COUNT(uh.uh_item_id) AS view_count
                        FROM 
                            tbl_user_history uh
                        JOIN 
                            tbl_careers c ON uh.uh_item_id = c.ca_id
                      
                        GROUP BY 
                            c.ca_id, c.ca_title, c.ca_image_path
                        ORDER BY 
                            view_count DESC
                        LIMIT 3";
$trending_careers = $conn->query($trending_careers_sql)->fetch_all(MYSQLI_ASSOC);


// --- HANDLE FEEDBACK FORM SUBMISSION ---
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['feedback_submit'])) {
  $us_id = $_SESSION['user_id'] ?? null;
  $type = $_POST['fe_type'];
  $message = trim($_POST['fe_message']);
  $success_msg = "";
  $error_msg = "";

  if (empty($message) || empty($type)) {
    $error_msg = "⚠️ Please fill out all fields.";
  } else {
    $stmt = $conn->prepare("INSERT INTO tbl_feedback (fe_us_id, fe_type, fe_message) VALUES (?, ?, ?)");
    $stmt->bind_param("iss", $us_id, $type, $message);
    if ($stmt->execute()) {
      $success_msg = "✅ Thank you! Your feedback has been submitted.";
    } else {
      $error_msg = "⚠️ Error: Could not submit feedback.";
    }
    $stmt->close();
  }
}

// --- FETCH STATS FOR THE BANNER ---
$total_users = $conn->query("SELECT COUNT(*) as count FROM tbl_users")->fetch_assoc()['count'];
$total_careers = $conn->query("SELECT COUNT(*) as count FROM tbl_careers")->fetch_assoc()['count'];
$total_multimedia = $conn->query("SELECT COUNT(*) as count FROM tbl_multimedia")->fetch_assoc()['count'];
ob_end_flush();
?>


<style>
  .hero-banner {
    height: 100vh;
    overflow: hidden;
  }
</style>

<body id="bg">
  <div class="page-wraper">
    <div id="loading-icon-bx"></div>
    <!-- include header here -->
    <!-- Content -->
    <div class="page-content bg-white">
      <!-- Main Slider -->
      <div class="rev-slider">
        <div id="rev_slider_486_1_wrapper" class="rev_slider_wrapper fullwidthbanner-container" data-alias="news-gallery36" data-source="gallery" style="margin:0px auto;background-color:#ffffff;padding:0px;margin-top:0px;margin-bottom:0px;">
          <!-- START REVOLUTION SLIDER 5.3.0.2 fullwidth mode -->
          <div id="rev_slider_486_1" class="rev_slider fullwidthabanner" style="display:none;" data-version="5.3.0.2">
            <ul> <!-- SLIDE  -->
              <li data-index="rs-100" data-transition="parallaxvertical" data-slotamount="default" data-hideafterloop="0" data-hideslideonmobile="off" data-easein="default" data-easeout="default" data-masterspeed="default" data-thumb="error-404.html" data-rotate="0" data-fstransition="fade" data-fsmasterspeed="1500" data-fsslotamount="7" data-saveperformance="off" data-title="A STUDY ON HAPPINESS" data-param1="" data-param2="" data-param3="" data-param4="" data-param5="" data-param6="" data-param7="" data-param8="" data-param9="" data-param10="" data-description="Science says that Women are generally happier">
                <!-- MAIN IMAGE -->
                <!-- <img src="./assets/images/slider/slide1.jpg" alt="" data-bgposition="center center"
									data-bgfit="cover" data-bgrepeat="no-repeat" data-bgparallax="10"
									class="rev-slidebg" data-no-retina /> -->
                <video autoplay muted loop playsinline class="position-absolute w-100 h-100" style="object-fit:cover; top:0; left:0; z-index:0;">
                  <source src="./assets/images/bg.mp4" type="video/mp4">
                  Your browser does not support the video tag.
                </video>
                <!-- LAYER NR. 1 -->
                <div class="tp-caption tp-shape tp-shapewrapper " id="slide-100-layer-1" data-x="['center','center','center','center']" data-hoffset="['0','0','0','0']" data-y="['middle','middle','middle','middle']" data-voffset="['0','0','0','0']" data-width="full" data-height="full" data-whitespace="nowrap" data-type="shape" data-basealign="slide" data-responsive_offset="off" data-responsive="off" data-frames='[{"from":"opacity:0;","speed":1,"to":"o:1;","delay":0,"ease":"Power4.easeOut"},{"delay":"wait","speed":1,"to":"opacity:0;","ease":"Power4.easeOut"}]' data-textAlign="['left','left','left','left']" data-paddingtop="[0,0,0,0]" data-paddingright="[0,0,0,0]" data-paddingbottom="[0,0,0,0]" data-paddingleft="[0,0,0,0]" style="z-index: 5;background-color:rgba(2, 0, 11, 0.80);border-color:rgba(0, 0, 0, 0);border-width:0px;">
                </div>
                <!-- LAYER NR. 2 -->
                <div class="tp-caption Newspaper-Title   tp-resizeme" id="slide-100-layer-2" data-x="['center','center','center','center']" data-hoffset="['0','0','0','0']" data-y="['top','top','top','top']" data-voffset="['250','250','250','240']" data-fontsize="['50','50','50','30']" data-lineheight="['55','55','55','35']" data-width="full" data-height="none" data-whitespace="normal" data-type="text" data-responsive_offset="on" data-frames='[{"from":"y:[-100%];z:0;rX:0deg;rY:0;rZ:0;sX:1;sY:1;skX:0;skY:0;","mask":"x:0px;y:0px;s:inherit;e:inherit;","speed":1500,"to":"o:1;","delay":1000,"ease":"Power3.easeInOut"},{"delay":"wait","speed":1000,"to":"auto:auto;","mask":"x:0;y:0;s:inherit;e:inherit;","ease":"Power3.easeInOut"}]' data-textAlign="['center','center','center','center']" data-paddingtop="[0,0,0,0]" data-paddingright="[0,0,0,0]" data-paddingbottom="[10,10,10,10]" data-paddingleft="[0,0,0,0]" style="z-index: 6; font-family:rubik; font-weight:700; text-align:center; white-space: normal;">
              <span class="text-warning">  Welcome to  PathSeeker
                </div>

                <!-- LAYER NR. 3 -->
                <div class="tp-caption Newspaper-Subtitle   tp-resizeme" id="slide-100-layer-3" data-x="['center','center','center','center']" data-hoffset="['0','0','0','0']" data-y="['top','top','top','top']" data-voffset="['210','210','210','210']" data-width="none" data-height="none" data-whitespace="nowrap" data-type="text" data-responsive_offset="on" data-frames='[{"from":"y:[-100%];z:0;rX:0deg;rY:0;rZ:0;sX:1;sY:1;skX:0;skY:0;","mask":"x:0px;y:0px;s:inherit;e:inherit;","speed":1500,"to":"o:1;","delay":1000,"ease":"Power3.easeInOut"},{"delay":"wait","speed":1000,"to":"auto:auto;","mask":"x:0;y:0;s:inherit;e:inherit;","ease":"Power3.easeInOut"}]' data-textAlign="['left','left','left','left']" data-paddingtop="[0,0,0,0]" data-paddingright="[0,0,0,0]" data-paddingbottom="[0,0,0,0]" data-paddingleft="[0,0,0,0]" style="z-index: 7; white-space: nowrap; color:#fff; font-family:rubik; font-size:18px; font-weight:400;">
                Your trusted Career Guidance Portal 🚀
                </div>

                <!-- LAYER NR. 3 -->
                <div class="tp-caption Newspaper-Subtitle   tp-resizeme" id="slide-100-layer-4" data-x="['center','center','center','center']" data-hoffset="['0','0','0','0']" data-y="['top','top','top','top']" data-voffset="['320','320','320','290']" data-width="['800','800','700','420']" data-height="['100','100','100','120']" data-whitespace="unset" data-type="text" data-responsive_offset="on" data-frames='[{"from":"y:[-100%];z:0;rX:0deg;rY:0;rZ:0;sX:1;sY:1;skX:0;skY:0;","mask":"x:0px;y:0px;s:inherit;e:inherit;","speed":1500,"to":"o:1;","delay":1000,"ease":"Power3.easeInOut"},{"delay":"wait","speed":1000,"to":"auto:auto;","mask":"x:0;y:0;s:inherit;e:inherit;","ease":"Power3.easeInOut"}]' data-textAlign="['center','center','center','center']" data-paddingtop="[0,0,0,0]" data-paddingright="[0,0,0,0]" data-paddingbottom="[0,0,0,0]" data-paddingleft="[0,0,0,0]" style="z-index: 7; text-transform:capitalize; white-space: unset; color:#fff; font-family:rubik; font-size:18px; line-height:28px; font-weight:400;">
                  Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem
                  Ipsum has been the industry's standard dummy text ever since the
                </div>
                <!-- LAYER NR. 4 -->
                <div class="tp-caption Newspaper-Button rev-btn " id="slide-100-layer-5" data-x="['center','center','center','center']" data-hoffset="['90','80','75','90']" data-y="['top','top','top','top']" data-voffset="['400','400','400','420']" data-width="none" data-height="none" data-whitespace="nowrap" data-type="button" data-responsive_offset="on" data-responsive="off" data-frames='[{"from":"y:[-100%];z:0;rX:0deg;rY:0;rZ:0;sX:1;sY:1;skX:0;skY:0;","mask":"x:0px;y:0px;","speed":1500,"to":"o:1;","delay":1000,"ease":"Power3.easeInOut"},{"delay":"wait","speed":1000,"to":"auto:auto;","mask":"x:0;y:0;","ease":"Power3.easeInOut"},{"frame":"hover","speed":"300","ease":"Power1.easeInOut","to":"o:1;rX:0;rY:0;rZ:0;z:0;","style":"c:rgba(0, 0, 0, 1.00);bg:rgba(255, 255, 255, 1.00);bc:rgba(255, 255, 255, 1.00);bw:1px 1px 1px 1px;"}]' data-textAlign="['center','center','center','center']" data-paddingtop="[12,12,12,12]" data-paddingright="[30,35,35,15]" data-paddingbottom="[12,12,12,12]" data-paddingleft="[30,35,35,15]" style="z-index: 8; white-space: nowrap; outline:none;box-shadow:none;box-sizing:border-box;-moz-box-sizing:border-box;-webkit-box-sizing:border-box;cursor:pointer; background-color:var(--primary) !important; border:0; border-radius:30px; margin-right:5px;">
                <a href="careers.php">Explore Careers</a>   </div>
                <div class="tp-caption Newspaper-Button rev-btn" id="slide-100-layer-6" data-x="['center','center','center','center']" data-hoffset="['-90','-80','-75','-90']" data-y="['top','top','top','top']" data-voffset="['400','400','400','420']" data-width="none" data-height="none" data-whitespace="nowrap" data-type="button" data-responsive_offset="on" data-responsive="off" data-frames='[{"from":"y:[-100%];z:0;rX:0deg;rY:0;rZ:0;sX:1;sY:1;skX:0;skY:0;","mask":"x:0px;y:0px;","speed":1500,"to":"o:1;","delay":1000,"ease":"Power3.easeInOut"},{"delay":"wait","speed":1000,"to":"auto:auto;","mask":"x:0;y:0;","ease":"Power3.easeInOut"},{"frame":"hover","speed":"300","ease":"Power1.easeInOut","to":"o:1;rX:0;rY:0;rZ:0;z:0;","style":"c:rgba(0, 0, 0, 1.00);bg:rgba(255, 255, 255, 1.00);bc:rgba(255, 255, 255, 1.00);bw:1px 1px 1px 1px;"}]' data-textAlign="['center','center','center','center']" data-paddingtop="[12,12,12,12]" data-paddingright="[30,35,35,15]" data-paddingbottom="[12,12,12,12]" data-paddingleft="[30,35,35,15]" style="z-index: 8; white-space: nowrap; outline:none;box-shadow:none;box-sizing:border-box;-moz-box-sizing:border-box;-webkit-box-sizing:border-box;cursor:pointer; border-radius:30px;">
                 <a href="quiz.php">Take Quiz</a> </div>
              </li>

              <!-- SLIDE  -->
            </ul>
          </div><!-- END REVOLUTION SLIDER -->
        </div>
      </div>
      <!-- Main Slider -->
      <div class="content-block">

        <!-- Our Services -->
        <div class="section-area content-inner service-info-bx">
          <div class="container">
            <div class="row">
              <div class="col-lg-12 col-md-12 col-sm-12 heading-bx text-center">
                <h2 class="title-head">Trending <span>Careers</span></h2>
                <p>Explore the most popular career paths on our platform.</p>
              </div>
            </div>
            <div class="row">
              <?php if (!empty($trending_careers)) : ?>
                <?php foreach ($trending_careers as $career) : ?>
                  <div class="col-lg-4 col-md-4 col-sm-6">
                    <div class="service-bx">
                      <div class="action-box">
                        <img src="./<?php echo !empty($career['ca_image_path']) ? htmlspecialchars($career['ca_image_path']) : 'assets/images/our-services/pic1.jpg'; ?>" alt="Career Image">
                      </div>
                      <div class="info-bx text-center">
                        <div class="feature-box-sm radius bg-white">
                          <i class="fa fa-briefcase text-primary"></i>
                        </div>
                        <h4><a href="career_details.php?id=<?php echo $career['ca_id']; ?>"><?php echo htmlspecialchars($career['ca_title']); ?></a></h4>
                        <a href="career_details.php?id=<?php echo $career['ca_id']; ?>" class="btn radius-xl">View More</a>
                      </div>
                    </div>
                  </div>
                <?php endforeach; ?>
              <?php else : ?>
                <div class="col-lg-12 text-center">
                  <p>No trending careers to display yet. Explore some careers to get started!</p>
                </div>
              <?php endif; ?>
            </div>
          </div>
        </div>
        <!-- Our Services END -->

        <!-- Popular Careers -->
        <div class="section-area section-sp2 popular-courses-bx">
          <div class="container">
            <div class="row">
              <div class="col-md-12 heading-bx left">
                <h2 class="title-head">Popular <span>Careers</span></h2>
                <p>Explore trending career paths, domains, and future opportunities 🚀</p>
              </div>
            </div>
            <div class="row">
              <div class="courses-carousel owl-carousel owl-btn-1 col-12 p-lr0">
                <?php
                // Fetch careers
                $sql = "SELECT * FROM tbl_careers LIMIT 8";
                $res_career = $conn->query($sql);

                while ($career = $res_career->fetch_assoc()) :
                ?>
                  <div class="item">
                    <div class="cours-bx">
                      <div class="action-box">
                        <img src="./<?= htmlspecialchars($career['ca_image_path']); ?>" alt="<?= htmlspecialchars($career['ca_title']); ?>">
                        <a href="career_details.php?id=<?= $career['ca_id']; ?>" class="btn">Read More</a>
                      </div>
                      <div class="info-bx text-center">
                        <h5>
                          <a href="career_details.php?id=<?= $career['ca_id']; ?>">
                            <?= htmlspecialchars($career['ca_title']); ?>
                          </a>
                        </h5>
                        <span><?= htmlspecialchars($career['ca_domain']); ?></span>
                      </div>
                      <div class="cours-more-info">
                        <div class="review">
                          <span><?= htmlspecialchars($career['ca_job_demand']); ?> Demand</span>
                          <ul class="cours-star">
                            <li class="active"><i class="fa fa-star"></i></li>
                            <li class="active"><i class="fa fa-star"></i></li>
                            <li class="active"><i class="fa fa-star"></i></li>
                            <li><i class="fa fa-star"></i></li>
                            <li><i class="fa fa-star"></i></li>
                          </ul>
                        </div>
                        <div class="price">
                          <del>$<?= number_format($career['ca_avg_salary'] * 1.2); ?></del>
                          <h5>$<?= number_format($career['ca_avg_salary']); ?></h5>
                        </div>
                      </div>
                    </div>
                  </div>
                <?php endwhile; ?>
              </div>
            </div>
          </div>
        </div>
        <!-- Popular Careers END -->


        <!-- Feeeback Form -->
        <div class="section-area section-sp1 ovpr-dark bg-fix online-cours" style="background-image:url(assets/images/background/bg1.jpg);">
          <div class="container">
            <div class="row">
              <div class="col-md-12 text-center text-white">
                <h2>Share Your Feedback</h2>
                <h5>Help Us Improve PathSeeker For You</h5>

                <div class="w-100" style="max-width: 800px; margin: 20px auto;">
                  <?php if (!empty($success_msg)) : ?>
                    <div class="alert alert-success"><?= $success_msg; ?></div>
                  <?php elseif (!empty($error_msg)) : ?>
                    <div class="alert alert-danger"><?= $error_msg; ?></div>
                  <?php endif; ?>
                  <form method="POST">
                    <div class="row">
                      <div class="col-md-8">
                        <textarea name="fe_message" class="form-control" rows="1" placeholder="Enter your feedback or question here..." required style="height: 50px; padding-top: 12px;"></textarea>
                      </div>
                      <div class="col-md-2">
                        <select name="fe_type" class="form-control" required style="height: 50px;">
                          <option value="suggestion">Suggestion</option>
                          <option value="bug">Bug Report</option>
                          <option value="query">Query</option>
                        </select>
                      </div>
                      <div class="col-md-2">
                        <button type="submit" name="feedback_submit" class="btn w-100">Submit</button>
                      </div>
                    </div>
                  </form>
                </div>
              </div>
            </div>
            <div class="mw800 m-auto">
              <div class="row">
                <div class="col-md-4 col-sm-6">
                  <div class="cours-search-bx m-b30">
                    <div class="icon-box">
                      <h3><i class="ti-user"></i><span class="counter"><?php echo $total_users; ?></span></h3>
                    </div>
                    <span class="cours-search-text">Registered Users</span>
                  </div>
                </div>
                <div class="col-md-4 col-sm-6">
                  <div class="cours-search-bx m-b30">
                    <div class="icon-box">
                      <h3><i class="ti-briefcase"></i><span class="counter"><?php echo $total_careers; ?></span></h3>
                    </div>
                    <span class="cours-search-text">Unique Careers</span>
                  </div>
                </div>
                <div class="col-md-4 col-sm-12">
                  <div class="cours-search-bx m-b30">
                    <div class="icon-box">
                      <h3><i class="ti-video-camera"></i><span class="counter"><?php echo $total_multimedia; ?></span></h3>
                    </div>
                    <span class="cours-search-text">Learning Videos</span>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        <!-- Form END -->

        <!-- Explore Careers -->
        <section class="section-area section-sp2 bg-light">
          <div class="container">
            <div class="heading-bx text-center mb-5" data-aos="fade-up">
              <h2 class="title-head">Explore <span>Careers</span></h2>
              <p class="text-muted">Find the right path for your future 🌟</p>
            </div>
            <div class="row g-4">
              <?php while ($c = $res_careers->fetch_assoc()) : ?>
                <div class="col-md-6 col-lg-3" data-aos="flip-left">
                  <div class="glass-card shadow-lg hover-scale h-100">
                    <img src="./<?= $c['ca_image_path']; ?>" class="card-img-top rounded-top" style="height:200px;object-fit:cover;">
                    <div class="p-3 text-center">
                      <h5><a href="career_details.php?id=<?= $c['ca_id']; ?>"><?= htmlspecialchars($c['ca_title']); ?></a></h5>
                      <p class="small text-muted"><b>Domain:</b> <?= $c['ca_domain']; ?><br><b>Demand:</b> <?= $c['ca_job_demand']; ?></p>
                      <a href="career_details.php?id=<?= $c['ca_id']; ?>" class="btn btn-dark btn-sm">Learn More</a>
                    </div>
                  </div>
                </div>
              <?php endwhile; ?>
            </div>
            <div class="text-center mt-4"><a href="careers.php" class="btn btn-outline-dark">View All Careers</a></div>
          </div>
        </section>
        <!-- Explore Careers END -->

        <!-- Success Stories -->
        <div class="section-area section-sp2">
          <div class="container">
            <div class="row">
              <div class="col-md-12 text-center heading-bx">
                <h2 class="title-head m-b0">Success <span>Stories</span></h2>
                <p class="m-b0">Inspiring journeys shared by our community.</p>
              </div>
            </div>
            <div class="row">
              <div class="success-stories-carousel owl-carousel owl-btn-center-lr owl-btn-1 col-12 p-lr0 m-b30">
                <?php while ($row = mysqli_fetch_assoc($res_stories)) { ?>
                  <div class="item">
                    <div class="event-bx">
                      <div class="action-box">
                        <img src="./assets/images/success/POP-Success-Stories.png" alt="Success Story">
                      </div>
                      <div class="info-bx d-flex">
                        <div class="event-info">
                          <h4 class="event-title">
                            <a href="success_story_detail.php?id=<?php echo $row['ss_id']; ?>">
                              <?php echo htmlspecialchars($row['ss_title']); ?>
                            </a>
                          </h4>
                          <p><?php echo substr(strip_tags($row['ss_content']), 0, 120) . '...'; ?></p>
                          <a href="success_story_detail.php?id=<?php echo $row['ss_id']; ?>" class="btn btn-sm btn-primary mt-2">Read More</a>
                        </div>
                      </div>
                    </div>
                  </div>
                <?php } ?>
              </div>

            </div>
            <div class="text-center">
              <a href="success_stories.php" class="btn">View All Stories</a>
            </div>
          </div>
        </div>
        <!-- Success Stories END -->

        <!-- Testimonials -->
        <div class="section-area section-sp2 bg-fix ovbl-dark" style="background-image:url(assets/images/background/bg1.jpg);">
          <div class="container">
            <div class="row">
              <div class="col-md-12 text-white heading-bx left">
                <h2 class="title-head text-uppercase">What People <span>Say</span></h2>
                <p>See what our users are saying about PathSeeker.</p>
              </div>
            </div>
            <div class="testimonial-carousel owl-carousel owl-btn-1 col-12 p-lr0">

              <?php while ($feedback = mysqli_fetch_assoc($res_feedback)) { ?>
                <div class="item">
                  <div class="testimonial-bx">
                    <div class="testimonial-thumb">
                      <!-- Default user image (can be replaced with user profile picture if available) -->
                      <img src="./assets/images/testimonials/pic1.jpg"" alt=" User">
                    </div>
                    <div class="testimonial-info">
                      <h5 class="name">
                        User #<?php echo $feedback['fe_us_id']; ?>
                      </h5>
                      <p>- <?php echo ucfirst($feedback['fe_type']); ?></p>
                    </div>
                    <div class="testimonial-content">
                      <p>
                        <?php echo substr(strip_tags($feedback['fe_message']), 0, 150) . '...'; ?>
                      </p>
                      <small class="text-light">
                        Submitted on <?php echo date("M d, Y", strtotime($feedback['fe_submitted_at'])); ?>
                      </small>
                    </div>
                  </div>
                </div>
              <?php } ?>

            </div>
          </div>
        </div>
        <!-- Testimonials END -->

        <!-- Recent News -->
        <!-- <div class="section-area section-sp2">
          <div class="container">
            <div class="row">
              <div class="col-md-12 heading-bx left">
                <h2 class="title-head">Recent <span>News</span></h2>
                <p>It is a long established fact that a reader will be distracted by the readable
                  content of a page</p>
              </div>
            </div>
            <div class="recent-news-carousel owl-carousel owl-btn-1 col-12 p-lr0">
              <div class="item">
                <div class="recent-news">
                  <div class="action-box">
                    <img src="./assets/images/blog/latest-blog/pic1.jpg" alt="">
                  </div>
                  <div class="info-bx">
                    <ul class="media-post">
                      <li><a href="#"><i class="fa fa-calendar"></i>Jan 02 2019</a></li>
                      <li><a href="#"><i class="fa fa-user"></i>By William</a></li>
                    </ul>
                    <h5 class="post-title"><a href="blog-details.html">This Story Behind Education
                        Will Haunt You Forever.</a></h5>
                    <p>Knowing that, you’ve optimised your pages countless amount of times, written
                      tons.</p>
                    <div class="post-extra">
                      <a href="#" class="btn-link">READ MORE</a>
                      <a href="#" class="comments-bx"><i class="fa fa-comments-o"></i>20
                        Comment</a>
                    </div>
                  </div>
                </div>
              </div>
              <div class="item">
                <div class="recent-news">
                  <div class="action-box">
                    <img src="./assets/images/blog/latest-blog/pic2.jpg" alt="">
                  </div>
                  <div class="info-bx">
                    <ul class="media-post">
                      <li><a href="#"><i class="fa fa-calendar"></i>Feb 05 2019</a></li>
                      <li><a href="#"><i class="fa fa-user"></i>By John</a></li>
                    </ul>
                    <h5 class="post-title"><a href="blog-details.html">What Will Education Be Like
                        In The Next 50 Years?</a></h5>
                    <p>As desperate as you are right now, you have done everything you can on your.
                    </p>
                    <div class="post-extra">
                      <a href="#" class="btn-link">READ MORE</a>
                      <a href="#" class="comments-bx"><i class="fa fa-comments-o"></i>14
                        Comment</a>
                    </div>
                  </div>
                </div>
              </div>
              <div class="item">
                <div class="recent-news">
                  <div class="action-box">
                    <img src="./assets/images/blog/latest-blog/pic3.jpg" alt="">
                  </div>
                  <div class="info-bx">
                    <ul class="media-post">
                      <li><a href="#"><i class="fa fa-calendar"></i>April 14 2019</a></li>
                      <li><a href="#"><i class="fa fa-user"></i>By George</a></li>
                    </ul>
                    <h5 class="post-title"><a href="blog-details.html">Master The Skills Of
                        Education And Be.</a></h5>
                    <p>You will see in the guide all my years of valuable experience together with.
                    </p>
                    <div class="post-extra">
                      <a href="#" class="btn-link">READ MORE</a>
                      <a href="#" class="comments-bx"><i class="fa fa-comments-o"></i>23
                        Comment</a>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div> -->
        <!-- Recent News End -->

      </div>
      <!-- contact area END -->
    </div>
    <!-- Content END-->
  
    <button class="back-to-top fa fa-chevron-up"></button>
  </div>
  <?php
$conn->close();
require_once './includes/footer.php';
?>

  <!-- External JavaScripts -->
  <script src="./assets/js/jquery.min.js"></script>
  <script src="./assets/vendors/bootstrap/js/popper.min.js"></script>
  <script src="./assets/vendors/bootstrap/js/bootstrap.min.js"></script>
  <script src="./assets/vendors/bootstrap-select/bootstrap-select.min.js"></script>
  <script src="./assets/vendors/bootstrap-touchspin/jquery.bootstrap-touchspin.js"></script>
  <script src="./assets/vendors/magnific-popup/magnific-popup.js"></script>
  <script src="./assets/vendors/counter/waypoints-min.js"></script>
  <script src="./assets/vendors/counter/counterup.min.js"></script>
  <script src="./assets/vendors/imagesloaded/imagesloaded.js"></script>
  <script src="./assets/vendors/masonry/masonry.js"></script>
  <script src="./assets/vendors/masonry/filter.js"></script>
  <script src="./assets/vendors/owl-carousel/owl.carousel.js"></script>
  <script src="./assets/js/functions.js"></script>
  <script src="./assets/js/contact.js"></script>
  <script src='assets/vendors/switcher/switcher.js'></script>
  <!-- Revolution JavaScripts Files -->
  <script src="./assets/vendors/revolution/js/jquery.themepunch.tools.min.js"></script>
  <script src="./assets/vendors/revolution/js/jquery.themepunch.revolution.min.js"></script>
  <!-- Slider revolution 5.0 Extensions  (Load Extensions only on Local File Systems !  The following part can be removed on Server for On Demand Loading) -->
  <script src="./assets/vendors/revolution/js/extensions/revolution.extension.actions.min.js"></script>
  <script src="./assets/vendors/revolution/js/extensions/revolution.extension.carousel.min.js"></script>
  <script src="./assets/vendors/revolution/js/extensions/revolution.extension.kenburn.min.js"></script>
  <script src="./assets/vendors/revolution/js/extensions/revolution.extension.layeranimation.min.js"></script>
  <script src="./assets/vendors/revolution/js/extensions/revolution.extension.migration.min.js"></script>
  <script src="./assets/vendors/revolution/js/extensions/revolution.extension.navigation.min.js"></script>
  <script src="./assets/vendors/revolution/js/extensions/revolution.extension.parallax.min.js"></script>
  <script src="./assets/vendors/revolution/js/extensions/revolution.extension.slideanims.min.js"></script>
  <script src="./assets/vendors/revolution/js/extensions/revolution.extension.video.min.js"></script>
  <script>
    jQuery(document).ready(function() {
      var ttrevapi;
      var tpj = jQuery;
      if (tpj("#rev_slider_486_1").revolution == undefined) {
        revslider_showDoubleJqueryError("#rev_slider_486_1");
      } else {
        ttrevapi = tpj("#rev_slider_486_1").show().revolution({
          sliderType: "standard",
          jsFileLocation: "./assets/vendors/revolution/js/",
          sliderLayout: "fullwidth",
          dottedOverlay: "none",
          delay: 9000,
          navigation: {
            keyboardNavigation: "on",
            keyboard_direction: "horizontal",
            mouseScrollNavigation: "off",
            mouseScrollReverse: "default",
            onHoverStop: "on",
            touch: {
              touchenabled: "on",
              swipe_threshold: 75,
              swipe_min_touches: 1,
              swipe_direction: "horizontal",
              drag_block_vertical: false
            },
            arrows: {
              style: "uranus",
              enable: true,
              hide_onmobile: false,
              hide_onleave: false,
              tmp: '',
              left: {
                h_align: "left",
                v_align: "center",
                h_offset: 10,
                v_offset: 0
              },
              right: {
                h_align: "right",
                v_align: "center",
                h_offset: 10,
                v_offset: 0
              }
            },

          },
          viewPort: {
            enable: true,
            outof: "pause",
            visible_area: "80%",
            presize: false
          },
          responsiveLevels: [1240, 1024, 778, 480],
          visibilityLevels: [1240, 1024, 778, 480],
          gridwidth: [1240, 1024, 778, 480],
          gridheight: [768, 600, 600, 600],
          lazyType: "none",
          parallax: {
            type: "scroll",
            origo: "enterpoint",
            speed: 400,
            levels: [5, 10, 15, 20, 25, 30, 35, 40, 45, 50, 46, 47, 48, 49, 50, 55],
            type: "scroll",
          },
          shadow: 0,
          spinner: "off",
          stopLoop: "off",
          stopAfterLoops: -1,
          stopAtSlide: -1,
          shuffle: "off",
          autoHeight: "off",
          hideThumbsOnMobile: "off",
          hideSliderAtLimit: 0,
          hideCaptionAtLimit: 0,
          hideAllCaptionAtLilmit: 0,
          debugMode: false,
          fallbacks: {
            simplifyAll: "off",
            nextSlideOnWindowFocus: "off",
            disableFocusListener: false,
          }
        });
      }
    });
  </script>
</body>



<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css" />
<script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>
<script>
  AOS.init({
    duration: 1200,
    once: true
  });
  $(".owl-carousel").owlCarousel({
    loop: true,
    margin: 20,
    nav: true,
    autoplay: true,
    autoplayTimeout: 4000,
    autoplayHoverPause: true,
    responsive: {
      0: {
        items: 1
      },
      768: {
        items: 2
      },
      1200: {
        items: 3
      }
    }
  });
</script>

<style>
  .text-glow {
    text-shadow: 0 0 15px rgba(255, 193, 7, .9), 0 0 30px rgba(255, 193, 7, .6);
  }

  .hover-scale {
    transition: all .3s ease;
  }

  .hover-scale:hover {
    transform: scale(1.08);
    box-shadow: 0 15px 30px rgba(0, 0, 0, .4);
  }

  .glass-card {
    background: rgba(255, 255, 255, 0.92);
    border-radius: 14px;
    backdrop-filter: blur(8px);
    transition: all 0.3s ease;
  }

  .glass-card:hover {
    transform: translateY(-8px);
  }

  .hero-banner {
    height: 100vh;
  }

  .hero-banner h1 {
    font-size: 3.5rem;
  }

  .section-area {
    padding: 90px 0;
  }

  .btn-lg {
    border-radius: 30px;
    padding: 12px 28px;
  }
  /* Hero Banner Buttons */
.rev-btn a {
  color: #ffc107 !important;   /* Yellow text by default */
  text-decoration: none;
  font-weight: bold;
  transition: all 0.3s ease;
}

/* Hover state */
.rev-btn:hover a {
  color: #fff !important;      /* White text on hover */
}

.rev-btn:hover {
  background: #6a1b9a !important; /* Purple bg on hover */
  border-color: #6a1b9a !important;
}
</style>

