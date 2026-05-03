-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 28, 2025 at 10:17 AM
-- Server version: 10.4.27-MariaDB
-- PHP Version: 7.4.33

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `vibes_crm`
--

-- --------------------------------------------------------

--
-- Table structure for table `account_details`
--

CREATE TABLE `account_details` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `leaverage_id` int(11) NOT NULL,
  `group_id` int(11) NOT NULL,
  `fname` varchar(256) NOT NULL,
  `lname` varchar(256) NOT NULL,
  `MT5Account` bigint(20) NOT NULL,
  `Master_Pwd` varchar(50) DEFAULT NULL,
  `Investor_Pwd` varchar(50) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `isIbAccount` int(11) NOT NULL DEFAULT 0,
  `isMasterIbAccount` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `account_details`
--

INSERT INTO `account_details` (`id`, `user_id`, `leaverage_id`, `group_id`, `fname`, `lname`, `MT5Account`, `Master_Pwd`, `Investor_Pwd`, `created_at`, `updated_at`, `isIbAccount`, `isMasterIbAccount`) VALUES
(1, 1, 1, 1, 'test', 'Kumar', 93001, '(6sN46Z(h7', '79Xy**C83p', '2025-01-07 09:27:53', '2025-01-07 09:27:53', 0, 0),
(2, 1, 1, 1, 'Md Minhaj Ansari', '', 93002, 'z@861(TgN7', 'E5xR2((s66', '2025-01-07 09:34:13', '2025-01-07 09:34:13', 1, 0),
(3, 1, 1, 1, 'Md Minhaj Ansari', '', 93003, 'x92#lHE2#0', 'i7*OX@q022', '2025-01-07 09:34:21', '2025-01-07 09:34:21', 0, 1);

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id` int(11) NOT NULL,
  `full_name` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `status` varchar(50) NOT NULL DEFAULT 'Active',
  `date` timestamp NOT NULL DEFAULT current_timestamp(),
  `last_login` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id`, `full_name`, `email`, `password`, `status`, `date`, `last_login`) VALUES
(1, 'Admin', 'admin@gmail.com', '$2y$10$sLUTRHdIBO6f6q0uKAKX/uQgLbJAk2zOqWMRwr4wDPLotOD7Buz2S', 'Active', '2024-09-15 01:44:31', '2024-09-15 01:44:31'),
(2, 'Admin', 'admin1@gmail.com', '123', 'Active', '2024-09-15 01:44:31', '2024-09-15 01:44:31');

-- --------------------------------------------------------

--
-- Table structure for table `deposit_details`
--

CREATE TABLE `deposit_details` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `MT5Account` int(11) NOT NULL,
  `deposit_amount` decimal(10,0) DEFAULT NULL,
  `deposit_inr` decimal(10,0) DEFAULT NULL,
  `balance_amount` decimal(10,0) DEFAULT NULL,
  `payment_method_id` int(11) NOT NULL,
  `image` varchar(256) NOT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'Pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `confirm_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `groups`
--

CREATE TABLE `groups` (
  `id` int(11) NOT NULL,
  `group_name` varchar(256) NOT NULL,
  `allias_name` varchar(100) NOT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'Active',
  `is_referral` varchar(15) NOT NULL DEFAULT 'Active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `groups`
--

INSERT INTO `groups` (`id`, `group_name`, `allias_name`, `status`, `is_referral`, `created_at`, `updated_at`) VALUES
(1, 'SK GROUP\\M8\\GROUP5', 'BASIC', 'Active', 'Active', '2025-01-07 09:26:21', '2025-01-07 09:26:21'),
(2, 'SK GROUP\\M8\\GROUP5', 'CLASSIC', 'Active', 'Active', '2025-01-07 09:26:31', '2025-01-07 09:26:31');

-- --------------------------------------------------------

--
-- Table structure for table `leaverage`
--

CREATE TABLE `leaverage` (
  `id` int(11) NOT NULL,
  `value` int(11) NOT NULL,
  `name` varchar(15) NOT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'Active',
  `added_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `leaverage`
--

INSERT INTO `leaverage` (`id`, `value`, `name`, `status`, `added_at`, `updated_at`) VALUES
(1, 100, '1:100', 'Active', '2025-01-07 09:26:42', '2025-01-07 09:26:42'),
(2, 200, '1:200', 'Active', '2025-01-07 09:26:48', '2025-01-07 09:26:48'),
(3, 300, '1:300', 'Active', '2025-01-07 09:26:54', '2025-01-07 09:26:54');

-- --------------------------------------------------------

--
-- Table structure for table `level_income_commission`
--

CREATE TABLE `level_income_commission` (
  `id` int(11) NOT NULL,
  `group_id` int(11) NOT NULL,
  `level` int(11) NOT NULL,
  `commission` double NOT NULL DEFAULT 0,
  `deposit_commission` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `master_income_commission`
--

CREATE TABLE `master_income_commission` (
  `id` int(11) NOT NULL,
  `group_id` int(11) NOT NULL,
  `commission` double NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `master_level_income_commission`
--

CREATE TABLE `master_level_income_commission` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `group_id` int(11) NOT NULL,
  `level` int(11) NOT NULL,
  `commission` double NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `payment_methods`
--

CREATE TABLE `payment_methods` (
  `id` int(11) NOT NULL,
  `name` varchar(256) NOT NULL,
  `type` varchar(100) NOT NULL,
  `bank_name` varchar(256) DEFAULT NULL,
  `account_holder_name` varchar(256) DEFAULT NULL,
  `ifsc_code` varchar(30) DEFAULT NULL,
  `account_no` varchar(256) DEFAULT NULL,
  `wallet_address` varchar(256) DEFAULT NULL,
  `status` varchar(50) NOT NULL DEFAULT 'Active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `transfer_details`
--

CREATE TABLE `transfer_details` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `from_account` bigint(20) NOT NULL,
  `to_account` bigint(20) NOT NULL,
  `transfer_amount` decimal(10,0) NOT NULL,
  `date` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `full_name` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `status` varchar(50) NOT NULL DEFAULT 'Active',
  `date` timestamp NOT NULL DEFAULT current_timestamp(),
  `last_login` timestamp NOT NULL DEFAULT current_timestamp(),
  `activation_token` varchar(256) DEFAULT NULL,
  `token_expiry` datetime DEFAULT NULL,
  `isVerified` tinyint(4) NOT NULL DEFAULT 0,
  `referral_id` int(11) DEFAULT NULL,
  `master_referral_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `full_name`, `email`, `password`, `status`, `date`, `last_login`, `activation_token`, `token_expiry`, `isVerified`, `referral_id`, `master_referral_id`) VALUES
(1, 'Md Minhaj Ansari', 'mdminhaj045@gmail.com', '$2y$10$sLUTRHdIBO6f6q0uKAKX/uQgLbJAk2zOqWMRwr4wDPLotOD7Buz2S', 'Active', '2024-09-15 01:44:31', '2024-09-15 01:44:31', '0485f6b16717469b6616b5aad3005dc913c0f7e0a54a2da3726ac445668c556aa98fd7c0a27b72cd4221e4e258ca3b286536', '2024-10-04 16:07:52', 1, NULL, NULL),
(21, 'John Doe', 'johndoe2@example.com', '$2y$10$Lw7oLm6bUXH04bbQ3gNw3Os5DdHUDvs1PmQUiwJY9/3vd5011Sh1i', 'Active', '2025-01-07 09:38:05', '2025-01-07 09:38:05', 'b9c9742ad2aaa5553dc470a138b908fee354fa3c7d94cc17abe5e41d546699f5c3b82b542d6670ef8637c5e7a8e323758ea8', '2025-01-07 16:08:05', 0, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `user_bank_details`
--

CREATE TABLE `user_bank_details` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `payment_method_id` int(11) NOT NULL,
  `bank_name` varchar(100) DEFAULT NULL,
  `account_holder_name` varchar(100) DEFAULT NULL,
  `account_no` varchar(30) DEFAULT NULL,
  `ifsc_code` varchar(20) DEFAULT NULL,
  `swift_code` varchar(20) DEFAULT NULL,
  `added_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `user_ibcommission`
--

CREATE TABLE `user_ibcommission` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `trade_id` int(11) NOT NULL,
  `levelMemberUserId` int(11) NOT NULL,
  `levelMemberMT5Account` int(11) NOT NULL,
  `level` int(11) NOT NULL,
  `commission` double NOT NULL,
  `lot` double NOT NULL,
  `date` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `user_ib_deposit_commission`
--

CREATE TABLE `user_ib_deposit_commission` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `deposit_id` int(11) NOT NULL,
  `levelMemberUserId` int(11) NOT NULL,
  `levelMemberMT5Account` int(11) NOT NULL,
  `level` int(11) NOT NULL,
  `commission` double NOT NULL,
  `deposit_amount` double NOT NULL,
  `date` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `user_master_ibcommission`
--

CREATE TABLE `user_master_ibcommission` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `trade_id` int(11) NOT NULL,
  `levelMemberUserId` int(11) NOT NULL,
  `levelMemberMT5Account` int(11) NOT NULL,
  `level` int(11) NOT NULL,
  `commission` double NOT NULL,
  `lot` double NOT NULL,
  `date` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `user_personal_details`
--

CREATE TABLE `user_personal_details` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `fname` varchar(100) NOT NULL,
  `lname` varchar(100) DEFAULT NULL,
  `email` varchar(256) NOT NULL,
  `dob` date DEFAULT NULL,
  `contact_no` bigint(20) DEFAULT NULL,
  `education_level` varchar(100) DEFAULT NULL,
  `is_employed` varchar(11) DEFAULT NULL,
  `id_proof` varchar(100) DEFAULT NULL,
  `address_proof1` varchar(100) DEFAULT NULL,
  `address_proof2` varchar(100) DEFAULT NULL,
  `last_updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `user_trade_details`
--

CREATE TABLE `user_trade_details` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `MT5Account` varchar(20) NOT NULL,
  `Close_Price` double NOT NULL,
  `Close_Time1` datetime NOT NULL,
  `Close_Time` datetime NOT NULL,
  `Comment` varchar(256) DEFAULT NULL,
  `Commission` double NOT NULL,
  `OrderType` int(11) NOT NULL,
  `Lot` double NOT NULL,
  `ContractSize` bigint(20) NOT NULL,
  `Open_Price` double NOT NULL,
  `Open_Time1` datetime NOT NULL,
  `Open_Time` datetime NOT NULL,
  `Open_Time_Sec` bigint(20) NOT NULL,
  `PositionId` bigint(20) NOT NULL,
  `Profit` double NOT NULL,
  `Stop_Loss` double NOT NULL,
  `Swap` double NOT NULL,
  `Symbol` varchar(50) NOT NULL,
  `Target_Price` double NOT NULL,
  `Taxes` double NOT NULL,
  `Ticket` bigint(20) NOT NULL,
  `Timestamp` bigint(20) NOT NULL,
  `oBSFlag` int(11) NOT NULL,
  `uPosStatus` int(11) NOT NULL,
  `uTradeFlag` int(11) NOT NULL,
  `commissionStatus` int(11) NOT NULL DEFAULT 0,
  `masterCommissionStatus` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `user_wallet_details`
--

CREATE TABLE `user_wallet_details` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `payment_method_id` int(11) NOT NULL,
  `wallet_address` varchar(256) DEFAULT NULL,
  `added_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `withdraw_details`
--

CREATE TABLE `withdraw_details` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `payment_method_id` int(11) NOT NULL,
  `MT5Account` bigint(20) NOT NULL,
  `withdraw_amount` decimal(10,0) NOT NULL,
  `status` varchar(30) NOT NULL DEFAULT 'Pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `approved_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `account_details`
--
ALTER TABLE `account_details`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `deposit_details`
--
ALTER TABLE `deposit_details`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `groups`
--
ALTER TABLE `groups`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `leaverage`
--
ALTER TABLE `leaverage`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `level_income_commission`
--
ALTER TABLE `level_income_commission`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `master_income_commission`
--
ALTER TABLE `master_income_commission`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `master_level_income_commission`
--
ALTER TABLE `master_level_income_commission`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `payment_methods`
--
ALTER TABLE `payment_methods`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `transfer_details`
--
ALTER TABLE `transfer_details`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `user_bank_details`
--
ALTER TABLE `user_bank_details`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `user_ibcommission`
--
ALTER TABLE `user_ibcommission`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `user_ib_deposit_commission`
--
ALTER TABLE `user_ib_deposit_commission`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `user_master_ibcommission`
--
ALTER TABLE `user_master_ibcommission`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `user_personal_details`
--
ALTER TABLE `user_personal_details`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `user_trade_details`
--
ALTER TABLE `user_trade_details`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `user_wallet_details`
--
ALTER TABLE `user_wallet_details`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `withdraw_details`
--
ALTER TABLE `withdraw_details`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `account_details`
--
ALTER TABLE `account_details`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `deposit_details`
--
ALTER TABLE `deposit_details`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `groups`
--
ALTER TABLE `groups`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `leaverage`
--
ALTER TABLE `leaverage`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `level_income_commission`
--
ALTER TABLE `level_income_commission`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `master_income_commission`
--
ALTER TABLE `master_income_commission`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `master_level_income_commission`
--
ALTER TABLE `master_level_income_commission`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `payment_methods`
--
ALTER TABLE `payment_methods`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `transfer_details`
--
ALTER TABLE `transfer_details`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `user_bank_details`
--
ALTER TABLE `user_bank_details`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `user_ibcommission`
--
ALTER TABLE `user_ibcommission`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `user_ib_deposit_commission`
--
ALTER TABLE `user_ib_deposit_commission`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `user_master_ibcommission`
--
ALTER TABLE `user_master_ibcommission`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `user_personal_details`
--
ALTER TABLE `user_personal_details`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `user_trade_details`
--
ALTER TABLE `user_trade_details`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `user_wallet_details`
--
ALTER TABLE `user_wallet_details`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `withdraw_details`
--
ALTER TABLE `withdraw_details`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
