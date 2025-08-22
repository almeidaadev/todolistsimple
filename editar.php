<?php 
include "parts/header.php";
require "connection.php";

if (isset($_GET["id"])) {
    $id = $_GET["id"];
}

$selectQuery = "SELECT * FROM todo WHERE id=$id";
$result = $conn->query($selectQuery);

$row = $result->fetch_Assoc();
?>

<div class="container_task">
    <h1>Todolist</h1>
    <hr>
    <form>
        <div class="field_create_task">
            <label for="task">Task</label>
            <input class="id" type="hidden" data-id="<?= $row['id']; ?>">
            <input type="text" id="task" name="task" value="<?= $row["task"]; ?>" placeholder="Your task here!" required>
        </div>
        <button type="submit">Create Task</button>
    </form>
    <hr>

    <div class="tasks"></div>
</div>

<script src="scripts/jquery-3.7.1.min.js"></script>
<script>
    $(function() {
        $("form").on("submit", function(e) {
            e.preventDefault();

            // var action = "&action=createTask";
            var id = $('.id').data('id');

            var data = $(this).serialize() + "&id=" + id + "&action=edit";

            $.ajax({
                url: "ajax.php",
                type: "POST",
                data: data,
                dataType: "json",

                success: function(response) {
                    if (response.status == "success") {
                        location.href = "index.php";
                    }
                },

                error: function(xhr, status, error) {
                    console.log(error);
                }
            })
        })
    })
</script>

<?php include "parts/footer.php"; ?>