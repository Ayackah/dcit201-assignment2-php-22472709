# DCIT 201 Assignment 2: PHP

**Name:** Ackah Anthony Yamekeh  
**Student ID:** 22472709  
**Public repository:** [dcit201-assignment2-php-22472709](https://github.com/Ayackah/dcit201-assignment2-php-22472709)

## How to run

Run these commands from the repository root:

```sh
php q1-encapsulation/index.php
php q2-inheritance/index.php
php q3-polymorphism/index.php
php q4-abstraction/index.php
```

## Question 1: Encapsulation

I use `private` when I want a property to be accessible only inside its class. I use `readonly` when a property can be read but must not be changed after the object is created. The student ID is public and readonly so other code can see it but cannot change it. Scores are private so they can only be added through the validation method. `match (true)` checks the grade conditions from top to bottom and returns the result for the first true condition.

### Output

```text
Empty name rejected: Name cannot be empty.
bool(true)
bool(true)
bool(false)
bool(false)
bool(false)
Courses: 2
Average: 78.5
DCIT 201: A
DCIT 999: N/A
Blocked: Cannot access private property StudentRecord::$scores
Blocked: Cannot modify readonly property StudentRecord::$studentId
Bad ID rejected: Student ID must be exactly 8 digits.
Name: Ackah Anthony Yamekeh
DCIT 203 score: 72
Average with no scores: 0
```

## Question 2: Inheritance

`SmartPhone` can use `$this->name` because `name` is protected, which lets child classes access it. It cannot access `$this->sku` directly because `sku` is private to `Product`. It can get the SKU through the public `getSku()` method.

I tried adding `getSku()` to `FoodItem`. PHP rejected it because `Product::getSku()` is final:

```text
Fatal error: Cannot override final method Product::getSku() in C:\Users\USER\PhpstormProjects\dcit201-assignment2-php-22472709\q2-inheritance\Product.php on line 38
Stack trace:
#0 {main}
PHP Fatal error: Cannot override final method Product::getSku() in C:\Users\USER\PhpstormProjects\dcit201-assignment2-php-22472709\q2-inheritance\Product.php on line 38
Stack trace:
#0 {main}
```

### Output

```text
Jasmine Rice 5kg (FD-001) - GHS 120.00 | Expires: 2027-06-30
Fresh Milk 1L (FD-002) - GHS 25.00 | Expires: 2026-12-01
LED TV 43 inch (EL-001) - GHS 2500.00 | Warranty: 24 months
Samsung A24 (PH-001) - GHS 2000.00 | Warranty: 12 months | Storage: 128 GB
Rice expired? No
Milk expired? Yes
After discount: Samsung A24 (PH-001) - GHS 1800.00 | Warranty: 12 months | Storage: 128 GB
Phone is a Product? Yes
Parent of SmartPhone: ElectronicItem
Parent of ElectronicItem: Product
```

## Question 3: Polymorphism

`checkout()` accepts the `PaymentMethod` interface and calls `getName()` and `getFee()` on whichever object it receives. Each payment class supplies its own answers, so the checkout function works for all four methods without checking their classes. To support a gift voucher, I would add a class that implements `PaymentMethod`; I would not need to change `checkout()` or the existing payment classes.

### Output

```text
Amount: GHS 200.00 | Method: MTN Mobile Money (0241234567) | Fee: GHS 2.00 | Total: GHS 202.00
Amount: GHS 200.00 | Method: Card ending in 5678 | Fee: GHS 5.00 | Total: GHS 205.00
Amount: GHS 200.00 | Method: Cash | Fee: GHS 0.00 | Total: GHS 200.00
Amount: GHS 200.00 | Method: Bank Transfer (GCB) | Fee: GHS 3.50 | Total: GHS 203.50
Total fees: GHS 10.50
Invalid mobile money rejected: Phone number must be 10 digits starting with 0.
```

## Question 4: Abstraction

I made `export()` final so both exporters follow the same steps: create a header, format each row, and add a footer. The header and row methods are abstract because CSV and Markdown need different formatting. The `Exportable` interface says which methods an exporter must have. The abstract `ReportExporter` provides the shared workflow and data. The `Timestampable` trait supplies a reusable timestamp method.

### Output

```text
CSV report:
Student,DCIT 201,DCIT 202
Ama,85,78
Kojo,72,81
Esi,90,88

Records: 3
Generated on 2026-12-28

Markdown report:
# Lab Scores
| Student | DCIT 201 | DCIT 202 |
| --- | --- | --- |
| Ama | 85 | 78 |
| Kojo | 72 | 81 |
| Esi | 90 | 88 |

Records: 3
Generated on 2026-12-28
Saved CSV: C:\Users\USER\PhpstormProjects\dcit201-assignment2-php-22472709\q4-abstraction/output/lab-scores.csv
Saved Markdown: C:\Users\USER\PhpstormProjects\dcit201-assignment2-php-22472709\q4-abstraction/output/lab-scores.md
Abstract class blocked: Cannot instantiate abstract class ReportExporter
```

## AI statement

I used Claude and Codex to help check the code and README, to explain the concepts, and to help with PhpStorm and Git setup.
