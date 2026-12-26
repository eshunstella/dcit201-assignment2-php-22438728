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

## Q2: Inheritance

### How to run
    cd q2-inheritance
    php index.php

### Output
```
Jasmine Rice 5kg (FD-001) - GHS 120.00 | Expires: 2027-06-30
Fresh Milk 1L (FD-002) - GHS 25.00 | Expires: 2026-11-15
Electric Kettle (EL-001) - GHS 180.00 | Warranty: 12 months
Galaxy Phone (PH-001) - GHS 3,500.00 | Warranty: 24 months | Storage: 128 GB
Rice expired: false
Milk expired: true
After 10% discount: Galaxy Phone (PH-001) - GHS 3,150.00 | Warranty: 24 months | Storage: 128 GB
SmartPhone is a Product: true
Parent of SmartPhone: ElectronicItem
Parent of ElectronicItem: Product
```

### In your README
SmartPhone can use $this->name because it is protected, so subclasses can
access it. It cannot use $this->sku because $sku is private to Product.
It can get the value through getSku().

Error when overriding getSku() in FoodItem:
```
Fatal error: Cannot override final method Product::getSku() in C:\Users\David\OneDrive\Desktop\dcit201-assignment2-php-22438728\q2-inheritance\FoodItem.php on line 28
```
getSku() is declared final in Product, so PHP does not allow any subclass
to override it.

## Q3: Polymorphism

### How to run
    cd q3-polymorphism
    php index.php

### Output
```
Amount: GHS 200.00 | Mobile Money (MTN) | Fee: GHS 2.00 | Total: GHS 202.00
Amount: GHS 200.00 | Card ending 1234 | Fee: GHS 5.00 | Total: GHS 205.00
Amount: GHS 200.00 | Cash | Fee: GHS 0.00 | Total: GHS 200.00
Amount: GHS 200.00 | Bank Transfer (GCB Bank) | Fee: GHS 3.50 | Total: GHS 203.50
Total fees: GHS 10.50
Caught: Phone number must be 10 digits starting with 0
```

### In your README
checkout() accepts any object that implements PaymentMethod and only calls
getName() and getFee(). PHP runs the version belonging to the object passed
in, so each object gives a different result without any change to checkout().

To support a gift voucher, I would add a new class, such as GiftVoucher,
that implements PaymentMethod, then create an object of it. I would not
need to change checkout(), the interface or the other payment classes.


## Q4: Abstraction

### How to run
    cd q4-abstraction
    php index.php

### Output
```
Student,Lab 1,Lab 2
Ama,18,17
Kofi,15,19
Esi,20,16
Records: 3 | Generated on 2026-12-26

Saved to: C:\Users\David\OneDrive\Desktop\dcit201-assignment2-php-22438728\q4-abstraction/output/lab-scores.csv

# Lab Scores

| Student | Lab 1 | Lab 2 |
| --- | --- | --- |
| Ama | 18 | 17 |
| Kofi | 15 | 19 |
| Esi | 20 | 16 |

Records: 3 | Generated on 2026-12-26

Saved to: C:\Users\David\OneDrive\Desktop\dcit201-assignment2-php-22438728\q4-abstraction/output/lab-scores.md

Caught: Cannot instantiate abstract class ReportExporter
```

### In your README
export() is final so that every report follows the same steps: header, rows
and footer. No subclass can change that order. formatHeader() and formatRow()
are abstract because each format must supply its own version.

The interface, Exportable, states what an exporter can do, so saveReport()
accepts any exporter. The abstract class, ReportExporter, holds the shared
data and steps. The trait, Timestampable, is reusable code for the timestamp
that any class could use, even an unrelated one.

I used Claude (an AI tool) for the README template, the Q1 to Q4 code and test files, explanations, debugging, and drafts of the written answers.