<?php
    class User {
        public int $id;
        public string $name;
        public string $username;
        public string $email;
        public string $status;
        public $department;
        public string $password;
        
        public function __construct(int $id, string $name, string $username, string $email, string $status, $department, string $password){
            $this->id = $id;
            $this->name = $name;
            $this->username = $username;
            $this->email = $email;
            $this->status = $status;
            $this->department = $department;
            $this->password = $password;
        }

        function userId(){
            return $this->id;
        }
        static function getUsername(PDO $db, int $user){
            $stmt = $db->prepare('SELECT username FROM users WHERE id= ?');
            $stmt->execute(array($user));
            $username = $stmt->fetch(PDO::FETCH_ASSOC);
            return $username['username'];
        }

        static function getStatus(PDO $db, int $id){
            $stmt = $db->prepare('SELECT status FROM users WHERE id= ?');
            $stmt->execute(array($id));
            $status = $stmt->fetch(PDO::FETCH_ASSOC);
            return $status['status'];
        }

        static function getUser(PDO $db, int $id){
            $stmt = $db->prepare('SELECT * FROM "users" WHERE "id"= ?');
            $stmt->execute(array($id));
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
            return new User($user['id'],$user['name'],$user['username'],$user['email'],$user['status'],$user['department'],$user['password']);
        }
        static function getUserByUsername(PDO $db, string $username){
            $stmt = $db->prepare('SELECT * FROM "users" WHERE "username"= ?');
            $stmt->execute(array($username));
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
            if($user==NULL){return false;}
            return new User($user['id'],$user['name'],$user['username'],$user['email'],$user['status'],$user['department'],$user['password']);
        }

        static function getUserByEmail(PDO $db, string $email){
            $stmt = $db->prepare('SELECT * FROM "users" WHERE "email"= ?');
            $stmt->execute(array($email));
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
            if($user==NULL){return false;}
            return new User($user['id'],$user['name'],$user['username'],$user['email'],$user['status'],$user['department'],$user['password']);
        }

        static function getUsersFromDepartment(PDO $db,$department){
            if($department == NULL){
                $stmt = $db->prepare('SELECT * FROM "users" WHERE status<>"client"');
                $stmt->execute();
                $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
                return $users;
            }
            else{
                $stmt = $db->prepare('SELECT * FROM "users" WHERE department=? AND status<>"client"');
                $stmt->execute(array($department));
                $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
                return $users;
            }
        }
        static function getUsersByDepartment(PDO $db,$department){
            $stmt = $db->prepare('SELECT * FROM "users" WHERE department IS ?');
            $stmt->execute(array($department));
            $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
            return $users;
        }
        
        static function getUsersNotFromDepartment(PDO $db,$department){
            if($department == NULL){
                return NULL;
            }
            else{
                $stmt = $db->prepare('SELECT * FROM "users" WHERE department IS NOT ? AND status<>"client"');
                $stmt->execute(array($department));
                $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
                return $users;
            }
        }

        static function createUser(PDO $db, string $name, string $username, string $email, string $password){
            $try = $db->prepare('SELECT * FROM "users" WHERE "username"= ? OR "email"= ?');
            $try->execute(array($username,$email));
            if($exists = $try->fetch(PDO::FETCH_ASSOC)){
                return false;
            }
            else{
                $stmt = $db->prepare('INSERT INTO users (name, username, email, password) VALUES (?,?,?,?)');
                return $stmt->execute(array($name,$username,$email,$password));
            }
        }

        static function getUsers(PDO $db){
            $stmt = $db->prepare('SELECT * FROM users ORDER BY status');
            $stmt->execute(array());
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }

        static function getUsersWithMoreSolvedTickets(PDO $db){
            $stmt = $db->prepare('SELECT fixer_id,count(*) AS solved FROM(SELECT * FROM(SELECT *,MAX(change) FROM "tickets" NATURAL JOIN "state" GROUP BY ticket_id) WHERE status="Solved") GROUP BY fixer_id ORDER BY solved DESC LIMIT 10');
            $stmt->execute();
            $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
            return $users;
        }

        static function getMostEfficientUsers(PDO $db){
            $stmt = $db->prepare('SELECT *,(done*100)/total AS ratio FROM(SELECT fixer_id,count(*) AS total FROM(SELECT *,MAX(change) FROM "tickets" NATURAL JOIN "state" GROUP BY ticket_id) GROUP BY fixer_id) LEFT NATURAL JOIN (SELECT fixer_id,count(*) AS done FROM(SELECT *,MAX(change) FROM "tickets" NATURAL JOIN "state" GROUP BY ticket_id) WHERE status="Solved" GROUP BY fixer_id) ORDER BY ratio DESC LIMIT 10');
            $stmt->execute();
            $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
            return $users;
        }

        static function updateName(PDO $db, string $name, int $id){
            $stmt = $db->prepare('UPDATE users SET name= ? WHERE id= ?');
            $stmt->execute(array($name,$id));
        }

        static function updateUsername(PDO $db, string $username, int $id){
            $stmt = $db->prepare('UPDATE users SET username= ? WHERE id= ?');
            $stmt->execute(array($username,$id));
        }

        static function updateEmail(PDO $db, string $emaik, int $id){
            $stmt = $db->prepare('UPDATE users SET email= ? WHERE id= ?');
            $stmt->execute(array($email,$id));
        }

        static function updateDepartment(PDO $db, string $department, int $id){
            $stmt = $db->prepare('UPDATE users SET department= ? WHERE id= ?');
            $stmt->execute(array($department,$id));
        }

        static function updateStatus(PDO $db, string $status, int $id){
            $stmt = $db->prepare('UPDATE users SET status= ? WHERE id= ?');
            $stmt->execute(array($status,$id));
        }

        static function updatePassword(PDO $db, string $password, int $id){
            $stmt = $db->prepare('UPDATE users SET password= ? WHERE id= ?');
            $stmt->execute(array($password,$id));
        }

        static function getNotifications(PDO $db, int $id){
            $stmt = $db->prepare('SELECT * FROM notifications WHERE user_id= ?');
            $stmt->execute(array($id));
            $notifications = $stmt->fetchAll(PDO::FETCH_ASSOC);
            return $notifications;
        }

        static function addNotification(PDO $db, int $user_id, string $subject, $description, string $link){
            $stmt = $db->prepare('INSERT INTO notifications (user_id, subject, description, link) VALUES (?,?,?,?)');
            $stmt->execute(array($user_id,$subject,$description,$link));
        }

        static function deleteNotification(PDO $db, int $id){
            $stmt = $db->prepare('DELETE FROM notifications WHERE id=?');
            $stmt->execute(array($id));
        }
    }
?>