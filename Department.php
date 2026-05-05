<!-- <?php

        require "connectionDb.php";

        class Department
        {
            public $id;
            public $name;
            public $description;

            public function add($name, $description, $connection)
            {
                $sql = "INSERT INTO department VALUES (null ,'$name' , '$description')";
                $result = mysqli_query($connection, $sql);
            }
            public function show($id, $connection)
            {
                $sql = "SELECT * FROM department WHERE id = $id";
                $result = mysqli_query($connection, $sql);
                if (mysqli_num_rows($result) == 0) {
                    header("location:notfound.php");
                    exit();
                }
                $row = mysqli_fetch_assoc($result);

                $this->id = $row['id'];
                $this->name = $row['name'];
                $this->description = $row['description'];
            }


            public function delete($id, $connection)
            {
                $sql = "DELETE FROM department WHERE id = $id";
                $result  = mysqli_query($connection, $sql);
                if ($result) {
                    echo "deleted succesfully";
                } else {
                    echo "not deleted";
                }
            }

            public function update($id, $name, $description, $connection)
            {

                $sql_update_task = "UPDATE department SET name ='$name' , description = '$description' WHERE id = $id";
                $result = mysqli_query($connection, $sql_update_task);
                if ($result) {
                    echo "update succesfully";
                } else {
                    echo "not updated";
                }
            }
        }

        $d1 = new Department();
        $d1->add("D1", "Description", $c1->getconnection());
        $d1->show(14, $c1->getconnection());
    //     echo $d1->name;
    //    var_dump($d1);
        $d1->delete(17, $c1->getconnection());
        $d1->update(20, "IT Department", "New Description", $c1->getConnection());
        $d1->update(25, "IT Department", "New Description222", $c1->getConnection());
