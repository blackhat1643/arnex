<?php
/**
 * Arnex Solutions — global configuration & content model.
 *
 * All site copy lives here so pages and components stay presentational.
 * Copy mirrors arnexsolution.com; obvious typos in headings are corrected.
 */

declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/* ---------------------------------------------------------------------------
 * Environment
 * ------------------------------------------------------------------------ */

define('SITE_NAME',    'Arnex Solutions');
define('SITE_LEGAL',   'Arnex Solutions LLC');
define('SITE_SHORT',   'Arnex');
define('SITE_TAGLINE', 'We help you to invent the future by Delivering Innovations');
define('SITE_DESC',    'Arnex Solutions is a one-stop IT solution and business partner delivering Agile transformation, data & analytics, Salesforce CRM, PMO Suite, application & mobile development, cybersecurity and SAS clinical services.');

define('SITE_PHONE',      '+1 732-837-3456');
define('SITE_PHONE_LINK', '+17328373456');
define('SITE_EMAIL',      'info@arnexsolution.com');
define('SITE_EMAIL_HR',   'info@arnexsolution.com');

define('SITE_ADDRESS',    "5 Independence Way, Suite 223\nPrinceton, NJ, 08540");
define('SITE_ADDRESS_2',  "97 Main Street, Suite 209\nWoodbridge, NJ, 07095");
define('SITE_MAP_QUERY',  '5 Independence Way, Suite 223, Princeton, NJ 08540');
define('SITE_LAT',        '40.343880');
define('SITE_LNG',        '-74.628290');

define('SITE_FOUNDED',    '2018');
define('ASSET_VERSION',   '5.6.0');

/**
 * Base URL detection — works from a sub-folder (localhost/arnex-solutions) or a
 * document-root deployment, with or without the .htaccess clean-URL rules.
 */
$__docRoot  = str_replace('\\', '/', rtrim((string) ($_SERVER['DOCUMENT_ROOT'] ?? ''), '/'));
$__appRoot  = str_replace('\\', '/', dirname(__DIR__));
$__basePath = '';
if ($__docRoot !== '' && str_starts_with($__appRoot, $__docRoot)) {
    $__basePath = rtrim(substr($__appRoot, strlen($__docRoot)), '/');
}
define('BASE_PATH', $__basePath);

$__scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
define('SITE_URL', $__scheme . '://' . ($_SERVER['HTTP_HOST'] ?? 'localhost') . BASE_PATH);

/* Clean URLs are on when .htaccess sets ATS_CLEAN_URLS (mod_rewrite active).
   Without it we emit .php links, so the site works on the PHP dev server too. */
$__cleanUrls = $_SERVER['ATS_CLEAN_URLS']
    ?? $_SERVER['REDIRECT_ATS_CLEAN_URLS']
    ?? getenv('ATS_CLEAN_URLS');
define('CLEAN_URLS', !empty($__cleanUrls));

/* ---------------------------------------------------------------------------
 * Helpers
 * ------------------------------------------------------------------------ */

function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** Copy that already contains entities (e.g. "Data &amp; Analytics"). */
function raw(string $value): string
{
    return $value;
}

/** Plain-text form of copy that may contain entities — for attributes and JSON. */
function plain(string $value): string
{
    return html_entity_decode($value, ENT_QUOTES | ENT_HTML5, 'UTF-8');
}

/** Versioned asset URL. */
function asset(string $path): string
{
    return BASE_PATH . '/assets/' . ltrim($path, '/') . '?v=' . ASSET_VERSION;
}

/** Un-versioned path (images, downloads, og tags). */
function media(string $path): string
{
    return BASE_PATH . '/assets/' . ltrim($path, '/');
}

/** Internal link builder. `home` resolves to the site root. */
function url(string $page = 'home'): string
{
    $page = trim($page, '/');
    if ($page === '' || $page === 'home' || $page === 'index') {
        return BASE_PATH . '/';
    }
    /* The services hub is a directory index so the seven service pages can live
       beside it under /services/. Every other page is a flat file. */
    if ($page === 'services') {
        return BASE_PATH . '/services/' . (CLEAN_URLS ? '' : 'index.php');
    }
    return BASE_PATH . '/' . $page . (CLEAN_URLS ? '' : '.php');
}

/** A service's own page. */
function service_url(string $slug): string
{
    return url('services/' . $slug);
}

/**
 * Case studies published for a service, matched on topic. Most services have
 * none — their pages drop the success-story section entirely rather than
 * showing an empty shell.
 */
function service_cases(array $service): array
{
    $name = plain($service['name']);

    return array_values(array_filter(
        $GLOBALS['CASE_STUDIES'] ?? [],
        static fn (array $c): bool => strcasecmp($c['topic'], $name) === 0
    ));
}

function current_page(): string
{
    return $GLOBALS['PAGE_ID'] ?? 'home';
}

function is_active(string $page): bool
{
    return current_page() === $page;
}

/** Deterministic “random” used by decorative markup so SSR output is stable. */
function seeded(int $seed, int $min, int $max): int
{
    $x = ($seed * 1103515245 + 12345) & 0x7FFFFFFF;
    return $min + ($x % max(1, ($max - $min + 1)));
}

/** CSRF token for every form on the site. */
function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
}

function csrf_valid(?string $token): bool
{
    return is_string($token)
        && !empty($_SESSION['csrf_token'])
        && hash_equals($_SESSION['csrf_token'], $token);
}

/** One-shot flash messages used by the contact & careers forms. */
function flash_set(string $key, array $payload): void
{
    $_SESSION['flash'][$key] = $payload;
}

function flash_get(string $key): ?array
{
    if (!isset($_SESSION['flash'][$key])) {
        return null;
    }
    $payload = $_SESSION['flash'][$key];
    unset($_SESSION['flash'][$key]);
    return $payload;
}

/* ---------------------------------------------------------------------------
 * Capabilities
 * ------------------------------------------------------------------------ */

/* ---------------------------------------------------------------------------
 * Hero background video
 *
 * Drop the files under assets/ and name them here. Leave the paths empty and
 * the hero keeps the WebGL circuit board instead — nothing else to change.
 *
 *   webm    VP9/AV1, the smaller of the two; served first when supported
 *   mp4     H.264 baseline, the universal fallback
 *   poster  first frame as a still; shown before playback, on reduced motion,
 *           on touch devices, and if the file fails to load
 * ------------------------------------------------------------------------ */

$HERO_VIDEO = [
    'webm'   => 'media/hero-streams.webm',
    'mp4'    => 'media/hero-streams.mp4',
    'poster' => 'media/hero-streams-poster.jpg',
];

$CAPABILITIES = [
    [
        'slug'   => 'agile-transformation',
        'statShort' => 'describe their company as pure Agile',
        'nodes'  => ['Frameworks', 'Coaching', 'Cadence', 'Lean mindset'],
        'num'    => '01',
        'name'   => 'Agile Transformation',
        'short'  => 'Agile Transformation',
        'icon'   => 'fa-solid fa-arrows-rotate',
        'accent' => '#2563EB',
        'meta'   => 'Frameworks • Coaching • Delivery cadence',
        'lede'   => 'In today’s fast-paced world, the success of an organization depends on its ability to adapt and the pace at which it reacts.',
        'questions' => [
            'Have you begun converting your organization to Agile?',
            'Do you understand the value Agile brings to your technology success?',
        ],
        'stat'   => [
            'value' => '61%',
            'label' => 'of development and IT professionals describe their company as pure Agile. 51% are leaning toward Agile.',
        ],
        'body'   => [
            'To keep up with the rapidly changing market, Arnex today, is embracing agile. At Arnex we equip businesses with the right tools, frameworks, and strategies required to power successful agile transformation.',
            'Business agility is vital to progress, but only when an appropriate framework within Agile is engaged. Having a solid understanding of the core values, lean mindset and frameworks are very important before blindly embracing it. Having worked for several years with numerous technology clients, helping them transform into Agile-driven enterprises, we have gained expertise in rapid transformation within a reasonable time and budget.',
            'At Arnex, we do extremely well in delivering business agility and technology transformation solutions for businesses aspiring to lead. With a mindset of value to customers and future-focused service expertise, we help clients gain true organizational agility.',
        ],
        'points' => [
            'Agile transformation facilitates increased collaboration within teams and business partners.',
            'Agile teams thrive on faster feedback loops and Agile practices promote cadence based inspect and adapt cycles throughout the life of the product.',
            'Agile organizations swiftly respond to changing business needs and market demands.',
        ],
        'cta'    => 'Ready to learn how Arnex assists your Agile Transformation?',
    ],

    [
        'slug'   => 'data-analytics',
        'statShort' => 'productivity benefit from using data',
        'nodes'  => ['Forecasting', 'Fraud detection', 'HR analytics', 'Risk mitigation'],
        'num'    => '02',
        'name'   => 'Data &amp; Analytics',
        'short'  => 'Data &amp; Analytics',
        'icon'   => 'fa-solid fa-chart-column',
        'accent' => '#0E7490',
        'meta'   => 'Insight • Forecasting • Optimization',
        'lede'   => 'Data analytics enables companies to thoroughly analyze, filter, organize, and model data to produce actionable insights for decision-making.',
        'questions' => [
            'Your business is generating a lot of data but — what next?',
            'Are you trying to determine ways to utilize the data?',
        ],
        'stat'   => [
            'value' => '$430bn',
            'label' => 'Today, businesses using data will see $430 billion in productivity benefits over competitors who are not using data.',
        ],
        'body'   => [
            'Data analytics enables companies to thoroughly analyze, filter, organize, and model data to produce actionable insights for decision-making. Your business has collected a great deal of data. But, are you using the data to gain a competitive advantage? In order to get the most out of your data, you must analyze it and use it to guide your next steps.',
            'With the help of our well-designed analytics team, we help you predict and transform your business providing endless opportunities such as new markets, new products and services, novel opportunities etc.',
        ],
        'listTitle' => 'Some of our applications include, but are not limited to:',
        'points' => [
            'Forecasting the demand and supply chain optimization',
            'Revenue forecasting and optimizing investments',
            'Legal optimization',
            'HR and talent analytics',
            'Fraud detection',
            'Risk mitigation',
        ],
        'cta'    => 'Ready to turn your data into a competitive advantage?',
    ],

    [
        'slug'   => 'salesforce-crm',
        'statShort' => 'sales · productivity · forecast lift',
        'nodes'  => ['Customization', 'Support', 'Implementation', 'Integration'],
        'num'    => '03',
        'name'   => 'Salesforce CRM',
        'short'  => 'Salesforce CRM',
        'icon'   => 'fa-solid fa-cloud',
        'accent' => '#0284C7',
        'meta'   => 'Implementation • Customization • Support',
        'lede'   => 'We are a trusted Salesforce strategic partner.',
        'questions' => [
            'Are you thinking of adopting Salesforce?',
            'Have you implemented Salesforce, but still need guidance?',
        ],
        'stat'   => [
            'value' => '29 / 34 / 42%',
            'label' => 'CRM software can boost sales by 29%, productivity by 34% and forecast accuracy by 42%.',
        ],
        'stat2'  => [
            'value' => '43%',
            'label' => 'Studies show that 43% of CRM customers use fewer than half the features they have on their CRM.',
        ],
        'body'   => [
            'In today’s consumer landscape, the majority of your customers are digitally connected. They are technology savvy, expect personalization to suit their tastes and preferences, need swift responses, and want to be delighted at every stage of the sales cycle.',
            'We are experts in planning and creating the most efficient and customized Salesforce process® workflows to ensure that your business demands are met. We guide and advise you at every step of the Salesforce implementation process.',
            'At Arnex we guarantee you the expertise of seasoned Salesforce® trained consultants who have expertise in implementing the software in companies across various industries.',
        ],
        'listTitle' => 'Once we implement Salesforce in your organization, you will witness:',
        'points' => [
            'Increased customer satisfaction since all your requirements, needs and demands are fulfilled along with excellent customer support services',
            'Improved marketing through personalization and customization of messages',
            'Increased efficiency in sales functions by shortening the sales cycle and increasing the leads to sales conversion rate',
        ],
        'cta'    => 'Ready to get more out of Salesforce?',

        'tabs' => [
            ['title' => 'Salesforce Customization', 'body' => 'Using tools like Lightning Web Components, Salesforce Apex®, and Lightning Platform, our experts ensure that the solutions are custom made to fit your business goals and needs.'],
            ['title' => 'Salesforce Support',       'body' => 'Our certified professionals are highly capable of conducting necessary tech audits and provide the required assistance to ensure optimum performance. We assist you from ideation to development and implementation and ensure a trouble-free workflow.'],
        ],
        'models' => [
            ['title' => 'Full Cycle Implementation', 'body' => 'We help you start from scratch and provide end-to-end Salesforce services along with 24×7 support.'],
            ['title' => 'Short-Term Hire',           'body' => 'Hire a dedicated team of experts, to assist you on-site or remotely till completion of the project.'],
            ['title' => 'Managed Services',          'body' => 'Choose from our fixed time and resource packages to meet your needs, budget, and objectives.'],
        ],
        'process' => [
            ['num' => '01', 'title' => 'Assessment &amp; Discovery', 'body' => 'We intensively engage with your team to identify your precise needs and requirements and round out the key points in your business processes. Thereafter, we use this information as a step to identify the need for improvement, assess technology requirements and devise a detailed roadmap to help us adapt Salesforce to your specific business processes, challenges and requirements.'],
            ['num' => '02', 'title' => 'Design &amp; Customization', 'body' => 'Based on the information gathered in the discovery sessions, we begin designing a Salesforce architecture that aligns with your business needs. Our design considerations include third-party applications that need to be integrated with the Salesforce platform. We carefully plan for these integrations to maximize data flow efficiency and help ensure we are providing a complete solution that empowers your business.'],
            ['num' => '03', 'title' => 'Train',                      'body' => 'No execution is successful without the right training. We guide you prior, during, and after the implementation stage to ensure optimum adaptation to the current scenario. We organize pilot test runs and training to equip your staff with the knowledge to use the software on a daily basis.'],
            ['num' => '04', 'title' => 'Roll-out &amp; Integration', 'body' => 'Salesforce encompasses much more than pure CRM capabilities. Between our plethora of Salesforce solutions along with data connectivity between internal and external systems and 3,000 third-party apps etc. create a platform that can be helpful in almost every area of your business. We also ensure that your Salesforce is compatible with your existing systems.'],
            ['num' => '05', 'title' => 'Support &amp; Maintenance',  'body' => 'Our services extend beyond implementation. Even after the roll-out, we fine-tune your Salesforce as and when required. We are always at your disposal to help you overcome any barriers and issues that may arise.'],
        ],
        'talent' => ['Administrator', 'Business Analyst', 'Developer', 'Functional Consultant', 'Platform Manager', 'Solution Architect', 'Technical Architect', 'Project Manager'],
    ],

    [
        'slug'   => 'pmo-suite',
        'statShort' => 'feel the business is out of sync',
        'nodes'  => ['PMO', 'Business Analysis', 'Quality Analysis'],
        'num'    => '04',
        'name'   => 'PMO Suite',
        'short'  => 'PMO Suite',
        'icon'   => 'fa-solid fa-diagram-project',
        'accent' => '#6D28D9',
        'meta'   => 'PMO • Business Analysis • Quality Analysis',
        'lede'   => 'Let us help drive Project Management success.',
        'questions' => [
            'Is your Project Management delivering on time, on scope and on budget?',
            'Are you experiencing scope creep because your Business Analysts are not able to gather the true requirements?',
            'Is your quality assurance, assuring quality?',
        ],
        'stat'   => [
            'value' => '78%',
            'label' => 'of IT professionals surveyed feel the business is usually or always out of sync with project requirements.',
        ],
        'body'   => [
            'When it comes to handling projects, the majority of companies face a clear challenge — bringing together people of different skill sets or having different people that have their own unique style of working. Some of the other challenges include exceeding costs, inability to factor in time, uncontrolled scope, noncompliance to laws or standards etc.',
            'With the help of our Project Management Office (PMO), Business Analysis (BA) and Quality Analysis services, we implement services that specify, manage, report and monitor the projects within your firm.',
            'With our PMO services, we ensure that your projects align perfectly with the established strategy, by delivering professionals who are highly capable, skilled, and experienced in meeting all of your requirements. We ensure high-quality training and ensure the incorporation of best practices by each of the consultants to ensure success in the roles that they take up. We also deliver high-quality people, processes, tools, and results aligned with your outsourcing or project needs.',
        ],
        'listTitle' => 'Our PMO Suite covers:',
        'points' => [
            'Project Management Office (PMO) services',
            'Business Analysis (BA) services',
            'Quality Analysis and assurance services',
        ],
        'cta'    => 'Let us help drive Project Management success!',
    ],

    [
        'slug'   => 'application-mobile-development',
        'statShort' => 'mobile devices anticipated by 2023',
        'nodes'  => ['Android', 'iOS', 'React Native', 'Angular'],
        'num'    => '05',
        'name'   => 'Application &amp; Mobile Development',
        'short'  => 'Application &amp; Mobile',
        'icon'   => 'fa-solid fa-mobile-screen-button',
        'accent' => '#BE185D',
        'meta'   => 'Android • iOS • Cross-platform • Web',
        'lede'   => 'We don’t just create apps, we create memorable mobile experiences for customers.',
        'questions' => [
            'Mobiles have moved from being a luxury to a necessity.',
            'Have you leveraged it for your business?',
        ],
        'stat'   => [
            'value' => '16.8bn',
            'label' => 'As consumers spend over 5 hours a day on smartphones, the number of mobile devices is anticipated to reach 16.8 billion by 2023.',
        ],
        'body'   => [
            'Mobiles have become an inevitable part of your target audience’s life. Let us help you reach your customer through this powerful device. There are a lot of challenges when it comes to catering to your customer through the mobile, but our mobile development services are dynamic and take into consideration all your specialized needs.',
            'We don’t just create apps, we create memorable mobile experiences for customers! We focus on end-to-end mobile app development for all kinds of organizations. We ensure productive apps with great design that are easy to use. Our clients have not only experienced higher levels of engagement, but also increased brand loyalty.',
        ],
        'listTitle' => 'In Application and Mobile Development, our expert app developers ensure:',
        'points' => [
            'Cross Platform functionalities — We work across all platforms and with a range of technologies to ensure that you reach out to the maximum number of people in your target audience.',
            'Smart and Creative UI and UX Design — We give your customers a seamless and smooth experience through innovative and highly functional UI and UX design.',
            'Security &amp; Compliance — We strictly adhere to all industry and technology standards and regulations while creating the most optimum app for your business.',
        ],
        'platforms' => [
            ['name' => 'Android',      'icon' => 'fa-brands fa-android', 'body' => 'We create dynamic and unique apps for Android ranging from enterprise apps to utility apps in Java, Kotlin, C++ etc.'],
            ['name' => 'iOS',          'icon' => 'fa-brands fa-apple',   'body' => 'We work on iOS mobile application development from scratch and use Swift and Objective-C.'],
            ['name' => 'React Native', 'icon' => 'fa-brands fa-react',   'body' => 'We design apps that run on iOS as well as Android, from a single code that is system-agnostic.'],
            ['name' => 'Angular',      'icon' => 'fa-brands fa-angular', 'body' => 'To suit specific single page requirements, we create and maintain well crafted Angular apps.'],
        ],
        'cta'    => 'Application &amp; Mobile Development at your fingertips. Ask us how!',
    ],

    [
        'slug'   => 'cyber-security',
        'statShort' => 'across every one of your digital assets',
        'nodes'  => ['Ethical Hacking', 'VAPT', 'Compliance', 'Incident Response'],
        'num'    => '06',
        'name'   => 'Cyber Security',
        'short'  => 'Cyber Security',
        'icon'   => 'fa-solid fa-shield-halved',
        'accent' => '#047857',
        'meta'   => 'Certification • Testing • Compliance',
        'lede'   => 'Simulate high-impact security breaches, before they happen from bad actors, so as to strengthen your organization’s security posture.',
        'questions' => [
            'Is your organization’s security posture ready for a real attack?',
            'Can you evidence compliance for your employees, clients, and partners?',
        ],
        'stat'   => [
            'value' => 'VAPT',
            'label' => 'Vulnerability Assessment and Penetration Testing across applications, data, identities, IoT and digital infrastructure.',
        ],
        'body'   => [
            'Arnex’s consultants carry advanced cybersecurity certifications and technical experience for Ethical Hacking, Cybersecurity Compliance and Risk assessments, Cybersecurity Monitoring &amp; Event Analysis, and Cybersecurity Incident Response.',
            'We offer Vulnerability Assessment and Penetration Testing (VAPT) for all your digital assets — applications, data, identities, IoT, and digital infrastructure (devices, network, and Cloud). The Security Audit Reports (SAR) are comprehensive and include actionable insights to prioritize the security hardening process.',
            'Security compliance is not just nice to have, it’s a business necessity for many, to be able to provide peace of mind for employees, clients, and partners. With standards continuously evolving, compliance can be daunting. Arnex provides expertise and guidance as you embark on the assessment, audit, and attestation of your chosen certification.',
        ],
        'listTitle' => 'Our consultants are certified and experienced across:',
        'points' => [
            'Ethical Hacking',
            'Cybersecurity Compliance and Risk assessments',
            'Cybersecurity Monitoring &amp; Event Analysis',
            'Cybersecurity Incident Response',
        ],
        'pillars' => [
            ['title' => 'Security Team Certifications', 'icon' => 'fa-solid fa-certificate',    'body' => 'Arnex’s consultants carry advanced cybersecurity certifications and technical experience for Ethical Hacking, Cybersecurity Compliance and Risk assessments, Cybersecurity Monitoring &amp; Event Analysis, and Cybersecurity Incident Response.', 'cta' => 'Get Your Team Certified'],
            ['title' => 'Cybersecurity Testing',        'icon' => 'fa-solid fa-bug-slash',      'body' => 'We offer Vulnerability Assessment and Penetration Testing (VAPT) for all your digital assets — applications, data, identities, IoT, and digital infrastructure. The Security Audit Reports (SAR) are comprehensive and include actionable insights to prioritize the security hardening process.', 'cta' => 'Get Your Team Certified'],
            ['title' => 'Cyber Risk &amp; Compliance',  'icon' => 'fa-solid fa-clipboard-check','body' => 'With standards continuously evolving, compliance can be daunting. Arnex provides expertise and guidance as you embark on the assessment, audit, and attestation of your chosen certification.', 'cta' => 'Talk To Our Experts'],
        ],
        'cta'    => 'Ready to strengthen your security posture?',
    ],

    [
        'slug'   => 'sas-clinical',
        'statShort' => 'professionals in our Biometrics network',
        'nodes'  => ['SDTM', 'ADaM', 'TLFs', 'Define.xml'],
        'num'    => '07',
        'name'   => 'SAS Clinical',
        'short'  => 'SAS Clinical',
        'icon'   => 'fa-solid fa-flask-vial',
        'accent' => '#B45309',
        'meta'   => 'Clinical • Biometrics • Submission',
        'lede'   => 'Clinical — relating to the observation and treatment of actual patients rather than theoretical or laboratory studies.',
        'questions' => [
            'Do you need specialists who understand clinical intricacies?',
            'Do you need one clinical programmer, or an entire team?',
        ],
        'stat'   => [
            'value' => '1000+',
            'label' => 'professionals in our Biometrics network, including hundreds of Statistical Programmers.',
        ],
        'body'   => [
            'In the clinical industry, bringing a product to market takes several years and significant commitment. A company needs specialists who understand these intricacies and can provide accomplishments now more than ever.',
            'Arnex has established itself as a national leader in delivering assistance to all of its clients. Our experienced and qualified personnel strive for quality rather than perfection.',
        ],
        'listTitle' => 'Experienced Clinical SAS Programming talent:',
        'points' => [
            'Clinical Trials, Phases I-IV', 'Early Phase / Post Marketing', 'TLF’s', 'CDISC', 'Ad hoc request',
            'SDTM', 'ADaM', 'Macro Development', 'Submission', 'Define.xml',
        ],
        'roles'  => [
            'Clinical Research Associates', 'Clinical Trial Manager', 'Clinical Project Manager', 'Medical Writer',
            'Clinical Safety Specialist', 'Biostatistician', 'Clinical SAS Programmer', 'HEOR Analyst',
            'Clinical Data Manager', 'EDC Programmer', 'Clinical IT Professionals', 'QA/Validation Specialists',
            'Clinical Scientist', 'Clinical Research Specialist',
        ],
        'streams' => [
            [
                'title' => 'Clinical Data Management',
                'lede'  => 'Our Clinical Data Management expertise and experience for your success.',
                'body'  => 'Arnex has a network of diverse skilled Clinical Data Managers (CDM) who can provide a full spectrum of services for your data management project. Our CDM Recruitment team employs a pro-active recruiting approach and our continuous engagement with experienced Clinical Data Managers has enabled us to build an impressive database of CDM professionals for projects throughout the country. Our CDM professionals are experts in EDC systems such as Medidata RAVE, Inform, Oracle Clinical, and others.',
                'groups' => [
                    ['title' => 'Study Setup',    'items' => ['eCRF design and development in EDC', 'Database testing and UAT', 'Edit Checks']],
                    ['title' => 'Study Conduct',  'items' => ['Data Collection and Cleaning', 'Discrepancy Management', 'SAE Reconciliation, data transfers from vendors', 'Data Coding with various dictionaries (MedDRA, WHODDE)']],
                    ['title' => 'Study Closeout', 'items' => ['SAE Reconciliation', 'Quality Control', 'Database Lock', 'Database Transfer']],
                ],
            ],
            [
                'title' => 'Clinical Programming',
                'lede'  => 'Our Clinical Programming expertise and experience for your success.',
                'body'  => 'With several years of experience in the Biometrics domain, Arnex has built a network of skilled EDC Developers/Clinical Programmers. If you have a need for one Clinical Programmer or a team, Arnex is your trusted partner.',
                'groups' => [
                    ['title' => 'Our EDC Clinical Programmers provide', 'items' => [
                        'Building EDC clinical databases',
                        'Clinical programming documentations, study design specifications',
                        'User’s Acceptance Test (UAT) plans and database configuration settings',
                        'Database set-up and edit checks programming',
                        'Data Validation Plan',
                        'Electronic edit checks and data listings required for data review and validation process',
                        'Electronic Case Report Form (eCRF)',
                    ]],
                ],
            ],
            [
                'title' => 'Statistical Programming',
                'lede'  => 'Our Statistical Programming expertise and experience for your success.',
                'body'  => 'With several years of experience in the Biometrics domain, we now have access to hundreds of Statistical Programmers and more than 1000 professionals in our network. If you are a client and have a need for one or a team of SAS/Statistical Programmers, then Arnex is your trusted partner.',
                'groups' => [
                    ['title' => 'Services for pharma / biotech, medical device and CRO', 'items' => [
                        'CDISC – SDTM', 'CDISC – ADaM', 'Tables, Listings and Figures (TLFs)',
                        'Electronic Submissions (CRT Package)', 'ISS and ISE', 'Ad-hoc requests',
                        'PK-PD', 'Biomarker Analysis', 'Non-standard datasets and reports',
                    ]],
                ],
            ],
        ],
        'cta'    => 'Need clinical talent? Arnex is your trusted partner.',
    ],
];

/** Quick lookup by slug. */
$CAPABILITY_BY_SLUG = [];
foreach ($CAPABILITIES as $__cap) {
    $CAPABILITY_BY_SLUG[$__cap['slug']] = $__cap;
}

/* ---------------------------------------------------------------------------
 * Navigation
 * ------------------------------------------------------------------------ */

$NAV = [
    ['id' => 'home',         'label' => 'Home',         'href' => url('home')],
    ['id' => 'resources',    'label' => 'Resources',    'href' => url('resources')],
    ['id' => 'services', 'label' => 'Services', 'href' => url('services'), 'children' => array_map(
        static fn (array $c): array => [
            'label'  => $c['name'],
            'href'   => service_url($c['slug']),
            'icon'   => $c['icon'],
            'meta'   => $c['meta'],
            'accent' => $c['accent'],
        ],
        $CAPABILITIES
    )],
    ['id' => 'about',    'label' => 'About Us',   'href' => url('about')],
    ['id' => 'company',  'label' => 'Company',    'href' => url('company')],
    ['id' => 'careers',  'label' => 'Careers',    'href' => url('careers')],
    ['id' => 'contact',  'label' => 'Contact Us', 'href' => url('contact')],
];

$SOCIALS = [
    ['label' => 'LinkedIn', 'icon' => 'fa-brands fa-linkedin-in', 'href' => 'https://www.linkedin.com/company/arnex-solutions-llc'],
];

/* ---------------------------------------------------------------------------
 * Home page copy
 * ------------------------------------------------------------------------ */

/** "Innovators, collaborators, and connections comprise Arnex Solutions." */
$ABOUT_NODES = [
    ['id' => 'innovators',    'label' => 'Innovators',    'x' => 50, 'y' => 15],
    ['id' => 'collaborators', 'label' => 'Collaborators', 'x' => 87, 'y' => 40],
    ['id' => 'growth',        'label' => 'Growth',        'x' => 73, 'y' => 85],
    ['id' => 'talent',        'label' => 'Talent',        'x' => 27, 'y' => 85],
    ['id' => 'connections',   'label' => 'Connections',   'x' => 13, 'y' => 40],
];

/**
 * Ways to partner — the three engagement shapes Arnex offers, restated from
 * the partnership copy on the Salesforce capability page.
 */
$PARTNER_MODELS = [
    [
        'id'     => 'full-cycle',
        'name'   => 'Full Cycle Implementation',
        'tag'    => 'End to end',
        'accent' => '#2563EB',
        'lede'   => 'We help you start from scratch and provide end-to-end services along with 24×7 support.',
        'body'   => 'From assessment and discovery through design, training, roll-out and ongoing maintenance — one accountable team across the whole programme.',
        'points' => [
            'Assessment &amp; discovery of your business processes',
            'Design and customization aligned to your requirements',
            'Training before, during and after implementation',
            'Roll-out, integration and continuing support',
        ],
        'specs'  => [
            'Scope'    => 'End-to-end delivery',
            'Start'    => 'From scratch',
            'Support'  => '24×7',
            'Best for' => 'New platforms and full programmes',
        ],
        'cta'    => 'Discuss a full implementation',
    ],
    [
        'id'     => 'short-term',
        'name'   => 'Short-Term Hire',
        'tag'    => 'Dedicated experts',
        'accent' => '#0891B2',
        'lede'   => 'Hire a dedicated team of experts, to assist you on-site or remotely till completion of the project.',
        'body'   => 'When you have the plan but not the people. We place vetted specialists into your team for the duration of the work, and they leave the capability behind.',
        'points' => [
            'Dedicated team of experts matched to your stack',
            'On-site or remote, whichever suits the engagement',
            'Engaged until the project is complete',
            'Drawn from a network of 11,001+ placed professionals',
        ],
        'specs'  => [
            'Shape'    => 'Dedicated expert team',
            'Location' => 'On-site or remote',
            'Duration' => 'Until project completion',
            'Best for' => 'Capacity and specialist skills',
        ],
        'cta'    => 'Request a team',
    ],
    [
        'id'     => 'managed',
        'name'   => 'Managed Services',
        'tag'    => 'Fixed packages',
        'accent' => '#7C3AED',
        'lede'   => 'Choose from our fixed time and resource packages to meet your needs, budget, and objectives.',
        'body'   => 'A predictable commercial shape for continuous work. You pick the package; we run and improve the service against it.',
        'points' => [
            'Fixed time and resource packages',
            'Scoped to your needs, budget and objectives',
            'Continuous support and fine-tuning after roll-out',
            'Always at your disposal for issues that arise',
        ],
        'specs'  => [
            'Shape'    => 'Fixed time &amp; resource packages',
            'Pricing'  => 'Package based',
            'Horizon'  => 'Continuous',
            'Best for' => 'Run-and-improve engagements',
        ],
        'cta'    => 'See package options',
    ],
];

$HOME_INTRO = [
    'eyebrow'    => 'Welcome To Arnex Solutions',
    'heading'    => 'Arnex Solutions',
    'body'       => [
        'Work is more than just what you do. It allows you to create, develop, grow, provide, and grow into the individual you want to be. Our mission is to help you every step of the way, whether its seeking new possibilities, giving training and education, determining your ideal business culture, or acting as a source of support for your career.',
        'To us, success is developing connections in which businesses and individuals bring out the best in one another. Discover what distinguishes Arnex Solutions from other organizations.',
        'Since our inception in 2018, we’ve adopted a unique approach to attracting, vetting, curating, supporting, and redeploying top IT talent. We take pleasure in providing constant involvement and input, knowing our customers’ and our talent’s needs, and guaranteeing a smooth and seamless process for all contracting parties.',
    ],
    'subheading' => 'We value competence as well as individualism.',
    'subbody'    => [
        'In today’s market, finding the perfect project, setting, and cultural match for both talent and our clients is more important than ever. It is our responsibility to maintain our customers’ competitiveness in their sector, and our recruiters do so in a timely manner. Nobody has time to read dozens of resumes or wait weeks for an interview.',
        'Innovators, collaborators, and connections comprise Arnex Solutions. Our team has the subject area expertise to quickly identify and evaluate exceptional professionals. We acknowledge the importance of collaboration and talent strategies in enabling the future of work, and we are committed to delivering them.',
    ],
];

$ONE_STOP = [
    'heading' => 'Arnex Solutions is a one-stop IT solution and business',
    'body'    => 'Application management and consultancy for custom software development have been developed. There is no longer a single, universal strategy. For the particular business problems you face, you need a specialized software solution. We’re here to construct anything you require. An experienced group of project managers, architects, and developers work with Arnex. We develop a unique design and functionality for your program using our knowledge and thought to advance the technology of your company.',
];

$CAPABILITIES_INTRO = 'We cover all major services fall under cloud computing which play a significant role in making your business an online success.';

$WHY_ARNEX = [
    'heading' => 'Why work with Arnex?',
    'body'    => [
        'Bright tech and design talent, global leaders in business, and cutting-edge start-ups are all brought together by us. Our expertise in technology enables us to pinpoint precisely where your abilities will be valued and how your career can develop.',
        'We go above and beyond to understand not only what you can offer to a business, but what they need to offer you. Through our consultative approach, we develop a better understanding of our candidates’ motivations, quirks, passions, and ideal workplaces. We’re not looking to offer you a job and move on, we’re determined to offer you THE job, and maintain a close relationship as your career partner throughout your ongoing journey.',
    ],
];

$STATS = [
    ['value' => 2098,  'suffix' => '+', 'label' => 'Clients We’ve Helped'],
    ['value' => 11001, 'suffix' => '+', 'label' => 'People We’ve Placed'],
    ['value' => 1600,  'suffix' => '+', 'label' => 'Positions Available'],
    ['value' => 25,    'suffix' => '+', 'label' => 'Countries Served'],
];

$TESTIMONIALS = [
    [
        'name'  => 'Sunny Fransis',
        'role'  => 'IT Company',
        'quote' => 'I am pleased with the work done by Arnexsolution for our IT company. Entire team of Arnexsolution is hard working.',
    ],
    [
        'name'  => 'Mathew Parris',
        'role'  => 'Human Resources',
        'quote' => 'Arnexsolution has been working closely with our HR team and some Business Heads towards various hiring needs. We have found their quality of work and response time to be good. We intend to enhance this relationship further for our Manpower requirements.',
    ],
    [
        'name'  => 'Henry',
        'role'  => 'Corporate Office',
        'quote' => 'We have engaged Arnexsolution in carrying out due diligence of various HR processes and streamlining them. They have also been helping us with Recruitment support in terms of getting us middle and senior level managers for our Corporate office. We have found them to be thorough professionals in their approach.',
    ],
];

/* ---------------------------------------------------------------------------
 * Company page
 * ------------------------------------------------------------------------ */

$MISSION = [
    'To stay committed to our core values and serve our clients with consistent processes, the right IT talent and leading-edge technologies',
    'To help IT professionals advance their careers by providing rewarding opportunities along with job-oriented coaching and training',
];

$VISION = 'We have a vision of being the solution-partner for our clients, appropriately comprehending the requirements of the project by aligning all the suitable methods according to the current market trends and driving the business to success with timely execution. Our relationship with the enterprises never ceases in nature. We work with them in attaining the best customer relationship and thus enhancing our brand value.';

$CORE_VALUES_INTRO = 'Core values form an integral part of Arnex’s daily endeavors and reflect well in the delivery of service to our clients. We constantly reinforce and continually align our organization around these fundamental principles.';

$CORE_VALUES = [
    [
        'num'   => '01',
        'title' => 'Commitment To Our Clients',
        'icon'  => 'fa-solid fa-handshake',
        'accent'=> '#2563EB',
        'body'  => 'Arnex Solutions esteems the success of the enterprises it deals with as a fundamental priority. A basic comprehension of the client’s needs is what makes us able to provide them with befitting solutions. The transparency existing in our premises, and an openness to feedback make us share a trustworthy relationship with our clients.',
    ],
    [
        'num'   => '02',
        'title' => 'Employee’s Success; Our Success',
        'icon'  => 'fa-solid fa-people-group',
        'accent'=> '#0E7490',
        'body'  => 'At Arnex Solutions, we encourage our employees, and never let their efforts go unacknowledged. We welcome new concepts, ideas, and promote them in accordance with the company’s policies. Every individual working here gets exposure to a diverse scenario that helps them to expand their level of competency. Their accomplishments are identified and rewarded to keep the zeal moving forward.',
    ],
    [
        'num'   => '03',
        'title' => 'Trust And Integrity',
        'icon'  => 'fa-solid fa-shield-heart',
        'accent'=> '#6D28D9',
        'body'  => 'We embrace the qualities of trust at our organization. We understand the responsibility to maintain the confidentiality of clients and other candidates. We follow the principle of being honest and considerate in all our affairs. A fair environment is what you can expect at Arnex.',
    ],
    [
        'num'   => '04',
        'title' => 'Striving For Excellence',
        'icon'  => 'fa-solid fa-award',
        'accent'=> '#B45309',
        'body'  => 'Arnex Solutions aims for perfection in all of its assignments irrespective of its size. We maintain an overall quality by perusing supremacy in every task that we do. We hold passion and innovation as major components of our occupancies. We always appreciate feedback and work on imbibing them in our activities. Because success can be achieved by dedication and devotion, we consider ourselves lucky to have a team that understands its importance.',
    ],
];

/* ---------------------------------------------------------------------------
 * About page
 *
 * The narrative side of the company. Mission, vision and core values live on
 * the Company page — keep this copy about the story, the shape of the firm and
 * how an engagement actually runs, so the two pages stay distinct.
 * ------------------------------------------------------------------------ */

$ABOUT_STORY = [
    'eyebrow' => 'About Us',
    /* Deliberately not the page H1 — the hero already says "the right people,
       on the right problem", and repeating it two screens apart reads as a bug. */
    'heading' => 'Two disciplines that need each other.',
    'lead'    => 'Arnex Solutions LLC is a one-stop IT solution and business partner. We deliver technology programmes end to end, and we place the IT professionals who run them — from two offices in New Jersey, for clients in more than 25 countries.',
    'body'    => [
        'We started in 2018 on a straightforward observation: most companies do not need another vendor, and most IT professionals do not need another recruiter. What both need is a partner who understands the work well enough to match them properly, and who stays involved long after the match is made.',
        'That shapes how we are built. One side of the practice delivers seven capabilities — Agile transformation, data and analytics, Salesforce CRM, PMO Suite, application and mobile development, cyber security and SAS clinical services. The other attracts, vets, curates, supports and redeploys IT talent. Neither works in isolation: our delivery teams define what good looks like, and our recruiters know where to find it.',
        'The result is a partner you can hand an entire programme to, or borrow two specialists from, without ever changing who you deal with.',
    ],
    'marks'   => ['Est. ' . SITE_FOUNDED, 'Princeton, NJ', 'Woodbridge, NJ', '25+ countries served'],
];

/** What makes the firm different — the claims we are prepared to be held to. */
$ABOUT_PILLARS = [
    [
        'icon'   => 'fa-solid fa-circle-nodes',
        'accent' => '#2563EB',
        'title'  => 'One partner, end to end',
        'body'   => 'Assessment, design, build, training, roll-out and support sit with one accountable team. There is no hand-off between the people who scoped the work and the people who deliver it.',
    ],
    [
        'icon'   => 'fa-solid fa-user-check',
        'accent' => '#0891B2',
        'title'  => 'Recruiters who know the stack',
        'body'   => 'Our team has the subject-area expertise to identify and evaluate exceptional professionals quickly — so nobody reads dozens of résumés or waits weeks for an interview.',
    ],
    [
        'icon'   => 'fa-solid fa-comments',
        'accent' => '#7C3AED',
        'title'  => 'Consultative, not transactional',
        'body'   => 'We work to understand not only what someone can offer a business, but what that business needs to offer them. We are after the right fit, then a long relationship — not a placement and a goodbye.',
    ],
    [
        'icon'   => 'fa-solid fa-sliders',
        'accent' => '#B45309',
        'title'  => 'Engagement shapes that fit',
        'body'   => 'Full-cycle implementation, short-term dedicated hires, or fixed managed-service packages. The commercial shape follows the work, rather than the other way around.',
    ],
];

/** How an engagement runs — restated from the full-cycle partnership model. */
$ABOUT_PROCESS = [
    ['num' => '01', 'title' => 'Assessment &amp; discovery', 'body' => 'We map your business processes and the outcome you are after before proposing anything, so the scope reflects the problem rather than our catalogue.'],
    ['num' => '02', 'title' => 'Design &amp; customization', 'body' => 'Architects, project managers and developers shape a solution around your requirements — configured to how your organization actually works.'],
    ['num' => '03', 'title' => 'Training &amp; enablement',  'body' => 'Your people are trained before, during and after implementation. Capability stays in the building when the engagement ends.'],
    ['num' => '04', 'title' => 'Roll-out &amp; support',     'body' => 'Integration, go-live and continuing 24×7 support, with fine-tuning as the service settles and your needs change.'],
];

/* ---------------------------------------------------------------------------
 * Resources — case studies
 * ------------------------------------------------------------------------ */

$CASE_STUDIES = [
    [
        'num'    => '01',
        'title'  => 'Data Management Architecture',
        'file'   => 'data-management-architecture.pdf',
        'topic'  => 'Data & Analytics',
        'body'   => 'How we designed and delivered a data management architecture that turned scattered operational data into a governed, analysis-ready foundation.',
        'accent' => '#0E7490',
        'image'  => 'images/case-01.svg',
    ],
    [
        'num'    => '02',
        'title'  => 'Business Intelligence Optimization',
        'file'   => 'business-Intelligence.pdf',
        'topic'  => 'Data & Analytics',
        'body'   => 'Optimizing a business intelligence estate so reporting is faster, cheaper to run, and trusted by the people making the decisions.',
        'accent' => '#2563EB',
        'image'  => 'images/case-02.svg',
    ],
    [
        'num'    => '03',
        'title'  => 'Agile Transformation',
        'file'   => 'agile-transformation.pdf',
        'topic'  => 'Agile Transformation',
        'body'   => 'Equipping an enterprise delivery organization with the frameworks, cadence and coaching required to become genuinely Agile-driven.',
        'accent' => '#6D28D9',
        'image'  => 'images/case-03.svg',
    ],
];

$RESOURCE_FILTERS = ['All', 'Data & Analytics', 'Agile Transformation'];

/* ---------------------------------------------------------------------------
 * Careers — openings mirrored from arnexsolution.com
 * ------------------------------------------------------------------------ */

$JOBS = [
    ['title' => 'Software Developer (Multiple Positions)', 'ref' => '#41117380', 'loc' => 'Princeton, NJ 08540', 'posted' => '2026-04-16', 'type' => 'Full Time',
     'desc' => 'Be involved in application design; analyze user requirements; responsible for SDLC including technical analysis and technical design; convert business requirements into technical specifications and working software.'],
    ['title' => 'Data Engineer', 'ref' => '#41116893', 'loc' => 'Princeton, NJ', 'posted' => '2025-09-29', 'type' => 'Full Time',
     'desc' => 'Develop, construct, test, and maintain data architectures and data pipelines; ensure the data architecture supports the requirements of the business and the analytics built on top of it.'],
    ['title' => 'Java Developer', 'ref' => '#41116892', 'loc' => 'Princeton, NJ', 'posted' => '2025-09-29', 'type' => 'Full Time',
     'desc' => 'Be involved in application design; analyze user requirements; responsible for SDLC including technical analysis and technical design; convert business requirements into working Java applications.'],
    ['title' => 'Software Developer', 'ref' => '#41116891', 'loc' => 'Princeton, NJ', 'posted' => '2025-09-29', 'type' => 'Full Time',
     'desc' => 'Be involved in application design; analyze user requirements; responsible for SDLC including technical analysis and technical design; convert business requirements into technical deliverables.'],
    ['title' => 'SAP Last Mile Distribution Consultant', 'ref' => '#41111092', 'loc' => 'New Jersey', 'posted' => '2025-03-07', 'type' => 'Contract',
     'desc' => 'Implements computer system requirements by defining and analyzing system problems, and by designing and testing standards and solutions across the last mile distribution landscape.'],
    ['title' => 'Sr Project Manager', 'ref' => '40303793', 'loc' => 'Los Angeles, CA', 'posted' => '2024-01-30', 'type' => 'Contract · 12+ months',
     'desc' => 'Senior Project Manager for a 12+ month engagement in Los Angeles, CA, with remote flexibility depending on the programme phase.'],
    ['title' => 'Drupal Consultant', 'ref' => '40303803', 'loc' => 'Sacramento, CA', 'posted' => '2024-01-26', 'type' => 'Contract · 12+ months',
     'desc' => 'Drupal Consultant, onsite in Sacramento, CA for a 12+ month engagement.'],
    ['title' => 'Project Manager', 'ref' => '40303802', 'loc' => 'Los Angeles, CA', 'posted' => '2024-01-23', 'type' => 'Contract · 12+ months',
     'desc' => 'Project Manager, onsite in Los Angeles, CA for a 12+ month engagement.'],
    ['title' => 'Senior Oracle DBA', 'ref' => '40303801', 'loc' => 'Elk Grove, CA', 'posted' => '2024-01-23', 'type' => 'Contract · 24+ months',
     'desc' => 'Senior Oracle DBA for a 24+ month engagement in Elk Grove, CA.'],
    ['title' => 'Performance Tester', 'ref' => '40303800', 'loc' => 'McLean, VA', 'posted' => '2024-01-22', 'type' => 'W2 · 8+ years',
     'desc' => 'Performance Tester, W2 position based in McLean, VA. Eight or more years of performance testing experience required.'],
];

$JOB_TITLES = array_map(static fn (array $j): string => $j['title'], $JOBS);

$CAREER_INTRO = [
    'heading' => 'Why Arnex?',
    'body'    => [
        'Bright tech and design talent, global leaders in business, and cutting-edge start-ups are all brought together by us. Our expertise in technology enables us to pinpoint precisely where your abilities will be valued and how your career can develop.',
        'We go above and beyond to understand not only what you can offer to a business, but what they need to offer you. Through our consultative approach, we develop a better understanding of our candidates’ motivations, quirks, passions, and ideal workplaces. We’re not looking to offer you a job and move on, we’re determined to offer you THE job, and maintain a close relationship as your career partner throughout your ongoing journey.',
    ],
];

/* ---------------------------------------------------------------------------
 * Contact page
 * ------------------------------------------------------------------------ */

$SERVICE_OPTIONS = array_merge(
    array_map(static fn (array $c): string => plain($c['name']), $CAPABILITIES),
    ['Staffing & Recruitment', 'Something else']
);

$OFFICES = [
    ['label' => 'Princeton, NJ',  'note' => 'Head office',   'address' => SITE_ADDRESS,   'map' => SITE_MAP_QUERY],
    ['label' => 'Woodbridge, NJ', 'note' => 'Branch office', 'address' => SITE_ADDRESS_2, 'map' => '97 Main Street, Suite 209, Woodbridge, NJ 07095'],
];

$CONTACT_CHANNELS = [
    ['label' => 'Phone',         'icon' => 'fa-solid fa-phone',        'value' => SITE_PHONE,     'href' => 'tel:' . SITE_PHONE_LINK, 'note' => 'Mon – Fri, 9:00 – 18:00 ET'],
    ['label' => 'Email',         'icon' => 'fa-solid fa-envelope',     'value' => SITE_EMAIL,     'href' => 'mailto:' . SITE_EMAIL,   'note' => 'We reply within one business day'],
    ['label' => 'Head Office',   'icon' => 'fa-solid fa-location-dot', 'value' => SITE_ADDRESS,   'href' => 'https://maps.google.com/?q=' . rawurlencode(SITE_MAP_QUERY), 'note' => 'Princeton, New Jersey'],
    ['label' => 'Branch Office', 'icon' => 'fa-solid fa-building',     'value' => SITE_ADDRESS_2, 'href' => 'https://maps.google.com/?q=' . rawurlencode('97 Main Street, Suite 209, Woodbridge, NJ 07095'), 'note' => 'Woodbridge, New Jersey'],
];

$COOPERATION = [
    'heading' => 'Are you interested in Cooperation?',
    'button'  => 'Contact Now',
];
