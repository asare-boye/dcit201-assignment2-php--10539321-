<?php
declare(strict_types = 1);

//Name: Nana Akua Agyeibea Asare-Boye | ID Number: 10539321 | Question 1: Encapsulation

class StudentRecord
{
    public function __construct(
        public readonly string $studentId,
        private string $name
    ){
        $this->validateStudentId($studentId);
        $this->setName($name);
    }

    private function validateStudentId(String $studentId): void
    {
        if( strlen($studentId) !== 8 || !ctype_digit($studentId)) {
            throw new InvalidArgumentException("Studet ID must be eight (8) digits.");
        }
    }

    private array $scores = [];

    public function setName(string $name): void
    {
        $trimmed = trim($name);
        if($trimmed === ' '){
            throw new InvalidArgumentException("Student Name must be provided.");
        }
        $this->name = $trimmed;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function addScore(string $courseCode, float $score): bool
    {
        $prefix = substr($courseCode, 0, 4);
        $space = substr($courseCode, 4, 1);
        $number = substr($courseCode, 5, 3);

        if(strlen($courseCode) !== 8 || !ctype_upper($prefix) || $space !== ' ' || !ctype_digit($number)){
            return false;
        }    

        if($score < 0 || $score > 100){
            return false;
        }

        if(array_key_exists($courseCode, $this->scores)){
            return false;
        }

        $this->scores[$courseCode] = $score;
        return true;
    }

    public function getScore(string $courseCode): ?float
    {
        return $this->score[$courseCode] ?? null;
    }

    public function getCourseCount(): int
    {
        return count($this->scores);
    }

    public function getAverage(): float
    {
        if(empty($this->scores)){
            return 0.0;
        }

        return round(array_sum($this->scores)/count($this->scores), 2);
    }

    public function getGrade(string $courseCode): string
    {
        if(!array_key_exists($courseCode, $this->scores)){
            return "N/A";
        }

        
        $score = $this->scores[$courseCode];
        
        return match(true){
            $score >= 80 => 'A',
            $score >= 75 => 'B+',
            $score >= 70 => 'B',
            $score >= 65 => 'C+',
            $score >= 60 => 'C',
            $score >= 55 => 'D+',
            $score >= 50 => 'D',
            $score >= 45 => 'E',
            default      => 'F',
        };
    }

}