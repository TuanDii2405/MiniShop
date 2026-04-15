-- -- XÓA BẢNG CŨ (tránh lỗi)
-- DROP TABLE IF EXISTS su_dung_voucher CASCADE;
-- DROP TABLE IF EXISTS chi_tiet_don_hang CASCADE;
-- DROP TABLE IF EXISTS don_hang CASCADE;
-- DROP TABLE IF EXISTS chi_tiet_gio_hang CASCADE;
-- DROP TABLE IF EXISTS gio_hang CASCADE;
-- DROP TABLE IF EXISTS san_pham CASCADE;
-- DROP TABLE IF EXISTS nguoi_dung CASCADE;
-- DROP TABLE IF EXISTS hang CASCADE;
-- DROP TABLE IF EXISTS danh_muc CASCADE;
-- DROP TABLE IF EXISTS voucher CASCADE;


CREATE TABLE danh_muc (
    ma_danh_muc SERIAL PRIMARY KEY,
    ten_danh_muc VARCHAR(100) NOT NULL,
    slug VARCHAR(150) UNIQUE,
    mo_ta TEXT,
    trang_thai SMALLINT DEFAULT 1 CHECK (trang_thai IN (0,1))
);

INSERT INTO danh_muc (ten_danh_muc,slug,mo_ta) VALUES
('Điện thoại','dien-thoai','Các dòng smartphone'),
('Máy tính bảng','may-tinh-bang','Các dòng tablet'),
('Laptop','laptop','Máy tính xách tay'),
('Phụ kiện','phu-kien','Phụ kiện công nghệ');


CREATE TABLE hang (
    ma_hang SERIAL PRIMARY KEY,
    ten_hang VARCHAR(100) NOT NULL,
    logo VARCHAR(255),
    mo_ta TEXT
);

INSERT INTO hang (ten_hang) VALUES
('Apple'),
('Samsung'),
('Xiaomi'),
('Oppo'),
('Dell'),
('Asus'),
('HP'),
('Lenovo');


CREATE TABLE nguoi_dung (
    ma_nguoi_dung SERIAL PRIMARY KEY,
    ho_ten VARCHAR(150) NOT NULL,
    email VARCHAR(150) UNIQUE NOT NULL,
    mat_khau VARCHAR(255) NOT NULL,
    so_dien_thoai VARCHAR(20),
    dia_chi TEXT,
    vai_tro VARCHAR(50) DEFAULT 'khach_hang'
);

INSERT INTO nguoi_dung (ho_ten,email,mat_khau,so_dien_thoai,vai_tro) VALUES
('Nguyễn Văn A','a@gmail.com','123456','0900000001','khach_hang'),
('Trần Văn B','b@gmail.com','123456','0900000002','khach_hang'),
('Admin','admin@gmail.com','admin123','0900000003','admin');


CREATE TABLE san_pham (
    ma_san_pham SERIAL PRIMARY KEY,
    ten_san_pham VARCHAR(255) NOT NULL,
    ma_hang INT NOT NULL REFERENCES hang(ma_hang) ON DELETE CASCADE,
    ma_danh_muc INT NOT NULL REFERENCES danh_muc(ma_danh_muc) ON DELETE CASCADE,
    gia_ban INT NOT NULL CHECK (gia_ban > 0),
    gia_goc INT,
    phan_tram_giam INT DEFAULT 0 CHECK (phan_tram_giam >= 0),
    so_luong_ton INT DEFAULT 0 CHECK (so_luong_ton >= 0),
    so_luot_xem INT DEFAULT 0,
    diem_danh_gia FLOAT DEFAULT 0 CHECK (diem_danh_gia BETWEEN 0 AND 5),
    hinh_anh_dai_dien VARCHAR(255),
    mo_ta_ngan TEXT,
    nam_ra_mat INT,
    ngay_tao TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    trang_thai SMALLINT DEFAULT 1
);

INSERT INTO san_pham
(ten_san_pham,ma_hang,ma_danh_muc,gia_ban,gia_goc,so_luong_ton,nam_ra_mat)
VALUES
('iPhone 15 Pro Max',1,1,33990000,35990000,50,2023),
('iPhone 14 Pro',1,1,27990000,29990000,30,2022),
('Samsung Galaxy S24',2,1,24990000,26990000,40,2024),
('Xiaomi 14',3,1,18990000,20990000,60,2024),
('iPad Gen 10',1,2,11990000,12990000,20,2023),
('MacBook Air M2',1,3,26990000,28990000,15,2023),
('Dell XPS 13',5,3,24990000,26990000,10,2023);


CREATE TABLE gio_hang (
    ma_gio_hang SERIAL PRIMARY KEY,
    ma_nguoi_dung INT NOT NULL REFERENCES nguoi_dung(ma_nguoi_dung) ON DELETE CASCADE,
    ngay_tao TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    trang_thai VARCHAR(50) DEFAULT 'dang_mua'
);

INSERT INTO gio_hang (ma_nguoi_dung) VALUES
(1),
(2);


CREATE TABLE chi_tiet_gio_hang (
    ma_chi_tiet_gh SERIAL PRIMARY KEY,
    ma_gio_hang INT REFERENCES gio_hang(ma_gio_hang) ON DELETE CASCADE,
    ma_san_pham INT REFERENCES san_pham(ma_san_pham) ON DELETE CASCADE,
    so_luong INT NOT NULL CHECK (so_luong > 0),
    don_gia INT NOT NULL CHECK (don_gia > 0)
);

INSERT INTO chi_tiet_gio_hang (ma_gio_hang,ma_san_pham,so_luong,don_gia) VALUES
(1,1,2,33990000),
(1,3,1,24990000),
(2,4,1,18990000);


CREATE TABLE don_hang (
    ma_don_hang SERIAL PRIMARY KEY,
    ma_nguoi_dung INT REFERENCES nguoi_dung(ma_nguoi_dung) ON DELETE CASCADE,
    tong_tien INT NOT NULL CHECK (tong_tien > 0),
    trang_thai VARCHAR(50) NOT NULL,
    ngay_dat TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO don_hang (ma_nguoi_dung,tong_tien,trang_thai) VALUES
(1,33990000,'cho_duyet'),
(2,24990000,'da_duyet');

CREATE TABLE chi_tiet_don_hang (
    ma_chi_tiet_dh SERIAL PRIMARY KEY,
    ma_don_hang INT REFERENCES don_hang(ma_don_hang) ON DELETE CASCADE,
    ma_san_pham INT REFERENCES san_pham(ma_san_pham) ON DELETE CASCADE,
    so_luong INT NOT NULL CHECK (so_luong > 0),
    don_gia INT NOT NULL CHECK (don_gia > 0)
);

INSERT INTO chi_tiet_don_hang (ma_don_hang,ma_san_pham,so_luong,don_gia) VALUES
(1,1,1,33990000),
(2,3,1,24990000);

CREATE TABLE voucher (
    ma_voucher SERIAL PRIMARY KEY,
    ma_code VARCHAR(50) UNIQUE NOT NULL,
    ten_voucher VARCHAR(150) NOT NULL,
    phan_tram_giam INT CHECK (phan_tram_giam BETWEEN 0 AND 100),
    giam_toi_da INT,
    don_hang_toi_thieu INT,
    so_luong INT NOT NULL,
    da_su_dung INT DEFAULT 0,
    ngay_bat_dau TIMESTAMP,
    ngay_ket_thuc TIMESTAMP,
    trang_thai SMALLINT DEFAULT 1
);

INSERT INTO voucher
(ma_code,ten_voucher,phan_tram_giam,giam_toi_da,don_hang_toi_thieu,so_luong)
VALUES
('SALE10','Giảm 10%',10,500000,2000000,100),
('SALE20','Giảm 20%',20,1000000,5000000,50);


CREATE TABLE su_dung_voucher (
    ma_su_dung SERIAL PRIMARY KEY,
    ma_voucher INT REFERENCES voucher(ma_voucher) ON DELETE CASCADE,
    ma_nguoi_dung INT REFERENCES nguoi_dung(ma_nguoi_dung) ON DELETE CASCADE,
    ma_don_hang INT REFERENCES don_hang(ma_don_hang) ON DELETE CASCADE,
    so_tien_giam INT NOT NULL,
    ngay_su_dung TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO su_dung_voucher (ma_voucher,ma_nguoi_dung,ma_don_hang,so_tien_giam) VALUES
(1,1,1,300000),
(2,2,2,500000);


-- INDEX (tăng tốc)
CREATE INDEX idx_sanpham_hang ON san_pham(ma_hang);
CREATE INDEX idx_sanpham_danhmuc ON san_pham(ma_danh_muc);