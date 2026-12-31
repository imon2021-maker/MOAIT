<!DOCTYPE html>
<html lang='ko'>
<head>
    <meta charset="UTF-8">
    <title>모집 글 쓰기</title>
    <style>
        * { box-sizing: border-box; }

        form {
            max-width: 800px;
            margin: 0 auto;
        }

        .row {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 16px;
        }

        .right { margin-left: auto; }

        input[name = "title"] { flex: 1; }

        input[name = "capacity"] { width: 80px; }

        input[name = "title"],
        input[name = "capacity"],
        input[name = "deadline"],
        textarea {
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 6px;
            font: inherit;
        }

        textarea {
            width: 100%;
            resize: vertical;
        }

        input[type = 'submit'] {
            padding: 10px 24px;
            border: none;
            border-radius: 6px;
            background: #2563eb;
            color: white;
            cursor: pointer;
        }
    </style>
</head>
<body>
    <form action = './process/write_process.php' method = 'post'>
        <h1>MOAIT</h1>
        
        <div class = 'row'>
            <input type = 'text' name = 'title' placeholder = '제목' required>

            <div class = 'right'>
            카테고리: <label><input type = 'radio' name = 'category' value = 'study'>스터디</label>
                    <label><input type = "radio" name = 'category' value = 'contest'>공모전</label>
                    <label><input type = "radio" name = 'category' value = 'etc' checked>기타</label>
            </div>
        </div>

        <div class = 'row'>
            정원: <input type = 'number' name = 'capacity' min = '1' max = '100' placeholder = '1~100' required>

            <div class = 'right'>
            모집 마감일: <input type = 'date' name = 'deadline' required>
            </div>
        </div>
        
        <div class = 'row'>
            <textarea rows = '10' cols = '60' name = 'content' placeholder = '내용' required></textarea>
        </div>
        
        <div class = 'row'>
            <input type = 'submit' value = '게시하기'>
        </div>
    </form>
</body>
</html>