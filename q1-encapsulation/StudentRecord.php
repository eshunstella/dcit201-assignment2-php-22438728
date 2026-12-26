<?php
// Name: Stella Eshun | Student ID: 22438728 | Question 1
declare(strict_types=1);

class StudentRecord
{
    private array $scores = [];

    public function __construct(
        public readonly string $studentId,
        private string $name
    ) {
        if (!preg_match('/^\d{8}\z/', $studentId)) {
            throw new InvalidArgumentException("Student ID must be exactly 8 digits");
        }
        $this->setName($name);
    }

    public function setName(string $name): void
    {
        $name = trim($name);
        if ($name === '') {
            throw new InvalidArgumentException("Name cannot be empty");
        }
        $this->name = $name;
    }

    public function getName(): string
    {
        return $this->name;
    }
}