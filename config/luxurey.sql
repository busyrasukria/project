CREATE TABLE IF NOT EXISTS `states`(
    `state_id` INT(11) NOT NULL AUTO_INCREMENT,
    `state_name` VARCHAR(255) NOT NULL,
    `state_created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `state_updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY(`state_id`)
);

INSERT IGNORE INTO
    `states` (`state_id`, `state_name`)
VALUES
    (1, 'Johor'),
    (2, 'Kedah'),
    (3, 'Kelantan'),
    (4, 'Melaka'),
    (5, 'Negeri Sembilan'),
    (6, 'Pahang'),
    (7, 'Pulau Pinang'),
    (8, 'Perak'),
    (9, 'Perlis'),
    (10, 'Selangor'),
    (11, 'Terengganu'),
    (12, 'Sabah'),
    (13, 'Sarawak'),
    (14, 'Kuala Lumpur'),
    (15, 'Labuan'),
    (16, 'Putrajaya');

CREATE TABLE IF NOT EXISTS `users`(
    `user_id` INT(11) NOT NULL AUTO_INCREMENT,
    `user_name` VARCHAR(255) NOT NULL,
    `user_username` VARCHAR(255) NULL,
    `user_email` VARCHAR(255) NULL,
    `user_phone` VARCHAR(255) NULL,
    `user_address` VARCHAR(255) NULL,
    `user_city` VARCHAR(255) NULL,
    `user_state_id` INT(11) NULL,
    `user_postcode` VARCHAR(255) NULL,
    `user_password` VARCHAR(255) NULL,
    `user_image` VARCHAR(255) NULL DEFAULT 'default.jpg',
    `user_role` enum('admin', 'customer') NOT NULL DEFAULT 'customer',
    `user_created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `user_updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    `user_deleted_at` DATETIME NULL DEFAULT NULL,
    PRIMARY KEY(`user_id`),
    FOREIGN KEY(`user_state_id`) REFERENCES `states`(`state_id`)
);

-- membership
CREATE TABLE IF NOT EXISTS  `membership`(
    `membership_id` INT(11) NOT NULL AUTO_INCREMENT,
    `membership_name` VARCHAR(255) NOT NULL,
    `membership_discount` DECIMAL(10, 2) NOT NULL,
    `membership_status` enum('0', '1') NOT NULL DEFAULT '1' COMMENT '0=Inactive, 1=Active',
    `membership_created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `membership_updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    `membership_deleted_at` DATETIME NULL DEFAULT NULL,
    PRIMARY KEY(`membership_id`)
);

INSERT IGNORE INTO
    `membership` (
        `membership_id`,
        `membership_name`,
        `membership_discount`
    )
VALUES
    (1, 'Basic', 0),
    (2, 'Premium', 10),
    (3, 'Gold', 20),
    (4, 'Platinum', 30);

CREATE TABLE IF NOT EXISTS `user_membership`(
    `membership_id` INT(11) NOT NULL AUTO_INCREMENT,
    `membership_user_id` INT(11) NOT NULL,
    `membership_membership_id` INT(11) NOT NULL,
    `membership_start_date` DATE NULL,
    `membership_end_date` DATE NULL,
    `membership_status` enum('0', '1') NOT NULL DEFAULT '1' COMMENT '0=Inactive, 1=Active',
    `membership_created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `membership_updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY(`membership_id`),
    FOREIGN KEY(`membership_user_id`) REFERENCES `users`(`user_id`)
);

CREATE TABLE IF NOT EXISTS `category`(
    `category_id` INT(11) NOT NULL AUTO_INCREMENT,
    `category_name` VARCHAR(255) NOT NULL,
    `category_status` enum('0', '1') NOT NULL DEFAULT '1' COMMENT '0=Inactive, 1=Active',
    `category_created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `category_updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    `category_deleted_at` DATETIME NULL DEFAULT NULL,
    PRIMARY KEY(`category_id`)
);

INSERT IGNORE INTO
    `category` (`category_id`, `category_name`)
VALUES
    (1, 'Chairs'),
    (2, 'Tables'),
    (3, 'Sofas'),
    (4, 'Beds'),
    (5, 'Cabinets'),
    (6, 'Desks'),
    (7, 'Wardrobes'),
    (8, 'Shelves'),
    (9, 'Outdoor Furniture'),
    (10, 'Accessories');

CREATE TABLE IF NOT EXISTS  `product` (
    `product_id` int(11) NOT NULL AUTO_INCREMENT,
    `product_category_id` int(11) NOT NULL,
    `product_name` varchar(100) NOT NULL,
    `product_price` decimal(10, 2) NOT NULL,
    `product_description` TEXT NULL,
    `product_image` varchar(255) NOT NULL DEFAULT 'default.jpg',
    `product_quantity` int(11) NOT NULL DEFAULT '0',
    `product_status` enum('0', '1') NOT NULL DEFAULT '1' COMMENT '0=Inactive, 1=Active',
    `product_created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `product_updated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    `product_deleted_at` datetime NULL DEFAULT NULL,
    PRIMARY KEY (`product_id`),
    FOREIGN KEY(`product_category_id`) REFERENCES `category`(`category_id`)
);

INSERT IGNORE INTO
    `product` (
        `product_id`,
        `product_category_id`,
        `product_name`,
        `product_price`,
        `product_description`,
        `product_image`,
        `product_quantity`,
        `product_status`
    )
VALUES
    -- Chairs (Category 1)
    (
        1,
        1,
        'Wooden Dining Chair',
        150.00,
        'A sturdy wooden dining chair with a polished finish.',
        'chair_wooden.jpg',
        25,
        '1'
    ),
    (
        2,
        1,
        'Recliner Chair',
        300.00,
        'A comfortable recliner chair with adjustable angles.',
        'chair_recliner.jpg',
        15,
        '1'
    ),
    (
        3,
        1,
        'Folding Chair',
        80.00,
        'A lightweight and portable folding chair.',
        'chair_folding.jpg',
        50,
        '1'
    ),
    (
        4,
        1,
        'Plastic Garden Chair',
        50.00,
        'A weather-resistant chair ideal for outdoor use.',
        'chair_garden.jpg',
        30,
        '1'
    ),
    (
        5,
        1,
        'Office Task Chair',
        250.00,
        'An ergonomic office chair with lumbar support.',
        'chair_office.jpg',
        20,
        '1'
    ),
    (
        6,
        1,
        'Vintage Armchair',
        500.00,
        'A vintage armchair with plush cushions.',
        'chair_vintage.jpg',
        10,
        '1'
    ),
    -- Tables (Category 2)
    (
        7,
        2,
        'Modern Glass Table',
        350.00,
        'A sleek and stylish glass table perfect for modern interiors.',
        'table_glass.jpg',
        15,
        '1'
    ),
    (
        8,
        2,
        'Wooden Coffee Table',
        200.00,
        'A small wooden coffee table with storage space.',
        'table_coffee.jpg',
        25,
        '1'
    ),
    (
        9,
        2,
        'Round Dining Table',
        400.00,
        'A round dining table made of oak.',
        'table_dining.jpg',
        8,
        '1'
    ),
    (
        10,
        2,
        'Study Desk',
        150.00,
        'A compact study desk with built-in shelves.',
        'table_study.jpg',
        20,
        '1'
    ),
    (
        11,
        2,
        'Outdoor Picnic Table',
        500.00,
        'A durable picnic table made for outdoor settings.',
        'table_picnic.jpg',
        10,
        '1'
    ),
    (
        12,
        2,
        'Side Table',
        120.00,
        'A minimalist side table for your living room.',
        'table_side.jpg',
        30,
        '1'
    ),
    -- Sofas (Category 3)
    (
        13,
        3,
        'Leather Recliner Sofa',
        1200.00,
        'A luxurious leather recliner sofa for ultimate comfort.',
        'sofa_leather.jpg',
        10,
        '1'
    ),
    (
        14,
        3,
        'Fabric Sectional Sofa',
        900.00,
        'A modern sectional sofa with soft fabric.',
        'sofa_sectional.jpg',
        8,
        '1'
    ),
    (
        15,
        3,
        'Classic Chesterfield Sofa',
        1100.00,
        'A classic chesterfield sofa with tufted design.',
        'sofa_chesterfield.jpg',
        5,
        '1'
    ),
    (
        16,
        3,
        'Sofa Bed',
        700.00,
        'A convertible sofa bed for dual use.',
        'sofa_bed.jpg',
        12,
        '1'
    ),
    (
        17,
        3,
        'Loveseat Sofa',
        600.00,
        'A cozy loveseat sofa for two people.',
        'sofa_loveseat.jpg',
        15,
        '1'
    ),
    (
        18,
        3,
        'Futon Sofa',
        800.00,
        'A Japanese-style futon sofa for versatility.',
        'sofa_futon.jpg',
        6,
        '1'
    ),
    -- Beds (Category 4)
    (
        19,
        4,
        'King Size Bed Frame',
        800.00,
        'A durable king-size bed frame made of solid wood.',
        'bed_frame.jpg',
        8,
        '1'
    ),
    (
        20,
        4,
        'Queen Size Upholstered Bed',
        1000.00,
        'An upholstered queen-size bed with a headboard.',
        'bed_queen.jpg',
        10,
        '1'
    ),
    (
        21,
        4,
        'Bunk Bed',
        700.00,
        'A space-saving bunk bed for kids or guests.',
        'bed_bunk.jpg',
        6,
        '1'
    ),
    (
        22,
        4,
        'Daybed with Trundle',
        600.00,
        'A daybed with a trundle for extra sleeping space.',
        'bed_daybed.jpg',
        5,
        '1'
    ),
    (
        23,
        4,
        'Canopy Bed',
        1200.00,
        'A luxurious canopy bed with curtains.',
        'bed_canopy.jpg',
        4,
        '1'
    ),
    (
        24,
        4,
        'Storage Bed',
        900.00,
        'A bed with built-in drawers for storage.',
        'bed_storage.jpg',
        7,
        '1'
    ),
    -- Cabinets (Category 5)
    (
        25,
        5,
        'Tall Wooden Cabinet',
        500.00,
        'A tall wooden cabinet with multiple shelves for storage.',
        'cabinet_wooden.jpg',
        20,
        '1'
    ),
    (
        26,
        5,
        'Glass Display Cabinet',
        700.00,
        'A display cabinet with tempered glass doors.',
        'cabinet_glass.jpg',
        10,
        '1'
    ),
    (
        27,
        5,
        'Storage Cabinet',
        400.00,
        'A compact cabinet ideal for small spaces.',
        'cabinet_storage.jpg',
        15,
        '1'
    ),
    (
        28,
        5,
        'Bathroom Vanity Cabinet',
        300.00,
        'A cabinet for your bathroom essentials.',
        'cabinet_vanity.jpg',
        12,
        '1'
    ),
    (
        29,
        5,
        'Wardrobe Cabinet',
        1000.00,
        'A spacious wardrobe cabinet for clothing.',
        'cabinet_wardrobe.jpg',
        8,
        '1'
    ),
    (
        30,
        5,
        'TV Stand Cabinet',
        450.00,
        'A stylish TV stand cabinet with shelves.',
        'cabinet_tvstand.jpg',
        14,
        '1'
    ),
    -- Accessories (Category 6)
    (
        31,
        6,
        'Decorative Floor Lamp',
        180.00,
        'A decorative floor lamp with an elegant design.',
        'accessory_lamp.jpg',
        40,
        '1'
    ),
    (
        32,
        6,
        'Wall Mirror',
        200.00,
        'A large wall mirror with a wooden frame.',
        'accessory_mirror.jpg',
        25,
        '1'
    ),
    (
        33,
        6,
        'Rug Carpet',
        300.00,
        'A soft and durable rug for your living room.',
        'accessory_rug.jpg',
        18,
        '1'
    ),
    (
        34,
        6,
        'Throw Pillows',
        80.00,
        'A set of colorful throw pillows.',
        'accessory_pillows.jpg',
        50,
        '1'
    ),
    (
        35,
        6,
        'Bookshelf',
        400.00,
        'A tall bookshelf with multiple compartments.',
        'accessory_bookshelf.jpg',
        10,
        '1'
    ),
    (
        36,
        6,
        'Curtains',
        120.00,
        'A set of elegant curtains for windows.',
        'accessory_curtains.jpg',
        30,
        '1'
    ),
    -- Outdoor Furniture (Category 7)
    (
        37,
        7,
        'Outdoor Dining Set',
        1200.00,
        'A complete dining set for outdoor gatherings.',
        'outdoor_dining.jpg',
        6,
        '1'
    ),
    (
        38,
        7,
        'Garden Bench',
        300.00,
        'A sturdy garden bench made of teak wood.',
        'outdoor_bench.jpg',
        10,
        '1'
    ),
    (
        39,
        7,
        'Patio Umbrella',
        150.00,
        'A large patio umbrella for shade and protection.',
        'outdoor_umbrella.jpg',
        15,
        '1'
    ),
    (
        40,
        7,
        'Outdoor Swing Chair',
        500.00,
        'A comfortable swing chair for your patio.',
        'outdoor_swing.jpg',
        8,
        '1'
    ),
    (
        41,
        7,
        'Outdoor Bar Set',
        800.00,
        'A bar set for outdoor entertaining.',
        'outdoor_bar.jpg',
        4,
        '1'
    ),
    (
        42,
        7,
        'Poolside Lounger',
        250.00,
        'A reclining lounger for poolside relaxation.',
        'outdoor_lounger.jpg',
        12,
        '1'
    ),
    -- Wardrobes (Category 8)
    (
        43,
        8,
        'Sliding Door Wardrobe',
        800.00,
        'A modern wardrobe with sliding doors.',
        'wardrobe_sliding.jpg',
        10,
        '1'
    ),
    (
        44,
        8,
        'Walk-in Wardrobe',
        1200.00,
        'A spacious walk-in wardrobe with shelves and drawers.',
        'wardrobe_walkin.jpg',
        5,
        '1'
    ),
    (
        45,
        8,
        'Corner Wardrobe',
        600.00,
        'A corner wardrobe for maximizing space.',
        'wardrobe_corner.jpg',
        8,
        '1'
    ),
    (
        46,
        8,
        'Kids Wardrobe',
        400.00,
        'A colorful wardrobe for kids with hanging space.',
        'wardrobe_kids.jpg',
        12,
        '1'
    ),
    (
        47,
        8,
        'Mirrored Wardrobe',
        1000.00,
        'A wardrobe with full-length mirrors on the doors.',
        'wardrobe_mirrored.jpg',
        6,
        '1'
    ),
    (
        48,
        8,
        'Built-in Wardrobe',
        1500.00,
        'A built-in wardrobe customized to fit your space.',
        'wardrobe_built.jpg',
        4,
        '1'
    ),
    -- Shelves (Category 9)
    (
        49,
        9,
        'Floating Wall Shelves',
        100.00,
        'A set of floating shelves for wall decor.',
        'shelves_floating.jpg',
        30,
        '1'
    ),
    (
        50,
        9,
        'Industrial Pipe Shelves',
        150.00,
        'A rustic set of shelves made from industrial pipes.',
        'shelves_pipe.jpg',
        20,
        '1'
    ),
    (
        51,
        9,
        'Corner Shelves',
        80.00,
        'A set of corner shelves for small spaces.',
        'shelves_corner.jpg',
        25,
        '1'
    ),
    (
        52,
        9,
        'Bookcase Shelves',
        200.00,
        'A tall bookcase with multiple shelves for storage.',
        'shelves_bookcase.jpg',
        15,
        '1'
    ),
    (
        53,
        9,
        'Kitchen Shelves',
        120.00,
        'A set of kitchen shelves for organizing cookware.',
        'shelves_kitchen.jpg',
        18,
        '1'
    ),
    (
        54,
        9,
        'Garage Shelves',
        180.00,
        'A heavy-duty set of shelves for garage storage.',
        'shelves_garage.jpg',
        12,
        '1'
    ),
    -- Accessories (Category 10)
    (
        55,
        10,
        'Decorative Vase',
        50.00,
        'A decorative vase for flowers or plants.',
        'accessory_vase.jpg',
        40,
        '1'
    ),
    (
        56,
        10,
        'Wall Clock',
        80.00,
        'A stylish wall clock for your home.',
        'accessory_clock.jpg',
        25,
        '1'
    ),
    (
        57,
        10,
        'Photo Frame Set',
        30.00,
        'A set of photo frames for displaying memories.',
        'accessory_frame.jpg',
        18,
        '1'
    ),
    (
        58,
        10,
        'Candle Holder',
        20.00,
        'A candle holder for creating a cozy atmosphere.',
        'accessory_candle.jpg',
        50,
        '1'
    ),
    (
        59,
        10,
        'Coat Rack',
        60.00,
        'A coat rack for organizing jackets and hats.',
        'accessory_coat.jpg',
        30,
        '1'
    ),
    (
        60,
        10,
        'Plant Stand',
        70.00,
        'A plant stand for indoor or outdoor use.',
        'accessory_plant.jpg',
        35,
        '1'
    );

CREATE TABLE IF NOT EXISTS `product_stock`(
    `product_stock_id` INT(11) NOT NULL AUTO_INCREMENT,
    `product_stock_product_id` INT(11) NOT NULL,
    `product_stock_quantity` INT(11) NOT NULL,
    `product_stock_description` TEXT NULL,
    `product_stock_created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `product_stock_updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY(`product_stock_id`),
    FOREIGN KEY(`product_stock_product_id`) REFERENCES `product`(`product_id`)
);

CREATE TABLE IF NOT EXISTS `cart`(
    `cart_id` INT(11) NOT NULL AUTO_INCREMENT,
    `cart_user_id` INT(11) NOT NULL,
    `cart_product_id` INT(11) NOT NULL,
    `cart_quantity` INT(11) NOT NULL,
    `cart_created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `cart_updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY(`cart_id`),
    FOREIGN KEY(`cart_user_id`) REFERENCES `users`(`user_id`),
    FOREIGN KEY(`cart_product_id`) REFERENCES `product`(`product_id`)
);

CREATE TABLE IF NOT EXISTS  `orders` (
    `order_id` int(11) NOT NULL AUTO_INCREMENT,
    `order_user_id` int(11) NOT NULL,
    `order_payment_method` varchar(255) NOT NULL,
    `order_service_method` varchar(255) NOT NULL,
    `order_latitude` varchar(255) NULL,
    `order_longitude` varchar(255) NULL,
    `order_payment_name` varchar(255) NULL,
    `order_payment_date` date NULL,
    `order_payment_time` time NULL,
    `order_payment_amount` float(10, 2) NOT NULL,
    `order_payment_user_membership_id` int(11) NULL,
    `order_payment_discount` float(10, 2) NOT NULL DEFAULT '0',
    `order_payment_grand_total` float(10, 2) NOT NULL DEFAULT '0',
    `order_payment_note` text NULL,
    `order_payment_receipt` varchar(255) NULL,
    `order_status` enum(
        'Pending',
        'Processing',
        'Completed',
        'Cancelled'
    ) NOT NULL DEFAULT 'Pending',
    `order_payment_status` enum('Pending', 'Paid') NOT NULL DEFAULT 'Pending',
    `order_created_at` timestamp NOT NULL DEFAULT current_timestamp(),
    `order_updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
    PRIMARY KEY (`order_id`),
    FOREIGN KEY(`order_user_id`) REFERENCES `users`(`user_id`),
    FOREIGN KEY(`order_payment_user_membership_id`) REFERENCES `user_membership`(`membership_id`)
);

CREATE TABLE IF NOT EXISTS  `order_details`(
    `order_detail_id` INT(11) NOT NULL AUTO_INCREMENT,
    `order_detail_order_id` INT(11) NOT NULL,
    `order_detail_product_id` INT(11) NOT NULL,
    `order_detail_quantity` INT(11) NOT NULL,
    `order_detail_price` DECIMAL(10, 2) NOT NULL,
    `order_detail_created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `order_detail_updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY(`order_detail_id`),
    FOREIGN KEY(`order_detail_order_id`) REFERENCES `orders`(`order_id`),
    FOREIGN KEY(`order_detail_product_id`) REFERENCES `product`(`product_id`)
);

CREATE TABLE IF NOT EXISTS  `settings`(
    `setting_id` INT(11) NOT NULL AUTO_INCREMENT,
    `setting_name` VARCHAR(255) NOT NULL,
    `setting_value` VARCHAR(255) NOT NULL,
    `setting_created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `setting_updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY(`setting_id`)
);

INSERT IGNORE INTO
    `settings` (`setting_id`, `setting_name`, `setting_value`)
VALUES
    (1, 'site_name', 'luxurey Co.'),
    (2, 'site_email', 'info@elegancefurniture.com'),
    (3, 'site_phone_contry', '60'),
    (4, 'site_phone_number', '135678454'),
    (5, 'site_whatsapp', 'https://wa.me/60135678454'),
    (
        6,
        'site_facebook',
        'https://www.facebook.com/elegancefurniture'
    ),
    (
        7,
        'site_instagram',
        'https://www.instagram.com/elegancefurniture'
    ),
    (8, 'site_address1', 'No. 12'),
    (9, 'site_address2', 'Jalan Perabot Indah'),
    (10, 'site_address_postcode', '43000'),
    (11, 'site_address_city', 'Kajang'),
    (12, 'site_address_state', 'Selangor');

INSERT IGNORE INTO
    `users` (
        `user_id`,
        `user_name`,
        `user_username`,
        `user_email`,
        `user_password`,
        `user_role`
    )
VALUES
    (
        1,
        'Busyra Sukria',
        'admin',
        'busyrasukria@gmail.com',
        '$2y$10$kZ9bPbDgR2wlxcQOq6ecZelUsfGiqqqWxxjCkJdYYjCupm1AcZPnq',
        'admin'
    );