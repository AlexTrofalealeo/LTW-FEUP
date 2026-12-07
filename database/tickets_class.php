<?php 
    class Ticket{
        public int $id;
        public int $user;
        public string $title;
        public string $description;
        public $department;
        public int $priority;
        public string $status;
        public $time;
        public $fixer;

        public function __construct(int $id, int $user, string $title, string $description, $department, int $priority, string $status, $time, $fixer){
            $this->id = $id;
            $this->user = $user;
            $this->title = $title;
            $this->description = $description;
            $this->department = $department;
            $this->priority = $priority;
            $this->status = $status;
            $this->time = $time;
            $this->fixer = $fixer;
        }

        static function getUserTickets(PDO $db, int $user){
            $stmt = $db->prepare('SELECT * FROM(SELECT *,MAX(change) FROM "tickets" NATURAL JOIN "state" GROUP BY ticket_id) WHERE "fixer_id"= ? OR "user_id"= ?');
            $stmt->execute(array($user, $user));
            $tickets = $stmt->fetchAll(PDO::FETCH_ASSOC);
            return $tickets;
        }

        static function getCreatedTickets(PDO $db, int $user){
            $stmt = $db->prepare('SELECT * FROM(SELECT *,MAX(change) FROM "tickets" NATURAL JOIN "state"  GROUP BY ticket_id)WHERE "user_id"= ?');
            $stmt->execute(array($user));
            $tickets = $stmt->fetchAll(PDO::FETCH_ASSOC);
            return $tickets;
        }

        static function getAssignedTickets(PDO $db, int $user){
            $stmt = $db->prepare('SELECT * FROM(SELECT *,MAX(change) FROM "tickets" NATURAL JOIN "state" GROUP BY ticket_id) WHERE "fixer_id"= ?');
            $stmt->execute(array($user));
            $tickets = $stmt->fetchAll(PDO::FETCH_ASSOC);
            return $tickets;
        }

        static function getSolvedTickets(PDO $db, int $user){
            $stmt = $db->prepare('SELECT * FROM(SELECT *,MAX(change) FROM "tickets" NATURAL JOIN "state" GROUP BY ticket_id) WHERE "fixer_id"= ? AND status="Solved"');
            $stmt->execute(array($user));
            $tickets = $stmt->fetchAll(PDO::FETCH_ASSOC);
            return $tickets;
        }

        static function getTicketsFromDepartment(PDO $db, $department){
            $stmt = $db->prepare('SELECT * FROM(SELECT *,MAX(change) FROM "tickets" NATURAL JOIN "state" GROUP BY ticket_id) WHERE "department" IS ?');
            $stmt->execute(array($department));
            $tickets = $stmt->fetchAll(PDO::FETCH_ASSOC);
            return $tickets;
        }
        
        static function createTicket(PDO $db, int $user, string $title, string $description, $department){
            $stmt = $db->prepare('INSERT INTO tickets (user_id, title, description, department) VALUES (?,?,?,?)');
            $stmt->execute(array($user, $title, $description, $department));
            $status = $db->prepare('SELECT * FROM tickets WHERE title=? AND user_id=? AND description=? AND department=?');
            $status->execute(array($title, $user, $description, $department));
            $ticket=$status->fetch(PDO::FETCH_ASSOC);
            $state = $db->prepare('INSERT INTO state(ticket_id) VALUES (?)');
            $state->execute(array($ticket['ticket_id']));
        }

        static function getTicket(PDO $db, int $id){
            $stmt = $db->prepare('SELECT * FROM "tickets" NATURAL JOIN "state" WHERE "ticket_id"= ?');
            $stmt->execute(array($id));
            $tickets = $stmt->fetchAll(PDO::FETCH_ASSOC);
            return $tickets;
        }

        static function getLastTicket(PDO $db, int $ticket_id){
            $stmt = $db->prepare('SELECT * FROM (SELECT *,MAX(change) FROM "tickets" NATURAL JOIN "state" GROUP BY ticket_id) WHERE ticket_id=?');
            $stmt->execute(array($ticket_id));
            $ticket = $stmt->fetch(PDO::FETCH_ASSOC);
            return new Ticket($ticket['ticket_id'],$ticket['user_id'],$ticket['title'],$ticket['description'],$ticket['department'],$ticket['priority_level'],$ticket['status'],$ticket['time'],$ticket['fixer_id']);
        }

        static function getNotAssignedTickets(PDO $db){
            $stmt = $db->prepare('SELECT * FROM (SELECT *,MAX(change) FROM "tickets" NATURAL JOIN "state" GROUP BY ticket_id ORDER BY priority_level DESC) WHERE status="Submitted"');
            $stmt->execute();
            $tickets = $stmt->fetchAll(PDO::FETCH_ASSOC);
            return $tickets;
        }

        static function updateTitle(PDO $db, string $title, int $ticket_id){
            $stmt = $db->prepare('UPDATE tickets SET title= ? WHERE ticket_id= ?');
            $stmt->execute(array($title,$ticket_id));
        }

        static function updateDescription(PDO $db, string $description, int $ticket_id){
            $stmt = $db->prepare('UPDATE tickets SET description= ? WHERE ticket_id= ?');
            $stmt->execute(array($description,$ticket_id));
        }

        static function updateDepartment(PDO $db, string $department, int $ticket_id){
            $stmt = $db->prepare('UPDATE tickets SET department= ? WHERE ticket_id= ?');
            $stmt->execute(array($department,$ticket_id));
        }

        static function updatePriority(PDO $db, int $priority_level, int $ticket_id){
            $stmt = $db->prepare('UPDATE tickets SET priority_level= ? WHERE ticket_id= ?');
            $stmt->execute(array($priority_level,$ticket_id));
        }

        static function addState(PDO $db, $fixer,string $status, int $ticket_id){
            $state = $db->prepare('INSERT INTO state (ticket_id, status, fixer_id) VALUES (?,?,?)');
            $state->execute(array($ticket_id,$status,$fixer));
        }

        static function getTickets(PDO $db){
            $stmt = $db->prepare('SELECT *,MAX(change) FROM "tickets" NATURAL JOIN "state" GROUP BY ticket_id');
            $stmt->execute();
            $tickets = $stmt->fetchAll(PDO::FETCH_ASSOC);
            return $tickets;
        }

        static function getAssignedTicketsByUser(PDO $db){
            $stmt = $db->prepare('SELECT *, count(*) AS assigned FROM (SELECT *,MAX(change) FROM "tickets" NATURAL JOIN "state" GROUP BY ticket_id) JOIN (SELECT count(*) AS total FROM "tickets") WHERE status<>"Submitted" AND status<>"Removed" GROUP BY fixer_id ORDER BY assigned DESC LIMIT 10');
            $stmt->execute();
            $tickets = $stmt->fetchAll(PDO::FETCH_ASSOC);
            return $tickets;
        }

        static function getCreatedTicketsByUser(PDO $db){
            $stmt = $db->prepare('SELECT *, count(*) AS created FROM (SELECT *,MAX(change) FROM "tickets" NATURAL JOIN "state" GROUP BY ticket_id) JOIN (SELECT count(*) AS total FROM "tickets") GROUP BY user_id ORDER BY created DESC LIMIT 10');
            $stmt->execute();
            $tickets = $stmt->fetchAll(PDO::FETCH_ASSOC);
            return $tickets;
        }

        static function getMessages(PDO $db, int $ticket_id){
            $stmt = $db->prepare('SELECT * FROM reply WHERE ticket_id=?');
            $stmt->execute(array($ticket_id));
            $messages = $stmt->fetchAll(PDO::FETCH_ASSOC);
            return $messages;
        }

        static function writeMessage(PDO $db, int $ticket_id, int $user_id, $message, $faq){
            $stmt = $db->prepare('INSERT INTO reply (ticket_id, sender_id, message, faq) VALUES (?,?,?,?)');
            $stmt->execute(array($ticket_id,$user_id,$message,$faq));
        }

        static function getHashtags(PDO $db, int $ticket_id){
            $stmt = $db->prepare('SELECT * FROM hashtags WHERE ticket_id=?');
            $stmt->execute(array($ticket_id));
            $hashtags = $stmt->fetchAll(PDO::FETCH_ASSOC);
            return $hashtags;
        }

        static function addHashtag(PDO $db, string $hashtag, int $ticket_id){
            $stmt = $db->prepare('INSERT INTO hashtags (ticket_id, hashtag) VALUES (?,?)');
            $stmt->execute(array($ticket_id,$hashtag));
        }

        static function removeHashtag(PDO $db, string $hashtag, int $ticket_id){
            $stmt = $db->prepare('DELETE FROM hashtags WHERE hashtag=? AND ticket_id=?');
            $stmt->execute(array($hashtag,$ticket_id));
        }

        static function getTicketStatus(PDO $db, int $ticket_id){
            $stmt = $db->prepare('SELECT status FROM (SELECT *,MAX(change) FROM "tickets" NATURAL JOIN "state" GROUP BY ticket_id) WHERE ticket_id=?');
            $stmt->execute(array($ticket_id));
            $status = $stmt->fetch(PDO::FETCH_ASSOC);
            return $status['status'];
        }

        static function searchTickets(PDO $db, string $search){
            $search='%'.$search.'%';
            $stmt = $db->prepare("SELECT *,dep AS department,stat AS status FROM(
                SELECT ticket_id,title,description,dep,priority_level,stat,time,user_id,fixer_id,user,username as fixer FROM(SELECT ticket_id,user_id,title,description,t.department as dep,priority_level,t.status as stat,time,fixer_id,username as user FROM(SELECT *,MAX(change) 
                FROM tickets NATURAL JOIN state
                GROUP BY ticket_id)t LEFT JOIN users ON user_id=id) LEFT JOIN users ON fixer_id=id)
                WHERE (title LIKE ?) OR (description LIKE ?) OR (dep LIKE ?) OR (stat LIKE ?) OR (time LIKE ?) OR (user LIKE ?) OR (fixer LIKE ?)");
            $stmt->execute(array($search,$search,$search,$search,$search,$search,$search));
            $tickets = $stmt->fetchAll(PDO::FETCH_ASSOC);
            return $tickets;
        }

        static function searchTicketsByHashtag(PDO $db,string $hashtag){
            $hashtag='%'.$hashtag.'%';
            $stmt = $db->prepare('SELECT * FROM(SELECT *,MAX(change) 
            FROM "tickets" NATURAL JOIN "state" 
            GROUP BY ticket_id) LEFT NATURAL JOIN hashtags
            WHERE hashtag LIKE ?');
            $stmt->execute(array($hashtag));
            $tickets = $stmt->fetchAll(PDO::FETCH_ASSOC);
            return $tickets;
        }
    }

?>