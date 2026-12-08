<?php require_once __DIR__ . '/config.php'; ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Forgot Udyam Number? Recover Your URN Online</title>
    <meta name="description" content="Lost your Udyam Registration Number? Retrieve it using your Mobile Number or Email ID.  Udyam Consultant helps find your MSME Number Online Easily.">
    <meta name="keywords" content="Forgot Udyam registration number, recover Udyam number, Lost Udyam registration number, Udyam number by mobile number, lost MSME certificate, recover Udyam certificate online">
    <link rel="canonical" href="<?php echo $baseUrl; ?>forgot-udyam-number.php" />
    <link rel="icon" href="/assets/img/favicon-udyam-registration.png" type="image/gif" sizes="16x16">
    <link rel="stylesheet" href="/assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="/assets/css/main.css">
    <script src="/assets/js/jquery.min.js"></script>
    <script src="/assets/js/bootstrap.min.js"></script>
    <meta name="author" content="UdyamGov">
    <meta name="robots" content="index, follow">
    <meta name="theme-color" content="#385067">
    <meta property="og:title" content="Forgot Udyam Number? Recover Your URN Online">
    <meta property="og:description" content="Learn how to cancel your Udyam Registration, including the cancellation process, required details and important points to consider before submitting a request.">
    <meta property="og:image" content="<?php echo $baseUrl; ?>assets/img/favicon-udyam-registration.png" />
    <meta property="og:url" content="<?php echo $baseUrl; ?>forgot-udyam-number.php">
    <meta property="og:type" content="website">
   
</head>

<body>
    <?php include_once('components/header.php') ?>

    <!-- forgot-udyam-number -->
    <section id="-registration">
        <div class="container custom-form-container pt-4">
            <h1 class="text-center">Retrieve your Forgot Udyam / MSME Registration Number Online</h1>
            <p class="text-center font-weight-bold">Forgot your Udyam / MSME Registration Number? Retrieve your URM / UAM Online in minutes through our Simple and Quick Process. Use your Registered Mobile Number and Email ID.</p>
            <div class="row mb-5">
                <div class="col-lg-7 col-md-12">
                    <div class="card rounded-0">
                        <div class="card-header rounded-0 text-center p-2 text-white brown">
                            <h2 style="font-size:19px; font-weight: bold;">Forgot MSME / Udyam / Udyog Aadhaar Certificate Form</h2>
                        </div>
                        <div class="card-body rounded-0 p-1">
                            <form id="main-form" action="submit.php" method="post" enctype="multipart/form-data">
                                <div class="form-group txt">
                                    <label>APPLICANT NAME / आवेदक का नाम<span class="required">(*)</span></label>
                                    <input type="text" class="form-control" name="applicant_name" value="" required="">
                                </div>
                                <div class="form-group txt">
                                    <label>MOBILE NUMBER / मोबाइल संख्या<span class="required">(*)<br> (ENTER MOBILE NUMBER AS MENTIONED ON YOUR UDYAM CERTIFICATE) <br> (अपने उद्यम प्रमाणपत्र पर उल्लिखित मोबाइल नंबर दर्ज करें )</span></label>
                                    <input type="tel" maxlength="10" minlength="10" class="form-control" name="mobile_number" required="">
                                </div>
                                <div class="form-group txt">
                                    <label>EMAIL ID / ईमेल आईडी<span class="required">(*)<br> (ENTER EMAIL ID AS MENTIONED ON YOUR UDYAM CERTIFICATE) <br> (अपने उद्यम प्रमाण पत्र पर उल्लिखित ईमेल आईडी दर्ज करें)</span></label>
                                    <input type="text" class="form-control" name="email_id" required="">
                                </div>
                                <div class="form-group txt small clearfix">
                                    <label class="checkbox-inline">Verification Code <span class="required" onclick="openSOLNumber()" style="cursor: pointer">*</span></label>
                                    <img src="/captcha.php" alt="Verfication Code">
                                </div>

                                <div class="form-group txt">
                                    <input type="text" name="vercode" class="form-control" placeholder="Verfication Code" required="required">
                                </div>
                                <div class="form-group form-check">
                                    <input type="checkbox" class="form-check-input" name="terms_of_service" required="">
                                    <label class="form-check-label">I AGREE TO THE <a href="./terms-and-condition.php" target="_blank">TERMS AND CONDITION</a> <span class="required txt">[UPDATED]</span></label>
                                </div>
                                <div class="form-group form-check">
                                    <input type="checkbox" class="form-check-input" name="tos" required="">
                                    <label class="form-check-label">I, the applicant (Owner of Udyog Aadhar/Udyam Registration Number used in application) agree to share Details / Passcodes etc as &amp; when required for the purpose of Cancellation of Udyog Aadhar/Udyam Registration.<span class="required txt">[UPDATED]</span></label>
                                </div>
                                <input type="hidden" name="form_type" value="MSME Forgot Udyam Registration">
                                <input type="hidden" class="form-control" name="form_name" value="Forgot Udyam Registration">
                                <input type="hidden" class="form-control" name="form_id" value="forgot_udyam_registration">
                                <button type="submit" id="ApplicationFormsubmitButton" class="btn btn-primary fcs-submit-button">Submit Application</button>
                            </form>
                        </div>
                    </div>
                </div>

                <div class="col-lg-5 col-md-12 mt-4 mt-lg-0">
                    <div class="card card_instruction">
                        <div class="card-header text-center">
                            <h3>READ THE INSTRUCTIONS TO FILL CANCEL UDYAM FORM</h3>
                        </div>
                        <div class="card-body rounded-0 p-0">
                            <div class="form-instructions">
                                <div class="form-group" style="margin-top: 25px;">
                                    <label class="fcs-text-dark"><strong>Applicant Name :</strong> Applicant are required to enter his / her name as mentioned on Aadhaar card, issued by UIDAI. आधार कार्ड में उल्लिखित आवेदक का नाम दर्ज करे।</label>
                                </div>
                                <div class="form-group" style="margin-top: 35px;">
                                    <label class="fcs-text-dark"><strong>Mobile Number :</strong> Applicant are required to enter his / her Indian mobile number. Do not add +91. आवेदक का 10 अंकों का मोबाइल नंबर दर्ज करें। +91 न जोड़ें।</label>
                                </div>
                                <div class="form-group" style="margin-top: 30px;">
                                    <label class="fcs-text-dark"><strong>Email Id :</strong> Applicant are required to enter his / her email id, as certificate and acknowledgement will be send to registered id. आवेदक की ईमेल आईडी दर्ज करें। प्रमाण पत्र इस ईमेल पर भेजा जाएगा।</label>
                                </div>
                                <div class="form-group" style="margin-top: 30px;">
                                    <label class="fcs-text-dark"><strong>SUBMIT APPLICATION :</strong> Applicant have to click on submit application button after all details and document have uploaded. अपना आवेदन जमा करने के लिए सबमिट एप्लिकेशन बटन पर क्लिक करें।</label>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card card_instruction mt-4">
                        <div class="card-header text-center">
                            <h3>OTP REQUIREMENT FOR PROCESSING CANCEL UDYAM REGISTRATION</h3>
                        </div>
                        <div class="card-body rounded-0 p-0">
                            <div class="form-instructions blink">
                                <div class="form-group m-0">
                                    <p class="f12 form-help h5" style="color: red;">1. While Mobile Number or E-mail ID Validation.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        </div>
        <br><br>
    </section>
    
    <?php include_once('components/process-nav.php'); ?>
    <?php include_once('components/disclaimer.php'); ?>
    <button onclick="topFunction()" id="myBtnTop" title="Go to top" style="display: none;">
        <div><svg xmlns="http://www.w3.org/2000/svg" x="0px" y="0px" width="30" height="30" viewBox="0 0 172 172" style=" fill:#000000;">
                <g fill="none" fill-rule="nonzero" stroke="none" stroke-width="1" stroke-linecap="butt" stroke-linejoin="miter" stroke-miterlimit="10" stroke-dasharray="" stroke-dashoffset="0" font-family="none" font-weight="none" font-size="none" text-anchor="none" style="mix-blend-mode: normal">
                    <path d="M0,172v-172h172v172z" fill="none"></path>
                    <g fill="#ffffff">
                        <path d="M86,7.16667l-28.66667,28.66667h21.5v129h14.33333v-129h21.5z"></path>
                    </g>
                </g>
            </svg>
        </div>Top
    </button>
    <br>
    <script src="/assets/js/main.js"></script>
    <?php include_once('components/footer.php') ?>
</body>

</html>