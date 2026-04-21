<?php
// ─────────────────────────────────────────────────────
//  KamgarSetu — Full Language Translation System
//  Supports: English (en), Marathi (mr), Hindi (hi)
// ─────────────────────────────────────────────────────

if (session_status() === PHP_SESSION_NONE) session_start();

if (isset($_GET['lang']) && in_array($_GET['lang'], ['en','mr','hi'])) {
    $_SESSION['lang'] = $_GET['lang'];
}
$LANG = $_SESSION['lang'] ?? 'en';

$T = [
  'site_name'          => ['en'=>'KamgarSetu',                         'mr'=>'कामगारसेतू',                          'hi'=>'कामगारसेतु'],
  'tagline'            => ['en'=>'Connecting Workers with Contractors', 'mr'=>'कामगारांना कंत्राटदारांशी जोडणारा', 'hi'=>'कामगारों को ठेकेदारों से जोड़ता'],
  'login'              => ['en'=>'Login',               'mr'=>'लॉगिन',                'hi'=>'लॉगिन'],
  'logout'             => ['en'=>'Logout',              'mr'=>'बाहेर पडा',            'hi'=>'लॉग आउट'],
  'register'           => ['en'=>'Register',            'mr'=>'नोंदणी करा',           'hi'=>'रजिस्टर करें'],
  'register_here'      => ['en'=>'Register Here',       'mr'=>'इथे नोंदणी करा',      'hi'=>'यहाँ रजिस्टर करें'],
  'no_account'         => ['en'=>"Don't have an account?",'mr'=>'खाते नाही?',        'hi'=>'खाता नहीं है?'],
  'worker_login'       => ['en'=>'Worker Login',        'mr'=>'कामगार लॉगिन',        'hi'=>'कामगार लॉगिन'],
  'contractor_login'   => ['en'=>'Contractor Login',    'mr'=>'कंत्राटदार लॉगिन',    'hi'=>'ठेकेदार लॉगिन'],
  'admin_login'        => ['en'=>'Admin Login',         'mr'=>'अॅडमिन लॉगिन',        'hi'=>'एडमिन लॉगिन'],
  'username'           => ['en'=>'Username',            'mr'=>'युजरनेम',             'hi'=>'यूज़रनेम'],
  'mobile'             => ['en'=>'Mobile Number',       'mr'=>'मोबाइल नंबर',         'hi'=>'मोबाइल नंबर'],
  'email'              => ['en'=>'Email',               'mr'=>'ईमेल',                'hi'=>'ईमेल'],
  'password'           => ['en'=>'Password',            'mr'=>'पासवर्ड',             'hi'=>'पासवर्ड'],
  'dashboard'          => ['en'=>'Dashboard',           'mr'=>'डॅशबोर्ड',            'hi'=>'डैशबोर्ड'],
  'browse_jobs'        => ['en'=>'Browse Jobs',         'mr'=>'नोकऱ्या पहा',         'hi'=>'नौकरियाँ देखें'],
  'applications'       => ['en'=>'Applications',        'mr'=>'अर्ज',                'hi'=>'आवेदन'],
  'notifications'      => ['en'=>'Notifications',       'mr'=>'सूचना',               'hi'=>'सूचनाएं'],
  'messages'           => ['en'=>'Messages',            'mr'=>'संदेश',               'hi'=>'संदेश'],
  'profile'            => ['en'=>'My Profile',          'mr'=>'माझी प्रोफाइल',       'hi'=>'मेरी प्रोफाइल'],
  'my_jobs'            => ['en'=>'My Jobs',             'mr'=>'माझ्या नोकऱ्या',      'hi'=>'मेरी नौकरियाँ'],
  'post_job'           => ['en'=>'Post a Job',          'mr'=>'नोकरी पोस्ट करा',    'hi'=>'नौकरी पोस्ट करें'],
  'reviews'            => ['en'=>'Reviews',             'mr'=>'पुनरावलोकने',         'hi'=>'समीक्षाएं'],
  'submit'             => ['en'=>'Submit',              'mr'=>'सादर करा',            'hi'=>'जमा करें'],
  'save'               => ['en'=>'Save Changes',        'mr'=>'बदल जतन करा',        'hi'=>'परिवर्तन सहेजें'],
  'cancel'             => ['en'=>'Cancel',              'mr'=>'रद्द करा',            'hi'=>'रद्द करें'],
  'search'             => ['en'=>'Search',              'mr'=>'शोधा',                'hi'=>'खोजें'],
  'reset'              => ['en'=>'Reset',               'mr'=>'रीसेट',               'hi'=>'रीसेट'],
  'apply_now'          => ['en'=>'Apply Now →',         'mr'=>'आता अर्ज करा →',      'hi'=>'अभी आवेदन करें →'],
  'send'               => ['en'=>'Send',                'mr'=>'पाठवा',               'hi'=>'भेजें'],
  'accept'             => ['en'=>'Accept',              'mr'=>'स्वीकार करा',         'hi'=>'स्वीकार करें'],
  'reject'             => ['en'=>'Reject',              'mr'=>'नाकारा',              'hi'=>'अस्वीकार करें'],
  'shortlist'          => ['en'=>'Shortlist',           'mr'=>'निवडा',               'hi'=>'शॉर्टलिस्ट करें'],
  'back'               => ['en'=>'Back',                'mr'=>'मागे',                'hi'=>'वापस'],
  'view'               => ['en'=>'View',                'mr'=>'पहा',                 'hi'=>'देखें'],
  'update_profile'     => ['en'=>'Update Profile',      'mr'=>'प्रोफाइल अपडेट करा', 'hi'=>'प्रोफाइल अपडेट करें'],
  'submit_application' => ['en'=>'Submit Application →','mr'=>'अर्ज सादर करा →',   'hi'=>'आवेदन जमा करें →'],
  'submit_rating'      => ['en'=>'Submit Rating',       'mr'=>'रेटिंग द्या',         'hi'=>'रेटिंग दें'],
  'chat_now'           => ['en'=>'Chat Now',            'mr'=>'आत्ता चॅट करा',      'hi'=>'अभी चैट करें'],
  'mark_all_read'      => ['en'=>'Mark All Read',       'mr'=>'सर्व वाचले करा',     'hi'=>'सभी पढ़ा हुआ करें'],
  'clear_filters'      => ['en'=>'Clear Filters',       'mr'=>'फिल्टर साफ करा',     'hi'=>'फ़िल्टर हटाएं'],
  'check_status'       => ['en'=>'Check status →',      'mr'=>'स्थिती तपासा →',     'hi'=>'स्थिति जांचें →'],
  'approve'            => ['en'=>'Approve',             'mr'=>'मंजूर करा',           'hi'=>'स्वीकृत करें'],
  'close_job'          => ['en'=>'Close Job',           'mr'=>'नोकरी बंद करा',      'hi'=>'नौकरी बंद करें'],
  'delete'             => ['en'=>'Delete',              'mr'=>'हटवा',                'hi'=>'हटाएं'],
  'verify'             => ['en'=>'Verify',              'mr'=>'पडताळा',              'hi'=>'सत्यापित करें'],
  'job_title'          => ['en'=>'Job Title',           'mr'=>'नोकरीचे नाव',        'hi'=>'नौकरी का नाम'],
  'description'        => ['en'=>'Job Description',     'mr'=>'नोकरीचे वर्णन',      'hi'=>'नौकरी विवरण'],
  'trade'              => ['en'=>'Trade',               'mr'=>'काम/व्यवसाय',        'hi'=>'काम/व्यवसाय'],
  'city'               => ['en'=>'City',                'mr'=>'शहर',                'hi'=>'शहर'],
  'location'           => ['en'=>'Location',            'mr'=>'स्थान',              'hi'=>'स्थान'],
  'daily_wage'         => ['en'=>'Daily Wage (₹)',      'mr'=>'दैनिक मजुरी (₹)',   'hi'=>'दैनिक मजदूरी (₹)'],
  'per_day'            => ['en'=>'per day',             'mr'=>'प्रतिदिन',           'hi'=>'प्रतिदिन'],
  'duration'           => ['en'=>'Duration',            'mr'=>'कालावधी',            'hi'=>'अवधि'],
  'days'               => ['en'=>'days',                'mr'=>'दिवस',               'hi'=>'दिन'],
  'workers_needed'     => ['en'=>'Workers Needed',      'mr'=>'आवश्यक कामगार',      'hi'=>'आवश्यक कामगार'],
  'start_date'         => ['en'=>'Start Date',          'mr'=>'सुरुवात तारीख',      'hi'=>'शुरू होने की तारीख'],
  'posted_by'          => ['en'=>'Posted by',           'mr'=>'पोस्ट केले',         'hi'=>'पोस्ट किया'],
  'all_cities'         => ['en'=>'All Cities',          'mr'=>'सर्व शहरे',          'hi'=>'सभी शहर'],
  'all_trades'         => ['en'=>'All Trades',          'mr'=>'सर्व व्यवसाय',       'hi'=>'सभी व्यवसाय'],
  'flexible'           => ['en'=>'Flexible',            'mr'=>'लवचिक',              'hi'=>'लचीला'],
  'full_name'          => ['en'=>'Full Name',           'mr'=>'पूर्ण नाव',          'hi'=>'पूरा नाम'],
  'experience'         => ['en'=>'Experience (Years)',  'mr'=>'अनुभव (वर्षे)',      'hi'=>'अनुभव (वर्ष)'],
  'daily_rate'         => ['en'=>'Daily Rate (₹)',      'mr'=>'दैनिक दर (₹)',      'hi'=>'दैनिक दर (₹)'],
  'availability'       => ['en'=>'Availability',        'mr'=>'उपलब्धता',           'hi'=>'उपलब्धता'],
  'available'          => ['en'=>'Available',           'mr'=>'उपलब्ध',             'hi'=>'उपलब्ध'],
  'not_available'      => ['en'=>'Not Available',       'mr'=>'उपलब्ध नाही',        'hi'=>'उपलब्ध नहीं'],
  'bio'                => ['en'=>'About You',           'mr'=>'तुमच्याबद्दल',       'hi'=>'आपके बारे में'],
  'aadhar'             => ['en'=>'Aadhaar Number',      'mr'=>'आधार क्रमांक',       'hi'=>'आधार नंबर'],
  'rating'             => ['en'=>'Rating',              'mr'=>'रेटिंग',             'hi'=>'रेटिंग'],
  'total_jobs'         => ['en'=>'Total Jobs Done',     'mr'=>'एकूण काम',           'hi'=>'कुल काम'],
  'company'            => ['en'=>'Company Name',        'mr'=>'कंपनीचे नाव',        'hi'=>'कंपनी का नाम'],
  'address'            => ['en'=>'Address',             'mr'=>'पत्ता',              'hi'=>'पता'],
  'phone'              => ['en'=>'Phone',               'mr'=>'फोन',                'hi'=>'फोन'],
  'gst'                => ['en'=>'GST Number',          'mr'=>'जीएसटी क्रमांक',     'hi'=>'जीएसटी नंबर'],
  'hello'              => ['en'=>'Hello',               'mr'=>'नमस्कार',            'hi'=>'नमस्ते'],
  'open_jobs'          => ['en'=>'Open Jobs',           'mr'=>'उपलब्ध नोकऱ्या',    'hi'=>'खुली नौकरियाँ'],
  'applied'            => ['en'=>'Applied',             'mr'=>'अर्ज केले',          'hi'=>'आवेदन किए'],
  'accepted'           => ['en'=>'Accepted',            'mr'=>'स्वीकारले',          'hi'=>'स्वीकृत'],
  'pending'            => ['en'=>'Pending',             'mr'=>'प्रलंबित',           'hi'=>'लंबित'],
  'rejected'           => ['en'=>'Rejected',            'mr'=>'नाकारले',            'hi'=>'अस्वीकृत'],
  'shortlisted'        => ['en'=>'Shortlisted',         'mr'=>'निवडले',             'hi'=>'शॉर्टलिस्ट'],
  'open'               => ['en'=>'Open',                'mr'=>'खुले',               'hi'=>'खुला'],
  'closed'             => ['en'=>'Closed',              'mr'=>'बंद',                'hi'=>'बंद'],
  'available_jobs'     => ['en'=>'Available Jobs',      'mr'=>'उपलब्ध नोकऱ्या',    'hi'=>'उपलब्ध नौकरियाँ'],
  'my_applications'    => ['en'=>'My Applications',     'mr'=>'माझे अर्ज',          'hi'=>'मेरे आवेदन'],
  'already_applied'    => ['en'=>'Already Applied',     'mr'=>'अर्ज केला आहे',     'hi'=>'पहले ही आवेदन किया'],
  'apply_for_job'      => ['en'=>'Apply for this Job',  'mr'=>'या नोकरीसाठी अर्ज करा','hi'=>'इस नौकरी के लिए आवेदन'],
  'expected_wage'      => ['en'=>'Your Expected Daily Wage (₹)','mr'=>'तुमची अपेक्षित मजुरी (₹)','hi'=>'आपकी अपेक्षित मजदूरी (₹)'],
  'cover_note'         => ['en'=>'Cover Note (Optional)','mr'=>'अर्जाची माहिती (ऐच्छिक)','hi'=>'आवेदन नोट (वैकल्पिक)'],
  'cover_placeholder'  => ['en'=>'Tell the contractor about your experience...','mr'=>'कंत्राटदाराला तुमच्या अनुभवाबद्दल सांगा...','hi'=>'ठेकेदार को अपने अनुभव के बारे में बताएं...'],
  'application_sent'   => ['en'=>'Your application will be sent to the contractor.','mr'=>'तुमचा अर्ज कंत्राटदाराला पाठवला जाईल.','hi'=>'आपका आवेदन ठेकेदार को भेजा जाएगा।'],
  'status'             => ['en'=>'Status',              'mr'=>'स्थिती',             'hi'=>'स्थिति'],
  'date'               => ['en'=>'Date',                'mr'=>'तारीख',              'hi'=>'तारीख'],
  'action'             => ['en'=>'Action',              'mr'=>'कृती',               'hi'=>'कार्यवाही'],
  'verified'           => ['en'=>'Verified',            'mr'=>'पडताळलेले',          'hi'=>'सत्यापित'],
  'not_verified'       => ['en'=>'Not Verified',        'mr'=>'न पडताळलेले',        'hi'=>'असत्यापित'],
  'active'             => ['en'=>'Active',              'mr'=>'सक्रिय',             'hi'=>'सक्रिय'],
  'approved'           => ['en'=>'Approved',            'mr'=>'मंजूर',              'hi'=>'स्वीकृत'],
  'approval_pending'   => ['en'=>'Approval Pending',    'mr'=>'मंजुरी प्रलंबित',    'hi'=>'अनुमोदन लंबित'],
  'individual'         => ['en'=>'Individual Contractor','mr'=>'वैयक्तिक कंत्राटदार','hi'=>'व्यक्तिगत ठेकेदार'],
  'no_jobs'            => ['en'=>'No jobs available right now','mr'=>'सध्या कोणत्याही नोकऱ्या उपलब्ध नाहीत','hi'=>'अभी कोई नौकरी उपलब्ध नहीं'],
  'no_jobs_sub'        => ['en'=>'Try different filters or check back later','mr'=>'वेगळे फिल्टर वापरा किंवा नंतर तपासा','hi'=>'अलग फ़िल्टर आज़माएं या बाद में जांचें'],
  'no_applications'    => ['en'=>'No applications yet','mr'=>'अद्याप कोणतेही अर्ज नाहीत','hi'=>'अभी कोई आवेदन नहीं'],
  'no_notifications'   => ['en'=>'No notifications yet','mr'=>'अद्याप कोणत्याही सूचना नाहीत','hi'=>'अभी कोई सूचना नहीं'],
  'no_messages'        => ['en'=>'No messages yet',    'mr'=>'अद्याप कोणतेही संदेश नाहीत','hi'=>'अभी कोई संदेश नहीं'],
  'no_records'         => ['en'=>'No records found',   'mr'=>'कोणतेही रेकॉर्ड सापडले नाही','hi'=>'कोई रिकॉर्ड नहीं मिला'],
  'select_chat'        => ['en'=>'Select a conversation to start chatting','mr'=>'चॅट सुरू करण्यासाठी संभाषण निवडा','hi'=>'चैट शुरू करने के लिए बातचीत चुनें'],
  'type_message'       => ['en'=>'Type a message...', 'mr'=>'संदेश टाइप करा...',   'hi'=>'संदेश टाइप करें...'],
  'total_posted'       => ['en'=>'Jobs Posted',        'mr'=>'पोस्ट केलेल्या नोकऱ्या','hi'=>'पोस्ट की गई नौकरियाँ'],
  'total_workers'      => ['en'=>'Workers Hired',      'mr'=>'नियुक्त कामगार',    'hi'=>'नियुक्त कामगार'],
  'applicants'         => ['en'=>'Applicants',         'mr'=>'अर्जदार',            'hi'=>'आवेदक'],
  'worker_name'        => ['en'=>'Worker Name',        'mr'=>'कामगाराचे नाव',      'hi'=>'कामगार का नाम'],
  'rate_worker'        => ['en'=>'Rate Worker',        'mr'=>'कामगाराला रेट करा', 'hi'=>'कामगार को रेट करें'],
  'comment'            => ['en'=>'Your Comment',       'mr'=>'तुमची टिप्पणी',      'hi'=>'आपकी टिप्पणी'],
  'comment_placeholder'=> ['en'=>'Share your experience with this worker...','mr'=>'या कामगारासोबत काम करण्याचा अनुभव सांगा...','hi'=>'इस कामगार के साथ अनुभव साझा करें...'],
  'already_rated'      => ['en'=>'Already Rated',      'mr'=>'आधीच रेट केले',     'hi'=>'पहले से रेट किया'],
  'manage_workers'     => ['en'=>'Manage Workers',     'mr'=>'कामगार व्यवस्थापन',  'hi'=>'कामगार प्रबंधन'],
  'manage_contractors' => ['en'=>'Manage Contractors', 'mr'=>'कंत्राटदार व्यवस्थापन','hi'=>'ठेकेदार प्रबंधन'],
  'manage_jobs'        => ['en'=>'Manage Jobs',        'mr'=>'नोकऱ्या व्यवस्थापन', 'hi'=>'नौकरियाँ प्रबंधन'],
  'manage_applications'=> ['en'=>'Manage Applications','mr'=>'अर्ज व्यवस्थापन',   'hi'=>'आवेदन प्रबंधन'],
  'reports'            => ['en'=>'Reports',            'mr'=>'अहवाल',              'hi'=>'रिपोर्ट'],
  'pending_approvals'  => ['en'=>'Pending Approvals',  'mr'=>'प्रलंबित मंजुरी',    'hi'=>'लंबित अनुमोदन'],
  'pending_jobs'       => ['en'=>'Pending Jobs',       'mr'=>'प्रलंबित नोकऱ्या',  'hi'=>'लंबित नौकरियाँ'],
  'Plumber'            => ['en'=>'Plumber',            'mr'=>'प्लंबर',             'hi'=>'प्लंबर'],
  'Electrician'        => ['en'=>'Electrician',        'mr'=>'इलेक्ट्रिशियन',     'hi'=>'इलेक्ट्रीशियन'],
  'Painter'            => ['en'=>'Painter',            'mr'=>'रंगारी',             'hi'=>'पेंटर'],
  'Carpenter'          => ['en'=>'Carpenter',          'mr'=>'सुतार',              'hi'=>'बढ़ई'],
  'Mason'              => ['en'=>'Mason',              'mr'=>'गवंडी',              'hi'=>'राजमिस्त्री'],
  'Welder'             => ['en'=>'Welder',             'mr'=>'वेल्डर',             'hi'=>'वेल्डर'],
  'Kamgar'             => ['en'=>'Labourer',           'mr'=>'कामगार',             'hi'=>'मजदूर'],
  'Gavandi'            => ['en'=>'Gavandi',            'mr'=>'गवंडी',              'hi'=>'गवांडी'],
  'Other'              => ['en'=>'Other',              'mr'=>'इतर',                'hi'=>'अन्य'],
  'sr_no'              => ['en'=>'Sr.',                'mr'=>'अ.क्र.',             'hi'=>'क्र.सं.'],
  'name'               => ['en'=>'Name',               'mr'=>'नाव',                'hi'=>'नाम'],
  'applied_on'         => ['en'=>'Applied On',         'mr'=>'अर्ज केले',          'hi'=>'आवेदन किया'],
  'contractor_col'     => ['en'=>'Contractor',         'mr'=>'कंत्राटदार',         'hi'=>'ठेकेदार'],
  'years'              => ['en'=>'yrs',                'mr'=>'वर्षे',              'hi'=>'वर्ष'],
  'workers'            => ['en'=>'workers',            'mr'=>'कामगार',             'hi'=>'कामगार'],
  'jobs_available'     => ['en'=>'job(s) available',  'mr'=>'नोकऱ्या उपलब्ध',    'hi'=>'नौकरियाँ उपलब्ध'],
  'select_language'    => ['en'=>'Language',           'mr'=>'भाषा',               'hi'=>'भाषा'],
  'start'              => ['en'=>'Start',              'mr'=>'सुरुवात',            'hi'=>'शुरुआत'],
  'posted'             => ['en'=>'Posted',             'mr'=>'पोस्ट केले',         'hi'=>'पोस्ट किया'],
  'need'               => ['en'=>'Need',               'mr'=>'आवश्यक',             'hi'=>'आवश्यक'],
];

function t($key) {
    global $T, $LANG;
    return $T[$key][$LANG] ?? $T[$key]['en'] ?? $key;
}

function langSwitcher($style = 'navbar') {
    global $LANG;
    $langs = ['en'=>'🇬🇧 English', 'mr'=>'🇮🇳 मराठी', 'hi'=>'🇮🇳 हिंदी'];
    $page  = strtok($_SERVER['REQUEST_URI'], '?');
    $qs    = $_GET; unset($qs['lang']);
    $extra = $qs ? '&' . http_build_query($qs) : '';
    $html  = '<div class="lang-switcher lang-' . $style . '"><span class="lang-icon">🌐</span>';
    $html .= '<select onchange="window.location.href=\'' . $page . '?lang=\'+this.value+\'' . addslashes($extra) . '\'">';
    foreach ($langs as $code => $label) {
        $sel   = ($LANG === $code) ? 'selected' : '';
        $html .= "<option value=\"$code\" $sel>$label</option>";
    }
    $html .= '</select></div>';
    return $html;
}
?>
