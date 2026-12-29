**Full Name:** Sama Ahmed 
**Student ID:** 22462079
**Repository Link:** https://github.com/Zsammar/dcit201-assignment2-php-22462079.git

## HOW TO RUN QUESTION 1 ##
```
C:\xampp\php\php.exe q1-encapsulation/index.php  
```
## QUESTION 1 OUTPUTS ##

Student: Ama Mensah (12345678)
Average with no scores: 0

=== VALID SCORES ===
DCIT 201, 85: added
MATH 121, 72: added
UGRC 150, 66: added

=== CASES THAT SHOULD FAIL === 
Score above 100: rejected
Score below 0: rejected
Duplicate course: rejected
Incorrect course code: rejected

Score for DCIT 201: 85
Courses: 3
Average: 74.33

=== GRADES ===
DCIT 201: A
MATH 121: B
UGRC 150: C+
STAT 111: N/A

=== PROTECTION ===
Incorrect ID: Student ID must be exactly 8 digits.
Empty name: Name cannot be empty.
Reading $scores: Cannot access private property StudentRecord::$scores
Changing $studentId: Cannot modify readonly property StudentRecord::$studentId

## In your README Answers For Question 1 ##

**the difference between `private` and `readonly`:** `private` controls where a property can be used, that is; only code inside its own class can read or change it. However, `readonly` contorls how often it can be written; it is set once and can never be changes afterwards.

**why `$studentId` is public and `readonly` while `$scores` is private:** `$studentId` is `public readonly` because other code needs to read it to identify the record, but an ID must never change. However, `$scores` is `private` because scores must change over time, but only through `addScore()`, which checks the scourse code, the range and duplicates. It cannot be `readonly` because then no new score could be added to it.


## HOW TO RUN QUESTION 2 ##
```
C:\xampp\php\php.exe q2-inheritance/index.php  
```
## QUESTION 2 OUTPUTS ##

=== SUMMARIES ===
Jasmine Rice 5kg (FD-001) - GHS 120.00 | Expires: 2027-12-31
Fresh Milk 1L (FD-002) - GHS 25.00 | Expires: 2026-01-15
Electric Kettle (EL-001) - GHS 180.00 | Warranty: 12 months
iPhone 15 (PH-001) - GHS 8,000.00 | Warranty: 24 months | Storage: 256GB

=== Expiry Check On 2026-12-27 ===
FD-001: not expired
FD-002: expired

=== 10% Discount On The Phone ===
iPhone 15 (PH-001) - GHS 7,200.00 | Warranty: 24 months | Storage: 256GB
New Price: 7,200.00

=== Cases That Should Fail ===
Discount must be between 0 and 100
Expiry date must be in Y-m-d format.

=== Is A SmartPhone A Product? ===
instanceof Product: yes
Parent of SmartPhone: ElectronicItem
Parent of ElectronicItem: Product

## In your README Answers For Question 2 ##

**why `SmartPhone` can use `$this->name` but not `$this->sku`:** `$name` is `protected` so `Prodcut` and all its subclasses can use it including `SmartPhone`. However, `$sku` is `private` so only code written inside `Prodcut` can use it. A `SmartPhone` object still holds SKU, but it must be read it with `getSku()`.

**Test to override `getSku()` in `FoodItem`:** 
```
PHP Fatal error:  Cannot override final method Product::getSku() in C:\Users\DELL\Downloads\dcit201-assignment2-php-22462079\q2-inheritance\FoodItem.php on line 32
```
**Explanation**
`getSku()` is declared `final` in `Product`, which forbids any subclass from redefining it. PHP rejects the class when loading it so the program stops before doing anything.


## HOW TO RUN QUESTION 3 ##
```
C:\xampp\php\php.exe q3-polymorphism/index.php  
```
## QUESTION 3 OUTPUTS ##

Amount: GHS 200.00 | Method: MTN Mobile Money | Fee: GHS 2.00  | Total: GHS 202.00
Amount: GHS 200.00 | Method: Card ending 4332 | Fee: GHS 5.00  | Total: GHS 205.00
Amount: GHS 200.00 | Method: Cash | Fee: GHS 0.00  | Total: GHS 200.00
Amount: GHS 200.00 | Method: Bank Transfer (GCB Bank) | Fee: GHS 3.50  | Total: GHS 203.50

 Total Fees: GHS 10.50

 === Cases That Should Fail ===
12345 rejected: Phone number must be 10 digits starting with a 0.
1241234567 rejected: Phone number must be 10 digits starting with a 0.
02412345678 rejected: Phone number must be 10 digits starting with a 0.

## In your README Answers For Question 3 ##
**`checkout()` gives a different result for each object:** `checkout()` accepts any object that implements `PaymentMethod` and only calls `getName()` and `getFee()`. Each class has its own version of these methods, and PHP runs the version belonging to the object passed in at run time. So the same code gives different results.

To support a gift voucher, I would add a new class, for example `GiftVoucher implements PaymentMethod`, with its own `getName()` and `getFee()`, then create one where it is needed with its `require_once`. I would not need to change `checkout()`, the interface or the other payment classes.


## HOW TO RUN QUESTION 4 ##
```
C:\xampp\php\php.exe q4-abstraction/index.php  
```
## QUESTION 4 OUTPUTS ##

Student ID,Name,Lab Score
12345678,Ama Mensah,19
23456789,Yaa Boateng,16
34567890,Kofi Addo,20
Records: 3. Generated on 2026-12-27
Saved to: output/lab-scores.csv
# DCIT 201 Lab Scores

| Student ID | Name | Lab Score |
| ---- | ---- | ---- |
| 12345678 | Ama Mensah | 19 |
| 23456789 | Yaa Boateng | 16 |
| 34567890 | Kofi Addo | 20 |

Records: 3. Generated on 2026-12-27
Saved to: output/lab-scores.md
=== Cases That Should Fail ===
Cannot instantiate abstract class ReportExporter
There are no rows to export

## In your README Answers For Question 4 ##

**why `export()` is final and `formatHeader()` and `formatRow()` are abstract:** `export()` is final because the order of the steps (header, rows, footer) must be the same for every exporter, so no subclass may change it. However, `formatHeader()` and `formatRow()` are abstract because their formatting differs, so each subclass is forced to write its own.

**Roles of interface, abstract class and trait:**
- The interface `Exportable` is the contract: what an exporter can do. `saveReport()` depends only on this.
- The abstract class `ReportExporter` holds the shared data and steps, and leaves the format-specific parts to subclasses. It cannot be instantiated.
- The trait `Timestampable` is a reusable method (`stamp()`) that any class can include, without needing inheritance.


## USE OF AI TOOLS ##

I used ChatGpt to explain some of the assignment requirements and explain some of Java concepts(polymorphism) needed in the assignment.