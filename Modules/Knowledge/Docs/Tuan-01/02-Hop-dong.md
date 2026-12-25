# Hợp đồng web và dữ liệu giữa A, B, C, D, E

[Phân công](README.md) / [Lược đồ](01-Thiet-ke.md) / [Kiểm thử](03-Ghep-va-test.md)

Các tên dưới đây là đề xuất phiên bản 0.1. Chốt trong ngày 1 và dùng một bản chung. Khi cần đổi, người đề xuất thông báo rõ trường cũ, trường mới, file cần sửa và người bị ảnh hưởng. A cập nhật hợp đồng, C cập nhật mẫu trong cùng thay đổi đã thống nhất.

## 1. Năm route nghiệp vụ

A đặt prefix `modules/knowledge` và tiền tố tên `modules.knowledge.`. Bảng ghi đường dẫn và tên đầy đủ để có thể đối chiếu trực tiếp với `route:list`. Form đăng nhập phiên web, dùng `@csrf` cho POST. Chưa triển khai `Routes/api.php`. Dữ liệu JSON bên dưới minh họa các trường, không bắt buộc làm thêm REST API.

| Method và đường dẫn | Tên route | Hàm xử lý | Kết quả |
|---|---|---|---|
| GET `/modules/knowledge` | `modules.knowledge.index` | B · ArticleController@index | 200 · `knowledge::index` |
| POST `/modules/knowledge/topics` | `modules.knowledge.topics.store` | D · TopicController@store | 302 về index. Thông báo tạo chủ đề. |
| GET `/modules/knowledge/articles/create` | `modules.knowledge.articles.create` | B · ArticleController@create | 200 · `knowledge::articles.create` |
| POST `/modules/knowledge/articles` | `modules.knowledge.articles.store` | B · ArticleController@store | 302 về index. Thông báo lưu nháp. |
| GET `/modules/knowledge/articles/{article}` | `modules.knowledge.articles.show` | B · ArticleController@show | 200 · `knowledge::articles.show` hoặc 404 nếu ngoài phạm vi. |

Khai báo `create` trước route động và giới hạn `{article}` là số. Chỉ thay redirect hiện tại khi 5 route, controller và view đã có. Tên trang chủ vẫn là `modules.knowledge.index`. Giữ nguyên `ExampleRoutes::register('Knowledge', 'knowledge')` cùng trang `/modules/knowledge/examples`. Không tự nhân đôi middleware mà scanner đã bọc.

## 2. Form C gửi cho D và B

| Form | Trường | Kiểu và kiểm tra đề xuất |
|---|---|---|
| Chủ đề | `name` | Chuỗi bắt buộc, trim, 1–120 ký tự. |
| Chủ đề | `parent_id` | Có thể bỏ trống khi tạo gốc. Nếu có, là số nguyên dương trỏ đến cha hoạt động, cùng phạm vi, được phép tạo con. |
| Nháp | `topic_id` | Số nguyên dương. Kiểm tra lại quyền đóng góp khi lưu, kể cả khi đã chọn từ danh sách. |
| Nháp | `title` | Chuỗi bắt buộc, trim, 1–200 ký tự. |
| Nháp | `content` | Chuỗi có nội dung, đề xuất tối đa 50.000 ký tự. Giữ xuống dòng và định dạng. Bản tuần 1 hiển thị văn bản đã escape. |
| Cả hai | `idempotency_key` | UUID do server cấp khi mở form. Trường ẩn. Giữ nguyên khi gửi lại cùng thao tác, sinh mới cho lần tạo mới. |
| Cả hai | `_token` | Trường do Blade sinh qua `@csrf`. Không lưu vào bài hay nhật ký. |

Không nhận `id` của bản ghi mới, `author_id`, `created_by`, `editor_id`, `scope_key`, `status` hoặc cờ quyền từ client. Nếu cố đưa các trường bị cấm vào form, báo lỗi và không ghi dữ liệu. Chỉ chấp nhận các trường nghiệp vụ trong bảng. Để tính chữ ký, chuẩn hóa ID thành số và xuống dòng thành LF. Không biến khoảng trắng Markdown có nghĩa thành nội dung khác.

- [Mẫu tạo chủ đề con](mau/tao-chu-de.json). Để thử chủ đề gốc, dùng tên “Hành chính”, `parent_id = null` và một khóa tạo khác.
- [Mẫu lưu bài v1](mau/luu-nhap.json). Khi test trên DB, thay các ID giả 11, 12, 41 bằng khóa thật. Không dùng lại UUID cố định của mẫu trong ứng dụng.
- [Bộ dữ liệu dựng view trước khi có backend](mau/man-hinh.json). Mỗi khóa ngoài cùng ứng với một lần render độc lập. Có thể đưa mảng đã giải mã vào test view. Không thêm nhánh đọc file mẫu khi người dùng thật truy cập.

## 3. Dữ liệu B truyền cho C

Quy ước dùng **mảng kết hợp** trong Blade. Ví dụ `$article['title']`. Không lẫn cách đọc thuộc tính Eloquent. Mỗi view chỉ nhận dữ liệu đã lọc. Không đưa toàn bộ model hay token nội bộ vào JSON.

| View / mẫu | Biến bắt buộc | Khi rỗng hoặc từ chối |
|---|---|---|
| `knowledge::index` / index | `$articles` là danh sách dòng. `$parents` là danh sách cha khả dụng. `$canCreateTopic`, `$canCreateArticle` là boolean. `$topicKey` UUID hoặc null nếu không có quyền. | Người đọc không thấy nháp. Không hiện nút ngoài quyền. Mẫu readerIndex dùng cùng view để thử. |
| `knowledge::articles.create` / create | `$topics` là danh sách chủ đề được phép đóng góp. `$idempotencyKey` là UUID. | Người có quyền soạn nhưng thiếu chủ đề được gợi ý liên hệ người quản lý hoặc tạo chủ đề nếu được cấp quyền. Khóa nút lưu khi danh sách rỗng. |
| `knowledge::articles.show` / show | `$article` là dòng bài kèm `content`. | Trả 404 trước khi render nếu không có quyền xem. Không hiển thị tiêu đề lỗi có tên bài. |

- Dòng chủ đề gồm `id:int`, `name:string`, `parent_id:int|null`. Lọc cả cha và con, không trả tên hoặc ID cha không được phép thấy.
- Dòng bài gồm `id:int`, `title:string`, `topic_id:int`, `topic_name:string`, `status:"draft"` và `version_number:1`. Chỉ trang chi tiết có `content`.
- Dùng `session('status')` cho thông báo sau redirect. Dùng `old()` và `@error` ở đúng form. Ô nhập lấy lại dữ liệu sau lỗi kể cả khóa gửi lặp. Sau khi thành công, khóa mới do server cấp.
- Chọn giao diện đơn giản. Danh sách có thanh chủ đề, nút soạn, tiêu đề và nhãn nháp. Form chủ đề ở trang danh sách. Form bài có nhãn cho từng ô. Trang đọc có tiêu đề, số phiên bản và nút quay về. C kiểm tra hiển thị trên màn hình hẹp và thao tác bàn phím.
- Blade dùng `{{ ... }}` cho nội dung chưa tin cậy. Khi mở rộng Markdown cần sanitizer được kiểm chứng. Không tự chèn HTML thô, không thêm CDN để thử phần riêng.

## 4. Các điểm nối nội bộ

Tên lớp nằm trong namespace `Modules\Knowledge`. Bảng dùng chữ ký rút gọn để chốt đầu vào và đầu ra. `User` lấy từ `App\Models\User`, `Builder` là Eloquent Builder. Triển khai bằng Laravel DI. Người giữ file viết hàm, người sử dụng gọi đúng tên đã chốt.

| Chủ file | Lớp và chữ ký đề xuất | Người gọi và ý nghĩa |
|---|---|---|
| E | `KnowledgeScope::key(User $user): string` | B, D, E lấy phạm vi hiện tại. Thiếu nguồn tin cậy thì từ chối. |
| E | `TopicPolicy::create(User $user, ?Topic $parent): bool` | D kiểm tra tạo gốc hoặc con. Khi có parent, kiểm tra quyền cụ thể trên cha. |
| E | `TopicPolicy::allowed(User $user, Builder $query, string $purpose): Builder` | D lọc theo `parent` hoặc `write`. Ngoài tập giá trị này phải từ chối. |
| E | `ArticlePolicy::create(User $user, ?Topic $topic): bool` | B dùng null để kiểm tra quyền mở form, khi lưu bắt buộc truyền chủ đề thật đã tra cứu. |
| E | `ArticlePolicy::visibleDrafts(User $user, Builder $query): Builder` | B dùng cùng phạm vi cho index và truy vấn show, lọc trước khi lấy bản ghi. |
| E | `ArticlePolicy::view(User $user, Article $article): bool` | B kiểm lại khi mở bài. Chính sách nhất quán với visibleDrafts. |
| D | `TopicService::parents(User $user): array` và `TopicService::writable(User $user): array` | B dùng kết quả lần lượt cho `$parents` và `$topics`. D gọi TopicPolicy. |
| D | `TopicService::create(User $user, array $data): Topic` | D nhận payload đã validate. Xác minh lại phạm vi rồi tạo cùng nhật ký. |
| B | `ArticleService::createDraft(User $user, array $data): Article` | B gọi từ controller. Ghi bài, v1 và nhật ký trong một transaction. |
| B | `ArticleService::drafts(User $user): array` và `ArticleService::detail(User $user, int $id): array` | B trả đúng cấu trúc cho C hoặc dừng trước khi trả nội dung. |
| A | `AuditWriter::record(User $actor, string $scope, string $event, int $subjectId, string $requestKey): void` | B, D gọi trong cùng transaction. Writer tự xác định loại hồ sơ và trạng thái từ hai sự kiện đã chốt. |

Các hàm trên là phương thức instance, dấu `::` chỉ dùng để tra tên lớp. Với quyền tạo chủ đề con riêng, nút hiện nếu được phép tạo gốc hoặc có ít nhất một cha hợp lệ. Server vẫn kiểm tra từng yêu cầu. Nếu dùng Gate thay vì gọi policy trực tiếp, E phải xử lý rõ tác động của Super Admin và vẫn giữ lọc theo hồ sơ.

## 5. Cách xử lý kết quả

| Trường hợp | Đề xuất cho web | Điều phải kiểm tra |
|---|---|---|
| Chưa đăng nhập, module bật | 302 về login | Với thao tác ghi, dùng phiên và CSRF hợp lệ khi kiểm thử quyền riêng. |
| Module tắt | 404 | Áp dụng cả route mẫu và route mới với phiên hợp lệ. |
| Thiếu quyền module hoặc quyền tạo | 403 | Không tạo bản ghi. Không xác nhận tên hồ sơ ngoài quyền. |
| ID hợp lệ về kiểu nhưng hồ sơ không tồn tại, khác phạm vi hoặc không được thấy | 404 | Không lộ thông tin qua URL hoặc thông báo. |
| Sai trường, sai UUID, thiếu tiêu đề | POST web 302 về form, kèm lỗi. Nếu yêu cầu validation dạng JSON thì 422. | Giữ đầu vào hợp lệ, không tạo v1. |
| Thiếu CSRF trên POST web | 419 trong thử nghiệm HTTP thực | Không nhầm ca này với ca thiếu quyền. |
| Gửi lại cùng khóa, cùng nội dung | 302 về index nếu còn quyền | Có đúng một kết quả, không nhân đôi nhật ký. |
| Cùng khóa, khác nội dung | 409 | Không ghi đè. Mời tải lại và xác nhận thao tác mới. |
| Lỗi DB giữa giao dịch | Thông báo lỗi chung 5xx | Rollback toàn bộ, không hiển thị lỗi hệ thống chi tiết. |

Các mã xử lý web là hợp đồng đề xuất để viết test. Ghi kết quả chạy thật vào báo cáo.
