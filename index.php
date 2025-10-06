<?php
include_once 'libs/load.php';

if (!Session::get('user_id')) {
    header('Location: login.php');
    exit();
}

// Handle AJAX requests
if(isset($_POST['action'])){
    if($_POST['action'] == 'add'){
        $task = trim($_POST['task']);
        Todo::addTask($task);
        echo "success";
        exit();
    }
    if($_POST['action'] == 'delete'){
        $taskId = intval($_POST['taskId']);
        Todo::deleteTask($taskId);
        echo "success";
        exit();
    }
}

// Load tasks for display
$tasks = Todo::getTasks();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard - To Do List</title>
<style>
/* Your existing CSS from previous code */
*{margin:0;padding:0;box-sizing:border-box;font-family:'Segoe UI', Tahoma, Geneva, Verdana,sans-serif;}
body{background:linear-gradient(135deg,#6a11cb,#2575fc);min-height:100vh;display:flex;justify-content:center;align-items:center;padding:20px;}
.todo-container{background:#fff;padding:40px 30px;border-radius:15px;width:100%;max-width:400px;box-shadow:0 10px 30px rgba(0,0,0,0.2);}
h1{text-align:center;margin-bottom:25px;color:#333;}
.add-task{display:flex;margin-bottom:20px;}
.add-task input{flex:1;padding:12px;border:1px solid #ccc;border-radius:8px 0 0 8px;outline:none;font-size:14px;}
.add-task button{padding:12px 20px;background:#6a11cb;color:#fff;border:none;border-radius:0 8px 8px 0;font-weight:bold;cursor:pointer;transition:background 0.3s ease;}
.add-task button:hover{background:#2575fc;}
ul.task-list{list-style:none;}
ul.task-list li{background:#f5f5f5;padding:12px 15px;border-radius:8px;margin-bottom:10px;display:flex;justify-content:space-between;align-items:center;transition:background 0.3s ease;}
ul.task-list li:hover{background:#e0e0e0;}
ul.task-list li .delete-btn{background:#ff4d4d;border:none;padding:5px 10px;border-radius:5px;color:#fff;cursor:pointer;font-size:12px;transition:background 0.3s ease;}
ul.task-list li .delete-btn:hover{background:#ff1a1a;}
.logout{display:block;text-align:center;margin-top:20px;text-decoration:none;color:#6a11cb;font-weight:600;}
.logout:hover{text-decoration:underline;}
</style>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
</head>
<body>
<div class="todo-container">
    <h1>To-Do List</h1>
    <div class="add-task">
        <input type="text" placeholder="Add new task..." id="taskInput" required>
        <button id="addBtn">Add</button>
    </div>
    <ul class="task-list" id="taskList">
        <?php foreach($tasks as $task): ?>
            <li data-id="<?= $task['id'] ?>">
                <?= htmlspecialchars($task['content']) ?>
                <button class="delete-btn">Delete</button>
            </li>
        <?php endforeach; ?>
    </ul>
    <a href="logout.php" class="logout">Logout</a>
</div>

<script>
$(document).ready(function(){
    // Add task
    $('#addBtn').click(function(){
        let taskText = $('#taskInput').val().trim();
        if(taskText === "") return;

        $.post('index.php', { action:'add', task: taskText }, function(){
            let li = $('<li>').attr('data-id','').text(taskText);
            let delBtn = $('<button>').addClass('delete-btn').text('Delete');
            delBtn.click(function(){ removeTask(li); });
            li.append(delBtn);
            $('#taskList').prepend(li);
            $('#taskInput').val('');
        });
    });

    // Enter key to add task
    $('#taskInput').keypress(function(e){
        if(e.which===13) $('#addBtn').click();
    });

    // Delete task
    $('#taskList').on('click','.delete-btn',function(){
        let li = $(this).parent();
        removeTask(li);
    });

    function removeTask(li){
        let taskId = li.data('id');
        if(taskId){
            $.post('index.php', { action:'delete', taskId: taskId }, function(){
                li.remove();
            });
        } else {
            li.remove(); // For new task not yet saved
        }
    }
});
</script>
</body>
</html>
