-- Add image_secondary column to products table
ALTER TABLE products ADD COLUMN image_secondary VARCHAR(255) DEFAULT NULL AFTER image;
