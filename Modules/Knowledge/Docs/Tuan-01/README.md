# Phân công Knowledge tuần 1

**Buổi demo** diễn ra ngày ____ lúc ____ . **Buổi ghép thử** ngày ____ lúc ____ . **Nhánh đích do Leader chỉ định** ____ . **Commit nền cả nhóm cùng dùng** ____ .

Mỗi bạn ghi tên vào một hàng. Ngày 1–7 là ngày tương đối trong tuần của nhóm. “Hạn PR” là lúc mở yêu cầu ghép mã trên GitHub để người khác xem và thử. Nhóm có thể mở PR nháp sớm hơn.

| Mã | Người nhận và GitHub | Phạm vi | Hạn PR đầu | Người thử chéo |
|---|---|---|---|---|
| T1-A | ____ | Khung module và ghép bài | Ngày 2 | E |
| T1-B | ____ | Bài viết và phiên bản đầu | Ngày 4 | A |
| T1-C | ____ | Giao diện và form nhập | Ngày 4 | D |
| T1-D | ____ | Cây chủ đề và dữ liệu tìm kiếm | Ngày 3 | B |
| T1-E | ____ | Quyền xem nháp và kiểm thử | Ngày 3 | C |

**Tài liệu chung** · [Khai báo trước code](../../CUSTOMIZATION.md) · [Kiến trúc và ERD](01-Thiet-ke.md) · [Hợp đồng dữ liệu](02-Hop-dong.md) · [Git và kiểm thử](03-Ghep-va-test.md) · [Báo cáo tuần](04-Bao-cao.md)

## Buổi đầu

1. Cả nhóm đọc `CUSTOMIZATION_GUIDE.md`, đặc tả kiến trúc ERP.Core, `REQUIREMENTS.md` chung, `Modules/Knowledge/REQUIREMENTS.md` và `Examples/README.md`. Đọc thêm `STUDENT_EXAMPLES.md`, `AI_REQUIREMENTS_STANDARD.md`, `REFERENCE_SOURCES.md` và `IMPLEMENTATION_AUDIT.md`.
2. A cùng các bạn điền quyết định G0 vào khai báo. Chốt kiểu khóa, tên method, biến view, trạng thái lỗi và vai trò. Phần chưa thống nhất được ghi rõ và hẹn người xử lý.
3. A đưa bộ tài liệu ban đầu lên một lần và duy trì các trang chung. Sau đó C quản lý `mau/`, D cập nhật `AI-01.md` và E cập nhật `AI-02.md`. Bất kỳ ai muốn đổi hợp đồng hãy gửi thay đổi và báo người dùng dữ liệu trước. Mỗi người làm trên nhánh riêng.
4. Chốt giờ kiểm tra 10 phút mỗi ngày. Mỗi bạn báo ba ý ngắn gồm phần đã chạy được, link PR và phần đang cần ai hỗ trợ. Nếu phụ thuộc chưa xong, chuyển sang test riêng hoặc giao diện thử trong phiếu dưới đây.

## Ai sửa file nào?

Các đường dẫn tính từ `Modules/Knowledge/`. Dấu `*` là tiền tố ngày giờ đã thống nhất trong [thứ tự migration](01-Thiet-ke.md). Không tạo file PHP trùng hoặc đẩy khung rỗng chỉ để có commit. Hạn PR đầu áp dụng cho phần có thể làm độc lập. Ghi ca nào đang chờ ghép trong PR, chạy lại sau khi ghép trước khi báo hoàn thành.

### T1-A — Khung module và ghép bài

**Nhánh gợi ý** `codex/knw-t1-a-khung`. **Người thử chéo** E. **Hạn PR đầu** ngày 2.

**Bàn giao sớm.** Chốt đường dẫn và tên view với B, C, D. Gửi cho cả nhóm mã commit nền, nhánh đích và cách mở trang mẫu trên máy riêng.

- `CUSTOMIZATION.md`, `Docs/Tuan-01/README.md` và bốn tài liệu chung `01` đến `04`
- `Providers/ModuleServiceProvider.php`, `Routes/web.php`
- `Database/Migrations/*_create_knowledge_audits.php`
- `Services/AuditWriter.php`, `Tests/routes.php`

| Thời điểm | Việc cần làm |
|---|---|
| Ngày 1 | Tập hợp quyết định G0, kiểm tra môi trường và hỏi Leader về file cấu hình mẫu. Đăng bảng route, danh sách file và chữ ký hàm ghi nhật ký. |
| Ngày 2 | Nạp view và migration bằng provider. Tạo bảng nhật ký và AuditWriter. Đưa phần nền chạy độc lập lên PR trước, giữ route mẫu đang hoạt động. |
| Ngày 3-4 | Soạn thay đổi route ở nhánh ghép. Kiểm tra trùng tên, middleware và view sau khi có các lớp thật. Chỉ chuyển trang chủ khi đủ các phần. |
| Ngày 5-7 | Ghép thử trên nhánh riêng, ghi mã bản chạy, điều phối sửa lỗi, demo và tổng hợp đường dẫn PR của từng bạn. Leader xử lý repo gốc. |

**Khi đang chờ bạn khác.** Kiểm tra provider, migration nhật ký và /examples trước. Khi thiếu controller, đối chiếu bảng route với B và D, chưa bật đường dẫn mới.

- [ ] Trang chủ chỉ có một route index. Trang /examples cũ vẫn truy cập được.
- [ ] Tắt Knowledge trả 404. Nhật ký lưu cùng giao dịch và không chứa nội dung bài.

**Bằng chứng** gồm kết quả K01, K02, K13, K14, K15 và link PR. Gửi B và D cách gọi AuditWriter, gửi C danh sách tên route.

Có thể dùng thông điệp sau khi đã làm xong phần tương ứng  `feat(knowledge): register views and module audit log`.

### T1-B — Bài viết và phiên bản đầu

**Nhánh gợi ý** `codex/knw-t1-b-nhap`. **Người thử chéo** A. **Hạn PR đầu** ngày 4.

**Bàn giao sớm.** Gửi C mẫu dữ liệu danh sách, form và trang chi tiết. Chốt với D kiểu khóa topic_id, với E cách kiểm tra quyền và với A cách ghi nhật ký.

- `Database/Migrations/*_create_knowledge_articles.php`
- `Database/Migrations/*_create_knowledge_article_versions.php`
- `Models/Article.php`, `Models/ArticleVersion.php`
- `Http/Controllers/ArticleController.php`, `Http/Requests/StoreArticleRequest.php`
- `Services/ArticleService.php`, `Tests/drafts.php`

| Thời điểm | Việc cần làm |
|---|---|
| Ngày 1 | Đối chiếu mẫu JSON và thống nhất tên trường. Chốt thứ tự migration với D. Gửi C cấu trúc một bài đã lưu. |
| Ngày 2 | Tạo bảng bài viết, phiên bản và quan hệ. Đặt khóa duy nhất cho lần tạo và cặp bài với số phiên bản. |
| Ngày 3 | Viết kiểm tra đầu vào và dịch vụ lưu nguyên tử bài, v1, nhật ký. Lấy tác giả và phạm vi từ máy chủ. Kiểm tra gửi lặp và lỗi giữa chừng. |
| Ngày 4-7 | Nối các hàm index, create, store, show với view của C. Lọc quyền trước truy vấn. Chạy test dữ liệu và ghép với D, E. |

**Khi đang chờ bạn khác.** Viết kiểm tra dữ liệu và cách chuẩn hóa nội dung trước. Dùng dữ liệu mẫu cho test độc lập. Chờ bảng chủ đề của D để chạy bộ migration đầy đủ.

- [ ] Lưu một lần có đúng một bài, một v1 và một sự kiện tạo nháp.
- [ ] Gửi lặp không nhân bản. Lỗi ghi v1 hoặc nhật ký khiến toàn bộ giao dịch hủy.

**Bằng chứng** gồm kết quả K05, K06, K07, K08, K09, K10, K14 và link PR. Gửi C tên biến view, gửi E URL của một bản nháp để thử quyền.

Có thể dùng thông điệp sau khi đã làm xong phần tương ứng  `feat(knowledge): save articles and first draft versions`.

### T1-C — Giao diện và form nhập

**Nhánh gợi ý** `codex/knw-t1-c-blade`. **Người thử chéo** D. **Hạn PR đầu** ngày 4.

**Bàn giao sớm.** Dựa vào JSON mẫu để dựng ba màn hình. Xác nhận với A tên route, với B tên biến view và với D dữ liệu chủ đề. Gửi cả nhóm ảnh bố cục dự kiến.

- `Resources/views/layout.blade.php`, `Resources/views/index.blade.php`
- `Resources/views/partials/sidebar.blade.php`
- `Resources/views/topics/form.blade.php`
- `Resources/views/articles/create.blade.php`, `Resources/views/articles/show.blade.php`
- `Resources/views/partials/styles.blade.php`, `Tests/views.php`
- `Docs/Tuan-01/mau/*.json`

| Thời điểm | Việc cần làm |
|---|---|
| Ngày 1 | Phác thảo danh sách, form tạo chủ đề, form soạn nháp và trang đọc. Thử giao diện khi chưa có bài hoặc chưa có chủ đề. |
| Ngày 2 | Dựng layout, thanh bên, danh sách và form chủ đề. Ẩn hành động theo cờ quyền do máy chủ cấp. |
| Ngày 3 | Dựng form bài viết có CSRF, trường khóa ẩn, báo lỗi tại trường và giữ dữ liệu đã nhập. Trang chi tiết hiển thị văn bản đã escape. |
| Ngày 4-7 | Đổi sang dữ liệu thật từ B và D. Thử trên màn hình hẹp, kiểm tra hai tài khoản, chụp kết quả bằng dữ liệu giả dùng để demo. |

**Khi đang chờ bạn khác.** Dùng file mau/man-hinh.json trong bản dựng thử hoặc test view. Gọi route theo tên đã thống nhất. Không để dữ liệu mẫu thay truy vấn thật trong ứng dụng.

- [ ] Tạo chủ đề, chọn chính chủ đề đó, lưu bài và thấy lại sau khi tải trang.
- [ ] Lỗi hiện cạnh trường nhập. Nội dung HTML của người dùng không chạy trong trang.

**Bằng chứng** gồm kết quả K03, K05, K06, K10, K12, K15 và link PR. Gửi B và D ảnh form cùng tên trường, gửi E các trạng thái giao diện.

Có thể dùng thông điệp sau khi đã làm xong phần tương ứng  `feat(knowledge): build draft forms and article views`.

### T1-D — Cây chủ đề và dữ liệu tìm kiếm

**Nhánh gợi ý** `codex/knw-t1-d-chu-de`. **Người thử chéo** B. **Hạn PR đầu** ngày 3.

**Bàn giao sớm.** Gửi B khóa knowledge_topics.id và thời điểm migration. Gửi C một chủ đề gốc, một chủ đề con và trường hợp không có lựa chọn.

- `Database/Migrations/*_create_knowledge_topics.php`
- `Models/Topic.php`, `Services/TopicService.php`
- `Http/Controllers/TopicController.php`, `Http/Requests/StoreTopicRequest.php`
- `Tests/topics.php`, `Docs/Tuan-01/AI-01.md`

| Thời điểm | Việc cần làm |
|---|---|
| Ngày 1 | Chốt id, parent_id, scope_key, name và kiểu dữ liệu. Gửi B bản migration dự kiến. Mở PR sớm nếu đã chạy thử được. |
| Ngày 2 | Tạo chủ đề gốc và con, kiểm tra quyền theo E. Không nhận id tự chọn. Kiểm tra chuỗi cha, chặn vòng và tham chiếu ngoài phạm vi. |
| Ngày 3 | Trả danh sách dùng được cho B và C. Kiểm tra gửi lặp và ghi nhật ký. Thử trường hợp cây rỗng và cha đã ngừng hoạt động. |
| Ngày 4-7 | Ghép form chủ đề với C. Khảo sát nguồn câu hỏi, bài và đoạn có quyền. Ghi số lượng, người gán nhãn và thiếu hụt cho AI-01. |

**Khi đang chờ bạn khác.** Tạo dữ liệu thử trong giao dịch ở máy riêng. Chạy test cây và khóa ngoại mà không cần bảng bài viết hoặc giao diện. Không đưa dữ liệu thật lên Git.

- [ ] Form chỉ nhận chủ đề thuộc phạm vi và còn quyền. Gửi lại không sinh chủ đề thứ hai.
- [ ] Có phiếu AI-01 ghi rõ nguồn được phép, số lượng đã xác nhận hoặc phần đang chờ.

**Bằng chứng** gồm kết quả K03, K04, K07, K08, K11, K14 và link PR. Bàn giao migration cho B trước. Gửi C danh sách đã lọc theo quyền.

Có thể dùng thông điệp sau khi đã làm xong phần tương ứng  `feat(knowledge): create topics and filter allowed parents`.

### T1-E — Quyền xem nháp và kiểm thử

**Nhánh gợi ý** `codex/knw-t1-e-quyen`. **Người thử chéo** C. **Hạn PR đầu** ngày 3.

**Bàn giao sớm.** Chốt với nhóm hai vai thử và nguồn phạm vi đơn vị. Gửi B, D cách gọi kiểm tra quyền và gửi C tên các cờ ẩn hoặc hiện thao tác.

- `Policies/ArticlePolicy.php`, `Policies/TopicPolicy.php`
- `Services/KnowledgeScope.php`
- `Database/Seeders/KnowledgePermissionSeeder.php`
- `Tests/access.php`, `Docs/Tuan-01/AI-02.md`

| Thời điểm | Việc cần làm |
|---|---|
| Ngày 1 | Ghi các quyền chờ xác nhận. Chuẩn bị tài khoản thử thường có và không có quyền soạn. Không dùng Super Admin để chứng minh quyền người đọc. |
| Ngày 2 | Viết bộ xác định phạm vi, policy và truy vấn lọc nháp. Không có phạm vi đáng tin thì từ chối. Đề xuất seeder quyền riêng, không cấp hàng loạt. |
| Ngày 3 | Kiểm tra chéo danh sách, URL, POST trực tiếp và quyền bị thu hồi. Kiểm tra riêng trường hợp Gate ưu tiên Super Admin. Gửi lỗi kèm cách tái hiện. |
| Ngày 4-7 | Thử trên bản ghép, ghi kết quả. Làm việc với đầu mối Helpdesk về ticket đã đóng, quyền dùng, ẩn thông tin riêng và nhãn cho AI-02. |

**Khi đang chờ bạn khác.** Viết bảng hành vi và test policy với dữ liệu cô lập. Khi chưa có luồng thật, đánh dấu các ca HTTP là chờ ghép và chạy lại sau khi nhận URL của B.

- [ ] Người chỉ đọc không thấy nháp trong danh sách và không mở được URL kể cả khi biết ID.
- [ ] Có phiếu AI-02 nêu quyền dùng ticket, người duyệt và phần dữ liệu còn thiếu.

**Bằng chứng** gồm kết quả K02, K10, K11, K13, K16 và link PR. Gửi B và D chữ ký policy trước khi ghép. Báo A các chính sách còn mở.

Có thể dùng thông điệp sau khi đã làm xong phần tương ứng  `feat(knowledge): enforce draft visibility and topic permissions`.


## Các tuần kế tiếp

| Tuần | Mục tiêu dự kiến | Phần phải giữ lại từ tuần 1 |
|---|---|---|
| 2 | Sửa bài, xem trước an toàn, nguồn, duyệt và tìm theo từ khóa. | Tách bài khỏi phiên bản, kiểm tra quyền theo từng nguồn. |
| 3 | Lịch sử, khôi phục thành bản mới, thẻ, liên kết và lưu trữ. | Không ghi đè v1. Chỉ train AI khi đã qua G0 và G1. |
| 4 | Nối hai model qua G2 với giao diện và hàng đợi. | Giữ quyết định người duyệt độc lập với đề xuất AI. |
| 5 | Kiểm thử, chạy lại từ bản sạch và demo bảy luồng. | Giữ bằng chứng theo người, phiên bản và ca kiểm thử. |
