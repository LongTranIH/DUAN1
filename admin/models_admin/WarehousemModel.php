<?php
    class WarehousemModel {
        

        public function select_all_warehouse() {
            $sql = "SELECT * FROM warehouse ORDER BY id DESC";

            return pdo_query($sql);
        }


        public function insert_warehouse($name, $price, $quantity) {
            $sql = "INSERT INTO warehouse 
           (name, price, quantity)
            VALUES (?,?,?)";

            pdo_execute($sql, $name, $price, $quantity);
        }

        

        public function delete_warehouse($id) {
            $sql = "DELETE FROM warehouse WHERE id = ?";
            pdo_execute($sql, $id);
        }

        public function get_warehouse_by_id($id) {
            $sql = "SELECT * FROM warehouse WHERE id = ?";
            return pdo_query_one($sql, $id);
        }
        
        public function update_warehouse($id, $name, $price, $quantity) {
            $sql = "UPDATE warehouse SET name = ?, price = ?, quantity = ? WHERE id = ?";
            pdo_execute($sql, $name, $price, $quantity, $id);
        }
    }

    $WarehousemModel = new WarehousemModel();
?>