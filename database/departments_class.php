<?php
    class Department{
        public string $name;

        public function __construct(string $name){
            $this->name = $name;
        }

        static function getDepartments(PDO $db){
            $stmt = $db->prepare('SELECT * FROM "departments"');
            $stmt->execute();
            $departments = $stmt->fetchAll(PDO::FETCH_ASSOC);
            return $departments;
        }

        static function createDepartment(PDO $db, string $department){
            $stmt = $db->prepare('INSERT INTO departments (name) VALUES (?)');
            $stmt->execute(array($department));
        }

        static function getCreatedDepartment(PDO $db, int $user){
            $stmt = $db->prepare('SELECT *,MAX(change) FROM "tickets" NATURAL JOIN "state" WHERE "user_id"= ? GROUP BY ticket_id');
            $stmt->execute(array($user));
            $tickets = $stmt->fetchAll(PDO::FETCH_ASSOC);
            return $tickets;
        }

    }
?>