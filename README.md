# de03

Web app PHP + MySQL, một bảng `user(id, name)`.

## Chạy local

Cách 1, bằng WAMP:

1. Đặt thư mục này tại `C:\wamp64\www\de03`.
2. Vào phpMyAdmin tạo database `de03` (bảng `user` được tạo tự động).
3. Mở http://localhost/de03

Cách 2, bằng Docker:

    docker compose up -d --build

Web: http://localhost:8080, phpMyAdmin: http://localhost:8081 (root / root)

## Deploy

Push lên `main` hoặc merge PR thì GitHub Actions build, chạy thử bằng Docker rồi upload code lên InfinityFree qua FTP.

1. Tạo hosting account và MySQL database trên InfinityFree.
2. Thêm 4 secret trong GitHub (Settings > Secrets and variables > Actions):
   - `FTP_USER`: username của hosting (dạng `if0_...`)
   - `FTP_PASS`: mật khẩu của hosting
   - `DB_HOST`: MySQL hostname
   - `DB_NAME`: tên database
3. Push lên `main`.
