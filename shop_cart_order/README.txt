HUONG DAN
1. Giai nen thu muc shop_cart_order vao C:\xampp\htdocs\
2. Bat Apache va MySQL trong XAMPP.
3. Vao phpMyAdmin, chon SQL va chay file database/database.sql.
   LUU Y: file SQL nay tao lai bang products va orders trong shop_db.
   Hay sao luu neu can giu du lieu cu.
4. Mo: http://localhost/shop_cart_order/public/

Chuc nang:
- Hien thi san pham tu database.
- Them vao gio hang bang SESSION; trung san pham thi tang so luong.
- Xem gio hang, don gia, so luong, thanh tien va tong tien.
- Xoa mot san pham khoi gio.
- Nhap ten khach hang va luu don hang bang PDO.
- Dat hang thanh cong thi xoa gio hang trong SESSION.

MVC:
app/models: Product.php, Order.php
app/controllers: ShopController.php
app/views: cac giao dien
config: database.php
public: index.php
database: database.sql

ANH SAN PHAM:
Anh mau SVG nam trong public/images/. View trang chu tu dong hien anh theo ID san pham mau 1-5.
Neu ID san pham cua ban khac 1-5, sua mang $productImages trong app/views/shop/index.php.
