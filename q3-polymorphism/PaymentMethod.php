<?php
// Name: Stella Eshun | Student ID: 22438728 | Question 3
declare(strict_types=1);

interface PaymentMethod
{
    public function getName(): string;
    public function getFee(float $amount): float;
}