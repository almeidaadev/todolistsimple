<?php include "parts/header.php";
require "connection.php" ?>

<div class="container_task">
    <h1>Todolist</h1>
    <hr>
    <form>
        <div class="field_create_task">
            <label for="task">Task</label>
            <input type="text" id="task" name="task" placeholder="Your task here!" required>
        </div>
        <button type="submit">Create Task</button>
    </form>
    <hr>

    <div class="tasks">
        <?php

        $selectQuery = "SELECT * FROM todo";
        $result = $conn->query($selectQuery);


        while ($row = $result->fetch_Assoc()):
        ?>
            <div class="field_task">
                <span><?= $row["task"] ?></span>
                <div class="actions">
                    <span class="delete" data-id="<?= $row["id"] ?>">delete</span>
                    <a class="edit" href="editar.php?id=<?=$row['id'];?>">Edit</a>
                    <span class=" completed">Completed</span>
                </div>
            </div>
        <?php endwhile; ?>


    </div>
</div>

<script src="scripts/jquery-3.7.1.min.js"></script>
<script>
    $(function() {
        $(".delete").on("click", function(e) {
            e.preventDefault();
            var url = "ajax.php";
            var id = $(this).data('id');

            $.ajax({
                url: "ajax.php",
                type: "POST",
                data: {
                    "action": "delete",
                    "id": id
                },
                dataType: "json",

                success: function(response) {
                    if (response.status == "success") {
                        location.reload();
                    }
                },

                error: function(xhr, status, error) {
                    console.log(error);
                }
            })

        })
        $("form").on("submit", function(e) {
            e.preventDefault();

            // var action = "&action=createTask";
            var data = $(this).serialize() + "&action=createTask";
            var url = "ajax.php";

            $.ajax({
                url: "ajax.php",
                type: "POST",
                data: data,
                dataType: "json",

                success: function(response) {
                    if (response.status == "success") {
                        location.reload();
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