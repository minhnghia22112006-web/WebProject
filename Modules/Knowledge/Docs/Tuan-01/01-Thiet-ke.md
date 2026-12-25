# Thiết kế chung và lược đồ dữ liệu

[Phân công](README.md) / [Hợp đồng web](02-Hop-dong.md) / [Các ca thử](03-Ghep-va-test.md)

## 1. Biên của tuần đầu

Mục tiêu là tạo được chủ đề, lưu bài nháp có phiên bản và giới hạn người xem. Một tác giả thử có quyền phù hợp tạo chủ đề “Hành chính” và bài “Hướng dẫn xin cấp lại thẻ”. Người chỉ đọc không được thấy nháp. Một tác giả khác cùng đơn vị cũng được dùng để thử truy cập chéo nếu có tài khoản. Đây là chính sách demo **đề xuất**, cần xác nhận ở G0.

Bản gốc `0f5260a` có metadata trong `Config/config.php` và redirect tới mẫu ở `Routes/web.php`. Chưa có các lớp nghiệp vụ dưới đây. Stack theo `composer.json` và `composer.lock` là PHP 8.3+, Laravel 13, Blade, Spatie Permission. Không tạo ứng dụng mới. Mọi đường dẫn triển khai sau đây tính từ `Modules/Knowledge/`.

## 2. Ai gọi ai?

```mermaid
flowchart TD
    UI["C / Form Blade"] --> R["A / Route web và middleware"]
    R --> AC["B / ArticleController"]
    R --> TC["D / TopicController"]
    AC --> AS["B / ArticleService"]
    AC --> TS["D / TopicService"]
    TC --> TS
    AS --> ACL["E / Scope và policy"]
    TS --> ACL
    AS --> AU["A / AuditWriter"]
    TS --> AU
    AU --> DB[("CSDL của ERP")]
    AS --> DB
    TS --> DB
```

- Core tự quét provider theo `app/Providers/ModuleServiceProvider.php`, bọc `web` và `module.active:Knowledge`. **A** nạp view với namespace `knowledge` và migration bằng `loadViewsFrom`, `loadMigrationsFrom`. Đừng đăng ký provider hai lần hoặc ghi dữ liệu trong `boot()`.
- **A** khai báo route cùng `auth` và `can:access Knowledge`. **B/D** xử lý HTTP và xác thực trường đầu vào trước khi gọi service. **E** quản lý phạm vi và quyền cấp hồ sơ. **C** hiển thị dữ liệu đã qua lọc.
- Trạng thái tắt lấy từ lõi. Không đặt nghiệp vụ trong `app/Training`. Giữ `Examples`, `training_*`, `ai_*` và cấu hình chung. Đọc mẫu `app/Training/Drafts.php` để hiểu giao dịch và gửi lặp.
- Phiên bản 1 được giữ bất biến. Tuần sau, sửa tạo v2 và duyệt theo đúng bản. Nếu có v1 đang công bố thì vẫn phục vụ v1 trong lúc v2 chờ duyệt.

## 3. Mô hình dữ liệu đề xuất

```mermaid
erDiagram
    users ||--o{ knowledge_topics : creates
    users ||--o{ knowledge_articles : authors
    users ||--o{ knowledge_article_versions : edits
    users ||--o{ knowledge_audits : acts
    knowledge_topics o|--o{ knowledge_topics : parent
    knowledge_topics ||--o{ knowledge_articles : contains
    knowledge_articles ||--|{ knowledge_article_versions : versions
    knowledge_topics {
        bigint id PK
        bigint parent_id FK
        string scope_key
        string name
        bigint created_by FK
    }
    knowledge_articles {
        bigint id PK
        bigint topic_id FK
        bigint author_id FK
        string scope_key
        string status
    }
    knowledge_article_versions {
        bigint id PK
        bigint article_id FK
        int version_number
        string title
        text content
        bigint editor_id FK
    }
    knowledge_audits {
        bigint id PK
        bigint actor_id FK
        string event
        string subject_type
        bigint subject_id
    }
```

Đọc sơ đồ bằng chữ: một chủ đề có tối đa một cha và nhiều con. Một bài thuộc một chủ đề, một tác giả và có ít nhất một phiên bản sau commit. Một sự kiện nhật ký tham chiếu đối tượng theo loại và ID. Không có khóa ngoại đa hình trỏ tới hai bảng cùng lúc.

### Thứ tự migration và chủ file

Trong `Database/Migrations/`, thay `YYYY_MM_DD` đồng bộ bằng ngày nhóm tạo migration. Dùng bốn giờ khác nhau trên cùng ngày, sau migration tạo users. Không sửa migration đã chạy ở môi trường chung.

| Thứ tự | Người | Tên file sau tiền tố ngày | Phụ thuộc |
|---|---|---|---|
| 1 | A | `_090000_create_knowledge_audits.php` | users |
| 2 | D | `_090100_create_knowledge_topics.php` | users, khóa tự tham chiếu |
| 3 | B | `_090200_create_knowledge_articles.php` | users, knowledge_topics |
| 4 | B | `_090300_create_knowledge_article_versions.php` | users, knowledge_articles |

Ba bảng nghiệp vụ và một bảng nhật ký. Dùng Schema Builder, khóa chính `id()` và `foreignId()` tương thích khóa `users.id`. Khóa số phải khớp cả loại lẫn dấu theo driver. Không dùng ENUM của DB hoặc SQL riêng một hệ. Giữ tên index ngắn. Chặn xóa cha khi còn tham chiếu, tránh vòng xóa dây chuyền. Thử migration trên cả MySQL, PostgreSQL và SQL Server. Thứ tự gỡ ngược với thứ tự tạo trong môi trường thử bỏ được.

### Từ điển trường

Mỗi bảng có `id` tự sinh. Dấu `?` chỉ cột có thể trống. Hai bảng chủ đề và bài dùng `created_at`, `updated_at`. Bảng phiên bản và nhật ký chỉ có `created_at`, cần cấu hình Eloquent tương ứng. Các độ dài là đề xuất kỹ thuật, điều chỉnh qua hợp đồng trước khi code.

| Bảng | Trường và kiểu Laravel | Ràng buộc |
|---|---|---|
| knowledge_topics | `scope_key string(64)`, `parent_id foreignId?`, `name string(120)`, `created_by foreignId`, `status string(16)` | Cha cùng phạm vi, còn hoạt động và có quyền. Gốc có cha null. Máy chủ gán active. Index scope_key, parent_id. |
| knowledge_articles | `scope_key string(64)`, `topic_id foreignId`, `author_id foreignId`, `status string(24)` | Phạm vi khớp chủ đề. Ban đầu draft. Index scope_key, author_id, status. |
| Hai bảng trên | `idempotency_key uuid` và `creation_hash char(64)` | Chủ đề dùng unique(scope_key, created_by, idempotency_key). Bài dùng unique(scope_key, author_id, idempotency_key). Tên khóa lần lượt knw_top_req_uq và knw_art_req_uq. |
| knowledge_article_versions | `article_id foreignId`, `version_number integer`, `editor_id foreignId`, `title string(200)`, `content longText`, `change_reason text?` | Unique(article_id, version_number) tên knw_ver_uq. v1 do người tạo ghi, lý do tùy chọn. Không cập nhật nội dung tại chỗ. |
| knowledge_audits | `scope_key string(64)`, `actor_id foreignId`, `event string(48)`, `subject_type string(16)`, `subject_id bigInteger`, `request_key uuid`, `from_status string(24)?`, `to_status string(24)`, `reason text?` | Sự kiện topic.created hoặc article.draft_created. Index scope_key, subject_type, subject_id. Không chép nội dung bài vào log. |

**Để dành khi có luồng duyệt.** Chưa cần tạo `published_version_id` ở tuần 1. Khi làm công bố, thêm con trỏ nullable trong migration sau bảng phiên bản, bảo đảm phiên bản thuộc đúng bài. Không dựa vào số v lớn nhất để suy ra bản công bố. Các nguồn, quyết định duyệt và liên kết có thiết kế riêng sau khi thống nhất với nhóm liên quan.

## 4. Quyền và nguồn phạm vi

Cơ chế `access Knowledge` hiện có chỉ cho vào phân hệ. Lược đồ user ở bản gốc chưa cho thấy quan hệ đơn vị. E xin nhóm lõi xác nhận nguồn định danh, membership và quyền theo chủ đề. `scope_key` là khóa phạm vi do máy chủ phân giải. Không nhận từ form. Có thể thử với phân công tài khoản giả lập trên local/testing theo G0, không dùng một đơn vị mặc định cho mọi người. Không tìm được phạm vi hợp lệ thì từ chối.

| Tình huống thử | Tạo chủ đề | Soạn bài | Xem nháp v1 |
|---|---|---|---|
| Tác giả được giao chủ đề và có quyền quản lý chủ đề thử | Trong phạm vi | Trong chủ đề được giao | Bài của mình nếu còn quyền |
| Tác giả khác cùng đơn vị | Theo quyền được cấp | Theo chủ đề | Không đọc chéo nếu không được cấp |
| Người chỉ đọc | Không | Không | Không thấy nháp dù biết ID |
| Khách hoặc người thiếu quyền vào module | Không | Không | Chuyển đăng nhập hoặc từ chối |

Đề xuất tên quyền bổ sung `knowledge.topics.create` và `knowledge.articles.create`, guard `web`. Chỉ tạo và cấp khi đã chốt. Với tuần 1, quyền xem nháp yêu cầu đúng chủ sở hữu, đúng phạm vi và còn quyền trên chủ đề, theo policy đã duyệt. Kịch bản người duyệt và ngoại lệ quản trị phải được quyết định riêng. `app/Providers/AppServiceProvider.php` có `Gate::before` cho Super Admin. Không dùng kết quả test bằng Super Admin để chứng minh quyền của tài khoản thường.

## 5. Trình tự ghi dữ liệu và xử lý lỗi

1. Xác thực phiên, quyền module, quyền thao tác. Chỉ nhận trường đã khai báo. Chuẩn hóa kiểu mã, tiêu đề và xuống dòng theo hợp đồng. Không cho client chọn owner hoặc trạng thái.
2. Máy chủ tạo chữ ký SHA-256 từ dữ liệu tạo đã chuẩn hóa và sắp thứ tự khóa cố định, bỏ CSRF và mã yêu cầu. Không dùng nội dung phiên bản sau để tính lại chữ ký cũ.
3. Kiểm tra quyền hiện tại trước khi trả bất kỳ kết quả nào, kể cả yêu cầu lặp. Cùng phạm vi, tác giả, loại thao tác và khóa, cùng chữ ký thì trả kết quả ban đầu. Khác chữ ký thì báo 409.
4. Trong `DB::transaction`, đọc lại chủ đề hoặc cha có quyền. Khi tạo nháp, ghi bài, ghi v1 rồi ghi nhật ký. Khi tạo chủ đề, ghi chủ đề và nhật ký. Nếu một bước lỗi thì rollback toàn bộ phần ghi.
5. Unique index là chốt cuối cho hai yêu cầu đồng thời. Bắt lỗi trùng sau khi transaction thất bại đã rollback. Chỉ xử lý như gửi lặp nếu tìm đúng khóa, chủ thể và chữ ký. Lỗi khác chuyển sang nhánh lỗi thật.
6. Chuyển hướng sau commit. Bản ghi và trang riêng tư không được chia sẻ qua cache. Không gửi nội dung tài liệu hoặc khóa bí mật vào log lỗi.

### Phối hợp ngoài Knowledge

| Đầu mối | Dữ liệu cần chốt để mở rộng | Trạng thái tuần 1 |
|---|---|---|
| Documents | Mã file, phiên bản, quyền mở và thông báo thu hồi | Chờ nhóm Documents |
| AI | Mã bài và bản đã công bố, quyền, trạng thái thu hồi | Chưa lập chỉ mục. Không dùng ai_collections làm bảng bài viết. |
| Helpdesk | Ticket đã đóng, bằng chứng giải quyết, giới hạn ghi chú riêng | E khảo sát quyền dùng |
| Discuss | Link về bài và kiểm lại quyền người mở | Chưa bật chia sẻ |

Mỗi trao đổi sau này có khóa sự kiện, hồ sơ và phiên bản. Tác vụ dài chuyển sang queue. Chưa có xác nhận từ bên nhận thì ghi trạng thái chờ.
