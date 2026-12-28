# dcit201-assignment2-php--22482450-
DCIT 201 Assignments 2

**Name : Afadu Francis Kwabena.**

**Student Id: 22482450**



# **q1-encapsulation**
- How to run code

Requires PHP 8.1 or later. Run: `cd q1-encapsulation` then `php index.php`

- Output

=========== Automatic tests ===========

DCIT 201, 85: ADDED

MATH 101, 72: ADDED

Score above 100: REJECTED

Duplicate course: REJECTED

Bad course code: REJECTED

Average: 78.5

DCIT 201 grade: A

STAT 111 grade: N/A

Caught: Name cannot be empty

Caught: Cannot access private property StudentRecord::$scores

Caught: Cannot modify readonly property StudentRecord::$studentId

================= Your turn ==================

Student ID (8 digits):

- Answer to in your README question.
  
Private controls who can access a property: only code inside the class. Readonly controls how often it can be written: once, after which it cannot change, even from inside the class. $studentId is public so other code can read it, and readonly so nobody can change it. $scores is private because all access must go through methods that check the rules. It cannot be readonly, because new scores are added after the record is created



# **q2-inheritance**
- How to run code

Requires PHP 8.1 or later. Run: `cd q2-inheritance` then `php index.php`

- Output
  
-------- Food item 1 --------

Name: Milk

Price: 20

SKU: FD-001

Expiry date (YYYY-MM-DD): 2026-01-10

--- Food item 2 ---

Name: Bread

Price: 15

SKU: FD-002

Expiry date (YYYY-MM-DD): 2027-01-15

--- Electronic item ---

Name: Radio

Price: 150

SKU: EL-001

Warranty (months): 12

--- Smartphone ---

Name: Galaxy

Price: 2000

SKU: PH-001

Warranty (months): 24

Storage (GB): 128

=== Summaries ===

Milk (FD-001) - GHS 20.00 | Expires: 2026-01-10

Bread (FD-002) - GHS 15.00 | Expires: 2027-01-15

Radio (EL-001) - GHS 150.00 | Warranty: 12 months

Galaxy (PH-001) - GHS 2,000.00 | Warranty: 24 months | Storage: 128GB

FD-001 expired? Yes

FD-002 expired? No

Discount percent for the phone: 10

Galaxy (PH-001) - GHS 1,800.00 | Warranty: 24 months | Storage: 128GB

Is a Product? Yes

Parent: ElectronicItem

Grandparent: Product

- Answer to in your README question.
  
SmartPhone can use $this->name because it is protected, so subclasses can access it. $sku is private to Product, so subclasses must use getSku().

Error after overriding getSku() in FoodItem:Fatal error: Cannot override final method Product::getSku() in .../q2-inheritance/FoodItem.php on line ...

getSku() is declared final in Product, so no subclass can override it. PHP stops with a fatal error when it loads the class.



# **q3-polymorphism**

- How to run code

Requires PHP 8.1 or later. Run: `cd q3-polymorphism` then `php index.php`


- Output

Invalid number caught: Phone number must be 10 digits starting with 0
Network (MTN, Telecel, AirtelTigo): MTN

Phone number: 0241234567

Card number (use a made-up one): 4111111111111111

Bank name: GCB

Amount: GHS 200.00 | MTN Mobile Money (0241234567) | Fee: GHS 2.00 | Total: GHS 202.00

Amount: GHS 200.00 | Card ending 1111 | Fee: GHS 5.00 | Total: GHS 205.00

Amount: GHS 200.00 | Cash | Fee: GHS 0.00 | Total: GHS 200.00

Amount: GHS 200.00 | Bank Transfer (GCB) | Fee: GHS 3.50 | Total: GHS 203.50

Total fees: GHS 10.50


- Answer to in your README question.

  checkout() calls getName() and getFee() through the PaymentMethod interface. At run time PHP runs the version belonging to the actual object, so each object gives its own result.For a gift voucher, add a GiftVoucher class that implements PaymentMethod, then create an object of it where payments are made. checkout(), the interface and the other payment classes do not change


# **q4-abstraction**

- How to run code

Requires PHP 8.1 or later. Run: `cd q4-abstraction` then `php index.php`


- Output

--- Student 1 ---

Name: Ama

Score (0 to 100): 85

--- Student 2 ---

Name: Kofi

Score (0 to 100): 72

--- Student 3 ---

Name: Esi

Score (0 to 100): 64

Name,Score

Ama,85

Kofi,72

Esi,64

Records: 3

Generated on 2026-12-28

Saved to output/lab_scores.csv

# Lab Scores

| Name | Score |

| --- | --- |

| Ama | 85 |

| Kofi | 72 |

| Esi | 64 |

Records: 3

Generated on 2026-12-28

Saved to output/lab_scores.md

Caught: Cannot instantiate abstract class ReportExporter


- Answer to in your README question.

export() is final so every exporter follows the same steps: header, rows, footer. formatHeader() and formatRow() are abstract because each format must write these differently.The interface Exportable states what an exporter can do, and saveReport() depends only on it. The abstract class ReportExporter holds the shared data and steps. The trait Timestampable is a reusable method that any class can include, whether or not it is related

# How AI was used.

AI was used to help explain instructions that were unclear. It was also used to explain error messages and give suggestions on how to fix the errors and write code better.

# Public repository link

https://github.com/AFK-Dno/dcit201-assignment2-php--22482450-
