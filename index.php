<?php
session_start();

// ==================== 配置区 ====================
$subscriptionLink = "https://yzsvx.851219.xyz/sub?token=74ff80835779d24e3b60fbe1f72f955";

// ==================== 登录处理 ====================
$error = "";

if (isset($_POST['login'])) {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    if (file_exists("users.txt")) {
        $users = file("users.txt", FILE_IGNORE_NEW_LINES);

        foreach ($users as $line) {
            $parts = explode(":", $line, 2);
            if (count($parts) == 2) {
                if (trim($parts[0]) === $username && trim($parts[1]) === $password) {
                    $_SESSION['login'] = true;
                    $_SESSION['user'] = $username;
                    header("Location: index.php?page=sub");
                    exit;
                }
            }
        }
        $error = "用户名或密码错误";
    } else {
        $error = "用户文件不存在";
    }
}

// ==================== 退出登录 ====================
if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: index.php");
    exit;
}

// ==================== 订阅页面 ====================
if (isset($_GET['page']) && $_GET['page'] == "sub" && isset($_SESSION['login'])) {
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
<meta charset="utf-8">
<title>获取订阅链接</title>
<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:"Microsoft YaHei";}
body{
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    background:radial-gradient(circle at top left,#ff6ec7,#4b0082),
               radial-gradient(circle at bottom right,#00e5ff,#001f54);
    overflow:hidden;
}
.card{
    width:700px;
    background:rgba(255,255,255,.08);
    padding:40px;
    border-radius:30px;
    backdrop-filter:blur(20px);
    box-shadow:0 0 40px rgba(0,0,0,.3), inset 0 0 20px rgba(255,255,255,.05);
    text-align:center;
    color:#fff;
}
h1{margin-bottom:20px;color:#fff;}
textarea{
    width:100%;
    height:120px;
    padding:15px;
    border-radius:15px;
    border:none;
    font-size:16px;
    resize:none;
}
.btn{
    margin-top:15px;
    padding:12px 30px;
    border:none;
    border-radius:15px;
    background:linear-gradient(135deg,#ff6ec7,#7c4dff,#00e5ff);
    color:white;
    font-size:16px;
    cursor:pointer;
    transition:.3s;
}
.btn:hover{
    transform:translateY(-3px);
    box-shadow:0 10px 30px rgba(124,77,255,.5);
}
.logout{
    display:inline-block;
    margin-top:20px;
    color:#fff;
    text-decoration:underline;
    cursor:pointer;
}
.toast{
    visibility:hidden;
    min-width:200px;
    margin-left:-100px;
    background-color:rgba(0,0,0,0.7);
    color:#fff;
    text-align:center;
    border-radius:10px;
    padding:10px;
    position:fixed;
    z-index:1;
    left:50%;
    bottom:30px;
    font-size:16px;
}
.toast.show{
    visibility:visible;
    animation:fadein 0.5s,fadeout 0.5s 2.5s;
}
@keyframes fadein{from{bottom:0;opacity:0;}to{bottom:30px;opacity:1;}}
@keyframes fadeout{from{bottom:30px;opacity:1;}to{bottom:0;opacity:0;}}
</style>
</head>
<body>
<div class="card">
<h1>订阅链接获取成功</h1>
<p style="margin-bottom:15px;">欢迎，<?php echo htmlspecialchars($_SESSION['user']); ?></p>
<textarea id="subLink"><?php echo $subscriptionLink; ?></textarea><br>
<button class="btn" onclick="copyLink()">一键复制</button><br>
<a class="logout" href="?logout=1">退出登录</a>
<div id="toast" class="toast">复制成功</div>
</div>

<script>
function copyLink(){
    const text=document.getElementById("subLink");
    text.select();
    text.setSelectionRange(0,99999);
    navigator.clipboard.writeText(text.value);
    const toast=document.getElementById("toast");
    toast.className="toast show";
    setTimeout(()=>{toast.className="toast";},3000);
}
</script>
</body>
</html>
<?php
exit;
}
?>

<!-- ==================== 登录页面 ==================== -->
<!DOCTYPE html>
<html lang="zh-CN">
<head>
<meta charset="utf-8">
<title>订阅链接获取平台</title>
<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:"Microsoft YaHei";}
body{
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    background:radial-gradient(circle at top left,#ff6ec7,#4b0082),
               radial-gradient(circle at bottom right,#00e5ff,#001f54);
}
.login-box{
    width:420px;
    padding:40px;
    background:rgba(255,255,255,.08);
    backdrop-filter:blur(20px);
    border-radius:30px;
    box-shadow:0 0 40px rgba(0,0,0,.3), inset 0 0 20px rgba(255,255,255,.05);
    color:#fff;
}
h1{text-align:center;margin-bottom:30px;color:#fff;}
input{
    width:100%;
    padding:16px;
    margin-bottom:15px;
    border:none;
    border-radius:15px;
    background:rgba(255,255,255,.08);
    color:#fff;
    font-size:15px;
}
input::placeholder{color:rgba(255,255,255,.6);}
button{
    width:100%;
    padding:16px;
    border:none;
    border-radius:15px;
    background:linear-gradient(135deg,#ff6ec7,#7c4dff,#00e5ff);
    color:white;
    font-size:16px;
    font-weight:bold;
    cursor:pointer;
    transition:.3s;
}
button:hover{
    transform:translateY(-3px);
    box-shadow:0 10px 30px rgba(124,77,255,.5);
}
.error{color:#ff6666;margin-bottom:15px;text-align:center;}
</style>
</head>
<body>
<div class="login-box">
<h1>订阅链接获取</h1>
<?php if($error!=""){echo "<div class='error'>$error</div>";} ?>
<form method="post">
<input type="text" name="username" placeholder="请输入用户名 / 用户ID" required>
<input type="password" name="password" placeholder="请输入密码" required>
<button type="submit" name="login">登录</button>
</form>
</div>
</body>
</html>
