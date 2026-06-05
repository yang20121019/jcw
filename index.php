<?php
session_start();

/*
=====================================
配置区
=====================================
*/

$subscriptionLink = "https://your-domain.com/sub?token=xxxxxxxx";

/*
=====================================
登录处理
=====================================
*/

$error = "";

if (isset($_POST['login'])) {

    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    if (file_exists("users.txt")) {

        $users = file("users.txt", FILE_IGNORE_NEW_LINES);

        foreach ($users as $line) {

            $parts = explode(":", $line, 2);

            if (count($parts) == 2) {

                if (
                    trim($parts[0]) === $username &&
                    trim($parts[1]) === $password
                ) {

                    $_SESSION['login'] = true;
                    $_SESSION['user'] = $username;

                    header("Location: index.php?page=sub");
                    exit;
                }
            }
        }

        $error = "用户名或密码错误";
    }
}

/*
=====================================
退出登录
=====================================
*/

if (isset($_GET['logout'])) {

    session_destroy();

    header("Location:index.php");

    exit;
}

/*
=====================================
订阅页面
=====================================
*/

if (
    isset($_GET['page']) &&
    $_GET['page'] == "sub" &&
    isset($_SESSION['login'])
) {
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
<meta charset="utf-8">
<title>获取订阅链接</title>

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:"Microsoft YaHei";
}

body{
height:100vh;
display:flex;
justify-content:center;
align-items:center;
background:linear-gradient(135deg,#667eea,#764ba2);
}

.card{

width:700px;

background:white;

padding:40px;

border-radius:20px;

box-shadow:0 10px 40px rgba(0,0,0,.2);

text-align:center;
}

h1{

margin-bottom:20px;

color:#333;
}

textarea{

width:100%;

height:120px;

padding:15px;

border-radius:10px;

border:2px solid #ddd;

font-size:16px;

resize:none;
}

.btn{

margin-top:15px;

padding:12px 30px;

border:none;

border-radius:10px;

background:#667eea;

color:white;

font-size:16px;

cursor:pointer;
}

.btn:hover{

background:#5468d4;
}

.logout{

display:inline-block;

margin-top:20px;

color:#666;

text-decoration:none;
}

</style>

</head>
<body>

<div class="card">

<h1>订阅链接获取成功</h1>

<p style="margin-bottom:15px;">
欢迎，<?php echo htmlspecialchars($_SESSION['user']); ?>
</p>

<textarea id="subLink"><?php echo $subscriptionLink; ?></textarea>

<br>

<button class="btn" onclick="copyLink()">
一键复制
</button>

<br>

<a class="logout" href="?logout=1">
退出登录
</a>

</div>

<script>

function copyLink(){

const text=document.getElementById("subLink");

text.select();

navigator.clipboard.writeText(text.value);

alert("复制成功");
}

</script>

</body>
</html>
<?php
exit;
}
?>

<!DOCTYPE html>
<html lang="zh-CN">
<head>
<meta charset="utf-8">
<title>订阅链接获取平台</title>

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:"Microsoft YaHei";
}

body{

height:100vh;

display:flex;

justify-content:center;

align-items:center;

background:linear-gradient(135deg,#00c6ff,#0072ff);
}

.login-box{

width:420px;

background:white;

padding:40px;

border-radius:20px;

box-shadow:0 10px 40px rgba(0,0,0,.2);
}

h1{

text-align:center;

margin-bottom:30px;

color:#333;
}

input{

width:100%;

padding:14px;

margin-bottom:15px;

border:1px solid #ddd;

border-radius:10px;

font-size:15px;
}

button{

width:100%;

padding:14px;

background:#0072ff;

color:white;

border:none;

border-radius:10px;

font-size:16px;

cursor:pointer;
}

button:hover{

background:#005ee0;
}

.error{

color:red;

margin-bottom:15px;

text-align:center;
}

</style>

</head>

<body>

<div class="login-box">

<h1>订阅链接获取</h1>

<?php
if($error!=""){
echo "<div class='error'>$error</div>";
}
?>

<form method="post">

<input
type="text"
name="username"
placeholder="用户名"
required>

<input
type="password"
name="password"
placeholder="密码"
required>

<button type="submit" name="login">
登录
</button>

</form>

</div>

</body>
</html>