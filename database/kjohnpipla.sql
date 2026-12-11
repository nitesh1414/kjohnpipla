-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Dec 10, 2026 at 05:55 AM
-- Server version: 12.3.4-MariaDB-log
-- PHP Version: 7.2.34

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `u784555160_kjohnpipla`
--

-- --------------------------------------------------------

--
-- Table structure for table `about`
--

CREATE TABLE `about` (
  `id` int(255) NOT NULL,
  `image` varchar(255) NOT NULL,
  `des1` text NOT NULL,
  `des2` text NOT NULL,
  `des3` text NOT NULL,
  `des4` text NOT NULL,
  `des5` text NOT NULL,
  `des6` text NOT NULL,
  `image1` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `academic`
--

CREATE TABLE `academic` (
  `id` int(255) NOT NULL,
  `Academic` varchar(255) NOT NULL,
  `month` varchar(255) NOT NULL,
  `school` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `admission`
--

CREATE TABLE `admission` (
  `id` int(11) NOT NULL,
  `description` longtext NOT NULL,
  `pdf` mediumtext NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `admission`
--

INSERT INTO `admission` (`id`, `description`, `pdf`) VALUES
(1, '<p><strong>Procedure for Admission</strong></p>\r\n\r\n<p>The students are admitted generally to Nursery / LKG and other class if there are vacancies. Before the official admission, the candidate has to register himself/herself in the prescribed registration form, which can be obtained from School office. The Admission Form should be carefully filled in and signed by the parents/guardian. While submitting the Admission forms back, the following documents must be enclosed.</p>\r\n\r\n<ol>\r\n	<li>The latest passport photograph.</li>\r\n	<li>The progress report of the school last attended in case of classes other than pre-primary.</li>\r\n	<li>Original Birth Certificate for class I st. &amp; below</li>\r\n	<li>Original Transfer Certificate for class II &amp; above.</li>\r\n	<li>Aadhar Card.</li>\r\n</ol>\r\n\r\n<h2 style=\"font-style:italic\"><strong><a href=\"https://app.neverskip.com/application/202122/kjpspi/form.php\">&nbsp;Apply For Online Admission</a></strong></h2>\r\n\r\n<p><strong>Important Information</strong></p>\r\n\r\n<table cellpadding=\"1\" cellspacing=\"1\">\r\n	<caption>&nbsp;</caption>\r\n	<tbody>\r\n		<tr>\r\n			<td>\r\n			<p><strong>a) Working Hours.</strong></p>\r\n\r\n			<p>Nursery to UKG</p>\r\n\r\n			<p>Std. Ito IV</p>\r\n\r\n			<p>Std V to X</p>\r\n\r\n			<p>Std XI to XII</p>\r\n			</td>\r\n			<td>\r\n			<p>&nbsp;</p>\r\n\r\n			<p>9.15 a.m. to 1.30 p.m.</p>\r\n\r\n			<p>9.30 a.m. to 2.50&nbsp;p.m.</p>\r\n\r\n			<p>8.00 a.m. to 1.20&nbsp;p.m.</p>\r\n\r\n			<p>9.15 a.m. to 4.30 p.m.</p>\r\n			</td>\r\n		</tr>\r\n		<tr>\r\n			<td colspan=\"2\">\r\n			<p><strong>b) School Uniform</strong></p>\r\n\r\n			<p>Every student is expected to attend the school in the prescribed school uniform so as to maintain&nbsp;decorum</p>\r\n			</td>\r\n		</tr>\r\n		<tr>\r\n			<td colspan=\"2\">\r\n			<p><strong>c) Fees</strong></p>\r\n\r\n			<p>As it is an unaided school, term &amp; monthly fees are collected.</p>\r\n\r\n			<p>Details of the fees Structure can be obtained from the school office.</p>\r\n\r\n			<p>&nbsp;</p>\r\n\r\n			<p>&nbsp;</p>\r\n			</td>\r\n		</tr>\r\n	</tbody>\r\n</table>\r\n\r\n<p><strong>Fees once paid are not refundable</strong></p>\r\n', '');

-- --------------------------------------------------------

--
-- Table structure for table `brothers_text`
--

CREATE TABLE `brothers_text` (
  `id` int(11) DEFAULT NULL,
  `description` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `brothers_text`
--

INSERT INTO `brothers_text` (`id`, `description`) VALUES
(1, '<p><strong>Director&#39;s&nbsp;Welcome,</strong></p>\r\n\r\n<p>The Montfort educational&nbsp;society was established in 2005&nbsp;with a view to impart holistic education to the&nbsp;people of Nagpur and particularly Saoner.â€‹ The founder DR. K.V. John and Co-founder&nbsp;Dr. Paul Varghese are two outstanding educationalists&nbsp;who are committed to providing quality education at affordable cost.&nbsp;</p>\r\n\r\n<p>The society&nbsp;evolved from a vision to spread the modern education to the inner part of India and&nbsp;to impart world class education to the local people. At K. John&#39;s we believe that a&nbsp;child is the&nbsp;product of hereditary&nbsp;and environment. If we provide conducive environment, any child can be improved and will be able to achieve his/her&nbsp;full potential. This is the reason why we do not&nbsp;just educate but train them to be leaders&nbsp;and prepare them to face the challenges of the future. Our teachers not only educate&nbsp;but also provide guidance&nbsp;and pastoral care to the students throughout&nbsp;their time here and after.&nbsp;</p>\r\n\r\n<p>K Johns&nbsp;&nbsp; always stands out from the rest, in its&nbsp;capacity to adapt to the challenges and changes that take&nbsp;place in the modern world of&nbsp;education. We are the only&nbsp;CBSE School&nbsp;in Saoner that could bring out outstanding results consecutively for the past 7 years.&nbsp;&nbsp;Our toppers have gained access to many prestigious&nbsp;educational institutions in the country and outside&nbsp;to pursue&nbsp;their&nbsp;academic and career ambitions. We ensure quality in our&nbsp;curriculum by constant training and supervision over the teachers and continuous evaluation of the student&rsquo;s performances. The students are also trained in co-curricular activities such as singing, dancing, art, sports, athletics and martial arts etc.</p>\r\n\r\n<p>We assure you&nbsp;that your children will receive quality education with&nbsp;parental care&nbsp;and guidance from day one of their term&nbsp; here and enjoy the journey of&nbsp; learning.â€‹</p>\r\n\r\n<h3><strong>Sincerely,</strong></h3>\r\n\r\n<h3><strong>Paul K.V.</strong></h3>\r\n');

-- --------------------------------------------------------

--
-- Table structure for table `certificate`
--

CREATE TABLE `certificate` (
  `id` int(11) NOT NULL,
  `school` varchar(255) NOT NULL,
  `certificates` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `chairman`
--

CREATE TABLE `chairman` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `image` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `committee-for-anti-sexual`
--

CREATE TABLE `committee-for-anti-sexual` (
  `id` int(11) NOT NULL,
  `key_name` longtext NOT NULL,
  `value` longtext NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `contact`
--

CREATE TABLE `contact` (
  `id` int(255) NOT NULL,
  `location` varchar(255) NOT NULL,
  `call_us` varchar(255) NOT NULL,
  `mail_us` varchar(255) NOT NULL,
  `opening_Time` varchar(255) NOT NULL,
  `school` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `contact1`
--

CREATE TABLE `contact1` (
  `id` int(255) NOT NULL,
  `location` varchar(255) NOT NULL,
  `call_us` varchar(255) NOT NULL,
  `mail_us` varchar(255) NOT NULL,
  `opening` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `footer_image`
--

CREATE TABLE `footer_image` (
  `id` int(11) NOT NULL,
  `image` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `footer_image`
--

INSERT INTO `footer_image` (`id`, `image`) VALUES
(1, 'building.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `founders`
--

CREATE TABLE `founders` (
  `id` int(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` longtext NOT NULL,
  `image` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `founders`
--

INSERT INTO `founders` (`id`, `name`, `description`, `image`) VALUES
(8, 'Dr. K. V. John', '<p>K. John Group of Schools was established with a vision that goes beyond just educating children but shaping them to be worthy citizens, who recognize their inner potentials and grow into the fullness of human being. &quot;Fully Human Fully Alive&quot; goes the saying. We endeavour to impart holistic education. It emphasizes on shaping character, nurturing individuality and recognizing and appreciating the talents of fellow being. The school stresses on the development of communication skills, leadership qualities, team work, time management skill, public speaking, stage performance &amp; tolerance etc. in order to shape them to be self supportive and independent in their life.</p>\r\n\r\n<h2><strong>Chairman &amp; Founder</strong></h2>\r\n\r\n<h2><strong>Dr. K. V. John</strong></h2>\r\n', 'Picsart_22-01-01_08-34-03-962.png');

-- --------------------------------------------------------

--
-- Table structure for table `founder_text`
--

CREATE TABLE `founder_text` (
  `id` int(255) NOT NULL,
  `description` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `founder_text`
--

INSERT INTO `founder_text` (`id`, `description`) VALUES
(1, '<p><strong><em>&ldquo;Where the vision is for one year cultivate flowers,</em></strong></p>\r\n\r\n<p><strong><em>Where the vision is for ten years cultivate trees,</em></strong></p>\r\n\r\n<p><strong><em>Where the vision is for generations cultivate children.&rdquo;</em></strong></p>\r\n');

-- --------------------------------------------------------

--
-- Table structure for table `gallery`
--

CREATE TABLE `gallery` (
  `id` int(255) NOT NULL,
  `school` varchar(255) NOT NULL,
  `album_name` int(255) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` varchar(255) NOT NULL,
  `image` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `gallery1`
--

CREATE TABLE `gallery1` (
  `id` int(255) NOT NULL,
  `image` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `home`
--

CREATE TABLE `home` (
  `id` int(255) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `image` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `home1`
--

CREATE TABLE `home1` (
  `id` int(255) NOT NULL,
  `school_title` varchar(255) NOT NULL,
  `school_imformation` varchar(255) NOT NULL,
  `image` varchar(255) NOT NULL,
  `school` int(255) NOT NULL,
  `our_school` longtext DEFAULT NULL,
  `our_impact` longtext NOT NULL,
  `get_involved` longtext NOT NULL,
  `vision` longtext NOT NULL,
  `ins_teachers` longtext NOT NULL,
  `exp_lead` longtext NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `home1`
--

INSERT INTO `home1` (`id`, `school_title`, `school_imformation`, `image`, `school`, `our_school`, `our_impact`, `get_involved`, `vision`, `ins_teachers`, `exp_lead`) VALUES
(1, '', '<p><strong>Education makes a door to bright future</strong></p>\r\n', '15571438691-penguins.jpg', 2, '<p>Learning is a treasure that will follow its owner everywhere.</p>\r\n\r\n<p>K. John Group of Schools was instituted with a vision that goes beyond just educating children but shaping them to be worthy citizens, with spiritual and social commitments, who recognize their inner potential and grow into the fullness of human beings.</p>\r\n', '<p>Our school set the seal on to refine the success and emotional well-being of students, teachers, and non-teaching staff. Children grow up in a safe environment that cares for his emotional needs.</p>\r\n', '<p><strong>Attend parent-teachers meeting</strong><br />\r\nIt is a great forum of discussion to discuss your child&rsquo;s progress. It is nothing but with positive involvement go along with the teachers to help your child face the world armed with knowledge.</p>\r\n\r\n<p><br />\r\n&nbsp;<strong>Volunteer your time</strong><br />\r\nOur belief is that &ldquo;Everyone has something to offer&rdquo;.This is beneficial for your child to get knowledge from parents about their work and experiences.</p>\r\n', '<p><strong>Our vision</strong></p>\r\n\r\n<p>The best education for all that enables them to live &amp; to lead.</p>\r\n\r\n<p><strong>Our mission</strong></p>\r\n\r\n<p>Recognize the divinity in every child and nurture it so that he/she grows as a fully developed human being in all its fullness. Impart&nbsp;education without any reservation or discrimination so that the child grows into adulthood undisturbed.</p>\r\n\r\n<p>K. JOHN PUBLIC SCHOOL (C.B.S.E.)</p>\r\n\r\n<p>A unit of The Montfort Educational Society</p>\r\n\r\n<p>A Dream comes true for the Eastern Nagpurians as the First Catholic Educational Institution in this part of the City has been set up to educate each one and scale the heights of excellence. K. John Public School, a unit of The Montfort Educational Society is a citadel of quality education.</p>\r\n\r\n<p>The renowned Educationist Dr. KV John&nbsp;Founder Principal of Montfort Senior Secondary School Nagpur gives vent to his innovative, New and Unique Educational Establishment namely&nbsp; K. John Public School, following CBSE curriculum in Assoli Village, Dighori (Kale) Post, Bhandara Road, Nagpur</p>\r\n\r\n<p>Education &amp; Upbringing of the Children have been a passion for this educationalist. Responding to the call of thousands of parents he gave his dedicated life again for the cause of Education by Establishing K. John Public School (CBSE).</p>\r\n\r\n<p>K. John Public School (CBSE) is a Christian Minority Institution. It is a co-education school following the norms and syllabi laid down by the Central Board of Secondary Education. The School encourages Co-curricular and extracurricular activities such as Literary and cultural, sports and games, dance,music &amp; karate as part of the regular class room.&nbsp;The School has well&nbsp;furnished classrooms, a well-equipped library, computer lab, large play ground, fully florished audio and visual room and best qualified and dedicated teachers. The school offers high-quality education at an affordable fee.</p>\r\n\r\n<p>Located at 13 Km. from Zero Miles on the Eastern corridors of Nagpur at Assoli on Bhandara Road, K John Public School provides an idyllic setting for the all round development of the child.</p>\r\n\r\n<p>K.John Public School, Nagpur is run by Montfort Educational Society. It is affiliated to CBSE by Aff.No.1130368. The medium of instruction is English. It runs classes from Nursery to class XI. It is a Day Cum Residential school.</p>\r\n\r\n<p>The society which has sole interest in the multifaceted development of the child has specially designed this spacious campus with full size Football court, a huge Cricket ground, Volleyball ground Basket Ball ground, Beautiful Gardens and Indoor facilities to play games like Table Tennis, Chess, etc. to foster the proper physical growth of the child.</p>\r\n\r\n<p>The school is equipped with multiple facilities. Well-equipped classrooms with advanced learning tools make the child benefit maximum from the teaching learning process. Well set Library with a large collection of books and internet facility make his learning perfect and up-to-date.</p>\r\n\r\n<p>Academics is given utmost importance English being the medium of instruction, children are encouraged to speak and converse in the same inside the campus. Instructions and teaching are fully in English. Regular tests and Examinations are conducted to check academic growth and progress.</p>\r\n', '', '<p>K. JOHN PUBLIC SCHOOL (C.B.S.E.)</p>\r\n\r\n<p>A unit of The Montfort Educational Society</p>\r\n\r\n<p>A Dream comes true for the Eastern Nagpurians as the First Catholic Educational Institution in this part of the City has been set up to educate each one and scale the heights of excellence. K. John Public School, a unit of The Montfort Educational Society is a citadel of quality education.</p>\r\n\r\n<p>The renowned Educationist Dr. KV John&nbsp;Founder Principal of Montfort Senior Secondary School Nagpur gives vent to his innovative, New and Unique Educational Establishment namely&nbsp; K. John Public School, following CBSE curriculum in K John Nagar, Pipla-Besa road Nagpur</p>\r\n\r\n<p>Education &amp; Upbringing of the Children have been a passion for this educationalist. Responding to the call of thousands of parents he gave his dedicated life again for the cause of Education by Establishing K. John Public School (CBSE).</p>\r\n\r\n<p>K. John Public School (CBSE) is a Christian Minority Institution. It is a co-education school following the norms and syllabus&nbsp;laid down by the Central Board of Secondary Education. The School encourages Co-curricular and extracurricular activities such as Literary and cultural, sports and games, dance, music &amp; karate as part of the regular class room.&nbsp;The School has well&nbsp;furnished classrooms, a well-equipped library, computer lab, large play ground, fully florished audio and visual room and best qualified and dedicated teachers. The school offers high-quality education at an affordable fee.</p>\r\n\r\n<p>Located at 13 Km. from Zero Miles on the Eastern corridors of Nagpur at Assoli on Bhandara Road, K John Public School provides an idyllic setting for the all round development of the child.</p>\r\n\r\n<p>K.John Public School, Nagpur is run by Montfort Educational Society. It is affiliated to CBSE by Aff.No.1130368. The medium of instruction is English. It runs classes from Nursery to class IX. It is a Day Cum Residential school.</p>\r\n\r\n<p>The society which has sole interest in the multifaceted development of the child has specially designed this spacious campus with full size Football court, a huge Cricket ground, Volleyball ground Basket Ball ground, Beautiful Gardens and Indoor facilities to play games like Table Tennis, Chess, etc. to foster the proper physical growth of the child.</p>\r\n\r\n<p>The school is equipped with multiple facilities. Well-equipped classrooms with advanced learning tools make the child benefit maximum from the teaching learning process. Well set Library with a large collection of books and internet facility make his learning perfect and up-to-date.</p>\r\n\r\n<p>Academics is given utmost importance English being the medium of instruction, children are encouraged to speak and converse in the same inside the campus. Instructions and teaching are fully in English. Regular tests and Examinations are conducted to check academic growth and progress.</p>\r\n');

-- --------------------------------------------------------

--
-- Table structure for table `home_slider`
--

CREATE TABLE `home_slider` (
  `id` int(11) NOT NULL,
  `img_path` text NOT NULL,
  `description` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `home_slider`
--

INSERT INTO `home_slider` (`id`, `img_path`, `description`) VALUES
(1, 'MixCollage-30-Jul-2024-10-25-AM-8935.jpg', ''),
(2, 'Slide2.JPG', ''),
(3, 'Presentation135653.jpg', ''),
(4, 'Presentationpp.jpg', ''),
(5, 'Slide1.JPG', ''),
(6, 'PREPRI.jpg', '');

-- --------------------------------------------------------

--
-- Table structure for table `infrastructure`
--

CREATE TABLE `infrastructure` (
  `id` int(255) NOT NULL,
  `name` text NOT NULL,
  `description` longtext NOT NULL,
  `image` mediumtext NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `infrastructure`
--

INSERT INTO `infrastructure` (`id`, `name`, `description`, `image`) VALUES
(2, '', '<p><a href=\"https://www.youtube.com/watch?v=PJ_hjMNEc_M\"><span style=\"color:#0563c1\">Glimpse of KJPS</span></a> Located at 8 km from Nagpur mile and 6 km from Nagpur International Airport on the Southern corridor of New Nagpur, opposite Ensure Metropark and amidst many upcoming new housing projects in Pipla on Besa road, K. John public School has a beautiful site of acres of plots order to develop into a well set CBSE school, It is being developed as one of the most sorts after schools of Nagpur.</p>\r\n\r\n<p>Dr. KV&nbsp;John, an eminent educationalist and founder and principal of many educational institutions like Montfort Sr. Sec School, Nagpur, K John Sr. Sec School Saoner, K . John public School Asoli, Nagpur, and Little Johnny&#39;s Kindergarten at many places is the man on the helm to make it a reality, K John public School, Pipla Nagpur will provide an idyllic setting for the all-round development of the child</p>\r\n\r\n<p>K.John public School, Pipla Nagpur is a Christian Minority Institution run by the Montfort Educational Society It is a co-education school recognized by the concerned authority and will be affiliated to the CBSE board as it reaches class X The Medium of instruction is English and it runs classes Nursery to V now and will grow gradually up to XII&nbsp;following CBSE Syllabus.</p>\r\n', '');

-- --------------------------------------------------------

--
-- Table structure for table `infrastructure_bk`
--

CREATE TABLE `infrastructure_bk` (
  `id` int(255) NOT NULL,
  `campus` longtext NOT NULL,
  `image` mediumtext NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `institude`
--

CREATE TABLE `institude` (
  `id` int(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `address` varchar(255) NOT NULL,
  `number` bigint(255) NOT NULL,
  `hm` varchar(255) NOT NULL,
  `year` varchar(255) NOT NULL,
  `aflno` varchar(255) NOT NULL,
  `aflyr` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `profile` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `institude`
--

INSERT INTO `institude` (`id`, `name`, `email`, `address`, `number`, `hm`, `year`, `aflno`, `aflyr`, `description`, `profile`) VALUES
(1, 'wardha', 'efgh@gmail.com', '22 shri kali kripa, c/o ravindra bhoyar, avadut nagar,lane no.1 near amar nagar, nagpur maharashtra', 7667676786, 'kcnsdknsdf', '1989', '123456', '30-4-2018', '<p>sdfdsvdsfvdvxcv</p>\r\n', '2810_Jellyfish.jpg'),
(2, 'katol', 'efgh@gmail.com', '22 shri kali kripa, c/o ravindra bhoyar, avadut nagar,lane no.1 near amar nagar, nagpur maharashtra', 7667676786, 'efgh', '1992', '123456', '30-4-2018', '<p>DXASDXASDASD</p>\r\n', '15490_Koala.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `kjohn_aim`
--

CREATE TABLE `kjohn_aim` (
  `id` int(255) NOT NULL,
  `description` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `kjohn_aim`
--

INSERT INTO `kjohn_aim` (`id`, `description`) VALUES
(1, '<p><strong>Learning at the K John Public School</strong></p>\r\n\r\n<p>Learning never exhausts the mind. Our mind is a curious organ that ardors for knowledge. We embrace enriched learning to intensify our knowledge.</p>\r\n\r\n<p>The aim of education at K. John Public School is the all-around development and intrinsic growth of the child&#39;s physical, mental, social, psychological, and spiritual. Currently, when social consciousness is very much burdened, we train the children so that they in their turn play a vital role in bringing about the desired changes for the betterment of our society.</p>\r\n\r\n<p>The world of today is changing at a pace never seen before in the history of the human race.<br />\r\nEducation faces a world of unrestrained competitiveness reflected in individualism, consumerism, and success at all costs. There is an intensified cognizance of the mass media and social media on the attitude and perception of people and cultures.<br />\r\nTo create a conducive environment in our school for better education, all the members of the school community, the management, staff, students, and the parents are collectively responsible.<br />\r\nThe school has well-qualified, trained, dedicated, and committed staff. The school campus is located in perfect surroundings, free from pollution and disturbances, quite favourable for the complete development of the child.</p>\r\n\r\n<p><strong>Value Education</strong></p>\r\n\r\n<p>Strong values are guiding lights in achieving our mission. Our school is instrumental in instilling values in children.</p>\r\n\r\n<p>Students spend most of their in the school. Therefore, it affects him greatly. The school emphasizes on values through interacton with teachers and fellow mates. School is the complementary part of the home from the moment child enters the school. Children learn respect, kindness and dealing with the utmost politeness. All these shape his/her behaviour and relationships.</p>\r\n\r\n<p>The School is a centre in which a specific concept of the World of man and of history is developed and conveyed. It&#39;s also a place of integral formation of persons by means of systematic and critical assimilation of culture. The process takes place in the form of personal contacts and commitments which consider absolute values in a life context and seek to insert them into a life framework</p>\r\n\r\n<p>&nbsp;</p>\r\n\r\n<p>The School strives to draw out the ethical dimension for the precise purpose of arousing the individual&#39;s inner spiritual dynamics and to aid him/her in achieving that moral freedom which compliments the psychological freedom</p>\r\n\r\n<p>All values, human and spiritual, especially those elucidated by the great Religious leaders and Indian thinkers, shall&nbsp;find their echo in the content and methodology of the teaching-learning process and experiences.</p>\r\n\r\n<p>EDUCATION -&quot; A Humanistic issue, towards an Integrated Self.&quot;</p>\r\n\r\n<p>Education serves as a catalyst in the perpetuation of culture, offering new alternatives and bringing about social change. Education can best achieve the goals of self-realization, concerted action, and social recreation.</p>\r\n\r\n<p>To face these humanistic issues and to build the students into integrated beings, the home, the school, and the society assume a vital role. These complex forces have varied positive and negative influences in the student&#39;s life and their progress toward an Integrated Self. It is for us as educationists, parents, and responsible citizens to neutralize the detrimental influences of societal factors and harmonize the impact of positive influences through education which in turn would contribute to the development of an integrated self.</p>\r\n');

-- --------------------------------------------------------

--
-- Table structure for table `library`
--

CREATE TABLE `library` (
  `id` int(255) NOT NULL,
  `Library_facilities` varchar(255) NOT NULL,
  `sq_mtrs` varchar(255) NOT NULL,
  `school` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `login`
--

CREATE TABLE `login` (
  `id` int(255) NOT NULL,
  `username` varchar(255) NOT NULL,
  `Password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `login`
--

INSERT INTO `login` (`id`, `username`, `Password`) VALUES
(1, 'adminkjps', 'Kjps@Admin');

-- --------------------------------------------------------

--
-- Table structure for table `managing_committee_text`
--

CREATE TABLE `managing_committee_text` (
  `id` int(255) NOT NULL,
  `description` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `managing_committee_text`
--

INSERT INTO `managing_committee_text` (`id`, `description`) VALUES
(1, '<p>Updating Text now5</p>\r\n');

-- --------------------------------------------------------

--
-- Table structure for table `mandatory_disclosure`
--

CREATE TABLE `mandatory_disclosure` (
  `id` int(11) NOT NULL,
  `name` longtext NOT NULL,
  `file_name` longtext NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `mandatory_disclosure`
--

INSERT INTO `mandatory_disclosure` (`id`, `name`, `file_name`) VALUES
(2, 'Society Registration Certificate', 'Society Registration Certificate.pdf'),
(3, 'NOC', 'NOC.pdf'),
(4, 'RTE Recognition Certificate', 'Recognition certificate.pdf'),
(5, 'Building Safety Certificate', 'Building Safety Certificate001.pdf'),
(6, 'Fire Safety Certificate', 'Fire fitness certificate.pdf'),
(7, 'Water and Sanitation Certificate', 'Sanitation Certificate002.pdf'),
(8, 'List Of PTA', 'PTA 2025001.pdf'),
(9, 'Fees Structure', 'Fee -1003_merged.pdf'),
(10, 'Annual Academic Calender', 'Year Plan1001_merged.pdf'),
(11, 'SMC', 'SMC001.pdf'),
(12, 'Self Certification', 'Self certification.pdf'),
(13, 'Mandatory Public Disclosure', 'Mandatory Disclosure Details _ SARAS 6.0.pdf'),
(14, 'Land Certificate', 'Land Certificate.pdf'),
(15, 'Self Affidavit', 'Self affidavit.pdf');

-- --------------------------------------------------------

--
-- Table structure for table `member`
--

CREATE TABLE `member` (
  `id` int(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `image` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `mes_brothers`
--

CREATE TABLE `mes_brothers` (
  `id` int(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `image` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `nonteach`
--

CREATE TABLE `nonteach` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `lastname` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `type` varchar(255) NOT NULL,
  `school` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `offer`
--

CREATE TABLE `offer` (
  `id` int(3) NOT NULL,
  `main_title` varchar(255) NOT NULL,
  `main_desc` text NOT NULL,
  `title1` varchar(255) NOT NULL,
  `title1_desc` mediumtext NOT NULL,
  `title2` varchar(255) NOT NULL,
  `title2_desc` mediumtext NOT NULL,
  `title3` varchar(255) NOT NULL,
  `title3_desc` mediumtext NOT NULL,
  `title4` varchar(255) NOT NULL,
  `title4_desc` mediumtext NOT NULL,
  `title5` varchar(255) NOT NULL,
  `title5_desc` mediumtext NOT NULL,
  `title6` varchar(255) NOT NULL,
  `title6_desc` mediumtext NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `offer`
--

INSERT INTO `offer` (`id`, `main_title`, `main_desc`, `title1`, `title1_desc`, `title2`, `title2_desc`, `title3`, `title3_desc`, `title4`, `title4_desc`, `title5`, `title5_desc`, `title6`, `title6_desc`) VALUES
(1, 'Why KJohn?', 'K john public school is a community of learners including students, parents and staff who are dedicated to creating an academically rigorous, culturally caring and inclusive learning environment.', 'Safety First', 'Proper sanitization and social distancing  are been taken care of ', 'Regular Classes', 'Online classes are being made availabe for the students.', 'Reward', 'The students are being awarded for the achivements and skills.', 'Teaching staff', 'Our school has the best of teachers for the best we can give.', 'Creative Lessons', 'Our school helpsevery students to work on there skills give there best', 'Sports Facilities', 'Sports acitvity are being organised at national ,interschool level ');

-- --------------------------------------------------------

--
-- Table structure for table `principle`
--

CREATE TABLE `principle` (
  `id` int(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `des2` longtext NOT NULL,
  `image` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `principle`
--

INSERT INTO `principle` (`id`, `name`, `des2`, `image`) VALUES
(1, '', '', '');

-- --------------------------------------------------------

--
-- Table structure for table `professional`
--

CREATE TABLE `professional` (
  `id` int(255) NOT NULL,
  `des1` varchar(255) NOT NULL,
  `des2` varchar(255) NOT NULL,
  `des3` varchar(255) NOT NULL,
  `des4` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `pta`
--

CREATE TABLE `pta` (
  `id` int(255) NOT NULL,
  `description` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `pta`
--

INSERT INTO `pta` (`id`, `description`) VALUES
(1, '');

-- --------------------------------------------------------

--
-- Table structure for table `recent_events`
--

CREATE TABLE `recent_events` (
  `id` int(11) NOT NULL,
  `headline` text NOT NULL,
  `description` mediumtext NOT NULL,
  `image` varchar(255) NOT NULL,
  `date` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `recent_news`
--

CREATE TABLE `recent_news` (
  `id` int(11) NOT NULL,
  `headline` text NOT NULL,
  `description` mediumtext NOT NULL,
  `image` varchar(255) NOT NULL,
  `date` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `school_fees_structure`
--

CREATE TABLE `school_fees_structure` (
  `id` int(11) NOT NULL,
  `name` mediumtext NOT NULL,
  `file_name` mediumtext NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `school_incharge`
--

CREATE TABLE `school_incharge` (
  `id` int(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `des2` longtext NOT NULL,
  `image` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `school_incharge`
--

INSERT INTO `school_incharge` (`id`, `name`, `des2`, `image`) VALUES
(1, '', '', '');

-- --------------------------------------------------------

--
-- Table structure for table `school_info`
--

CREATE TABLE `school_info` (
  `id` int(255) NOT NULL,
  `school_name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `address` varchar(255) NOT NULL,
  `year` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `profile` varchar(255) NOT NULL,
  `mobile1` varchar(20) NOT NULL,
  `mobile2` varchar(20) NOT NULL,
  `landline1` varchar(20) NOT NULL,
  `landline2` varchar(20) NOT NULL,
  `fax` varchar(20) NOT NULL,
  `googlemaplocation` text NOT NULL,
  `site_logo` varchar(255) NOT NULL,
  `certified_teachers` int(10) NOT NULL,
  `successfull_kids` int(10) NOT NULL,
  `happy_parents` int(10) NOT NULL,
  `awards_won` int(3) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `school_info`
--

INSERT INTO `school_info` (`id`, `school_name`, `email`, `address`, `year`, `description`, `profile`, `mobile1`, `mobile2`, `landline1`, `landline2`, `fax`, `googlemaplocation`, `site_logo`, `certified_teachers`, `successfull_kids`, `happy_parents`, `awards_won`) VALUES
(1, 'K John Public School, Pipla (CBSE)', 'kjpspipla@gmail.com', 'K John Public School,\r\nPipla, Besa Road, Nagpur - 440034\r\n\r\n\r\n', '2019', '', 'K john public1', '7447422672', '8806060672', '', '', '', '123456', 'kjps_logo.png', 50, 1600, 1600, 250);

-- --------------------------------------------------------

--
-- Table structure for table `school_managing_committee`
--

CREATE TABLE `school_managing_committee` (
  `id` int(11) NOT NULL,
  `member_name` varchar(255) NOT NULL,
  `father_spouse_name` varchar(255) NOT NULL,
  `designation` varchar(255) NOT NULL,
  `occupation` varchar(255) NOT NULL,
  `res_address` mediumtext NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `school_particular`
--

CREATE TABLE `school_particular` (
  `id` int(11) NOT NULL,
  `Key` longtext NOT NULL,
  `value` longtext NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `school_particular`
--

INSERT INTO `school_particular` (`id`, `Key`, `value`) VALUES
(1, '', '<p>The montfort education society&nbsp;</p>\r\n\r\n<p>Redg no. MH-87/06, MH-22011(N)</p>\r\n\r\n<p>&nbsp;</p>\r\n<p><strong>Provisional</strong><br />\r\n<strong>1130368</strong><br />\r\n<strong>2012&nbsp;</strong><br />\r\n<strong>2025</strong></p>');

-- --------------------------------------------------------

--
-- Table structure for table `staff_list`
--

CREATE TABLE `staff_list` (
  `id` int(11) NOT NULL,
  `teacher_name` varchar(255) NOT NULL,
  `qualification` varchar(255) NOT NULL,
  `trained_untrained` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `staff_list`
--

INSERT INTO `staff_list` (`id`, `teacher_name`, `qualification`, `trained_untrained`) VALUES
(1, 'Dr. K.V. John ', 'M.A, M Ed, Ph.d', 'Trained'),
(2, 'Mangala Khaiwale', 'M.A , B. Ed', 'Trained'),
(3, 'Cristina Dasarwar', 'B.Com , D. Ed', 'Trained'),
(6, 'Poonam Chauragade', 'M.Sc B.Ed ', 'Trained'),
(9, 'Harsha Bhaisare', 'M.A (ENG), B.Ed', 'Trained'),
(10, 'Deepa Anil ', 'B.A (ECO), Montessori', 'Trained'),
(11, 'Mithun Mendhe', 'B.Com, B. P. E', 'Trained'),
(12, 'Satish Maske', '12th , B.P.E', 'Trained'),
(13, 'Rekha Shriwas', 'B.A , B. Ed', 'Trained'),
(14, 'Cristina Francis', 'B.Com , D. Ed', 'Trained'),
(17, 'Rashmi Shete', 'Diploma In Electronics and Kathak Dance 3rd Exam', 'Trained'),
(20, 'Pranali Mutkule ', 'B.Sc (Computer Technlogy)', 'Trained'),
(22, 'Nishigandha aaday', 'M.B.A , B.ed', 'Trained'),
(23, 'Priyanka adgube', 'M.sc , B.ed', 'Trained'),
(24, 'Sonal Borkute', 'M.A , M.ed', 'Trained'),
(26, 'Amol Yerpude', 'M.Com , B.ed', 'Trained'),
(28, 'Shweta Charles', 'M.A (Eng)', 'Trained'),
(29, 'Monika Dhoke', 'B.A , B.ed', 'Trained'),
(30, 'Suraj Chaudhary', 'B.A , B.ed', 'Trained'),
(31, 'Pooja Moraskar', 'M.Sc , B.ed', 'Trained'),
(32, 'Jayshree Maske', 'B.Com', ''),
(33, 'Ayushi Geed', 'B.A , B.ed', 'Trained'),
(35, 'Yogita Hatwar', 'Ph.d ,M.Sc, B.ed', 'Trained'),
(36, 'Bhawna Moraskar', 'M.Sc , B.ed', ''),
(37, 'Kalyani Pimplapure', 'M.Sc , B.ed', 'Trained'),
(38, 'Pranjali Mokasare', 'B.Sc, B.ed', 'Trained'),
(39, 'Praveena Khirad', 'M.A , B.ed', 'Trained'),
(40, 'Geetanjali Jangid', 'B.Com , B.ed', 'Trained'),
(41, 'Praveen Kapkar', 'M.Sc', 'Trained'),
(42, 'Santosh Madne', 'M.Sc ', 'Trained'),
(43, 'Martin Samuel', 'M.A , B.ed', 'Trained'),
(44, 'Leo George', 'M.Sc ', 'Trained'),
(45, 'Megha Pande', 'M.Sc , B.ed', 'Trained'),
(46, 'Nazia Khan', 'B.Sc , B.ed', 'Trained'),
(47, 'Vaishali Mankar', 'B.A , D.T.ed', 'Trained'),
(48, 'Aradhana Dodke', 'M.A ', 'Trained'),
(49, 'Pranay Bhagat', 'B.Com, B.Ped', 'Trained'),
(50, 'Gayatri Bhagat', 'M.Sc', 'Trained'),
(51, 'Priya Kushram', 'B.A , B.ed', 'Trained'),
(52, 'Monika Mohanapure', 'M.Sc ,M.Tech', 'Trained'),
(53, 'Monika Ujjainkar', 'M.Sc , B.ed', 'Trained'),
(54, 'Shital Francis', 'D.ed', 'Trained'),
(55, 'Ekta Raut', 'B.E', 'Trained'),
(56, 'Vaishnavi Maske', 'M.A , B.ed', 'Trained'),
(57, 'Bhagyashree Tichkule', 'M.Com , B.ed', 'Trained'),
(58, 'Jeanette Anthony', 'B.A , D.ed', 'Trained'),
(59, 'Shirin Syed', 'M.Sc , B.ed', 'Trained'),
(60, 'Akanksha Khobragade', 'M.A , B.ed', 'Trained'),
(61, 'Dolly Mathew', 'B.A ', 'Trained'),
(62, 'RITA BHADADE', 'B.Sc , M.A, B.ed', 'Trained');

-- --------------------------------------------------------

--
-- Table structure for table `staff_member`
--

CREATE TABLE `staff_member` (
  `id` int(255) NOT NULL,
  `first_name` varchar(255) NOT NULL,
  `last_name` varchar(255) NOT NULL,
  `mail` varchar(255) NOT NULL,
  `type` varchar(255) NOT NULL,
  `school` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `staff_member`
--

INSERT INTO `staff_member` (`id`, `first_name`, `last_name`, `mail`, `type`, `school`) VALUES
(1, 'sadcasd', 'asdads', 'kcnasknkasd', 'PGT', '1'),
(2, 'sneha', 'thakre', 'kcnasknkasd', 'NTT', '2');

-- --------------------------------------------------------

--
-- Table structure for table `tblalbum`
--

CREATE TABLE `tblalbum` (
  `albumID` int(11) NOT NULL,
  `albumName` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `tblalbum`
--

INSERT INTO `tblalbum` (`albumID`, `albumName`) VALUES
(3, 'Yoga Day 2024'),
(5, 'Van Mohatsav 2024'),
(7, 'Investiture Ceremony 2024'),
(8, 'Independence day celebration'),
(9, 'Janmashtami Celebration'),
(10, 'Teachers Day Celebration'),
(11, 'childrens day celebration'),
(12, 'CHRISTMAS CELEBRATION');

-- --------------------------------------------------------

--
-- Table structure for table `tblimages`
--

CREATE TABLE `tblimages` (
  `imgID` int(11) NOT NULL,
  `albumID` int(11) NOT NULL,
  `imgPath` varchar(255) NOT NULL,
  `title` varchar(255) NOT NULL,
  `desc` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `tblimages`
--

INSERT INTO `tblimages` (`imgID`, `albumID`, `imgPath`, `title`, `desc`) VALUES
(64, 2, 'annual-function/annual1.jpg', '', ''),
(65, 2, 'annual-function/annual2.jpg', '', ''),
(66, 2, 'annual-function/annual3.jpg', '', ''),
(67, 3, 'yoga-day-2024/yoga day 5.jpeg', '', ''),
(68, 3, 'yoga-day-2024/yoga day 4.jpeg', '', ''),
(69, 3, 'yoga-day-2024/yoga day 3.jpeg', '', ''),
(70, 3, 'yoga-day-2024/yoga day 2.jpeg', '', ''),
(71, 3, 'yoga-day-2024/yoga day 1.jpeg', '', ''),
(77, 5, 'van-mohatsav-2024/WhatsApp Image 2024-07-06 at 15.20.08.jpeg', ' ', ' '),
(78, 5, 'van-mohatsav-2024/WhatsApp Image 2024-07-06 at 15.20.05.jpeg', ' ', ' '),
(79, 5, 'van-mohatsav-2024/WhatsApp Image 2024-07-06 at 15.20.04.jpeg', ' ', ' '),
(80, 5, 'van-mohatsav-2024/WhatsApp Image 2024-07-06 at 15.20.03 (1).jpeg', ' ', ' '),
(81, 5, 'van-mohatsav-2024/WhatsApp Image 2024-07-06 at 15.20.03.jpeg', ' ', ' '),
(82, 5, 'van-mohatsav-2024/WhatsApp Image 2024-07-06 at 15.20.00.jpeg', ' ', ' '),
(83, 5, 'van-mohatsav-2024/WhatsApp Image 2024-07-06 at 15.19.59.jpeg', ' ', ' '),
(84, 5, 'van-mohatsav-2024/WhatsApp Image 2024-07-06 at 15.19.58.jpeg', ' ', ' '),
(85, 5, 'van-mohatsav-2024/WhatsApp Image 2024-07-06 at 15.19.57.jpeg', ' ', ' '),
(86, 5, 'van-mohatsav-2024/WhatsApp Image 2024-07-06 at 15.19.53.jpeg', ' ', ' '),
(104, 7, 'investiture-ceremony-2024/image (1).jpeg', ' ', ' '),
(105, 7, 'investiture-ceremony-2024/image (2).jpeg', ' ', ' '),
(106, 7, 'investiture-ceremony-2024/image (3).jpeg', ' ', ' '),
(107, 7, 'investiture-ceremony-2024/image (4).jpeg', ' ', ' '),
(108, 7, 'investiture-ceremony-2024/image (5).jpeg', ' ', ' '),
(109, 7, 'investiture-ceremony-2024/image (6).jpeg', ' ', ' '),
(110, 7, 'investiture-ceremony-2024/image (7).jpeg', ' ', ' '),
(111, 7, 'investiture-ceremony-2024/image (8).jpeg', ' ', ' '),
(112, 7, 'investiture-ceremony-2024/image (9).jpeg', ' ', ' '),
(113, 7, 'investiture-ceremony-2024/image (10).jpeg', ' ', ' '),
(114, 7, 'investiture-ceremony-2024/image (11).jpeg', ' ', ' '),
(115, 8, 'independence-day-celebration/MixCollage-16-Aug-2024-11-02-AM-2056.jpg', ' ', ' '),
(116, 8, 'independence-day-celebration/MixCollage-16-Aug-2024-11-08-AM-4256.jpg', ' ', ' '),
(117, 8, 'independence-day-celebration/MixCollage-16-Aug-2024-11-15-AM-4422.jpg', ' ', ' '),
(118, 8, 'independence-day-celebration/MixCollage-16-Aug-2024-11-19-AM-776.jpg', ' ', ' '),
(119, 8, 'independence-day-celebration/MixCollage-16-Aug-2024-11-27-AM-7302.jpg', ' ', ' '),
(120, 8, 'independence-day-celebration/MixCollage-17-Aug-2024-10-37-AM-9591.jpg', ' ', ' '),
(121, 8, 'independence-day-celebration/MixCollage-17-Aug-2024-10-42-AM-2597.jpg', ' ', ' '),
(122, 8, 'independence-day-celebration/MixCollage-17-Aug-2024-10-46-AM-4233.jpg', ' ', ' '),
(123, 8, 'independence-day-celebration/MixCollage-16-Aug-2024-11-02-AM-2056.jpg', ' ', ' '),
(124, 8, 'independence-day-celebration/MixCollage-16-Aug-2024-11-08-AM-4256.jpg', ' ', ' '),
(125, 8, 'independence-day-celebration/MixCollage-16-Aug-2024-11-15-AM-4422.jpg', ' ', ' '),
(126, 8, 'independence-day-celebration/MixCollage-16-Aug-2024-11-19-AM-776.jpg', ' ', ' '),
(127, 8, 'independence-day-celebration/MixCollage-16-Aug-2024-11-27-AM-7302.jpg', ' ', ' '),
(128, 8, 'independence-day-celebration/MixCollage-17-Aug-2024-10-37-AM-9591.jpg', ' ', ' '),
(129, 8, 'independence-day-celebration/MixCollage-17-Aug-2024-10-42-AM-2597.jpg', ' ', ' '),
(130, 8, 'independence-day-celebration/MixCollage-17-Aug-2024-10-46-AM-4233.jpg', ' ', ' '),
(131, 8, 'independence-day-celebration/final-image (1).jpg', ' ', ' '),
(132, 8, 'independence-day-celebration/final-image.jpg', ' ', ' '),
(133, 8, 'independence-day-celebration/MixCollage-16-Aug-2024-11-08-AM-4256.jpg', ' ', ' '),
(134, 8, 'independence-day-celebration/MixCollage-16-Aug-2024-11-15-AM-4422.jpg', ' ', ' '),
(135, 8, 'independence-day-celebration/MixCollage-16-Aug-2024-11-19-AM-776.jpg', ' ', ' '),
(136, 8, 'independence-day-celebration/MixCollage-16-Aug-2024-11-27-AM-7302.jpg', ' ', ' '),
(137, 8, 'independence-day-celebration/MixCollage-17-Aug-2024-10-37-AM-9591.jpg', ' ', ' '),
(138, 8, 'independence-day-celebration/MixCollage-17-Aug-2024-10-42-AM-2597.jpg', ' ', ' '),
(139, 8, 'independence-day-celebration/MixCollage-17-Aug-2024-10-46-AM-4233.jpg', ' ', ' '),
(140, 9, 'janmashtami-celebration/COLLAGE.jpeg', ' ', ' '),
(141, 9, 'janmashtami-celebration/MixCollage-27-Aug-2024-.jpg', ' ', ' '),
(142, 9, 'janmashtami-celebration/MixCollage-27-Aug-2024-01-13-PM-9477.jpg', ' ', ' '),
(143, 9, 'janmashtami-celebration/MixCollage-27-Aug-2024-01-22-PM-1469.jpg', ' ', ' '),
(144, 9, 'janmashtami-celebration/MixCollage-27-Aug-2024-12-46-PM-6925.jpg', ' ', ' '),
(145, 9, 'janmashtami-celebration/MixCollage-27-Aug-2024-12-54-PM-324.jpg', ' ', ' '),
(146, 9, 'janmashtami-celebration/MixCollage-28-Aug-2024-02-58-PM-8987.jpg', ' ', ' '),
(147, 9, 'janmashtami-celebration/MixCollage-29-Aug-2024-02-55-PM-441.jpg', ' ', ' '),
(148, 10, 'teachers-day-celebration/IMG_7136.JPG', ' ', ' '),
(149, 10, 'teachers-day-celebration/IMG_6979.JPG', ' ', ' '),
(150, 10, 'teachers-day-celebration/IMG_6994.JPG', ' ', ' '),
(151, 10, 'teachers-day-celebration/IMG_6997.JPG', ' ', ' '),
(152, 10, 'teachers-day-celebration/IMG_7050.JPG', ' ', ' '),
(153, 10, 'teachers-day-celebration/IMG_7077.JPG', ' ', ' '),
(154, 10, 'teachers-day-celebration/IMG_7126.JPG', ' ', ' '),
(155, 11, 'childrens-day-celebration/MixCollage-16-Nov-2024-01-31-PM-1731.jpg', ' ', ' '),
(156, 11, 'childrens-day-celebration/MixCollage-16-Nov-2024-09-05-AM-1122.jpg', ' ', ' '),
(157, 11, 'childrens-day-celebration/MixCollage-16-Nov-2024-09-18-AM-4168.jpg', ' ', ' '),
(158, 11, 'childrens-day-celebration/MixCollage-16-Nov-2024-09-32-AM-7692.jpg', ' ', ' '),
(159, 11, 'childrens-day-celebration/MixCollage-16-Nov-2024-09-48-AM-7323.jpg', ' ', ' '),
(160, 11, 'childrens-day-celebration/MixCollage-16-Nov-2024-10-23-AM-7041.jpg', ' ', ' '),
(161, 11, 'childrens-day-celebration/MixCollage-16-Nov-2024-10-28-AM-1435.jpg', ' ', ' '),
(162, 11, 'childrens-day-celebration/MixCollage-16-Nov-2024-10-44-AM-4867.jpg', ' ', ' '),
(163, 11, 'childrens-day-celebration/MixCollage-16-Nov-2024-10-58-AM-7556.jpg', ' ', ' '),
(164, 11, 'childrens-day-celebration/MixCollage-16-Nov-2024-11-06-AM-4183.jpg', ' ', ' '),
(165, 11, 'childrens-day-celebration/MixCollage-16-Nov-2024-11-09-AM-4164.jpg', ' ', ' '),
(166, 11, 'childrens-day-celebration/MixCollage-16-Nov-2024-11-35-AM-5101.jpg', ' ', ' '),
(167, 11, 'childrens-day-celebration/MixCollage-16-Nov-2024-11-45-AM-8949.jpg', ' ', ' '),
(168, 12, 'christmas-celebration/IMG_8565.JPG', ' ', ' '),
(169, 12, 'christmas-celebration/IMG_8583.JPG', ' ', ' '),
(170, 12, 'christmas-celebration/IMG_8632.JPG', ' ', ' '),
(171, 12, 'christmas-celebration/IMG_8654.JPG', ' ', ' '),
(172, 12, 'christmas-celebration/WhatsApp Image 2024-12-27 at 11.45.33 (1).jpeg', ' ', ' ');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_onlinereg`
--

CREATE TABLE `tbl_onlinereg` (
  `regid` int(11) NOT NULL,
  `intname` varchar(255) NOT NULL,
  `moe` varchar(255) NOT NULL,
  `studentname` varchar(255) NOT NULL,
  `gender` varchar(10) NOT NULL,
  `fathername` varchar(255) NOT NULL,
  `fatherq` varchar(255) NOT NULL,
  `fathero` varchar(255) NOT NULL,
  `mothername` varchar(255) NOT NULL,
  `motherq` varchar(255) NOT NULL,
  `mothero` varchar(255) NOT NULL,
  `dob` date NOT NULL,
  `class` varchar(10) NOT NULL,
  `psname` varchar(255) NOT NULL,
  `psaddr` varchar(255) NOT NULL,
  `reason` varchar(255) NOT NULL,
  `ctnno` varchar(255) NOT NULL,
  `wctno` varchar(255) NOT NULL,
  `emailid` varchar(255) NOT NULL,
  `addr1` varchar(255) NOT NULL,
  `addr2` varchar(255) NOT NULL,
  `bstop` varchar(255) NOT NULL,
  `quries` text NOT NULL,
  `status` enum('open','attended','admitted','close') NOT NULL DEFAULT 'open',
  `remark` text NOT NULL,
  `regyear` varchar(255) NOT NULL,
  `dor` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `tbl_onlinereg`
--

INSERT INTO `tbl_onlinereg` (`regid`, `intname`, `moe`, `studentname`, `gender`, `fathername`, `fatherq`, `fathero`, `mothername`, `motherq`, `mothero`, `dob`, `class`, `psname`, `psaddr`, `reason`, `ctnno`, `wctno`, `emailid`, `addr1`, `addr2`, `bstop`, `quries`, `status`, `remark`, `regyear`, `dor`) VALUES
(2, 'K John Public School Sr. Secondary Asoli Nagpur', 'DAY SCHOLAR', 'Samrat Choudhary', 'Male', 'Amit Choudhary', 'MBA ', 'Service', 'Shweta Choudhary', 'MSc', 'House Wife', '2016-04-08', 'KG-II', 'Play Home Heights Public School', 'Saddu Raipur', 'Transfer to Nagpur', '8349090032', '8349090032', 'amitschoudhary@gmail.com', 'B 203 Pyramid Blossom', 'Besa Pipla Road', 'Pyramid Blossom Besa Pipla Road', 'I want to admit my son to UKG in your school.', 'open', 'no remark', '2324', NULL),
(3, 'K John Public School Sr. Secondary Asoli Nagpur', 'DAY SCHOLAR', 'ARSHIYA FAREEN PATHAN ', 'Female', 'AYYAJ KHAN PATHAN ', 'M.A.ENGLISH ', 'SERVICE ', 'SHAHENAJ BEGAM PATHAN ', 'H.S.C', 'HOUSE MANAGER ', '2010-06-15', 'STD-8', 'ST.XAVIERS HIGH SCHOOL ', 'WARDHMAN NAGAR NAGPUR ', 'NO STUDIOUS ATMOSPHERE ', '9823655077', '9823655077', 'ayaz.h.pathan@gmail.com', 'FLAT NO -202, SUMIT APPT ', 'B/H- GOSWAMI DAIRY ', 'KHARBI CHOWK NAGPUR ', 'I AM SEARCHING BEST SCHOOL FOR MY BOTH DAUTERS. ', 'open', 'no remark', '2324', NULL),
(4, 'K John Public School Pipla-Besa', 'DAY SCHOLAR', 'KAUSHIK RITESH YESKAR', 'Male', 'RITESH ASHOK YESKAR', 'M.COM', 'PRIVATE JOB', 'DURGA RITESH YESKAR', 'SSC', 'HOUSEWIFE', '2019-04-12', 'KG-I', 'PACIFIC PUBLIC SCHOOL', 'MHALAGI NAGAR SQUARE, NAGPUR', 'THIS IS ONLY PLAY SCHOOL', '7263888255', '7263888255', 'riteshyeskar.yeskar7@gmail.com', '43/A', 'NEW PRERNA NAGAR, NEW NARSALA ROAD, NAGPUR', 'MHALAGI NAGAR SQUARE, NAGPUR', '', 'open', 'no remark', '2324', NULL),
(5, 'K John Public School Sr. Secondary Asoli Nagpur', 'DAY SCHOLAR', 'ABHYANG PARAG UMREDKAR', 'Male', 'PARAG DHANRAJ UMREDKAR', 'B.COM', 'SERVICE PRIVATE', 'SNEHAL PARAG UMREDKAR', 'B.COM,DED', 'TEACHER', '2020-01-18', 'NURSARY', 'SAI DYANJYOT CONVENT', 'SANTOSHI NAGAR NAGPUR', 'PLAYING SCHOOL', '9623574428', '-9623574428', 'paragumredkar@rediffmail.com', 'PLOT NO.36', 'DHANGAWALI NAGAR HUDKESHWAR ROAD NAGPUR', 'RAJAPETH', '', 'open', 'no remark', '2324', NULL),
(6, 'K John Public School Pipla-Besa', 'DAY SCHOLAR', 'Aaradhy Prashant Wanjarkar', 'Male', 'Prashant', 'BAmS', 'Doctor', 'Sima', 'MA, ded', 'Service', '2016-03-06', 'STD-2', 'Rukmin school', 'Shirpur', 'Address change', '7507094810', '7507094810', 'simadhoble11@gmail.com', 'Plot no 118, Radhanandnagr,', 'Shahu nagar, nagpur', 'Durga à¤®à¤¾à¤¤à¤¾ mandir', '', 'open', 'no remark', '2324', NULL),
(7, 'K John Public School Pipla-Besa', 'DAY SCHOLAR', 'Priyansh nayak', 'Male', 'Bibhuprasad nayak', 'Graduate', 'Bussiness', 'Manasmita nayak', 'Graduate', 'Bussiness', '2016-01-01', 'STD-2', 'Bvm', 'Shrikrishna nagar', 'School fees and long distance', '8806683666', '8806683666', 'bibhunayak21@gmail.com', '32', 'Saraswati nagar, uday nagar sq. ', 'Uday nagar sq. ', 'What is the duration of fees increament? ', 'open', 'no remark', '2324', NULL),
(8, 'K John Public School Pipla-Besa', 'DAY SCHOLAR', 'SEJAL SANDIP DAUTPURE', 'Female', 'SANDIP DAUTPURE', 'M.Sc', 'TEACHER', 'MONALI', 'M.A', 'HOUSE WIFE', '2011-10-09', 'STD-7', 'NAVODAYA SCHOOL ', 'PARSHIVANI, ', 'DUE TO TRASFER IN NAGPUR ', '9423635136', '9423635134', 'sandipdautpure@gmail.com', '29, KADAMBINI VIHAR BESA NAGPUR', 'NEAR SWAMI SAMARTH MANDIR', 'BESA ', '\r\nMY DAUGHTER HAS TAKEN THE FIRST TERM EXAM IN NOVODAYA VIDYALAYA( CBSE), DUE TO MY TRANSFER  IN BETWEEN THE  SCHOOL SESSIONS,  IF POSSIBLE,  ALLOW HER TO JOIN THE SCHOOL FROM THE SECOND SESSION. ', 'open', 'no remark', '2324', NULL),
(9, 'K John Public School Pipla-Besa', 'DAY SCHOLAR', 'Priyansh nayak', 'Male', 'Bibhuprasad nayak', 'Graduate', 'Bussiness', 'Manasmita nayak', 'Graduate', 'Housewife', '2016-01-01', 'STD-3', 'Bvm', 'Shrikrishna nagar', 'School fees and long distance', '8806683666', '8806683666', 'bibhunayak21@gmail.com', 'Saraswati nagar,  near Uday nagar sq.,  ring road,  Nagpur.', 'Uday nagar sq. ', 'Uday nagar sq. ', '', 'open', 'no remark', '2324', NULL),
(10, 'K John Public School Pipla-Besa', 'DAY SCHOLAR', 'Yuvika Ashok Hatewar', 'Female', 'Ashok Hatewar ', ' Engineering Diploma', 'Service Private Sector', 'Monika Hatewar ', 'Graduation ', 'House wife', '2021-06-24', 'KG-I', 'NA', 'NA', 'NA', '9892049296', '9892049296', 'ashokhatewar@gmail.com', '101, exotica , Atharva Nagri-2', 'Besa, pila road', 'Atharva Nagri-2 ', '', 'open', 'no remark', '2425', NULL),
(11, 'K John Public School Pipla-Besa', 'DAY SCHOLAR', 'Yuvika Ashok Hatewar', 'Female', 'Ashok', 'Engineering Diploma', 'Service', 'Monika', 'Graduate ', 'Housewife', '2021-06-24', 'NURSERY', 'NA', 'NA', 'NA', '9892049296', '9892049296', 'ashokhatewar@gmail.com', '103, Riviera ', 'Atharva Nagari 2 besa Pipla road', 'Atharv nagari2', 'Kindly confirm admission ', 'open', 'no remark', '2425', NULL),
(12, 'K John Public School Pipla-Besa', 'DAY SCHOLAR', 'AAYANSH GURJAR', 'Male', 'PRADEEP KUMAR GURJAR', 'M.A.', 'PVT. JOB', 'SAVITA PRADEEP GURJAR', 'B.A.', 'GOVT. JOB', '2019-03-13', 'KG-II', 'Spring Public Convent', 'Ramesh Estate, Besa Road, Ghogali, Nagpur', 'For better for educational purposes', '8308802292', '8308802292', 'pradeep.kumar534@gmail.com', 'PLOT NO. 33, SHIVTIRTH NAGAR, GHOGALI', 'NEAR WASUDEO CELEBRATION, BESA ROAD', 'SHIVTIRTH NAGAR', '', 'open', 'no remark', '2425', NULL),
(13, 'K John Public School Pipla-Besa', 'DAY SCHOLAR', 'Rosho Ashish Ramteke', 'Male', 'Ashish ', 'Gratuate', 'Govt . Servant', 'Prerna', 'Gratuate', 'Bank employee', '2019-05-15', 'KG-II', 'WOW Kids Preschool', 'Sant Inez Panji Goa', 'Transfer', '9834426502', '9834426502', 'a.t.ramteke@gmail.com', 'Flat No 502, D wing ,Atharva Nagari VI, Pipla', 'Near Pyramid Blossom', 'Pipla', 'Regarding admission and Fees related query', 'open', 'no remark', '2425', NULL),
(14, 'K John Public School Pipla-Besa', 'DAY SCHOLAR', 'Parnavi Milind Kalane', 'Female', 'Milind Kalane', 'BE', 'Engineer', 'Megha Milind Kalane', 'Nsg diploma &amp;Graduation', 'Staff Nurse at GMC Nagpur', '2020-07-25', 'KG-I', 'Shahu Garden school', 'Manewada road Nagpur', 'For better education', '9421825671', '9421825671', 'meghakalane1983@gmail.com', 'Plot no 97 , Jambudeep nagar Nagpur', 'Front of A K saree polish center', ' Udaynagar garden ', '', 'open', 'no remark', '2425', NULL),
(15, 'K John Public School Pipla-Besa', 'DAY SCHOLAR', 'Thanish Umeshkumar Lohakare', 'Male', 'Umeshkumar Gowardhan Lohakare', 'B.S.C. (Agriculture)', 'Government Service', 'Swati Umeshkumar Lohakare', 'B.A. ', 'Housewife', '2011-04-30', 'STD-8', 'Platinum Jubilee School &amp; Jr. College, Gadchiroli', 'Armori Road, Gadchiroli', 'Shifting To Nagpur in Our Flat At Shree Laxmi Estate Nagpur', '9119489375', '7028104514', 'umeloha@gmail.com', '18/3, Flat no. 401 Shree Laxmi Estate, Topaz Nagpur (urban) Nagpur', 'Near Ensara Metropark', 'Shree Laxmi Estate', 'R/m \r\n\r\n        My son Need Admission for class 8 in your Education Institution in besa pipla branch for Year 2024.', 'open', 'no remark', '2425', NULL),
(16, 'K John Public School Pipla-Besa', 'DAY SCHOLAR', 'Nidhish Umeshkumar Lohakare', 'Male', 'Umeshkumar Gowardhan Lohakare', 'B.S.C. (Agriculture)', 'Government Service', 'Swati Umeshkumar Lohakare', 'B.A. ', 'Housewife', '2013-12-02', 'STD-5', 'Platinum Jubilee School &amp; Jr. College, Gadchiroli', 'Armori Road, Gadchiroli', 'Shifting To Nagpur in Our Flat At Shree Laxmi Estate Nagpur', '9119489374', '7028104573', 'umeloha@gmail.com', '18/3, Flat no. 401 Shree Laxmi Estate, Topaz Nagpur (urban) Nagpur', 'Near Ensara Metropark', 'Shree Laxmi Estate', 'R/m\r\n\r\nMy son Need admission for class 5 in your education institution for next year.', 'open', 'no remark', '2425', NULL),
(17, 'K John Public School Sr. Secondary Asoli Nagpur', 'DAY SCHOLAR', 'Shivam Mishra', 'Male', 'Vijay Mishra', 'B.Com', 'Private Job (Overseas)', 'Rita Vijay Mishra', '10th', 'House Wife', '2010-04-29', 'STD-9', 'Adarsh Sanskar Vidyalaya, Pipla', 'Pipla Nagpur', 'Personal', '8799876506', '8999610934', 'vijaymishra4980@gmail.com', '44', 'Gajanan Nagar, Behind Vithoba Lawn, Pipla Road, Nagpur - 440034', 'Chakrapani Nagar Last Bus Stop', 'Need Admission in Class 9th for season 2024-25.\r\nIf possible, please give me details with fees Amount.\r\n', 'open', 'no remark', '2425', NULL),
(18, 'K John Public School Pipla-Besa', 'DAY SCHOLAR', 'Aarohi Dhanpal Khobragade', 'Female', 'Dhanpal Khobragade', 'ITI', 'Prayag technician', 'Priyanka Khobragade', 'BA2nd year', 'Nurse', '2015-10-09', 'STD-4', 'National public School', '6Lane No.5 Vishwakarma Nagar  Nagpur', 'Any problems', '9834112578', '9096226350', 'dhanpal23khobragade@gmail.com', 'New Kailash Nagar Nagpur', 'Near Sariputta buddha Vihar', 'Rameshwari', '', 'open', 'no remark', '2425', NULL),
(19, 'K John Public School Pipla-Besa', 'DAY SCHOLAR', 'Reyansh Vishwakarma ', 'Male', 'Ravi Vishwakarma ', 'BBA ', 'Service ', 'Mamta Ravi Vishwakarma ', 'MCM ', 'House Wife ', '2017-10-05', 'STD-2', 'Mount Litra Zee School Besa', 'Besa Ghoghli', 'Rout Distance ', '9975226998', '9975226998', 'vishwakarma.ravi@hotmail.com', 'Flat No M/104, Plot No. 14/16, Nalanda Sahanivas, Banerjee Layout Nagpur 440027, Maharashtra', 'Flat No M/104, Plot No. 14/16, Nalanda', 'Besa', 'Need To Get Addmission In Class 2', 'open', 'no remark', '2425', NULL),
(20, 'K John Public School Sr. Secondary Asoli Nagpur', 'DAY SCHOLAR', 'KUSH PANKAJ KATHWATE', 'Male', 'PANKAJ KATHWATE', 'MBA', 'ACCOUNTANT', 'KALYANI KATHWATE', 'XII', 'HOUSE WIFE', '2018-02-25', 'STD-1', 'MONTFORT SCHOOL', 'ASHOKWAN JAMTHA WARDHA ROAD NAGPUR', 'LONG DISTANCE', '8999838560', '9921251186', 'pankajkathwate@gmail.com', '83', 'shesh nagar manewada nagpur', 'shesh nagar nagpur', '', 'open', 'no remark', '2425', NULL),
(21, 'K John Public School Pipla-Besa', 'DAY SCHOLAR', 'Ashvi', 'Male', 'Prafull', 'B.com', 'Service', 'Anuja', 'M.A. b.ed', 'House wife', '2021-07-05', 'NURSERY', 'No', 'PLOT NO 11 DWARKA  NAGAR', 'Admission for nursery', '9730970157', '9730970157', 'prafull4tupkar@gmail.com', 'PLOT NO 11 DWARKA  NAGAR, NEW SUBHEDAR LAYOUT, BIDIPETH ROAD', 'Near Shani Mandir', 'Bidipeth ', '', 'open', 'no remark', '2425', NULL),
(22, 'K John Public School Pipla-Besa', 'DAY SCHOLAR', 'OJAS PRAFULL SHIRPURKAR', 'Male', 'PRAFULL SHIRPURKAR', 'B.E. M-TECH', 'SERVICE', 'VAISHALI', 'B.E  M-TECH', 'HOUSE WIFE ', '2018-07-10', 'STD-1', 'SHAHUS GARDEN SCHOOL MANEWADA ', 'MANEWADA NAGPUR ', 'personal', '9665929994', '9665929995', 'prafulshirpurkar@gmail.com', '190 ladikar lay out ', 'manewada road nagpur ', 'ayodya nagar', '', 'open', 'no remark', '2425', NULL),
(23, 'K John Public School Pipla-Besa', 'DAY SCHOLAR', 'Akshat J Trivedi ', 'Male', 'Jaydeep Trivedi ', 'MBA', 'Service', 'Anjali Trivedi ', '12th', 'House wife', '2018-03-21', 'STD-1', 'Seven Star school', 'Manish Nagar Nagpur ', 'For higher education ', '9890598858', '9890598858', 'jaitrivedi38@gmail.com', 'Flait no102 Matoshree apartment', 'Manish Nagar', 'Manish Nagar ', '', 'open', 'no remark', '2425', NULL),
(24, 'K John Public School Sr. Secondary Asoli Nagpur', 'DAY SCHOLAR', 'Aadvik Meshram ', 'Male', 'Akash Meshram ', 'Graduate ', 'Police ', 'Jaishree Meshram ', 'Graduate ', 'House wife ', '2021-01-03', 'NURSERY', 'No school ', 'No school ', 'No school ', '8605079454', '8605079454', 'jiyameshram77@gmaill.com', 'Gangabai ghat chowk juni mangalwari nagpur ', 'Behind baba nanak school ', 'Gangabai ghat chowk ', '', 'open', 'no remark', '2425', NULL),
(25, 'K John Public School Pipla-Besa', 'DAY SCHOLAR', 'DIVYANSH ', 'Male', 'RAHUL KURREWAR ', 'D pharma ', 'Maneger ', 'DIKSHA KURREWAR ', 'Gnm Nursing ', 'ICU Incharge ', '2020-02-25', 'KG-I', 'Smart kidzee ', 'Near Empress Mall ', 'There is no after school nursery ', '7350826826', '7350826826', 'rahul@gmail.com', 'C/o Raman thvakar 2nd floot', 'Ganjipeth ', 'Ganesh peth ', '', 'open', 'no remark', '2425', NULL),
(26, 'K John Public School Pipla-Besa', 'DAY SCHOLAR', 'Bhoumik Amit Deshmukh', 'Male', 'Amit Deshmukh', 'B.com', 'Pvt. job', 'Likhita Amit Deshmukh', 'BCCA', 'Pvt. Job', '2015-04-11', 'STD-4', 'Epathshala', 'Outer Ring Road, Vihirgaon, ', 'Long Distance and travelling problem, teaching not well ', '8626001832', '8626001832', 'poojamohod23@gmail.com', 'Zenda chowk, Ganga Bai Ghat Road, Mahal, Nagpur', 'Near SBI ATM', 'Zenda Chowk', '', 'open', 'no remark', '2425', NULL),
(27, 'K John Public School Pipla-Besa', 'DAY SCHOLAR', 'Garvik fating', 'Male', 'Amitkumar fating ', 'B.a,b.m.c', 'Business ', 'Akanksha ', 'B.com', 'House wife ', '2020-10-25', 'NURSERY', 'Rajendra balwadi', 'Nandanwan', 'Only balwadi', '7776977605', '7776977605', 'amit18fating@gmail.com', 'Plot no.  A/1,new N.I.T. layout,', 'Darshan colony,Nandanwan', 'Nandanwan', '', 'open', 'no remark', '2425', NULL),
(28, 'K John Public School Sr. Secondary Asoli Nagpur', 'DAY SCHOLAR', 'Garveek fating', 'Male', 'Amitkumar fating ', 'B.a,b.m.c', 'Business ', 'Akanksha ', 'B.com', 'House wife ', '2020-10-25', 'NURSERY', 'Rajendra balwadi', 'Plot no.  A/1,new N.I.T. layout,', 'Only balwadi', '07776977605', '7776977605', 'amit18fating@gmail.com', 'Plot no.  A/1,new N.I.T. layout,', 'Darshan colony,Nandanwan', 'Ramanamaroti ', '', 'open', 'no remark', '2425', NULL),
(29, 'K John Public School Sr. Secondary Asoli Nagpur', 'DAY SCHOLAR', 'VIVAN PRITAM CHAWANE', 'Male', 'PRITAM KISHOR CHAWANE', 'B.COM', 'PRIVATE JOB', 'KRUTIKA PRITAM CHAWANE', 'B.SC ,D.ED', 'PRIVATE JOB', '2018-01-18', 'STD-1', 'ANSH KIDS PUBLIC SCHOOL', 'PIPLA FATA HUDKEHWAR ROAD NAGPUR', 'OTHER', '8390068733', '8390068734', 'kkhante2010@rediffmail.com', 'plot no 1 pethe lay out', 'suryangar pipla fata bus top', 'pipla fata', '', 'open', 'no remark', '2425', NULL),
(30, 'K John Public School Pipla-Besa', 'DAY SCHOLAR', 'Sanvi Sachin Ghai', 'Female', 'Sachin J Ghai', 'B.Com', 'Business', 'Swati Ghai', 'MA', 'Housewife', '2018-01-05', 'STD-1', 'Shahu Garden Convent', 'Shahu Nagar', 'CBSE', '8669747027', '8669747027', 'sachinghai99@yahoo.in', '301/71 Sai Villa Appt', 'Dipkamal Layout Jai Ganesh Kinara', 'Shahu Nagar', 'need admission', 'open', 'no remark', '2425', NULL),
(31, 'K John Public School Pipla-Besa', 'DAY SCHOLAR', 'Tupikesh Varathe', 'Male', 'Kamlesh kumar varathe', 'B Tech (Eq)', 'Engineer at Indian Railways', 'Priyanka Varathe', 'M Sc. (Biotech)', 'House Manager', '2015-12-31', 'STD-3', 'Lodha World School LSG', 'Dombivli east, Thane (MH)', 'Departmental Transfer', '7208516306', '7208516306', 'kamleshvarathe@gmail.com', 'Stephen Tattos Shop', 'Lane no 7, Parwati Nagar', 'Parwati Nagar', 'School timing and other information required', 'open', 'no remark', '2425', NULL),
(32, 'K John Public School Pipla-Besa', 'DAY SCHOLAR', 'Mahira ashishkumar walode ', 'Female', 'Kishor walode ', 'B A final', 'Adhar card supervisor ', 'Usha walode ', 'B com final ', 'House wife ', '2021-10-04', 'NURSERY', 'None', 'None ', 'None ', '7798865242', '7798865242', 'ashishkumarwalode1992@gmail.com', 'Plot no 10 om colony  pipla fata ', 'Near marori nagar ', 'Pipla fata ', '', 'open', 'no remark', '2425', NULL),
(33, 'K John Public School Sr. Secondary Asoli Nagpur', 'DAY SCHOLAR', 'Rudra Sathawane', 'Male', 'Rahul', 'Graduate', 'Salaried', 'Anjali', 'Post Graduate', 'House wife', '2018-04-19', 'NURSERY', 'Pacific Public School', 'Mhalgi Nagar Nagpur', 'Nursary school', '8208502561', '8208502561', 'rahul.sathawane3103@gmail.com', '185 Freedom Fighter Colony', 'Mhalgi Nagar', 'Mhalgi Nagar', '', 'open', 'no remark', '2425', NULL),
(34, 'K John Public School Pipla-Besa', 'DAY SCHOLAR', 'Ishita Ishwar Kuralkar', 'Female', 'Ishwar A Kuralkar', 'Dip. Mech Engg', 'Service', 'Jyoti Kuralkar', 'BA MSW', 'Home maker', '2012-08-02', 'STD-7', 'Shree Convent &amp; Highschool', 'Manewada Square, Nagpur', 'For better education &amp; culture', '9372355633', '9372355633', 'ishwar.kuralkar@gmail.com', '201, Second floor, Plot No.157,', 'Omkar Nagar, Old ring road, Manewada, Nagpur', 'Omkar Nagar', 'please confirm about the admission over my above provided mobile no. also fees structure. bus facility &amp; charges etc Thanks , Ishwar Kuralkar', 'open', 'no remark', '2425', NULL),
(35, 'K John Public School Sr. Secondary Asoli Nagpur', 'DAY SCHOLAR', 'Parineeka Patil ', 'Female', 'Akshay patil ', 'B.sc', 'Banker', 'Purnima Patil ', '12th', 'Housewife ', '2020-12-10', 'NURSERY', 'Firstcry intelliots', 'Mangaldeep housing society infront of jayanti nagri 11', 'Facilities ', '8830137431', '8830137431', 'akkipatil181091@gmail.com', 'Akshay patil flat no 602 Wing A Pyramid blossom 7 ', 'Besa pipla road Nagpur ', 'Besa pipla', '', 'open', 'no remark', '2425', NULL),
(36, 'K John Public School Sr. Secondary Asoli Nagpur', 'DAY SCHOLAR', 'Shivankee prasad ', 'Female', 'Rituraj kumar prasad ', 'B.E.', 'Business ', 'Swati prasad ', 'Graduate ', 'House wife ', '2019-01-10', 'STD-1', 'Green heaven kids Nagpur ', 'Trimurti nagar ', 'Only kindergarten ', '9766362631', '9766362631', 'riturajkumar25@gmail.com', 'Flat no 103 Gokul radhey appt Cosmos town ', 'Near jaitala square ', 'Cosmos town ', '1 sibling admission in lkg also', 'open', 'no remark', '2425', NULL),
(37, 'K John Public School Sr. Secondary Asoli Nagpur', 'DAY SCHOLAR', 'JIVIKA KANARKAR', 'Female', 'PALLAVI', 'MBA', 'SERVICE', 'PALLAVI', 'MBA', 'ASSISTANT PROFESSOR', '2015-06-06', 'STD-4', 'ANSH KIDS &amp; PUBLIC SCHOOL', 'BEHIND CHAUDHARI MANGAL KARYALAY, PIPLA FATA', 'FOR BETTER OPTION', '7709885098', '7709885099', 'pallavikanarkar@gmail.com', '33, Om sai Datta Krupa society ', 'Hudkeshwar Road', 'Pipla Fata', '', 'open', 'no remark', '2425', NULL),
(38, 'K John Public School Pipla-Besa', 'DAY SCHOLAR', 'Trushank ', 'Male', 'Shrikant', 'graduation', 'private jobs', 'Bhuneshware', 'graduation', 'House wife', '2018-11-03', 'STD-1', 'Pacific Public School', 'Hudkeshawer road malghi nagar chowk nagpur', 'Nothing', '9860121103', '9860121103', 'nshrikant126@gmail.com', 'Pl. No. 43 Sanmarg nagar 1 hudkeshawer road ', 'malghi nagar chowk nagpur', 'malghi nagar bus stop', 'Nothing', 'open', 'no remark', '2425', NULL),
(39, 'K John Public School Pipla-Besa', 'DAY SCHOLAR', 'Soumya Dighore ', 'Female', 'Dr. Nitin Dighore ', 'M Sc PhD SET Chemistry ', 'Assistant Chemical Analyzer RFSL Nagpur ', 'Priya Dighore ', 'MSc Bed (Chemistry)Ded', 'PGT', '2014-08-07', 'STD-5', 'Lotus International public school Mohadi ', 'Mohadi Dist Bhandara ', 'Transfer to Nagpur ', '09209182342', '09209182342', 'ni3.nir@gmail.com', 'Narsala road', 'Dighori', 'Dighori ', '', 'open', 'no remark', '2425', NULL),
(40, 'K John Public School Pipla-Besa', 'DAY SCHOLAR', 'Avniel', 'Male', 'Nikhil ', 'DGNM', 'Government Service', 'Bhagyashri ', 'DGNM', 'Government Service ', '2018-05-08', 'STD-1', 'Prerna Vidya Mandir ', '131 Amar Nagar Nagpur 34', 'Need quality schooling for my kid', '8275873539', '8275873539', 'niknikjar9@gmail.com', 'Devkinandan Appointment New Amar Nagar Manewada Nagpur ', 'Near Earth Heights New Amar Nagar Manewada Nagpur ', 'Not known', '', 'open', 'no remark', '2425', NULL),
(41, 'K John Public School Pipla-Besa', 'DAY SCHOLAR', 'Ritul Aglawe', 'Female', 'Vikram Aglawe', 'Graduation', 'Working in PSU (MOIL Limited)', 'Chetna Vikram Aglawe', 'Graduation ', 'Housewife', '2018-06-19', 'STD-1', 'Little Blossom Convent', 'Rameshwari', 'As the convent is from Play School to KG-II', '9881023344', '9881023344', 'vikramraglawe@gmail.com', 'Shiv Apartment, Plot No. 28, Lane No. 6', 'Near Hathagade Kirana, Rameshwari Nagpur', 'Omkar Nagar Square', '', 'open', 'no remark', '2425', NULL),
(42, 'K John Public School Sr. Secondary Asoli Nagpur', 'DAY SCHOLAR', 'Durvaang  Zode', 'Male', 'Avinash Zode ', 'B. A. ', 'Business ', 'Pournima Zode', 'M. A. ', 'House Wife ', '2012-12-20', 'STD-6', 'Narayana e-Techno School ', 'Wathoda Nagpur ', 'Increase Fee ', '9226871380', '9226871380', 'avi311980@gmail.com', 'H. N. 82', 'Bhartiya vidya bhavan school ', 'Shree Krishna Nagar ', 'Admission &amp; Fees details ', 'open', 'no remark', '2425', NULL),
(43, 'K John Public School Sr. Secondary Asoli Nagpur', 'DAY SCHOLAR', 'DHANVI ', 'Female', 'SHRIKRUSHNA', 'GRADUATE ', 'BANKER', 'BHARTI', 'GRADUATE ', 'HOUSEWIFE ', '2018-03-12', 'STD-1', 'HS MAHATME SANSKAR VIHAR SCHOOL', 'RAMA NAGAR NAGPUR', 'NA', '9730883034', '9730883034', 'amol.jadhav02@gmail.com', 'PLOT NO 2 JATHE CO-OPERATIVE SOCIETY ', 'BELTARODI ROAD', 'SHATABDI SQUARE', 'NA', 'open', 'no remark', '2425', NULL),
(44, 'K John Public School Pipla-Besa', 'DAY SCHOLAR', 'Advika Akash Yerpude ', 'Female', 'Akash Suresh Yerpude ', 'BA', 'Govt job', 'Jaieli Akash Yerpude ', 'BA', 'Housewife ', '2017-11-07', 'STD-1', 'Mauli International Public School ', 'Plot no 82, Om Sainath Nagar, Near Meshram Farm, Dighori, Nagpur ', 'No further education is there.', '9766482466', '9766482466', 'akashyerpude28@gmail.com', 'Plot no 99', 'Near Sai temple Sai Baba nagar ', 'Kharbi Nagpur ', '', 'open', 'no remark', '2425', NULL),
(45, 'K John Public School Pipla-Besa', 'DAY SCHOLAR', 'SARTH PRAVIN HATZADE', 'Male', 'PRAVIN HATZADE', 'MSc', 'JOB', 'SHITAL PRAVIN HATZADE', 'MSc Bed', 'Home Tuitions - Home Maker', '2017-10-03', 'STD-1', 'ADARSHA SANKASR VIDYALAYA ', 'PIPLA', 'For Educational growth and activities.', '9860784909', '9860784909', 'hatzadepravin@gmail.com', 'Flat No. 304 , SAIKRISHNA RESIDENCY ', 'OPP. ADARSHA SANSKAR VIDYALAYA BESA PIPLA ROAD', 'PIPLA GRAMPANCHAYAT', '', 'open', 'no remark', '2425', NULL),
(46, 'K John Public School Sr. Secondary Asoli Nagpur', 'DAY SCHOLAR', 'Garima Mohod ', 'Female', 'Vishal ', 'LlM', 'Advocate', 'Seema', 'MSW', 'Advocate ', '2015-04-13', 'STD-4', 'MKH Sancheti Ajni', 'Ajni', 'Move to CBSE', '7219516007', '7219516007', 'garimamohod@gmail.com', '4A shatabdi suare', 'Shatabdi', 'Rebeka vihar', '', 'open', 'no remark', '2425', NULL),
(47, 'K John Public School Sr. Secondary Asoli Nagpur', 'DAY SCHOLAR', 'Dimpal', 'Female', 'Sushant', 'Graduate', 'Employement', 'Navodita', 'Med', 'House wife', '2017-11-10', 'STD-1', 'New look School', 'Narendra Nagar', 'for better education', '8830279196', '8830279196', 'shinde_sushant@rediffmail.com', 'Umang housing Society, Plot no  29', 'Narendra Nagar', 'Nagarendra Nagar', '', 'open', 'no remark', '2425', NULL),
(48, 'K John Public School Pipla-Besa', 'DAY SCHOLAR', 'Dimpal', 'Female', 'Sushant', 'Graduate', 'Employment', 'Navodita', 'Med', 'House wife', '2017-11-10', 'STD-1', 'New look School', ' Narendra Nagar', ' for better learning', '8830279196', '8830279196', 'shinde_sushant@rediffmail.com', 'Umang housing Society, Plot no  29', 'Narendra Nagar', 'Nagarendra Nagar', '', 'open', 'no remark', '2425', NULL),
(49, 'K John Public School Sr. Secondary Asoli Nagpur', 'DAY SCHOLAR', 'Divyanka Malamkar ', 'Female', 'Sunil Malamkar ', 'Undergraduate ', 'Private Service ', 'Manisha Malamkar ', 'HSC ', 'Homemaker', '2013-08-18', 'STD-5', 'Bhavans Vidya Mandir ', 'Chinchbhawan, Wardha road,Nagpur', 'Distance of travelling ', '8806178672', '8806178674', 'sunilmalamkar@gmail.com', 'Flat no.102,1st floor, Rustamji Heights', 'Gorle layout, Vigyan Nagar, Manewada ', 'Manewada', '', 'open', 'no remark', '2425', NULL),
(50, 'K John Public School Pipla-Besa', 'DAY SCHOLAR', 'Koushik Nilesh Hadke', 'Male', 'Nilesh Deepak Hadke', 'MBA ', 'Service ', 'Sneha Nilesh Hadke', 'MA', 'Housemaker', '2018-08-09', 'STD-1', 'Somalwar Niklas  ', 'Khamla Nagpur ', 'State board school ', '9960317715', '9960317715', 'nileshhadke@gmail.com', 'Plot no 355 Kukde layout', 'Rameshwari Road ', 'Near Manavta high school ', '', 'open', 'no remark', '2425', NULL),
(51, 'K John Public School Sr. Secondary Asoli Nagpur', 'DAY SCHOLAR', 'Reyansh ', 'Male', 'Suhas Vairagade', 'Msc, Msw', 'Goverment servant ', 'Roshni', 'Msc bed', 'Teacher', '2018-01-16', 'STD-1', 'Abc convent ', 'Shahu nagar', 'For Better education and extra activities like sport, etc', '09657261992', '09657261992', 'simgv21@gmail.com', 'Flat.no G-04', 'Matoshree apartment, in front of swamidham Nagari, ghogli', 'Ghogli', '', 'open', 'no remark', '2425', NULL),
(52, 'K John Public School Sr. Secondary Asoli Nagpur', 'DAY SCHOLAR', 'Aakash Atish Dhote', 'Male', 'Atish Dhote', 'BAMS', 'Private Job ', 'Kalyani Dhote', 'BPTH, MPTH,MPH ', 'Housewife ', '2018-03-03', 'STD-1', 'Prerana little flower ', 'Vihirgaon', 'Wanted to shift', '9561765898', '9561765898', 'kalyani.gajbhiye@gmail.com', 'House no 19 Techops City, Bahadura fata Dighori ', 'Near Sanjuba school ', 'Techops City ', '', 'open', 'no remark', '2425', NULL),
(53, 'K John Public School Pipla-Besa', 'DAY SCHOLAR', 'Advik Nitin Damankar', 'Male', 'Nitin Subhash Damankar', 'B.E in Civil Engineering ', 'Private Job ', 'Nisha Manjare Damankar ', 'D.Ed', 'House wife ', '2017-02-23', 'STD-2', 'EuroSchool, Dombivli', 'Runwal Gardens, Manpada, Kalyan - Shilphata Rd, Bhadra Nagar, Dombivili, Maharashtra, 421204', 'Personal ', '9372466857', '9372466857', 'n.damankar@yahoo.com', '412, Bhagat Colony, Azamshah layout, Ganesh nagar, Nagpur-440024', 'Near Durga Mata Mandir ', 'Near Telghani ', 'Please call me for inquiry ', 'open', 'no remark', '2425', NULL),
(54, 'K John Public School Sr. Secondary Asoli Nagpur', 'DAY SCHOLAR', 'Tanishka Ashwin Karemore', 'Female', 'Ashwin Vijay Karemore', 'BAMS/MD', 'Doctor', 'Priti Ashwin Karemore', 'BAMS', 'Doctor', '2019-05-13', 'KG-II', 'Vandana Play school', 'Gadge nagar, Nagpur', 'Willing to switch for better education', '8830639520', '8830639520', 'drashwinkaremore320@gmail.com', 'Plot number 99', 'Bhande plot sq near shitala mata mandir, ', 'Shitala mata mandir, umrer road', '', 'open', 'no remark', '2425', NULL),
(55, 'K John Public School Sr. Secondary Asoli Nagpur', 'DAY SCHOLAR', 'Sarvesh Prashant Bhosle ', 'Male', 'Prashant Krishnarao Bhosle ', 'MBA ', 'Works in Bank', 'Snehal Prashant Bhosle ', 'MSC physics ', 'House wife ', '2018-06-07', 'STD-1', 'Podar international Amravati ', 'Badnera rod Amaravati ', 'Shift in Nagpur due to housing construction at Nagpur ', '8149280669', '8149280669', 'pbhosle98@gmail.com', 'Mahalaxmi 15 near MKH sancheti school gotal panjari', 'MKH sancheti international school ', 'MKH sancheti international school ', 'Admission in 1St Standard ', 'open', 'no remark', '2425', NULL),
(56, 'K John Public School Pipla-Besa', 'DAY SCHOLAR', 'Vidhi Jayesh Satdeve', 'Female', 'Jayesh asatdeve', 'B.com', 'Astt Engineer in Shriram finance', 'Shital Satdeve ', '12 &amp; General Nursing Diploma', 'Preparation of competitive exams ', '2020-09-10', 'KG-I', 'Kids kingdom', 'Manish Nagar railway crossing', 'To take admission in Your school', '92846208822', '9284320882', 'jsatdeve@gmail.com', '31 Cosmopolitan society,somalwada', 'Wardha road, Nr Sai super shoppee', 'Somalwada', 'My daughter is now in Kg1. But I want to do her admission in your school for her better education.', 'open', 'no remark', '2425', NULL),
(57, 'K John Public School Sr. Secondary Asoli Nagpur', 'DAY SCHOLAR', 'Prisha Sandip Bhusari ', 'Female', 'Sandip Bhusari ', 'MBA finance ', 'Service ', 'Stuti sandip Bhusari ', 'MCOM', 'Housewife ', '2020-03-13', 'KG-I', 'Vandana smart school ', 'Ratan Nagar Jyoti school road Nagpur ', 'Shifting ', '9011098598', '9011098598', 'sandipjain986@gmail.com', '905 wing A Harmony Leverage green woods ', 'Near Atharwa Nagari', 'Pipla', 'Fees structure??\r\nDress code and books including in fees???\r\n', 'open', 'no remark', '2425', NULL),
(58, 'K John Public School Sr. Secondary Asoli Nagpur', 'DAY SCHOLAR', 'Shrinitiya Ashish lahoti ', 'Female', 'Ashish Jugal Kishor Lahoti', 'B.com', 'Business', 'Nidhi Ashish Lahoti', 'M.com', 'Business ', '2024-05-02', 'STD-4', 'Central India public School', 'Vardhman Nagar', 'Nothing', '9511640699', '9822156903', 'nidhilahoti2@gmail.com', 'Swaminarayan apartment 205', 'Near new era hospital ', 'Later', 'Is admission is open \r\n', 'open', 'no remark', '2425', NULL),
(59, 'K John Public School Pipla-Besa', 'DAY SCHOLAR', 'D AASHREETHA', 'Female', 'D RAJESH', 'B-TECH', 'PRIVATE EMPLOYEE', 'D LOCHANA RANI', 'ITI', 'HOME MAKER', '2013-11-17', 'STD-6', 'K V ', 'NAVASENABHAG, VISAKHAPATNAM', 'PARENT JOB CHANAGE', '9533482718', '9491332997', 'rajesh_mec310@yahoo.co.in', 'nagpur', 'nagpur', 'nagpur', 'nagpur', 'open', 'no remark', '2425', NULL),
(60, 'K John Public School Pipla-Besa', 'DAY SCHOLAR', 'D DHAVANITH', 'Male', 'D RAJESH', 'B-TECH', 'PRIVATE EMPLOYEE', 'D LOCHANA RANI', 'ITI', 'HOME MAKER', '2017-10-05', 'STD-2', 'VIGNAN ENGLISH MEDIUM SCHOOL', 'GAJUWAKA', 'PARENT JOB CHANAGE', '9533482718', '9491332997', 'rajesh_mec310@yahoo.co.in', 'nagpur', 'nagpur', 'nagpur', '', 'open', 'no remark', '2425', NULL),
(61, 'K John Public School Pipla-Besa', 'DAY SCHOLAR', 'Medhavi Manoj Shende', 'Female', 'Manoj Fakrichand Shende', 'M Tech', 'Engineer ', 'Mrs Sukhada Manoj Shende', 'MBA', 'Manager HR', '2019-06-12', 'STD-1', 'Shahu,s Garden Convent, Shahu Nagar Manewada Nagpur', 'Shahu Nagar, Nagpur', 'current school is state board school', '9420397653', '9420397653', 'sukhdamanu@gmail.com', 'Plot No 53 Deepkamal lay out, Shahu nagar', 'Next to Gajanan Heights', 'Shahu Nagar', '', 'open', 'no remark', '2425', NULL),
(62, 'K John Public School Pipla-Besa', 'DAY SCHOLAR', 'Medhavi Manoj Shende', 'Female', 'Manoj Fakrichand Shende', 'M Tech', 'Engineer ', 'Mrs Sukhada Manoj Shende', 'MBA', 'Manager HR', '2019-06-12', 'STD-1', 'Shahu,s Garden Convent, Shahu Nagar Manewada Nagpur', 'Shahu Nagar, Nagpur', 'current school is state board school', '9420397653', '9420397653', 'sukhdamanu@gmail.com', 'Plot No 53 Deepkamal lay out, Shahu nagar', 'Next to Gajanan Heights', 'Shahu Nagar', '', 'open', 'no remark', '2425', NULL),
(63, 'K John Public School Sr. Secondary Asoli Nagpur', 'DAY SCHOLAR', 'Wamika Yangatwar', 'Female', 'Nishant  Yangatwar', 'Graduate ', 'Service ', 'Deepa Yangatwar ', 'Graduate ', 'Service ', '2022-05-03', 'NURSERY', 'No', 'No', 'No', '8551853557', '8551853557', 'nishantyangatwar@gmail.com', 'Pt no 651 New Nandanvan near Sham dham Temple ', 'Near Pridarshani Collage ', 'Nandanvan ', 'For Admission of my Daughter ', 'open', 'no remark', '2425', NULL),
(64, 'K John Public School Sr. Secondary Asoli Nagpur', 'DAY SCHOLAR', 'Wamika Yangatwar', 'Female', 'Nishant  Yangatwar', 'Graduate ', 'Service ', 'Deepa Yangatwar ', 'Graduate ', 'Service ', '2022-05-03', 'NURSERY', 'No', 'No', 'No', '8551853557', '8551853557', 'nishantyangatwar@gmail.com', 'Pt no 651 New Nandanvan near Sham dham Temple ', 'Near Pridarshani Collage ', 'Nandanvan ', 'For Admission of my Daughter ', 'open', 'no remark', '2425', NULL),
(65, 'K John Public School Pipla-Besa', 'DAY SCHOLAR', 'Riya Dhande', 'Female', 'Sachin', 'M. Phil &amp; MLISc', 'Librarian', 'Dipali', 'Dipali', 'Dipali', '2019-06-16', 'STD-1', 'Kids Kingdom School', 'Somalwada Nagpur', 'KG-II', '9561109301', '9561109301', 'sachindhande22@gmail.com', 'plot no 57', 'Manish Nagar', 'Somalwada', '', 'open', 'no remark', '25-26', '2024-11-19 14:46:04'),
(66, 'K John Public School Pipla-Besa', 'DAY SCHOLAR', 'Adhyant Amit Mokashi', 'Male', 'Amit Mokashi', 'M.Com', 'Banker', 'Radhika Mokashi', 'MBA', 'Salaried Job', '2022-08-18', 'NURSERY', 'na', 'na', 'na', '8669117175', '8669117175', 'radhikamokashi08@gmail.com', 'Mahalaxmi Park, Padmavati Nagar, Nagpur', 'Behind Navin Subhedar path sanstha', 'Padmavati Nagar', 'Admission process and fees structure.', 'open', 'no remark', '25-26', '2024-11-21 18:17:59'),
(67, 'K John Public School Sr. Secondary Asoli Nagpur', 'DAY SCHOLAR', 'AGASTYA SAHARE', 'Male', 'ASHISH SAHARE', 'GRADUATE', 'SERVICE', 'SHILPA SAHARE', 'GRADUATE', 'SERVICE', '2016-01-05', 'STD-4', 'SFS SCHOOL OF EXCELLENCE', 'SEMINARY HILLS NAGPUR', 'ICSE BOARD', '9370246295', '9370246295', 'asahare1980@gmail.com', 'ASHISH CHAITNYA APPARTMENT SHENDE NAGAR NAGPUR', 'PWS COLLEGE', 'TEKA NAKA', '', 'open', 'no remark', '25-26', '2024-11-24 20:56:47'),
(68, 'K John Public School Sr. Secondary Asoli Nagpur', 'DAY SCHOLAR', 'UTKARSHA PARAYE', 'Female', 'AJAYVIJAY PARAYE', 'GRADUATE', 'JOB', 'KHUSHBOO PARAYE', 'GRADUATE', 'JOB', '2022-05-22', 'NURSERY', 'NA', 'NA', 'NA', '8007163157', '7879275050', 'khusbhboo@gmail.com', 'SHANTI NAGAR ', 'SHEETLA MATA MANDIR', 'SHEETLA MATA MANDIR', '', 'open', 'no remark', '25-26', '2024-11-27 17:16:31'),
(69, 'K John Public School Pipla-Besa', 'DAY SCHOLAR', 'PRIYAN ARORA', 'Male', 'VIKAS ARORA', 'GRADUATE', 'JOB', 'SHILPA ARORA', 'GRADUATE', 'JOB', '2020-07-25', 'KG-II', 'LITTLE MILLENIUM', 'KHAMLA', 'NA', '8305865144', '7691907901', 'shilpagujar.303@gmail.com', 'pandey leyout', 'khamla', 'new sneh nagar', '', 'open', 'no remark', '25-26', '2024-11-27 17:19:49'),
(70, 'K John Public School Sr. Secondary Asoli Nagpur', 'DAY SCHOLAR', 'Romit ', 'Male', 'Mahendra ', 'M. Phil', 'Business ', 'Megha ', 'B. Com ', 'Business ', '2012-02-13', 'STD-8', 'Mount fort school ', 'Ashok wan jamtha', 'Home to schools 18 km', '93728880858', '9372880858', 'mahendrabhagwatkar@gmail.com', 'plot no 25 ashirwad nagar', 'hudkeshwar road', 'Ashirwad Nagar ', '', 'open', 'no remark', '25-26', '2024-11-30 16:29:56'),
(71, 'K John Public School Pipla-Besa', 'DAY SCHOLAR', 'Sahesha sumedh Fulzele ', 'Female', 'Sumedh Fulzele ', 'M.A.,D.ed.', 'Headmaster ', 'Sandhya Sumedh Fulzele ', 'BA,d.ed.', 'Asst.Teacher', '2013-03-11', 'STD-7', 'Bhavans', 'Chinchbhuvan', 'Distance,school hours', '9579073515', '9579073515', 'sumedh16@ymail.com', 'Manoraj complex,flat no 304,plot no. 13,Umred road', 'Ramkrishna Nagar,near central bank of india,Dighori,Nagpur 440034', 'Shivnag temple, Ramkrishna Nagar,Dighori', '', 'open', 'no remark', '25-26', '2024-12-04 15:22:30'),
(72, 'K John Public School Sr. Secondary Asoli Nagpur', 'DAY SCHOLAR', 'Darsh Sharma', 'Male', 'Vijay Sharma', 'B.E-Mechanical Engineer', 'Manager-Private Service', 'Sarika Pachori', 'MCA', 'Housewife', '2018-12-25', 'STD-1', 'Navyug Play School', 'Vitthalwadi,Nagpur', 'Its a playschool only.', '9561478321', '9561478321', 'vpritvj@gmail.com', '236,Shri Mahalaxmi Nagar,New Narsala Road', 'Nagpur', 'Mhalgi Nagar', '', 'open', 'no remark', '25-26', '2024-12-10 08:06:26'),
(73, 'K John Public School Pipla-Besa', 'DAY SCHOLAR', 'LEHANSH PRASHANT RAUT', 'Male', 'PRASHANT P RAUT', 'POST GRADUATE', 'BUSINESS', 'HARSHAL P RAUT', 'GRADUATE', 'HOMEMAKER', '2021-12-15', 'NURSERY', 'NA', 'NA', 'NA', '7588779103', '7588779103', 'JMDCAFE01@GMAIL.COM', 'KACHORE LAY OUT', 'MANISH NAGAR', 'MANISH NAGAR', '', 'open', 'no remark', '25-26', '2024-12-10 15:52:57'),
(74, 'K John Public School Sr. Secondary Asoli Nagpur', 'DAY SCHOLAR', 'Maithali Hajare', 'Female', 'Sudhir Hajare', '12th', 'private Job', 'Reena Hajare', 'B.A 2nd Year', 'House Wife', '2018-02-03', 'STD-2', 'Somalwar School', 'Ramdaspeth', 'Lon Distance', '9175391277', '9175391277', 'sudhir.hajare@gmail.com', 'Plot No 32 Jagannath Nagar ', 'Near Harihar Nagar Besa Beltarodi Road Nagpur', 'no', '', 'open', 'no remark', '25-26', '2024-12-10 16:59:05'),
(75, 'K John Public School Pipla-Besa', 'DAY SCHOLAR', 'Vidhi Satdeve', 'Female', 'Jayesh Satdeve', 'B.Com', 'Pvt job', 'Shital Satdeve', 'General Nursing and Midwifery', 'Housewife', '2020-09-10', 'KG-II', 'Kids Kongdom', 'Somalwada, Near manish nagar crossing', 'For better Education', '9284620882', '9284620882', 'jsatdeve@gmail.com', 'G 6, Sagar Apartment, Saraswati Vihar, Rama Nagar, ', 'Near Shatabdi Square, Behind Lohar Samaj Bhawan', 'Shatabdi Square', 'I need admission for my daughter in class kg 2', 'open', 'no remark', '25-26', '2024-12-12 17:42:30'),
(76, 'K John Public School Pipla-Besa', 'DAY SCHOLAR', 'HIYAN', 'Male', 'NILESH', 'BA', 'GOVT SERVICE', 'ROSHNI', 'Bsc', 'Home maker', '2015-05-22', 'STD-5', 'Shahus Garden School', 'Manewada', 'It is cbse pattern school and we plan to live in new house which located in besa. besa. ', '9405714282', '9405714282', 'nilesh.gaikwad@sbi.co.in', '2420', 'Chandramani nagar nagpur', 'Chandramani nagar', 'Nil', 'open', 'no remark', '25-26', '2024-12-12 21:48:46'),
(77, 'K John Public School Pipla-Besa', 'DAY SCHOLAR', 'Spandan dhande ', 'Male', 'Yogesh dhande ', 'B.com', 'Medicine business ', 'Megha dhande', 'Bpad', 'Sports teacher ', '2020-01-31', 'STD-2', 'St Vincent school ', 'Omkar nagar ', 'Not good ', '918208685028', '918208685028', 'yogeshdhande85@gmail.com', 'Plot numbers 85 block c dubey Nagar hudkewar ', 'Aai kirana stores ', 'Hudkewar ', '', 'open', 'no remark', '25-26', '2024-12-28 22:53:05'),
(78, 'K John Public School Pipla-Besa', 'DAY SCHOLAR', 'Spandan dhande ', 'Male', 'Yogesh dhande ', 'B.com', 'Medicine business ', 'Megha dhande', 'Bpad', 'Sports teacher ', '2020-01-31', 'STD-2', 'St Vincent school ', 'Omkar nagar ', 'Not good ', '918208685028', '918208685028', 'yogeshdhande85@gmail.com', 'Plot numbers 85 block c dubey Nagar hudkewar ', 'Aai kirana stores ', 'Hudkewar ', '', 'open', 'no remark', '25-26', '2024-12-28 22:53:11'),
(79, 'K John Public School Sr. Secondary Asoli Nagpur', 'DAY SCHOLAR', 'Khanishka Gakhare ', 'Female', 'Gajendra Gakhare ', '12th', 'Business ', 'Jayshree', 'B.sc', 'House wife', '2021-01-15', 'KG-I', 'Mother Teresa public school ', 'Vishwakarma nagar', 'For betterment ', '7558692262', '7558692262', 'jayshrigakhare27@gmail.com', 'Plot no 5,road no14, bajarang nagar, near Chopde floor mill', 'Jadu mahal', 'Jadu mahal', 'Admission ', 'open', 'no remark', '25-26', '2024-12-31 10:34:34'),
(80, 'K John Public School Sr. Secondary Asoli Nagpur', 'DAY SCHOLAR', 'Saanvi Pratik Barsagade ', 'Female', 'Pratik Barsagade', 'PG', 'Journalist ', 'Jayashri Barsagade', 'MTech', 'Software Engineer ', '2019-04-30', 'STD-1', 'Sacred School', 'Bhagwan Nagar Nagpur', 'For better academic and extracurricular facilities ', '7722003656', '7722003656', 'jayudupare@gmail.com', '132', 'Nalanda Nagar', 'Nalanda Nagar, Bhagwan Nagar', '', 'open', 'no remark', '25-26', '2025-01-06 16:58:15'),
(81, 'K John Public School Pipla-Besa', 'DAY SCHOLAR', 'Mrudula Kishor Bhasme', 'Female', 'Kishor Bhasme', 'Graduate', 'Business', 'Kranti K Bhasme', 'D.Ed.', 'Business', '2013-10-23', 'STD-6', 'BKCP School Kanhan', 'Kanhan', 'Shift permanently in Nagpur', '9595025697', '9595025697', 'swarnikb@gmail.com', 'Aardhana Nagar Bus Stop', 'Near Omkar Celebrations Nagpur', 'Aardhana Nagar Bus Stop', '', 'open', 'no remark', '25-26', '2025-01-17 09:59:02'),
(82, 'K John Public School Pipla-Besa', 'DAY SCHOLAR', 'Arya Akhilesh Suke', 'Female', 'Akhilesh Suke', 'B.E. Mechanical', 'Private Job', 'Swapna Suke', 'MBA', 'Housewife', '2018-04-22', 'STD-2', 'St Antony National School, Wardha (Maharashtra)', 'Wardha-442001', 'Shift to nagpur', '7767019519', '7767019519', 'akhileshsuke4886@gmail.com', 'Bajarang Nagar', 'Nagpur', 'Nagpur', '', 'open', 'no remark', '25-26', '2025-01-17 12:55:30'),
(83, 'K John Public School Pipla-Besa', 'DAY SCHOLAR', 'Prabhav Swapnil Bhasme', 'Male', 'Swapnil D Bhasme', '12th Pass ITI', 'Central Govt Employees (Ordnance factory Bhandara)', 'Priyadarshana S Bhasme', 'BA MA BEd', 'House wife ', '2016-10-17', 'STD-3', 'KVS Vayusena Nagar Nagpur ', 'Vayusena Nagar Near Futala Lake Nagpur ', 'Long distance Sufring for travel an Early Morning School Timings ', '9657092448', '9657092448', 'bhasmedadu@gmail.com', 'Plot No81 85Area  Bachhusing Layout ', 'Opp Vishwakarma bhavan Suyog Nagar Nagpur 440027', 'Suyog Nagar Nagpur ', 'Respect \r\nSir \r\nPlease inform me 3rd admission available or not an fees structure bus facility \r\nThanks you ðŸ™ðŸ™ðŸ™ sir\r\nSD Bhasme', 'open', 'no remark', '25-26', '2025-01-21 21:07:17'),
(84, 'K John Public School Sr. Secondary Asoli Nagpur', 'DAY SCHOLAR', 'Anvay Ajit Bankar ', 'Male', 'Ajit Niranjan Bankar ', 'Bachelor of Engineering ', 'Govt engineer ', 'Yogita ', 'Bachelor of Engineering ', 'House wife ', '2019-01-21', 'STD-1', 'Baby wings pre school ', 'Dighori ', 'School has only preschool ', '8806988559', '8806988559', 'bankarajit@gmail.com', '60 KIRTI NAGAR DIGHORI NAGPUR', 'Amit primary school ', 'Dighori ', '', 'open', 'no remark', '25-26', '2025-01-25 11:12:19'),
(85, 'K John Public School Pipla-Besa', 'DAY SCHOLAR', 'Viaan Sumeet Ghodeswar', 'Male', 'Sumeet M Ghodeswar', 'BE - E&amp;T', 'Private ', 'Poonam Sumeet Ghodeswar', 'BPTH', 'Private ', '2017-07-07', 'STD-3', 'School of scholars ', 'Hudkeshwar ', 'Long distance ', '8554942518', '8554942518', 'myfriendsumu@gmail.com', '32 Shilpa Nagar Near Manish Nagar Nagpur ', 'UCO bank Somalwada Branch', 'UCO bank', 'Need to take admission in class Third ', 'open', 'no remark', '25-26', '2025-01-28 11:52:07'),
(86, 'K John Public School Sr. Secondary Asoli Nagpur', 'DAY SCHOLAR', 'Jannela Keerti', 'Female', 'J Ramakrishna', 'B.Com', 'Finance Professional', 'J Sailaja', '12th', 'Homemaker', '2013-12-29', 'STD-7', 'Vimala Convent School', 'Bhawanipatna, Kalahandi', 'Moved to Nagpur due to transfer', '9494541170', '9494541170', 'jannelakrishna@gmail.com', 'Ground Floor Flat G1, Orchid Crown Building,  Builder Landmark,  ', 'Behind Manomay Celebration Hall, New Manish Nagar Somalwada Nagpur 440015', 'Near pyramid apartment ', '', 'open', 'no remark', '25-26', '2025-01-29 02:59:43'),
(87, 'K John Public School Pipla-Besa', 'DAY SCHOLAR', 'Samruddhi Tale', 'Female', 'Sachin Tale ', 'BE MECHANICAL', 'PRIVATE SERVICE ', 'MEENA TALE', 'LLB', 'HW', '2021-12-16', 'KG-I', 'I KIDS ', 'NEW SUBHEDAR NAGPUR ', '-', '8087383385', '8087383384', 'sachintale5@gmail.com', '04 NEW SUBHEDAR  RUKHMINI NAGAR ', 'NEAR GAJANAN TEMPLE NAGPUR 440024', 'NEW SUBHEDAR ', '', 'open', 'no remark', '25-26', '2025-01-31 15:11:38'),
(88, 'K John Public School Sr. Secondary Asoli Nagpur', 'DAY SCHOLAR', 'Charvi Gondane', 'Female', 'Swapnil Gondane', 'M.B.A', 'Service', 'Niral Mandaokar', 'M.B.A', 'Working', '2021-03-15', 'KG-I', 'Vatsalya Play School, Pipla', 'Pipla Phata ', 'Far from Home ', '9011037127', '9011037129', 'niralmandaokar@gmail.com', 'Flat no 311, Heritage B, ', 'Atharva Nagari-2, Besa Pipla Road, Nagpur', 'Atharva Nagari-2,', '', 'open', 'no remark', '25-26', '2025-02-06 12:53:30'),
(89, 'K John Public School Pipla-Besa', 'DAY SCHOLAR', 'Snigdha Khobragade', 'Female', 'Shrikant Khobragade', 'BSc.', 'Private Service', 'Prachi Khobragade', 'B.E. (Civil)', 'Civil Engineer', '2018-01-24', 'STD-2', 'Mount Litera Zee School', '28/3/B, Besa Rd, opposite Pyramid City IV Road, Ghogali, Nagpur, Maharashtra 440037', 'Dissatisfaction', '8007290310', '8007290310', 'shreekhobragade@gmail.com', 'Flat No. 303, Harmony-B, Leverage Greendwoods, Besa-Pipla Road, Nagpur-440034', 'Near Aharva Nagari-2', 'Leverage Greendwoods Society, Besa-Pipla Road', '', 'open', 'no remark', '25-26', '2025-02-14 16:06:34'),
(90, 'K John Public School Sr. Secondary Asoli Nagpur', 'DAY SCHOLAR', 'Yashvi Parate ', 'Female', 'Yogesh Parate ', 'BE', 'Service ', 'Ekta', '12th', 'Housewife ', '2019-03-27', 'STD-1', 'Shahu garden ', 'Shahu nagar', 'For CBSE education ', '8329028158', '8329028158', 'yvparate@gmail.com', 'Sukhakarta appartment ', 'Mangaldeep colony, Manewada Besa Rd ', 'Mangaldeep colony ', '', 'open', 'no remark', '25-26', '2025-02-15 14:02:37'),
(91, 'K John Public School Pipla-Besa', 'DAY SCHOLAR', 'Akshdeeka Jadhav ', 'Female', 'Akshay jadhav ', 'Mba', 'Job', 'Deepika ', 'Mba', 'Business ', '2018-01-05', 'STD-2', 'St paul', 'Pipla', 'Distance ', '9975436878', '9307940822', 'jadhav.akshay874@gmail.com', 'Besa', 'V', 'H', 'G', 'open', 'no remark', '25-26', '2025-02-24 16:07:16'),
(92, 'K John Public School Pipla-Besa', 'DAY SCHOLAR', 'KADAMBINI GONDANE', 'Female', 'MANGESH GONDANE', 'GRADUATE', 'PRIVATE JOB', 'SWATI GONDANE', 'MBA', 'PRIVATE JOB', '2015-12-22', 'STD-5', 'NEW APOSTOLIC ENGLISH PRIMARY SCHOOL', 'AJNI NAGPUR', 'THE SCHOOL DAY IS TOO SHORT', '9172784283', '9172784283', 'swatisuryawanshi87@gmail.com', '833, NEAR CORPORATION LIABRARY', 'JAI BHIM NAGAR PARVATI NAGAR NAGPUR', 'TRISHARAN SQUARE', '', 'open', 'no remark', '25-26', '2025-02-24 18:14:00'),
(93, 'K John Public School Pipla-Besa', 'DAY SCHOLAR', 'RIYANSH GHAWAGHAWE', 'Male', 'AKASH GHAWAGHAWE', 'Bachelor of Engineering ', 'Banker ', 'YOGITA ', 'M.Sc. (Physics) B.Ed. ', 'Service ', '2021-10-29', 'KG-I', 'SAHU GARDEN CONVENT ', 'MANEWADA ROAD NAGPUR ', 'No reason ', '8149050185', '8149050185', 'akashghawaghawe@gmail.com', '72 SACHITANANDA NAGAR ', 'CHIKHALKAR LAYOUT', 'Near BAKDE CELEBRATION ', '', 'open', 'no remark', '25-26', '2025-02-24 22:45:57'),
(94, 'K John Public School Pipla-Besa', 'DAY SCHOLAR', 'Raghav gaurav kalbhut', 'Male', 'Gaurav ashok kalbhut', 'Diploma in hotel management ', 'Private service ', 'Ritisha gaurav kalbhut', 'Bsc ', 'Private service ', '2016-01-30', 'STD-4', 'Late matadin lala jaisawal school ', 'Dabha wadi nagpur ', 'School not perfect ', '8262025531', '8262025531', 'kalbhutgaurav@gmail.com', 'P n 45ajai hind co op society dabha nagpur', 'Dabha near radhika celebration lawn', 'Dabha ', '', 'open', 'no remark', '25-26', '2025-03-09 16:09:53'),
(95, 'K John Public School Sr. Secondary Asoli Nagpur', 'DAY SCHOLAR', 'vihaan janjalkar', 'Male', 'rahul janjalkar', 'graduate', 'employee', 'rupali janjalkar', '12th', 'house wife', '2019-09-30', 'STD-1', 'little step school ', 'ajni nagpur', 'old school pre primary only', '9028022929', '9028022929', 'rjjklove3@gmail.com', 'plot no 28 behind thakur floor mill', 'ayyappa temple pachyaci plot area', 'shatabdi square', 'fees structure and std 1 admission details also bus charges', 'open', 'no remark', '25-26', '2025-03-11 01:13:10'),
(96, 'K John Public School Pipla-Besa', 'DAY SCHOLAR', 'Raghav Sarang Deshmukh', 'Male', 'Sarang Bandurao Deshmukh', 'Graduation', 'Private Service', 'Yogita Sarang Deshmukh', 'Graduation', 'Service', '2018-10-15', 'STD-1', 'Sanskar VidyaSagar school', 'KDK collage, Nandanwan, Nagpur', 'Better education', '09372096789', '09372096789', 'dsarangb@gmail.com', '96, gopalkrishna nagar, wathoda layout, nagpur', 'Near Shitla mata mandir', 'Shitla mata mandir,Wathoda Pandan road', '', 'open', 'no remark', '25-26', '2025-03-14 00:45:20'),
(97, 'K John Public School Pipla-Besa', 'DAY SCHOLAR', 'Mitansh Gopal Dhanorkar ', 'Male', 'Gopal Dhanorkar ', 'Graduate ', 'Government servants ', 'Harsha Gopal Dhanorkar ', 'Graduate ', 'Housewife ', '2018-11-02', 'STD-1', 'St. S.M.Convent ', 'Pawansut Nagar Ramana Maroti Nagpur', 'I recently shifted to a new residence at Shahu nagar', '8275419078', '8275419078', 'gopal.dhanorkar@gmail.com', 'Orchid Apartment, Flat No 302 , Ekmat Nagar, Shau Nagar ', 'Near Hanuman Mandir , NIT Garden ', 'Shahu Nagar', 'Kindly inform Fees structure ', 'open', 'no remark', '25-26', '2025-03-26 18:27:05'),
(98, 'K John Public School Sr. Secondary Asoli Nagpur', 'DAY SCHOLAR', 'Vihan Gujar', 'Male', 'Maroti Lattudas Gujar', 'Graduation ', 'Center Government Employee', 'Sushma Maroti Gujar', 'Post Graduation ', 'House Wife', '2019-07-11', 'STD-1', 'WSSC English Medium School', 'Ajni Nagpur', 'Not avaliable 1st standard class in school', '09762760330', '09762760330', 'munnagujar8@gmail.com', 'QUARTER NO- RB/3, 371/F', 'Gulmohar Colony, Ajni Railway Colony', 'Gulmohar Colony', '', 'open', 'no remark', '25-26', '2025-03-28 18:10:22'),
(99, 'K John Public School Sr. Secondary Asoli Nagpur', 'DAY SCHOLAR', 'Jiya Maroti Gujar', 'Female', 'Maroti Latudas Gujar', 'Graduation ', 'Center Government Employee', 'Sushma Maroti Gujar', 'Post Graduation ', 'House Wife', '2019-07-11', 'STD-1', 'WSSC English Medium School', 'Ajni,Nagpur', 'Not avaliable 1st standard class in school', '09762760330', '09762760330', 'munnagujar8@gmail.com', 'QUARTER NO- RB/3, 371/F', 'Gulmohar Colony Ajni Railway Colony Nagpur', 'Gulmohar Colony', '', 'open', 'no remark', '25-26', '2025-03-28 18:15:29'),
(100, 'K John Public School Pipla-Besa', 'DAY SCHOLAR', 'Lavanya Ashish Inchulkar', 'Female', 'Ashish SureshKumar Inchulkar ', 'Post Graduate ', 'Private Job', 'Mamta Ashish Inchulkar ', 'Graduate', 'Self employed ', '2018-10-25', 'STD-2', 'Ansh kids public school ', 'Pipla fata Nagpur ', 'We want to a disciplined culture to help us my daughter bright future.', '8600877795', '8600877795', 'inchulkarashish50@gmail.com', 'H.no.116 Gajanan Nagar Hudkeshwar road Near Hanuman temple Pipla fata Nagpur 440034', 'Hanuman Temple ', 'Pipla fata gate ', 'We would like to know about fees structure for std 2nd &amp; 4th.', 'open', 'no remark', '25-26', '2025-03-31 14:47:19'),
(101, 'K John Public School Sr. Secondary Asoli Nagpur', 'DAY SCHOLAR', 'Jeeva Gase ', 'Male', 'Shekhar Gase ', 'BSC MBA ', 'Private Job', 'Pooja Gase', 'BSc. Dpharm', 'House wife', '2016-04-05', 'STD-4', 'School of Scholars Amravati', 'Amravati ', 'Got Transferred from Amravati', '09922518565', '09922518565', 'shekhar.gase@gmail.com', 'Flat No 201 ', 'Elegance Apartment Narendra Nagar ', 'Narendra Nagar', '', 'open', 'no remark', '25-26', '2025-04-10 15:05:32'),
(102, 'K John Public School Sr. Secondary Asoli Nagpur', 'RESIDANTIAL Only for Boys (BOARDING -STD 4 to 12)', 'svanik ghaywat', 'Male', 'sanjay ghaywat', '10', 'unemployeed', 'vaishali ghaywat', 'gnm', 'hospital nurse', '2012-02-21', 'STD-8', 'atulesh convent', 'mhalgi nagar', 'personal reason', '9657420238', '9657420237', 'lumatirpude@gmail.com', 'plot 23', 'bakde celebration,manewada', 'manewada', '', 'open', 'no remark', '25-26', '2025-04-16 15:25:22'),
(103, 'K John Public School Pipla-Besa', 'DAY SCHOLAR', 'Shriansh Gajanan Aher ', 'Male', 'Gajanan Aher ', 'Bachelor of Pharmacy ', 'Private Job', 'Pooja Gajanan Aher ', 'B.com', 'House wife', '2021-07-20', 'KG-I', 'Rushabh Kids world', 'Behind Bus stand At Hadgaon Dist Nanded Maharashtra ', 'Transfer ', '8485876262', '8485876262', 'gaj_143@yahoo.in', 'Flat no 115, Heritage', 'Atharv Nagri 2', 'Besa pipla road Besa Nagpur.', '', 'open', 'no remark', '25-26', '2025-04-26 10:32:27');
INSERT INTO `tbl_onlinereg` (`regid`, `intname`, `moe`, `studentname`, `gender`, `fathername`, `fatherq`, `fathero`, `mothername`, `motherq`, `mothero`, `dob`, `class`, `psname`, `psaddr`, `reason`, `ctnno`, `wctno`, `emailid`, `addr1`, `addr2`, `bstop`, `quries`, `status`, `remark`, `regyear`, `dor`) VALUES
(104, 'K John Public School Pipla-Besa', 'DAY SCHOLAR', 'Shriansh Gajanan Aher ', 'Male', 'Gajanan Aher ', 'Bachelor of Pharmacy ', 'Private Job', 'Pooja Gajanan Aher ', 'B.com', 'House wife', '2021-07-20', 'KG-I', 'Rushabh Kids world', 'Behind Bus stand At Hadgaon Dist Nanded Maharashtra ', 'Transfer ', '8485876262', '8485876262', 'gaj_143@yahoo.in', 'Flat no 115, Heritage', 'Atharv Nagri 2', 'Besa pipla road Besa Nagpur.', '', 'open', 'no remark', '25-26', '2025-04-26 10:33:42'),
(105, 'K John Public School Sr. Secondary Asoli Nagpur', 'DAY SCHOLAR', 'Ananya Amol Pandilwar', 'Female', 'Amol Dattatray Pandilwar', 'B.E Civil', 'Service', 'Sarika Amol Pandilwar', 'MBA ', 'Home Maker', '2017-06-22', 'STD-3', 'BJM Carmel Academy Chandrapur.', 'Tukum Road Chandrapur.', 'Job Transfer', '7276109620', '7276109618', 'amol2pandilwar@gmail.com', 'Sarafa Line ,Behind Jain Mandir Chandrapur.', 'Near Jain Mandir', 'Chandrapur', '', 'open', 'no remark', '25-26', '2025-05-05 17:16:00'),
(106, 'K John Public School Pipla-Besa', 'DAY SCHOLAR', 'HIYAN ', 'Male', 'NILESH', 'Graduate in B A', 'Service in banking sector', 'ROSHNI', 'Graduate in science ', 'Home maker', '2015-05-22', 'STD-5', 'Shahus Garden School ', 'Mahatma fule nagar', 'Long distance from residence after shifting ', '9405714282', '9405714282', 'nilesh.gaikwad2282@gmail.com', 'Chandramani nagar', 'Lane no 8/L', 'Chandramani nagar', 'We are planning to shift in atharv nagari 7, pipla, so I am seeking school nearby our residence. K john public school is a reputed school with quality education. ', 'open', 'no remark', '25-26', '2025-05-26 21:08:21'),
(107, 'K John Public School Pipla-Besa', 'DAY SCHOLAR', 'HIYAN ', 'Male', 'NILESH', 'Graduate in B A', 'Service in banking sector', 'ROSHNI', 'Graduate in science ', 'Home maker', '2015-05-22', 'STD-5', 'Shahus Garden School ', 'Mahatma fule nagar', 'Long distance from residence after shifting ', '9405714282', '9405714282', 'nilesh.gaikwad2282@gmail.com', 'Chandramani nagar', 'Lane no 8/L', 'Chandramani nagar', 'We are planning to shift in atharv nagari 7, pipla, so I am seeking school nearby our residence. K john public school is a reputed school with quality education. ', 'open', 'no remark', '25-26', '2025-05-26 21:08:41'),
(108, 'K John Public School Pipla-Besa', 'DAY SCHOLAR', 'Aryan Narendra Bhandari', 'Male', 'Narendra Bhandari', 'Post Graduate', 'Service', 'Rucha N. Bhandari', 'Graduate', 'House-wife', '2014-12-06', 'STD-6', 'Bhonsla Public School', 'New Nandanwan, Nagpur', 'for eduction studies', '9860979189', '9860979189', 'nmbhandari9@gmail.com', 'Plot No. 86, Shivaji Nagar, ', 'Chitanvispura, Mahal, Nagpur', 'Jagnade Square, Nandanwan, Nagpur', 'admisson in 6th std. ', 'open', 'no remark', '25-26', '2025-06-07 13:57:00'),
(109, 'K John Public School Sr. Secondary Asoli Nagpur', 'DAY SCHOLAR', 'Anika Dubey', 'Female', 'Amit Dubey', 'Graduate', 'Medical Representative', 'Priyanka Dubey', 'Post Graduate', 'Asst.Prof', '2019-04-16', 'KG-I', 'New Apostolic English pre primary school', 'kukde layout Nagpur', 'Pre-primary education completed', '9637588781', '9637588781', 'priyankadubey1704@gmail.com', '14', 'Manewada road', 'Manewada Square', '', 'open', 'no remark', '25-26', '2025-06-10 11:29:44'),
(110, 'K John Public School Sr. Secondary Asoli Nagpur', 'DAY SCHOLAR', 'NAITIK ATUL ITANKAR', 'Male', 'ATUL ITANKAR', 'BCCA', 'SERVICE', 'POOJA ITANKAR', 'B.Sci.', 'HouseWife', '2021-12-16', 'NURSERY', 'NA', 'NA', 'NEW ADMISSION', '9665421954', '9665421954', 'atulbitankar@gmail.com', '375 NEAR RAM TEMPLE', 'CHANDAN NAGAR NAGPUR ', 'CHANDAN NAGAR', '', 'open', 'no remark', '25-26', '2025-07-17 15:40:34'),
(111, 'K John Public School Sr. Secondary Asoli Nagpur', 'DAY SCHOLAR', 'Aashvi', 'Female', 'Aniket Yeddeloo ', 'Mba', 'Purchase manager ', 'Monika ', 'Mba', 'Admissions counselor ', '2020-04-24', 'STD-1', 'Kidszee', 'Narendra nagar', 'Only till Sr.kg', '9827241846', '9827241846', 'naidu.monika1@gmail.com', 'Plot no 38, Meher Colony,Behind Panchdeep Nagar, Wardha Road', 'Panchdeep nagar', 'Xyz', '', 'open', 'no remark', '25-26', '2025-08-25 17:36:14'),
(112, 'K John Public School Pipla-Besa', 'DAY SCHOLAR', 'Shourya Ranjan', 'Male', 'Ritu Ranjan', 'Graduate', 'Government Service', 'Siria Raj', 'Graduate', 'House Wife', '2018-09-14', 'STD-3', 'School Of Scholars, Beltarodi', 'Beltarodi, Nagpur', 'Residence shifted', '8210371398', '8210371398', 'rituranjan520@gmail.com', 'Flat no. 201, ', 'Mahalaxmi Aura Apartment, ', 'Manish Nagar', '', 'open', 'no remark', '26-27', '2025-11-01 15:18:10'),
(113, 'K John Public School Pipla-Besa', 'DAY SCHOLAR', 'Avika Pratik Sakarwar', 'Female', 'Pratik Sakarwar', 'GRADUATE ', 'Business ', 'Shweta Sakarwar', 'GRADUATE ', 'Job', '2020-10-13', 'STD-1', 'Kidzee ', 'Manewada', 'Admission ', '9545285765', '9545285765', 'psakarwar13@gmail.com', 'Plot no 56 c/o porkute ', 'Shree hari nagar 1 manewada road nagpur ', 'I eant', 'I want to enquire about 1st standard admission regarding fees and the procedure ', 'open', 'no remark', '26-27', '2025-11-12 09:56:23'),
(114, 'K John Public School Pipla-Besa', 'DAY SCHOLAR', 'Taksh Milind Khobragade', 'Male', 'Milind Khobragade', 'MPTh', 'Private', 'Pankaja Khobragade', 'B Tech', 'Housewife', '2019-11-17', 'STD-1', 'South Public school', 'Manewada square Nagpur', 'For better education', '9552309623', '9552309623', 'milindkhobragade@hotmail.com', '360 new subhedar lay out', 'near bank of Maharashtra hudkeshwar road', 'Last bus stop nagpur 24', '', 'open', 'no remark', '26-27', '2025-11-12 14:15:43'),
(115, 'K John Public School Pipla-Besa', 'DAY SCHOLAR', 'Tathya Kondalkar ', 'Female', 'Sachin Kondalkar ', 'B.com', 'businessman ', 'Neha Kondalkar ', 'MSc-IT', 'house maker', '2023-07-10', 'NURSERY', 'none', 'none', 'none', '9021775157', '9021775157', 'neha.gahukar@gmail.com', '122, maa durgawati nagar, new narsada, ngp', 'beside hanuman temple ', 'pipla fata', '', 'open', 'no remark', '26-27', '2025-11-16 13:24:58'),
(116, 'K John Public School Pipla-Besa', 'DAY SCHOLAR', 'Taksh Milind Khobragade', 'Male', 'Milind Khobragade', 'MPTh', 'Private', 'Pankaja Khobragade', 'B Tech', 'Housewife', '2019-02-17', 'STD-1', 'South Public school', 'Manewada square Nagpur', 'For better education', '9975231175', '9975231175', 'milindkhobragade@hotmail.com', '360 new subhedar lay out', 'near bank of Maharashtra hudkeshwar road', 'Last bus stop nagpur 24', '', 'open', 'no remark', '26-27', '2025-11-17 10:41:07'),
(117, 'K John Public School Pipla-Besa', 'DAY SCHOLAR', 'Anvi Deshmukh', 'Female', 'Sushank Deshmukh', 'MBA', 'Service', 'Rupali Deshmukh', 'MCM', 'House Wife', '2021-02-10', 'KG-II', 'Kids Zee', 'Ayodhya Nagar, Nagpur ', 'Limited Class ', '9921312044', '9921312042', 'sushank.deshmukh@outlook.com', '72', 'raghuji nagar', 'tukadoji Square', '', 'open', 'no remark', '26-27', '2025-11-18 13:04:29'),
(118, 'K John Public School Pipla-Besa', 'DAY SCHOLAR', 'Advik Thakre', 'Male', 'Nilesh Thakre', 'Engineer', 'Private Job', 'Sneha Thakre', 'Graduate', 'House wife', '2019-09-24', 'STD-1', 'HRG Public school', 'Hudkeshwar Nagpur', 'Class upto KG-II', '9422115190', '9422115190', 'nileshthakre2103@gmail.com', '108', 'Hudkeshwar Naka', 'Hudkeshwar Naka, Nagpur', '', 'open', 'no remark', '26-27', '2025-11-19 13:53:12'),
(119, 'K John Public School Sr. Secondary Asoli Nagpur', 'DAY SCHOLAR', 'Griva Pannase', 'Female', 'Pawan Pannase', 'Graduate ', 'Salaried ', 'Ruchika ', 'PG', 'Housewife ', '2023-05-24', 'NURSERY', 'Na', 'Na', 'Na', '8806850698', '8806850698', 'pawanpannase92@gmail.com', 'Flat no 504 wing E Garden home atharva nagari 7', 'Near Ensara', 'Na', 'For admission ', 'open', 'no remark', '26-27', '2025-12-13 08:52:54'),
(120, 'K John Public School Sr. Secondary Asoli Nagpur', 'DAY SCHOLAR', 'Griva Pannase', 'Female', 'Pawan Pannase', 'Graduate ', 'Salaried ', 'Ruchika ', 'PG', 'Housewife ', '2023-05-24', 'NURSERY', 'Na', 'Na', 'Na', '8806850698', '8806850698', 'pawanpannase92@gmail.com', 'Flat no 504 wing E Garden home atharva nagari 7', 'Near Ensara', 'Na', 'For admission ', 'open', 'no remark', '26-27', '2025-12-13 14:03:41'),
(121, 'K John Public School Sr. Secondary Asoli Nagpur', 'DAY SCHOLAR', 'Mr.Vaidhwik Tirpude', 'Male', 'Nitesh Tirpude', '12 th pass', 'Businessman ', 'Priti Tirpude', 'Diploma in Nursing ', 'Working as a staff Nurse', '2022-01-13', 'KG-I', 'Little Millenium ', 'Narendra nagar Nagpur ', 'No any specific reason ', '7387556520', '7387556520', 'pritipatankar1989@gmail.com', 'Line no 6 jogi nagar', 'Om photo framing', 'Shatabdi square', '', 'open', 'no remark', '26-27', '2025-12-15 08:25:02'),
(122, 'K John Public School Sr. Secondary Asoli Nagpur', 'DAY SCHOLAR', 'Mr.Vaidhwik Tirpude', 'Male', 'Nitesh Tirpude', '12 th pass', 'Businessman ', 'Priti Tirpude', 'Diploma in Nursing ', 'Working as a staff Nurse', '2022-01-13', 'KG-I', 'Little Millenium ', 'Narendra nagar Nagpur ', 'No any specific reason ', '7387556520', '7387556520', 'pritipatankar1989@gmail.com', 'Line no 6 jogi nagar', 'Om photo framing', 'Shatabdi square', '', 'open', 'no remark', '26-27', '2025-12-15 08:25:40'),
(123, 'K John Public School Sr. Secondary Asoli Nagpur', 'DAY SCHOLAR', 'JASAL PARDHI', 'Male', 'SHUKRAPAL PARDHI', 'MBA', 'PVT EMPLOYEE', 'BHARTI PARDHI', 'MCA', 'PVT EMPLOYEE', '2023-02-08', 'NURSERY', 'NO', 'NO', 'NO', '8698826733', '8698826733', 'SJ.PARDHI@YAHOO.IN', 'FLAT NO. 106, GAANCITY 1', 'NEAR PIPLA GRAMPANCHAYAT, PIPLA', '-FLAT NO. 106, GAANCITY 1, PIPLA', 'ADMISSION INQ FOR NURSARY', 'open', 'no remark', '26-27', '2025-12-29 19:17:51'),
(124, 'K John Public School Sr. Secondary Asoli Nagpur', 'DAY SCHOLAR', 'Ayansh malviya ', 'Male', 'Jitendra malviya ', 'Diploma in engineering ', 'Job ', 'Pratyusha malviya ', 'Msc in computer science ', 'House wife ', '2020-06-02', 'STD-1', 'Kinder Joy preschool ', 'Manish nagar ', 'Standard 1 not available ', '7000823667', '7000823667', 'jitendra.malviy@gmail.com', 'Manish nagpur ', 'Nagpur ', 'Ajanta marble ', 'For admission ', 'open', 'no remark', '26-27', '2026-01-08 11:23:05'),
(125, 'K John Public School Sr. Secondary Asoli Nagpur', 'DAY SCHOLAR', 'Hemlata Pravin Adyalkar ', 'Female', 'Pravin Ashokrao Adyalkar ', '10', 'Business ', 'Roshni ', '10th', 'Housewife ', '2012-09-12', 'STD-8', 'Modern english school ', 'Wcl umred', 'Shifting to nagpur ', '8308266536', '8308266536', 'dev.adyalkar@gmail.com', 'Plot no. 56b/57a, mahavishnu nagar', 'Narsala road', 'Thote college ', '', 'open', 'no remark', '26-27', '2026-01-09 23:50:55'),
(126, 'K John Public School Pipla-Besa', 'DAY SCHOLAR', 'Swaransh Jangade', 'Male', 'Swapnil', 'BCA', 'Private Job', 'Sweety', 'BSC', 'Housewife', '2021-06-30', 'KG-II', 'School of scholars', 'Pipla phata, hudkeshwar road', 'Not Justified', '7558571736', '7558571734', 'swap8446@gmail.com', 'Plot No 91, Snehkamal G K Reality', 'Near SOS pipla phata', 'Pipla Phata', 'Need admission enquiry', 'open', 'no remark', '26-27', '2026-01-20 12:54:14'),
(127, 'K John Public School Sr. Secondary Asoli Nagpur', 'DAY SCHOLAR', 'Manvit Bhoyar ', 'Male', 'Rahul Bhoyar ', 'PhD', 'Assistant professor ', 'Anjali Bhoyar ', 'MTech', 'Assistant professor ', '2022-06-06', 'KG-I', 'First Step Fun School ', 'Dhangawali Nagar', 'No classes after KG', '9021522447', '9021522447', 'rahulkbhoyar86@gmail.com', 'A-403 kolbaswami residency ', 'Vitthal nagar-1 ', 'Uday Nagar ', 'Admission Inquiry ', 'open', 'no remark', '26-27', '2026-01-28 14:15:31'),
(128, 'K John Public School Pipla-Besa', 'DAY SCHOLAR', 'MAYSHREE ROSHAN WADEKAR', 'Female', 'ROSHAN PRABHAKAR WADEKAR', 'GRADUATION ', 'PRIVATE JOB', 'SNEHA ROSHAN WADEKAR', 'GRADUATION', 'HOUSE WIFE', '2022-06-06', 'KG-I', 'ERA KIDS', 'NEW NARSALA ROAD', 'FOR FUTURE EDUCATION', '7020624094', '7020624094', 'ROSHANWADEKAR97@GMAIL.COM', '287,KRUSHNASAI APARTMENT ', 'NEW NARSALA ROAD, MAHALAXMI NAGAR', 'NEW NARSALA ROAD', 'NO', 'open', 'no remark', '26-27', '2026-01-29 14:16:57'),
(129, 'K John Public School Pipla-Besa', 'DAY SCHOLAR', 'Arsh', 'Male', 'Fulchand ', 'BA', 'Pvt job', 'Sukeshni ', 'Mcom', 'House wife ', '2023-04-11', 'NURSERY', 'Ansh Public school pipla fata ', 'Pipla fata', 'Na', '9960909655', '9960909655', 't.fulchand@gmail.com', 'Plot No. 48, Ma durgavati Nagar ', 'Bokade lay out, Pipla fata', 'Pipla fata', 'Na', 'open', 'no remark', '26-27', '2026-02-07 13:37:01'),
(130, 'K John Public School Sr. Secondary Asoli Nagpur', 'DAY SCHOLAR', 'Vani yadav ', 'Female', 'Ravindra yadav ', 'Diploma in mechanical engineering ', 'Job', 'Rekha Yadav ', 'Hsc', 'Housewife ', '2022-11-10', 'NURSERY', 'Indian public convent ', 'New mahalgi nagar ', 'House shift in besa nagpur ', '8600635743', '8600635743', 'raviyadav909@gmail.com', 'Plot 81', 'Shivthirth nagar ghoghali besa', 'Besa', '', 'open', 'no remark', '26-27', '2026-02-14 23:17:52'),
(131, 'K John Public School Sr. Secondary Asoli Nagpur', 'DAY SCHOLAR', 'Trisha Pranay Gour ', 'Female', 'Pranay Gour ', 'Post Graduation ', 'Private job', 'Rashmi Gour ', 'Graduation ', 'House wife ', '2020-01-26', 'STD-1', 'Comred school mauda', 'Mauda', 'Shift to nagpur ', '9604427089', '9604427089', 'pbgour@gmail.com', 'Mauda', 'Ram nagar', 'Mauda', '', 'open', 'no remark', '26-27', '2026-02-23 18:05:26'),
(132, 'K John Public School Sr. Secondary Asoli Nagpur', 'DAY SCHOLAR', 'Trisha Pranay Gour ', 'Female', 'Pranay Gour ', 'Post Graduation ', 'Private job', 'Rashmi Gour ', 'Graduation ', 'House wife ', '2020-01-26', 'STD-1', 'Comred school mauda', 'Mauda', 'Shift to nagpur ', '9604427089', '9604427089', 'pbgour@gmail.com', 'Mauda', 'Ram nagar', 'Mauda', '', 'open', 'no remark', '26-27', '2026-02-23 18:06:03'),
(133, 'K John Public School Sr. Secondary Asoli Nagpur', 'DAY SCHOLAR', 'Madhura Uchitkar ', 'Female', 'Pramod ', 'Gruduashion ', 'Job', 'Gayatri Uchitkar ', '12 pass', 'Aasha worker helth dipartment ', '2019-01-24', 'STD-2', 'Rajendra school ', 'Hasanbag ', 'Not a better school ', '9511678370', '9511678370', 'gayatri.uchitkar@gmail.com', 'Plot no 07', 'New Sharda nagar wathoda ', 'Pawanputr nagar simboysis college wathoda ', '2 st admishion ', 'open', 'no remark', '26-27', '2026-02-27 02:24:15'),
(134, 'K John Public School Sr. Secondary Asoli Nagpur', 'DAY SCHOLAR', 'Madhura Uchitkar ', 'Female', 'Pramod ', 'Gruduashion ', 'Job', 'Gayatri Uchitkar ', '12 pass', 'Aasha worker helth dipartment ', '2019-01-24', 'STD-2', 'Rajendra school ', 'Hasanbag ', 'Not a better school ', '9511678370', '9511678370', 'gayatri.uchitkar@gmail.com', 'Plot no 07', 'New Sharda nagar wathoda ', 'Pawanputr nagar simboysis college wathoda ', '2 st admishion ', 'open', 'no remark', '26-27', '2026-02-27 02:25:07'),
(135, 'K John Public School Pipla-Besa', 'DAY SCHOLAR', 'Rihaan Kiran Gadriye', 'Male', 'Kiran Gadriye', 'MBA', 'Service', 'Pranali Gadriye', 'BSc', 'Home Maker', '2020-01-10', 'STD-1', 'Kidzee', 'Padle Gaon, Mumbai', 'Transfer to Nagpur', '8668370926', '8668370926', 'gadriyekiran@gmail.com', 'Plot No 5, Sarvashri Nagar', 'Mastermind Abacus', 'Dighori', 'Admission Enquiry for 1st STD', 'open', 'no remark', '26-27', '2026-03-05 10:46:08'),
(136, 'K John Public School Sr. Secondary Asoli Nagpur', 'DAY SCHOLAR', 'Rajveer shinde', 'Male', 'Pawan shinde', 'MBA', 'Salrried ', 'Shivani jadhav', 'Graduation ', 'Salaried  ', '1994-05-03', 'KG-II', 'Prodigy kids school ', 'Juni shukrvari sakkardara ', 'School is good but I want to change the school', '9923930594', '9923930594', 'Shivjadhav0305@gmail.com', 'Chakrapani nagar Shyam nagar', 'Hudkeshwar ', 'Hudkeshwar ', '', 'open', 'no remark', '26-27', '2026-03-12 02:02:42'),
(137, 'K John Public School Sr. Secondary Asoli Nagpur', 'DAY SCHOLAR', 'Chhayank Omprakash Patle', 'Male', 'Omprakash Patle', 'Graduate', 'Employer', 'Ekta Patle', 'Graduate', 'House Wife', '2017-08-11', 'STD-4', 'Hadsh CBSE School Nagpur', 'Ramdaspeth Nagpur', 'Long Distance from house', '9823419627', '9823419627', 'ompatle.bunty@gmail.com', 'Shree Residency, Shilpa Society, Manish Nagar Nagpur. ', 'Manihs Nagar T Point ', 'Infront of Aswad Hotel, Manish Nagar T Point Nagpur.', 'I am interested in this school for develop self confidence my child.', 'open', 'no remark', '26-27', '2026-03-20 11:32:14'),
(138, 'K John Public School Sr. Secondary Asoli Nagpur', 'DAY SCHOLAR', 'Hridhan Pritesh Uchkalwar', 'Male', 'Pritesh M Uchkalwar', 'Private Job', 'House Wife', 'Pooja Pritesh Uchkalwar', 'Post Graduate4', 'House Wife', '2019-07-14', 'STD-2', 'MKH Sancheti Public School', 'Besa nagpur', 'Personal', '8668329725', '8668329725', 'uchkalwar@gmail.com', 'Q.N 235/4 ', 'Somwari Quarter', 'Tukdoji Square', '', 'open', 'no remark', '26-27', '2026-03-30 06:44:56'),
(139, 'K John Public School Pipla-Besa', 'DAY SCHOLAR', 'om pravin naik', 'Male', 'pravin naik ', 'BSC BARCH ', 'BANKING ', 'RAJSHREE NAIK ', 'MA BED ', 'HOUSE WIFE ', '2012-04-24', 'STD-9', 'ST XAVIER HIGH SCHOOL', 'RAVI GRAM AVANTHI VIHAR OPP RAHEJA RESIDENCY ,LABHANDI', 'TRANSFER ', '9625155781', '7982077713', 'pravinnaik565@gmail.com', 'besa road, opp jayanthi extension vii , pyramid gold flat 203', 'besa 4400037', 'besa ', 'seeking admission for 9th std .', 'open', 'no remark', '26-27', '2026-04-04 07:49:18'),
(140, 'K John Public School Sr. Secondary Asoli Nagpur', 'DAY SCHOLAR', 'om pravin naik', 'Male', 'pravin naik ', 'BSC BARCH ', 'BANKING ', 'RAJSHREE NAIK ', 'MA BED ', 'HOUSE WIFE ', '2012-04-24', 'NURSERY', 'ST XAVIER HIGH SCHOOL', 'RAVI GRAM AVANTHI VIHAR OPP RAHEJA RESIDENCY ,LABHANDI', 'TRANSFER ', '9625155781', '7982077713', 'pravinnaik565@gmail.com', 'besa road, opp jayanthi extension vii , pyramid gold flat 203', 'besa 4400037', 'besa ', 'seeking admission for 9th std ', 'open', 'no remark', '26-27', '2026-04-04 07:55:15'),
(141, 'K John Public School Pipla-Besa', 'DAY SCHOLAR', 'Jigisha', 'Female', 'Prajkta', 'BAMS', 'Doctor', 'Prajkta', 'BAMS', 'Doctor', '2020-04-15', 'STD-1', 'Somalwar', 'Pardi', 'Better academics', '9158012579', '9158012579', 'aniketkarkale555@gmail.com', 'Uday nagar', 'Manewada', 'Uday nagar', '', 'open', 'no remark', '26-27', '2026-04-06 05:38:40'),
(142, 'K John Public School Pipla-Besa', 'DAY SCHOLAR', 'Suyansh Sudhir Sawarkar ', 'Male', 'Sudhir Sawarkar', 'B Tech', 'Private Job', 'Sayali Sawarkar ', 'BE', 'House wife', '2018-12-23', 'STD-3', 'SPG International Public School', 'Bhosari, Pune', 'Father&#039;s Job Transfer ', '9325301072', '9325301072', 'sudhirsawarkars@gmail.com', '154-A,  Mangaldeep Nagar-1 ', 'Manewada Besa Road ', 'Bhavani Sabhagruh', '', 'open', 'no remark', '26-27', '2026-04-07 04:10:40'),
(143, 'K John Public School Pipla-Besa', 'DAY SCHOLAR', 'Kavya choudhary ', 'Female', 'Prashant Choudhary', 'HSC ', 'Central government ', 'Reena choudhary ', 'HSC ', 'House wife', '2018-12-21', 'STD-2', 'Happy Minds pre school ', 'Omkar nagar', 'Second class is not there', '9518998207', '9518998207', 'pc081837p@gmail.com', '76', 'Jaywant nagar ', 'Omkar nagar', 'I heard from my friend about your reputed institution which is very good ', 'open', 'no remark', '26-27', '2026-04-07 04:18:47'),
(144, 'K John Public School Pipla-Besa', 'DAY SCHOLAR', 'Upali Mithunkumar Chaudhary ', 'Female', 'Mithunkumar Chaudhary ', 'Postgraduated ', 'Psychologist ', 'Roshani ', 'Postgraduated ', 'Psychologist ', '2020-01-03', 'STD-1', 'Jerry school ', 'Omkar nagar ', 'Only for kg 2', '9940229588', '9940229588', 'mithunkumar.mh13@gmail.com', 'Plot no 70', 'NCity Lifter Gym Shatabdi Square ', 'Shatabdi Square ', '', 'open', 'no remark', '26-27', '2026-04-16 18:50:39'),
(145, 'K John Public School Pipla-Besa', 'DAY SCHOLAR', 'Kashyapi Dhawral ', 'Female', 'Sunil Dhawral ', 'M P Ed', 'Teacher ', 'Vaishali Dhawral ', 'BA', 'House wife ', '2010-02-24', 'STD-11', 'Podar international school besa Nagpur ', 'Khasra no. 182/1, Survey no. ph 38/A, Mauza Welahari, Nagpur - 440027.', 'Class 10th completed ', '8446229843', '9862337468', 'sunildhawral2009@gmail.com', 'Flat no.408,Wing-E, Atharva nagari 7 ', 'Near Ensara metropark ', 'Atharva nagari 7 ', '', 'open', 'no remark', '26-27', '2026-04-21 05:30:13'),
(146, 'K John Public School Pipla-Besa', 'DAY SCHOLAR', 'Divyanshi r shende', 'Female', 'Rahul w shende', 'Graduation ', 'Business ', 'Kirti r shende ', 'Opthalmic tec', 'House with ', '2020-07-10', 'STD-1', 'AK INTERNATIONAL SCHOOL', 'Shree krishna nagar manewada road nagpur', 'Term is over', '9021674317', '9021674317', 'kirtishende6@gmail.com', '63B mudra nagar, manewada besa road nagpur', 'Hanuman mandir ', 'Mudra nagar', '', 'open', 'no remark', '26-27', '2026-04-22 07:02:52'),
(147, 'K John Public School Sr. Secondary Asoli Nagpur', 'DAY SCHOLAR', 'Prithvi singh', 'Male', 'Devesh singh', 'Masters in development studies', 'Deputy General Manager', 'Malti singh', 'M pharm ', 'Lead clinical research associate ', '2010-08-03', 'STD-11', 'Centre point school', 'Wardha man nagar', 'Completed 10th std', '9552009300', '9552009300', 'dev0583@gmail.com', 'BUNGLOW NO A10', 'PYRAMID CITY 4', 'Pyramid city 4', '', 'open', 'no remark', '26-27', '2026-04-27 17:36:30'),
(148, 'K John Public School Pipla-Besa', 'DAY SCHOLAR', 'Advait Motghare', 'Male', 'Harshal Motghare', '12th', 'Business', 'Ankita Motghare', '12th', 'HR and Accountant', '2016-08-05', 'STD-5', 'Atulesh Convent', 'Padole Layout, Mhalgi Nagar', 'Poor Infrastructure', '8369629136', '8369629136', 'aniket.ramteke09@gmail.com', '24, VishwaRekha', 'Anjani CHS, Swagat Nagar, New Narsala Road', 'Swagat Nagar, Surekha General Store, New Narsala Road', '', 'open', 'no remark', '26-27', '2026-04-28 08:17:49'),
(149, 'K John Public School Sr. Secondary Asoli Nagpur', 'DAY SCHOLAR', 'Nirmohi ', 'Female', 'Rajesh ', 'Diploma in mechanical engineering ', 'Gmc', 'Priya ', 'Mcom ', 'Bankar ', '2017-12-19', 'STD-4', 'Bs Thulkar school ', 'New Kailash Nagar Nagpur ', 'Teacher staff not good', '9284942520', '9284942520', 'rajeshkurvey786@gmail.com', 'New Kailash Nagar ', '13', 'Gyaneshwar nagar ', '', 'open', 'no remark', '26-27', '2026-05-04 03:00:05'),
(150, 'K John Public School Pipla-Besa', 'DAY SCHOLAR', 'Syed Afham ali', 'Male', 'Syed Imran Ali', '12th ', 'Goverment employee ', 'Sumayya jabeen', 'Graduation ', 'House wife ', '2018-02-04', 'STD-3', 'Bhavance ', 'Trimurti Nagar ', 'School is to long from dighori square.', '8793435352', '8793435352', 'imranali681983@gmail.com', 'Flat no 401 taj tower beside Bharat petrol pump', 'Near by cure hospital Dighori square', 'Bharat petrol pump ', '', 'open', 'no remark', '26-27', '2026-05-04 08:22:56'),
(151, 'K John Public School Sr. Secondary Asoli Nagpur', 'DAY SCHOLAR', 'Syed Ayra Ali', 'Female', 'Syed imran ali', '12 th', 'Goverment employee ', 'Sumayya jabeen', 'Graduation ', 'House wife ', '2021-10-07', 'KG-I', 'Bhavance ', 'Trimurti Nagar ', 'School is to long from dighori square.', '8793435352', '8793435352', 'imranali681983@gmail.com', 'Flat no 401 taj tower beside Bharat petrol pump', 'Near Cure hospital Dighori square Nagpur ', 'Bharat petrol pump ', '', 'open', 'no remark', '26-27', '2026-05-04 08:25:56'),
(152, 'K John Public School Pipla-Besa', 'DAY SCHOLAR', 'Syed Afham ali', 'Male', 'Syed Imran Ali', '12th ', 'Goverment employee ', 'Sumayya jabeen', 'Graduation ', 'House wife ', '2018-02-04', 'STD-3', 'Bhavance ', 'Trimurti Nagar ', 'School is to long from dighori square.', '8793435352', '8793435352', 'imranali681983@gmail.com', 'Flat no 401 taj tower beside Bharat petrol pump', 'Near by cure hospital Dighori square', 'Bharat petrol pump ', '', 'open', 'no remark', '26-27', '2026-05-04 16:36:50'),
(153, 'K John Public School Sr. Secondary Asoli Nagpur', 'DAY SCHOLAR', 'Syed Ayra Ali', 'Female', 'Syed Imran Ali', '12 th', 'Goverment employee ', 'Sumayya jabeen', 'Graduation ', 'House wife ', '2021-10-07', 'KG-I', 'Bhavance ', 'Trimurti Nagar ', 'School is to long from dighori square.', '8793435352', '8793435352', 'imranali681983@gmail.com', 'Flat no 401 taj tower beside Bharat petrol pump', 'Near Cure hospital Dighori square Nagpur ', 'Bharat petrol pump ', '', 'open', 'no remark', '26-27', '2026-05-04 16:39:17'),
(154, 'K John Public School Pipla-Besa', 'DAY SCHOLAR', 'Ashvik Upare ', 'Male', 'Nilesh Kumar Upare ', '12th ', 'Business ', 'Vaishali upare ', 'Bachelor of Arts  bed ', 'Housewife ', '2018-03-06', 'STD-2', 'Mount Carmel ', 'Chandrapur ', 'Transfer of home and fathers business ', '9822727131', '9822727131', 'om.pimpalshende@gmail.com', 'Golden vista flat no 1001 ', 'Besa ', 'Besa ', '', 'open', 'no remark', '26-27', '2026-05-14 05:17:13'),
(155, 'K John Public School Pipla-Besa', 'DAY SCHOLAR', 'Ashvik Upare ', 'Male', 'Nilesh Kumar Upare ', '12th ', 'Business ', 'Vaishali upare ', 'Bachelor of Arts  bed ', 'Housewife ', '2018-03-06', 'STD-2', 'Mount Carmel ', 'Chandrapur ', 'Transfer of home and fathers business ', '9822727131', '9822727131', 'om.pimpalshende@gmail.com', 'Golden vista flat no 1001 ', 'Besa ', 'Besa ', '', 'open', 'no remark', '26-27', '2026-05-14 08:09:34'),
(156, 'K John Public School Pipla-Besa', 'DAY SCHOLAR', 'Ashvik Upare ', 'Male', 'Nilesh Kumar Upare ', '12th ', 'Business ', 'Vaishali upare ', 'Bachelor of Arts  bed ', 'Housewife ', '2018-03-06', 'STD-2', 'Mount Carmel ', 'Chandrapur ', 'Transfer of home and fathers business ', '9822727131', '9822727131', 'om.pimpalshende@gmail.com', 'Golden vista flat no 1001 ', 'Besa ', 'Besa ', '', 'open', 'no remark', '26-27', '2026-05-14 12:18:35'),
(157, 'K John Public School Sr. Secondary Asoli Nagpur', 'DAY SCHOLAR', 'JANVI ANIL BHADEY ', 'Female', 'Anil Madhukar Bhadey ', 'Diploma in Mechanical Engg. + Degree in BA', 'Central Govt. Emplyee', 'Kanchan Anil Bhadey ', 'B.E. in Electronic &amp; Telecommunications ', 'Housewife ', '2020-03-17', 'STD-1', 'Ashirvad convent ', 'Godhni Rd., zingabai takli, Nagpur -30', 'Due to construct my  home at besa beltarodi ', '9595964646', '9595964646', 'anil.bhadey@gmail.com', 'MB 169/B Ajni Rly colony', 'Near RPF BARRACK ', 'Ajni', '', 'open', 'no remark', '26-27', '2026-05-25 02:12:06'),
(158, 'K John Public School Sr. Secondary Asoli Nagpur', 'DAY SCHOLAR', 'Malhar Sandip Girhepunje ', 'Male', 'Sandip Devidas Girhepunje ', 'Master of engineering ', 'Banker ', 'Shweta', 'M Pharm ', 'Home maker', '2021-12-09', 'KG-I', 'Swami Vivekanand public school', 'Shirala ', 'Transfer of guardian ', '9158039725', '9158039725', 'sgirhepunje52@gmail.com', 'LEVERAGE greenwood society ', 'Besa pipla road ', 'Besa', 'Fee structure and pick and drop facility details ', 'open', 'no remark', '26-27', '2026-05-30 15:08:18'),
(159, 'K John Public School Pipla-Besa', 'RESIDANTIAL Only for Boys (BOARDING -STD 4 to 12)', 'AEKANSH Prashant Bhiogade ', 'Male', 'Prashant Dnyaneshwar Bhiogade ', 'Graduation ', 'surgical instrument company ', 'Sharda prashant Bhiogade ', 'GNM of nursing ', 'Nursing ', '2017-09-03', 'STD-4', 'New Apostolic English school ', 'Kukde lay out wanjari Nagar Nagpur ', 'Long distance ', '8007392273', '8007392273', 'bhiogade78@gmail.com', '582 New Babul kheda ', 'Maitri Boudha vihar ', 'Rameshwari Road', '', 'open', 'no remark', '26-27', '2026-06-03 06:19:45'),
(160, 'K John Public School Sr. Secondary Asoli Nagpur', 'DAY SCHOLAR', 'Snehdip Dipankar Shende', 'Male', 'Dipankar Yuwaraj Shende', 'Graduation', 'Emloyee', 'Sneha', 'Graduation', 'Housewife', '2018-07-06', 'STD-3', 'Podar international school', 'Besa pipla', 'Not satisfied with education', '7769093377', '7769093377', 'maitrey516@gmail.com', 'Care of kumud ramteke H. No. 2365 chandramani nagar lane no. 4L', 'Near taj gaddhi bhandar jadumahal chowk', 'Sidheshwar hall', 'Administration', 'open', 'no remark', '26-27', '2026-06-10 09:43:21'),
(161, 'K John Public School Sr. Secondary Asoli Nagpur', 'DAY SCHOLAR', 'Anav Urmale', 'Male', 'Swapnil Urmale', 'Diploma In Interior designing', 'Private Work', 'Ruchita', 'MCA', 'Private work', '2020-01-14', 'STD-1', 'St&#039;Anns English medium school ', 'At Post. Dehegaon, Khaparkheda Road, Th. Saoner, Nagpur(MH)-441 113, India', 'Shifted in Beltarodi Area for Job ', '8657713545', '8657713545', 'ruchitaghugal@tcs.com', '1A-103  sdpl ashray', 'sdpl ashray  beltarodi', 'beltarodi', 'I want to know fee structure and total fee and transport', 'open', 'no remark', '26-27', '2026-06-19 06:36:36'),
(162, 'K John Public School Sr. Secondary Asoli Nagpur', 'DAY SCHOLAR', 'Somansh Akshay Borajwade ', 'Male', 'Akshay ', 'MBA', 'Engineer ', 'Kannupriya ', 'Bsc Microbiology ', 'Housewife ', '2021-05-06', 'STD-1', 'Shahu Garden School ', 'Shahunagar Besa  road  Manewada', 'Want cbsc school ', '9764525397', '9764525397', 'kannupriyaraut.92@gmail.com', 'Plot no 68 Flat no 202 Swami Samarth vihar', 'Near shahu garden school om sai nagar', 'Shahu nagar ', 'Fees structure, study pattern , cultural and sport info ', 'open', 'no remark', '26-27', '2026-07-26 15:01:57'),
(163, 'K John Public School Sr. Secondary Asoli Nagpur', 'DAY SCHOLAR', 'Amaira prashant kapse', 'Female', 'Prashant', 'Mcom', 'Buisness', 'Deepshri kapse', 'Graduation ', 'Housewife ', '2017-10-04', 'NURSERY', 'Kjohn public school ', 'Pipla phata ', 'No ', '9823013324', '8830221484', 'sonia.p834@gmail.com', 'Pl no 49.dinprajahit society ', 'Near shree complex', 'Narendra nagar', '', 'open', 'no remark', '26-27', '2026-09-07 16:40:42'),
(164, 'K John Public School Pipla-Besa', 'DAY SCHOLAR', 'SWRAJ RITESH SAHARE', 'Male', 'RITESH R SAHARE ', 'P.G.', 'SERVICE', 'ANJALI R SAHARE ', 'U.G.', 'SERVICE', '2021-11-30', 'NURSERY', 'KIDS KINGDOM', 'SOMALWADA', '1ST CLASS ADMISSION ', '9527607040', '9527607040', 'riteshrsahare@gmail.com', 'PLOT NO 2, GOKUL PARK, OPPOSITE KACHORE LAWN', 'MANISH NAGAR, NAGPUR', 'MANISH NAGAR', '', 'open', 'no remark', '26-27', '2026-11-24 10:22:54');

-- --------------------------------------------------------

--
-- Table structure for table `tcleave_record_data`
--

CREATE TABLE `tcleave_record_data` (
  `id` int(11) NOT NULL,
  `tc_no` varchar(255) NOT NULL,
  `adm_no` varchar(255) NOT NULL,
  `pupil_name` mediumtext NOT NULL,
  `class_last_studied` varchar(255) NOT NULL,
  `last_date_of_attendance` mediumtext NOT NULL,
  `date_of_issue` varchar(255) NOT NULL,
  `year` int(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tcleave_record_pdf`
--

CREATE TABLE `tcleave_record_pdf` (
  `id` int(11) NOT NULL,
  `name` longtext NOT NULL,
  `file_name` longtext NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `testimonial`
--

CREATE TABLE `testimonial` (
  `id` int(11) NOT NULL,
  `text` longtext NOT NULL,
  `name` varchar(100) NOT NULL,
  `relation` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `transport`
--

CREATE TABLE `transport` (
  `id` int(255) NOT NULL,
  `Transport_Facility` varchar(255) NOT NULL,
  `Facility` varchar(255) NOT NULL,
  `school` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `transport_committee`
--

CREATE TABLE `transport_committee` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` longtext NOT NULL,
  `address` longtext NOT NULL,
  `contact` mediumtext NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `user_contact`
--

CREATE TABLE `user_contact` (
  `id` int(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `message` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `vice_principle`
--

CREATE TABLE `vice_principle` (
  `id` int(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `des2` longtext NOT NULL,
  `image` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `vice_principle`
--

INSERT INTO `vice_principle` (`id`, `name`, `des2`, `image`) VALUES
(1, '', '', '');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `about`
--
ALTER TABLE `about`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `academic`
--
ALTER TABLE `academic`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `admission`
--
ALTER TABLE `admission`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `certificate`
--
ALTER TABLE `certificate`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `chairman`
--
ALTER TABLE `chairman`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `committee-for-anti-sexual`
--
ALTER TABLE `committee-for-anti-sexual`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `contact`
--
ALTER TABLE `contact`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `contact1`
--
ALTER TABLE `contact1`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `footer_image`
--
ALTER TABLE `footer_image`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `founders`
--
ALTER TABLE `founders`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `founder_text`
--
ALTER TABLE `founder_text`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `gallery`
--
ALTER TABLE `gallery`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `gallery1`
--
ALTER TABLE `gallery1`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `home`
--
ALTER TABLE `home`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `home1`
--
ALTER TABLE `home1`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `home_slider`
--
ALTER TABLE `home_slider`
  ADD KEY `id` (`id`);

--
-- Indexes for table `infrastructure`
--
ALTER TABLE `infrastructure`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `infrastructure_bk`
--
ALTER TABLE `infrastructure_bk`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `institude`
--
ALTER TABLE `institude`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `kjohn_aim`
--
ALTER TABLE `kjohn_aim`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `library`
--
ALTER TABLE `library`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `login`
--
ALTER TABLE `login`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `managing_committee_text`
--
ALTER TABLE `managing_committee_text`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `mandatory_disclosure`
--
ALTER TABLE `mandatory_disclosure`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `member`
--
ALTER TABLE `member`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `mes_brothers`
--
ALTER TABLE `mes_brothers`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `nonteach`
--
ALTER TABLE `nonteach`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `offer`
--
ALTER TABLE `offer`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `principle`
--
ALTER TABLE `principle`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `professional`
--
ALTER TABLE `professional`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `pta`
--
ALTER TABLE `pta`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `recent_events`
--
ALTER TABLE `recent_events`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `recent_news`
--
ALTER TABLE `recent_news`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `school_fees_structure`
--
ALTER TABLE `school_fees_structure`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `school_incharge`
--
ALTER TABLE `school_incharge`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `school_info`
--
ALTER TABLE `school_info`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `school_managing_committee`
--
ALTER TABLE `school_managing_committee`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `school_particular`
--
ALTER TABLE `school_particular`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `staff_list`
--
ALTER TABLE `staff_list`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `staff_member`
--
ALTER TABLE `staff_member`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tblalbum`
--
ALTER TABLE `tblalbum`
  ADD PRIMARY KEY (`albumID`);

--
-- Indexes for table `tblimages`
--
ALTER TABLE `tblimages`
  ADD PRIMARY KEY (`imgID`);

--
-- Indexes for table `tbl_onlinereg`
--
ALTER TABLE `tbl_onlinereg`
  ADD PRIMARY KEY (`regid`);

--
-- Indexes for table `tcleave_record_data`
--
ALTER TABLE `tcleave_record_data`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tcleave_record_pdf`
--
ALTER TABLE `tcleave_record_pdf`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `testimonial`
--
ALTER TABLE `testimonial`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `transport`
--
ALTER TABLE `transport`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `transport_committee`
--
ALTER TABLE `transport_committee`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `user_contact`
--
ALTER TABLE `user_contact`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `vice_principle`
--
ALTER TABLE `vice_principle`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `about`
--
ALTER TABLE `about`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `academic`
--
ALTER TABLE `academic`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `admission`
--
ALTER TABLE `admission`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `certificate`
--
ALTER TABLE `certificate`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `chairman`
--
ALTER TABLE `chairman`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `committee-for-anti-sexual`
--
ALTER TABLE `committee-for-anti-sexual`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `contact`
--
ALTER TABLE `contact`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `contact1`
--
ALTER TABLE `contact1`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `footer_image`
--
ALTER TABLE `footer_image`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `founders`
--
ALTER TABLE `founders`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `founder_text`
--
ALTER TABLE `founder_text`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `gallery`
--
ALTER TABLE `gallery`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `gallery1`
--
ALTER TABLE `gallery1`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `home`
--
ALTER TABLE `home`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `home1`
--
ALTER TABLE `home1`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `home_slider`
--
ALTER TABLE `home_slider`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `infrastructure`
--
ALTER TABLE `infrastructure`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `infrastructure_bk`
--
ALTER TABLE `infrastructure_bk`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `institude`
--
ALTER TABLE `institude`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `kjohn_aim`
--
ALTER TABLE `kjohn_aim`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `library`
--
ALTER TABLE `library`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `login`
--
ALTER TABLE `login`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `managing_committee_text`
--
ALTER TABLE `managing_committee_text`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `mandatory_disclosure`
--
ALTER TABLE `mandatory_disclosure`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `member`
--
ALTER TABLE `member`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `mes_brothers`
--
ALTER TABLE `mes_brothers`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `nonteach`
--
ALTER TABLE `nonteach`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `offer`
--
ALTER TABLE `offer`
  MODIFY `id` int(3) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `principle`
--
ALTER TABLE `principle`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `professional`
--
ALTER TABLE `professional`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `pta`
--
ALTER TABLE `pta`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `recent_events`
--
ALTER TABLE `recent_events`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `recent_news`
--
ALTER TABLE `recent_news`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `school_fees_structure`
--
ALTER TABLE `school_fees_structure`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `school_incharge`
--
ALTER TABLE `school_incharge`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `school_info`
--
ALTER TABLE `school_info`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `school_managing_committee`
--
ALTER TABLE `school_managing_committee`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `school_particular`
--
ALTER TABLE `school_particular`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `staff_list`
--
ALTER TABLE `staff_list`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=63;

--
-- AUTO_INCREMENT for table `staff_member`
--
ALTER TABLE `staff_member`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `tblalbum`
--
ALTER TABLE `tblalbum`
  MODIFY `albumID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `tblimages`
--
ALTER TABLE `tblimages`
  MODIFY `imgID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=173;

--
-- AUTO_INCREMENT for table `tbl_onlinereg`
--
ALTER TABLE `tbl_onlinereg`
  MODIFY `regid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=165;

--
-- AUTO_INCREMENT for table `tcleave_record_data`
--
ALTER TABLE `tcleave_record_data`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tcleave_record_pdf`
--
ALTER TABLE `tcleave_record_pdf`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `testimonial`
--
ALTER TABLE `testimonial`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `transport`
--
ALTER TABLE `transport`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `transport_committee`
--
ALTER TABLE `transport_committee`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `user_contact`
--
ALTER TABLE `user_contact`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `vice_principle`
--
ALTER TABLE `vice_principle`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

CREATE TABLE IF NOT EXISTS `site_theme` (
  `id` INT NOT NULL PRIMARY KEY,
  `preset` VARCHAR(40) NOT NULL DEFAULT 'custom',
  `primary_color` VARCHAR(16) NOT NULL,
  `accent_color` VARCHAR(16) NOT NULL,
  `updated_at` VARCHAR(32) NOT NULL DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `admission_settings` (
  `id` INT NOT NULL PRIMARY KEY,
  `academic_year` VARCHAR(20) NOT NULL,
  `updated_at` VARCHAR(32) NOT NULL DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `admission_settings` (`id`, `academic_year`, `updated_at`) VALUES (1, '2026–27', '')
  ON DUPLICATE KEY UPDATE `id` = `id`;
