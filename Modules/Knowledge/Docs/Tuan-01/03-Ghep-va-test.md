# Ghép code và kiểm thử tuần 1

[Phân công](README.md) / [Hợp đồng web](02-Hop-dong.md) / [Mẫu báo cáo](04-Bao-cao.md)

## 1. Môi trường đồng nhất

Bản `0f5260a` không có `.env.example` dù README hướng dẫn sao chép. A hỏi Leader xin cấu hình mẫu đã loại bí mật hoặc thống nhất cấu hình local. Compose cần `.env`, dịch vụ app phụ thuộc `db_mysql`. Hãy kiểm tra APP_ENV=local, APP_URL, APP_KEY riêng cho local, DB_CONNECTION=mysql, DB_HOST=db_mysql, DB_PORT=3306, tên DB và tài khoản local trùng với Compose. Không chia sẻ .env thật, mật khẩu hay khóa. Kiểm tra loại secret và dữ liệu riêng khỏi build context vì Dockerfile có COPY và bản gốc thiếu .dockerignore. Thay đổi cấu hình dùng chung cần Leader review.

- Dùng hướng dẫn `README.md` cho lần dựng đầu, tạo app key riêng, nạp lại cấu hình cho các container dùng chung, migrate và seed trên cơ sở dữ liệu local mới. Không tạo lại khóa trên bản có dữ liệu đã mã hóa.
- Dùng `STUDENT_ACCOUNTS.md` và `STUDENT_EXAMPLES.md` cho phần tài khoản mẫu. Hai ghế demo hiện chỉ có quyền vào module và dữ liệu riêng trong vùng đào tạo. E bố trí tài khoản thử nghiệp vụ phù hợp trong local/testing, không sửa vai trò chuẩn của 48 ghế.
- Khi app local đã chạy, A ghi lại kết quả các lệnh kiểm tra từ thư mục gốc. Kiểm tra đích DB trước khi migrate. Câu lệnh migrate chỉ dành cho DB phát triển riêng sau khi xem trạng thái.

```powershell
docker compose --profile mysql ps
docker compose --profile mysql exec -T app php artisan modules:list
docker compose --profile mysql exec -T app php artisan migrate:status
docker compose --profile mysql exec -T app php artisan migrate
docker compose --profile mysql exec -T app php artisan route:list --path=modules/knowledge
docker compose --profile mysql exec -T app php tests/Training/verify.php
```

Script cuối kiểm tra vùng mẫu. Bộ kiểm thử Knowledge mới do A–E xây từng phần theo bảng bên dưới. Có thể tham khảo cách bootstrap Laravel và rollback fixture trong `tests/Training/verify.php`. Không mặc định có PHPUnit trong image. Script dự kiến đặt tại `Modules/Knowledge/Tests/{routes,drafts,views,topics,access}.php`. Ghi lệnh và kết quả thực tế mỗi PR khi script đã tồn tại. Không dùng `migrate:fresh`, `down -v` hay seed lại DB chung.

## 2. Git cho từng người

1. Cùng chốt repo gốc và nhánh nhận PR. Theo `CUSTOMIZATION_GUIDE.md` mục 3, `origin` là **fork của từng bạn**, `upstream` là repo gốc. Nếu máy chỉ có origin trỏ repo gốc, kiểm tra với Leader và cấu hình fork trước khi push. Không dùng token người khác.
2. A mở PR tài liệu, cả nhóm dùng cùng bản hợp đồng. Chốt mã commit nền. Mỗi bạn làm trên nhánh riêng. Ví dụ sau dành cho B, giả định nhánh đích là main và các remote đã đúng. Chỉ chạy khi working tree sạch và đã thống nhất nguồn.

```powershell
git status --short --branch
git remote -v
git fetch upstream
git switch -c codex/knw-t1-b-nhap upstream/main
```

3. Mỗi thay đổi có ý nghĩa được kiểm thử rồi commit bằng tài khoản của người làm. Chỉ chọn file của mình. Ví dụ sau cho phần model của B khi đã có hai file này.

```powershell
git diff
git add -- Modules/Knowledge/Models/Article.php Modules/Knowledge/Models/ArticleVersion.php
git diff --cached
git commit -m "feat(knowledge): add article and version models for KNW-MF-01"
git push -u origin codex/knw-t1-b-nhap
```

4. Push các commit tiếp theo trên cùng nhánh, mở PR về nhánh Leader chỉ định. PR nháp có thể mở trước khi đủ phụ thuộc. Ghi link PR phụ thuộc và mã commit đã thử. Người thử chéo ghi ít nhất một ca đúng, một ca lỗi và kết quả. Tác giả sửa lại trên đúng nhánh đó.

## 3. Người điều phối ghép thử

| Mốc | Làm gì | Điều kiện chuyển bước |
|---|---|---|
| Ngày 1 | Xác nhận G0, chốt mã nền, tên trường, scope, policy, người thử chéo. | Có bản hợp đồng dùng chung và tên từng người. |
| Ngày 2–3 | A giao provider và audit. D giao migration chủ đề. E giao policy và cách lấy phạm vi. | B chạy được migration theo thứ tự. C dựng giao diện từ mẫu. |
| Ngày 4 | B và C gửi PR. A nối route lên bản thử khi đủ controller và view. | Có đủ link PR hoặc đã ghi phụ thuộc còn thiếu. |
| Ngày 5 | A lấy từng nhánh bằng Git, ghép trên nhánh thử **riêng** theo thứ tự nền A, chủ đề D, quyền E, bài B, giao diện C, rồi nối route A. | Kiểm tra tên route, migration và bản chạy. Khi cần hãy lấy các PR phụ thuộc cùng lúc. |
| Ngày 6 | Chạy kịch bản chung trên cùng commit, ghi mã commit, môi trường và ca lỗi. | Có kết quả theo từng ca, link bằng chứng và việc chuyển tiếp. |
| Ngày 7 | Tác giả sửa, A ghép và thử lại, gửi PR báo cáo. | Leader xem xét và quyết định tích hợp repo gốc. |

A có thể tách PR khung và PR nối route để kho đích không tham chiếu lớp chưa có. File trong PR của D có thể cần policy E và ngược lại. Khi tách phần nhỏ, ưu tiên đưa model và migration độc lập trước rồi mới bật route nghiệp vụ sau cùng. Không bật luồng bỏ qua kiểm tra quyền để giải quyết phụ thuộc.

Ví dụ thao tác dành cho A sau khi working tree sạch và đã kiểm tra URL fork. Đây là nhánh thử trên máy của A. Lấy từng PR theo thứ tự trên. Đoạn ví dụ minh họa cách nhận phần của D. Thay URL và tên nhánh theo PR thực tế. Đối chiếu mã nhận được với mã trên PR trước khi chạy lệnh merge.

```powershell
git fetch upstream
git switch -c codex/knw-t1-ghep-thu upstream/main
$forkD = Read-Host "URL fork da xac minh cua D"
git fetch $forkD codex/knw-t1-d-chu-de
git log -1 --oneline FETCH_HEAD
git merge --no-ff FETCH_HEAD -m "test(knowledge): integrate topic branch for week 1"
```

Nếu có xung đột, A báo người giữ file cùng xử lý. Có thể dùng `git merge --abort` để hủy lần merge đang dở khi đã bắt đầu từ bản sạch. A không ghi đè nhánh cá nhân của người khác. Khi có thay đổi, kiểm lại bản ghép và ghi mã mới bằng `git rev-parse --short HEAD`. Không dùng nhánh thử để nộp lại toàn bộ code của các bạn dưới tên A. Nếu Leader squash merge, giữ link PR gốc và ghi đồng tác giả theo hướng dẫn nhóm.

## 4. Ma trận kiểm thử

Đánh dấu **chưa chạy** đến khi có bằng chứng ở [báo cáo](04-Bao-cao.md). Dùng tài khoản thường và dữ liệu cô lập. Chạy K13 sau cùng hoặc khôi phục trạng thái ngay sau khi thử.

| Ca | Chủ trì | Nội dung | Thao tác | Mong đợi |
|---|---|---|---|---|
| K01 | A | Mở trang và route mẫu | Sau khi đăng nhập có quyền, mở /modules/knowledge rồi /modules/knowledge/examples. | Trang mới hiện danh sách. Trang mẫu cũ vẫn chạy. Chỉ có một route index. |
| K02 | A, E | Quyền vào module | Mở GET khi chưa đăng nhập, sau đó thử tài khoản thiếu access Knowledge. | Lần lượt về login và 403 khi module bật. |
| K03 | C, D | Tạo chủ đề | Tạo Hành chính, rồi Thẻ nhân viên là con của chủ đề đó. Tải lại. | Cây đúng, danh sách trên form hiển thị mục được phép. |
| K04 | D | Kiểm tra cha | Thử cha ngoài quyền, đã ngừng hoặc thiếu. Dùng dữ liệu cô lập mô phỏng chuỗi cha có vòng. | Từ chối ghi, không lộ tên ngoài quyền, không duyệt cây vô hạn. |
| K05 | B, C | Lưu v1 | Chọn Thẻ nhân viên, nhập tiêu đề và nội dung mẫu, nhấn lưu rồi tải lại. | Có một bài draft, một v1, một nhật ký tạo nháp. Đúng tác giả và chủ đề. |
| K06 | B, C | Sai đầu vào | Bỏ trống tiêu đề và thử lại với author_id hoặc status tự thêm. | Báo lỗi, không có bài dở dang. Form giữ trường hợp lệ và khóa ban đầu. |
| K07 | B, D | Gửi lặp | Gửi lại mỗi POST với cùng khóa và dữ liệu. Thử thêm hai yêu cầu gần đồng thời với cùng khóa. | Chỉ một chủ đề hoặc bài tương ứng. Không nhân bản phiên bản hoặc nhật ký. |
| K08 | B, D | Khóa trùng khác dữ liệu | Giữ khóa đã dùng, đổi tên chủ đề hoặc tiêu đề bài và gửi lại. | 409, bản gốc giữ nguyên. |
| K09 | B | Lỗi giao dịch | Test cô lập gây lỗi lúc ghi phiên bản và khi ghi nhật ký. | Không còn bài hoặc v1 mồ côi. Không còn sự kiện tạo thành công. |
| K10 | B, E | Đọc chéo | Tài khoản chỉ đọc và tác giả khác mở danh sách, sau đó mở URL nháp do người thứ nhất tạo. | Danh sách không có nháp, không lộ tiêu đề hay nội dung. URL nháp trả 404. |
| K11 | D, E | Quyền thay đổi | Mở form rồi thu hồi quyền trên chủ đề trong môi trường thử trước khi gửi. Thử ID thuộc đơn vị khác. | Bị từ chối, không lưu nháp. Thiếu quyền thao tác trả 403, hồ sơ ngoài phạm vi trả 404. |
| K12 | C | Hiển thị an toàn | Nhập văn bản chứa thẻ HTML như `<b>thử</b>`, xuống dòng và tiếng Việt. Xem danh sách và chi tiết. | Hiển thị dưới dạng chữ. Không thực thi HTML. Không cắt dấu tiếng Việt. |
| K13 | A, E | Module tắt | Trên bản local riêng, tắt Knowledge và thử GET, POST hợp lệ, /examples. Khôi phục cấu hình cũ. | 404 cho yêu cầu mới và không phát sinh bản ghi. |
| K14 | A, B, D | Cài mới và nâng cấp | Thử DB local sạch và bản sao đã có training_*. Ghi driver, kiểm tra số bản ghi mẫu trước và sau. | Migration theo thứ tự đúng, tên khóa không trùng và dữ liệu cũ không đổi. |
| K15 | A, C | CSRF | Gửi POST thiếu CSRF ở môi trường HTTP thực bật middleware. Sau đó gửi lại bằng form hợp lệ. | Lần đầu bị chặn, dự kiến 419. Lần sau xử lý bình thường. |
| K16 | E | Phạm vi và quản trị | Thử người thiếu phạm vi. Thử tài khoản Super Admin riêng theo chính sách đã chốt. | Không tự mở quyền khi thiếu đơn vị. Ghi riêng ngoại lệ đã duyệt và không dùng admin thay người đọc. |

**Giới hạn.** Tuần này kiểm tra danh sách và URL. Khi có chức năng tìm kiếm phải thử thêm tiêu đề, đoạn trích, cache và quyền trên tệp nguồn. Chỉ ghi driver và tích hợp đã chạy thật. Ghi “Chờ” khi thiếu môi trường hoặc chưa có policy.

## 5. Khôi phục

Giữ mã nền và ghi schema trước thay đổi. Nếu lỗi, dừng bật route mới, khôi phục redirect đến mẫu trên nhánh phát triển hoặc quay về phiên bản code tương thích. Không xóa dữ liệu nghiệp vụ để chữa lỗi. Với DB dùng chung, chỉ Leader quyết định phương án sau khi sao lưu và kiểm tra khả năng phục hồi.
