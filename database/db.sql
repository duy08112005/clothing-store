-- LƯU Ý: Để tránh lỗi phông chữ tiếng Việt, hãy lưu file này với encoding UTF-8 (không BOM)
-- Trong VS Code: File > Save with Encoding > UTF-8
-- Trong Notepad++: Encoding > Convert to UTF-8 > Save
-- CREATE TABLE users đã bị loại bỏ để tránh lỗi khi import nếu bảng đã tồn tại
-- CREATE DATABASE IF NOT EXISTS clothing;
-- USE clothing;
-- Các lệnh trên đã bị comment để tránh lỗi khi import vào database đã tồn tại
-- CREATE TABLE categories và products đã bị loại bỏ để tránh lỗi khi import nếu bảng đã tồn tại
INSERT INTO categories (name) VALUES
('Nam'),
('Nữ');

INSERT INTO products (name, description, price, image, category_id) VALUES
('Ao thun nam', 'Ao thun cotton 100%', 150000, 'aothunnam.jpg', 1),
('Quan jeans nu', 'Quan jeans co gian', 250000, 'quanjeansnu.jpg', 2),
('Ao so mi nam', 'Ao so mi vai lua cao cap', 320000, 'aosominam.jpg', 1),
('Vay hoa nu', 'Vay hoa nhi dang xoe', 280000, 'vayhoanu.jpg', 2),
('Ao khoac nam', 'Ao khoac gio chong nuoc', 450000, 'aokhoacnam.jpg', 1),
('Chan vay nu', 'Chan vay chu A tre trung', 210000, 'chanvaynu.jpg', 2),
('Quan short nam', 'Quan short kaki thoang mat', 170000, 'quanshortnam.jpg', 1),
('Ao len nu', 'Ao len co lo giu am', 260000, 'aolennu.jpg', 2),
('Ao polo nam', 'Ao polo the thao', 190000, 'aopolonam.jpg', 1),
('Dam da hoi nu', 'Dam da hoi sang trong', 520000, 'damdahoinu.jpg', 2),
('Ao hoodie nam', 'Ao hoodie ni am ap', 350000, 'hoodienam.jpg', 1),
('Ao vest nu', 'Ao vest cong so thanh lich', 420000, 'vestnu.jpg', 2),
('Quan tay nam', 'Quan tay vai cao cap', 300000, 'quantaynam.jpg', 1),
('Vay da hoi nu', 'Vay da hoi lap lanh sang trong', 600000, 'vaydahoinu.jpg', 2),
('That lung nam', 'That lung da that', 180000, 'thatlungnam.jpg', 1),
('Tui xach nu', 'Tui xach thoi trang', 350000, 'tuixachnu.jpg', 2),
('Mu luoi trai nam', 'Mu luoi trai the thao', 90000, 'muluoitrainam.jpg', 1),
('Khan choang nu', 'Khan choang len mem mai', 120000, 'khanchongnu.jpg', 2),
('Giay sneaker nam', 'Giay sneaker nang dong', 500000, 'giaysneakernam.jpg', 1),
('Bong tai nu', 'Bong tai bac cao cap', 150000, 'bongtainu.jpg', 2);