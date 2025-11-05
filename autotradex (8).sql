-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 27, 2024 at 10:42 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `autotradex`
--

-- --------------------------------------------------------

--
-- Table structure for table `customer`
--

CREATE TABLE `customer` (
  `ID` int(10) NOT NULL,
  `Name` varchar(30) NOT NULL,
  `Address` varchar(40) NOT NULL,
  `city` varchar(40) NOT NULL,
  `state` varchar(40) NOT NULL,
  `zip` varchar(40) NOT NULL,
  `Email` varchar(40) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `customer`
--

INSERT INTO `customer` (`ID`, `Name`, `Address`, `city`, `state`, `zip`, `Email`) VALUES
(83, 'Sabbir Mirza', 'amtola', 'Barishal', 'barishal', '8200', 'shmirza13@gmail.com'),
(84, 'Rakibul Rafi', 'Gram', 'Uttara', 'Dhaka', '8200', 'rakibul@gmail.com'),
(85, 'Rafi', 'Khilkhet', 'Dhaka', 'Dhaka', '1230', 'rafi@gmail.com'),
(86, 'sabbir', 'mohakhali mor', 'Barishal', 'Barishal Sadar', '1200', 'sabbir13@gmail.com'),
(87, 'fahmid', 'Uttara', 'Dhaka', 'Dhaka', '1230', 'fahmidfaiza@gmail.com');

-- --------------------------------------------------------

--
-- Table structure for table `customer_query`
--

CREATE TABLE `customer_query` (
  `cust_id` int(30) NOT NULL,
  `name` varchar(30) NOT NULL,
  `queries` varchar(500) NOT NULL,
  `reply` varchar(500) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `customer_query`
--

INSERT INTO `customer_query` (`cust_id`, `name`, `queries`, `reply`) VALUES
(42, 'tomal', 'cg gg', NULL),
(43, 'Meem', 'I have no money to buy', 'Solved!'),
(44, 'Radito', 'I have no one(Aysha) to pick in my car...', 'Shila is available Sir');

-- --------------------------------------------------------

--
-- Table structure for table `customer_takes_service`
--

CREATE TABLE `customer_takes_service` (
  `ID` int(10) NOT NULL,
  `Name` varchar(30) NOT NULL,
  `Address` varchar(40) NOT NULL,
  `Email` varchar(40) NOT NULL,
  `NID_number` int(20) NOT NULL,
  `phn_number` int(11) NOT NULL,
  `car_model` varchar(30) NOT NULL,
  `car_year` int(4) NOT NULL,
  `description` varchar(200) NOT NULL,
  `ask_price` int(13) NOT NULL,
  `photos` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `customer_takes_service`
--

INSERT INTO `customer_takes_service` (`ID`, `Name`, `Address`, `Email`, `NID_number`, `phn_number`, `car_model`, `car_year`, `description`, `ask_price`, `photos`) VALUES
(83, 'Sabbir Mirza', 'amtola', 'shmirza13@gmail.com', 0, 0, '', 0, '', 0, ''),
(84, 'Rakibul Rafi', 'Gram', 'rakibul@gmail.com', 0, 0, '', 0, '', 0, ''),
(85, 'Redwanur Rahman', 'house-512, abc elaka', 'redwanur.rahman@g.bracu.ac.bd', 2147483647, 1535114055, 'toyora supra mk4', 2002, 'mint condition.', 12345678, 'Array'),
(86, 'Redwanur Rahman', 'house-512, abc elaka', 'redwanur.rahman@g.bracu.ac.bd', 2147483647, 1535114055, 'toyora supra mk4', 2002, 'mint condition.', 12345678, 'Array'),
(87, 'Redwanur Rahman', 'house-512, abc elaka', 'redwanur.rahman@g.bracu.ac.bd', 2147483647, 1535114055, 'toyora supra mk4', 2002, 'ho-jo-bo-ro-lo!', 1234567, 'Array'),
(88, 'Redwanur Rahman', 'house-512, abc elaka', 'redwanur.rahman@g.bracu.ac.bd', 2147483647, 1535114055, 'toyora supra mk5', 2002, 'Hmmmm.', 10000000, 'Array'),
(89, 'Redwanur Rahman', 'house-512, abc elaka', 'redwanur.rahman@g.bracu.ac.bd', 2147483647, 1535114055, 'toyora supra mk5', 2004, 'as like new.', 10000000, 'Array'),
(90, 'Redwanur Rahman', 'house-512, abc elaka', 'redwanur.rahman@g.bracu.ac.bd', 2147483647, 1535114055, 'bmw abc', 2024, 'abcd efgh.', 60000000, 'Array'),
(91, 'Rafi', 'Uttara', 'rafi@gmail.com', 12143141, 12334444, 'Rikshaw', 2020, 'ADsafbagsba', 15000, 'Array'),
(92, 'Redwan', 'Uttara', 'rafi@gmail.com', 12143141, 12334444, 'tesla', 2020, 'I want shillaaaaa', 120000, 'Array');

-- --------------------------------------------------------

--
-- Table structure for table `employee`
--

CREATE TABLE `employee` (
  `Employee_ID` int(10) NOT NULL,
  `Name` varchar(100) NOT NULL,
  `Email` varchar(50) NOT NULL,
  `Designation` varchar(200) NOT NULL,
  `Phone_No` int(15) NOT NULL,
  `Outlet` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `employee`
--

INSERT INTO `employee` (`Employee_ID`, `Name`, `Email`, `Designation`, `Phone_No`, `Outlet`) VALUES
(30, 'hafiz', 'hafiz@gmail.com', 'mechanic', 12345, 'Banani'),
(31, 'hafiz', 'hafiz@gmail.com', 'service advisor', 2147483647, 'dhanmondi'),
(32, 'fazeme', 'farzana2003@gmail.com', 'sales associate', 12345, 'banani'),
(35, 'Maliha', 'malihasiam@gmail.com', 'sales', 123455667, 'Mogbazar');

-- --------------------------------------------------------

--
-- Table structure for table `payment`
--

CREATE TABLE `payment` (
  `transaction_id` int(10) NOT NULL,
  `name` varchar(40) NOT NULL,
  `email` varchar(80) NOT NULL,
  `card_name` varchar(20) NOT NULL,
  `card_number` varchar(20) NOT NULL,
  `cvv` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `payment`
--

INSERT INTO `payment` (`transaction_id`, `name`, `email`, `card_name`, `card_number`, `cvv`) VALUES
(18, 'Sabbir Mirza', 'shmirza13@gmail.com', 'sabbir', '1212121212121212', '121'),
(19, 'Rakibul Rafi', 'rakibul@gmail.com', 'Rafi', '123131313', '123'),
(20, 'Rafi', 'rafi@gmail.com', 'rafi', '111111111112346', '222'),
(21, 'sabbir', 'sabbir13@gmail.com', 'sabbir', '1111122222333333', '112'),
(22, 'fahmid', 'fahmidfaiza@gmail.com', 'faiza', '11122211111222', '333');

-- --------------------------------------------------------

--
-- Table structure for table `services`
--

CREATE TABLE `services` (
  `ID` int(10) NOT NULL,
  `Cost` int(10) NOT NULL,
  `Description` varchar(100) NOT NULL,
  `s_type` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `idUsers` int(15) NOT NULL,
  `uidUsers` text NOT NULL,
  `emailUsers` text NOT NULL,
  `pwdUsers` varchar(50) NOT NULL,
  `admin` tinyint(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`idUsers`, `uidUsers`, `emailUsers`, `pwdUsers`, `admin`) VALUES
(3, 'dany67', 'abh12@gmail.com', '12345', 0),
(6, 'Meem', 'meem@gmail.com', '$2y$10$cfeupWhFae.jFcH8h77HJuMiz.0ONO0N0La7pnmoYg3', 0),
(8, 'rafi', 'rafi@email.com', '12345', 1),
(9, 'redwan', 'readwan1@gmail.com', 'qwert', 0),
(10, 'rakjo', 'rakjo@gmail.com', 'asdf', 0),
(11, 'sabbir', 'sabbir13@gmail.com', '1313', 0),
(12, 'fahmid', 'fahmidfaiza@gmail.com', '696969', 0),
(13, 'user', 'user@gmail.com', '123456', 0);

-- --------------------------------------------------------

--
-- Table structure for table `vehicle`
--

CREATE TABLE `vehicle` (
  `vehicle_id` int(10) NOT NULL,
  `model` varchar(10) NOT NULL,
  `make` varchar(10) NOT NULL,
  `model_year` int(10) NOT NULL,
  `engine_power` varchar(10) NOT NULL,
  `price` int(15) NOT NULL,
  `condition` varchar(10) NOT NULL,
  `mileage` int(10) NOT NULL,
  `capacity` int(10) NOT NULL,
  `img_src` text NOT NULL,
  `model_detail` varchar(20) NOT NULL,
  `rent_rate` int(5) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `vehicle`
--

INSERT INTO `vehicle` (`vehicle_id`, `model`, `make`, `model_year`, `engine_power`, `price`, `condition`, `mileage`, `capacity`, `img_src`, `model_detail`, `rent_rate`) VALUES
(1, 'Toyota', 'China', 2018, '700hp', 2000000, 'New', 100, 4, 'Images\\21c26b5c13b1857848913e94ca2b3322.jpg', 'Supra', 2000),
(2, 'Tata', 'India', 2022, '600hp', 1500000, 'new', 80, 5, 'Images\\d6b7fe7ed06e5b843b7f4aaee37530bb.jpg', 'Manza', 3000),
(3, 'Marcedes', 'Germany', 2021, '1000hp', 4000000, 'New', 200, 4, 'Images\\8ff8d5d085bdb5ee74f952467869fb3d.jpg', 'Benz', 1000),
(4, 'Audi', 'Germany', 2020, '900hp', 1000000, 'New', 800, 4, 'Images\\722c7b2f02f906c72530f6c78d83f7fa.jpg', 'Q7', NULL),
(5, 'Ferrari', 'Australia', 2019, '700hp', 4000000, 'New', 800, 4, 'Images\\8b6cba8e23abef0c9f02ec32f6d732e3.jpg', 'SUV', 5000),
(6, 'Porche', 'Germany', 2021, '1000hp', 2000000, 'New', 800, 4, 'Images\\a13dc19b63d3b3a5e780e0a0efec901d.jpg', 'Taycan 4s', 3000),
(8, 'Porche', 'Germany', 2021, '1000hp', 4000000, 'New', 100, 2, 'Images\\53370d8a4fc590a866da51c036382d17.jpg', '911 Turbo', NULL),
(9, 'Honda', 'Australia', 2016, '1000hp', 2500000, 'New', 100, 5, 'Images\\cf8571c1723378d13e22a3ff42c66a24.jpg', 'CRV', 1000),
(10, 'Ford', 'Japan', 2023, '700hp', 4000000, 'New', 120, 6, 'Images\\f7ae4215b86b5544cc1a31d9489dda3b.jpg', 'Escape', 2000),
(24, 'Tesla', 'USA', 2020, '1200', 12222, 'New', 2400, 4, 'Images/662cdef39c66e.jpg', 'xxx', 5000),
(25, 'Subaru', 'Japan', 2021, '400', 40000, 'New', 4000, 4, 'Images/662cfe1614ecf.jpg', 'Wrx Sti', NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `customer`
--
ALTER TABLE `customer`
  ADD PRIMARY KEY (`ID`);

--
-- Indexes for table `customer_query`
--
ALTER TABLE `customer_query`
  ADD PRIMARY KEY (`cust_id`);

--
-- Indexes for table `customer_takes_service`
--
ALTER TABLE `customer_takes_service`
  ADD PRIMARY KEY (`ID`);

--
-- Indexes for table `employee`
--
ALTER TABLE `employee`
  ADD PRIMARY KEY (`Employee_ID`);

--
-- Indexes for table `payment`
--
ALTER TABLE `payment`
  ADD PRIMARY KEY (`transaction_id`);

--
-- Indexes for table `services`
--
ALTER TABLE `services`
  ADD PRIMARY KEY (`ID`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`idUsers`);

--
-- Indexes for table `vehicle`
--
ALTER TABLE `vehicle`
  ADD PRIMARY KEY (`vehicle_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `customer`
--
ALTER TABLE `customer`
  MODIFY `ID` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=88;

--
-- AUTO_INCREMENT for table `customer_query`
--
ALTER TABLE `customer_query`
  MODIFY `cust_id` int(30) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=45;

--
-- AUTO_INCREMENT for table `customer_takes_service`
--
ALTER TABLE `customer_takes_service`
  MODIFY `ID` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=93;

--
-- AUTO_INCREMENT for table `employee`
--
ALTER TABLE `employee`
  MODIFY `Employee_ID` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=36;

--
-- AUTO_INCREMENT for table `payment`
--
ALTER TABLE `payment`
  MODIFY `transaction_id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `idUsers` int(15) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `vehicle`
--
ALTER TABLE `vehicle`
  MODIFY `vehicle_id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
