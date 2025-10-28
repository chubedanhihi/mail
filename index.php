<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <div class="form-card">
        <h2>Gửi email</h2>
        <p class="lead">Nhập thông tin và đính kèm nếu cần.</p>

        <form action="mail.php" enctype="multipart/form-data" method="POST">
            <div class="form-row">
                <input type="text" name="email" class="form-control" placeholder="Email người nhận">
                <input type="text" name="tieude" class="form-control" placeholder="Tiêu đề">
                <div class="form-row--full">
                    <textarea name="content" id="editor" class="form-control" placeholder="Nội dung..."></textarea>
                </div>

                <div class="form-row--full input-file-wrapper">
                    <label class="input-file-label" for="fileInput">Chọn tệp đính kèm</label>
                    <span style="font-size:13px;color:#64748b;">(tùy chọn)</span>
                    <input id="fileInput" type="file" name="file">
                    <div id="fileName"></div> <!-- Hiển thị tên file ở đây -->
                </div>

                <div class="form-row--full" style="display:flex; justify-content:flex-end; gap:12px; margin-top:6px;">
                    <button type="submit" class="btn btn-primary">Gửi</button>
                </div>
            </div>
        </form>

        <p class="form-note">Lưu ý: kích thước file đính kèm không vượt quá giới hạn server.</p>
    </div>
    <script>
    const fileInput = document.getElementById('fileInput');
    const fileName = document.getElementById('fileName');

    fileInput.addEventListener('change', function() {
        if (this.files && this.files.length > 0) {
            fileName.textContent = "Tệp đã chọn: " + this.files[0].name;
            fileName.style.color = "#2563eb";
            fileName.style.marginTop = "6px";
        } else {
            fileName.textContent = "";
        }
    });
    </script>

</body>

</html>