# DCIT 201 Assignment 2 (PHP)

**Name:** Stella Eshun
**Student ID:** 22438728
**Repository:** https://github.com/eshunstella/dcit201-assignment2-php-22438728

## Q1: Encapsulation

### How to run
    cd q1-encapsulation
    php index.php

### Output
```
Name: Stella Eshun
Add DCIT 201: true
Add MATH 223: true
Add STAT 111: true
Score above 100: false
Duplicate course: false
Bad course code: false
DCIT 201 score: 85
Course count: 3
Average: 73.67
Grade for DCIT 201: A
Grade for MATH 223: B
Grade for STAT 111: C
Grade for UGRC 150: N/A
Caught: Name cannot be empty
Caught: Student ID must be exactly 8 digits
Caught: Cannot access private property StudentRecord::$scores
Caught: Cannot modify readonly property StudentRecord::$studentId
```

### In your README
A private property can only be accessed from inside its class, but the
class can still change it. A readonly property can be assigned only once
and can never be changed afterwards, even by the class itself.

$studentId is public and readonly because other code may need to read it,
but it must never change. $scores is private because it must change as
courses are added, but only through addScore(), which checks each score.

