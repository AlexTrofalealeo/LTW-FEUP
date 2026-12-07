<?php
    class FAQ{
        public string $title;
        public string $text;

        public function __construct(string $title,string $text){
            $this->title = $title;
            $this->text = $text;
        }

        static function getFAQs(PDO $db){
            $stmt = $db->prepare('SELECT * FROM "faq"');
            $stmt->execute();
            $faqs = $stmt->fetchAll(PDO::FETCH_ASSOC);
            return $faqs;
        }

        static function createFAQ(PDO $db, string $title, string $text){
            $stmt = $db->prepare('INSERT INTO faq (faq_title,faq_text) VALUES (?,?)');
            $stmt->execute(array($title,$text));
        }

        static function getFAQ(PDO $db, int $id){
            $stmt = $db->prepare('SELECT * FROM faq WHERE faq_id=?');
            $stmt->execute(array($id));
            $faq = $stmt->fetch(PDO::FETCH_ASSOC);
            return new FAQ($faq['faq_title'],$faq['faq_text']);
        }

    }
?>