-- phpMyAdmin SQL Dump
-- version 5.1.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 05, 2022 at 12:45 PM
-- Server version: 10.4.24-MariaDB
-- PHP Version: 7.4.29

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `bookshop`
--

-- --------------------------------------------------------

--
-- Table structure for table `author`
--

CREATE TABLE `author` (
  `authorid` int(10) UNSIGNED NOT NULL,
  `author_name` varchar(60) COLLATE latin1_general_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_general_ci;

--
-- Dumping data for table `author`
--

INSERT INTO `author` (`authorid`, `author_name`) VALUES
(1, 'R.K. NARAYAN'),
(2, 'Sahitya'),
(3, 'SEKHAR BANDYOPADHYAY'),
(4, 'Jawaharlal Nehru'),
(5, 'Ruskin Bond'),
(6, 'A. P. J. Abdul Kalam'),
(7, 'P.L. Rawat'),
(8, 'Wendy Williams'),
(9, 'Norman Lewis'),
(10, 'Sudha Murty'),
(11, 'Chandra Padmanabhan'),
(12, 'Téa Obreht'),
(13, 'John Dewey'),
(14, 'John C. Holt'),
(15, 'Michael Pollan'),
(16, 'James Clear'),
(17, 'Quiara Alegría Hudes.'),
(18, 'Kelly Barnhill'),
(19, 'Bipan Chandra'),
(20, 'Robert Kiyosaki'),
(21, 'Y.K. Singh'),
(22, 'Stephen Wiacek'),
(23, 'Carol S. Dweck'),
(24, 'Paulo Coelho'),
(25, 'Rhonda Byrne'),
(26, 'Rabindranath Tagore'),
(27, 'Randy Pausch'),
(28, 'Brian K. Vaughan'),
(29, 'Atal Bihari Vajpayee'),
(30, 'Walter Isaacson'),
(31, 'Bhagat Singh'),
(32, 'Mahatma Gandhi'),
(33, 'Boria Majumdar and Sachin Tendulka');

-- --------------------------------------------------------

--
-- Table structure for table `books`
--

CREATE TABLE `books` (
  `book_isbn` varchar(20) COLLATE latin1_general_ci NOT NULL,
  `book_title` varchar(60) COLLATE latin1_general_ci DEFAULT NULL,
  `book_author` varchar(60) COLLATE latin1_general_ci DEFAULT NULL,
  `book_image` varchar(40) COLLATE latin1_general_ci DEFAULT NULL,
  `book_descr` longtext COLLATE latin1_general_ci DEFAULT NULL,
  `book_price` decimal(6,2) NOT NULL,
  `categoryid` int(10) DEFAULT NULL,
  `book_stock` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_general_ci;

--
-- Dumping data for table `books`
--

INSERT INTO `books` (`book_isbn`, `book_title`, `book_author`, `book_image`, `book_descr`, `book_price`, `categoryid`, `book_stock`) VALUES
('BN1651048700', 'The Girl Who Drank the Moon', 'Kelly Barnhill', 'BOOK-1651048700.jpg', 'A volcano, quiet for centuries, rumbles just beneath the earth\'s surface. And the woman with the Tiger\'s heart is on the prowl', '100.00', 2, 400),
('BN1651048872', 'The Discovery of India', 'Jawaharlal Nehru', 'BOOK-1651048872.jpg', 'In this work of prodigious scope and scholarship, one of the greatest figures of Indian history unfolds the panorama of the country\'s rich and complex past', '250.00', 1, 499),
('BN1651049291', 'History of modern india', 'Bipan Chandra', 'BOOK-1651049291.jpg', 'History of Modern India, by Bipin Chandra, one of the most popular and renowned author, focuses more on the economic, religious, and social history of India ...', '200.00', 12, 644),
('BN1651049834', 'Atomic Habits', 'James Clear', 'BOOK-1651049834.webp', 'No matter your goals, Atomic Habits offers a proven framework for improving--every day.', '200.00', 4, 300),
('BN1651049989', 'Great Stories for Children', 'Ruskin Bond', 'BOOK-1651049989.jpg', 'Great Stories for Children is a potpourri of short stories that effectively transports the reader to the fascinating world of its endearing characters', '150.00', 2, 350),
('BN1651050251', 'In Defense of Food', 'Michael Pollan', 'BOOK-1651050251.jpg', 'In Defense of Food: An Eater\'s Manifesto is a 2008 book by journalist and activist Michael Pollan.', '200.00', 6, 450),
('BN1651050646', 'Rich Dad Poor Dad', 'Robert Kiyosaki', 'BOOK-1651050646.webp', 'Rich Dad Poor Dad is a 1997 book written by Robert T. Kiyosaki and Sharon Lechter. It advocates the importance of financial literacy,', '299.00', 13, 400),
('BN1651052126', 'Grandma\'s Bag of Stories', 'Sudha Murty', 'BOOK-1651052126.jpg', 'Who can resist a good story, especially when it\'s being told by Grandma', '150.00', 2, 498),
('BN1651052279', 'The Magic of the Lost Temple', 'Sudha Murty', 'BOOK-1651052279.jpg', 'City girl Nooni is surprised at the pace of life in her grandparents\' village in Karnataka.', '225.00', 2, 350),
('BN1651052738', 'The Marvel Book', 'Stephen Wiacek', 'BOOK-1651052738.webp', 'One Marvel book to guide them all.The Marvel Book charts an exhilarating course through the fascinating, dynamic and awe-inspiring Marvel Comics universe', '748.00', 14, 200),
('BN1651083888', 'Mindset', 'Carol S. Dweck', 'BOOK-1651083888.jpg', 'World-renowned Stanford University psychologist Carol Dweck, in decades of research on achievement and success, has discovered a truly groundbreaking idea-the power of our mindset', '300.00', 12, 450),
('BN1651214615', 'The Alchemist', 'Paulo Coelho', 'BOOK-1651214615.jpg', 'Paulo Coelho\'s enchanting novel has inspired a devoted following around the world.', '149.00', 10, 350),
('BN1651215002', 'The Secret', 'Rhonda Byrne', 'BOOK-1651215002.jpg', 'The worldwide bestselling phenomenon that has helped millions tap the power of the law that governs all our lives to create—intentionally and effortlessly—a joyful life.', '250.00', 15, 160),
('BN1651215715', 'Gitanjali', 'Rabindranath Tagore', 'BOOK-1651215715.jpg', 'Gitanjali is a collection of poems by the Bengali poet Rabindranath Tagore.', '105.00', 16, 500),
('BN1651216269', 'Wings of Fire', 'A. P. J. Abdul Kalam', 'BOOK-1651216269.jpg', 'Wings of Fire (1999), is the autobiography of the Missile Man of India and President of India, Dr. A. P. J. Abdul Kalam. It was written by him and Arun Tiwari.', '149.00', 17, 500),
('BN1651217800', 'dosai', 'Chandra Padmanabhan', 'BOOK-1651217800.png', 'In her fifth cookbook, Chandra Padmanabhan shares the secret of creating perfect Dosais ranging from the tricky Ravai Dosai,', '148.00', 6, 366),
('BN1651218870', 'The Gardener', 'Rabindranath Tagore', 'BOOK-1651218870.jpg', '\"The Gardener is a song filled with the idea of love and unity of humanity with Universe. It was one of the best Tagore\'s poetry books, also known as the book of love.', '330.00', 16, 430),
('BN1651219103', 'Stray Birds', 'Rabindranath Tagore', 'BOOK-1651219103.jpg', 'After his return from Japan, Rabindranath Tagore, the first Asian Nobel Laureate, brought out English versions of his own Bengali originals', '95.00', 16, 450),
('BN1651219513', 'The Last Lecture', 'Randy Pausch', 'BOOK-1651219513.jpg', 'The Last Lecture is a 2008 New York Times best-selling book co-authored by Randy Pausch—a professor of computer science', '80.00', 12, 80),
('BN1651415902', 'saga', 'Brian K. Vaughan', 'BOOK-1651415902.jpg', 'The smash-hit ongoing epic continues! Thanks to her star-crossed parents Marko and Alana,', '557.00', 10, 200),
('BN1651416308', 'Meri Ekyavan Kavitayen', 'Atal Bihari Vajpayee', 'BOOK-1651416308.jpg', '???? ?? ????? ???????????? ??? ??? ??? ?????? ??????? ?? ??????? ?? ??????- \"???? ??????? ???????\" ???? ??? ??? ??, ?? ????, ?? ??? ?? ????? ????, ??? ???????? ?? ????? ??? ??????? ?? ???? ????, ???? ??? ??? ? ??? ???? ??? ???? ???? ??? ???? ????-??? ?? ????? ??? ????? ???? ??????? ?? ???, ??? ??? ????? ???? ??, ???? ???? ????? ?? ???, ???? ??? ??? ??? ????? ??-?? ?? ??? ???? ???? ??? ???? - (??? ?????? ??)', '220.00', 16, 350),
('BN1651416726', 'Einstein: His Life and Universe', 'Walter Isaacson', 'BOOK-1651416726.jpg', 'Einstein: His Life and Universe is a non-fiction book authored by American historian and journalist Walter Isaacson.', '499.00', 17, 300),
('BN1651416996', 'Why I Am an Atheist', 'Bhagat Singh', 'BOOK-1651416996.jpg', 'Why I Am an Atheist is an essay written by Indian revolutionary Bhagat Singh in 1930 in Lahore Central Jail.', '190.00', 17, 0),
('BN1651417301', 'Satya ke Prayog', 'Mahatma Gandhi', 'BOOK-1651417301.jpg', 'The Story of My Experiments with Truth is the autobiography of Mahatma Gandhi, covering his life from early childhood through to 1921.', '155.00', 17, 350),
('BN1651417516', 'Playing It My Way', 'Boria Majumdar and Sachin Tendulka', 'BOOK-1651417516.webp', 'Playing It My Way is the autobiography of former Indian cricketer Sachin Tendulkar. It was launched on 5 November 2014 in Mumbai.', '100.00', 17, 299);

-- --------------------------------------------------------

--
-- Table structure for table `category`
--

CREATE TABLE `category` (
  `categoryid` int(10) NOT NULL,
  `category_name` varchar(60) COLLATE latin1_general_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_general_ci;

--
-- Dumping data for table `category`
--

INSERT INTO `category` (`categoryid`, `category_name`) VALUES
(1, 'Fiction'),
(2, 'Children'),
(4, 'Health And Diet'),
(5, 'Arts And Entertainments'),
(6, 'Cooking,Food And Drink'),
(9, 'Non-Fiction'),
(10, 'Novel'),
(11, 'History'),
(12, 'Educational'),
(13, 'Motivational'),
(14, 'comics'),
(15, 'mystery'),
(16, 'Poem'),
(17, 'autobiography and biography');

-- --------------------------------------------------------

--
-- Table structure for table `customers`
--

CREATE TABLE `customers` (
  `id` int(10) NOT NULL,
  `firstname` varchar(40) NOT NULL,
  `lastname` varchar(40) NOT NULL,
  `email` varchar(40) NOT NULL,
  `password` varchar(40) NOT NULL,
  `address` varchar(120) NOT NULL,
  `city` varchar(40) NOT NULL,
  `zipcode` varchar(40) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `customers`
--

INSERT INTO `customers` (`id`, `firstname`, `lastname`, `email`, `password`, `address`, `city`, `zipcode`) VALUES
(1, 'maithili', 'sontakke', 'sontakkemaithili@gmail.com', 'smsontakke20', 'murmadi road lakhani', 'bhandara', '441804'),
(2, 'riya', 'barai', 'riyabarai2002@gmail.com', 'riya@0403', 'rajendra ward Mohadi', 'Mohadi', '441909'),
(3, 'Ritesh', 'Jangir', 'imriteshjangir@gmail.com', 'Password@143', 'Sahakar Nagar', 'Bhandara', '441904');

-- --------------------------------------------------------

--
-- Table structure for table `expert`
--

CREATE TABLE `expert` (
  `name` varchar(20) COLLATE latin1_general_ci NOT NULL,
  `pass` varchar(40) COLLATE latin1_general_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `manager`
--

CREATE TABLE `manager` (
  `name` varchar(20) COLLATE latin1_general_ci NOT NULL,
  `pass` varchar(40) COLLATE latin1_general_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_general_ci;

--
-- Dumping data for table `manager`
--

INSERT INTO `manager` (`name`, `pass`) VALUES
('manager', 'manager');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(10) NOT NULL,
  `customerid` int(10) UNSIGNED NOT NULL,
  `productid` varchar(50) COLLATE latin1_general_ci NOT NULL,
  `quantity` tinyint(3) UNSIGNED NOT NULL,
  `invoice` varchar(50) COLLATE latin1_general_ci DEFAULT NULL,
  `status` int(11) NOT NULL DEFAULT 1,
  `order_date` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `customerid`, `productid`, `quantity`, `invoice`, `status`, `order_date`) VALUES
(1, 3, 'BN1651417516', 1, 'INV-1651745454000', 1, '2022-05-05 15:40:54'),
(2, 3, 'BN1651048872', 1, 'INV-1651745454000', 1, '2022-05-05 15:40:54'),
(3, 3, 'BN1651416726', 40, 'INV-1651745554000', 1, '2022-05-05 15:42:34'),
(4, 3, 'BN1651049291', 11, 'INV-1651746286000', 1, '2022-05-05 15:54:46'),
(5, 3, 'BN1651052126', 1, 'INV-1651746553000', 1, '2022-05-05 15:59:13');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `author`
--
ALTER TABLE `author`
  ADD PRIMARY KEY (`authorid`);

--
-- Indexes for table `books`
--
ALTER TABLE `books`
  ADD PRIMARY KEY (`book_isbn`);

--
-- Indexes for table `category`
--
ALTER TABLE `category`
  ADD PRIMARY KEY (`categoryid`);

--
-- Indexes for table `customers`
--
ALTER TABLE `customers`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `author`
--
ALTER TABLE `author`
  MODIFY `authorid` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=34;

--
-- AUTO_INCREMENT for table `category`
--
ALTER TABLE `category`
  MODIFY `categoryid` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `customers`
--
ALTER TABLE `customers`
  MODIFY `id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
