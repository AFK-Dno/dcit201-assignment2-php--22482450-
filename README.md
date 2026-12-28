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

Error after overriding getSku() in FoodItem:

# **q3-polymorphism**

- How to run code

Requires PHP 8.1 or later. Run: `cd q3-polymorphism` then `php index.php`


- Output

TRANSPORT FARES FOR A 20 KM TRIP

========== STAFF PAY (ID | Name | Role | Pay) ==========

E001 | Abena Owusu | Salaried | GHS 4500.00

E002 | Yaw Darko | Hourly | GHS 4375.00

E003 | Efua Asante | Commission | GHS 3500.00

E004 | Kwame Ofori | Intern | GHS 1200.00

========== TOTAL PAYROLL ==========

Total: GHS 13575.00

========== BONUS FOR ABENA OWUSU ==========

Default bonus (10%): GHS 450.00

Custom bonus (15%):  GHS 675.00

========== STAFF DETAILS ==========

Abena Owusu is on a fixed amount

Yaw Darko worked 170.0 hours

Efua Asante sold GHS 30000.00

Kwame Ofori is on a fixed amount


- Answer to in your README question.

  The two calculateBonus methods in Payroll (overloading) show compile-time polymorphism and the overriding of calculatePay() and getRole used by the toString() show run-time polymorphism.

  The array type Employee[] only decides which methods we may call. Each method is still an object of its own class, and Java runs that class's version of an overridden method while the program is running.


# **q4-abstraction**

- How to run code

To run code you require Java 17 or better. After setting up on your device, oprn the test file in the folder and run.


- Output

========== SENDING NOTIFICATIONS ==========

1. SMS to 0241234567: Lecture moved to Room 2. (GHS 0.05)
   
2. SMS to 0209876543: Reminder: exams begin soon. Re... (GHS 0.10)
   
3. Email to student@st.ug.edu.gh: Your results are now available... (GHS 0.00)
   
4. FAILED: invalid recipient for Email: wrong.address
 
5. Push to tok_abc12345: Assignment 1 is due. (GHS 0.00)

========== TOTAL COST ==========

GHS 0.15

========== SCHEDULING (SMS and email only) ==========

SMS to 0241234567 scheduled for 2027-01-15 09:00

SMS to 0209876543 scheduled for 2027-01-15 09:00

Email to student@st.ug.edu.gh scheduled for 2027-01-15 09:00

- Answer to in your README question.

Demo.java:3: error: Notification is abstract; cannot be instantiated 

    Notification n = new Notification("a", "b");
    
                  ^
1 error

Notification is abstract: it has methods with no body (getChannel(), isValidRecipient(), getCost()), so Java does not allow an object of it. We create a subclass object instead.Notification is an abstract class because all notifications share fields, a constructor and the send() code. Schedulable is an interface because it is only an ability that some channels have (SMS and email, not push). A class can extend only one class but can implement several interfaces


# How AI was used.

AI was used to help explain instructions that were unclear. It was also used to explain error messages and give suggestions on how to fix the errors and write code better.

# Public repository link
