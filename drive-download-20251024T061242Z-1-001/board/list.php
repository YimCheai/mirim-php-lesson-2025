<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="UTF-8">
    <title>Board List</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" 
          rel="stylesheet" 
          integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" 
          crossorigin="anonymous">

    <style>
        body {
            font-family: 'Malgun Gothic', sans-serif;
            background-color: #f8f9fa;
            padding: 40px;
        }
        .container-box {
            max-width: 800px;
            background: #fff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 3px 8px rgba(0,0,0,0.1);
            margin: auto;
        }
        .fs-1 {
            text-align: center;
            font-weight: 600;
            margin-bottom: 30px;
        }
        table {
            text-align: center;
        }
        a {
            text-decoration: none;
        }
        a:hover {
            text-decoration: underline;
        }
        .search-area {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-top: 20px;
        }
        .search-area input {
            flex: 1;
        }
        .btn-primary {
            background-color: #0d6efd;
        }
        .btn-primary:hover {
            background-color: #0b5ed7;
        }
        .write-link {
            display: inline-block;
            margin-top: 20px;
            text-decoration: none;
            background-color: #198754;
            color: #fff;
            padding: 8px 16px;
            border-radius: 6px;
        }
        .write-link:hover {
            background-color: #157347;
        }
    </style>
</head>

<body>
<div class="container-box">
    <p class="fs-1">Board List</p>
    
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <tr class="table-secondary text-center">
                <td><strong>name</strong></td>
                <td><strong>title</strong></td>
            </tr>
            <?php
            include ('./db_conn.php');

            $sql="select * from board ";
            $result=mysqli_query($conn,$sql);
            $num=mysqli_num_rows($result);

            for($i=0;$i<$num;$i++) {
                $re=mysqli_fetch_row($result);
                echo "<tr>
                        <td>$re[0]</td>
                        <td><a href='detail.php?idx=$re[0]'>$re[1]</a></td>
                      </tr>";
            }
            ?>
        </table>
    </div>

    <form method="post" action="search1.php" class="search-area">
    <select name = "option">
        <option value="name">이름</option>
        <option value="title">제목</option>
        <option value="content">내용</option>
        <option value="title+content">제목+내용</option>
    </select>
    <input type="text" name="keyword" id="inputName" class="form-control" placeholder="검색어 입력">
        <button type="submit" id="join-submit" class="btn btn-primary">검색</button>
    </form>

    <a href="write_form.html" class="write-link">글 작성하기</a>
</div>
</body>
</html>
