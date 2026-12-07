BEGIN TRANSACTION;
DROP TABLE IF EXISTS "hashtags";
CREATE TABLE IF NOT EXISTS "hashtags" (
	"ticket_id"	INTEGER NOT NULL,
	"hashtag"	VARCHAR NOT NULL,
	FOREIGN KEY("ticket_id") REFERENCES "tickets"("ticket_id")
);
DROP TABLE IF EXISTS "departments";
CREATE TABLE IF NOT EXISTS "departments" (
	"name"	VARCHAR NOT NULL,
	PRIMARY KEY("name")
);
DROP TABLE IF EXISTS "users";
CREATE TABLE IF NOT EXISTS "users" (
	"id"	INTEGER,
	"name"	VARCHAR NOT NULL,
	"username"	VARCHAR(50) NOT NULL UNIQUE,
	"password"	VARCHAR(255) NOT NULL,
	"email"	TEXT NOT NULL UNIQUE,
	"status"	VARCHAR DEFAULT 'client',
	"department"	VARCHAR,
	PRIMARY KEY("id" AUTOINCREMENT),
	FOREIGN KEY("department") REFERENCES "departments"("name")
);
DROP TABLE IF EXISTS "faq";
CREATE TABLE IF NOT EXISTS "faq" (
	"faq_id"	INTEGER,
	"faq_title"	VARCHAR NOT NULL,
	"faq_text"	TEXT NOT NULL,
	PRIMARY KEY("faq_id" AUTOINCREMENT)
);
DROP TABLE IF EXISTS "tickets";
CREATE TABLE IF NOT EXISTS "tickets" (
	"ticket_id"	INTEGER,
	"user_id"	INTEGER NOT NULL,
	"title"	VARCHAR NOT NULL,
	"description"	TEXT NOT NULL,
	"department"	VARCHAR,
	"priority_level"	INTEGER DEFAULT 0,
	PRIMARY KEY("ticket_id" AUTOINCREMENT),
	FOREIGN KEY("user_id") REFERENCES "users"("id"),
	FOREIGN KEY("department") REFERENCES "departments"("name")
);
DROP TABLE IF EXISTS "reply";
CREATE TABLE IF NOT EXISTS "reply" (
	"ticket_id"	INTEGER NOT NULL,
	"sender_id"	INTEGER NOT NULL,
	"message"	TEXT,
	"faq"	INTEGER,
	"time"	TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
	FOREIGN KEY("ticket_id") REFERENCES "tickets"("ticket_id"),
	FOREIGN KEY("sender_id") REFERENCES "users"("id"),
	FOREIGN KEY("faq") REFERENCES "faq"("faq_id")
);
DROP TABLE IF EXISTS "state";
CREATE TABLE IF NOT EXISTS "state" (
	"change"	INTEGER,
	"ticket_id"	INTEGER NOT NULL,
	"status"	VARCHAR DEFAULT 'Submitted',
	"time"	TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
	"fixer_id"	INTEGER,
	PRIMARY KEY("change" AUTOINCREMENT),
	FOREIGN KEY("fixer_id") REFERENCES "users"("id"),
	FOREIGN KEY("ticket_id") REFERENCES "tickets"("ticket_id")
);
DROP TABLE IF EXISTS "notifications";
CREATE TABLE IF NOT EXISTS "notifications" (
	"id"	INTEGER,
	"user_id"	INTEGER NOT NULL,
	"subject"	VARCHAR NOT NULL,
	"description"	TEXT,
	"link"	VARCHAR NOT NULL,
	"time"	TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
	PRIMARY KEY("id" AUTOINCREMENT),
	FOREIGN KEY("user_id") REFERENCES "users"("id")
);
INSERT INTO "hashtags" VALUES (1,'password');
INSERT INTO "hashtags" VALUES (1,'account');
INSERT INTO "hashtags" VALUES (4,'international');
INSERT INTO "hashtags" VALUES (4,'saudiarabia');
INSERT INTO "hashtags" VALUES (3,'website');
INSERT INTO "hashtags" VALUES (3,'error');
INSERT INTO "hashtags" VALUES (3,'bug');
INSERT INTO "hashtags" VALUES (2,'website');
INSERT INTO "hashtags" VALUES (2,'error');
INSERT INTO "hashtags" VALUES (2,'loading');
INSERT INTO "departments" VALUES ('');
INSERT INTO "departments" VALUES ('IT');
INSERT INTO "departments" VALUES ('Finances');
INSERT INTO "departments" VALUES ('Administration');
INSERT INTO "departments" VALUES ('User Support');
INSERT INTO "users" VALUES (2,'Alexandre Henrique Silva dos Santos','Alexandre','$2y$10$wXInDNDE/gPs/szuGScN3OKxuLsshjetpESvdoplkOJTzsDUTo.Ly','up202108671@fe.up.pt','admin','IT');
INSERT INTO "users" VALUES (3,'Mehdi Taremi','Taremi','$2y$10$0xeE4Vy29l6GgHRJ11I6S.rsPE2dv5yKKJuHuB7KxfF8Gp/08Tn7W','taremito@porto.pt','agent','User Support');
INSERT INTO "users" VALUES (4,'Cristiano Ronaldo','CrisRonaldo','$2y$10$DQh14FX6XofncRPe0xn.y.wCCTOGKVVKHuTlX.ty.lC.GUY4D.5O.','cristiano_cr7_ronaldo@goat.pt','client',NULL);
INSERT INTO "faq" VALUES (1,'How do I change my password?','To reset your password, go to the settings page, confirm your login and enter your new password.');
INSERT INTO "tickets" VALUES (1,4,'Change password','I want to change my password but I can''t find where to do it.','User Support',0);
INSERT INTO "tickets" VALUES (2,4,'Website not loading','I am unable to access the website. It keeps showing an error message.','IT',10);
INSERT INTO "tickets" VALUES (3,4,'Website Error','I am experiencing an error on the website.','IT',10);
INSERT INTO "tickets" VALUES (4,4,'Cant access the website','I recently moved to Saudi Arabia and can no longer access the website. It''s only now that I''ve returned to Portugal for some work that it''s available again. Is there a version of the website for foreigners?','',0);
INSERT INTO "tickets" VALUES (5,4,'Promotion','I have been a customer for some time and have been a regular user of this website. Is it somehow possible for me to get promoted and start helping with ticket resolution?','Administration',0);
INSERT INTO "tickets" VALUES (6,3,'Problem solving tickets','Whenever I try to open a ticket that was assigned to me it gives an error.','IT',0);
INSERT INTO "tickets" VALUES (7,3,'Ticket solved','How can I mark a ticket as solved?
','User Support',0);
INSERT INTO "reply" VALUES (3,2,'Can you be more specific about the error?',NULL,'2023-05-23 20:13:47');
INSERT INTO "reply" VALUES (2,2,'We are aware of the issue and working on resolving it. Sorry for the inconvenience.',NULL,'2023-05-23 20:15:59');
INSERT INTO "reply" VALUES (1,3,NULL,1,'2023-05-23 20:19:32');
INSERT INTO "reply" VALUES (3,4,'I can''t delete my ticket.',NULL,'2023-05-23 20:23:20');
INSERT INTO "reply" VALUES (2,4,'Thank you for the update. Please keep me informed of any progress.',NULL,'2023-05-23 20:23:46');
INSERT INTO "reply" VALUES (1,3,'Here''s a FAQ that might help you.',NULL,'2023-05-23 21:04:25');
INSERT INTO "reply" VALUES (1,4,'Thanks, that worked.',NULL,'2023-05-23 21:05:43');
INSERT INTO "state" VALUES (1,1,'Submitted','2023-05-23 19:51:36',NULL);
INSERT INTO "state" VALUES (2,1,'Assigned','2023-05-23 19:53:18',3);
INSERT INTO "state" VALUES (3,2,'Submitted','2023-05-23 19:55:28',NULL);
INSERT INTO "state" VALUES (4,3,'Submitted','2023-05-23 19:56:36',NULL);
INSERT INTO "state" VALUES (5,4,'Submitted','2023-05-23 20:03:49',NULL);
INSERT INTO "state" VALUES (6,5,'Submitted','2023-05-23 20:08:00',NULL);
INSERT INTO "state" VALUES (7,3,'Assigned','2023-05-23 20:12:56',2);
INSERT INTO "state" VALUES (8,2,'Assigned','2023-05-23 20:15:00',2);
INSERT INTO "state" VALUES (9,6,'Submitted','2023-05-23 20:19:14',NULL);
INSERT INTO "state" VALUES (10,1,'Solved','2023-05-23 21:06:15',3);
INSERT INTO "state" VALUES (11,7,'Submitted','2023-05-23 21:13:47',NULL);
INSERT INTO "state" VALUES (12,7,'Removed','2023-05-23 21:13:54',NULL);
INSERT INTO "notifications" VALUES (1,2,'Your department was changed.','You have been transferred to the ''IT'' department.','profile.php','2023-05-23 19:39:36');
INSERT INTO "notifications" VALUES (2,3,'Your department was changed.','You have been transferred to the ''Customer Support'' department.','profile.php','2023-05-23 19:40:04');
INSERT INTO "notifications" VALUES (3,3,'The ticket ''Change password'' was assigned to you.',NULL,'ticket.php?id=1','2023-05-23 19:53:18');
INSERT INTO "notifications" VALUES (4,4,'Your ticket ''Change password'' was assigned.','''Taremi'' will take care of your ticket.','ticket.php?id=1','2023-05-23 19:53:18');
INSERT INTO "notifications" VALUES (5,4,'The department of your ticket ''Cant access the website'' was changed.','Your ticket has been transferred to the ''International'' department.','ticket.php?id=4','2023-05-23 20:11:13');
INSERT INTO "notifications" VALUES (6,2,'The ticket ''Website Error'' was assigned to you.',NULL,'ticket.php?id=3','2023-05-23 20:12:56');
INSERT INTO "notifications" VALUES (7,4,'Your ticket ''Website Error'' was assigned.','''Alexandre'' will take care of your ticket.','ticket.php?id=3','2023-05-23 20:12:56');
INSERT INTO "notifications" VALUES (8,4,'You received a message in the ticket ''Website Error''.','Alexandre: Can you be more specific about the error?.','reply.php?id=3','2023-05-23 20:13:47');
INSERT INTO "notifications" VALUES (9,2,'The ticket ''Website not loading'' was assigned to you.',NULL,'ticket.php?id=2','2023-05-23 20:15:00');
INSERT INTO "notifications" VALUES (10,4,'Your ticket ''Website not loading'' was assigned.','''Alexandre'' will take care of your ticket.','ticket.php?id=2','2023-05-23 20:15:00');
INSERT INTO "notifications" VALUES (11,4,'You received a message in the ticket ''Website not loading''.','Alexandre: We are aware of the issue and working on resolving it. Sorry for the inconvenience..','reply.php?id=2','2023-05-23 20:15:59');
INSERT INTO "notifications" VALUES (12,4,'You received a message in the ticket ''Change password''.','''Taremi'' sent you a FAQ.','reply.php?id=1','2023-05-23 20:19:32');
INSERT INTO "notifications" VALUES (13,2,'You received a message in the ticket ''Website Error''.','CrisRonaldo: I can''t delete my ticket..','reply.php?id=3','2023-05-23 20:23:20');
INSERT INTO "notifications" VALUES (14,2,'You received a message in the ticket ''Website not loading''.','CrisRonaldo: Thank you for the update. Please keep me informed of any progress..','reply.php?id=2','2023-05-23 20:23:46');
INSERT INTO "notifications" VALUES (15,4,'You received a message in the ticket ''Change password''.','Taremi: Here''s a FAQ that might help you..','reply.php?id=1','2023-05-23 21:04:25');
INSERT INTO "notifications" VALUES (16,3,'You received a message in the ticket ''Change password''.','CrisRonaldo: Thanks, that worked..','reply.php?id=1','2023-05-23 21:05:43');
INSERT INTO "notifications" VALUES (17,4,'Your ticket ''Change password'' has been resolved.','All credit to ''Taremi''.','ticket.php?id=1','2023-05-23 21:06:15');
INSERT INTO "notifications" VALUES (18,3,'Your ticket ''Ticket solved'' has been removed.',NULL,'ticket.php?id=7','2023-05-23 21:13:54');
COMMIT;
