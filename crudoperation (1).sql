-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 05, 2024 at 03:07 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `crudoperation`
--

-- --------------------------------------------------------

--
-- Table structure for table `infoform`
--

CREATE TABLE `infoform` (
  `id` int(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `message` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `infoform`
--

INSERT INTO `infoform` (`id`, `name`, `email`, `message`) VALUES
(1, 'Amaan Ahmed', 'amaan.ahmed@example.com', 'I am interested in exploring your latest jewelry collection.'),
(2, 'Sara Williams', 'sara.w@business.com', 'Could you please provide more details about your corporate gifting options?'),
(3, 'Michael Smith', 'm.smith@techcorp.com', 'I would like to inquire about the shipping process for bulk orders.'),
(4, 'Emily Davis', 'emily.davis@designstudio.com', 'Your website design is very clean and professional. Keep up the good work!'),
(5, 'John Doe', 'john.doe@gmail.com', 'I had a great experience shopping on your website. Looking forward to more orders.');

-- --------------------------------------------------------

--
-- Table structure for table `jewellery`
--

CREATE TABLE `jewellery` (
  `id` int(22) NOT NULL,
  `name` varchar(225) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `jewellery`
--

INSERT INTO `jewellery` (`id`, `name`) VALUES
(2, 'Blush'),
(3, 'Concealer'),
(4, 'Primer'),
(5, 'Eyeshadow  Palette'),
(6, 'Liplose'),
(7, 'Foundation');

-- --------------------------------------------------------

--
-- Table structure for table `newlogin`
--

CREATE TABLE `newlogin` (
  `id` int(200) NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `user_role` varchar(50) NOT NULL DEFAULT 'user'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `newlogin`
--

INSERT INTO `newlogin` (`id`, `name`, `email`, `password`, `user_role`) VALUES
(2, 'aman', 'aman@gmail.com', 'aman', 'user'),
(3, 'a', 'a@gmail.com', 'a', 'user');

-- --------------------------------------------------------

--
-- Table structure for table `new_category`
--

CREATE TABLE `new_category` (
  `cat_id` int(22) NOT NULL,
  `cat_name` varchar(225) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `new_category`
--

INSERT INTO `new_category` (`cat_id`, `cat_name`) VALUES
(4, 'Earrings'),
(23, 'Neckleses'),
(24, 'Bracelets'),
(26, 'Rings');

-- --------------------------------------------------------

--
-- Table structure for table `new_product`
--

CREATE TABLE `new_product` (
  `id` int(22) NOT NULL,
  `name` varchar(255) NOT NULL,
  `category` int(200) NOT NULL,
  `description` varchar(200) NOT NULL,
  `price` int(225) DEFAULT NULL,
  `image` varchar(225) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `new_product`
--

INSERT INTO `new_product` (`id`, `name`, `category`, `description`, `price`, `image`) VALUES
(31, ' Grace Neckleses', 23, 'A dainty chain adorned with a radiant pearl pendant, symbolizing purity and timeless beauty. ', 67, 'necklace (7).jfif'),
(33, 'Golden Horizon', 23, ' This stunning necklace features a brilliant sunburst pendant, crafted from gold-plated metal and accented with tiny diamonds. ', 345, 'necklace (9).jfif'),
(36, 'Heart Neckleses', 23, ' A delicate silver necklace with a seashell charm, intricately designed to capture the essence of the ocean.', 45, 'necklace (11).jfif'),
(37, 'Starlit  Neckleses', 23, 'This celestial-inspired necklace features a crescent moon intertwined with twinkling stars. ', 45, 'necklace (1).jfif'),
(38, 'Asthetic Neckleses', 23, 'A timeless piece that combines old-world charm with modern sophistication, this necklace ', 89, 'necklace (10).jfif'),
(39, 'Vintage Allure', 23, 'A timeless piece that combines old-world charm with modern sophistication, this necklace features a vintage-style ', 890, 'necklace (8).jfif'),
(40, 'Twilight Radiance', 24, 'A sleek and minimalistic cuff bracelet in rose gold, featuring a single Swarovski crystal that catches the light like the evening sky', 560, 'bracelets (1).jfif'),
(41, 'Infinity Charm', 24, 'This elegant bracelet features a delicate infinity symbol, crafted from sterling silver and studded with small diamonds', 890, 'bracelets (4).jfif'),
(42, 'Sparkle Cuff', 24, 'A sleek rose gold cuff adorned with a single Swarovski crystal, perfect for adding a touch of elegance to any outfit.', 800, 'bracelets (6).jfif'),
(43, 'Forever Love', 24, 'A sterling silver bracelet featuring an infinity charm, symbolizing eternal love and connection.', 2300, 'bracelets (2).jfif'),
(44, 'Moonlight', 24, 'beauty of a moonlit night with the Moonlight Necklace, a stunning piece designed to evoke the tranquil glow of the moon. ', 780, 'bracelets (3).jfif'),
(46, 'Glow Braclet', 24, 'The Stellar Glow Bracelet radiates celestial charm with its delicate design. Crafted with a fine rose gold chain', 780, 'bracelets (5).jfif'),
(47, 'Engagement Ring', 26, 'This stunning vintage-style engagement ring showcases a round diamond at its center, surrounded by smaller diamonds', 4000, 'rings (3).jfif'),
(48, 'Solitaire Ring', 26, 'This exquisite diamond solitaire ring features a brilliant-cut diamond set in a sleek, polished white gold band.', 900, 'rings (4).jfif'),
(49, 'Diamond Halo Ring', 26, 'A dazzling halo of diamonds encircles the center stone in this exquisite diamond ring. Set in 14k white gold', 7000, 'rings (1).jfif'),
(50, 'Dreams  Ring', 26, ' A stunning representation of the night sky, this ring features a central oval diamond ', 2500, 'rings (6).jfif'),
(51, 'Elegance  Ring', 26, 'This classic diamond ring showcases a brilliant round diamond in a four-prong setting, complemented by a delicate band', 3000, 'rings (5).jfif'),
(53, 'Blossom Diamond Ring', 26, ' This captivating ring features a deep blue sapphire at its center, flanked by two sparkling diamond.', 3500, 'rings (2).jfif'),
(54, 'Elegance Earrings', 4, 'These delicate earrings feature a teardrop-shaped aquamarine gemstone, surrounded by a halo of tiny diamonds', 2300, 'earings (2).jfif'),
(55, 'Jhumka Elegance', 4, ' Embrace the essence of Indian heritage with these exquisite Traditional Jhumka Earrings. Crafted from high-quality brass ', 2400, 'earings (6).jfif'),
(56, 'Golden Sunset Drops', 4, ' Inspired by the warm hues of a sunset, these drop earrings feature a vibrant orange citrine gemstone, accented by delicate gold', 560, 'earings (4).jfif'),
(57, 'Elegant Cascade Earrings', 4, 'These stunning chandelier earrings feature cascading layers of pearls and crystals that sway gently with every movement. ', 320, 'earings (5).jfif'),
(58, 'Forest Hoops  ', 4, ' Crafted from sterling silver, these oversized hoops are adorned with intricate leaf patterns and tiny emerald accents', 150, 'earings (3).jfif'),
(59, 'Twirl Earrings', 4, 'These fun and playful earrings feature swirling gold hoops adorned with colorful enamel accents.', 550, 'earings (1).jfif');

-- --------------------------------------------------------

--
-- Table structure for table `new_product1`
--

CREATE TABLE `new_product1` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `category` int(200) NOT NULL,
  `description` varchar(200) NOT NULL,
  `price` int(224) DEFAULT NULL,
  `image` varchar(244) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `new_product1`
--

INSERT INTO `new_product1` (`id`, `name`, `category`, `description`, `price`, `image`) VALUES
(13, 'Lip Lose', 6, 'The Maybelline Lifter Gloss is infused with hyaluronic acid to hydrate and plump your lips.', 700, 'liplose (1).jfif'),
(14, 'Shine Lip Gloss', 6, 'Shine Lip Gloss provides a high-shine finish with a 3D gloss effect, giving your lips a fuller, plumper appearance.', 800, 'liplose (2).jfif'),
(18, 'Concealer', 3, 'The Maybelline Fit Me Concealer offers a natural finish with a lightweight, oil-free formula that provides medium coverage. ', 1500, 'concelar (1).jfif'),
(19, 'Longwear Concealer', 3, 'Longwear Concealer is a professional-grade, long-lasting concealer that delivers up to 15 hours of full coverage.', 1900, 'concelar (10).jfif'),
(20, 'HD Concealer ', 3, 'Concealer provides high coverage with a natural, satin-matte finish. Its formula is enriched with vitamin E,', 800, 'concelar (11).jfif'),
(21, 'Overachiever Concealer', 3, 'The Huda Beauty Overachiever Concealer is a high-coverage, creamy concealer designed to provide flawless coverage while nourishing the skin.', 1200, 'concelar (8).jfif'),
(22, ' Full Wear Concealer', 3, ' Full Wear Concealer delivers high coverage and a long-lasting, matte finish. The waterproof formula ensures that it stays in place all day.', 6000, 'concelar (7).jfif'),
(23, 'Longwear Concealer', 3, 'Longwear Concealer provides a lightweight yet full-coverage finish. It offers up to 15 hours of wear, making it perfect for long days. ', 2200, 'concelar (9).jfif'),
(24, 'Makeup Butter Gloss', 6, 'Butter Gloss offers a creamy, buttery smooth texture that leaves your lips soft and shiny. Available in a wide range of deliciously sweet shades,.', 250, 'liplose (3).jfif'),
(25, 'Plumping Lip Gloss', 6, 'Huda Beauty’s Silk Balm is a hydrating, plumping lip gloss that gives your lips a silky-smooth finish. Infused with hyaluronic ', 340, 'liplose (4).jfif'),
(26, 'Lip Luminizer', 6, 'The Fenty Beauty Gloss Bomb is a cult favorite for a reason. Its high-shine formula gives lips a fuller, smoother appearance with a universally flattering tint. ', 550, 'liplose (5).jfif'),
(27, 'Liplose', 6, 'The Fenty Beauty Gloss Bomb is a cult favorite for a reason. Its high-shine formula gives lips a fuller, smoother appearance with a universally flattering tint', 450, 'blush (9).jfif'),
(28, 'Fit Me Blush', 2, 'The Maybelline Fit Me Blush provides a natural flush of color with a lightweight formula that blends effortlessly. ', 650, 'blush (8).jfif'),
(29, ' Rouge Blusher', 2, 'Rouge Blusher offers a soft, silky texture that glides on smoothly for a radiant finish. This blush is formulated to provide long-lasting color, ensuring your cheeks look fresh', 1000, 'blush (6).jfif'),
(30, 'Powder Blush', 2, 'Powder Blush is a highly pigmented formula that delivers buildable coverage, allowing you to achieve everything from a soft flush to a bold pop of color. ', 850, 'blush (7).jfif'),
(31, ' Paris Le Bar A Blush', 2, 'Le Bar A Blush features a lightweight, silky texture that provides a beautiful, radiant finish. This blush is designed to be easily blendable and buildable', 1300, 'blush (9).jfif'),
(32, 'Blush Duo', 2, 'Blush Duo includes two complementing shades that blend effortlessly for a perfect flush of color. The lightweight, silky formula provides smooth ', 1500, 'blush (1).jfif'),
(33, 'Dark Blush', 2, ' \"Dark blush\" typically refers to a rich, deep shade of pink or rosy hue that leans towards a darker tone.', 3500, 'eyeshadoplates (5).jfif'),
(34, 'Glamour Muse', 5, 'Catering to all skin tones and types, ensuring that everyone finds their perfect shade and product.', 2500, 'eyeshadoplates (1).jfif'),
(35, 'Sunset Bliss', 5, 'Capture the beauty of a sunset with this warm-toned palette featuring shades of coral, peach, and soft gold.', 3400, 'eyeshadoplates (4).jfif'),
(36, 'Mystic Forest', 5, ' Embrace the enchanting hues of the forest with this earthy palette. Featuring deep greens, rich browns, and a pop of shimmering gold, Mystic Forest ', 2300, 'eyeshadoplates (2).jfif'),
(37, 'Cosmic Dreams', 5, 'Journey into the galaxy with Cosmic Dreams, a palette that showcases vibrant shades of blue, purple, and silver. Each shade is highly pigmented ', 2600, 'eyeshadoplates (3).jfif'),
(38, 'Glamour Nights ', 5, 'Elevate your evening makeup with Glamour Nights. This elegant palette features sultry shades of black, burgundy, and shimmering champagne.', 2800, 'eyeshadoplates (7).jfif'),
(39, 'Bold & Bright', 5, 'Unleash your creativity with Bold & Bright, a fun palette that includes vibrant shades of orange, teal, and fuchsia. Designed for those who love to experiment.', 2500, 'eyeshadoplates (6).jfif'),
(40, 'Flawless Finish Primer', 4, 'Achieve a smooth canvas for makeup application with the Flawless Finish Primer. This lightweight formula blurs imperfections and minimizes', 2300, 'primer (2).jfif'),
(41, ' Illuminating Primer', 4, ' Illuminate your complexion with the Glow Getter Illuminating Primer. This radiant formula adds a subtle glow to your skin while providing a perfect base for foundation. ', 2450, 'primer (1).jfif'),
(42, 'Correcting Primer', 4, 'Even out your skin tone with the Color Correcting Primer. Available in multiple shades to target specific concerns, this primer neutralizes .', 4500, 'primer (5).jfif'),
(43, 'Primer', 4, 'A primer is a short strand of nucleic acid, typically DNA or RNA, that serves as a starting point for DNA synthesis.', 1200, 'primer (4).jfif'),
(44, 'Oligo dT Primer', 4, ' Oligo dT primers are commonly used for reverse transcription of eukaryotic mRNA. They bind to the poly-A tail of mRNA.', 3400, 'primer (3).jfif'),
(46, 'Hexamer Primer', 4, ': Random hexamer primers are short DNA sequences of random bases that are used for the initiation of cDNA synthesis from RNA templates. ', 2300, 'liplose (5).jfif'),
(47, 'Lumina Glow Foundation', 7, 'This lightweight foundation is infused with natural botanical extracts to hydrate and brighten your skin. Lumina Glow Foundation', 1500, 'concelar (9).jfif'),
(48, 'Touch Liquid Foundation', 7, ' Experience the silky smooth texture of Velvet Touch Liquid Foundation. This full-coverage foundation is designed ', 230, 'concelar (11).jfif'),
(49, 'Mineral Foundation', 7, ' Pure Radiance Mineral Foundation offers a natural, breathable finish. This mineral-based formula is ideal for sensitive skin', 2500, 'foundaton (3).jpg'),
(50, 'Matte Foundation', 7, 'love a flawless matte finish, Infinity Matte Foundation is your go-to. This oil-free formula controls shine ', 2400, 'foundaton (2).jpg'),
(51, 'Cream Foundation', 7, ' Silk Blend Cream Foundation offers a luxurious feel with its creamy texture that glides smoothly onto the skin. ', 1500, 'foundaton (7).jpg'),
(52, 'Glow Organic Foundation', 7, ' Eco-Glow Organic Foundation is made with 100% natural ingredients, perfect for eco-conscious beauty enthusiasts. ', 2400, 'foundaton (6).jpg');

-- --------------------------------------------------------

--
-- Table structure for table `order_manager`
--

CREATE TABLE `order_manager` (
  `id` int(11) NOT NULL,
  `Full_Name` varchar(100) DEFAULT NULL,
  `Phone_No` int(11) DEFAULT NULL,
  `Address` varchar(100) DEFAULT NULL,
  `Pay_Mode` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `order_manager`
--

INSERT INTO `order_manager` (`id`, `Full_Name`, `Phone_No`, `Address`, `Pay_Mode`) VALUES
(2, 'azan juttt motio', 2147483647, 'baldia', 'yu908'),
(4, 'Azan', 2147483647, 'Nazimabad', 'COD');

-- --------------------------------------------------------

--
-- Table structure for table `user_orders`
--

CREATE TABLE `user_orders` (
  `id` int(11) NOT NULL,
  `Order_Id` int(11) DEFAULT NULL,
  `Item_Name` varchar(200) DEFAULT NULL,
  `Price` int(11) DEFAULT NULL,
  `Quantity` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user_orders`
--

INSERT INTO `user_orders` (`id`, `Order_Id`, `Item_Name`, `Price`, `Quantity`) VALUES
(2, 3, 'Diamond', 34, 2),
(3, 3, 'Solitaire Ring', 1000, 3),
(4, 4, 'Moonlight', 780, 1);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `infoform`
--
ALTER TABLE `infoform`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `jewellery`
--
ALTER TABLE `jewellery`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `newlogin`
--
ALTER TABLE `newlogin`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `new_category`
--
ALTER TABLE `new_category`
  ADD PRIMARY KEY (`cat_id`);

--
-- Indexes for table `new_product`
--
ALTER TABLE `new_product`
  ADD PRIMARY KEY (`id`),
  ADD KEY `new_product_ibfk_1` (`category`);

--
-- Indexes for table `new_product1`
--
ALTER TABLE `new_product1`
  ADD PRIMARY KEY (`id`),
  ADD KEY `new_product1_ibfk_1` (`category`);

--
-- Indexes for table `order_manager`
--
ALTER TABLE `order_manager`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `user_orders`
--
ALTER TABLE `user_orders`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `infoform`
--
ALTER TABLE `infoform`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=40;

--
-- AUTO_INCREMENT for table `jewellery`
--
ALTER TABLE `jewellery`
  MODIFY `id` int(22) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `newlogin`
--
ALTER TABLE `newlogin`
  MODIFY `id` int(200) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `new_category`
--
ALTER TABLE `new_category`
  MODIFY `cat_id` int(22) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT for table `new_product`
--
ALTER TABLE `new_product`
  MODIFY `id` int(22) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=60;

--
-- AUTO_INCREMENT for table `new_product1`
--
ALTER TABLE `new_product1`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=53;

--
-- AUTO_INCREMENT for table `order_manager`
--
ALTER TABLE `order_manager`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `user_orders`
--
ALTER TABLE `user_orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `new_product`
--
ALTER TABLE `new_product`
  ADD CONSTRAINT `new_product_ibfk_1` FOREIGN KEY (`category`) REFERENCES `new_category` (`cat_id`);

--
-- Constraints for table `new_product1`
--
ALTER TABLE `new_product1`
  ADD CONSTRAINT `new_product1_ibfk_1` FOREIGN KEY (`category`) REFERENCES `jewellery` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
